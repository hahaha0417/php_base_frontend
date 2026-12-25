@extends('frontend.layout')

@section('content')
<style>
    .extra-page { min-height: 100vh; padding: 60px 24px 90px; color: #f7f4ef; background: #111113; font-family: 'Noto Sans TC', sans-serif; }
    .extra-inner { max-width: 1200px; margin: auto; }
    .extra-nav { display: flex; gap: 24px; flex-wrap: wrap; margin-bottom: 50px; }
    .extra-nav a, .extra-back { color: #ead3a8; text-underline-offset: 5px; }
    .extra-nav [aria-current="page"] { color: #fff; font-weight: 700; }
    .extra-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .extra-page h1 { font-size: clamp(38px, 6vw, 64px); margin: 16px 0; }
    .extra-page p { color: #bcb5ac; line-height: 1.9; }
    .extra-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-top: 38px; }
    .extra-photo { width: 100%; height: min(70vh, 700px); object-fit: contain; background: #1b1a1a; }
    .extra-copy h2 { font-size: 28px; margin-bottom: 20px; }
    .extra-gallery { max-width: 800px; margin-top: 38px; }
    .extra-slide { margin: 0; }
    .extra-slide[hidden] { display: none; }
    .extra-slide figcaption { padding: 15px 0; color: #ead3a8; }
    .extra-controls { display: flex; align-items: center; gap: 16px; margin-top: 18px; }
    .extra-controls button { border: 1px solid #d8b77b; padding: 10px 20px; color: #ead3a8; background: transparent; cursor: pointer; }
    .extra-controls button:hover, .extra-controls button:focus-visible { background: #d8b77b; color: #111; }
    @media (max-width: 700px) { .extra-page { padding: 45px 20px 65px; } .extra-grid { grid-template-columns: 1fr; gap: 25px; } .extra-photo { height: 65vh; } }
</style>
<main class="extra-page" id="actress-content">
    <div class="extra-inner">
        <nav class="extra-nav" aria-label="女優介紹選單">
            <a href="{{ url('/home/av/girl') }}?{{ http_build_query(['name' => $actress]) }}">← 返回女優介紹</a>
            <a href="{{ url('/av/girl/detail') }}?{{ http_build_query(['name' => $actress]) }}" @if ($section === 'detail') aria-current="page" @endif>詳細介紹</a>
            <a href="{{ url('/av/girl/nav') }}?{{ http_build_query(['name' => $actress]) }}" @if ($section === 'gallery') aria-current="page" @endif>輪播圖</a>
        </nav>
        @if ($section === 'detail')
            <span class="extra-kicker">ACTRESS PROFILE / 示範</span>
            <h1>{{ $actress }}・詳細介紹</h1>
            <div class="extra-grid">
                <div class="extra-copy"><h2>認識 {{ $actress }}</h2><p>透過精選照片，欣賞{{ $actress }}的風采，探索令人印象深刻的精彩瞬間。</p><p>此頁為示範版面，詳細資料將依實際內容更新。</p><a class="extra-back" href="/home/av">探索更多女優 ↗</a></div>
                <img class="extra-photo" src="{{ asset('image/av/'.$actress.'.jpg') }}" alt="{{ $actress }}">
            </div>
        @else
            <span class="extra-kicker">PHOTO CAROUSEL / 示範</span>
            <h1>女優精選輪播</h1>
            <p>從 {{ $actress }} 開始，瀏覽女優區的示範照片。</p>
            <div class="extra-gallery" aria-label="女優照片輪播">
                @foreach (array_values(array_unique(array_merge([$actress], $actresses))) as $person)
                    <figure class="extra-slide" @if (!$loop->first) hidden @endif><img class="extra-photo" src="{{ asset('image/av/'.$person.'.jpg') }}" alt="{{ $person }}" @if (!$loop->first) loading="lazy" @endif><figcaption>{{ $person }}</figcaption></figure>
                @endforeach
                <div class="extra-controls"><button type="button" id="gallery-prev">← 上一張</button><span id="gallery-count" aria-live="polite">1 / {{ count($actresses) }}</span><button type="button" id="gallery-next">下一張 →</button></div>
            </div>
            <script>
                (() => {
                    const slides = [...document.querySelectorAll('.extra-slide')];
                    const count = document.getElementById('gallery-count');
                    let current = 0;
                    const move = direction => { slides[current].hidden = true; current = (current + direction + slides.length) % slides.length; slides[current].hidden = false; count.textContent = `${current + 1} / ${slides.length}`; };
                    document.getElementById('gallery-prev').addEventListener('click', () => move(-1));
                    document.getElementById('gallery-next').addEventListener('click', () => move(1));
                })();
            </script>
        @endif
    </div>
</main>
<script>
    window.addEventListener('load', () => {
        if (!location.hash) document.getElementById('actress-content').scrollIntoView({ behavior: 'instant' });
    });
</script>
@endsection
