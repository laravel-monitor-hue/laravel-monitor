<?php

namespace LaravelMonitor;

use Illuminate\Support\ServiceProvider;
use LaravelMonitor\Commands\MonitorStatusCommand;
use LaravelMonitor\Commands\SendHeartbeatCommand;

class LaravelMonitorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Config is deliberately NOT merged from a publishable file and has no
        // publishes() entry: the package owns it outright so the values can
        // never be overridden (or read) via a config/monitor.php in the app.
        $this->app['config']->set('monitor', require __DIR__ . '/../config/monitor.php');

        $this->app->singleton(MonitorManager::class, function ($app) {
            return new MonitorManager($app);
        });

        $this->app->alias(MonitorManager::class, 'laravel-monitor');
    }

    public function boot(): void
    {
        // No publishes() here on purpose — the configuration stays private
        // to this package. See register() above.

        $this->commands([
            MonitorStatusCommand::class,
            SendHeartbeatCommand::class,
        ]);
    }
}
