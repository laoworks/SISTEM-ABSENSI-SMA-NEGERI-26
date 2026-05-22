<?php

namespace App\Helpers;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Cache;

class Helper
{
    /**
     * Get setting value from database
     */
    public static function setting($key, $default = null)
    {
        try {
            // Clear cache dulu untuk testing
            Cache::forget("setting_{$key}");

            $setting = Pengaturan::where('key', $key)->first();
            if ($setting && $setting->value) {
                return $setting->value;
            }
            return $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Get main logo URL
     */
    public static function logo()
    {
        $logo = self::setting('logo_app');
        if ($logo && $logo != '') {
            return asset($logo);
        }
        return null;
    }

    /**
     * Get small logo URL
     */
    public static function logoSmall()
    {
        $logo = self::setting('logo_small');
        if ($logo && $logo != '') {
            return asset($logo);
        }
        return null;
    }

    /**
     * Get dashboard logo URL
     */
    public static function logoDashboard()
    {
        $logo = self::setting('logo_dashboard');
        if ($logo && $logo != '') {
            return asset($logo);
        }
        return null;
    }

    /**
     * Get favicon URL
     */
    public static function favicon()
    {
        $favicon = self::setting('favicon');
        if ($favicon && $favicon != '') {
            return asset($favicon);
        }
        // Return default favicon if exists
        if (file_exists(public_path('favicon.ico'))) {
            return asset('favicon.ico');
        }
        // Return default emoji favicon jika tidak ada
        return 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y=".9em" font-size="90">📸</text></svg>';
    }

    /**
     * Get application name
     */
    public static function appName()
    {
        return self::setting('app_name', 'Sistem Absensi Selfie');
    }

    /**
     * Get primary color
     */
    public static function primaryColor()
    {
        return self::setting('primary_color', '#6366f1');
    }

    /**
     * Get secondary color
     */
    public static function secondaryColor()
    {
        return self::setting('secondary_color', '#10b981');
    }

    /**
     * Clear all settings cache
     */
    public static function clearCache()
    {
        $keys = [
            'logo_app',
            'logo_small',
            'logo_dashboard',
            'favicon',
            'app_name',
            'primary_color',
            'secondary_color'
        ];
        foreach ($keys as $key) {
            Cache::forget("setting_{$key}");
        }
        Cache::forget('all_settings');
    }
}
