<?php

namespace App\Support;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Console\ClosureCommand;
use ReflectionClass;
use ReflectionFunction;
use Symfony\Component\Process\Process;

class ScheduleCommandCatalog
{
    public static function all(): array
    {
        $path = base_path('setting/schedule_base_setting.php');
        return is_file($path) ? require $path : [];
    }

    public static function templates(): array
    {
        $path = base_path('setting/schedule_base_setting_template.php');
        return is_file($path) ? require $path : [];
    }

    public static function discover(): array
    {
        $discovered = [];
        foreach (Artisan::all() as $name => $command) {
            if (!preg_match('/^[a-zA-Z0-9:_-]+$/', $name)) continue;
            $reflection = new ReflectionClass($command);
            $file = $reflection->getFileName();
            if ($command instanceof ClosureCommand) {
                $callback = $reflection->getProperty('callback')->getValue($command);
                $file = (new ReflectionFunction($callback))->getFileName();
            }
            $file = $file ? realpath($file) : false;
            if (!$file) continue;
            $file = strtolower(str_replace('\\', '/', $file));
            if (str_contains($file, '/vendor/')) continue;
            $roots = [app_path(), base_path('routes'), base_path('../../code'), base_path('../../library')];
            $isProjectCommand = false;
            foreach ($roots as $root) {
                $root = realpath($root);
                if ($root && str_starts_with($file, rtrim(strtolower(str_replace('\\', '/', $root)), '/').'/')) { $isProjectCommand = true; break; }
            }
            if (!$isProjectCommand) continue;
            $definition = $command->getDefinition();
            $parameters = [];
            $unsupported = [];
            foreach ($definition->getArguments() as $argument) {
                if ($argument->isArray()) { $unsupported[] = '位置參數 '.$argument->getName().'（多值）'; continue; }
                $parameters['arg_'.$argument->getName()] = [
                    'argument' => $argument->getName(), 'label' => $argument->getName(),
                    'description' => $argument->getDescription(), 'type' => 'string', 'max' => 2000,
                    'required' => $argument->isRequired(),
                ];
            }
            foreach ($definition->getOptions() as $option) {
                if ($option->isArray()) { $unsupported[] = '選項 --'.$option->getName().'（多值）'; continue; }
                $parameters['opt_'.$option->getName()] = [
                    'option' => '--'.$option->getName(), 'label' => $option->getName(),
                    'description' => $option->getDescription(), 'type' => $option->acceptValue() ? 'string' : 'boolean', 'max' => 2000,
                ];
            }
            $discovered['php artisan '.$name] = [
                'description' => $command->getDescription(), 'parameters' => $parameters,
                'unsupported' => $unsupported,
            ];
        }

        return $discovered;
    }

    public static function discoverFromConsole(): array
    {
        $process = new Process([config('schedule_base.php_binary', 'php'), base_path('app/Support/discover_schedule_commands.php')], base_path(), timeout: 60);
        $process->mustRun();
        $commands = json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($commands)) throw new \RuntimeException('無法讀取 Artisan 命令清單。');
        return $commands;
    }

    public static function import(): array
    {
        $discovered = self::discoverFromConsole();
        $path = base_path('setting/schedule_base_setting.php');
        $lock = fopen($path.'.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) throw new \RuntimeException('無法鎖定命令設定檔。');
        $temporary = null;
        try {
            $existing = self::all();
            $added = array_diff_key($discovered, $existing);
            $catalog = $existing + $added;
            if ($added) {
                $temporary = tempnam(dirname($path), 'commands-');
                $contents = "<?php\n\n// 命令目錄；執行仍須加入 SCHEDULE_ALLOWED_COMMANDS。\nreturn ".var_export($catalog, true).";\n";
                if ($temporary === false || file_put_contents($temporary, $contents) === false || !rename($temporary, $path)) throw new \RuntimeException('無法寫入命令設定檔。');
                if (function_exists('opcache_invalidate')) opcache_invalidate($path, true);
            }
            return ['commands' => $catalog, 'added' => count($added), 'detected' => count($discovered)];
        } finally {
            if ($temporary && is_file($temporary)) unlink($temporary);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function clear(): void
    {
        $path = base_path('setting/schedule_base_setting.php');
        $lock = fopen($path.'.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) throw new \RuntimeException('無法鎖定命令設定檔。');
        $temporary = null;
        try {
            $temporary = tempnam(dirname($path), 'commands-');
            if ($temporary === false || file_put_contents($temporary, "<?php\n\nreturn [];\n") === false || !rename($temporary, $path)) throw new \RuntimeException('無法清空命令設定檔。');
            if (function_exists('opcache_invalidate')) opcache_invalidate($path, true);
        } finally {
            if ($temporary && is_file($temporary)) unlink($temporary);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function arguments(string $command, array $values): ?array
    {
        $catalog = self::all();
        if (!isset($catalog[$command]) || !preg_match('/^php artisan ([a-zA-Z0-9:_-]+)$/', $command, $match)) return null;
        $definitions = $catalog[$command]['parameters'] ?? [];
        if (array_diff(array_keys($values), array_keys($definitions))) return null;
        if (!empty($catalog[$command]['unsupported'])) return null;
        $arguments = [PHP_BINARY, base_path('artisan'), $match[1]];
        $positional = [];
        $options = [];
        $missingArgument = false;
        foreach ($definitions as $key => $definition) {
            if (!is_array($definition) || !in_array($definition['type'] ?? '', ['integer', 'string', 'boolean'], true)) return null;
            $isArgument = isset($definition['argument']);
            if ($isArgument ? !preg_match('/^[a-zA-Z0-9_-]+$/', $definition['argument']) : !preg_match('/^--[a-zA-Z0-9][a-zA-Z0-9-]*$/', $definition['option'] ?? '')) return null;
            $value = $values[$key] ?? null;
            if ($value === null || $value === '') {
                if ($definition['required'] ?? false) return null;
                if ($isArgument) $missingArgument = true;
                continue;
            }
            if (!is_string($value) && !is_int($value)) return null;
            $type = $definition['type'] ?? '';
            if ($type === 'boolean') {
                if ($isArgument || !in_array((string) $value, ['0', '1'], true)) return null;
                if ((string) $value === '1') $options[] = $definition['option'];
                continue;
            }
            $rules = $type === 'integer' ? ['integer', 'min:'.($definition['min'] ?? 0), 'max:'.($definition['max'] ?? 87600)] : ($type === 'string' ? ['string', 'max:'.($definition['max'] ?? 255)] : ['prohibited']);
            if (Validator::make(['value' => $value], ['value' => $rules])->fails()) return null;
            if ($isArgument) {
                if ($missingArgument) return null;
                $positional[] = (string) $value;
            } else $options[] = $definition['option'].'='.$value;
        }
        return array_merge($arguments, $options, $positional ? ['--'] : [], $positional);
    }
}
