@extends('frontend.layout')

@section('content')
<style>
    .home-page { background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .home-page * { box-sizing: border-box; }
    .home-hero { min-height: 570px; display: flex; align-items: end; position: relative; background: linear-gradient(90deg, rgba(12,12,14,.9), rgba(12,12,14,.28)), linear-gradient(0deg, #111113, transparent 55%), url('/image/av/圖.png') center 35% / cover; }
    .home-inner { width: min(1200px, calc(100% - 48px)); margin: auto; }
    .home-hero .home-inner { padding: 140px 0 90px; }
    .home-kicker { color: #d8b77b; font-size: 12px; letter-spacing: .24em; font-weight: 700; }
    .home-hero h1 { font-size: clamp(42px, 7vw, 80px); line-height: 1.15; font-weight: 700; margin: 20px 0; }
    .home-hero p { color: #ddd6cd; line-height: 1.9; max-width: 440px; }
    .home-link { display: inline-block; margin-top: 18px; padding: 13px 24px; border: 1px solid #d8b77b; color: #ead3a8; text-decoration: none; }
    .home-link:hover { background: #d8b77b; color: #111; }
    .home-section { position: relative; overflow: hidden; padding: 78px 0; }
    .home-section .home-inner { position: relative; z-index: 1; }
    #featured { background-image: radial-gradient(circle at 1px 1px, rgba(216,183,123,.17) 1px, transparent 1.5px); background-size: 24px 24px; }
    #featured::before { content: ''; position: absolute; width: 330px; height: 330px; right: -100px; top: -115px; border: 1px solid rgba(216,183,123,.18); border-radius: 50%; box-shadow: 0 0 0 35px rgba(216,183,123,.025), 0 0 0 70px rgba(216,183,123,.025); pointer-events: none; }
    .home-heading { display: flex; justify-content: space-between; align-items: end; gap: 20px; margin-bottom: 28px; }
    .home-heading h2, .home-today h2 { font-size: clamp(28px, 4vw, 40px); margin: 10px 0; }
    .home-heading p, .home-today p { color: #aaa5a0; line-height: 1.9; margin: 0; }
    .home-controls { display: flex; gap: 10px; }
    .home-controls button { width: 48px; height: 48px; background: transparent; color: #e8d2ad; border: 1px solid #5e5345; font-size: 24px; cursor: pointer; }
    .home-controls button:hover, .home-controls button:focus-visible { background: #d8b77b; color: #111; }
    .home-track { display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 60px) / 4); gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: thin; scrollbar-color: #715e43 transparent; padding-bottom: 16px; }
    .home-card { scroll-snap-align: start; min-width: 0; }
    .home-card img { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; object-position: center top; background: #242326; }
    .home-card span { display: block; padding: 15px 0; font-size: 17px; }
    .home-today { background: #1b1a1a; background-image: repeating-linear-gradient(135deg, transparent 0, transparent 36px, rgba(216,183,123,.035) 37px, transparent 38px); }
    .home-today::after { content: '✦'; position: absolute; top: 40px; right: 8%; color: rgba(216,183,123,.2); font-size: clamp(80px, 13vw, 180px); line-height: 1; pointer-events: none; }
    .home-today-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: #45403a; border: 1px solid #45403a; }
    .home-today-block { background: #1b1a1a; padding: clamp(28px, 5vw, 65px); }
    .home-today-block h3 { font-size: 23px; margin: 18px 0; }
    .home-today-intro { max-width: 600px; margin-bottom: 32px !important; }
    .home-coupon { background: #211d19; background-image: radial-gradient(ellipse at 85% 55%, rgba(216,183,123,.12), transparent 43%); }
    .home-coupon::after { content: ''; position: absolute; width: 260px; height: 160px; right: 10%; top: 50%; transform: translateY(-50%) rotate(-12deg); border: 1px solid rgba(216,183,123,.18); border-radius: 18px; box-shadow: 18px 18px 0 -1px #211d19, 18px 18px 0 0 rgba(216,183,123,.12); pointer-events: none; }
    .home-coupon p { color: #aaa5a0; line-height: 1.9; max-width: 600px; }
    @media (max-width: 768px) { .home-hero { min-height: 500px; } .home-track { grid-auto-columns: calc((100% - 20px) / 2); } .home-today-grid { grid-template-columns: 1fr; } .home-section { padding: 55px 0; } }
    @media (prefers-reduced-motion: reduce) { .home-track { scroll-behavior: auto; } }
</style>

<main class="home-page">
    <section class="home-hero" aria-label="首頁橫幅">
        <div class="home-inner">
            <span class="home-kicker">WELCOME TO HAHAHA</span>
            <h1>發現每一天的<br>精彩時刻。</h1>
            <p>在這裡，欣賞喜愛的女優，探索屬於今天的精選與靈感。</p>
            <a class="home-link" href="#featured">探索精選　↗</a>
        </div>
    </section>

    <section class="home-section" id="featured">
        <div class="home-inner">
            <div class="home-heading">
                <div><span class="home-kicker">FEATURED</span><h2>女優精選</h2><p>一起欣賞她們各自迷人的風采。</p></div>
                <div class="home-controls"><button type="button" id="home-prev" aria-label="上一組女優">‹</button><button type="button" id="home-next" aria-label="下一組女優">›</button></div>
            </div>
            <div class="home-track" id="home-track" tabindex="0" aria-label="女優精選輪播">
                @foreach (['冬月楓', '輝月あんり', '明里紬', '七沢みあ', '希咲那奈', '倉本蓳', '五十嵐清華', '白上咲花'] as $actress)
                    <div class="home-card"><img src="{{ asset('image/av/'.$actress.'.jpg') }}" alt="{{ $actress }}" loading="lazy"><span>{{ $actress }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="home-section home-today">
        <div class="home-inner">
            <span class="home-kicker">TODAY'S NOTE</span>
            <h2>今日訊息</h2>
            <p class="home-today-intro">給忙碌的日常一點留白，看看今天值得關注的精彩內容。</p>
            <div class="home-today-grid">
                <article class="home-today-block"><span class="home-kicker">01 / TODAY</span><h3>今日精選</h3><p>從精選女優中尋找喜歡的風格，為今天增添一點驚喜。</p></article>
                <article class="home-today-block"><span class="home-kicker">02 / DISCOVER</span><h3>探索更多</h3><p>放慢腳步，瀏覽不同的風采，發現屬於你的精彩時刻。</p></article>
            </div>
        </div>
    </section>
    <section class="home-section home-coupon">
        <div class="home-inner">
            <span class="home-kicker">HAHA COUPON</span>
            <h2>領哈哈劵中心</h2>
            <p>到領哈哈劵中心看看目前提供的哈哈劵，探索適合你的優惠。</p>
            <a class="home-link" href="/coupon/haha">前往領哈哈劵中心　↗</a>
        </div>
    </section>
</main>
<script>
    (() => {
        const track = document.getElementById('home-track');
        const move = direction => {
            const card = track.querySelector('.home-card');
            if (card) track.scrollBy({ left: direction * (card.offsetWidth + 20), behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        };
        document.getElementById('home-prev').addEventListener('click', () => move(-1));
        document.getElementById('home-next').addEventListener('click', () => move(1));
    })();
</script>
@endsection
