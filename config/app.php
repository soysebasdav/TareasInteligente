<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'TaskFlow Pro',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? 'true', FILTER_VALIDATE_BOOL),
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'America/Bogota',
    'session' => [
        'name' => $_ENV['SESSION_NAME'] ?? 'taskflow_session',
        'same_site' => $_ENV['SESSION_SAMESITE'] ?? 'Lax',
        'timeout_fallback_minutes' => (int) ($_ENV['SESSION_TIMEOUT_FALLBACK_MINUTES'] ?? 10),
    ],
];
