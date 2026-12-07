<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $activeManualBook = null;
            $manualBookUrl = null;
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('manual_books')) {
                    $activeManualBook = \App\Models\ManualBook::active()->first();
                    if ($activeManualBook) {
                        $manualBookUrl = $activeManualBook->drive_url;
                    }
                } elseif (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                    $manualBookUrl = \App\Models\Setting::get('manual_book_url', '#');
                }
            } catch (\Throwable $e) {
                $activeManualBook = null;
                $manualBookUrl = null;
            }
            $view->with([
                'activeManualBook' => $activeManualBook,
                'manualBookUrl' => $manualBookUrl,
            ]);
        });

        if (app()->environment(['local', 'testing'])) {
            return;
        }

        $appUrl = (string) config('app.url');
        if ($appUrl !== '') {
            URL::forceRootUrl($appUrl);
            if (Str::startsWith($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }
    }
}
