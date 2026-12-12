<?php

namespace App\Providers;

use App\View\Composers\SidebarNavigationComposer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());

        $slowQueryThresholdMs = (int) config('database.slow_query_threshold_ms', 500);
        if ($slowQueryThresholdMs > 0) {
            DB::whenQueryingForLongerThan($slowQueryThresholdMs, function (Connection $connection) use ($slowQueryThresholdMs) {
                Log::warning('Database queries exceeded threshold during request.', [
                    'connection' => $connection->getName(),
                    'threshold_ms' => $slowQueryThresholdMs,
                    'url' => request()->fullUrl(),
                ]);
            });
        }

        $publicUrl = config('app.public_url');

        if ($publicUrl) {
            $publicUrl = rtrim($publicUrl, '/');
            URL::forceRootUrl($publicUrl);
            URL::forceScheme(parse_url($publicUrl, PHP_URL_SCHEME) ?: 'https');
        } elseif (app()->environment('production')) {
            URL::forceScheme('https');
        }

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Notifikasi Reset Password - Portal Magang Banjarmasin')
                ->view('emails.reset-password', ['url' => $url, 'user' => $notifiable]);
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifikasi Alamat Email - Portal Magang Banjarmasin')
                ->view('emails.verify-email', ['url' => $url, 'user' => $notifiable]);
        });

        View::composer([
            'layouts.app',
            'layouts.navigation',
            'layouts.partials._mobile-bottom-nav',
        ], SidebarNavigationComposer::class);
    }
}
