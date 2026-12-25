<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Support\ScheduleCommandCatalog;
use Symfony\Component\Process\Process;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$scheduleFile = base_path('setting/schedule_base.php');
$allowedCommands = config('schedule_base.allowed_commands', []);
foreach (is_file($scheduleFile) ? require $scheduleFile : [] as $item) {
    $command = $item['command'] ?? '';
    if (!($item['enabled'] ?? true) || ($item['locked'] ?? true) || !in_array($command, $allowedCommands, true)) continue;
    $catalog = ScheduleCommandCatalog::all();
    $parameters = $item['command_parameters'] ?? [];
    if (!is_array($parameters)) continue;
    $arguments = isset($catalog[$command]) ? ScheduleCommandCatalog::arguments($command, $parameters) : null;
    if ((isset($catalog[$command]) && $arguments === null) || (!isset($catalog[$command]) && $parameters)) continue;

    $seenExpressions = [];
    foreach ($item['times'] ?? [$item] as $rule) {
    $frequency = $rule['frequency'] ?? '';
    $time = $rule['time'] ?? '';
    $weekday = $rule['weekday'] ?? null;
    $monthday = $rule['monthday'] ?? null;
    $interval = $rule['interval'] ?? null;
    $minutes = $rule['minutes'] ?? (isset($rule['minute']) ? [$rule['minute']] : []);
    $validTime = is_string($time) && preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time);
    if ($frequency === 'minutes' && in_array((string) $interval, ['1', '2', '3', '4', '5', '6', '10', '12', '15', '20', '30'], true)) {
        $expression = '*/'.(int) $interval.' * * * *';
    } elseif ($frequency === 'hourly' && is_array($minutes) && count($minutes) > 0 && count($minutes) <= 60 && count(array_filter($minutes, fn ($value) => filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value >= 0 && (int) $value <= 59)) === count($minutes)) {
        $points = array_values(array_unique(array_map('intval', $minutes)));
        sort($points);
        $expression = implode(',', $points).' * * * *';
    } elseif ($validTime && in_array($frequency, ['daily', 'weekly', 'monthly'], true)) {
        [$hour, $minute] = explode(':', $time);
        $expression = (int) $minute.' '.(int) $hour.' ';
        if ($frequency === 'weekly' && filter_var($weekday, FILTER_VALIDATE_INT) !== false && (int) $weekday >= 0 && (int) $weekday <= 6) $expression .= '* * '.(int) $weekday;
        elseif ($frequency === 'monthly' && filter_var($monthday, FILTER_VALIDATE_INT) !== false && (int) $monthday >= 1 && (int) $monthday <= 31) $expression .= (int) $monthday.' * *';
        elseif ($frequency === 'daily') $expression .= '* * *';
        else continue;
    } else continue;

    if (in_array($expression, $seenExpressions, true)) continue;
    $seenExpressions[] = $expression;
    $name = 'schedule-base-'.($item['id'] ?? md5($command));
    if ($arguments !== null) {
        Schedule::call(function () use ($arguments) {
            (new Process($arguments, base_path(), timeout: 3600))->mustRun();
        })->cron($expression)->name($name)->createMutexNameUsing($name)->withoutOverlapping();
    } else {
        Schedule::exec($command)->cron($expression)->name($name)->createMutexNameUsing($name)->withoutOverlapping();
    }
    }
}
