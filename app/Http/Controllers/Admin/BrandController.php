<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    use HandlesUploads;

    public function BrandList()
    {
        return view('admin.backend.brands.brands_list', ['brands' => Brand::withCount('products')->orderBy('name')->paginate(30)]);
    } // End Method

    public function BrandAdd()
    {
        return view('admin.backend.brands.brands_add', ['brand' => new Brand]);
    } // End Method

    public function BrandStore(Request $request)
    {
        $this->save($request, new Brand);

        return redirect()->route('admin.brand.list')->with('success', 'Brand created.');
    } // End Method

    public function BrandEdit(Brand $brand)
    {
        return view('admin.backend.brands.brands_edit', compact('brand'));
    } // End Method

    public function BrandUpdate(Request $request, Brand $brand)
    {
        $this->save($request, $brand);

        return redirect()->route('admin.brand.list')->with('success', 'Brand saved.');
    } // End Method

    public function BrandDelete(Brand $brand)
    {
        if ($brand->products()->withTrashed()->exists()) {
            return back()->with('error', 'This brand still has products. Disable it instead.');
        }

        $this->removeImage($brand->logo);
        $brand->delete();

        return redirect()->route('admin.brand.list')->with('success', 'Brand deleted.');
    } // End Method

    private function save(Request $request, Brand $brand): void
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: (string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'max:120', Rule::unique('brands')->ignore($brand->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'logo' => ['nullable', ...$this->imageRules()],
        ]);

        if ($request->hasFile('logo')) {
            $this->removeImage($brand->logo);
            $data['logo'] = $this->storeImage($request->file('logo'), 'brands');
        } else {
            unset($data['logo']);
        }

        $brand->fill($data + ['is_active' => $request->boolean('is_active')])->save();
    } // End Method
}
