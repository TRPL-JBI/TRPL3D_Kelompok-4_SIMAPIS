<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\TahunAjaran;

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
        if (config('app.env') === 'production') {
        	URL::forceScheme('https');
		URL::forceRootUrl(config('app.url'));
    	}

	// Label tahun ajaran aktif untuk header (di-cache per request, bukan antar request).
	View::composer('*', function ($view) {
		static $cache = [];
		$key = spl_object_id(request());
		if (!isset($cache[$key])) {
			$cache = [];
			try {
				$cache[$key] = Schema::hasTable('tahun_ajarans')
					? TahunAjaran::labelHeader()
					: 'Belum ada tahun ajaran aktif';
			} catch (\Throwable $e) {
				$cache[$key] = 'Belum ada tahun ajaran aktif';
			}
		}
		$view->with('headerTahunAjaran', $cache[$key]);
	});

	ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return rtrim(config('app.url'), '/') . '/reset-password/' . $token . '?email=' . urlencode($notifiable->getEmailForPasswordReset());
        });
    }
}
