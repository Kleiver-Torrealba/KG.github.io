<?php

namespace App\Providers;

use App\View\QuotationOverview;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['admin.dashboard', 'vendedor.dashboard'], QuotationOverview::class);
    }
}
