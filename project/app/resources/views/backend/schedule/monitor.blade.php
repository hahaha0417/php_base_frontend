@extends('backend.layout')

@section('content')
    <div class="layout mb-5">
        <?php \hahaha\view\component\backend\sidebar::Instance()->view(); ?>
        <div class="content schedule-monitor-content">
            <h3 class="mb-2">排程監視器</h3>
            <p class="text-secondary">依下一次預定時間排序，30 分鐘內開始倒數，最後 30 秒顯示綠色。綠色僅代表接近預定時間，能否執行請查看區塊內的狀態；排程服務狀態未受監控。</p>
            <form id="monitor-search" class="row g-3 mb-4" role="search">
                <div class="col-12 col-md-4"><label for="monitor-category" class="form-label">分類</label><input id="monitor-category" type="search" maxlength="100" class="form-control bg-dark text-light border-secondary"></div>
                <div class="col-12 col-md-4"><label for="monitor-name" class="form-label">名稱</label><input id="monitor-name" type="search" maxlength="100" class="form-control bg-dark text-light border-secondary"></div>
                <div class="col-12 col-md-4"><label for="monitor-scope" class="form-label">顯示條件</label><select id="monitor-scope" class="form-select bg-dark text-light border-secondary"><option value="enabled">已啟用</option><option value="all">全部</option></select></div>
                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i>搜尋</button></div>
            </form>
            <div id="monitor-status" class="text-secondary mb-3" role="status" aria-live="polite">載入中…</div>
            <div id="monitor-items" class="monitor-grid"></div>
        </div>
    </div>
    <style>
        .schedule-monitor-content { min-width: 0; }
        .monitor-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
        @media (max-width: 1199.98px) { .monitor-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 991.98px) { .monitor-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 575.98px) { .monitor-grid { grid-template-columns: minmax(0, 1fr); } }
        .monitor-card { min-width: 0; padding: 1rem; border: 1px solid #495057; border-radius: .5rem; background: #212529; overflow-wrap: anywhere; }
        .monitor-card-ready { border-color: #198754; background: #173b2b; }
        .monitor-card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: .75rem; }
        .monitor-card h4 { font-size: 1.1rem; margin: .25rem 0 1rem; }
        .monitor-label { color: #adb5bd; font-size: .875rem; }
        .monitor-countdown { font-size: 1.1rem; font-weight: 600; margin: .15rem 0 .75rem; }
        .monitor-state { flex-shrink: 0; padding: .25rem .5rem; border-radius: .3rem; background: #495057; color: #fff; }
        .monitor-card-ready .monitor-state { background: #198754; }
        .monitor-detail { color: #adb5bd; font-size: .875rem; margin-top: .75rem; }
    </style>
    <script>
        const monitorBody = document.getElementById('monitor-items');
        const monitorStatus = document.getElementById('monitor-status');
        let serverOffset = 0;
        let monitorItems = [];
        let loadingMonitor = false;
        let lastMonitorRefresh = 0;
        let refreshPending = false;
        let activeFilters = {category: '', name: '', scope: 'enabled'};
        document.getElementById('monitor-search').addEventListener('submit', function (event) {
            event.preventDefault();
            activeFilters = {category: document.getElementById('monitor-category').value.trim(), name: document.getElementById('monitor-name').value.trim(), scope: document.getElementById('monitor-scope').value};
            if (loadingMonitor) refreshPending = true;
            else refreshMonitor();
        });

        function element(parent, tag, className, value) {
            const node = document.createElement(tag);
            node.className = className;
            node.textContent = value;
            parent.append(node);
            return node;
        }

        async function refreshMonitor() {
            if (loadingMonitor) return;
            loadingMonitor = true;
            try {
                const query = new URLSearchParams(activeFilters);
                const response = await fetch('/backend/schedule/base/monitor/data?' + query, {headers: {'Accept': 'application/json'}, cache: 'no-store'});
                if (!response.ok) throw new Error('request failed');
                const data = await response.json();
                serverOffset = Date.parse(data.server_time) - Date.now();
                monitorItems = data.items;
                monitorBody.replaceChildren();
                if (!monitorItems.length) {
                    element(monitorBody, 'p', 'text-secondary', '沒有符合條件的排程。');
                }
                monitorItems.forEach(function (item) {
                    const card = element(monitorBody, 'article', 'monitor-card', '');
                    item.card = card;
                    const header = element(card, 'div', 'monitor-card-header', '');
                    element(header, 'span', 'monitor-label', item.category || '未分類');
                    item.state = element(header, 'span', 'monitor-state', '未執行');
                    element(card, 'h4', '', item.name);
                    element(card, 'div', 'monitor-label', '預定倒數');
                    item.countdownCell = element(card, 'div', 'monitor-countdown', '—');
                    element(card, 'div', 'monitor-label', '上一次執行狀態');
                    element(card, 'div', '', item.last_status === 'success' ? '成功' : item.last_status === 'failure' ? '失敗' : '尚無紀錄');
                    element(card, 'div', 'monitor-label mt-2', '上鎖');
                    element(card, 'div', '', item.locked ? '已上鎖' : '未上鎖');
                    element(card, 'div', 'mt-2', '');
                    element(card, 'div', 'monitor-label', '下一次預定時間');
                    element(card, 'div', '', item.next_display || '無法計算');
                    element(card, 'div', 'monitor-detail', item.status);
                });
                monitorStatus.textContent = '時區：' + data.timezone + '；每 30 秒更新設定。';
                lastMonitorRefresh = Date.now();
                updateCountdowns();
            } catch (error) {
                monitorStatus.textContent = '無法更新監視器，請確認連線；畫面可能不是最新資料。';
                lastMonitorRefresh = Date.now();
            } finally { loadingMonitor = false; if (refreshPending) { refreshPending = false; refreshMonitor(); } }
        }

        function updateCountdowns() {
            const current = Date.now() + serverOffset;
            let due = false;
            monitorItems.forEach(function (item) {
                item.card.classList.remove('monitor-card-ready');
                item.state.textContent = '未執行';
                if (!item.enabled) { item.countdownCell.textContent = '已停用'; return; }
                if (!item.next_at) { item.countdownCell.textContent = '無法計算'; return; }
                const seconds = Math.max(0, Math.ceil((Date.parse(item.next_at) - current) / 1000));
                if (seconds > 1800) { item.countdownCell.textContent = '30 分鐘內開始倒數'; return; }
                if (seconds <= 30) { item.card.classList.add('monitor-card-ready'); item.state.textContent = '準備執行'; }
                const days = Math.floor(seconds / 86400);
                const hours = Math.floor(seconds % 86400 / 3600);
                const minutes = Math.floor(seconds % 3600 / 60);
                const remainder = seconds % 60;
                item.countdownCell.textContent = (days ? days + ' 天 ' : '') + hours + ' 時 ' + minutes + ' 分 ' + remainder + ' 秒（共 ' + seconds + ' 秒）';
                if (seconds === 0) due = true;
            });
            if ((due && Date.now() - lastMonitorRefresh > 500) || Date.now() - lastMonitorRefresh >= 30000) refreshMonitor();
        }
        refreshMonitor();
        setInterval(updateCountdowns, 1000);
    </script>
@endsection
