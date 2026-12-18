@if($novelties->isNotEmpty())
    <section class="novelties" aria-labelledby="fresh-title">
        <header>
            <h2 id="fresh-title">Новинки</h2>
            <div class="fresh-controls" hidden>
                <button type="button" aria-label="Предыдущая новинка" aria-controls="fresh-track">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
                </button>
                <button type="button" aria-label="Следующая новинка" aria-controls="fresh-track">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                </button>
            </div>
            @if($open && !$activeOrder)
                <a class="order-jump" href="#order-heading">К заказу
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v17m-7-7 7 7 7-7"/></svg>
                </a>
            @endif
        </header>
        <div id="fresh-track" tabindex="0" aria-label="Новые изделия" role="group"
             class="fresh-track {{ $novelties->count() === 1 ? 'single' : ($novelties->count() === 2 ? 'pair' : '') }}">
            @foreach($novelties as $item)
                <article class="fresh-card">
                    <div class="fresh-photo">
                        @if($item->has_photo)
                            @php($photo = route('bakery.novelty-photo', [$item->id, 'store' => $store->id]))
                            <a href="{{ $photo }}" target="_blank" rel="noopener"
                               aria-label="Открыть фото целиком · {{ $item->name }}">
                                <img src="{{ $photo }}" alt="{{ $item->name }}"
                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            </a>
                        @else
                            <svg viewBox="0 0 180 120" class="fresh-loaf" aria-hidden="true"
                                 fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round">
                                <path d="M26 83C16 50 61 24 104 28s74 36 42 57C112 104 35 104 26 83Z" fill="#ffefca"/>
                                <path d="M27 81q64 18 123-6M48 43q12 1 19 18M77 31q15 5 20 24M109 29q16 8 19 25"/>
                                <path d="M65 70h1m11-5h1m-28 4h1m61-3h1m-12 5h1M35 32l-7-8m18 1-3-11m-17 29-10-3"/>
                            </svg>
                        @endif
                        <span class="new-badge">Новинка</span>
                    </div>
                    <div class="fresh-copy">
                        <h3>{{ $item->name }}</h3>
                        @if(filled($item->new_description))
                            <p id="fresh-text-{{ $item->id }}">{{ $item->new_description }}</p>
                            <button type="button" aria-expanded="false" aria-controls="fresh-text-{{ $item->id }}"
                                    hidden>Подробнее</button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <script src="/novelties.js?v={{ filemtime(public_path('novelties.js')) }}"></script>
@endif
