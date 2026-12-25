@extends('backend.layout')

@section('content')
    <div class="layout mb-5">
        <?php \hahaha\view\component\backend\sidebar::Instance()->view(); ?>
        <div class="content queue-monitor">
            <h3 class="mb-2">佇列監控器</h3>
            <p class="text-secondary">資料每 15 秒更新。已保留代表工作已被取出，無法保證工作程序仍在執行；此頁不顯示已成功完成的工作。</p>
            <form id="queue-search" class="row g-3 mb-4" role="search">
                <div class="col-12 col-md-6"><label class="form-label" for="queue-search-name">名稱</label><input id="queue-search-name" class="form-control bg-dark text-light border-secondary" type="search" maxlength="200"></div>
                <div class="col-12 col-md-6"><label class="form-label" for="queue-search-queue">佇列</label><input id="queue-search-queue" class="form-control bg-dark text-light border-secondary" type="search" maxlength="200"></div>
                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i>搜尋</button></div>
            </form>
            <div id="queue-info" class="text-secondary mb-3" role="status" aria-live="polite">載入中…</div>
            <div id="queue-messages" aria-live="polite"></div>
            <div id="queue-action-result" class="mb-3" role="status" aria-live="polite"></div>
            <form id="queue-csrf" hidden>@csrf</form>
            <div class="queue-summary mb-4">
                <div class="queue-summary-card"><div class="text-secondary">等待中</div><strong id="count-waiting">—</strong></div>
                <div class="queue-summary-card"><div class="text-secondary">延遲</div><strong id="count-delayed">—</strong></div>
                <div class="queue-summary-card"><div class="text-secondary">已保留</div><strong id="count-reserved">—</strong></div>
                <div class="queue-summary-card"><div class="text-secondary">失敗</div><strong id="count-failed">—</strong></div>
            </div>
            <h4 class="mb-3">最近工作</h4>
            <p class="text-secondary">數量與列表依搜尋條件篩選，每頁顯示 30 筆。時間使用應用程式時區。</p>
            <div class="table-wrapper">
                <table class="table table-dark table-striped queue-table">
                    <thead><tr><th scope="col">名稱</th><th scope="col">佇列</th><th scope="col">上鎖</th><th scope="col">狀態</th><th scope="col">嘗試次數</th><th scope="col">建立／失敗時間</th></tr></thead>
                    <tbody id="queue-items"></tbody>
                </table>
            </div>
            <nav class="d-flex align-items-center gap-3 mt-3" aria-label="工作列表分頁">
                <button id="queue-prev" type="button" class="btn btn-outline-secondary">上一頁</button>
                <span id="queue-page" aria-live="polite"></span>
                <label for="queue-page-select" class="visually-hidden">切換頁數</label>
                <select id="queue-page-select" class="form-select bg-dark text-light border-secondary w-auto" aria-label="切換頁數"></select>
                <button id="queue-next" type="button" class="btn btn-outline-secondary">下一頁</button>
            </nav>
        </div>
    </div>
    <style>
        .queue-monitor { min-width: 0; }
        .queue-summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
        .queue-summary-card { background: #212529; border: 1px solid #495057; border-radius: .5rem; padding: 1rem; }
        .queue-summary-card strong { font-size: 1.5rem; }
        .queue-table td { vertical-align: middle; overflow-wrap: anywhere; }
        .queue-table tr[hidden] { display: none; }
        .queue-lock-toggle { color: inherit; background: none; border: 0; padding: 0; text-align: left; }
        .queue-lock-toggle:hover { text-decoration: underline; }
        @media (max-width: 991.98px) { .queue-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px) {
            .queue-table, .queue-table tbody, .queue-table tr, .queue-table td { display: block; width: 100%; }
            .queue-table thead { display: none; }
            .queue-table tr { margin-bottom: 1rem; border: 1px solid #495057; border-radius: .375rem; overflow: hidden; }
            .queue-table td { display: grid; grid-template-columns: 7rem minmax(0, 1fr); gap: .5rem; border: 0; }
            .queue-table td::before { content: attr(data-label); color: #adb5bd; }
        }
    </style>
    <script>
        const queueInfo = document.getElementById('queue-info');
        const queueMessages = document.getElementById('queue-messages');
        const queueItems = document.getElementById('queue-items');
        let queueLoading = false;
        let queueRefreshPending = false;
        const expandedQueueLocks = new Set();
        let queueFilters = {name: '', queue: ''};
        let queuePage = 1;
        let queueLastPage = 1;
        function readQueueUrl() {
            const params = new URLSearchParams(window.location.search);
            queueFilters = {name: (params.get('name') || '').slice(0, 200), queue: (params.get('queue') || '').slice(0, 200)};
            const page = Number(params.get('page'));
            queuePage = Number.isInteger(page) && page >= 1 && page <= 100000 ? page : 1;
            document.getElementById('queue-search-name').value = queueFilters.name;
            document.getElementById('queue-search-queue').value = queueFilters.queue;
        }
        function writeQueueUrl(replace = false) {
            const url = new URL(window.location.href);
            for (const key of ['name', 'queue']) {
                if (queueFilters[key]) url.searchParams.set(key, queueFilters[key]);
                else url.searchParams.delete(key);
            }
            if (queuePage > 1) url.searchParams.set('page', String(queuePage));
            else url.searchParams.delete('page');
            history[replace ? 'replaceState' : 'pushState'](null, '', url);
        }
        window.addEventListener('popstate', function () {
            readQueueUrl();
            if (queueLoading) queueRefreshPending = true; else refreshQueue();
        });
        readQueueUrl();
        function changeQueuePage(page) {
            queuePage = page;
            writeQueueUrl();
            if (queueLoading) queueRefreshPending = true; else refreshQueue();
        }
        document.getElementById('queue-prev').addEventListener('click', function () { if (queuePage > 1) changeQueuePage(queuePage - 1); });
        document.getElementById('queue-next').addEventListener('click', function () { if (queuePage < queueLastPage) changeQueuePage(queuePage + 1); });
        document.getElementById('queue-page-select').addEventListener('change', function (event) { changeQueuePage(Number(event.target.value)); });
        document.getElementById('queue-search').addEventListener('submit', function (event) {
            event.preventDefault();
            queueFilters = {name: document.getElementById('queue-search-name').value.trim(), queue: document.getElementById('queue-search-queue').value.trim()};
            queuePage = 1;
            writeQueueUrl();
            if (queueLoading) queueRefreshPending = true;
            else refreshQueue();
        });

        function addQueueCell(row, label, value) {
            const cell = document.createElement('td');
            cell.dataset.label = label;
            cell.textContent = value;
            row.append(cell);
        }

        async function refreshQueue() {
            if (queueLoading) return;
            queueLoading = true;
            try {
                const response = await fetch('/backend/queue/base/monitor/data?' + new URLSearchParams({...queueFilters, page: queuePage}), {headers: {'Accept': 'application/json'}, cache: 'no-store'});
                if (!response.ok) throw new Error('request failed');
                const data = await response.json();
                if (queueRefreshPending) return;
                queuePage = data.pagination.page;
                writeQueueUrl(true);
                queueLastPage = data.pagination.last_page;
                document.getElementById('queue-page').textContent = '第 ' + queuePage + ' / ' + queueLastPage + ' 頁，共 ' + data.pagination.total + ' 筆';
                const pageSelect = document.getElementById('queue-page-select');
                if (pageSelect.options.length !== queueLastPage) {
                    pageSelect.replaceChildren();
                    for (let page = 1; page <= queueLastPage; page++) pageSelect.add(new Option('第 ' + page + ' 頁', page));
                }
                pageSelect.value = String(queuePage);
                document.getElementById('queue-prev').disabled = queuePage <= 1;
                document.getElementById('queue-next').disabled = queuePage >= queueLastPage;
                queueInfo.textContent = '佇列連線：' + (data.connection || '未設定') + '；驅動：' + (data.driver || '未設定') + '；時區：' + data.timezone;
                queueMessages.replaceChildren();
                data.messages.forEach(function (message) {
                    const notice = document.createElement('div'); notice.className = 'alert alert-warning'; notice.textContent = message; queueMessages.append(notice);
                });
                ['waiting', 'delayed', 'reserved', 'failed'].forEach(function (key) { document.getElementById('count-' + key).textContent = data.counts[key] ?? '—'; });
                queueItems.replaceChildren();
                if (!data.items.length) {
                    const row = document.createElement('tr'); const cell = document.createElement('td'); cell.colSpan = 6; cell.textContent = data.messages.length ? '目前沒有可顯示的工作資料。' : '沒有符合條件的工作。'; row.append(cell); queueItems.append(row);
                }
                data.items.forEach(function (item) {
                    const row = document.createElement('tr');
                    const nameCell = document.createElement('td');
                    nameCell.dataset.label = '名稱';
                    const toggle = document.createElement('button');
                    toggle.type = 'button';
                    toggle.className = 'queue-lock-toggle';
                    toggle.textContent = '▸ ' + item.name;
                    nameCell.append(toggle);
                    row.append(nameCell);
                    addQueueCell(row, '佇列', item.queue);
                    const lockCell = document.createElement('td');
                    lockCell.dataset.label = '上鎖';
                    if (item.locked && item.lock_token) {
                        const unlock = document.createElement('button');
                        unlock.type = 'button'; unlock.className = 'btn btn-sm btn-warning'; unlock.textContent = '上鎖';
                        unlock.setAttribute('aria-label', '解鎖 ' + item.name);
                        unlock.addEventListener('click', function (event) { event.stopPropagation(); unlockQueueLock(item, unlock); });
                        lockCell.append(unlock);
                    } else lockCell.textContent = item.locked === true ? '已上鎖' : item.locked === false ? '未上鎖' : '未知';
                    row.append(lockCell);
                    addQueueCell(row, '狀態', item.status);
                    addQueueCell(row, '嘗試次數', item.attempts ?? '—');
                    addQueueCell(row, '建立／失敗時間', item.time);
                    queueItems.append(row);
                    const detail = document.createElement('tr');
                    const detailCell = document.createElement('td');
                    detailCell.colSpan = 6;
                    detailCell.className = 'text-secondary';
                    const detailKey = JSON.stringify([item.id, item.queue, item.status === '失敗']);
                    detailCell.textContent = '快取鎖名稱：' + (item.lock_name || '無可用資訊');
                    detail.append(detailCell);
                    function setExpanded(expanded) {
                        detail.hidden = !expanded;
                        toggle.setAttribute('aria-expanded', String(expanded));
                        toggle.textContent = (expanded ? '▾ ' : '▸ ') + item.name;
                        if (expanded) expandedQueueLocks.add(detailKey);
                        else expandedQueueLocks.delete(detailKey);
                    }
                    setExpanded(expandedQueueLocks.has(detailKey));
                    toggle.addEventListener('click', function () { setExpanded(detail.hidden); });
                    row.addEventListener('click', function (event) {
                        if (event.target !== toggle) setExpanded(detail.hidden);
                    });
                    queueItems.append(detail);
                });
            } catch (error) {
                queueInfo.textContent = '無法更新佇列資料，畫面可能不是最新資料。';
            } finally { queueLoading = false; if (queueRefreshPending) { queueRefreshPending = false; refreshQueue(); } }
        }
        async function unlockQueueLock(item, button) {
            if (!confirm('確定強制解除此快取鎖？持有者可能仍在執行，解除後可能發生重複或並行工作。')) return;
            button.disabled = true;
            const body = new FormData();
            body.append('_token', document.querySelector('#queue-csrf input[name="_token"]').value);
            body.append('token', item.lock_token);
            const result = document.getElementById('queue-action-result');
            try {
                const url = item.lock_store === 'database' ? '/backend/queue/base/lock/database/unlock' : '/backend/queue/base/lock/unlock';
                const response = await fetch(url, {method: 'POST', headers: {'Accept': 'application/json'}, body});
                const data = await response.json();
                result.className = 'mb-3 ' + (response.ok ? 'text-success' : 'text-warning');
                result.textContent = data.message || '無法解鎖工作。';
            } catch (error) {
                result.className = 'mb-3 text-warning'; result.textContent = '無法連線，請稍後再試。';
            } finally {
                button.disabled = false;
                if (queueLoading) queueRefreshPending = true; else refreshQueue();
            }
        }
        refreshQueue();
        setInterval(refreshQueue, 15000);
    </script>
@endsection
