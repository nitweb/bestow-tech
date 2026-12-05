<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function Store(Request $request, string $type)
    {
        if ($request->has('phone')) {
            $request->merge(['phone' => Phone::normalize($request->string('phone'))]);
        }

        $person = [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:'.Phone::PATTERN],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];

        $data = $request->validate(match ($type) {
            'contact' => $person + ['email' => ['required', 'email', 'max:190'], 'subject' => ['required', 'string', 'max:150']],
            'complaint' => $person + [
                'type' => ['required', Rule::in(Enquiry::REQUEST_TYPES)],
                'order' => ['nullable', 'string', 'max:60'],
                'product' => ['nullable', 'string', 'max:150'],
            ],
            'newsletter' => ['email' => ['required', 'email', 'max:190']],
        }, ['phone.regex' => 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).']);

        if ($type === 'newsletter') {
            // The same answer either way, so nobody can test which addresses are subscribed.
            Enquiry::firstOrCreate(['type' => 'newsletter', 'email' => mb_strtolower($data['email'])]);
        } else {
            if ($type === 'complaint') {
                $data['subject'] = $data['type'];
                $data['order_ref'] = $data['order'] ?? null;
            }

            Enquiry::create(['type' => $type] + collect($data)->except(['type', 'order'])->all());
        }

        return response()->json(['ok' => true]);
    } // End Method
}
