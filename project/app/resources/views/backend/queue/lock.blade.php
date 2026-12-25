@extends('backend.layout')

@section('content')
    <div class="layout mb-5">
        <?php \hahaha\view\component\backend\sidebar::Instance()->view(); ?>
        <div class="content queue-lock-content">
            <h3 class="mb-2">Job佇列鎖監視</h3>
            <p class="text-secondary">顯示 Laravel 佇列的 Redis 快取鎖及資料庫測試工作的快取鎖。鎖到期或解鎖後不再顯示。</p>
            <form id="lock-search" class="row g-3 mb-4" role="search">
                <div class="col-12 col-md-6"><label class="form-label" for="lock-name">鎖名稱</label><input id="lock-name" type="search" maxlength="200" class="form-control bg-dark text-light border-secondary"></div>
                <div class="col-12 col-md-6"><label class="form-label" for="lock-state">鎖定</label><select id="lock-state" class="form-select bg-dark text-light border-secondary"><option value="all">全部</option><option value="locked">上鎖</option><option value="unlocked">已逾時</option></select></div>
                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i>搜尋</button></div>
            </form>
            <div id="lock-info" class="text-secondary mb-3" role="status" aria-live="polite">載入中…</div>
            <div id="lock-action-result" class="mb-3" role="status" aria-live="polite"></div>
            <form id="lock-csrf" hidden>@csrf</form>
            <div id="lock-message" aria-live="polite"></div>
            <p class="text-secondary">最多顯示 30 筆符合條件的鎖，每 15 秒更新。逾時時間使用應用程式時區；鎖沒有設定 TTL 時會顯示「無到期時間」。</p>
            <div class="table-wrapper">
                <table class="table table-dark table-striped lock-table">
                    <thead><tr><th scope="col">鎖名稱</th><th scope="col">儲存區</th><th scope="col">上鎖</th><th scope="col">逾時</th></tr></thead>
                    <tbody id="lock-items"></tbody>
                </table>
            </div>
        </div>
    </div>
    <style>
        .queue-lock-content { min-width: 0; }
        .lock-table td { vertical-align: middle; overflow-wrap: anywhere; }
        @media (max-width: 767.98px) {
            .lock-table, .lock-table tbody, .lock-table tr, .lock-table td { display: block; width: 100%; }
            .lock-table thead { display: none; }
            .lock-table tr { margin-bottom: 1rem; border: 1px solid #495057; border-radius: .375rem; overflow: hidden; }
            .lock-table td { display: grid; grid-template-columns: 6rem minmax(0, 1fr); gap: .5rem; border: 0; }
            .lock-table td::before { content: attr(data-label); color: #adb5bd; }
        }
    </style>
    <script>
        const lockInfo = document.getElementById('lock-info');
        const lockMessage = document.getElementById('lock-message');
        const lockItems = document.getElementById('lock-items');
        let lockLoading = false;
        let lockRefreshPending = false;
        let lockFilters = {name: '', lock: 'all'};
        let lockServerOffset = 0;
        let activeLockRows = [];

        document.getElementById('lock-search').addEventListener('submit', function (event) {
            event.preventDefault();
            lockFilters = {name: document.getElementById('lock-name').value.trim(), lock: document.getElementById('lock-state').value};
            if (lockLoading) lockRefreshPending = true;
            else refreshLocks();
        });

        function addLockCell(row, label, value) {
            const cell = document.createElement('td');
            cell.dataset.label = label;
            cell.textContent = value;
            row.append(cell);
        }

        async function refreshLocks() {
            if (lockLoading) return;
            lockLoading = true;
            try {
                const response = await fetch('/backend/queue/base/lock/data?' + new URLSearchParams(lockFilters), {headers: {'Accept': 'application/json'}, cache: 'no-store'});
                if (!response.ok) throw new Error('request failed');
                const data = await response.json();
                lockInfo.textContent = 'Redis 鎖連線：' + (data.connection || '未設定') + '；時區：' + data.timezone + (data.truncated ? '；結果或掃描範圍已達上限' : '');
                lockServerOffset = data.server_time_ms - Date.now();
                activeLockRows = [];
                lockMessage.replaceChildren();
                if (data.message) { const notice = document.createElement('div'); notice.className = 'alert alert-warning'; notice.textContent = data.message; lockMessage.append(notice); }
                lockItems.replaceChildren();
                if (!data.items.length) {
                    const row = document.createElement('tr'); const cell = document.createElement('td'); cell.colSpan = 4; cell.textContent = data.message ? '目前沒有可顯示的鎖資料。' : '沒有符合條件的快取鎖。'; row.append(cell); lockItems.append(row);
                }
                data.items.forEach(function (item) {
                    const row = document.createElement('tr');
                    addLockCell(row, '鎖名稱', item.name);
                    addLockCell(row, '儲存區', item.store === 'database' ? 'Database' : 'Redis');
                    const state = document.createElement('td');
                    state.dataset.label = '上鎖';
                    if (item.locked) {
                        const button = document.createElement('button');
                        button.type = 'button'; button.className = 'btn btn-sm btn-warning'; button.textContent = '上鎖';
                        button.setAttribute('aria-label', '解鎖 ' + item.name);
                        button.addEventListener('click', function () { unlockCacheLock(item, button); });
                        state.append(button);
                    } else state.textContent = '已逾時';
                    row.append(state);
                    const expiryCell = document.createElement('td'); expiryCell.dataset.label = '逾時'; row.append(expiryCell);
                    activeLockRows.push({item, state, expiryCell});
                    lockItems.append(row);
                });
                updateLockCountdowns();
            } catch (error) {
                lockInfo.textContent = '無法更新上鎖資料，畫面可能不是最新資料。';
            } finally { lockLoading = false; if (lockRefreshPending) { lockRefreshPending = false; refreshLocks(); } }
        }
        function updateLockCountdowns() {
            const now = Date.now() + lockServerOffset;
            activeLockRows.forEach(function (row) {
                if (row.item.expires_unix_ms === null) { row.expiryCell.textContent = '無到期時間'; return; }
                const seconds = Math.max(0, Math.ceil((row.item.expires_unix_ms - now) / 1000));
                row.expiryCell.textContent = row.item.expires_at + (seconds > 0 ? '（TTL 剩餘 ' + seconds + ' 秒）' : '（已逾時）');
                if (seconds === 0 && row.item.locked) { row.item.locked = false; row.state.textContent = '已逾時'; }
            });
        }
        async function unlockCacheLock(item, button) {
            if (!confirm('確定強制解除此快取鎖？持有者可能仍在執行，解除後可能發生重複或並行工作。')) return;
            const result = document.getElementById('lock-action-result');
            button.disabled = true;
            const body = new FormData();
            body.append('_token', document.querySelector('#lock-csrf input[name="_token"]').value);
            body.append('token', item.token);
            try {
                const url = item.store === 'database' ? '/backend/queue/base/lock/database/unlock' : '/backend/queue/base/lock/unlock';
                const response = await fetch(url, {method: 'POST', headers: {'Accept': 'application/json'}, body});
                const data = await response.json();
                result.className = 'mb-3 ' + (response.ok ? 'text-success' : 'text-warning');
                result.textContent = data.message || '無法解鎖工作。';
                if (lockLoading) lockRefreshPending = true; else refreshLocks();
            } catch (error) {
                result.className = 'mb-3 text-warning';
                result.textContent = '無法解鎖工作，請確認連線後再試。';
            } finally { button.disabled = false; }
        }
        refreshLocks();
        setInterval(updateLockCountdowns, 1000);
        setInterval(refreshLocks, 15000);
    </script>
@endsection
