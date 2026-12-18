@foreach($products as $product)
    @php
        $price = $prices[$product->id] ?? null;
        $available = $price !== null && !isset($unavailableProducts[$product->id]);
    @endphp
    <article class="price-line">
        <strong>{{ $product->name }}</strong>
        @foreach(['availability' => 'Поставка', 'price' => 'Цена, ₽', 'minimum' => 'Минимум, шт.'] as $type => $label)
            <form method="post" action="{{ route('bakery.save-'.$type) }}">
                @csrf
                <input type="hidden" name="store" value="{{ $selectedStore }}">
                <input type="hidden" name="product" value="{{ $product->id }}">
                <label>{{ $label }}
                    @if($type === 'availability')
                        <select name="is_available">
                            <option value="1" @selected($available)>Да</option>
                            <option value="0" @selected(!$available)>Нет</option>
                        </select>
                    @elseif($type === 'price')
                        <input name="rubles" inputmode="decimal" placeholder="Не назначена" required
                               value="{{ $price === null ? '' : intdiv($price,100).','.
                                   str_pad($price % 100, 2, '0', STR_PAD_LEFT) }}">
                    @else
                        <input type="number" name="minimum_quantity" min="1" max="100000"
                               value="{{ $minimums[$product->id] ?? '' }}"
                               placeholder="Общий: {{ $product->minimum_quantity }}">
                    @endif
                </label>
                <button class="edit-trigger" title="Сохранить"
                        aria-label="Сохранить · {{ $label }} · {{ $product->name }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg>
                </button>
            </form>
        @endforeach
    </article>
@endforeach
