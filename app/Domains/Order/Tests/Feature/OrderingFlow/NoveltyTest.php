<?php

namespace Domains\Order\Tests\Feature\OrderingFlow;

use Carbon\Carbon;
use Domains\Order\Tests\Feature\Support\OrderingFlowCase;
use Domains\Price\Domain\Models\Price;
use Domains\StoreProductAvailability\Application\Repositories\StoreProductAvailabilityRepositoryInterface;
use Domains\User\Domain\Enums\UserRole;
use Domains\User\Domain\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\UploadedFile;

class NoveltyTest extends OrderingFlowCase
{
    public function test_publication_and_private_photo_follow_the_store_assortment(): void
    {
        $this->withoutMiddleware(PreventRequestForgery::class);
        Carbon::setTestNow(Carbon::parse('2026-12-19 10:00:00', 'Europe/Moscow'));
        [$store, $buyer, $item] = $this->shop('Первая точка', 3999);
        [$other, $excluded] = $this->shop('Вторая точка', 3000);
        Price::query()->where('bakery_id', $other->id)->where('product_id', $item->id)->delete();
        $admin = User::factory()->verified()->create(['role' => UserRole::Admin]);
        $url = '/admin/products/'.$item->id.'/novelty';
        $photo = '/novelties/'.$item->id.'/photo';
        $data = ['published' => 1, 'description' => "Первая строка\n<текст>"];
        $this->actingAs($admin)->post($url, $data + ['photo' => UploadedFile::fake()->image('pie.png')])
            ->assertSessionHasNoErrors();
        $this->actingAs($buyer)->get('/orders')->assertOk()->assertSee('Новинки')
            ->assertSee('fresh-track single')->assertSee('href="#order-heading"', false)
            ->assertSee($photo.'?store='.$store->id, false)
            ->assertSee($data['description'])->assertSee('39,99 ₽');
        $first = $this->get($photo)->assertOk()->assertHeader('Content-Type', 'image/jpeg')->getContent();
        $this->post($url, ['published' => 0])->assertForbidden();
        $availability = app(StoreProductAvailabilityRepositoryInterface::class);
        $availability->exclude($store->id, $item->id);
        $this->get('/orders')->assertOk()->assertDontSee('Новинки');
        $this->get($photo)->assertNotFound();
        $availability->include($store->id, $item->id);
        $this->actingAs($excluded)->get('/orders')->assertDontSee('Новинки');
        $this->get($photo)->assertNotFound();
        $this->actingAs($admin)->post($url, $data + ['photo' => UploadedFile::fake()->createWithContent(
            'broken.jpg', 'invalid',
        )])->assertSessionHasErrors('photo');
        $adminPhoto = '/admin/products/'.$item->id.'/photo';
        self::assertSame($first, $this->get($adminPhoto)->assertOk()->getContent());
        $this->post($url, $data + ['photo' => UploadedFile::fake()->image('new.jpg', 1200, 600)])
            ->assertSessionHasNoErrors();
        $replacement = $this->get($adminPhoto)->assertOk()->getContent();
        self::assertIsString($replacement);
        self::assertNotSame($first, $replacement);
        $dimensions = getimagesizefromstring($replacement);
        self::assertNotFalse($dimensions);
        self::assertSame([960, 480], [$dimensions[0], $dimensions[1]]);
        $this->post($url, ['published' => 0] + $data)->assertSessionHasNoErrors();
        self::assertTrue($item->refresh()->has_photo);
        $this->actingAs($buyer)->get('/orders')->assertDontSee('Новинки');
        $this->get($photo)->assertNotFound();
        $this->actingAs($admin)->post($url, $data + ['remove' => 1])->assertSessionHasNoErrors();
        self::assertFalse($item->refresh()->has_photo);
        $this->actingAs($buyer)->get('/orders')->assertSee($data['description']);
        $this->get($photo)->assertNotFound();
    }
}
