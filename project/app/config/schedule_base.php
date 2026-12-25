<?php

return [
    'php_binary' => env('SCHEDULE_PHP_BINARY', 'php'),
    // Exact commands, separated by |. An empty list disables command execution.
    'allowed_commands' => array_values(array_filter(array_map('trim', explode('|', env('SCHEDULE_ALLOWED_COMMANDS', ''))))),
];
