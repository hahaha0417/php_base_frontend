<?php

namespace App\Support;

use Cron\CronExpression;
use DateTimeInterface;

class ScheduleTiming
{
    public static function expressions(array $item): array
    {
        $expressions = [];
        foreach ($item['times'] ?? [$item] as $rule) {
            $frequency = $rule['frequency'] ?? '';
            $time = $rule['time'] ?? '';
            $weekday = $rule['weekday'] ?? null;
            $monthday = $rule['monthday'] ?? null;
            $interval = $rule['interval'] ?? null;
            $minutes = $rule['minutes'] ?? (isset($rule['minute']) ? [$rule['minute']] : []);
            $validTime = is_string($time) && preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time);
            if ($frequency === 'minutes' && filter_var($interval, FILTER_VALIDATE_INT) !== false && (int) $interval >= 1 && (int) $interval <= 60) {
                $expression = ((int) $interval === 60 ? '0' : '*/'.(int) $interval).' * * * *';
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
            $expressions[$expression] = $expression;
        }
        return array_values($expressions);
    }

    public static function next(array $item, DateTimeInterface $now): ?DateTimeInterface
    {
        $next = null;
        foreach (self::expressions($item) as $expression) {
            $candidate = (new CronExpression($expression))->getNextRunDate($now);
            if ($next === null || $candidate < $next) $next = $candidate;
        }
        return $next;
    }
}
