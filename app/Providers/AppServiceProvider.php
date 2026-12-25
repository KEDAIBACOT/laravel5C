<?php

namespace App\Providers;

use App\Support\Format;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Supaya view cukup menulis Format::rupiah(...).
        AliasLoader::getInstance()->alias('Format', Format::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
