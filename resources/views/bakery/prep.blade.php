<div class="section-head"><h2>Заготовки по рецептурам</h2></div>
<div class="panel data-panel">
    <p>Основное тесто:
        <strong>{{ \Domains\Report\Application\WeightFormatter::label($production['dough_grams']) }} кг</strong>.
        Самса: <strong>{{ $production['samsa_count'] }} шт.</strong>
        ({{ number_format($production['samsa_count'] / $production['samsa_batch_size'], 2, ',', ' ') }}
        замеса по {{ number_format($production['samsa_batch_size'], 0, ',', ' ') }} шт.).
    </p>
    @unless($baker)
        <p class="muted small">Базовые нормы взяты из листа 12.09 присланного файла.
            Изменения на странице «Рецептуры» учитываются сразу. Остатки не включены.</p>
    @endunless
    @foreach(['main_dough' => 'ТЕСТО Пирожки', 'samsa_dough' => 'ТЕСТО на САМСУ'] as $section => $heading)
        @php($divide = $baker && $section === 'main_dough')
        <h3>{{ $heading }}</h3>
        @if($divide)
            <label>Количество замесов
                <input id="batches" type="text" inputmode="numeric" value="1" autocomplete="off"
                       aria-describedby="batch-error" disabled>
            </label>
            <p id="batch-error" role="alert" hidden>Введите целое число от 1 без дробной части.</p>
            <h4>Ингредиенты на один замес</h4>
        @endif
        <div class="table-scroll"><table>
            <thead><tr><th>Сырьё</th><th>Количество, кг</th></tr></thead>
            <tbody>
            @foreach($production[$section] as $ingredient => $grams)
                <tr><th>{{ $ingredient }}</th>
                    <td @if($divide) data-grams="{{ json_encode($grams) }}" @endif>
                        {{ \Domains\Report\Application\WeightFormatter::label($grams) }}
                    </td>
                </tr>
            @endforeach
        </tbody></table></div>
    @endforeach
    @foreach($production['recipes'] as $name => $recipe)
        <h3>{{ $name }} — {{ $recipe['quantity'] }} шт.</h3>
        <div class="table-scroll"><table><thead><tr><th>Сырьё</th><th>Количество</th></tr></thead><tbody>
            @foreach($recipe['ingredients'] as $ingredient => $grams)
                <tr><th>{{ $ingredient }}</th>
                    <td>{{ \Domains\Report\Application\WeightFormatter::label($grams) }} кг</td></tr>
            @endforeach
            @foreach($recipe['other_ingredients'] ?? [] as $ingredient => $amount)
                <tr><th>{{ $ingredient }}</th>
                    <td>{{ number_format($amount['quantity'], 3, ',', ' ') }} {{ $amount['unit'] }}</td></tr>
            @endforeach
        </tbody></table></div>
    @endforeach
    @if($production['without_recipe'])
        <p class="muted small">Нет однозначной нормы начинки для:
            {{ implode(', ', $production['without_recipe']) }}.</p>
    @endif
</div>
