@extends('backend.layout')

@section('content')
    @php
        $scheduleGroups = $schedules->groupBy('category');
    @endphp
    <div class="layout mb-5">
        <?php \hahaha\view\component\backend\sidebar::Instance()->view(); ?>

        <div class="content schedule-content">
            <h3 class="mb-2">排程管理</h3>
            <p class="text-secondary mb-4">僅允許執行伺服器設定中核准的命令，並須啟動 Laravel 排程服務。</p>
            @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
            <form id="schedule-search" class="row g-3 mb-4" role="search">
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="search-category" class="form-label">分類</label>
                    <input id="search-category" class="form-control bg-dark text-light border-secondary" type="search">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="search-name" class="form-label">名稱</label>
                    <input id="search-name" class="form-control bg-dark text-light border-secondary" type="search">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="search-description" class="form-label">描述</label>
                    <input id="search-description" class="form-control bg-dark text-light border-secondary" type="search">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="search-lock" class="form-label">鎖</label>
                    <select id="search-lock" class="form-select bg-dark text-light border-secondary">
                        <option value="">全部</option>
                        <option value="locked">已鎖定</option>
                        <option value="unlocked">未鎖定</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i>搜尋</button>
                </div>
            </form>
            <div class="d-flex justify-content-between mb-3">
                <a href="/backend/schedule/base/create" class="btn btn-success">
                    <i class="fa-solid fa-plus me-1"></i>新增
                </a>
            </div>
            <div class="table-wrapper">
                <table class="table table-dark schedule-table">
                    <thead>
                        <tr>
                            <th scope="col">排序</th>
                            <th scope="col">啟用</th>
                            <th scope="col">分類</th>
                            <th scope="col">名稱</th>
                            <th scope="col">描述</th>
                            <th scope="col">鎖</th>
                            <th scope="col">執行時間</th>
                            <th scope="col">操作</th>
                        </tr>
                    </thead>
                    @foreach ($scheduleGroups as $category => $items)
                        <tbody class="schedule-group">
                            <tr class="schedule-group-heading">
                                <th colspan="8" scope="rowgroup">
                                    <button type="button" class="schedule-group-toggle" aria-expanded="false">
                                        <span class="schedule-group-icon" aria-hidden="true">▸</span>
                                        {{ $category }} <span class="schedule-group-count">({{ $items->count() }})</span>
                                    </button>
                                </th>
                            </tr>
                            @foreach ($items as $schedule)
                            <tr class="schedule-row schedule-item" hidden data-category="{{ $schedule['category'] }}" data-name="{{ $schedule['name'] }}" data-description="{{ $schedule['description'] }}" data-lock="{{ $schedule['locked'] ? 'locked' : 'unlocked' }}" data-matches="true">
                                <td data-label="排序">{{ $schedule['order'] }}</td>
                                <td data-label="啟用">
                                    <form method="post" action="/backend/schedule/base/{{ $schedule['id'] }}/enabled">
                                        @csrf
                                        <input type="hidden" name="enabled" value="{{ ($schedule['enabled'] ?? true) ? '0' : '1' }}">
                                        <button type="submit" class="btn btn-sm {{ ($schedule['enabled'] ?? true) ? 'btn-success' : 'btn-outline-secondary' }}" aria-label="{{ ($schedule['enabled'] ?? true) ? '停用' : '啟用' }} {{ $schedule['name'] }}">{{ ($schedule['enabled'] ?? true) ? '已啟用' : '已停用' }}</button>
                                    </form>
                                </td>
                                <td data-label="分類">{{ $schedule['category'] }}</td>
                                <td data-label="名稱">{{ $schedule['name'] }}</td>
                                <td data-label="描述">{{ $schedule['description'] }}</td>
                                <td data-label="鎖"><span class="schedule-lock">{{ $schedule['locked'] ? '已鎖定' : '未鎖定' }}</span></td>
                                <td data-label="執行時間"><div>@foreach ($schedule['times'] ?? [$schedule] as $rule)<div>@switch($rule['frequency'] ?? '')
                                    @case('minutes') 每 {{ $rule['interval'] }} 分鐘 @break
                                    @case('hourly') 每小時 {{ implode('、', array_map(fn ($minute) => str_pad($minute, 2, '0', STR_PAD_LEFT), $rule['minutes'] ?? [$rule['minute'] ?? 0])) }} 分 @break
                                    @case('daily') 每天 {{ $rule['time'] }} @break
                                    @case('weekly') 每週{{ ['日', '一', '二', '三', '四', '五', '六'][(int) $rule['weekday']] }} {{ $rule['time'] }} @break
                                    @case('monthly') 每月 {{ $rule['monthday'] }} 日 {{ $rule['time'] }} @break
                                    @default 自訂時間（請重新設定）
                                @endswitch</div>@endforeach</div></td>
                                <td data-label="操作">
                                    <div class="schedule-actions">
                                        <button type="button" class="btn btn-sm btn-success" disabled>執行</button>
                                        <form method="post" action="/backend/schedule/base/{{ $schedule['id'] }}/unlock">@csrf <button type="submit" class="btn btn-sm btn-warning" @disabled(!$schedule['locked'])>解鎖</button></form>
                                        <a class="btn btn-sm btn-primary" href="/backend/schedule/base/{{ $schedule['id'] }}/edit">編輯</a>
                                        <form method="post" action="/backend/schedule/base/{{ $schedule['id'] }}" onsubmit="return confirm('確定刪除此排程？')">@csrf @method('DELETE') <button type="submit" class="btn btn-sm btn-danger">刪除</button></form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="schedule-command" hidden>
                                <td colspan="8"><span>執行命令</span> <code>{{ $schedule['command'] }}@foreach (($schedule['command_parameters'] ?? []) as $key => $value) @php($definition = $catalog[$schedule['command']]['parameters'][$key] ?? [])@if (isset($definition['argument'])) {{ $value }}@elseif (($definition['type'] ?? '') === 'boolean') @if ((string) $value === '1') {{ $definition['option'] }}@endif @else {{ $definition['option'] ?? '--'.$key }}={{ $value }}@endif @endforeach</code></td>
                            </tr>
                            @endforeach
                        </tbody>
                    @endforeach
                    <tbody id="schedule-empty" @if ($schedules->isNotEmpty()) hidden @endif>
                        <tr><td colspan="8" class="text-center">沒有符合條件的排程資料</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.schedule-group-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const expanded = button.getAttribute('aria-expanded') !== 'true';
                button.setAttribute('aria-expanded', String(expanded));
                button.querySelector('.schedule-group-icon').textContent = expanded ? '▾' : '▸';
                button.closest('.schedule-group').querySelectorAll('.schedule-item').forEach(function (item) {
                    const visible = expanded && item.dataset.matches === 'true';
                    item.hidden = !visible;
                    item.nextElementSibling.hidden = !visible;
                });
            });
        });
        document.getElementById('schedule-search').addEventListener('submit', function (event) {
            event.preventDefault();
            const filters = {
                category: document.getElementById('search-category').value.trim().toLocaleLowerCase(),
                name: document.getElementById('search-name').value.trim().toLocaleLowerCase(),
                description: document.getElementById('search-description').value.trim().toLocaleLowerCase(),
                lock: document.getElementById('search-lock').value,
            };
            let matches = 0;
            document.querySelectorAll('.schedule-group').forEach(function (group) {
                let groupMatches = 0;
                const expanded = group.querySelector('.schedule-group-toggle').getAttribute('aria-expanded') === 'true';
                group.querySelectorAll('.schedule-item').forEach(function (item) {
                    const matched = ['category', 'name', 'description'].every(function (field) {
                        return item.dataset[field].toLocaleLowerCase().includes(filters[field]);
                    }) && (!filters.lock || item.dataset.lock === filters.lock);
                    item.dataset.matches = String(matched);
                    item.hidden = !(expanded && matched);
                    item.nextElementSibling.hidden = item.hidden;
                    if (matched) groupMatches++;
                });
                group.hidden = groupMatches === 0;
                group.querySelector('.schedule-group-count').textContent = '(' + groupMatches + ')';
                matches += groupMatches;
            });
            document.getElementById('schedule-empty').hidden = matches !== 0;
        });
    </script>

    <style>
        .schedule-content { min-width: 0; }
        .schedule-table [hidden] { display: none !important; }
        .schedule-table { width: 100%; }
        .schedule-table > tbody { border-top: 1px solid #495057; }
        .schedule-table th, .schedule-table td { vertical-align: middle; }
        .schedule-group-toggle { width: 100%; padding: .35rem 0; border: 0; background: transparent; color: #f8f9fa; text-align: left; font-weight: 600; }
        .schedule-group-toggle:focus-visible { outline: 2px solid #86b7fe; outline-offset: 2px; }
        .schedule-group-icon { display: inline-block; width: 1.25rem; }
        .schedule-group-count { color: #adb5bd; font-weight: normal; }
        .schedule-actions { display: flex; flex-wrap: wrap; gap: .4rem; }
        .schedule-lock { display: inline-block; padding: .2rem .55rem; border: 1px solid #59616a; border-radius: .25rem; background: #15191d; color: #f8f9fa; }
        .schedule-command td { padding: .75rem; }
        .schedule-command span { color: #adb5bd; margin-right: .5rem; }
        .schedule-command code { overflow-wrap: anywhere; }

        @media (max-width: 767.98px) {
            .schedule-table, .schedule-table tbody, .schedule-table tr, .schedule-table td { display: block; width: 100%; }
            .schedule-table thead { display: none; }
            .schedule-group-heading th { display: block; width: 100%; }
            .schedule-table > tbody { margin-bottom: 1rem; border: 1px solid #495057; border-radius: .375rem; overflow: hidden; }
            .schedule-row td { display: grid; grid-template-columns: 4rem minmax(0, 1fr); gap: .5rem; border: 0; overflow-wrap: anywhere; }
            .schedule-row td::before { content: attr(data-label); color: #adb5bd; }
            .schedule-command td { border-top: 1px solid #495057; }
            .schedule-command span { display: block; margin-bottom: .25rem; }
        }
    </style>
@endsection
