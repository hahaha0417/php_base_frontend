@extends('frontend.layout')

@section('content')
<style>
    .member-page { min-height: 70vh; padding: 80px 24px; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; }
    .member-inner { max-width: 1100px; margin: auto; }
    .member-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .2em; }
    .member-page h1 { margin: 14px 0; font-size: clamp(36px, 5vw, 52px); }
    .member-page p { color: #bcb5ac; line-height: 1.8; }
    .member-page a { color: #ead3a8; }
    .member-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; }
    .member-location { text-align: right; flex-shrink: 0; }
    .member-location p { margin: 0 0 10px; font-size: 14px; }
    .member-notice { border: 1px solid #776140; background: #211d19; padding: 14px 18px; color: #ead3a8 !important; }
    .member-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 32px; }
    .member-card { padding: clamp(24px, 4vw, 38px); background: #1b1a1a; border: 1px solid #45403a; }
    .member-card h2 { font-size: 25px; margin: 12px 0; }
    .member-field { margin-top: 18px; }
    .member-field label { display: block; margin-bottom: 8px; }
    .member-field input { width: 100%; padding: 12px; border: 1px solid #655c51; background: #111113; color: #f7f4ef; }
    .member-button { display: inline-block; margin-top: 22px; padding: 12px 22px; border: 1px solid #d8b77b; background: #d8b77b; color: #16130f; text-decoration: none; cursor: pointer; }
    .member-button:hover { background: #ead3a8; color: #16130f; }
    .member-error { color: #ffb9a9 !important; margin: 7px 0 0; }
    .member-coupon-card { margin-top: 24px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
    @media (max-width: 700px) { .member-page { padding: 55px 20px; } .member-grid { grid-template-columns: 1fr; } .member-coupon-card { display: block; } .member-header { flex-direction: column; } .member-location { align-self: flex-end; } }
</style>
<main class="member-page">
    <div class="member-inner">
        <div class="member-header">
            <div>
                <span class="member-kicker">{{ $section === 'base' ? 'MY PROFILE' : ($section === 'password' ? 'MY PASSWORD' : 'MEMBER CENTER') }}</span>
                <h1>{{ $section === 'base' ? '編輯基本資料' : ($section === 'password' ? '修改密碼' : '會員中心') }}</h1>
                <p>{{ $section === 'base' ? '查看及編輯你的基本資料。' : ($section === 'password' ? '設定目前工作階段的示範密碼。' : '管理基本資料、瀏覽哈哈劵與設定密碼。') }}</p>
            </div>
            <div class="member-location">
                <p>目前所在：@if ($section !== 'index')<a href="{{ route('member.index') }}">會員中心</a> / {{ $section === 'base' ? '編輯基本資料' : '修改密碼' }}@else 會員中心 @endif</p>
                <a href="{{ route('coupon.haha.index') }}">← 返回哈哈劵中心</a>
            </div>
        </div>
        @include('frontend.member.tabs')
        <p class="member-notice">目前為示範頁面，尚未連接會員登入。資料和示範密碼只保存在目前瀏覽工作階段，不會修改正式帳號，示範密碼也無法用來登入。</p>
        @if (session('status')) <p class="member-notice" role="status">{{ session('status') }}</p> @endif
        @if ($section === 'base')
        <div class="member-grid">
            <section class="member-card" aria-labelledby="profile-title">
                <span class="member-kicker">PROFILE</span><h2 id="profile-title">編輯基本資料</h2>
                <form method="POST" action="{{ route('member.profile') }}">
                    @csrf
                    <div class="member-field"><label for="member-name">姓名</label><input id="member-name" name="name" value="{{ old('name', $profile['name']) }}" maxlength="100" required autocomplete="name">@error('name', 'profile') <p class="member-error">{{ $message }}</p> @enderror</div>
                    <div class="member-field"><label for="member-email">電子郵件</label><input id="member-email" name="email" type="email" value="{{ old('email', $profile['email']) }}" maxlength="255" required autocomplete="email">@error('email', 'profile') <p class="member-error">{{ $message }}</p> @enderror</div>
                    <button class="member-button" type="submit">儲存基本資料</button>
                </form>
            </section>
        </div>
        @elseif ($section === 'password')
        <div class="member-grid">
            <section class="member-card" aria-labelledby="password-title">
                <span class="member-kicker">PASSWORD</span><h2 id="password-title">修改示範密碼</h2>
                <p>{{ $hasPassword ? '輸入目前的示範密碼以設定新密碼。' : '首次設定目前工作階段的示範密碼。' }}</p>
                <form method="POST" action="{{ route('member.password') }}">
                    @csrf
                    @if ($hasPassword)<div class="member-field"><label for="current-password">目前示範密碼</label><input id="current-password" name="current_password" type="password" autocomplete="current-password" required>@error('current_password', 'password') <p class="member-error">{{ $message }}</p> @enderror</div>@endif
                    <div class="member-field"><label for="new-password">新示範密碼（至少 8 個字元）</label><input id="new-password" name="password" type="password" minlength="8" autocomplete="new-password" required>@error('password', 'password') <p class="member-error">{{ $message }}</p> @enderror</div>
                    <div class="member-field"><label for="confirm-password">確認新示範密碼</label><input id="confirm-password" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
                    <button class="member-button" type="submit">儲存示範密碼</button>
                </form>
            </section>
        </div>
        @else
        <section class="member-card member-coupon-card" aria-labelledby="coupons-title">
            <div><span class="member-kicker">WELCOME</span><h2 id="coupons-title">歡迎來到會員中心</h2><p>選擇上方分類，管理你的示範資料或查看哈哈劵。</p></div>
        </section>
        @endif
    </div>
</main>
@endsection
