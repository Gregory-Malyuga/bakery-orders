@if($novelties->isNotEmpty())
    <section class="panel data-panel novelties">
        <div class="section-head">
            <h2>Новинки</h2>
            @if($open && !$activeOrder)<a href="#order-form">К составу заказа ↓</a>@endif
        </div>
        <table>
            <thead><tr><th>Фото</th><th>Название</th><th>Описание</th></tr></thead>
            <tbody>
            @foreach($novelties as $item)
                <tr>
                    <td>
                        @if($item->has_photo)
                            <img
                             src="{{ route('bakery.novelty-photo', ['product' => $item->id, 'store' => $store->id]) }}"
                             alt="{{ $item->name }}" loading="lazy">
                        @else
                            <span class="muted">Без фото</span>
                        @endif
                    </td>
                    <th scope="row">{{ $item->name }}</th>
                    <td>{{ $item->new_description }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
@endif
