<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    private array $allowedSettings = [
        'website_name',
        'tagline',
        'website_description',
        'logo_url',
        'favicon_url',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'tiktok_url',
        'linkedin_url',
        'language',
        'timezone',
        'date_format',
        'currency',
        'mail_from_name',
        'mail_from_address',
        'appointment_notifications',
        'contact_notifications',
        'maintenance_mode',
        'cookie_notice',
    ];

    public function index()
    {
        $settings = GeneralSetting::pluck('value', 'key');

        return response()->json([
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $rules = [
            'settings' => ['required', 'array'],
        ];

        foreach ($this->allowedSettings as $key) {
            $rules["settings.$key"] = ['nullable', 'string', 'max:10000'];
        }

        $validated = $request->validate($rules);

        foreach ($validated['settings'] as $key => $value) {
            if (!in_array($key, $this->allowedSettings, true)) {
                continue;
            }

            GeneralSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            'message' => 'General settings saved successfully.',
            'settings' => GeneralSetting::pluck('value', 'key'),
        ]);
    }
}