@extends('frontend.layout')

@section('content')
<main style="background:#111113;color:#f7f4ef;min-height:70vh;padding:90px 24px;font-family:'Noto Sans TC',sans-serif;">
    <div style="max-width:800px;margin:auto;">
        <span style="color:#d8b77b;font-size:12px;letter-spacing:.22em;">HAHA COUPON / DEMO</span>
        <h1 style="margin:16px 0;font-size:clamp(32px,5vw,48px);">哈哈劵體驗劵</h1>
        <p style="color:#bcb5ac;line-height:1.9;">這是一張用於體驗領劵流程的示範劵，不提供實際優惠。領取狀態保存在目前的瀏覽工作階段。</p>
        <a href="{{ route('coupon.haha.index') }}" style="display:inline-block;margin-top:20px;padding:13px 24px;border:1px solid #d8b77b;color:#ead3a8;text-decoration:none;">← 返回哈哈劵中心</a>
    </div>
</main>
@endsection
