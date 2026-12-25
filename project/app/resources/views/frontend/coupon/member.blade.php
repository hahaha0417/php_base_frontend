@extends('frontend.layout')

@section('content')
<style>
    .member-coupons { min-height: 70vh; padding: 80px 24px; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .member-coupons-inner { max-width: 1100px; margin: auto; }
    .member-coupons-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .member-coupons h1 { font-size: clamp(36px, 5vw, 52px); margin: 14px 0; }
    .member-coupons p { color: #bcb5ac; line-height: 1.8; }
    .member-coupons a { color: #ead3a8; }
    .member-coupons-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; }
    .member-coupons-location { text-align: right; flex-shrink: 0; }
    .member-coupons-location p { margin: 0 0 10px; font-size: 14px; }
    .member-coupons-notice { margin: 28px 0 0; padding: 14px 18px; border: 1px solid #776140; background: #211d19; color: #ead3a8 !important; }
    .member-coupons-table-wrap { margin-top: 32px; overflow-x: auto; border: 1px solid #45403a; }
    .member-coupons table { width: 100%; min-width: 600px; border-collapse: collapse; text-align: left; }
    .member-coupons th { background: #211d19; color: #d8b77b; font-size: 13px; font-weight: 600; }
    .member-coupons th, .member-coupons td { padding: 20px 24px; border-bottom: 1px solid #38332f; }
    .member-coupons tbody tr { background: #1b1a1a; }
    .member-coupons tbody tr:last-child td { border-bottom: 0; }
    .member-coupons tbody tr:hover { background: #25211e; }
    .member-coupons small { display: block; color: #aaa5a0; margin-top: 5px; }
    .member-coupons-badge { display: inline-block; padding: 5px 10px; border: 1px solid #66563e; color: #ead3a8; font-size: 13px; white-space: nowrap; }
    .member-coupons-pagination { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-top: 24px; }
    .member-coupons-pages { display: flex; gap: 8px; flex-wrap: wrap; }
    .member-coupons-pages a, .member-coupons-pages span { display: inline-flex; min-width: 40px; height: 40px; align-items: center; justify-content: center; padding: 0 12px; border: 1px solid #5e5345; text-decoration: none; }
    .member-coupons-pages [aria-current="page"] { background: #d8b77b; border-color: #d8b77b; color: #16130f; }
    .member-coupons-pages .disabled { color: #777; }
    @media (max-width: 640px) { .member-coupons { padding: 55px 20px; } .member-coupons th, .member-coupons td { padding: 16px; } .member-coupons-header { flex-direction: column; } .member-coupons-location { align-self: flex-end; } }
</style>
<main class="member-coupons">
    <div class="member-coupons-inner">
        <div class="member-coupons-header">
            <div>
                <span class="member-coupons-kicker">MY HAHA COUPONS</span>
                <h1>我的哈哈劵</h1>
                <p>瀏覽你的哈哈劵。以下清單包含示範資料，無實際優惠；領取狀態保存在目前瀏覽工作階段。</p>
            </div>
            <div class="member-coupons-location">
                <p>目前所在：<a href="{{ route('member.index') }}">會員中心</a> / 我的哈哈劵</p>
                <a href="{{ route('coupon.haha.index') }}">← 返回哈哈劵中心</a>
            </div>
        </div>
        @include('frontend.member.tabs')
        @if (session('status')) <p class="member-coupons-notice" role="status">{{ session('status') }}</p> @endif
        <div class="member-coupons-table-wrap">
            <table>
                <thead><tr><th scope="col">哈哈劵</th><th scope="col">狀態</th><th scope="col">詳細資訊</th></tr></thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td><strong>{{ $coupon['name'] }}</strong><small>{{ $coupon['description'] }}</small></td>
                            <td><span class="member-coupons-badge">{{ $coupon['status'] }}</span></td>
                            <td>@if ($coupon['link']) <a href="{{ $coupon['link'] }}">查看細節 ↗</a> @else <span>—</span> @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <nav class="member-coupons-pagination" aria-label="哈哈劵分頁">
            <p>共 {{ $coupons->total() }} 筆 · 第 {{ $coupons->currentPage() }} / {{ $coupons->lastPage() }} 頁</p>
            <div class="member-coupons-pages">
                @if ($coupons->onFirstPage()) <span class="disabled">上一頁</span> @else <a href="{{ $coupons->previousPageUrl() }}">上一頁</a> @endif
                @for ($page = 1; $page <= $coupons->lastPage(); $page++)
                    @if ($page === $coupons->currentPage()) <span aria-current="page">{{ $page }}</span> @else <a href="{{ $coupons->url($page) }}" aria-label="第 {{ $page }} 頁">{{ $page }}</a> @endif
                @endfor
                @if ($coupons->hasMorePages()) <a href="{{ $coupons->nextPageUrl() }}">下一頁</a> @else <span class="disabled">下一頁</span> @endif
            </div>
        </nav>
    </div>
</main>
@endsection
