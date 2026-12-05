<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\Site;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use HandlesUploads;

    public function SettingEdit()
    {
        return view('admin.backend.settings.settings_edit', ['groups' => config('site.groups'), 'values' => Site::all()]);
    } // End Method

    public function SettingUpdate(Request $request)
    {
        $rules = ['logo' => ['nullable', ...$this->imageRules()]];

        foreach (config('site.groups') as $fields) {
            foreach ($fields as $key => [, $type]) {
                $rules[$key] = ['nullable', 'string', ...match ($type) {
                    'email' => ['email', 'max:190'],
                    'url' => ['url:https', 'max:255'],
                    'link' => ['max:255', Banner::LINK_RULE],
                    'textarea' => ['max:500'],
                    default => ['max:255'],
                }];
            }
        }

        $data = $request->validate($rules);
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $this->removeImage(Site::get('logo'));
            $data['logo'] = $this->storeImage($request->file('logo'), 'site');
        }

        Site::save($data);

        return back()->with('success', 'Settings saved.');
    } // End Method
}
