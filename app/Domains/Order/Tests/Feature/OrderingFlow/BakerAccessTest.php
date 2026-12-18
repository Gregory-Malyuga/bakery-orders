<?php

namespace Domains\Order\Tests\Feature\OrderingFlow;

use Carbon\Carbon;
use Domains\Order\Application\OrderingService;
use Domains\Order\Tests\Feature\Support\OrderingFlowCase;
use Domains\User\Domain\Enums\UserRole;
use Domains\User\Domain\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Str;

class BakerAccessTest extends OrderingFlowCase
{
    public function test_baker_sees_only_current_aggregates(): void
    {
        $this->withoutMiddleware(PreventRequestForgery::class);
        Carbon::setTestNow(Carbon::parse('2026-12-19 10:00:00', 'Europe/Moscow'));
        [$store, , $product] = $this->shop('Скрытая точка', 12345);
        $service = app(OrderingService::class);
        $lines = [$product->id => 9];
        $quote = $service->quote($store->id, $lines);
        $order = $service->place($store->id, (string) Str::uuid(), $lines, $quote['hash'])['order'];
        self::assertNotNull($order);
        $admin = User::factory()->verified()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->post('/admin/accounts', [
            'role' => 'baker', 'name' => 'Пекарь', 'email' => 'baker@example.org',
            'password' => 'sample-password', 'is_active' => 1, 'stores' => [$store->id],
        ])->assertSessionHasNoErrors();
        $this->post('/admin/recipes/product', [
            'product' => $product->id, 'dough_type' => 'main', 'dough_grams' => 150,
            'ingredients' => [['name' => 'Соль', 'amount' => 1, 'unit' => 'g']],
        ])->assertSessionHasNoErrors();
        $this->post('/admin/recipes/dough', [
            'kind' => 'main_dough', 'batch_size' => 500,
            'ingredients' => [['name' => 'Мука', 'amount' => 600]],
        ])->assertSessionHasNoErrors();
        $dashboard = $this->get('/admin?tab=production')->assertOk();
        $total = $dashboard->viewData('productionTotal');
        self::assertIsInt($total);
        $this->post('/logout');
        $this->post('/login', ['email' => 'baker@example.org', 'password' => 'sample-password'])
            ->assertRedirect('/baker');
        $this->get('/baker')->assertOk()->assertViewHas('productionTotal', $total)
            ->assertSee($product->name)->assertDontSee($store->name)->assertDontSee('₽');
        $this->get('/baker?tab=prep')->assertOk()->assertSee('Количество замесов')
            ->assertViewHas('production', $dashboard->viewData('production'))
            ->assertSee('data-grams="1620"', false)->assertSee('ТЕСТО на САМСУ');
        $this->get('/baker?tab=orders')->assertNotFound();
        $this->get('/admin/report/xlsx')->assertForbidden();
        $this->get('/admin/orders/'.$order->id.'/print')->assertForbidden();
        $this->get('/novelties/'.$product->id.'/photo')->assertForbidden();
        $this->post('/admin/recipes/dough')->assertForbidden();
        foreach (['/admin', '/admin/recipes', '/admin/print', '/admin/xlsx', '/orders', '/admin/catalog'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/admin/accounts')->assertForbidden();
        $this->post('/orders')->assertForbidden();
        $service->cancel($store->id, $order->id);
        $this->get('/baker')->assertViewHas('productionTotal', $total - 9);
    }
}
