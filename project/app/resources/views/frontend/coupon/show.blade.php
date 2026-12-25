@extends('frontend.layout')

@section('content')
<style>
    .haha-detail { min-height: 70vh; padding: 80px 24px; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .haha-detail-inner { max-width: 1100px; margin: auto; }
    .haha-detail-back { color: #ead3a8; text-decoration: none; }
    .haha-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; margin-top: 38px; }
    .haha-detail-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .haha-detail h1 { font-size: clamp(34px, 5vw, 52px); margin: 16px 0 24px; }
    .haha-detail p { color: #bcb5ac; line-height: 1.9; }
    .haha-image-frame { overflow: hidden; border: 1px solid #5e5345; cursor: zoom-in; }
    .haha-image-frame svg { display: block; width: 100%; height: auto; transition: transform .2s ease; }
    .haha-image-frame.is-zoomed { cursor: zoom-out; }
    .haha-image-frame.is-zoomed svg { transform: scale(2); }
    .haha-zoom { margin-top: 14px; padding: 10px 18px; background: transparent; border: 1px solid #d8b77b; color: #ead3a8; cursor: pointer; }
    .haha-zoom:focus-visible, .haha-detail-back:focus-visible { outline: 2px solid #ead3a8; outline-offset: 4px; }
    @media (max-width: 700px) { .haha-detail { padding: 55px 24px; } .haha-detail-grid { grid-template-columns: 1fr; gap: 32px; } }
    @media (prefers-reduced-motion: reduce) { .haha-image-frame svg { transition: none; } }
</style>
<main class="haha-detail">
    <div class="haha-detail-inner">
        <a class="haha-detail-back" href="{{ route('coupon.haha.index') }}">← 返回哈哈劵中心</a>
        <div class="haha-detail-grid">
            <div>
                <div class="haha-image-frame" id="coupon-image">
                    <svg viewBox="0 0 800 500" role="img" aria-labelledby="coupon-image-title" xmlns="http://www.w3.org/2000/svg">
                        <title id="coupon-image-title">{{ $coupon['title'] }}示範劵圖片</title>
                        <rect width="800" height="500" fill="{{ $coupon['background'] }}"/>
                        <rect x="25" y="25" width="750" height="450" rx="12" fill="none" stroke="{{ $coupon['accent'] }}" stroke-width="2"/>
                        <circle cx="690" cy="105" r="115" fill="none" stroke="{{ $coupon['accent'] }}" opacity=".35"/>
                        <circle cx="690" cy="105" r="88" fill="none" stroke="{{ $coupon['accent'] }}" opacity=".25"/>
                        <text x="65" y="110" fill="{{ $coupon['accent'] }}" font-family="sans-serif" font-size="24" letter-spacing="5">HAHA COUPON</text>
                        <text x="65" y="240" fill="#fffaf0" font-family="sans-serif" font-size="54">{{ $coupon['title'] }}</text>
                        <text x="65" y="300" fill="{{ $coupon['accent'] }}" font-family="sans-serif" font-size="20" letter-spacing="3">{{ $coupon['label'] }}</text>
                        <path d="M65 350 H735" stroke="{{ $coupon['accent'] }}" stroke-dasharray="6 9" opacity=".6"/>
                        <text x="65" y="410" fill="#fffaf0" font-family="sans-serif" font-size="20">DEMO / 示範劵</text>
                    </svg>
                </div>
                <button class="haha-zoom" type="button" id="coupon-zoom" aria-pressed="false">⌕ 放大圖片</button>
                <p>點擊圖片或按鈕放大；放大後可移動游標查看細節。</p>
            </div>
            <div>
                <span class="haha-detail-kicker">{{ $coupon['label'] }} / 示範劵</span>
                <h1>{{ $coupon['title'] }}</h1>
                <p>{{ $coupon['description'] }}</p>
                <p>和哈哈哈一起來一碗綠豆冰，享受片刻清涼，為日常增添一點好心情。</p>
                <p>此為示範劵，圖片及內容僅供展示，不提供實際優惠或兌換。</p>
            </div>
        </div>
    </div>
</main>
<script>
    (() => {
        const frame = document.getElementById('coupon-image');
        const button = document.getElementById('coupon-zoom');
        const image = frame.querySelector('svg');
        const toggleZoom = () => {
            const zoomed = frame.classList.toggle('is-zoomed');
            button.setAttribute('aria-pressed', String(zoomed));
            button.textContent = zoomed ? '⌕ 縮小圖片' : '⌕ 放大圖片';
            if (!zoomed) image.style.transformOrigin = 'center';
        };
        frame.addEventListener('click', toggleZoom);
        button.addEventListener('click', toggleZoom);
        frame.addEventListener('pointermove', event => {
            if (!frame.classList.contains('is-zoomed')) return;
            const bounds = frame.getBoundingClientRect();
            image.style.transformOrigin = `${(event.clientX - bounds.left) / bounds.width * 100}% ${(event.clientY - bounds.top) / bounds.height * 100}%`;
        });
    })();
</script>
@endsection
