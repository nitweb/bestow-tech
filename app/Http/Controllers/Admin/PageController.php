<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function PageList()
    {
        return view('admin.backend.pages.pages_list', ['pages' => Page::orderByDesc('is_system')->orderBy('title')->paginate(30)]);
    } // End Method

    public function PageAdd()
    {
        return view('admin.backend.pages.pages_form', ['page' => new Page(['is_published' => true])]);
    } // End Method

    public function PageStore(Request $request)
    {
        $this->save($request, new Page);

        return redirect()->route('admin.page.list')->with('success', 'Page created.');
    } // End Method

    public function PageEdit(Page $page)
    {
        return view('admin.backend.pages.pages_form', compact('page'));
    } // End Method

    public function PageUpdate(Request $request, Page $page)
    {
        $this->save($request, $page);

        return redirect()->route('admin.page.list')->with('success', 'Page saved.');
    } // End Method

    public function PageDelete(Page $page)
    {
        if ($page->is_system) {
            return back()->with('error', 'Built-in pages cannot be deleted. Clear the text to show the original design.');
        }

        $page->delete();

        return redirect()->route('admin.page.list')->with('success', 'Page deleted.');
    } // End Method

    private function save(Request $request, Page $page): void
    {
        if (! $page->is_system) {
            $request->merge(['slug' => Str::slug($request->input('slug') ?: (string) $request->input('title'))]);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => $page->is_system ? ['exclude'] : ['required', 'max:120', Rule::unique('pages')->ignore($page->id)],
            'intro' => ['nullable', 'string', 'max:255'],
            'body' => [$page->is_system ? 'nullable' : 'required', 'string', 'max:50000'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        /* Built-in pages are always live; only custom ones can be hidden or listed in the footer. */
        if (! $page->is_system) {
            $data += ['is_published' => $request->boolean('is_published'), 'show_in_footer' => $request->boolean('show_in_footer')];
        }

        $page->fill($data)->save();
    } // End Method
}
