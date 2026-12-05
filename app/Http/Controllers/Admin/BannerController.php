<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BannerController extends Controller
{
    use HandlesUploads;

    public function BannerList()
    {
        return view('admin.backend.banners.banners_list', ['banners' => Banner::orderBy('placement')->orderBy('sort')->orderBy('id')->get()]);
    } // End Method

    public function BannerAdd()
    {
        return view('admin.backend.banners.banners_form', ['banner' => new Banner(['placement' => 'hero', 'tone' => 'sand', 'sort' => 10, 'is_active' => true])]);
    } // End Method

    public function BannerStore(Request $request)
    {
        $this->save($request, new Banner);

        return redirect()->route('admin.banner.list')->with('success', 'Banner created.');
    } // End Method

    public function BannerEdit(Banner $banner)
    {
        return view('admin.backend.banners.banners_form', compact('banner'));
    } // End Method

    public function BannerUpdate(Request $request, Banner $banner)
    {
        $this->save($request, $banner);

        return redirect()->route('admin.banner.list')->with('success', 'Banner saved.');
    } // End Method

    public function BannerDelete(Banner $banner)
    {
        $this->removeImage($banner->image);
        $banner->delete();

        return redirect()->route('admin.banner.list')->with('success', 'Banner deleted.');
    } // End Method

    private function save(Request $request, Banner $banner): void
    {
        $data = $request->validate([
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'eyebrow' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'text' => ['nullable', 'string', 'max:200'],
            'button_label' => ['nullable', 'string', 'max:40'],
            'link' => ['required', 'max:255', Banner::LINK_RULE],
            'tone' => ['required', Rule::in(array_keys(Banner::TONES))],
            'sort' => ['required', 'integer', 'min:0', 'max:999'],
            'image' => [$banner->exists ? 'nullable' : 'required', ...$this->imageRules()],
        ], ['link.regex' => 'Start the link with / for a page on this site, or with https://']);

        if ($request->hasFile('image')) {
            $this->removeImage($banner->image);
            $data['image'] = $this->storeImage($request->file('image'), 'banners');
        } else {
            unset($data['image']);
        }

        $banner->fill($data + ['is_active' => $request->boolean('is_active')])->save();
    } // End Method
}
