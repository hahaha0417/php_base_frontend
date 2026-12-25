@extends('frontend.layout')

@section('content')
<style>
    .girl-page { position: relative; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .girl-feature { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }
    .girl-copy { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; padding: clamp(40px, 8vw, 128px); }
    .girl-back { color: #ead3a8; text-decoration: none; margin-bottom: 70px; }
    .girl-nav { position: absolute; top: 28px; left: clamp(24px, 8vw, 128px); display: flex; flex-wrap: wrap; gap: 12px 24px; }
    .girl-nav a { position: relative; display: inline-flex; align-items: center; gap: 10px; padding: 11px 16px; border: 1px solid #806c4d; background: linear-gradient(135deg, #30291f, #171819); color: #ead3a8; font-size: 14px; letter-spacing: .08em; text-decoration: none; box-shadow: inset 0 0 0 3px #171819, 0 4px 18px #0006; clip-path: polygon(0 0, calc(100% - 9px) 0, 100% 9px, 100% 100%, 9px 100%, 0 calc(100% - 9px)); }
    .girl-nav a::before { content: ''; width: 7px; height: 7px; border: 1px solid #d8b77b; background: #d8b77b; box-shadow: 0 0 8px #d8b77b99; }
    .girl-nav a:hover, .girl-nav a:focus-visible { border-color: #ead3a8; color: #fff; background: linear-gradient(135deg, #59482d, #22201d); outline: 2px solid #d8b77b; outline-offset: 3px; }
    .girl-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .22em; }
    .girl-copy h1 { margin: 20px 0 12px; font-size: clamp(48px, 7vw, 88px); line-height: 1.15; }
    .girl-subtitle { color: #d8b77b; font-size: 14px; letter-spacing: .15em; }
    .girl-divider { width: 56px; height: 1px; margin: 32px 0; background: #d8b77b; }
    .girl-copy p { max-width: 430px; color: #bcb5ac; line-height: 2; }
    .girl-note { font-size: 14px; }
    .girl-image { min-height: 100vh; }
    .girl-image img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center top; }
    @media (max-width: 700px) { .girl-feature { grid-template-columns: 1fr; min-height: 0; } .girl-copy { padding: 80px 24px 55px; } .girl-back { margin-bottom: 45px; } .girl-image { min-height: 0; aspect-ratio: 4 / 5; } }
    @media (display-mode: fullscreen) and (min-width: 701px) {
        body:has(.girl-page) > :not(.girl-page):not(script) { display: none !important; }
        .girl-page, .girl-feature { height: 100vh; min-height: 0; }
        .girl-copy { min-height: 0; overflow-y: auto; }
        .girl-back { margin-bottom: clamp(20px, 5vh, 70px); }
        .girl-image { min-height: 0; height: 100vh; }
        .girl-image img { object-fit: contain; object-position: center; }
    }
</style>
<main class="girl-page" id="actress-content">
    <article class="girl-feature">
        <div class="girl-copy">
            <nav class="girl-nav" aria-label="女優介紹選單">
                <a href="{{ url('/av/girl/detail') }}?{{ http_build_query(['name' => $actress]) }}" target="_blank" rel="noopener noreferrer" aria-label="詳細介紹（另開分頁）">詳細介紹</a>
                <a href="{{ url('/av/girl/nav') }}?{{ http_build_query(['name' => $actress]) }}" target="_blank" rel="noopener noreferrer" aria-label="輪播圖（另開分頁）">輪播圖</a>
            </nav>
            <a class="girl-back" href="/home/av">← 返回女優區</a>
            <span class="girl-kicker">ACTRESS PROFILE / 示範</span>
            <h1>{{ $actress }}</h1>
            <span class="girl-subtitle">ACTRESS SPOTLIGHT</span>
            <div class="girl-divider"></div>
            <p>透過精選照片，一起欣賞{{ $actress }}的風采。在這裡放慢腳步，探索屬於她的精彩瞬間。</p>
            <p class="girl-note">此頁為介紹版面示範，內容可依實際資料更新。</p>
        </div>
        <div class="girl-image"><img src="{{ asset('image/av/'.$actress.'.jpg') }}" alt="{{ $actress }}" fetchpriority="high"></div>
    </article>
</main>
<script>
    window.addEventListener('load', () => {
        if (!location.hash) document.getElementById('actress-content').scrollIntoView({ behavior: 'instant' });
    });
</script>
@endsection
