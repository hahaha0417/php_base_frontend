<?php

namespace App\Http\Controllers\Backend\Schedule;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\ScheduleCommandCatalog;
use App\Support\ScheduleTiming;
use App\Support\ScheduleRunHistory;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Artisan;

class Index_Controller extends \hahaha\base_ontroller
{
    private function page(string $title)
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \stdClass;
        $parameter->page->title = 'hahaha官網 - 後台 - 排程 - '.$title;
        $parameter->is_static = false;
        return $parameter;
    }

    private function path(): string { return base_path('setting/schedule_base.php'); }

    private function read(): array {
        $schedules = is_file($this->path()) ? require $this->path() : [];
        foreach ($schedules as &$schedule) {
            if (isset($schedule['times']) || isset($schedule['frequency'])) continue;
            $parts = preg_split('/\s+/', trim($schedule['expression'] ?? ''));
            $schedule['frequency'] = '';
            if (count($parts) === 5 && ctype_digit($parts[0]) && (int) $parts[0] < 60 && ctype_digit($parts[1]) && (int) $parts[1] < 24 && $parts[3] === '*') {
                $schedule['time'] = sprintf('%02d:%02d', $parts[1], $parts[0]);
                if ($parts[2] === '*' && $parts[4] === '*') $schedule['frequency'] = 'daily';
                elseif ($parts[2] === '*' && preg_match('/^[0-6]$/', $parts[4])) { $schedule['frequency'] = 'weekly'; $schedule['weekday'] = $parts[4]; }
                elseif (ctype_digit($parts[2]) && (int) $parts[2] >= 1 && (int) $parts[2] <= 31 && $parts[4] === '*') { $schedule['frequency'] = 'monthly'; $schedule['monthday'] = $parts[2]; }
            }
        }
        unset($schedule);
        return $schedules;
    }

    private function mutate(callable $callback): void
    {
        $path = $this->path();
        $lock = fopen($path.'.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) throw new \RuntimeException('無法鎖定排程設定檔');
        $temporary = null;
        try {
            $data = $callback($this->read());
            $temporary = tempnam(dirname($path), 'schedule-');
            if ($temporary === false || file_put_contents($temporary, "<?php\n\nreturn ".var_export(array_values($data), true).";\n") === false || !rename($temporary, $path)) throw new \RuntimeException('無法儲存排程設定檔');
            if (function_exists('opcache_invalidate')) opcache_invalidate($path, true);
        } finally {
            if ($temporary && is_file($temporary)) unlink($temporary);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function Base() {
        return view('backend.schedule.base', ['parameter' => $this->page('基本'), 'schedules' => collect($this->read())->sortBy('order')->values(), 'catalog' => ScheduleCommandCatalog::all()]);
    }

    public function Create() { return view('backend.schedule.form', ['parameter' => $this->page('新增'), 'schedule' => null, 'catalog' => ScheduleCommandCatalog::all(), 'templates' => ScheduleCommandCatalog::templates()]); }

    public function Monitor() {
        return view('backend.schedule.monitor', ['parameter' => $this->page('監視器')]);
    }

    public function MonitorData(Request $request) {
        $filters = $request->validate(['scope' => 'nullable|in:enabled,all', 'category' => 'nullable|string|max:100', 'name' => 'nullable|string|max:100']);
        $category = trim($filters['category'] ?? '');
        $name = trim($filters['name'] ?? '');
        $now = now(config('app.schedule_timezone', config('app.timezone')));
        $catalog = ScheduleCommandCatalog::all();
        $allowed = config('schedule_base.allowed_commands', []);
        $items = collect(is_file($this->path()) ? require $this->path() : [])
            ->filter(fn ($item) => ($filters['scope'] ?? 'enabled') === 'all' || ($item['enabled'] ?? true))
            ->filter(fn ($item) => $category === '' || mb_stripos($item['category'] ?? '', $category) !== false)
            ->filter(fn ($item) => $name === '' || mb_stripos($item['name'] ?? '', $name) !== false)
            ->sortBy('order')->values()->map(function ($item) use ($now, $catalog, $allowed) {
                $command = $item['command'] ?? '';
                $params = $item['command_parameters'] ?? [];
                $last = ScheduleRunHistory::last((string) ($item['id'] ?? md5($command)));
                $next = ScheduleTiming::next($item, $now);
                $status = '等待排程服務';
                if (!($item['enabled'] ?? true)) $status = '已停用，不會執行';
                elseif (!$next) $status = '時間設定無效';
                elseif ($item['locked'] ?? true) $status = '已鎖定，不會執行';
                elseif (!in_array($command, $allowed, true)) $status = '命令未列入允許清單';
                elseif (!is_array($params) || (isset($catalog[$command]) && ScheduleCommandCatalog::arguments($command, $params) === null) || (!isset($catalog[$command]) && $params)) $status = '命令參數設定無效';
                return ['category' => $item['category'] ?? '', 'name' => $item['name'] ?? '', 'enabled' => $item['enabled'] ?? true, 'locked' => (bool) ($item['locked'] ?? true), 'last_status' => $last['status'] ?? null, 'eligible' => $status === '等待排程服務', 'next_at' => $next?->format(DATE_ATOM), 'next_display' => $next?->format('Y-m-d H:i:s'), 'status' => $status];
            })->sortBy(fn ($item) => $item['next_at'] === null ? PHP_INT_MAX : strtotime($item['next_at']))->values();
        return response()->json(['server_time' => $now->format('Y-m-d\TH:i:s.vP'), 'timezone' => $now->getTimezone()->getName(), 'items' => $items])->header('Cache-Control', 'no-store');
    }

    public function Commands() {
        return response()->json(['commands' => ScheduleCommandCatalog::all(), 'templates' => ScheduleCommandCatalog::templates()])->header('Cache-Control', 'no-store');
    }

    public function ImportCommands() {
        return response()->json(ScheduleCommandCatalog::import() + ['templates' => ScheduleCommandCatalog::templates()])->header('Cache-Control', 'no-store');
    }

    public function ClearCommands() {
        ScheduleCommandCatalog::clear();
        return response()->json(['commands' => []])->header('Cache-Control', 'no-store');
    }

    public function Edit(string $id) {
        $schedule = collect($this->read())->firstWhere('id', $id);
        abort_unless($schedule, 404);
        return view('backend.schedule.form', ['parameter' => $this->page('編輯'), 'schedule' => $schedule, 'catalog' => ScheduleCommandCatalog::all(), 'templates' => ScheduleCommandCatalog::templates()]);
    }

    public function CheckCommand(Request $request) {
        $data = $request->validate([
            'command' => 'required|string|max:2000',
            'command_parameters' => 'nullable|array|max:30',
        ]);
        $command = $data['command'];
        $catalog = ScheduleCommandCatalog::all();
        if (!isset($catalog[$command])) {
            return response()->json(['ok' => false, 'messages' => ['命令不在命令目錄中，無法檢查；請先在設定檔中定義。']], 422);
        }
        if (!empty($catalog[$command]['unsupported'])) {
            return response()->json(['ok' => false, 'messages' => ['此命令包含尚不支援的多值參數：'.implode('、', $catalog[$command]['unsupported'])]], 422);
        }
        $arguments = ScheduleCommandCatalog::arguments($command, $data['command_parameters'] ?? []);
        if ($arguments === null) {
            return response()->json(['ok' => false, 'messages' => ['參數不符合設定，請檢查必填欄位、格式及範圍。']], 422);
        }
        $commands = Artisan::all();
        $name = $arguments[2];
        if (!isset($commands[$name])) {
            $consoleCommands = ScheduleCommandCatalog::discoverFromConsole();
            if (!isset($consoleCommands[$command])) return response()->json(['ok' => false, 'messages' => ['找不到對應的 Artisan 命令，請檢查命令目錄。']], 422);
            $actual = $consoleCommands[$command];
            if (!empty($actual['unsupported'])) return response()->json(['ok' => false, 'messages' => ['此命令包含尚不支援的多值參數：'.implode('、', $actual['unsupported'])]], 422);
            $actualParameters = $actual['parameters'];
            foreach (($catalog[$command]['parameters'] ?? []) as $parameter) {
                $matching = array_filter($actualParameters, fn ($item) => isset($parameter['argument'])
                    ? ($item['argument'] ?? null) === $parameter['argument'] && (!($item['required'] ?? false) || ($parameter['required'] ?? false))
                    : ($item['option'] ?? null) === ($parameter['option'] ?? null) && (($item['type'] === 'boolean') === (($parameter['type'] ?? '') === 'boolean')));
                if (!$matching) return response()->json(['ok' => false, 'messages' => ['命令的參數設定與實際 Artisan 命令不符。']], 422);
            }
            foreach ($actualParameters as $item) {
                if (isset($item['argument']) && ($item['required'] ?? false) && !collect($catalog[$command]['parameters'] ?? [])->contains(fn ($parameter) => ($parameter['argument'] ?? null) === $item['argument'])) return response()->json(['ok' => false, 'messages' => ['缺少必填位置參數 '.$item['argument'].' 的設定。']], 422);
            }
            $allowed = in_array($command, config('schedule_base.allowed_commands', []), true);
            return response()->json(['ok' => true, 'messages' => ['命令與參數格式檢查通過，未執行命令。', $allowed ? '此命令已在排程允許清單中。' : '此命令尚未加入排程允許清單，不會自動執行。', '未檢查命令執行結果與排程服務狀態。']]);
        }
        $definition = $commands[$name]->getDefinition();
        $configuredArguments = [];
        foreach (($catalog[$command]['parameters'] ?? []) as $parameter) {
            if (isset($parameter['argument'])) {
                $argument = $parameter['argument'];
                if (!$definition->hasArgument($argument) || $definition->getArgument($argument)->isArray() || ($definition->getArgument($argument)->isRequired() && !($parameter['required'] ?? false))) {
                    return response()->json(['ok' => false, 'messages' => ['位置參數 '.$argument.' 與實際命令的參數定義不符。']], 422);
                }
                $configuredArguments[] = $argument;
                continue;
            }
            $option = substr($parameter['option'], 2);
            if (!$definition->hasOption($option) || $definition->getOption($option)->isArray() || $definition->getOption($option)->acceptValue() === (($parameter['type'] ?? '') === 'boolean')) {
                return response()->json(['ok' => false, 'messages' => ['參數 '.$parameter['option'].' 與實際命令的參數定義不符。']], 422);
            }
        }
        foreach ($definition->getArguments() as $argument) {
            if ($argument->isRequired() && !in_array($argument->getName(), $configuredArguments, true)) return response()->json(['ok' => false, 'messages' => ['缺少必填位置參數 '.$argument->getName().' 的設定。']], 422);
        }
        $allowed = in_array($command, config('schedule_base.allowed_commands', []), true);
        return response()->json(['ok' => true, 'messages' => [
            '命令與參數格式檢查通過，未執行命令。',
            $allowed ? '此命令已在排程允許清單中。' : '此命令尚未加入排程允許清單，不會自動執行。',
            '未檢查命令執行結果與排程服務狀態。',
        ]]);
    }

    public function Save(Request $request, ?string $id = null) {
        $data = $request->validate([
            'order' => 'required|integer|min:0|max:999999', 'category' => 'required|string|max:100',
            'name' => 'required|string|max:100', 'description' => 'nullable|string|max:1000',
            'locked' => 'required|in:0,1', 'enabled' => 'required|in:0,1', 'times' => 'required|array|min:1|max:30',
            'times.*.frequency' => 'required|in:minutes,hourly,daily,weekly,monthly',
            'times.*.interval' => 'required_if:times.*.frequency,minutes|nullable|integer|between:1,60',
            'times.*.minutes' => ['required_if:times.*.frequency,hourly', 'nullable', 'string', 'max:179', function ($attribute, $value, $fail) {
                if (!preg_match('/^\s*\d{1,2}(\s*[,，]\s*\d{1,2})*\s*$/u', $value)) { $fail('每小時的時間點請以逗號分隔 0 至 59 的分鐘數。'); return; }
                foreach (preg_split('/\s*[,，]\s*/u', trim($value)) as $minute) {
                    if ((int) $minute > 59) { $fail('每小時的分鐘數必須介於 0 至 59。'); return; }
                }
            }],
            'times.*.time' => 'required_if:times.*.frequency,daily,weekly,monthly|nullable|date_format:H:i',
            'times.*.weekday' => 'required_if:times.*.frequency,weekly|nullable|integer|between:0,6',
            'times.*.monthday' => 'required_if:times.*.frequency,monthly|nullable|integer|between:1,31',
            'command' => 'required|string|max:2000',
            'command_parameters' => 'nullable|array|max:30',
        ]);
        $parameters = $data['command_parameters'] ?? [];
        $catalog = ScheduleCommandCatalog::all();
        if ((isset($catalog[$data['command']]) || $parameters) && ScheduleCommandCatalog::arguments($data['command'], $parameters) === null) {
            throw ValidationException::withMessages(['command_parameters' => '命令參數不符合命令設定，請檢查格式與數值。']);
        }
        $data['command_parameters'] = array_filter($parameters, fn ($value) => $value !== null && $value !== '');
        $data['order'] = (int) $data['order'];
        $data['locked'] = $data['locked'] === '1';
        $data['enabled'] = $data['enabled'] === '1';
        $data['description'] = $data['description'] ?? '';
        $data['times'] = array_values(array_map(function ($rule) {
            $fields = match ($rule['frequency']) {
                'minutes' => ['frequency', 'interval'], 'hourly' => ['frequency', 'minutes'],
                'weekly' => ['frequency', 'time', 'weekday'], 'monthly' => ['frequency', 'time', 'monthday'],
                default => ['frequency', 'time'],
            };
            $rule = array_intersect_key($rule, array_flip($fields));
            if ($rule['frequency'] === 'hourly') {
                $rule['minutes'] = array_values(array_unique(array_map('intval', preg_split('/\s*[,，]\s*/u', trim($rule['minutes'])))));
                sort($rule['minutes']);
            }
            return $rule;
        }, $data['times']));
        $data['id'] = $id ?? (string) Str::uuid();
        $this->mutate(function ($schedules) use ($data, $id) {
            if ($id !== null) {
                foreach ($schedules as $key => $schedule) if ($schedule['id'] === $id) { $schedules[$key] = $data; return $schedules; }
                abort(404);
            }
            $schedules[] = $data;
            return $schedules;
        });
        return redirect('/backend/schedule/base')->with('status', '排程設定已儲存。');
    }

    public function Delete(string $id) {
        $this->mutate(function ($schedules) use ($id) {
            $filtered = array_filter($schedules, fn ($schedule) => $schedule['id'] !== $id);
            abort_if(count($filtered) === count($schedules), 404);
            return $filtered;
        });
        return redirect('/backend/schedule/base')->with('status', '排程設定已刪除。');
    }

    public function Unlock(string $id) {
        $this->mutate(function ($schedules) use ($id) {
            foreach ($schedules as &$schedule) if ($schedule['id'] === $id) { $schedule['locked'] = false; return $schedules; }
            abort(404);
        });
        return redirect('/backend/schedule/base')->with('status', '排程已解鎖。');
    }

    public function SetEnabled(Request $request, string $id) {
        $data = $request->validate(['enabled' => 'required|in:0,1']);
        $enabled = $data['enabled'] === '1';
        $this->mutate(function ($schedules) use ($id, $enabled) {
            foreach ($schedules as &$schedule) if ($schedule['id'] === $id) { $schedule['enabled'] = $enabled; return $schedules; }
            abort(404);
        });
        return redirect('/backend/schedule/base')->with('status', $enabled ? '排程已啟用。' : '排程已停用。');
    }
}

