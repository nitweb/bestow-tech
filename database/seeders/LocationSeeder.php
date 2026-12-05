<?php

namespace Database\Seeders;

use App\Models\DeliveryZone;
use App\Models\District;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Districts, areas and delivery zones. Existing charges and assignments are kept.
     */
    public function run(): void
    {
        $zones = collect(config('delivery.zones'))->map(
            fn (array $zone, string $slug) => DeliveryZone::firstOrCreate(['slug' => $slug], $zone)
        );

        $locations = json_decode(file_get_contents(database_path('data/bd-locations.json')), true, flags: JSON_THROW_ON_ERROR);
        $now = now();

        foreach ($locations as $name => $areas) {
            $district = District::firstOrCreate(
                ['name' => $name],
                ['delivery_zone_id' => $zones[config("delivery.districts.{$name}", 'outside')]->id],
            );

            $district->areas()->insertOrIgnore(array_map(
                fn (string $area) => ['district_id' => $district->id, 'name' => $area, 'created_at' => $now, 'updated_at' => $now],
                $areas,
            ));
        }
    }
}
