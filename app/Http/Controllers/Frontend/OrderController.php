<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Order;
use App\Services\OrderNotifier;
use App\Services\PlaceOrder;
use App\Services\ShoppingLists;
use App\Support\Phone;
use App\Support\Storefront;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function Store(Request $request, PlaceOrder $place, OrderNotifier $notifier)
    {
        $request->merge(['phone' => Phone::normalize($request->input('phone'))]);

        $data = $request->validate([
            'request_id' => ['required', 'string', 'min:16', 'max:64'],
            'mode' => ['required', 'in:cart,buy'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:'.Phone::PATTERN],
            'email' => ['required', 'email', 'max:190'],
            'district' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment' => ['required', Rule::in(Order::PAYMENT_METHODS)],
            'terms' => ['accepted'],
            'coupon' => ['nullable', 'string', 'max:40'],
            'total' => ['required', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1', 'max:'.($request->input('mode') === 'buy' ? 1 : ShoppingLists::MAX_CART)],
            'items.*.id' => ['required', 'integer', 'distinct'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100000'],
        ], ['phone.regex' => 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).']);

        $district = District::where('name', $data['district'])->first();

        if (! $district?->areas()->where('name', $data['area'])->exists()) {
            throw ValidationException::withMessages(['area' => 'Please choose a valid district and area / thana.']);
        }

        // A repeated click or retry of the same checkout returns the order already made.
        if ($existing = $this->repeat($request, $data['request_id'])) {
            return response()->json(['no' => $existing->number]);
        }

        try {
            $order = $place->handle($data, $request->user('web'));
        } catch (UniqueConstraintViolationException $e) {
            $existing = $this->repeat($request, $data['request_id']) ?? throw $e;

            return response()->json(['no' => $existing->number]);
        }

        $request->session()->push('orders', $order->number);
        $notifier->send($order->load(['items', 'user']));

        return response()->json(['no' => $order->number], 201);
    } // End Method

    public function Success(Request $request, ?string $order = null)
    {
        $record = $order ? Order::with('items')->where('number', $order)->first() : null;
        $record = $record && $this->mayView($request, $record) ? $record : null;

        return Storefront::view('order_success', [], array_filter(['no' => $order]), ['order' => $record]);
    } // End Method

    public function Track(Request $request)
    {
        $data = $request->validate(['order' => ['required', 'string', 'max:30'], 'contact' => ['required', 'string', 'max:190']]);

        $record = Order::with('items')->where('number', mb_strtoupper(ltrim(trim($data['order']), '#')))->first();
        $contact = trim($data['contact']);
        $matches = $record && (str_contains($contact, '@')
            ? mb_strtolower($contact) === mb_strtolower($record->email)
            : Phone::normalize($contact) === $record->phone);

        // One answer for "no such order" and "wrong contact", so order numbers cannot be probed.
        if (! $matches) {
            return response()->json(['message' => 'No order matches that Order ID with this phone or email.'], 404);
        }

        return response()->json($record->toStorefront());
    } // End Method

    /** The buyer's own account, or the browser session that placed it. */
    private function mayView(Request $request, Order $order): bool
    {
        return ($order->user_id !== null && $order->user_id === $request->user('web')?->id)
            || in_array($order->number, $request->session()->get('orders', []), true);
    } // End Method

    private function repeat(Request $request, string $requestId): ?Order
    {
        $order = Order::where('request_id', $requestId)->first();

        if ($order && ! $this->mayView($request, $order)) {
            throw ValidationException::withMessages(['request_id' => 'Please reload the page and try again.']);
        }

        return $order;
    } // End Method
}
