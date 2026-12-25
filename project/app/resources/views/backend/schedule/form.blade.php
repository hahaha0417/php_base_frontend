@extends('backend.layout')

@section('content')
    <div class="layout mb-5">
        <?php \hahaha\view\component\backend\sidebar::Instance()->view(); ?>
        <div class="content" style="min-width: 0">
            <h3 class="mb-4">{{ $schedule ? '編輯排程' : '新增排程' }}</h3>
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ $schedule ? '/backend/schedule/base/'.$schedule['id'] : '/backend/schedule/base' }}">
                @csrf
                @if ($schedule) @method('PUT') @endif
                <div class="row g-3">
                    <div class="col-12 col-md-6"><label class="form-label" for="order">排序</label><input class="form-control bg-dark text-light border-secondary" id="order" name="order" type="number" min="0" max="999999" value="{{ old('order', $schedule['order'] ?? 0) }}" required></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="category">分類</label><input class="form-control bg-dark text-light border-secondary" id="category" name="category" maxlength="100" value="{{ old('category', $schedule['category'] ?? '') }}" required></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="name">名稱</label><input class="form-control bg-dark text-light border-secondary" id="name" name="name" maxlength="100" value="{{ old('name', $schedule['name'] ?? '') }}" required></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="enabled">啟用</label><select class="form-select bg-dark text-light border-secondary" id="enabled" name="enabled"><option value="1" @selected((string) old('enabled', (int) ($schedule['enabled'] ?? true)) === '1')>啟用</option><option value="0" @selected((string) old('enabled', (int) ($schedule['enabled'] ?? true)) === '0')>停用</option></select></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="locked">鎖</label><select class="form-select bg-dark text-light border-secondary" id="locked" name="locked"><option value="0" @selected(old('locked', (int) ($schedule['locked'] ?? false)) == 0)>未鎖定</option><option value="1" @selected(old('locked', (int) ($schedule['locked'] ?? false)) == 1)>已鎖定</option></select></div>
                    <div class="col-12"><label class="form-label" for="description">描述</label><textarea class="form-control bg-dark text-light border-secondary" id="description" name="description" maxlength="1000">{{ old('description', $schedule['description'] ?? '') }}</textarea></div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h4 class="mb-0">執行週期與時間</h4>
                            <button type="button" class="btn btn-outline-success" id="add-rule">新增一組</button>
                        </div>
                        <div id="schedule-rules">
                            @foreach (old('times', $schedule['times'] ?? ($schedule ? [$schedule] : [['frequency' => 'daily']])) as $index => $rule)
                                @include('backend.schedule.rule', ['index' => $index, 'rule' => $rule])
                            @endforeach
                        </div>
                        <template id="rule-template">@include('backend.schedule.rule', ['index' => '__INDEX__', 'rule' => ['frequency' => 'daily']])</template>
                        <p class="text-secondary">至少保留一組，最多 30 組；相同設定只會註冊一次。</p>
                    </div>
                    <div class="col-12 col-md-6"><label class="form-label" for="command-search">搜尋命令</label><input class="form-control bg-dark text-light border-secondary" id="command-search" type="search" placeholder="輸入命令或說明關鍵字"></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="command-result">命令搜尋結果</label><select class="form-select bg-dark text-light border-secondary" id="command-result"><option value="">請選擇命令</option></select></div>
                    <div class="col-12 col-md-8"><label class="form-label" for="command">執行命令</label><input class="form-control bg-dark text-light border-secondary" id="command" name="command" maxlength="2000" value="{{ old('command', $schedule['command'] ?? '') }}" autocomplete="off" required><div class="form-text text-secondary">選擇命令目錄中的項目後可設定參數，也可以自行輸入命令。</div></div>
                    <div class="col-12 col-md-4"><label class="form-label" for="parameter-preset">常用參數設定</label><select class="form-select bg-dark text-light border-secondary" id="parameter-preset" disabled><option value="">請先選擇命令</option></select><div class="form-text text-secondary">選擇後帶入下方參數欄位。</div></div>
                    <div class="col-12" id="command-details" aria-live="polite"></div>
                    <div class="col-12"><div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-outline-info" id="check-command">檢查命令及參數</button><button type="button" class="btn btn-outline-light" id="load-commands">載入命令</button><button type="button" class="btn btn-outline-danger" id="clear-commands">清空命令</button></div><div id="command-check-result" class="mt-2" role="status" aria-live="polite"></div></div>
                    <div class="col-12 d-flex flex-wrap gap-2"><button type="submit" class="btn btn-success">儲存</button><a href="/backend/schedule/base" class="btn btn-outline-light">返回列表</a></div>
                </div>
            </form>
        </div>
    </div>
    <style>.schedule-rule [hidden] { display: none !important; }</style>
    <script>
        let commandCatalog = @json($catalog);
        let commandTemplates = @json($templates);
        let savedParameters = @json(old('command_parameters', $schedule['command_parameters'] ?? []));
        const commandInput = document.getElementById('command');
        const commandSearch = document.getElementById('command-search');
        const commandResult = document.getElementById('command-result');
        const parameterPreset = document.getElementById('parameter-preset');
        let parameterPresets = [];
        function searchCommands() {
            const query = commandSearch.value.trim().toLocaleLowerCase();
            commandResult.replaceChildren(new Option('請選擇命令', ''));
            Object.entries(commandCatalog).forEach(function ([command, definition]) {
                if ((command + ' ' + definition.description).toLocaleLowerCase().includes(query)) commandResult.add(new Option(command + ' — ' + definition.description, command));
            });
        }
        commandSearch.addEventListener('input', searchCommands);
        commandResult.addEventListener('change', function () { if (commandResult.value) { commandInput.value = commandResult.value; renderCommandParameters(); } });
        searchCommands();
        function renderCommandParameters() {
            const details = document.getElementById('command-details');
            details.replaceChildren();
            const definition = commandCatalog[commandInput.value];
            parameterPresets = [];
            parameterPreset.replaceChildren(new Option('請先選擇命令', ''));
            parameterPreset.disabled = true;
            if (!definition) return;
            const description = document.createElement('p');
            description.className = 'text-secondary mb-2';
            description.textContent = definition.description;
            details.append(description);
            if (definition.unsupported && definition.unsupported.length) {
                const warning = document.createElement('p'); warning.className = 'text-warning';
                warning.textContent = '此命令包含尚不支援的多值參數：' + definition.unsupported.join('、'); details.append(warning);
            }
            const parameters = Object.entries(definition.parameters || {});
            if (!parameters.length) { const empty = document.createElement('p'); empty.className = 'text-secondary'; empty.textContent = '此命令沒有可設定的參數。'; details.append(empty); return; }
            parameterPreset.replaceChildren(new Option('選擇常用參數設定', ''));
            parameterPresets.push({label: '使用命令預設值（清空已填參數）', reset: true});
            for (const preset of (Array.isArray(commandTemplates[commandInput.value]) ? commandTemplates[commandInput.value] : [])) {
                if (preset && typeof preset.label === 'string' && preset.values && typeof preset.values === 'object' && !Array.isArray(preset.values)) parameterPresets.push(preset);
            }
            parameters.forEach(function ([key, parameter]) {
                if (parameter.type === 'boolean') parameterPresets.push({label: '啟用 ' + parameter.option, values: {[key]: '1'}});
            });
            parameterPresets.forEach(function (preset, index) { parameterPreset.add(new Option(preset.label, String(index))); });
            parameterPreset.disabled = false;
            parameters.forEach(function ([key, parameter]) {
                const field = document.createElement('div'); field.className = 'mb-3';
                const label = document.createElement('label'); label.className = 'form-label'; label.htmlFor = 'parameter-' + key; label.textContent = parameter.label + '（' + (parameter.option || '位置參數') + '）';
                const input = document.createElement(parameter.type === 'boolean' ? 'select' : 'input'); input.id = label.htmlFor; input.name = 'command_parameters[' + key + ']'; input.className = (parameter.type === 'boolean' ? 'form-select' : 'form-control') + ' bg-dark text-light border-secondary';
                if (parameter.type === 'boolean') { input.add(new Option('否', '0')); input.add(new Option('是', '1')); }
                else if (parameter.type === 'integer') { input.type = 'number'; input.min = parameter.min; input.max = parameter.max; } else { input.type = 'text'; input.maxLength = parameter.max; }
                input.value = savedParameters[key] ?? parameter.default ?? (parameter.type === 'boolean' ? '0' : '');
                input.required = parameter.required === true;
                const help = document.createElement('div'); help.className = 'form-text text-secondary'; help.textContent = parameter.description;
                field.append(label, input, help); details.append(field);
            });
        }
        commandInput.addEventListener('input', renderCommandParameters);
        parameterPreset.addEventListener('change', function () {
            if (this.value === '') return;
            const preset = parameterPresets[Number(this.value)];
            if (!preset) return;
            const definition = commandCatalog[commandInput.value];
            document.querySelectorAll('#command-details [name^="command_parameters"]').forEach(function (input) {
                const key = input.name.slice('command_parameters['.length, -1);
                if (preset.reset) input.value = definition.parameters[key].type === 'boolean' ? '0' : '';
                else if (Object.prototype.hasOwnProperty.call(preset.values || {}, key)) input.value = String(preset.values[key]);
            });
            document.getElementById('command-check-result').textContent = '';
            this.value = '';
        });
        renderCommandParameters();
        const checkButton = document.getElementById('check-command');
        const checkResult = document.getElementById('command-check-result');
        document.getElementById('clear-commands').addEventListener('click', async function () {
            if (!confirm('確定清空命令設定？現有排程的參數設定與自動執行可能受到影響。')) return;
            const button = this;
            button.disabled = true;
            checkResult.className = 'mt-2 text-secondary';
            checkResult.textContent = '清空中…';
            const body = new FormData();
            body.append('_token', document.querySelector('input[name="_token"]').value);
            body.append('_method', 'DELETE');
            try {
                const response = await fetch('/backend/schedule/base/commands', {method: 'POST', headers: {'Accept': 'application/json'}, body});
                if (!response.ok) throw new Error('clear failed');
                commandCatalog = {};
                savedParameters = {};
                searchCommands();
                renderCommandParameters();
                checkResult.className = 'mt-2 text-success';
                checkResult.textContent = '命令設定已清空。';
            } catch (error) {
                checkResult.className = 'mt-2 text-warning';
                checkResult.textContent = '無法清空命令設定，請確認設定檔及連線。';
            } finally { button.disabled = false; }
        });
        document.getElementById('load-commands').addEventListener('click', async function () {
            const button = this;
            button.disabled = true;
            checkResult.className = 'mt-2 text-secondary';
            checkResult.textContent = '載入中…';
            try {
                const body = new FormData();
                body.append('_token', document.querySelector('input[name="_token"]').value);
                const response = await fetch('/backend/schedule/base/commands', {method: 'POST', headers: {'Accept': 'application/json'}, body});
                if (!response.ok) throw new Error('load failed');
                const result = await response.json();
                if (!result.commands || typeof result.commands !== 'object' || Array.isArray(result.commands) && result.commands.length !== 0) throw new Error('invalid catalog');
                const values = {};
                document.querySelectorAll('#command-details [name^="command_parameters"]').forEach(function (input) {
                    values[input.name.slice('command_parameters['.length, -1)] = input.value;
                });
                savedParameters = values;
                commandCatalog = result.commands;
                commandTemplates = result.templates || {};
                searchCommands();
                renderCommandParameters();
                checkResult.className = 'mt-2 text-success';
                checkResult.textContent = '已偵測 ' + result.detected + ' 個命令，新增 ' + result.added + ' 個；既有設定已保留。';
            } catch (error) {
                checkResult.className = 'mt-2 text-warning';
                checkResult.textContent = '無法載入命令，請確認設定檔及連線。';
            } finally { button.disabled = false; }
        });
        checkButton.addEventListener('click', async function () {
            checkButton.disabled = true;
            checkResult.className = 'mt-2 text-secondary';
            checkResult.textContent = '檢查中…';
            const body = new FormData();
            body.append('_token', document.querySelector('input[name="_token"]').value);
            body.append('command', commandInput.value);
            document.querySelectorAll('#command-details [name^="command_parameters"]').forEach(function (input) { body.append(input.name, input.value); });
            try {
                const response = await fetch('/backend/schedule/base/check-command', {method: 'POST', headers: {'Accept': 'application/json'}, body});
                const result = await response.json();
                const messages = result.messages || Object.values(result.errors || {}).flat();
                checkResult.className = 'mt-2 ' + (response.ok && result.ok ? 'text-success' : 'text-warning');
                checkResult.textContent = messages.join(' ' ) || '檢查失敗，請稍後再試。';
            } catch (error) {
                checkResult.className = 'mt-2 text-warning';
                checkResult.textContent = '無法完成檢查，請確認連線後再試。';
            } finally { checkButton.disabled = false; }
        });
        document.getElementById('command-details').addEventListener('input', function () { checkResult.textContent = ''; });
        commandInput.addEventListener('input', function () { checkResult.textContent = ''; });
        commandResult.addEventListener('change', function () { checkResult.textContent = ''; });
        const ruleContainer = document.getElementById('schedule-rules');
        let nextRule = Math.max(-1, ...Array.from(ruleContainer.querySelectorAll('.schedule-rule'), rule => Number(rule.dataset.index) || 0)) + 1;
        function updateRule(rule) {
            const frequency = rule.querySelector('[data-field="frequency"]').value;
            rule.querySelectorAll('[data-show]').forEach(function (field) {
                const show = field.dataset.show.split(' ').includes(frequency);
                field.hidden = !show;
                field.querySelectorAll('input, select').forEach(function (input) { input.disabled = !show; input.required = show; });
            });
        }
        function refreshRules() {
            const rules = ruleContainer.querySelectorAll('.schedule-rule');
            rules.forEach(function (rule, index) {
                rule.querySelector('.rule-number').textContent = index + 1;
                rule.querySelector('.remove-rule').disabled = rules.length === 1;
                updateRule(rule);
            });
            document.getElementById('add-rule').disabled = rules.length >= 30;
        }
        ruleContainer.addEventListener('change', function (event) {
            if (event.target.matches('[data-field="frequency"]')) updateRule(event.target.closest('.schedule-rule'));
        });
        ruleContainer.addEventListener('click', function (event) {
            const button = event.target.closest('.remove-rule');
            if (button && ruleContainer.querySelectorAll('.schedule-rule').length > 1) { button.closest('.schedule-rule').remove(); refreshRules(); }
        });
        document.getElementById('add-rule').addEventListener('click', function () {
            if (ruleContainer.querySelectorAll('.schedule-rule').length >= 30) return;
            ruleContainer.insertAdjacentHTML('beforeend', document.getElementById('rule-template').innerHTML.replaceAll('__INDEX__', nextRule++));
            refreshRules();
        });
        refreshRules();
    </script>
@endsection
