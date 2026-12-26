<?php

namespace Domains\Order\Tests\Feature\OrderingFlow;

use Carbon\Carbon;
use Domains\Order\Tests\Feature\Support\OrderingFlowCase;
use Domains\User\Domain\Enums\UserRole;
use Domains\User\Domain\Models\User;
use PHPUnit\Framework\Attributes\TestWith;

class NewYearThemeTest extends OrderingFlowCase
{
    private const STYLESHEET = '/new-year/theme.css?v=';

    #[TestWith(['2026-11-30 20:59', false])]
    #[TestWith(['2026-11-30 21:00', true])]
    #[TestWith(['2027-01-14 20:59', true])]
    #[TestWith(['2027-01-14 21:00', false])]
    public function test_login_switches_the_theme_at_moscow_midnight(string $utc, bool $enabled): void
    {
        Carbon::setTestNow(Carbon::parse($utc, 'UTC'));
        $response = $this->get('/login')->assertOk();

        if ($enabled) {
            $response->assertSee(self::STYLESHEET)->assertSee('class="garland"', false);
        } else {
            $response->assertDontSee('/new-year/theme.css')->assertDontSee('class="garland"', false);
        }
    }

    public function test_store_and_admin_load_the_theme_during_the_holidays(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-31 12:00', 'Europe/Moscow'));
        [, $buyer] = $this->shop('Праздничная точка', 3000);
        $admin = User::factory()->verified()->create(['role' => UserRole::Admin]);

        $this->actingAs($buyer)->get('/orders')->assertOk()->assertSee(self::STYLESHEET);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee(self::STYLESHEET);
    }
}
