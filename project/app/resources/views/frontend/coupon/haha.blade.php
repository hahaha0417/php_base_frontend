@extends('frontend.layout')

@section('content')
<style>
    .coupon-page { background: #111113; color: #f7f4ef; min-height: 70vh; padding: 90px 0; font-family: 'Noto Sans TC', sans-serif; }
    .coupon-inner { width: min(1100px, calc(100% - 48px)); margin: auto; }
    .coupon-kicker { color: #d8b77b; font-size: 12px; letter-spacing: .22em; font-weight: 700; }
    .coupon-page h1 { font-size: clamp(38px, 6vw, 64px); margin: 16px 0; }
    .coupon-page h2 { font-size: clamp(26px, 4vw, 36px); margin: 0 0 12px; }
    .coupon-page p { color: #bcb5ac; line-height: 1.8; }
    .coupon-section { margin-top: 70px; }
    .coupon-card { display: flex; justify-content: space-between; align-items: center; gap: 32px; margin-top: 24px; padding: clamp(28px, 5vw, 48px); border: 1px solid #5e5345; background: #211d19; }
    .coupon-card h3 { margin: 12px 0; font-size: 25px; }
    .coupon-card p { margin-bottom: 0; }
    .coupon-button { display: inline-block; background: #d8b77b; border: 1px solid #d8b77b; color: #16130f; padding: 13px 24px; text-decoration: none; white-space: nowrap; cursor: pointer; }
    .coupon-button:hover, .coupon-button:focus-visible { background: #ead3a8; color: #16130f; }
    .coupon-status { color: #ead3a8 !important; }
    .coupon-showcase { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: 24px; }
    .coupon-ticket { position: relative; overflow: hidden; min-height: 240px; padding: clamp(28px, 4vw, 40px); border: 1px solid #776140; background: linear-gradient(135deg, #35291c, #1c1917); }
    .coupon-ticket--night { border-color: #595d83; background: linear-gradient(135deg, #242945, #171925); }
    .coupon-ticket::after { content: ''; position: absolute; right: -55px; bottom: -90px; width: 190px; height: 190px; border: 1px solid currentColor; border-radius: 50%; color: #d8b77b; opacity: .2; }
    .coupon-ticket--night::after { border-radius: 25%; transform: rotate(35deg); color: #aeb9ff; }
    .coupon-ticket h3 { font-size: 25px; margin: 24px 0 12px; }
    .coupon-ticket h3 a { position: relative; z-index: 1; color: #f7f4ef; text-decoration-color: #d8b77b; text-underline-offset: 6px; }
    .coupon-ticket h3 a:hover, .coupon-ticket h3 a:focus-visible { color: #ead3a8; }
    .coupon-ticket p { position: relative; z-index: 1; max-width: 360px; margin: 0; }
    .coupon-ticket--night .coupon-kicker { color: #b8c2ff; }
    @media (max-width: 640px) { .coupon-page { padding: 60px 0; } .coupon-card { align-items: flex-start; flex-direction: column; } .coupon-showcase { grid-template-columns: 1fr; } }
</style>
<main class="coupon-page">
    <div class="coupon-inner">
        <span class="coupon-kicker">HAHA COUPON</span>
        <h1>哈哈劵中心</h1>
        <p>探索最新推出的哈哈劵，領取後即可查看劵的詳細資訊。</p>
        <section class="coupon-section" aria-labelledby="latest-title">
            <span class="coupon-kicker">LATEST RELEASE</span>
            <h2 id="latest-title">最新推出</h2>
            <p>來看看最新的哈哈劵。</p>
            <article class="coupon-card">
                <div>
                    <span class="coupon-kicker">DEMO COUPON / 示範</span>
                    <h3>哈哈劵體驗劵</h3>
                    <p>體驗領劵與查看細節的流程。此劵僅供示範，無實際優惠。</p>
                    @if (session('status')) <p class="coupon-status" role="status">{{ session('status') }}</p> @endif
                </div>
                <div>
                    @if ($claimed)
                        <p class="coupon-status">已領取</p>
                        <a class="coupon-button" href="{{ route('member.coupon') }}">查看哈哈劵細節　↗</a>
                    @else
                        <form method="POST" action="{{ route('coupon.haha.claim') }}">
                            @csrf
                            <button class="coupon-button" type="submit">領取示範劵</button>
                        </form>
                    @endif
                </div>
            </article>
        </section>
        <section class="coupon-section" aria-labelledby="showcase-title">
            <span class="coupon-kicker">COUPON COLLECTION</span>
            <h2 id="showcase-title">哈哈劵介紹</h2>
            <p>認識不同風格的哈哈劵，以下為示範內容，無實際優惠。</p>
            <div class="coupon-showcase">
                <article class="coupon-ticket">
                    <span class="coupon-kicker">01 / GOLDEN MOMENT</span>
                    <h3><a href="{{ route('coupon.haha.show', 1) }}">金色時光劵 ↗</a></h3>
                    <p>以溫暖金色點綴日常，為每個值得期待的時刻增添一點驚喜。</p>
                </article>
                <article class="coupon-ticket coupon-ticket--night">
                    <span class="coupon-kicker">02 / NIGHT DISCOVERY</span>
                    <h3><a href="{{ route('coupon.haha.show', 2) }}">星夜探索劵 ↗</a></h3>
                    <p>以深邃夜色開啟探索靈感，陪你發現不同的精彩內容。</p>
                </article>
            </div>
        </section>
    </div>
</main>
@endsection
