@extends('bakery.layout')
@section('title', 'Старший пекарь')
@section('content')
<section class="baker">
    <div class="page-head">
        <div><p class="eyebrow">Старший пекарь</p>
            <h1>План на {{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}</h1></div>
        <a class="button secondary" href="{{ route('bakery.baker', ['tab' => $tab]) }}">Обновить план</a>
    </div>
    <nav class="catalog-nav" aria-label="Производство">
        @foreach(['production' => 'Выпуск', 'prep' => 'Заготовки'] as $key => $title)
            <a href="{{ route('bakery.baker', ['tab' => $key]) }}"
               @if($tab === $key) aria-current="page" @endif>{{ $title }}</a>
        @endforeach
    </nav>
    <div class="section-head"><h2>Всего изделий — {{ $productionTotal }} шт.</h2></div>
    @if(!$lines)
        <p class="panel data-panel">Нет продукции к выпуску.</p>
    @elseif($tab === 'production')
        <div class="panel data-panel">
            @foreach($lines as $line)
                <div class="baker-line">
                    <span>{{ $line['name'] }}</span><strong>{{ $line['quantity'] }} шт.</strong>
                </div>
            @endforeach
        </div>
    @else
        @include('bakery.prep', ['baker' => true])
        <script>
        (() => {
            const input = document.getElementById('batches');
            const format = new Intl.NumberFormat('ru-RU', {
                minimumFractionDigits: 3, maximumFractionDigits: 6
            });
            const update = () => {
                const count = Number(input.value);
                const valid = /^\d+$/.test(input.value) && Number.isSafeInteger(count) && count > 0;
                input.setAttribute('aria-invalid', String(!valid));
                document.getElementById('batch-error').hidden = valid;
                document.querySelectorAll('[data-grams]').forEach(cell => {
                    cell.textContent = valid ? format.format(Number(cell.dataset.grams) / count / 1000) : '—';
                });
            };
            input.disabled = false;
            input.addEventListener('input', update);
            window.addEventListener('pageshow', update);
        })();
        </script>
    @endif
</section>
@endsection
