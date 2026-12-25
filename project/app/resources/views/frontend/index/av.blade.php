@extends('frontend.layout')

@section('content')
<style>
    .av-page { min-height: 100vh; padding: 72px 24px 100px; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .av-inner { max-width: 1300px; margin: auto; }
    .av-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .22em; }
    .av-header { display: flex; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: 48px; }
    .av-header h1 { margin: 14px 0; font-size: clamp(40px, 6vw, 64px); }
    .av-header p { margin: 0; color: #bcb5ac; line-height: 1.8; }
    .av-back { color: #ead3a8; text-decoration: none; white-space: nowrap; }
    .av-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 36px 24px; }
    .av-card { display: block; color: #f7f4ef; text-decoration: none; }
    .av-photo { overflow: hidden; background: #242326; }
    .av-photo img { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; object-position: center top; transition: transform .3s ease; }
    .av-card:hover img, .av-card:focus-visible img { transform: scale(1.04); }
    .av-card:focus-visible { outline: 2px solid #d8b77b; outline-offset: 5px; }
    .av-card-info { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 0; border-bottom: 1px solid #45403a; }
    .av-card h2 { margin: 0; font-size: 19px; }
    .av-card-arrow { color: #d8b77b; font-size: 20px; }
    @media (max-width: 900px) { .av-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 600px) { .av-page { padding: 50px 20px 70px; } .av-header { align-items: flex-start; flex-direction: column; margin-bottom: 30px; } .av-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px 14px; } .av-card h2 { font-size: 16px; } }
    @media (prefers-reduced-motion: reduce) { .av-photo img { transition: none; } }
</style>
<main class="av-page">
    <div class="av-inner">
        <header class="av-header">
            <div><span class="av-kicker">ACTRESS COLLECTION</span><h1>女優區</h1><p>探索精選女優，點選照片查看介紹。此頁為示範內容。</p></div>
            <a class="av-back" href="/home">← 返回新首頁</a>
        </header>
        <div class="av-grid">
            @foreach ($actresses as $actress)
                <a class="av-card" href="{{ url('/home/av/girl') }}?{{ http_build_query(['name' => $actress]) }}">
                    <div class="av-photo"><img src="{{ asset('image/av/'.$actress.'.jpg') }}" alt="{{ $actress }}" loading="lazy"></div>
                    <div class="av-card-info"><h2>{{ $actress }}</h2><span class="av-card-arrow" aria-hidden="true">↗</span></div>
                </a>
            @endforeach
        </div>
    </div>
</main>
@endsection
