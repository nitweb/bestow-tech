<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function CouponList()
    {
        return view('admin.backend.coupons.coupons_list', ['coupons' => Coupon::latest('id')->paginate(30)]);
    } // End Method

    public function CouponAdd()
    {
        return view('admin.backend.coupons.coupons_form', ['coupon' => new Coupon]);
    } // End Method

    public function CouponStore(Request $request)
    {
        $this->save($request, new Coupon);

        return redirect()->route('admin.coupon.list')->with('success', 'Coupon created.');
    } // End Method

    public function CouponEdit(Coupon $coupon)
    {
        return view('admin.backend.coupons.coupons_form', compact('coupon'));
    } // End Method

    public function CouponUpdate(Request $request, Coupon $coupon)
    {
        $this->save($request, $coupon);

        return redirect()->route('admin.coupon.list')->with('success', 'Coupon saved.');
    } // End Method

    public function CouponDelete(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupon.list')->with('success', 'Coupon deleted.');
    } // End Method

    private function save(Request $request, Coupon $coupon): void
    {
        $request->merge(['code' => mb_strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'regex:/^[A-Z0-9_-]{3,40}$/', Rule::unique('coupons')->ignore($coupon->id)],
            'type' => ['required', 'in:percent,flat'],
            'value' => ['required', 'integer', 'min:1', $request->input('type') === 'percent' ? 'max:90' : 'max:1000000'],
            'max_discount' => ['nullable', 'integer', 'min:1'],
            'min_spend' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', ...($request->filled('starts_at') ? ['after:starts_at'] : [])],
        ], ['code.regex' => 'Use 3 to 40 letters, numbers, dashes or underscores.']);

        $data['min_spend'] ??= 0;

        $coupon->fill($data + ['is_active' => $request->boolean('is_active')])->save();
    } // End Method
}
