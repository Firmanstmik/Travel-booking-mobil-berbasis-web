<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Setting;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Check if settings table exists before querying
        if (Schema::hasTable('settings')) {
            try {
                // Mengambil pengaturan pertama dari database (header_logo, footer_logo, copyright_text)
                $settings = Setting::first();
                
                // Membagikan data ini ke seluruh tampilan yang menggunakan layout
                View::share('settings', $settings);
            } catch (\Exception $e) {
                // If there's an error, share null settings
                View::share('settings', null);
            }
        } else {
            // If table doesn't exist, share null settings
            View::share('settings', null);
        }
    }
}

