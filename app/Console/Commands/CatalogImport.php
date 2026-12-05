<?php

namespace App\Console\Commands;

use App\Services\CatalogImporter;
use Illuminate\Console\Command;

class CatalogImport extends Command
{
    protected $signature = 'catalog:import
        {file : JSON file in the normalised catalog shape}
        {--source= : Name of the data source, for example "startech"}
        {--images= : Folder that holds the image files referenced by the data}
        {--update : Overwrite products that were imported before}
        {--commit : Write to the database (without this, only a sample and checks are shown)}';

    protected $description = 'Preview or import a product catalog';

    public function handle(CatalogImporter $importer): int
    {
        $file = $this->argument('file');
        $source = $this->option('source');
        $catalog = is_file($file) ? json_decode(file_get_contents($file), true) : null;

        if (! is_array($catalog) || ! $source) {
            $this->error('Give a readable JSON file and --source=NAME.');

            return self::FAILURE;
        }

        $this->info(sprintf('%d categories, %d brands, %d products', count($catalog['categories'] ?? []), count($catalog['brands'] ?? []), count($catalog['products'] ?? [])));
        $this->table(['File field', 'Database'], [
            ['id', 'products.source_id'], ['name / sku', 'products.name / sku'], ['brand', 'brands'], ['cat / sub', 'categories'],
            ['price / oldPrice', 'products.price / old_price'], ['stock (-1 = pre-order)', 'products.stock / is_preorder'],
            ['specs', 'attributes, product_attribute_values'], ['images', 'product_images'], ['warranty, description, compat', 'products'],
        ]);
        $this->table(['id', 'sku', 'name', 'brand', 'category', 'price'], array_map(
            fn (array $p) => [$p['id'] ?? '', $p['sku'] ?? '', $p['name'] ?? '', $p['brand'] ?? '', ($p['cat'] ?? '').'/'.($p['sub'] ?? ''), $p['price'] ?? ''],
            array_slice($catalog['products'] ?? [], 0, 5),
        ));

        $errors = $importer->validate($catalog);

        foreach (array_slice($errors, 0, 20) as $error) {
            $this->warn($error);
        }

        $this->line(count($errors).' problem(s) found.');

        if (! $this->option('commit')) {
            $this->info('Preview only. Nothing was written. Add --commit to import.');

            return self::SUCCESS;
        }

        $report = $importer->import($catalog, $source, (bool) $this->option('update'), imageDir: $this->option('images'));
        $this->info("Created {$report['created']}, updated {$report['updated']}, skipped {$report['skipped']}, failed ".count($report['errors']).'. Details are in the log.');

        return $report['errors'] ? self::FAILURE : self::SUCCESS;
    }
}
