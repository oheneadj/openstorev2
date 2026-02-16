<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('local', 'testing') && class_exists(\Laravel\Dusk\DuskServiceProvider::class)) {
            $this->app->register(\Laravel\Dusk\DuskServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        if (app()->isProduction()) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \App\Models\Payment::observe(\App\Observers\PaymentObserver::class);
        \App\Models\SaleItem::observe(\App\Observers\SaleItemObserver::class);
        \App\Models\Sale::observe(\App\Observers\SaleObserver::class);
        \App\Models\Business::observe(\App\Observers\BusinessObserver::class);
        
        \Illuminate\Support\Facades\Event::subscribe(\App\Listeners\LogAuthentication::class);
        \Illuminate\Support\Facades\Event::subscribe(\App\Listeners\LogImpersonation::class);

        // Performance Monitoring: Log Slow Queries (>100ms)
        DB::listen(function ($query) {
            if ($query->time > 100) {
                try {
                    DB::table('performance_metrics')->insert([
                        'type' => 'query',
                        'endpoint' => request()->fullUrl(), // Context of where the query happened
                        'method' => request()->method(),
                        'duration_ms' => $query->time,
                        'context' => json_encode([
                            'sql' => $query->sql,
                            'bindings' => $query->bindings,
                            'connection' => $query->connectionName,
                        ]),
                        'created_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    // Fail silently
                }
            }
        });
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
