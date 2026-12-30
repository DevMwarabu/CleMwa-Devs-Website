<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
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
        Vite::prefetch(concurrency: 3);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Portfolio calendar notes: a few per visitor per hour, and a daily cap overall.
        RateLimiter::for('visitor-notes', function (Request $request) {
            return [
                Limit::perMinute(2)->by('vn-m|'.$request->ip()),
                Limit::perHour(6)->by('vn-h|'.$request->ip()),
                Limit::perDay(200)->by('vn-all'),
            ];
        });

        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower(trim(is_string($request->input('email')) ? $request->input('email') : ''));
            $limits = [
                Limit::perMinute(5)->by('login|'.$request->ip().'|'.$email),
                Limit::perMinute(20)->by('login-ip|'.$request->ip()),
            ];

            // Guessing one account's password from many addresses. An address that account has signed in from
            // before is not counted, so an attack never locks the real person out.
            if ($email !== '' && ! $this->hasSignedInFrom($email, (string) $request->ip())) {
                $limits[] = Limit::perHour(20)->by('login-email|'.$email);
            }

            return $limits;
        });

        // Contact, newsletter and password reset forms, open to anyone.
        RateLimiter::for('public-forms', function (Request $request) {
            return [
                Limit::perMinute(5)->by('pf-m|'.$request->ip()),
                Limit::perHour(20)->by('pf-h|'.$request->ip()),
            ];
        });

        \Illuminate\Support\Facades\View::composer('components.footer', function ($view) {
            $view->with('footerServices', \App\Models\Service::limit(5)->get());
            $view->with('footerProducts', \App\Models\FlagshipProduct::limit(4)->get());
            $view->with('isHiring', \App\Models\JobListing::count() > 0);
            $view->with('footerContact', \App\Models\ContactSetting::first());
            $view->with('footerOffice', \App\Models\OfficeLocation::where('is_primary', true)->first()
                ?? \App\Models\OfficeLocation::orderBy('order_column')->first());
            $view->with('footerAbout', \App\Models\AboutSetting::first());
            $view->with('foundedEvent', \App\Models\TimelineEvent::orderBy('order_column')->first());
        });
    }

    private function hasSignedInFrom(string $email, string $ip): bool
    {
        $userId = User::where('email', $email)->value('id');

        return $userId !== null && AuditLog::where('action', 'auth.login')
            ->where('result', 'success')
            ->where('resource_id', $userId)
            ->where('ip_address', $ip)
            ->exists();
    }
}
