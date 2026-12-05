<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogFeed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    use HandlesUploads;

    public function ProductList(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $products = Product::with(['brand', 'category.parent', 'images'])
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%")))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.backend.products.products_list', compact('products', 'search'));
    } // End Method

    public function ProductAdd()
    {
        return view('admin.backend.products.products_add', $this->options() + ['product' => new Product]);
    } // End Method

    public function ProductStore(Request $request)
    {
        $this->save($request, new Product);

        return redirect()->route('admin.product.list')->with('success', 'Product created.');
    } // End Method

    public function ProductEdit(Product $product)
    {
        return view('admin.backend.products.products_edit', $this->options() + ['product' => $product->load(['images', 'values.attribute'])]);
    } // End Method

    public function ProductUpdate(Request $request, Product $product)
    {
        $this->save($request, $product);

        return redirect()->route('admin.product.edit', $product)->with('success', 'Product saved.');
    } // End Method

    public function ProductDelete(Product $product)
    {
        // Soft delete: later order history keeps pointing at the record.
        $product->delete();

        return redirect()->route('admin.product.list')->with('success', 'Product deleted.');
    } // End Method

    private function options(): array
    {
        return [
            'departments' => Category::topLevel()->with('children')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ];
    } // End Method

    private function save(Request $request, Product $product): void
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: (string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'max:220', Rule::unique('products')->ignore($product->id)],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products')->ignore($product->id)],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNotNull('parent_id')],
            'brand_id' => ['required', Rule::exists('brands', 'id')],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
            'old_price' => ['nullable', 'integer', 'gt:price', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'warranty' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:20000'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'specs' => ['nullable', 'string', 'max:10000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => $this->imageRules(),
            'remove_images' => ['nullable', 'array'],
        ]);

        $specs = $this->parseSpecs($data['specs'] ?? '');

        DB::transaction(function () use ($request, $product, $data, $specs) {
            $product->fill(collect($data)->except(['specs', 'images', 'remove_images'])->all() + [
                'is_active' => $request->boolean('is_active'),
                'is_preorder' => $request->boolean('is_preorder'),
            ]);
            $product->published_at ??= now();
            $product->save();
            $product->syncSpecs($specs);

            foreach ($product->images()->whereIn('id', $data['remove_images'] ?? [])->get() as $image) {
                $this->removeImage($image->path);
                $image->delete();
            }

            $sort = (int) $product->images()->max('sort_order');

            foreach ($request->file('images', []) as $file) {
                $product->images()->create(['path' => $this->storeImage($file, 'products'), 'sort_order' => ++$sort]);
            }

            // Image and specification rows do not touch the product itself.
            $product->touch();
        });

        CatalogFeed::forget();
    } // End Method

    /** One "Name: value" pair per line. */
    private function parseSpecs(string $text): array
    {
        $specs = $seen = [];

        foreach (preg_split('/\R/', $text) as $number => $line) {
            if (trim($line) === '') {
                continue;
            }

            [$name, $value] = array_map('trim', explode(':', $line, 2) + [1 => '']);

            if ($name === '' || $value === '' || mb_strlen($name) > 100 || mb_strlen($value) > 255) {
                throw ValidationException::withMessages(['specs' => 'Line '.($number + 1).' must look like "Name: value".']);
            }

            if (isset($seen[mb_strtolower($name)])) {
                throw ValidationException::withMessages(['specs' => "\"{$name}\" is listed twice."]);
            }

            $seen[mb_strtolower($name)] = true;
            $specs[$name] = $value;
        }

        return $specs;
    } // End Method
}
