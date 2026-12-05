<?php

namespace Database\Seeders;

use App\Services\CatalogImporter;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    /**
     * Development catalog. Records are flagged as demo; existing ones are never overwritten.
     */
    public function run(CatalogImporter $importer): void
    {
        $catalog = json_decode(file_get_contents(database_path('data/catalog.json')), true, flags: JSON_THROW_ON_ERROR);
        $report = $importer->import($catalog, 'demo', demo: true);

        $this->command?->info("Demo catalog: {$report['created']} created, {$report['skipped']} already present, ".count($report['errors']).' failed.');
    }
}
