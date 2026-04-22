<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ScanLog;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 🕒 Timezone Indonesia
        date_default_timezone_set('Asia/Jakarta');

        // 📊 Global data
        View::share('global_total_scans', ScanLog::count());
    }
}