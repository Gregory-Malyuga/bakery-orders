@php
    $rows = $people ? $visibleAccounts : ($tab === 'stores' ? $visibleStores : $products);
    $detail = match ($tab) {
        'stores' => 'Оплата и скидка', 'products' => 'Фасовка и минимум',
        'accounts' => 'Магазины', 'employees' => 'Роль',
    };
@endphp
<div class="directory-row directory-legend" aria-hidden="true">
    <span>{{ $people ? 'Имя и почта' : 'Название' }}</span><span>{{ $detail }}</span><span>Статус</span>
</div>
@foreach($rows as $entry)
    @php
        $id = $entry['id'];
        $name = $entry['name'];
        $active = $people ? $entry['status'] === 'verify' : $entry->is_active;
        $editor = 'edit-'.$id;
    @endphp
    <article class="directory-row">
        <div class="directory-identity">
            @if($people)
                <span class="monogram" aria-hidden="true">{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>
            @endif
            <div>
                <strong>{{ $name }}</strong>
                @if($people)
                    <small>{{ $entry['email'] }}</small>
                @elseif($tab === 'stores')
                    @if($entry->address !== $name)<small>{{ $entry->address }}</small>@endif
                @elseif($entry->is_new)
                    <span class="new-badge">Новинка</span>
                @endif
            </div>
        </div>
        <div class="directory-detail">
            @if($tab === 'stores')
                {{ $entry->is_cashless ? 'Безналичные' : 'Наличные' }}
                <small>{{ $entry->discount_enabled ? 'Скидка '.$entry->discount_percent.'%' : 'Без скидки' }}</small>
            @elseif($tab === 'products')
                {{ $packaging[$entry->packaging_mode] }}
                <small>От {{ $entry->minimum_quantity }} шт.</small>
            @elseif($employee)
                Старший пекарь
            @else
                {{ $stores->whereIn('id', $entry['store_ids'])->pluck('name')->implode(', ') ?: 'Нет магазинов' }}
            @endif
        </div>
        <span class="state-chip {{ $active ? 'enabled' : '' }}">
            {{ $active ? 'Активен' : 'Отключён' }}
        </span>
        <div class="directory-actions">
            @if($tab === 'accounts' && $active)
                <form method="post" action="{{ route('bakery.impersonation-start', $id) }}">
                    @csrf
                    <button class="text-action"
                            title="Войти как пользователь"
                            aria-label="Войти от имени {{ $name }}">Войти</button>
                </form>
            @elseif($tab === 'products')
                <a href="{{ route('bakery.product', $id) }}">Цены</a>
                <a href="{{ route('bakery.product', $id) }}#novelty">
                    {{ $entry->is_new ? 'Публикация' : 'Сделать новинкой' }}
                </a>
            @elseif($tab === 'stores')
                <a href="{{ route('bakery.catalog', ['tab' => 'prices', 'store' => $id]) }}">Цены</a>
            @endif
            <button type="button" class="edit-trigger" data-editor="{{ $editor }}"
                    aria-label="Изменить {{ $name }}" title="Изменить">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 16 17 3l4 4-13 13-5 1z M14 6l4 4"/>
                </svg>
            </button>
        </div>
    </article>
    @include('bakery.directory-editor')
@endforeach
