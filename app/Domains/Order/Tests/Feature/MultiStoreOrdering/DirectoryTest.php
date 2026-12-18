<?php

namespace Domains\Order\Tests\Feature\MultiStoreOrdering;

use Domains\Order\Tests\Feature\Support\MultiStoreOrderingCase;
use Domains\User\Domain\Enums\UserRole;
use Domains\User\Domain\Models\User;

class DirectoryTest extends MultiStoreOrderingCase
{
    public function test_navigation_and_role_scoped_lists(): void
    {
        $admin = User::factory()->verified()->create(['role' => UserRole::Admin]);
        $baker = User::factory()->verified()->create(['role' => UserRole::Baker, 'name' => 'Пекарь Татьяна']);
        $client = User::factory()->verified()->create(['role' => UserRole::User]);
        $this->actingAs($admin)->get('/admin/catalog?tab=accounts')
            ->assertOk()->assertSee('Добавить клиента')->assertSee($client->email)->assertDontSee($baker->email)
            ->assertSee('tab=employees')->assertSee('tab=settings')->assertDontSee('Справочники и цены');
        $this->get('/admin/catalog?tab=employees&search='.urlencode('тАТЬяна'))
            ->assertOk()->assertSee('Добавить сотрудника')->assertSee($baker->email)
            ->assertDontSee($client->email)->assertDontSee('name="stores[]"', false);
        $this->actingAs($baker)->get('/admin/catalog?tab=employees')->assertForbidden();
    }

    public function test_filtering_precedes_pagination_and_keeps_search_and_sort(): void
    {
        $admin = User::factory()->verified()->create(['role' => UserRole::Admin]);
        for ($i = 1; $i <= 9; $i++) {
            User::factory()->banned()->create([
                'role' => UserRole::User, 'email' => 'buyer0'.$i.'@example.org',
            ]);
        }
        User::factory()->verified()->create(['role' => UserRole::User, 'email' => 'buyer00@example.org']);
        $url = '/admin/catalog?tab=accounts&search=BUYER&status=inactive&filter=unlinked&sort=email';
        $this->actingAs($admin)->get($url)->assertOk()->assertViewHas('resultCount', 9)
            ->assertSeeInOrder(['buyer01@example.org', 'buyer08@example.org'])
            ->assertDontSee('buyer00@example.org')->assertDontSee('buyer09@example.org')
            ->assertSee('search=BUYER&amp;status=inactive&amp;filter=unlinked&amp;sort=email&amp;page=2', false);
        $this->get($url.'&page=2')->assertOk()->assertSee('buyer09@example.org')->assertDontSee('buyer01@example.org');
        $this->get('/admin/catalog?tab=accounts&filter=linked&search=buyer')
            ->assertOk()->assertViewHas('resultCount', 0)->assertSee('Сбросить фильтры');
    }
}
