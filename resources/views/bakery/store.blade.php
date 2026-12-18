@extends('bakery.layout')
@section('title', 'Заказ магазина')
@section('content')
<div class="page-head store-head">
    <div>
        <p class="eyebrow">Кабинет магазина</p>
        <h1>{{ $store->name }}</h1>
        @if($store->address !== $store->name)<p class="muted">{{ $store->address }}</p>@endif
    </div>
    <div class="date-pill">Поставка <strong>{{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}</strong></div>
</div>
@if($accessibleStores->count() > 1)<div class="panel data-panel"><form method="get" action="{{ route('bakery.store') }}"><label>Заказ для магазина<select name="store" onchange="this.form.submit()">@foreach($accessibleStores as $availableStore)<option value="{{ $availableStore->id }}" @selected($availableStore->id === $store->id)>{{ $availableStore->name }} — {{ $availableStore->address }}</option>@endforeach</select></label><noscript><button class="button secondary">Выбрать магазин</button></noscript></form><p class="muted small">Каждый магазин может оформить один заказ на дату поставки.</p></div>@endif
@include('bakery.novelties', ['novelties' => $products->where('is_new', true)])
@if($activeOrder)
<div class="panel state-panel"><div><span class="status accepted">Заказ принят</span><h2>Для магазина «{{ $store->name }}» заказ на завтра уже оформлен</h2><p>Заказ №{{ $activeOrder->id }} · {{ count($activeOrder->items) }} позиций</p>@if($closedReason)<p>Дата поставки закрыта: {{ $closedReason }}. Уточните действующий заказ у пекарни.</p>@endif @if($accessibleStores->count() > 1)<p class="other-stores">Другой магазин: @foreach($accessibleStores->where('id', '!=', $store->id) as $availableStore)<a href="{{ route('bakery.store', ['store' => $availableStore->id]) }}">{{ $availableStore->name }}</a>@endforeach</p>@endif</div><a class="button secondary" href="{{ route('bakery.order', $activeOrder->id) }}">Посмотреть заказ</a></div>
@elseif(!$open)
<div class="panel state-panel"><div><span class="status closed">Приём закрыт</span><h2>Заказ на {{ \Carbon\Carbon::parse($date)->format('d.m.Y') }} недоступен</h2>@if($closedReason)<p>Поставка закрыта: {{ $closedReason }}.</p>@else<p>Сегодняшний приём заказов завершён в {{ $orderCutoff }} МСК.</p>@endif<p>Заказы принимаются с {{ \Carbon\Carbon::parse($nextWindow['order_date'])->format('d.m.Y') }}, поставка {{ \Carbon\Carbon::parse($nextWindow['delivery_date'])->format('d.m.Y') }}.</p></div></div>
@else
<div class="section-head" id="order-heading">
    <div>
        <h2>Состав заказа</h2>
        <p class="muted">Укажите количество в штуках. Ноль — товар не нужен.</p>
        @if($repeatQuantities)
            <p class="muted">Количество скопировано из прошлого заказа. Проверьте его перед отправкой.</p>
        @endif
    </div>
    <span class="cutoff">
        @if(session()->has('bakery.impersonating_admin_id'))
            Без ограничения по времени
        @else
            До {{ $orderCutoff }} МСК
        @endif
    </span>
</div>
<form action="{{ route('bakery.preview') }}" method="post" class="panel order-form" id="order-form">
    @csrf
    <input type="hidden" name="store" value="{{ $store->id }}">
    <input type="hidden" name="request_key" value="{{ $requestKey }}">
    <div class="product-list">
        @foreach($products as $product)
            @php
                $minimum = max(
                    $minimums[$product->id] ?? $product->minimum_quantity,
                    $product->packaging_mode === 'mixed' ? 3 : ($product->packaging_mode === 'pair' ? 2 : 1)
                );
                $value = old('quantities.'.$product->id, $repeatQuantities[$product->id] ?? 0);
                $price = $prices[$product->id];
            @endphp
            <div class="product-row">
                <div>
                    <strong>{{ $product->name }}</strong>
                    @if($product->is_new)<span class="new-badge">Новинка</span>@endif
                    <span class="price">
                        {{ intdiv($price, 100) }},{{ str_pad($price % 100, 2, '0', STR_PAD_LEFT) }} ₽ / шт.
                        · минимум {{ $minimum }} шт.
                        @if($product->packaging_mode === 'mixed') · упаковки по 3 и 5 шт.
                        @elseif($product->packaging_mode === 'pair') · только чётное количество
                        @endif
                    </span>
                </div>
                <label class="quantity-label">
                    <span class="sr-only">Количество: {{ $product->name }}</span>
                    <input type="number" name="quantities[{{ $product->id }}]" value="{{ $value }}"
                           min="0" max="100000" step="1" data-price="{{ $price }}" data-minimum="{{ $minimum }}"
                           data-packaging="{{ $product->packaging_mode }}">
                </label>
            </div>
        @endforeach
    </div>
    <div class="order-comment">
        <label>Комментарий для пекарни (например, товар на обмен)
            <textarea name="comment" rows="3" maxlength="1000"
                placeholder="Необязательно">{{ old('comment', $commentDraft ?? '') }}</textarea>
        </label>
    </div>
    <div class="order-footer">
        <div><span class="muted">Предварительный итог</span><strong id="live-total">0,00 ₽</strong></div>
        <button class="button primary">Проверить заказ <span aria-hidden="true">→</span></button>
    </div>
</form>
@endif
<div class="section-head history-head"><h2>История заказов</h2></div><div class="panel history-list">@forelse($history as $order)<div class="history-row"><a href="{{ route('bakery.order', $order->id) }}">№{{ $order->id }} · {{ $order->delivery_date->format('d.m.Y') }}</a><span class="status {{ $order->status }}">{{ $order->status === 'accepted' ? 'Принят' : 'Отменён' }}</span><strong>{{ intdiv($order->total_kopecks, 100) }},{{ str_pad($order->total_kopecks % 100, 2, '0', STR_PAD_LEFT) }} ₽</strong>@if($open && !$activeOrder && $order->bakery_id === $store->id)<a class="button secondary" href="{{ route('bakery.repeat', $order->id) }}">Повторить заказ</a>@endif</div>@empty<p class="muted">Пока нет заказов.</p>@endforelse</div>
<script>document.querySelectorAll('[data-price]').forEach(input=>input.addEventListener('input',updateTotal));function updateTotal(){let cents=0;document.querySelectorAll('[data-price]').forEach(input=>{const quantity=Number(input.value),minimum=Number(input.dataset.minimum);const mode=input.dataset.packaging;let error=quantity>0&&quantity<minimum?'Минимальный заказ — '+minimum+' шт.':'';if(!error&&quantity>0&&mode==='mixed'&&!Array.from({length:Math.min(Math.floor(quantity/3),4)+1},(_,i)=>i).some(packs=>(quantity-3*packs)%5===0))error='Количество должно складываться из упаковок по 3 и 5 шт.';if(!error&&quantity>0&&mode==='pair'&&quantity%2!==0)error='Только чётное количество';input.setCustomValidity(error);if(Number.isSafeInteger(quantity)&&quantity>0)cents+=quantity*Number(input.dataset.price)});document.getElementById('live-total').textContent=(Math.floor(cents/100)).toLocaleString('ru-RU')+','+String(cents%100).padStart(2,'0')+' ₽'}updateTotal()</script>
@endsection
