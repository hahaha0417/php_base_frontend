<?php

return [
    // Logical Cache::lock key prefixes; Redis and Laravel cache prefixes are added automatically.
    'prefixes' => ['laravel-queue-overlap:', 'laravel_unique_job:'],
];
