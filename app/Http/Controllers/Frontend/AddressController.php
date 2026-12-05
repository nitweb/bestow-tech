<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Area;
use App\Models\District;
use App\Support\Phone;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
    private const LIMIT = 10;

    public function Index(Request $request)
    {
        $addresses = $request->user()->addresses()->with(['district', 'area'])->get();

        return Storefront::view('account_addresses', [], [], [
            'user' => $request->user(),
            'addresses' => $addresses,
            'editing' => $addresses->firstWhere('id', $request->integer('edit')),
            'districts' => District::orderBy('name')->pluck('name'),
        ]);
    } // End Method

    public function Store(Request $request)
    {
        if ($request->user()->addresses()->count() >= self::LIMIT) {
            return back()->with('error', 'You can save up to '.self::LIMIT.' addresses. Remove one first.');
        }

        $this->save($request, new Address);

        return redirect()->route('frontend.account.addresses')->with('success', 'Address saved.');
    } // End Method

    public function Update(Request $request, int $address)
    {
        $this->save($request, $this->own($request, $address));

        return redirect()->route('frontend.account.addresses')->with('success', 'Address saved.');
    } // End Method

    public function MakeDefault(Request $request, int $address)
    {
        $record = $this->own($request, $address);

        DB::transaction(function () use ($request, $record) {
            $request->user()->addresses()->update(['is_default' => false]);
            $record->update(['is_default' => true]);
        });

        return back()->with('success', 'Default address changed.');
    } // End Method

    public function Delete(Request $request, int $address)
    {
        $record = $this->own($request, $address);
        $record->delete();

        if ($record->is_default) {
            $request->user()->addresses()->first()?->update(['is_default' => true]);
        }

        return redirect()->route('frontend.account.addresses')->with('success', 'Address removed.');
    } // End Method

    /** Other customers' addresses behave as if they do not exist. */
    private function own(Request $request, int $id): Address
    {
        return $request->user()->addresses()->findOrFail($id);
    } // End Method

    private function save(Request $request, Address $address): void
    {
        $request->merge(['phone' => Phone::normalize($request->input('phone'))]);

        $data = $request->validate([
            'label' => ['required', Rule::in(Address::LABELS)],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:'.Phone::PATTERN],
            'district' => ['required', 'string', 'exists:districts,name'],
            'area' => ['required', 'string'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
        ], ['phone.regex' => 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).']);

        $district = District::where('name', $data['district'])->firstOrFail();
        $area = Area::where('district_id', $district->id)->where('name', $data['area'])->first()
            ?? throw ValidationException::withMessages(['area' => 'Choose an area in the selected district.']);

        $address->fill([
            'label' => $data['label'], 'name' => $data['name'], 'phone' => $data['phone'],
            'district_id' => $district->id, 'area_id' => $area->id, 'street' => $data['address'],
        ]);

        if (! $address->exists) {
            $address->is_default = ! $request->user()->addresses()->exists();
        }

        $request->user()->addresses()->save($address);
    } // End Method
}
