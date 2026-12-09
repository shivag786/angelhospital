<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Speciality;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Values saved from Admin > Site Settings override config/hospital.php.
        try {
            foreach (Setting::allCached() as $key => $value) {
                if ($value !== null && $value !== '' && $value !== []) {
                    config(["hospital.$key" => $value]);
                }
            }
        } catch (\Throwable $e) {
            // Database not migrated yet (e.g. during the first `php artisan migrate`).
        }

        // Speciality list for the navbar dropdown and footer on every public page.
        View::composer('layouts.app', function ($view) {
            static $specialities;
            $specialities ??= Speciality::active()->get(['id', 'name', 'slug', 'icon']);

            $view->with('navSpecialities', $specialities);
        });
    }
}
