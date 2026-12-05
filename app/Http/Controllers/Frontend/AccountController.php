<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Phone;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function Dashboard(Request $request)
    {
        return $this->screen('account', $request, [
            'addressCount' => $request->user()->addresses()->count(),
            'orders' => $request->user()->orders()->with('items')->take(3)->get(),
        ]);
    } // End Method

    public function Profile(Request $request)
    {
        return $this->screen('account_profile', $request, ['defaultAddress' => $request->user()->addresses()->with(['district', 'area'])->first()]);
    } // End Method

    public function ProfileEdit(Request $request)
    {
        return $this->screen('account_profile_edit', $request);
    } // End Method

    public function ProfileUpdate(Request $request)
    {
        $user = $request->user();
        $request->merge(['phone' => Phone::normalize($request->input('phone')), 'email' => mb_strtolower((string) $request->input('email'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['required', 'regex:'.Phone::PATTERN, Rule::unique(User::class)->ignore($user->id)],
        ], ['phone.regex' => 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).']);

        // Changing the sign-in email asks for the password, so a borrowed session cannot take over the account.
        if ($data['email'] !== $user->email) {
            $request->validate(['current_password' => ['required', 'current_password:web']]);
            $user->email_verified_at = null;
        }

        $user->fill($data)->save();

        return redirect()->route('frontend.account.profile')->with('success', 'Your profile was saved.');
    } // End Method

    public function AvatarStore(Request $request)
    {
        $request->validate(['avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:max_width=6000,max_height=6000']]);

        $user = $request->user();
        $this->deleteAvatar($user);
        $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);

        return back()->with('success', 'Profile photo updated.');
    } // End Method

    public function AvatarDelete(Request $request)
    {
        $this->deleteAvatar($request->user());
        $request->user()->update(['avatar' => null]);

        return back()->with('success', 'Profile photo removed.');
    } // End Method

    public function Orders(Request $request)
    {
        return $this->screen('account_orders', $request, ['orders' => $request->user()->orders()->with('items')->paginate(15)]);
    } // End Method

    public function OrderDetail(Request $request, string $order)
    {
        // Looked up through the customer, so another person's order number is simply not found.
        return $this->screen('account_order', $request, ['order' => $request->user()->orders()->with('items')->where('number', $order)->firstOrFail()]);
    } // End Method

    public function Settings(Request $request)
    {
        return $this->screen('account_settings', $request);
    } // End Method

    public function SettingsUpdate(Request $request)
    {
        $request->user()->update([
            'email_offers' => $request->boolean('email_offers'),
            'sms_updates' => $request->boolean('sms_updates'),
        ]);

        return back()->with('success', 'Your preferences were saved.');
    } // End Method

    public function Destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password:web']]);

        $user = $request->user();
        Auth::guard('web')->logout();
        $this->deleteAvatar($user);
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('frontend.home')->with('success', 'Your account was deleted.');
    } // End Method

    private function screen(string $page, Request $request, array $data = [])
    {
        return Storefront::view($page, [], [], $data + ['user' => $request->user()]);
    } // End Method

    private function deleteAvatar(User $user): void
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
    } // End Method
}
