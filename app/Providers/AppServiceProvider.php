<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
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

        // 📊 Global data (AMAN)
        if (Schema::hasTable('scan_logs')) {
            View::share('global_total_scans', ScanLog::count());
        } else {
            View::share('global_total_scans', 0);
        }
    }
}