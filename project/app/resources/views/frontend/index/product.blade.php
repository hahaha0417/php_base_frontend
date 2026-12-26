@extends('frontend.layout')

@section('content')
<style>
    .product-page { background: #111113; color: #f5f2ec; font-family: 'Noto Sans TC', sans-serif; }
    .product-page * { box-sizing: border-box; }
    .product-wrap { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }
    .product-hero { position: relative; overflow: hidden; background: #171c24; color: #fff; }
    .product-hero::after { content: ''; position: absolute; width: 560px; height: 560px; right: 4%; top: -160px; border: 1px solid rgba(211,185,138,.25); border-radius: 50%; box-shadow: 0 0 0 70px rgba(211,185,138,.04), 0 0 0 140px rgba(211,185,138,.03); pointer-events: none; }
    .product-hero .product-wrap { position: relative; z-index: 1; padding: 110px 0 120px; }
    .product-kicker { color: #a7824b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .product-hero .product-kicker { color: #ddbf8c; }
    .product-hero h1 { font-size: clamp(40px, 6vw, 68px); font-weight: 700; line-height: 1.2; margin: 20px 0; }
    .product-hero p { max-width: 510px; color: #d3d5d9; line-height: 1.9; }
    .product-hero a { display: inline-block; margin-top: 18px; padding: 12px 24px; color: #1a1c20; background: #ddbf8c; text-decoration: none; }
    .product-section { padding: 78px 0; }
    .product-section h2 { margin: 10px 0; font-size: clamp(28px, 4vw, 38px); font-weight: 700; }
    .product-intro { color: #b7b3ad; margin-bottom: 30px; line-height: 1.8; }
    .product-categories { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .product-category { background: #1d1d20; border: 1px solid #38342f; padding: 26px; }
    .product-category h3 { font-size: 21px; font-weight: 700; margin: 12px 0 18px; }
    .product-category a { color: inherit; text-decoration: none; }
    .product-category a:hover, .product-category a:focus-visible { color: #ddbf8c; text-decoration: underline; }
    .product-category details { border-top: 1px solid #393633; padding: 14px 0; }
    .product-category summary { cursor: pointer; font-weight: 600; }
    .product-category ul { margin: 12px 0 0; padding-left: 22px; color: #c0bbb4; line-height: 2; }
    .product-latest { background: #19191b; }
    .product-news { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .product-card { background: #232326; border: 1px solid #38342f; }
    .product-art { height: 160px; display: grid; place-items: center; background: #28312f; color: #b8d1c8; font-size: 42px; font-weight: 700; letter-spacing: .08em; }
    .product-card:nth-child(2) .product-art { background: #352e28; color: #dbc3a0; }
    .product-card:nth-child(3) .product-art { background: #2b303a; color: #b9c6dc; }
    .product-card-body { padding: 24px; }
    .product-card h3 { font-size: 20px; font-weight: 700; margin: 12px 0; }
    .product-card p { color: #bdb9b3; line-height: 1.8; margin: 0; }
    .product-demo { color: #aaa59e; font-size: 14px; margin-top: 24px; }
    .product-popular { background: #111113; }
    .product-popular .product-card { padding: 26px; }
    .product-popular-number { color: #d7b783; font-size: 32px; font-weight: 700; }
    .product-random { background: #1d1d20; }
    .product-random-layout { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 36px; align-items: center; }
    .product-random-image { width: 100%; aspect-ratio: 4 / 3; object-fit: contain; background: #151719; border: 1px solid #3a3732; }
    .product-random-copy h3 { font-size: 26px; margin: 14px 0; }
    .product-random-copy p { color: #bdb9b3; line-height: 1.9; }
    .product-random-copy button { margin-top: 14px; padding: 12px 22px; color: #e8d0a8; background: transparent; border: 1px solid #b99a68; cursor: pointer; }
    .product-random-copy button:hover, .product-random-copy button:focus-visible { background: #d8b77b; color: #111; }
    @media (max-width: 768px) { .product-random-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .product-hero .product-wrap { padding: 80px 0; } .product-categories, .product-news { grid-template-columns: 1fr; } .product-section { padding: 55px 0; } }
</style>

<main class="product-page">
    <section class="product-hero" aria-label="產品橫幅">
        <div class="product-wrap">
            <span class="product-kicker">HAHAHA PRODUCTS</span>
            <h1>探索產品，<br>讓靈感成為日常。</h1>
            <p>從數位工具到生活配件，探索為不同需求設計的產品提案。</p>
            <a href="#product-categories">探索產品分類　↗</a>
        </div>
    </section>

    <section class="product-section" id="product-categories">
        <div class="product-wrap">
            <span class="product-kicker">EXPLORE BY CATEGORY</span>
            <h2>產品分類</h2>
            <p class="product-intro">從主要分類開始，展開次分類，瀏覽第三層產品類型。</p>
            <div class="product-categories">
                <article class="product-category"><span class="product-kicker">01 / SOFTWARE</span><h3><a href="/product/class1">數位軟體</a></h3>
                    <div class="product-subcategory"><a href="/product/class1/class2">工作效率 →</a><details open><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">專案管理</a></li><li><a href="/product/class1/class2/product">筆記工具</a></li></ul></details></div>
                    <div class="product-subcategory"><a href="/product/class1/class2">創意設計 →</a><details><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">圖片編輯</a></li><li><a href="/product/class1/class2/product">介面設計</a></li></ul></details></div>
                </article>
                <article class="product-category"><span class="product-kicker">02 / DEVICES</span><h3><a href="/product/class1">智慧設備</a></h3>
                    <div class="product-subcategory"><a href="/product/class1/class2">電腦設備 →</a><details open><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">筆記型電腦</a></li><li><a href="/product/class1/class2/product">桌上型電腦</a></li></ul></details></div>
                    <div class="product-subcategory"><a href="/product/class1/class2">行動裝置 →</a><details><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">平板電腦</a></li><li><a href="/product/class1/class2/product">智慧手機</a></li></ul></details></div>
                </article>
                <article class="product-category"><span class="product-kicker">03 / ACCESSORIES</span><h3><a href="/product/class1">生活配件</a></h3>
                    <div class="product-subcategory"><a href="/product/class1/class2">桌面配件 →</a><details open><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">鍵盤與滑鼠</a></li><li><a href="/product/class1/class2/product">螢幕支架</a></li></ul></details></div>
                    <div class="product-subcategory"><a href="/product/class1/class2">外出配件 →</a><details><summary>展開產品</summary><ul><li><a href="/product/class1/class2/product">收納包</a></li><li><a href="/product/class1/class2/product">充電配件</a></li></ul></details></div>
                </article>
            </div>
        </div>
    </section>

    <section class="product-section product-latest" id="latest-products">
        <div class="product-wrap">
            <span class="product-kicker">WHAT'S NEW</span>
            <h2>最新產品資訊</h2>
            <p class="product-intro">看看近期的產品靈感與新品介紹。</p>
            <div class="product-news">
                <article class="product-card"><div class="product-art" aria-hidden="true">01</div><div class="product-card-body"><span class="product-kicker">數位軟體 / 新品示範</span><h3>Flow 專案管理工具</h3><p>整理工作進度與團隊任務，讓每個想法都有清楚的下一步。</p></div></article>
                <article class="product-card"><div class="product-art" aria-hidden="true">02</div><div class="product-card-body"><span class="product-kicker">智慧設備 / 新品示範</span><h3>Move 輕巧筆電</h3><p>輕盈設計搭配俐落外型，為工作與日常保留更多彈性。</p></div></article>
                <article class="product-card"><div class="product-art" aria-hidden="true">03</div><div class="product-card-body"><span class="product-kicker">生活配件 / 新品示範</span><h3>Desk 桌面配件組</h3><p>簡潔收納日常用品，打造舒適有序的工作空間。</p></div></article>
            </div>
            <p class="product-demo">以上分類與產品資訊為示範內容。</p>
        </div>
    </section>
    <section class="product-section product-popular" id="popular-products">
        <div class="product-wrap">
            <span class="product-kicker">POPULAR PICKS</span>
            <h2>熱門產品資訊</h2>
            <p class="product-intro">一起看看受到關注的產品提案。</p>
            <div class="product-news">
                <article class="product-card"><span class="product-popular-number">01</span><h3>Flow 專案管理工具</h3><p>整理任務與進度，讓團隊協作更加順暢。</p></article>
                <article class="product-card"><span class="product-popular-number">02</span><h3>Move 輕巧筆電</h3><p>輕巧外型陪伴工作與日常的各種時刻。</p></article>
                <article class="product-card"><span class="product-popular-number">03</span><h3>Desk 桌面配件組</h3><p>為桌面增添有序又舒適的工作氛圍。</p></article>
            </div>
            <p class="product-demo">熱門排行為示範內容。</p>
        </div>
    </section>
    <section class="product-section product-random" id="random-product">
        <div class="product-wrap">
            <span class="product-kicker">DISCOVER SOMETHING NEW</span>
            <h2>隨機挑選產品圖片</h2>
            <p class="product-intro">隨機探索一款示範產品，也可以再挑選一次。</p>
            <div class="product-random-layout">
                <img class="product-random-image" id="random-product-image" src="/image/product-flow-demo.svg" alt="Flow 專案管理工具示範畫面">
                <div class="product-random-copy" aria-live="polite">
                    <span class="product-kicker">RANDOM PICK / 示範產品</span>
                    <h3 id="random-product-name">Flow 專案管理工具</h3>
                    <p id="random-product-description">集中整理任務與進度，讓團隊協作更順暢。</p>
                    <button type="button" id="random-product-button">再挑選一次 ↻</button>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    (() => {
        const products = [
            { name: 'Flow 專案管理工具', description: '集中整理任務與進度，讓團隊協作更順暢。', image: '/image/product-flow-demo.svg', alt: 'Flow 專案管理工具示範畫面' },
            { name: 'Move 輕巧筆電', description: '輕盈設計搭配俐落外型，為工作與日常保留更多彈性。', image: '/image/product-move-demo.svg', alt: 'Move 輕巧筆電示範插圖' },
            { name: 'Desk 桌面配件組', description: '簡潔收納日常用品，打造舒適有序的工作空間。', image: '/image/product-desk-demo.svg', alt: 'Desk 桌面配件組示範插圖' },
        ];
        let current = -1;
        const selectProduct = () => {
            let index = Math.floor(Math.random() * (products.length - (current < 0 ? 0 : 1)));
            if (current >= 0 && index >= current) index++;
            current = index;
            const product = products[index];
            const image = document.getElementById('random-product-image');
            image.src = product.image;
            image.alt = product.alt;
            document.getElementById('random-product-name').textContent = product.name;
            document.getElementById('random-product-description').textContent = product.description;
        };
        document.getElementById('random-product-button').addEventListener('click', selectProduct);
        selectProduct();
    })();
</script>
@include('frontend.index.product-fullscreen', ['fullscreenTarget' => 'product-categories'])
@endsection
