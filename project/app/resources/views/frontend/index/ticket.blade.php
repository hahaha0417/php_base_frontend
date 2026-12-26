@extends('frontend.layout')

@section('content')
@php
    $events = [
        ['name' => '明里紬', 'title' => '星光之夜演唱會', 'date' => '2027.03.20', 'day' => 'SAT / 19:00', 'venue' => '台北・星光音樂廳', 'price' => 2800, 'image' => '明里紬'],
        ['name' => '冬月楓', 'title' => '楓之旋律演唱會', 'date' => '2027.04.10', 'day' => 'SAT / 19:30', 'venue' => '台中・光影展演中心', 'price' => 2400, 'image' => '冬月楓'],
        ['name' => '輝月あんり', 'title' => '月光回響演唱會', 'date' => '2027.05.08', 'day' => 'SAT / 18:30', 'venue' => '高雄・海港音樂館', 'price' => 2600, 'image' => '輝月あんり'],
        ['name' => '七沢みあ', 'title' => '夢境音樂之夜', 'date' => '2027.06.12', 'day' => 'SAT / 19:00', 'venue' => '台北・星光音樂廳', 'price' => 2200, 'image' => '七沢みあ'],
    ];
@endphp
<style>
    .ticket-page { background: #111113; color: #f7f4ef; font-family: 'Noto Sans TC', sans-serif; min-height: 70vh; }
    .ticket-page * { box-sizing: border-box; }
    .ticket-inner { width: min(1200px, calc(100% - 48px)); margin: auto; }
    .ticket-hero { padding: 105px 0 90px; background: radial-gradient(ellipse at 80% 30%, #5b4030 0, transparent 40%), linear-gradient(120deg, #171416, #29201d 65%, #171416); border-bottom: 1px solid #51483c; }
    .ticket-kicker { color: #d8b77b; font-size: 12px; font-weight: 700; letter-spacing: .22em; }
    .ticket-hero h1 { font-size: clamp(42px, 7vw, 76px); margin: 18px 0; line-height: 1.15; }
    .ticket-hero p, .ticket-intro { color: #c0b8ae; line-height: 1.8; }
    .ticket-hero a { display: inline-block; margin-top: 18px; padding: 13px 24px; background: #d8b77b; color: #17130e; text-decoration: none; }
    .ticket-content { padding: 75px 0 90px; }
    .ticket-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 30px; }
    .ticket-heading h2, .ticket-cart h2 { font-size: clamp(28px, 4vw, 38px); margin: 10px 0; }
    .ticket-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
    .ticket-card { background: #1d1b1b; border: 1px solid #423b34; display: flex; flex-direction: column; }
    .ticket-card img { width: 100%; aspect-ratio: 4 / 4.3; object-fit: cover; object-position: center top; background: #292527; }
    .ticket-card-body { display: flex; flex-direction: column; flex: 1; padding: 22px; }
    .ticket-date { color: #d8b77b; font-size: 13px; letter-spacing: .08em; font-weight: 700; }
    .ticket-card h3 { font-size: 21px; line-height: 1.4; margin: 13px 0 6px; }
    .ticket-name { color: #eee4d6; margin: 0 0 16px; }
    .ticket-meta { color: #aaa39a; font-size: 14px; line-height: 1.8; margin-bottom: 22px; }
    .ticket-price { margin-top: auto; padding-top: 16px; border-top: 1px solid #494039; color: #e8d1aa; font-size: 18px; font-weight: 700; }
    .ticket-select { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 16px; color: #d0c8bc; font-size: 14px; }
    .ticket-select select { color: #fff; background: #292523; border: 1px solid #665b4f; padding: 7px 12px; }
    .ticket-button { width: 100%; border: 1px solid #d8b77b; background: #d8b77b; color: #17130e; padding: 12px; margin-top: 15px; cursor: pointer; font-weight: 700; }
    .ticket-button:hover, .ticket-button:focus-visible, .ticket-hero a:hover { background: #ead3a8; color: #17130e; }
    .ticket-cart { margin-top: 75px; padding: clamp(24px, 4vw, 42px); background: #211d19; border: 1px solid #554737; }
    .ticket-cart ul { list-style: none; padding: 0; margin: 24px 0; }
    .ticket-cart li { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 14px 0; border-bottom: 1px solid #51463a; }
    .ticket-cart li button { background: transparent; border: 0; color: #e8d1aa; text-decoration: underline; cursor: pointer; }
    .ticket-total { font-size: 20px; color: #ead3a8; }
    .ticket-checkout { width: auto; padding: 12px 28px; }
    .ticket-checkout:disabled { opacity: .5; cursor: not-allowed; }
    .ticket-note, .ticket-status { color: #c8bcae; line-height: 1.7; }
    @media (max-width: 1000px) { .ticket-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .ticket-hero { padding: 70px 0; } .ticket-grid { grid-template-columns: 1fr; } .ticket-heading { display: block; } .ticket-cart li { align-items: flex-start; } }
</style>
<main class="ticket-page">
    <section class="ticket-hero">
        <div class="ticket-inner">
            <span class="ticket-kicker">LIVE MOMENTS / TICKET</span>
            <h1>與喜愛的歌聲<br>相約現場。</h1>
            <p>探索女優演唱會，挑選期待的場次，為你的下一個精彩夜晚準備好。</p>
            <a href="#ticket-events">探索演唱會　↗</a>
        </div>
    </section>
    <section class="ticket-content ticket-inner" id="ticket-events" aria-labelledby="ticket-events-title">
        <div class="ticket-heading"><div><span class="ticket-kicker">UPCOMING EVENTS</span><h2 id="ticket-events-title">女優活動門票</h2><p class="ticket-intro">選擇喜歡的演唱會及張數，加入購票清單。</p></div><p class="ticket-note">活動、日期及價格皆為示範資料。</p></div>
        <div class="ticket-grid">
            @foreach ($events as $index => $event)
                <article class="ticket-card">
                    <img src="{{ asset('image/av/'.$event['image'].'.jpg') }}" alt="{{ $event['name'] }}" loading="lazy">
                    <div class="ticket-card-body">
                        <span class="ticket-date">{{ $event['date'] }}　/　{{ $event['day'] }}</span>
                        <h3>{{ $event['title'] }}</h3><p class="ticket-name">{{ $event['name'] }}</p>
                        <p class="ticket-meta">{{ $event['venue'] }}<br>演唱會 / 示範場次</p>
                        <div class="ticket-price">NT$ {{ number_format($event['price']) }} <small> / 張</small></div>
                        <div class="ticket-select"><label for="ticket-quantity-{{ $index }}">選擇張數</label><select id="ticket-quantity-{{ $index }}" aria-label="{{ $event['name'] }} {{ $event['title'] }}張數">@for ($quantity = 1; $quantity <= 4; $quantity++)<option value="{{ $quantity }}">{{ $quantity }} 張</option>@endfor</select></div>
                        <button class="ticket-button ticket-add" type="button" data-index="{{ $index }}">加入購票清單</button>
                    </div>
                </article>
            @endforeach
        </div>
        <section class="ticket-cart" aria-labelledby="ticket-cart-title">
            <span class="ticket-kicker">YOUR SELECTION</span><h2 id="ticket-cart-title">購票清單</h2>
            <p class="ticket-note">每個場次最多選擇 4 張；再次加入會更新該場次的張數。</p>
            <p id="ticket-empty">尚未選擇門票。</p><ul id="ticket-list"></ul>
            <p class="ticket-total">合計：<strong id="ticket-total">NT$ 0</strong></p>
            <button class="ticket-button ticket-checkout" id="ticket-checkout" type="button" disabled>確認示範購票</button>
            <p class="ticket-status" id="ticket-status" role="status" aria-live="polite">此頁僅供示範，不會付款或產生實際門票。</p>
        </section>
    </section>
</main>
<script>
    (() => {
        const events = @json($events);
        const selected = new Map();
        const list = document.getElementById('ticket-list');
        const status = document.getElementById('ticket-status');
        const render = () => {
            list.replaceChildren();
            let total = 0;
            selected.forEach((quantity, index) => {
                const event = events[index];
                total += event.price * quantity;
                const item = document.createElement('li');
                const description = document.createElement('span');
                description.textContent = `${event.name}・${event.title}（${event.date}） × ${quantity} — NT$ ${(event.price * quantity).toLocaleString('zh-TW')}`;
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '移除';
                remove.setAttribute('aria-label', `移除${event.name} ${event.title}`);
                remove.addEventListener('click', () => { selected.delete(index); render(); status.textContent = '已從購票清單移除。'; });
                item.append(description, remove);
                list.append(item);
            });
            document.getElementById('ticket-empty').hidden = selected.size > 0;
            document.getElementById('ticket-total').textContent = `NT$ ${total.toLocaleString('zh-TW')}`;
            document.getElementById('ticket-checkout').disabled = selected.size === 0;
        };
        document.querySelectorAll('.ticket-add').forEach(button => button.addEventListener('click', () => {
            const index = Number(button.dataset.index);
            selected.set(index, Number(document.getElementById(`ticket-quantity-${index}`).value));
            render();
            status.textContent = `已將${events[index].name}的演唱會加入購票清單。`;
        }));
        document.getElementById('ticket-checkout').addEventListener('click', () => {
            try {
                sessionStorage.setItem('ticket-cart', JSON.stringify(Array.from(selected, ([index, quantity]) => ({ ...events[index], quantity }))));
                window.location.href = '/ticket/shopcart';
            } catch (error) {
                status.textContent = '無法儲存購票清單，請檢查瀏覽器儲存設定後再試。';
            }
        });
    })();
</script>
@endsection
