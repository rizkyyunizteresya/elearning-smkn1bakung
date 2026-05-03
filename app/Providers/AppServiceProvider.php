<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tidak perlu daftarkan observer di sini
        // Sudah didaftarkan langsung di masing-masing Model
    }
}