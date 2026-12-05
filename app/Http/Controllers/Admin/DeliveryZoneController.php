<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    public function ZoneList()
    {
        return view('admin.backend.delivery.delivery_list', ['zones' => DeliveryZone::withCount('districts')->orderBy('charge')->get()]);
    } // End Method

    public function ZoneUpdate(Request $request, DeliveryZone $zone)
    {
        $zone->update($request->validate([
            'name' => ['required', 'string', 'max:60'],
            'charge' => ['required', 'integer', 'min:0', 'max:100000'],
        ]));

        return back()->with('success', "{$zone->name} saved.");
    } // End Method
}
