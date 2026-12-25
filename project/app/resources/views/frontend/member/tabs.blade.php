<style>
    .member-tabs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin: 30px 0; }
    .member-tabs a { display: block; padding: 20px; border: 1px solid #45403a; background: #1b1a1a; color: #f7f4ef; text-decoration: none; transition: border-color .2s, background .2s; }
    .member-tabs a:hover, .member-tabs a:focus-visible, .member-tabs a[aria-current="page"] { border-color: #d8b77b; background: #2b241c; color: #ead3a8; }
    .member-tabs small { display: block; color: #bca37e; font-size: 11px; letter-spacing: .12em; margin-bottom: 8px; }
    .member-tabs strong { font-size: 17px; }
    @media (max-width: 640px) { .member-tabs { grid-template-columns: 1fr; gap: 8px; } .member-tabs a { padding: 14px 18px; } }
</style>
<nav class="member-tabs" aria-label="會員中心分類">
    <a href="{{ route('member.base') }}" @if (request()->routeIs('member.base')) aria-current="page" @endif><small>01 / PROFILE</small><strong>編輯基本資料</strong></a>
    <a href="{{ route('member.coupon') }}" @if (request()->routeIs('member.coupon')) aria-current="page" @endif><small>02 / COUPONS</small><strong>哈哈劵</strong></a>
    <a href="{{ route('member.password.modify') }}" @if (request()->routeIs('member.password.modify')) aria-current="page" @endif><small>03 / PASSWORD</small><strong>修改密碼</strong></a>
</nav>
