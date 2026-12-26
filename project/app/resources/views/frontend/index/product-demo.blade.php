@extends('frontend.layout')

@section('content')
<style>
    .product-demo-page { background: #101114; color: #f5f2ec; font-family: 'Noto Sans TC', sans-serif; overflow: hidden; }
    .product-demo-page * { box-sizing: border-box; }
    .product-demo-page a { color: #dfc395; text-decoration: none; }
    .product-demo-page a:hover, .product-demo-page a:focus-visible { text-decoration: underline; }
    .product-demo-crumb { padding: 24px clamp(24px, 5vw, 80px); color: #aaa59e; font-size: 14px; line-height: 2; }
    .product-demo-kicker { display: block; color: #d0ad75; font-size: 12px; font-weight: 700; letter-spacing: .18em; }
    .product-demo-page h1 { font-size: clamp(38px, 5vw, 68px); line-height: 1.2; margin: 18px 0; font-weight: 700; }
    .product-demo-page h2 { font-size: clamp(27px, 3vw, 42px); font-weight: 700; margin: 14px 0 22px; }
    .product-demo-page p { color: #bdb9b2; line-height: 1.9; }
    .product-split { display: grid; grid-template-columns: 1fr 1fr; width: 100%; min-height: 470px; }
    .product-split > div { min-width: 0; }
    .product-copy { padding: clamp(36px, 6vw, 100px); display: flex; flex-direction: column; justify-content: center; }
    .product-tech { position: relative; min-height: 340px; display: grid; place-items: center; overflow: hidden; background-color: #171b20; background-image: linear-gradient(rgba(129,171,180,.09) 1px, transparent 1px), linear-gradient(90deg, rgba(129,171,180,.09) 1px, transparent 1px), radial-gradient(circle at center, #293a40, #111519 70%); background-size: 38px 38px, 38px 38px, auto; }
    .product-tech::before, .product-tech::after { content: ''; position: absolute; width: min(64%, 360px); aspect-ratio: 1; border: 1px solid #779b9e; border-radius: 50%; opacity: .42; }
    .product-tech::after { width: min(80%, 450px); border-style: dashed; opacity: .2; }
    .product-tech svg { position: relative; z-index: 1; width: min(35%, 180px); color: #b5d7d5; filter: drop-shadow(0 0 20px #759fa0); }
    .product-description { padding: clamp(45px, 6vw, 95px); background: #1b1b1e; }
    .product-description-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: 32px; }
    .product-description-card { display: block; background: #242428; border: 1px solid #3b3732; padding: 30px; }
    .product-description-card h3 { color: #f5f2ec; font-size: 22px; margin: 12px 0; }
    .product-description-card p { margin-bottom: 18px; }
    .product-art-panel { min-height: 340px; padding: clamp(30px, 5vw, 80px); display: grid; place-items: center; background: #20252a; }
    .product-art-panel img { display: block; width: 100%; max-height: 440px; object-fit: contain; }
    .product-feature { background: #1c1d20; }
    .product-progress-section { background: #121518; }
    .product-bug-section { background: #211f1d; }
    .product-feature-visual { background: radial-gradient(circle, #354346, #171c20 70%); }
    .product-visual-word { color: #c9b089; font-size: clamp(55px, 9vw, 140px); font-weight: 700; letter-spacing: -.05em; opacity: .75; }
    .product-status { width: 100%; max-width: 480px; padding: 36px; background: #20262a; border: 1px solid #465052; }
    .product-status-header { display: flex; justify-content: space-between; gap: 12px; color: #e1d1b6; margin-bottom: 14px; }
    .product-progress-track { height: 12px; overflow: hidden; background: #3b4142; border-radius: 99px; }
    .product-progress-bar { width: 75%; height: 100%; background: #d1ad74; border-radius: inherit; }
    .product-bug-list { margin: 0; padding-left: 22px; color: #c8c2b8; line-height: 2; }
    .product-demo-note { padding: 30px clamp(24px, 5vw, 80px); margin: 0; font-size: 14px; }
    @media (max-width: 768px) { .product-split, .product-description-grid { grid-template-columns: 1fr; } .product-split { min-height: 0; } .product-tech, .product-art-panel { min-height: 260px; } .product-reverse .product-art-panel { order: -1; } }
</style>
<main class="product-demo-page">
    <nav class="product-demo-crumb" aria-label="麵包屑">
        <a href="/product">產品</a> / <a href="/product/class1">數位軟體</a>
        @if ($section !== 'class1') / <a href="/product/class1/class2">工作效率</a> @endif
        @if ($section === 'product') / 專案管理 @endif
    </nav>

    <div id="product-demo-content">
        @if ($section === 'class1' || $section === 'class2')
            <section class="product-split" aria-labelledby="category-title">
                <div class="product-tech" aria-hidden="true">
                    @if ($section === 'class1')
                        <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="3"><rect x="23" y="23" width="54" height="54" rx="7"/><rect x="37" y="37" width="26" height="26" rx="3"/><path d="M33 12v11M50 12v11M67 12v11M33 77v11M50 77v11M67 77v11M12 33h11M12 50h11M12 67h11M77 33h11M77 50h11M77 67h11"/></svg>
                    @else
                        <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="3"><rect x="19" y="20" width="62" height="60" rx="6"/><path d="M19 36h62M31 48h14v14H31zM54 48h16M54 57h16M31 70h39"/><circle cx="30" cy="28" r="1" fill="currentColor"/><circle cx="38" cy="28" r="1" fill="currentColor"/></svg>
                    @endif
                </div>
                <div class="product-copy">
                    <span class="product-demo-kicker">{{ $section === 'class1' ? 'CATEGORY / 01' : 'CATEGORY / 02' }}</span>
                    <h1 id="category-title">{{ $section === 'class1' ? '數位軟體' : '工作效率' }}</h1>
                    <p>{{ $section === 'class1' ? '探索讓工作更有條理、讓創作更自由的數位工具，為每個想法找到合適的起點。' : '從專案規劃到日常紀錄，探索讓工作流程更順暢的示範產品。' }}</p>
                    <a href="#category-description">探索分類內容 ↓</a>
                </div>
            </section>
            <section class="product-description" id="category-description">
                <span class="product-demo-kicker">EXPLORE</span>
                <h2>{{ $section === 'class1' ? '分類說明' : '產品類型' }}</h2>
                <p>{{ $section === 'class1' ? '依照需求瀏覽次分類，尋找適合工作與創作的工具。' : '選擇產品類型，了解示範產品的功能與進度。' }}</p>
                <div class="product-description-grid">
                    @if ($section === 'class1')
                        <a class="product-description-card" href="/product/class1/class2"><span class="product-demo-kicker">PRODUCTIVITY</span><h3>工作效率</h3><p>管理任務與筆記，讓日常工作井然有序。</p>瀏覽次分類 →</a>
                        <a class="product-description-card" href="/product/class1/class2"><span class="product-demo-kicker">CREATIVE</span><h3>創意設計</h3><p>運用數位工具，將靈感轉化為作品。</p>瀏覽次分類 →</a>
                    @else
                        <a class="product-description-card" href="/product/class1/class2/product"><span class="product-demo-kicker">PROJECT MANAGEMENT</span><h3>專案管理</h3><p>集中管理任務與進度，讓團隊協作更順暢。</p>查看產品 →</a>
                        <a class="product-description-card" href="/product/class1/class2/product"><span class="product-demo-kicker">NOTES</span><h3>筆記工具</h3><p>記錄日常靈感，整理重要資訊。</p>查看產品 →</a>
                    @endif
                </div>
            </section>
        @else
            <section class="product-split" aria-labelledby="product-title">
                <div class="product-art-panel"><img src="/image/product-flow-demo.svg" alt="Flow 專案管理工具示範畫面"></div>
                <div class="product-copy"><span class="product-demo-kicker">PRODUCT / DEMO</span><h1 id="product-title"><a href="/product/class1/class2/product/media">Flow 專案管理工具</a></h1><p>為團隊打造清晰的工作流程，從規劃到完成，掌握每個專案的進度。</p><p><a href="/product/class1/class2/product/media">媒體區：瀏覽圖片與影片 ↗</a></p><a href="#product-features">探索產品特色 ↓</a></div>
            </section>
            <section class="product-split product-feature product-reverse" id="product-features">
                <div class="product-copy"><span class="product-demo-kicker">01 / FEATURES</span><h2>產品特色</h2><p>集中整理任務、進度與團隊資訊，讓每位成員都能掌握接下來的工作。</p><ul class="product-bug-list"><li>任務與進度一目了然</li><li>共享專案資訊，協作更順暢</li><li>清楚追蹤每個重要里程碑</li></ul></div>
                <div class="product-art-panel product-feature-visual" aria-hidden="true"><span class="product-visual-word">FLOW.</span></div>
            </section>
            <section class="product-split product-progress-section" id="product-progress">
                <div class="product-art-panel"><div class="product-status"><div class="product-status-header"><span>示範開發進度</span><strong>75%</strong></div><div class="product-progress-track" role="progressbar" aria-label="示範開發進度" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"><div class="product-progress-bar"></div></div><p>已完成主要功能，持續進行測試與優化。</p></div></div>
                <div class="product-copy"><span class="product-demo-kicker">02 / PROGRESS</span><h2>產品進度</h2><p>目前正進行功能測試與體驗調整。進度數值為示範資料。</p></div>
            </section>
            <section class="product-split product-bug-section product-reverse" id="product-bug-fixes">
                <div class="product-copy"><span class="product-demo-kicker">03 / BUG FIXES</span><h2>Bug 修正</h2><p>持續改善產品穩定性，以下為示範修正紀錄。</p><ul class="product-bug-list"><li>改善任務清單載入時的顯示問題</li><li>修正部分畫面在小螢幕上的排列</li><li>優化專案狀態更新的提示訊息</li></ul></div>
                <div class="product-art-panel product-feature-visual" aria-hidden="true"><span class="product-visual-word">FIX.</span></div>
            </section>
        @endif
        <p class="product-demo-note">此頁為示範內容；各分類及產品連結共用示範頁面。</p>
    </div>
</main>
@include('frontend.index.product-fullscreen', ['fullscreenTarget' => 'product-demo-content'])
@endsection
