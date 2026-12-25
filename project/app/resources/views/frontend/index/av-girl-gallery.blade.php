@extends('frontend.layout')

@section('content')
<style>
    body:has(.fullscreen-gallery) > :not(.fullscreen-gallery):not(script):not(style) { display: none !important; }
    .fullscreen-gallery { position: relative; height: 100vh; height: 100dvh; overflow: hidden; background: #0c0c0e; color: #fff; font-family: 'Noto Sans TC', sans-serif; }
    .gallery-slide { position: absolute; inset: 0; margin: 0; opacity: 0; visibility: hidden; transition: opacity .8s ease, visibility .8s; }
    .gallery-slide.is-active { opacity: 1; visibility: visible; }
    .gallery-slide img { width: 100%; height: 100%; object-fit: contain; }
    .gallery-slide img.gallery-crop-center { transform: scale(1.18); }
    .gallery-slide img.gallery-crop-top { transform: scale(1.35); transform-origin: center top; }
    .gallery-shade { position: absolute; inset: 0; pointer-events: none; background: linear-gradient(180deg, #000b, transparent 25%, transparent 55%, #000c); }
    .gallery-top, .gallery-bottom { position: absolute; z-index: 1; left: clamp(20px, 5vw, 70px); right: clamp(20px, 5vw, 70px); display: flex; align-items: center; justify-content: space-between; gap: 20px; }
    .gallery-top { top: 28px; }
    .gallery-bottom { bottom: 32px; align-items: end; }
    .gallery-back, .gallery-source { color: #f5dfb4; text-decoration: none; }
    .gallery-label { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .gallery-title { font-size: clamp(32px, 5vw, 60px); margin: 10px 0; }
    .gallery-caption { color: #ded8d0; margin: 0 0 8px; }
    .gallery-actions { display: flex; align-items: center; gap: 10px; }
    .gallery-actions button { min-height: 44px; padding: 9px 15px; border: 1px solid #d8b77b; color: #f5dfb4; background: #151515b8; cursor: pointer; }
    .gallery-actions button:hover, .gallery-actions button:focus-visible { background: #d8b77b; color: #111; }
    .gallery-count { min-width: 54px; text-align: center; }
    @media (max-width: 650px) { .gallery-bottom { align-items: flex-start; flex-direction: column; } .gallery-top { align-items: flex-start; } }
    @media (prefers-reduced-motion: reduce) { .gallery-slide { transition: none; } }
</style>
@php
    $localImage = asset('image/av/'.$actress.'.jpg');
    $onlineSlides = [
      '明里紬' => [
        ['image' => 'https://cmore.jp/recruit/img/model/akari/akari.jpg', 'source' => 'https://cmore.jp/recruit/model.html', 'label' => 'C-more'],
        ['image' => 'https://assets.juksy.com/files/articles/126528/6638d7e96f488.jpg', 'source' => 'https://www.juksy.com/tag/%E6%98%8E%E9%87%8C%E7%B4%AC%20%E6%8E%A8%E8%96%A6', 'label' => 'JUKSY'],
        ['image' => 'https://cdn-origin.cool-style.com.tw/cool/2024/05/Snapinsta.app_434948149_388422553965108_8253999005491956889_n_1080.jpg', 'source' => 'https://www.cool-style.com.tw/wd2/archives/1057248', 'label' => 'COOL-STYLE'],
      ],
      '冬月楓' => [
        ['image' => 'https://image.xb1.com/profile/DQ77s3Q8Hb48.jpg', 'source' => 'https://www.gerrickscustom.com/details/mide-407', 'label' => '日本女神排行榜'],
        ['image' => 'https://www.kaitorimax.com/signkai/2015/0510_fuyutsuki_kaede/img/fuyutsuki_kaede_heder.jpg', 'source' => 'https://www.kaitorimax.com/signkai/2015/0510_fuyutsuki_kaede/fuyutsuki_kaede.html', 'label' => '買取りまっくす'],
      ],
      '輝月あんり' => [
        ['image' => 'https://ignewsimg.s3.ap-northeast-1.wasabisys.com/B2B7C98HqzV', 'source' => 'https://instagrammernews.com/detail/2126240187785587925', 'label' => 'Instagrammer News'],
        ['image' => 'https://i.imgur.com/7qCGVbF.jpg', 'source' => 'https://moptt.tw/p/Beauty.M.1531160048.A.E70', 'label' => 'Mo PTT'],
        ['image' => 'https://ignewsimg.s3.ap-northeast-1.wasabisys.com/B6XnR8KnINz', 'source' => 'https://instagrammernews.com/detail/2204403301667835347', 'label' => 'Instagrammer News'],
      ],
      '七沢みあ' => [
        ['image' => 'https://ignewsimg.s3.ap-northeast-1.wasabisys.com/Cbw_oBErLrM', 'source' => 'https://instagrammernews.com/detail/2806022394713258700', 'label' => 'Instagrammer News'],
        ['image' => 'https://livedoor.blogimg.jp/cruise00/imgs/d/6/d61dd8be.jpg', 'source' => 'https://kininaru-geinou-m.blog.jp/archives/35573733.html', 'label' => '気になる芸能まとめ'],
        ['image' => 'https://cdn.v2ph.com/album/AiD0eNoLIhn3XAej.jpg', 'source' => 'https://www.v2ph.com/actor/Mia-Nanasawa', 'label' => 'V2PH'],
      ],
      '倉本蓳' => [
        ['image' => 'https://img.kkkkkkkkk.net/backdrops/Fz2heAsagAA5srp.jpg', 'source' => 'https://www.dramaface.com/info/kuramotosumire', 'label' => '劇面'],
        ['image' => 'https://pbs.twimg.com/media/Fug4qqhakAAjLAH.jpg', 'source' => 'https://twfan.net/user/1425694952051265540/media/1', 'label' => 'ついふぁん！'],
      ],
      '白上咲花' => [
        ['image' => 'https://image.filmpatio.online/pic/GLzDdX-aAAAPIgf.jpg', 'source' => 'https://www.ouxiangdanganku.com/idol/shirakami-emika', 'label' => '偶像档案库'],
        ['image' => 'https://image.tmdb.org/t/p/w600_and_h900_bestv2/lbmM4beA8JbRXX98otCtzj6i33g.jpg', 'source' => 'https://www.themoviedb.org/person/4775679', 'label' => 'TMDB'],
      ],
    ];
    $slides = $onlineSlides[$actress] ?? [];
    while (count($slides) < 3) {
        $slides[] = ['image' => $localImage, 'source' => null, 'label' => '專案示範圖片（網路照片待補）', 'crop' => count($slides) === 2 ? 'gallery-crop-center' : ''];
    }
@endphp
<main class="fullscreen-gallery" id="actress-content" aria-label="{{ $actress }}照片輪播">
    @foreach ($slides as $slide)
        <figure class="gallery-slide @if ($loop->first) is-active @endif" @if (!$loop->first) aria-hidden="true" @endif>
            <img class="{{ $slide['crop'] ?? '' }}" src="{{ $slide['image'] }}" data-fallback="{{ $localImage }}" alt="{{ $actress }}示範照片 {{ $loop->iteration }}">
            <figcaption hidden>{{ $slide['label'] }}</figcaption>
        </figure>
    @endforeach
    <div class="gallery-shade"></div>
    <div class="gallery-top"><a class="gallery-back" href="{{ url('/home/av/girl') }}?{{ http_build_query(['name' => $actress]) }}">← 返回女優介紹</a><span class="gallery-label">PHOTO GALLERY</span></div>
    <div class="gallery-bottom">
        <div><span class="gallery-label">ACTRESS SPOTLIGHT / 示範</span><h1 class="gallery-title">{{ $actress }}</h1><p class="gallery-caption">精選照片・自動輪播</p><span id="gallery-source-wrap">@foreach ($slides as $slide)<span class="gallery-source-item" @if (!$loop->first) hidden @endif>@if ($slide['source'])<a class="gallery-source" href="{{ $slide['source'] }}" target="_blank" rel="noopener noreferrer">圖片來源：{{ $slide['label'] }} ↗</a>@else<span class="gallery-source">{{ $slide['label'] }}</span>@endif</span>@endforeach</span></div>
        <div class="gallery-actions"><button id="gallery-prev" type="button" aria-label="上一張">←</button><span class="gallery-count" id="gallery-count" aria-live="polite">1 / {{ count($slides) }}</span><button id="gallery-next" type="button" aria-label="下一張">→</button><button id="gallery-toggle" type="button" aria-pressed="false">暫停</button></div>
    </div>
</main>
<script>
    (() => {
        const slides = [...document.querySelectorAll('.gallery-slide')];
        const sources = [...document.querySelectorAll('.gallery-source-item')];
        const counter = document.getElementById('gallery-count');
        const toggle = document.getElementById('gallery-toggle');
        let current = 0;
        let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches || slides.length < 2;
        let timer;
        const show = index => {
            slides[current].classList.remove('is-active'); slides[current].setAttribute('aria-hidden', 'true'); sources[current].hidden = true;
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('is-active'); slides[current].removeAttribute('aria-hidden'); sources[current].hidden = false;
            counter.textContent = `${current + 1} / ${slides.length}`;
        };
        const schedule = () => { clearInterval(timer); if (!paused) timer = setInterval(() => show(current + 1), 5000); toggle.textContent = paused ? '播放' : '暫停'; toggle.setAttribute('aria-pressed', String(paused)); };
        document.getElementById('gallery-prev').addEventListener('click', () => { show(current - 1); schedule(); });
        document.getElementById('gallery-next').addEventListener('click', () => { show(current + 1); schedule(); });
        toggle.addEventListener('click', () => { paused = !paused; schedule(); });
        slides.forEach(slide => { const img = slide.querySelector('img'); img.addEventListener('error', () => { if (img.src !== img.dataset.fallback) { img.src = img.dataset.fallback; const index = slides.indexOf(slide); sources[index].textContent = '外部圖片無法載入，顯示專案示範圖片'; } }); });
        if (slides.length < 2) { toggle.disabled = true; document.getElementById('gallery-prev').disabled = true; document.getElementById('gallery-next').disabled = true; }
        schedule();
        if (!location.hash) document.getElementById('actress-content').scrollIntoView({ behavior: 'instant' });
    })();
</script>
@endsection
