@extends('frontend.layout')

@section('content')
<style>
    .cart-page { min-height: 75vh; background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; padding: 75px 0 100px; }
    .cart-page * { box-sizing: border-box; }
    .cart-inner { width: min(1100px, calc(100% - 48px)); margin: auto; }
    .cart-back { color: #d8b77b; text-decoration: none; }
    .cart-kicker { display: block; margin-top: 45px; color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .22em; }
    .cart-page h1 { font-size: clamp(38px, 6vw, 60px); margin: 12px 0; }
    .cart-intro, .cart-note { color: #bcb5ac; line-height: 1.8; }
    .cart-layout { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(280px, 1fr); gap: 24px; margin-top: 38px; align-items: start; }
    .cart-panel { border: 1px solid #51473d; background: #1d1b1b; padding: clamp(24px, 4vw, 36px); }
    .cart-panel h2 { font-size: 23px; margin: 0 0 20px; }
    .cart-list { list-style: none; padding: 0; margin: 0; }
    .cart-list li { display: flex; justify-content: space-between; gap: 20px; padding: 20px 0; border-bottom: 1px solid #484039; }
    .cart-list li:first-child { padding-top: 0; }
    .cart-item-name { font-size: 18px; font-weight: 700; }
    .cart-item-meta { color: #aaa39a; margin: 7px 0 0; line-height: 1.7; }
    .cart-item-price { color: #e8d1aa; white-space: nowrap; }
    .cart-total { display: flex; justify-content: space-between; margin-top: 24px; font-size: 20px; color: #ead3a8; }
    .cart-choice { display: flex; align-items: center; gap: 12px; padding: 15px; margin: 10px 0; border: 1px solid #554a3e; cursor: pointer; }
    .cart-choice:has(input:checked) { border-color: #d8b77b; background: #29231e; }
    .cart-choice input { accent-color: #d8b77b; }
    .cart-delivery { margin-top: 32px !important; }
    .cart-submit { width: 100%; padding: 14px 20px; margin-top: 25px; background: #d8b77b; border: 1px solid #d8b77b; color: #17130e; font-weight: 700; cursor: pointer; }
    .cart-submit:hover, .cart-submit:focus-visible { background: #ead3a8; }
    .cart-submit:disabled { opacity: .5; cursor: not-allowed; }
    .cart-status { color: #ead3a8; line-height: 1.8; }
    @media (max-width: 700px) { .cart-layout { grid-template-columns: 1fr; } .cart-page { padding-top: 50px; } }
</style>
<main class="cart-page">
    <div class="cart-inner">
        <a class="cart-back" href="/ticket">← 返回演唱會列表</a>
        <span class="cart-kicker">YOUR TICKETS / CHECKOUT</span>
        <h1>門票購物車</h1>
        <p class="cart-intro">確認場次與張數，選擇付款方式及取票方式。</p>
        <p class="cart-note">此頁為示範流程，不會連接金流、建立真實訂單或產生取票憑證。</p>
        <div class="cart-layout">
            <section class="cart-panel" aria-labelledby="cart-items-title">
                <h2 id="cart-items-title">訂單內容</h2>
                <p id="cart-empty" hidden>購物車目前沒有門票，請先返回演唱會列表選擇。</p>
                <ul class="cart-list" id="cart-list"></ul>
                <div class="cart-total"><span>合計</span><strong id="cart-total">NT$ 0</strong></div>
            </section>
            <form class="cart-panel" id="cart-form">
                <h2>付款方式</h2>
                <label class="cart-choice"><input type="radio" name="payment" value="LINE Pay" required> LINE Pay</label>
                <label class="cart-choice"><input type="radio" name="payment" value="綠界" required> 綠界</label>
                <h2 class="cart-delivery">取票方式</h2>
                <label class="cart-choice"><input type="radio" name="delivery" value="ibon" checked> ibon 取票</label>
                <button class="cart-submit" id="cart-submit" type="submit" disabled>確認示範下單</button>
                <p class="cart-status" id="cart-status" role="status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</main>
<script>
    (() => {
        const list = document.getElementById('cart-list');
        const status = document.getElementById('cart-status');
        const submit = document.getElementById('cart-submit');
        let items = [];
        try {
            const saved = JSON.parse(sessionStorage.getItem('ticket-cart') || '[]');
            if (Array.isArray(saved)) items = saved.filter(item => item && typeof item.name === 'string' && typeof item.title === 'string' && typeof item.date === 'string' && typeof item.venue === 'string' && Number.isFinite(item.price) && item.price >= 0 && Number.isInteger(item.quantity) && item.quantity >= 1 && item.quantity <= 4);
        } catch (error) {
            status.textContent = '無法讀取購票清單，請返回演唱會列表重新選擇。';
        }
        let total = 0;
        items.forEach(item => {
            total += item.price * item.quantity;
            const row = document.createElement('li');
            const details = document.createElement('div');
            const name = document.createElement('div');
            name.className = 'cart-item-name';
            name.textContent = `${item.name}・${item.title}`;
            const meta = document.createElement('p');
            meta.className = 'cart-item-meta';
            meta.textContent = `${item.date} / ${item.venue} / ${item.quantity} 張`;
            const price = document.createElement('strong');
            price.className = 'cart-item-price';
            price.textContent = `NT$ ${(item.price * item.quantity).toLocaleString('zh-TW')}`;
            details.append(name, meta);
            row.append(details, price);
            list.append(row);
        });
        document.getElementById('cart-empty').hidden = items.length > 0;
        document.getElementById('cart-total').textContent = `NT$ ${total.toLocaleString('zh-TW')}`;
        submit.disabled = items.length === 0;
        document.getElementById('cart-form').addEventListener('submit', event => {
            event.preventDefault();
            if (!items.length) return;
            const payment = document.querySelector('input[name="payment"]:checked');
            if (!payment) return;
            status.textContent = `示範下單完成：${payment.value}，ibon 取票。此操作未付款，也未建立真實訂單或取票憑證。`;
            submit.disabled = true;
            try { sessionStorage.removeItem('ticket-cart'); } catch (error) { /* Demonstration can still be completed. */ }
        });
    })();
</script>
@endsection
