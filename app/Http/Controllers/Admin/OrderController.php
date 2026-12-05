<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderManager;
use App\Services\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function OrderList(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status');
        $payment = (string) $request->query('payment');

        $orders = Order::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('number', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->when($status === 'cancelled', fn ($q) => $q->whereNotNull('cancelled_at'))
            ->when(ctype_digit($status), fn ($q) => $q->whereNull('cancelled_at')->where('stage', (int) $status))
            ->when(isset(Order::PAYMENT_STATUSES[$payment]), fn ($q) => $q->where('payment_status', $payment))
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.backend.orders.orders_list', compact('orders', 'search', 'status', 'payment'));
    } // End Method

    public function OrderShow(Order $order)
    {
        return view('admin.backend.orders.orders_show', ['order' => $order->load(['items', 'events.admin', 'user'])]);
    } // End Method

    public function OrderInvoice(Order $order)
    {
        return view('admin.backend.orders.orders_invoice', ['order' => $order->load('items')]);
    } // End Method

    public function OrderStatus(Request $request, Order $order, OrderManager $manager, OrderNotifier $notifier)
    {
        $data = $request->validate(['stage' => ['required', 'integer', 'between:0,'.Order::DELIVERED]]);

        if ($manager->setStage($order, (int) $data['stage'], $request->user('admin'))) {
            $notifier->send($order->fresh(['items', 'user']));
        }

        return back()->with('success', 'Order status saved.');
    } // End Method

    public function OrderPayment(Request $request, Order $order, OrderManager $manager)
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $manager->setPayment($order, $data['payment_status'], $data['payment_reference'] ?? null, $data['admin_note'] ?? null, $request->user('admin'));

        return back()->with('success', 'Payment details saved.');
    } // End Method

    public function OrderCancel(Request $request, Order $order, OrderManager $manager, OrderNotifier $notifier)
    {
        $manager->cancel($order, $request->user('admin'));
        $notifier->send($order->fresh(['items', 'user']));

        return back()->with('success', 'Order cancelled and stock returned.');
    } // End Method
}
