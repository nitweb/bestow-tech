<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function EnquiryList(Request $request)
    {
        $type = array_key_exists((string) $request->query('type'), Enquiry::TYPES) ? $request->query('type') : null;

        return view('admin.backend.enquiries.enquiries_list', [
            'type' => $type,
            'enquiries' => Enquiry::when($type, fn ($q) => $q->where('type', $type))->latest('id')->paginate(30)->withQueryString(),
        ]);
    } // End Method

    public function EnquiryShow(Enquiry $enquiry)
    {
        return view('admin.backend.enquiries.enquiries_show', compact('enquiry'));
    } // End Method

    public function EnquiryHandle(Enquiry $enquiry)
    {
        $enquiry->update(['handled_at' => $enquiry->handled_at ? null : now()]);

        return back()->with('success', $enquiry->handled_at ? 'Marked as handled.' : 'Marked as new.');
    } // End Method

    public function EnquiryDelete(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiry.list')->with('success', 'Deleted.');
    } // End Method
}
