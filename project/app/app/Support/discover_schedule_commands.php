<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

\hahaha\application::Instance()->initial()->initial_console();
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode(\App\Support\ScheduleCommandCatalog::discover(), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
