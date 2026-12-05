<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    use HandlesUploads;

    public const ICONS = ['desktop', 'laptop', 'cpu', 'monitor', 'tablet', 'camera', 'router', 'headphone', 'printer', 'ups'];

    public function CategoryList()
    {
        return view('admin.backend.categories.categories_list', [
            'departments' => Category::topLevel()->with(['children' => fn ($q) => $q->withCount('products')])->get(),
        ]);
    } // End Method

    public function CategoryAdd()
    {
        return view('admin.backend.categories.categories_add', $this->options(new Category));
    } // End Method

    public function CategoryStore(Request $request)
    {
        $this->save($request, new Category);

        return redirect()->route('admin.category.list')->with('success', 'Category created.');
    } // End Method

    public function CategoryEdit(Category $category)
    {
        return view('admin.backend.categories.categories_edit', $this->options($category));
    } // End Method

    public function CategoryUpdate(Request $request, Category $category)
    {
        $this->save($request, $category);

        return redirect()->route('admin.category.list')->with('success', 'Category saved.');
    } // End Method

    public function CategoryDelete(Category $category)
    {
        if ($category->children()->exists() || $category->products()->withTrashed()->exists()) {
            return back()->with('error', 'This category still holds subcategories or products. Disable it instead.');
        }

        $this->removeImage($category->image);
        $category->delete();

        return redirect()->route('admin.category.list')->with('success', 'Category deleted.');
    } // End Method

    private function options(Category $category): array
    {
        return [
            'category' => $category,
            'parents' => Category::topLevel()->whereKeyNot($category->id ?? 0)->get(),
            'icons' => self::ICONS,
        ];
    } // End Method

    private function save(Request $request, Category $category): void
    {
        $parent = $request->input('parent_id') ?: null;
        $request->merge(['parent_id' => $parent, 'slug' => Str::slug($request->input('slug') ?: (string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'max:120', Rule::unique('categories')->where(fn ($q) => $parent ? $q->where('parent_id', $parent) : $q->whereNull('parent_id'))->ignore($category->id)],
            'parent_id' => ['nullable', Rule::exists('categories', 'id')->whereNull('parent_id')],
            'icon' => ['nullable', Rule::in(self::ICONS)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', ...$this->imageRules()],
        ]);

        // Two levels only: a department with products or children cannot move under another.
        if ($category->exists && (int) $category->parent_id !== (int) $parent
            && ($category->children()->exists() || $category->products()->withTrashed()->exists())) {
            throw ValidationException::withMessages(['parent_id' => 'Move its subcategories and products first.']);
        }

        if ($request->hasFile('image')) {
            $this->removeImage($category->image);
            $data['image'] = $this->storeImage($request->file('image'), 'categories');
        } else {
            unset($data['image']);
        }

        $category->fill($data + ['is_active' => $request->boolean('is_active')])->save();
    } // End Method
}
