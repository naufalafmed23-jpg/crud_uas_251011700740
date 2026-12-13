<?php
namespace App\Providers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $lockFile = storage_path('app/seeded.lock');

        if (!file_exists($lockFile)) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);
                file_put_contents($lockFile, now()->toDateTimeString());
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}