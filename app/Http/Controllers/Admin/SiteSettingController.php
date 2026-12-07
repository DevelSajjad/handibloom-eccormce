<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.website', [
            'settings' => SiteSetting::current(),
            'socials' => SiteSetting::SOCIALS,
        ]);
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::current();

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'whatsapp' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => ['nullable', 'string', 'max:300'],
            'hours' => ['nullable', 'string', 'max:120'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'youtube' => ['nullable', 'string', 'max:255'],
            'tiktok' => ['nullable', 'string', 'max:255'],
            'pinterest' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'map_embed' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg,ico', 'max:1024'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number.',
            'whatsapp.regex' => 'Enter a valid Bangladeshi mobile number.',
            'logo.max' => 'Keep the logo under 2 MB.',
            'favicon.max' => 'Keep the favicon under 1 MB.',
        ]);

        foreach (['logo', 'favicon'] as $asset) {
            if ($request->boolean('remove_'.$asset)) {
                $this->forget($settings, $asset);
                $settings->{$asset} = null;
            }

            if ($request->hasFile($asset)) {
                $this->forget($settings, $asset);
                $settings->{$asset} = $request->file($asset)->store('brand', 'public');
            }
        }

        $settings->fill(collect($data)->except(['logo', 'favicon'])->all());
        $settings->save();

        return response()->json([
            'message' => 'Website settings saved.',
            'logo' => $settings->logoUrl(),
            'favicon' => $settings->faviconUrl(),
        ]);
    }

    protected function forget(SiteSetting $settings, string $asset): void
    {
        $path = $settings->{$asset};

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
