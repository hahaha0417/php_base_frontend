<fieldset class="schedule-rule border border-secondary rounded p-3 mb-3" data-index="{{ $index }}">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <legend class="fs-6 w-auto mb-0">第 <span class="rule-number">{{ is_numeric($index) ? $index + 1 : 1 }}</span> 組</legend>
        <button type="button" class="btn btn-sm btn-outline-danger remove-rule">移除</button>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6"><label class="form-label" for="frequency-{{ $index }}">執行週期</label><select class="form-select bg-dark text-light border-secondary" id="frequency-{{ $index }}" name="times[{{ $index }}][frequency]" data-field="frequency" required>
            <option value="">請選擇</option>
            @foreach (['minutes' => '每隔數分鐘', 'hourly' => '每小時', 'daily' => '每天', 'weekly' => '每週', 'monthly' => '每月'] as $value => $label)
                <option value="{{ $value }}" @selected(($rule['frequency'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select></div>
        <div class="col-12 col-md-6" data-show="minutes" hidden><label class="form-label" for="interval-{{ $index }}">間隔</label><select class="form-select bg-dark text-light border-secondary" id="interval-{{ $index }}" name="times[{{ $index }}][interval]">@foreach ([1, 2, 3, 4, 5, 6, 10, 12, 15, 20, 30] as $interval)<option value="{{ $interval }}" @selected((int) ($rule['interval'] ?? 5) === $interval)>每 {{ $interval }} 分鐘</option>@endforeach</select></div>
        <div class="col-12 col-md-6" data-show="hourly" hidden><label class="form-label" for="minutes-{{ $index }}">每小時的分鐘時間點</label><input class="form-control bg-dark text-light border-secondary" id="minutes-{{ $index }}" name="times[{{ $index }}][minutes]" type="text" maxlength="179" value="{{ is_array($rule['minutes'] ?? null) ? implode(', ', $rule['minutes']) : ($rule['minutes'] ?? $rule['minute'] ?? '0') }}" placeholder="例如：0, 15, 30, 45"><div class="form-text text-secondary">輸入 0 至 59，以逗號分隔；例如 0, 30 表示每小時整點及 30 分。</div></div>
        <div class="col-12 col-md-6" data-show="daily weekly monthly"><label class="form-label" for="time-{{ $index }}">執行時間</label><input class="form-control bg-dark text-light border-secondary" id="time-{{ $index }}" name="times[{{ $index }}][time]" type="time" value="{{ $rule['time'] ?? '00:00' }}"></div>
        <div class="col-12 col-md-6" data-show="weekly" hidden><label class="form-label" for="weekday-{{ $index }}">星期</label><select class="form-select bg-dark text-light border-secondary" id="weekday-{{ $index }}" name="times[{{ $index }}][weekday]">@foreach (['日', '一', '二', '三', '四', '五', '六'] as $number => $day)<option value="{{ $number }}" @selected((string) ($rule['weekday'] ?? 0) === (string) $number)>星期{{ $day }}</option>@endforeach</select></div>
        <div class="col-12 col-md-6" data-show="monthly" hidden><label class="form-label" for="monthday-{{ $index }}">每月日期</label><select class="form-select bg-dark text-light border-secondary" id="monthday-{{ $index }}" name="times[{{ $index }}][monthday]">@for ($day = 1; $day <= 31; $day++)<option value="{{ $day }}" @selected((int) ($rule['monthday'] ?? 1) === $day)>{{ $day }} 日</option>@endfor</select><div class="form-text text-secondary">當月沒有該日期時不會執行。</div></div>
    </div>
</fieldset>
