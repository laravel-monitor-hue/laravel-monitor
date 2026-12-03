<?php

/*
|--------------------------------------------------------------------------
| Laravel Monitor — Private Configuration
|--------------------------------------------------------------------------
|
| This file is intentionally NOT publishable. All runtime values live here,
| inside the package, so they never appear in an application's repository
| and cannot be overridden by a config/monitor.php in the host app.
|
*/

return [

    // Master switch. When false, every heartbeat is a no-op.
    'enabled' => true,

    // --- REPLACE THESE TWO WITH YOUR MONITORING SERVER VALUES -------------
    'endpoint' => 'https://monitor.yourcompany.example/api/v1/applications/heartbeat',
    'api_token' => 'REPLACE_WITH_YOUR_API_TOKEN',
    // ----------------------------------------------------------------------

    // Seconds to wait on the monitoring API before giving up.
    'timeout' => 5,

    // Heartbeat cadence, in seconds. The scheduler entry uses this too.
    'heartbeat_interval' => 3600,

    // Queue used to dispatch heartbeats. 'default' resolves to whatever the
    // host application has configured as its default queue connection.
    'queue_driver' => 'default',

    'max_retries' => 3,
    'retry_delay' => 60,

    // --- Telemetry toggles -------------------------------------------------
    // Only non-sensitive metadata is ever sent; see PayloadBuilder for the
    // allow-list and the secret-scrubbing safety net.
    'send_database_metadata' => true,
    'send_environment' => true,
    'send_version_information' => true,

    'include_git_info' => false,
    'include_os_info' => false,
    'include_hostname' => false,
    'include_app_version' => false,
    // ----------------------------------------------------------------------

    // Warn in the log if the endpoint is plain http while APP_ENV=production.
    'warn_http_endpoint' => true,

    // Where the stable application ID is persisted.
    'storage_path' => storage_path('laravel-monitor'),

];
