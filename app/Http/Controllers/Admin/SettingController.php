<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::query()->first();

        return Inertia::render('Admin/Setting/Index', [
            'setting' => $settings,
        ]);
    }

    public function update(Setting $setting, SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->file('image')) {
            $data['image'] = CommonHelper::uploadFile($request->file('image'), 'setting', $setting->image);

        } elseif (empty($data['image'])) {
            CommonHelper::removeOldFile("public/setting/$setting->image");
        }

        $setting->update($data);

        return back()->with('success', 'Setting updated successfully');
    }
}
