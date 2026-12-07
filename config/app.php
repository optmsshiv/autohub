<?php
declare(strict_types=1);

return [
    'name' => getenv('APP_NAME') ?: 'Autohub',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOL),
    'session_name' => getenv('SESSION_NAME') ?: 'autohub_session',
    'base_path' => rtrim(getenv('APP_BASE_PATH') ?: '', '/'),
];
