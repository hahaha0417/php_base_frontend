@extends('frontend.layout')

@section('content')
<style>
    .media-page { min-height: 80vh; color: #f4f3ee; font-family: 'Noto Sans TC', sans-serif; background-color: #101317; background-image: linear-gradient(rgba(112,169,177,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(112,169,177,.07) 1px, transparent 1px), radial-gradient(ellipse at 85% 0%, #20383d 0%, transparent 48%); background-size: 48px 48px, 48px 48px, auto; }
    .media-page * { box-sizing: border-box; }
    .media-wrap { width: min(1500px, calc(100% - 48px)); margin: auto; padding: 38px 0 90px; }
    .media-page a { color: #dfc395; text-decoration: none; }
    .media-page a:hover { text-decoration: underline; }
    .media-crumb { color: #aaa9a3; font-size: 14px; }
    .media-heading { margin: 55px 0 35px; display: flex; align-items: end; justify-content: space-between; gap: 24px; }
    .media-search { display: grid; gap: 8px; width: min(360px, 100%); color: #d9d5ce; }
    .media-search input, .media-search select { width: 100%; padding: 12px 16px; color: #f4f3ee; background: #1a2225; border: 1px solid #5b6d6c; }
    .media-search input:focus-visible, .media-search select:focus-visible { outline: 2px solid #d5ba8c; outline-offset: 2px; }
    .media-search-fields { display: grid; grid-template-columns: 125px minmax(0, 1fr); gap: 8px; }
    .media-kicker { color: #d1b17d; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .media-heading h1 { font-size: clamp(36px, 5vw, 62px); font-weight: 700; margin: 14px 0; }
    .media-heading p, .media-help { color: #b1b4b2; line-height: 1.8; }
    .media-wall { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
    .media-tile { padding: 0; text-align: left; color: #f5f2ec; background: #1a2023; border: 1px solid #3d5050; cursor: pointer; overflow: hidden; }
    .media-tile:hover, .media-tile:focus-visible { border-color: #d5ba8c; outline: 2px solid #d5ba8c; outline-offset: 2px; }
    .media-preview { position: relative; display: block; width: 100%; aspect-ratio: 4 / 3; background: #101719; overflow: hidden; }
    .media-preview img, .media-preview video { width: 100%; height: 100%; display: block; object-fit: cover; }
    .media-preview img { object-fit: contain; }
    .media-kind { position: absolute; top: 14px; left: 14px; padding: 5px 10px; background: rgba(10,14,16,.86); color: #e7d2ad; font-size: 12px; letter-spacing: .08em; }
    .media-play { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: grid; place-items: center; width: 58px; height: 58px; border: 1px solid #e6d5b6; border-radius: 50%; background: rgba(12,16,18,.75); font-size: 21px; padding-left: 3px; }
    .media-tile-title { display: block; padding: 18px 20px 4px; font-weight: 600; }
    .media-tile-description { display: block; padding: 0 20px 12px; color: #b1bdb9; font-size: 14px; line-height: 1.7; }
    .media-tags { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 20px 20px; }
    .media-tag { display: inline-block; padding: 4px 10px; border: 1px solid #526d6a; border-radius: 20px; color: #bcd5cf; font-size: 12px; line-height: 1.5; }
    .media-dialog { width: min(1200px, 94vw); max-width: none; max-height: 94vh; padding: 0; border: 1px solid #536061; background: #0b0d0f; color: #f4f3ee; }
    .media-dialog::backdrop { background: rgba(0,0,0,.88); }
    .media-dialog:fullscreen { width: 100%; height: 100%; max-height: none; border: 0; }
    .media-dialog-inner { height: 100%; display: flex; flex-direction: column; }
    .media-view-stage { height: min(67vh, 760px); min-height: 200px; display: flex; justify-content: center; align-items: center; background: #07090a; }
    .media-dialog:fullscreen .media-view-stage { height: auto; flex: 1; min-height: 0; }
    .media-view-stage img, .media-view-stage video { width: 100%; height: 100%; object-fit: contain; display: block; }
    .media-view-stage [hidden] { display: none; }
    .media-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 15px; background: #181b1d; }
    .media-caption { margin-right: auto; font-weight: 600; }
    .media-controls button { color: #f2dfbf; background: #282c2d; border: 1px solid #786a53; padding: 10px 14px; cursor: pointer; }
    .media-controls button:hover, .media-controls button:focus-visible { color: #151515; background: #d9bf92; }
    @media (max-width: 768px) { .media-wall { grid-template-columns: repeat(2, minmax(0, 1fr)); } .media-heading { align-items: stretch; flex-direction: column; } }
    @media (max-width: 480px) { .media-wall { grid-template-columns: 1fr; } .media-caption { width: 100%; } }
</style>
<main class="media-page">
    <div class="media-wrap">
        <nav class="media-crumb" aria-label="麵包屑"><a href="/product">產品</a> / <a href="/product/class1/class2/product">Flow 專案管理工具</a> / 媒體區</nav>
        <header class="media-heading"><div><span class="media-kicker">PRODUCT MEDIA WALL</span><h1>產品媒體牆</h1><p>圖片與影片一起瀏覽，點選項目即可開啟觀看器。</p></div><div class="media-search"><label for="media-search">搜尋媒體</label><div class="media-search-fields"><select id="media-search-field" aria-label="搜尋範圍"><option value="all">全部</option><option value="title">名稱</option><option value="description">說明</option><option value="tags">標籤</option></select><input id="media-search" type="search" placeholder="輸入關鍵字" autocomplete="off"></div></div></header>
        <div class="media-wall" id="media-wall" aria-label="媒體牆">
            <button type="button" class="media-tile" data-media-index="0"><span class="media-preview"><img src="/image/product-flow-demo.svg" alt=""><span class="media-kind">圖片</span></span><span class="media-tile-title">Flow 專案管理工具</span><span class="media-tile-description">示範專案看板，呈現任務與團隊進度。</span><span class="media-tags" aria-label="標籤"><span class="media-tag">專案管理</span><span class="media-tag">團隊協作</span><span class="media-tag">軟體</span></span></button>
            <button type="button" class="media-tile" data-media-index="1"><span class="media-preview"><img src="/image/product-flow-demo.svg" alt=""><span class="media-kind">影片</span><span class="media-play" aria-hidden="true">▶</span></span><span class="media-tile-title">Flow 產品示範影片</span><span class="media-tile-description">無聲示範影片，展示 Flow 工具的介面風格。</span><span class="media-tags" aria-label="標籤"><span class="media-tag">產品展示</span><span class="media-tag">介面設計</span><span class="media-tag">軟體</span></span></button>
            <button type="button" class="media-tile" data-media-index="2"><span class="media-preview"><img src="/image/product-move-demo.svg" alt=""><span class="media-kind">圖片</span></span><span class="media-tile-title">Move 輕巧筆電</span><span class="media-tile-description">輕巧筆電的示範插圖，適合工作與行動使用。</span><span class="media-tags" aria-label="標籤"><span class="media-tag">筆電</span><span class="media-tag">行動辦公</span><span class="media-tag">設備</span></span></button>
            <button type="button" class="media-tile" data-media-index="3"><span class="media-preview"><img src="/image/product-desk-demo.svg" alt=""><span class="media-kind">圖片</span></span><span class="media-tile-title">Desk 桌面配件組</span><span class="media-tile-description">鍵盤、滑鼠與筆記本組成的桌面示範插圖。</span><span class="media-tags" aria-label="標籤"><span class="media-tag">桌面</span><span class="media-tag">鍵盤</span><span class="media-tag">配件</span></span></button>
        </div>
        <p class="media-help" id="media-empty" hidden>找不到符合的媒體，請嘗試其他關鍵字。</p>
    </div>
</main>
<dialog class="media-dialog" id="media-dialog" aria-labelledby="media-caption">
    <div class="media-dialog-inner">
        <div class="media-view-stage"><img id="media-image" alt=""><video id="media-video" controls playsinline hidden></video></div>
        <div class="media-controls"><span class="media-caption" id="media-caption" aria-live="polite"></span><button type="button" id="media-prev">← 上一個</button><button type="button" id="media-next">下一個 →</button><button type="button" id="media-fullscreen">全畫面</button><button type="button" id="media-close">關閉</button></div>
    </div>
</dialog>
<script>
    (() => {
        const items = [
            { type: 'image', src: '/image/product-flow-demo.svg', title: 'Flow 專案管理工具示範畫面' },
            { type: 'video', src: '/image/product-flow-demo.mp4', title: 'Flow 產品示範影片' },
            { type: 'image', src: '/image/product-move-demo.svg', title: 'Move 輕巧筆電示範插圖' },
            { type: 'image', src: '/image/product-desk-demo.svg', title: 'Desk 桌面配件組示範插圖' },
        ];
        const dialog = document.getElementById('media-dialog');
        const image = document.getElementById('media-image');
        const video = document.getElementById('media-video');
        const caption = document.getElementById('media-caption');
        const fullscreen = document.getElementById('media-fullscreen');
        let index = 0;
        const show = next => {
            index = (next + items.length) % items.length;
            const item = items[index];
            video.pause();
            video.removeAttribute('src');
            image.hidden = item.type !== 'image';
            video.hidden = item.type !== 'video';
            caption.textContent = item.title;
            if (item.type === 'image') { image.src = item.src; image.alt = item.title; }
            else { video.src = item.src; video.load(); }
        };
        const open = next => { show(next); if (!dialog.open) dialog.showModal(); };
        document.getElementById('media-wall').addEventListener('click', event => {
            const tile = event.target.closest('[data-media-index]');
            if (tile) open(Number(tile.dataset.mediaIndex));
        });
        const search = document.getElementById('media-search');
        const searchField = document.getElementById('media-search-field');
        const filterMedia = () => {
            const query = search.value.trim().toLocaleLowerCase();
            const selectors = { title: '.media-tile-title', description: '.media-tile-description', tags: '.media-tags' };
            let matches = 0;
            document.querySelectorAll('[data-media-index]').forEach(tile => {
                const text = searchField.value === 'all'
                    ? Object.values(selectors).map(selector => tile.querySelector(selector).textContent).join(' ')
                    : tile.querySelector(selectors[searchField.value]).textContent;
                const match = text.toLocaleLowerCase().includes(query);
                tile.hidden = !match;
                if (match) matches++;
            });
            document.getElementById('media-empty').hidden = matches > 0;
        };
        search.addEventListener('input', filterMedia);
        searchField.addEventListener('change', filterMedia);
        document.getElementById('media-prev').addEventListener('click', () => show(index - 1));
        document.getElementById('media-next').addEventListener('click', () => show(index + 1));
        document.getElementById('media-close').addEventListener('click', () => dialog.close());
        dialog.addEventListener('close', () => video.pause());
        fullscreen.addEventListener('click', async () => {
            try { if (document.fullscreenElement === dialog) await document.exitFullscreen(); else await dialog.requestFullscreen(); }
            catch (error) { caption.textContent = '無法進入全畫面，請使用瀏覽器或影片播放器的全螢幕功能。'; }
        });
        document.addEventListener('fullscreenchange', () => { fullscreen.textContent = document.fullscreenElement === dialog ? '退出全畫面' : '全畫面'; });
    })();
</script>
@endsection
