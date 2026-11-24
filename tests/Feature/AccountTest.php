<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Child;
use App\Models\Customer;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        config([
            'services.redsms.login' => 'feip',
            'services.redsms.api_key' => 'secret',
            'services.redsms.test_code' => '',
        ]);
    }

    #[Test]
    public function code_is_sent_by_sms(): void
    {
        Http::fake(['*/message' => Http::response(['success' => true, 'items' => [['uuid' => 'abc']]])]);

        $this->post('/account/code', ['phone' => '8 (900) 123-45-67'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('loginCodeSent', '+79001234567');

        Http::assertSent(fn ($request) => $request['to'] === '79001234567'
            && preg_match('/Код для входа в Балаганчик: \d{4}$/', $request['text']) === 1);
    }

    #[Test]
    public function failed_sms_is_reported_to_user(): void
    {
        Http::fake(['*/message' => Http::response(['success' => false, 'error_message' => 'no money'], 400)]);

        $this->post('/account/code', ['phone' => '+79001234567'])
            ->assertSessionHasErrors(['phone' => 'Не получилось отправить SMS. Попробуйте позже.']);
    }

    #[Test]
    public function parent_signs_in_with_code_and_consent_is_stored(): void
    {
        $this->requestCode();

        $this->post('/account/login', ['phone' => '+79001234567', 'code' => '0000'])
            ->assertSessionHasErrors(['code' => 'Неверный код.']);

        $this->post('/account/login', ['phone' => '+79001234567', 'code' => '1234'])
            ->assertRedirect('/account');

        $customer = Customer::query()->where('phone', '+79001234567')->firstOrFail();
        $this->assertAuthenticatedAs($customer, 'customer');
        $this->assertNotNull($customer->privacy_accepted_at);
        $this->assertSame(1, $customer->privacy_version);

        $this->post('/account/login', ['phone' => '+79001234567', 'code' => '1234'])
            ->assertSessionHasErrors(['code' => 'Код устарел. Запросите новый.']);
    }

    #[Test]
    public function code_is_dropped_after_too_many_attempts(): void
    {
        $this->requestCode();

        foreach (range(1, 4) as $attempt) {
            $this->post('/account/login', ['phone' => '+79001234567', 'code' => '0000']);
        }

        $this->post('/account/login', ['phone' => '+79001234567', 'code' => '0000'])
            ->assertSessionHasErrors(['code' => 'Слишком много попыток. Запросите новый код.']);
        $this->post('/account/login', ['phone' => '+79001234567', 'code' => '1234'])
            ->assertSessionHasErrors(['code' => 'Код устарел. Запросите новый.']);
    }

    #[Test]
    public function guest_is_sent_to_login(): void
    {
        $this->get('/account')->assertRedirect('/?account=login');
        $this->get('/account/children')->assertRedirect('/?account=login');
    }

    #[Test]
    public function parent_manages_own_children(): void
    {
        $customer = Customer::query()->create(['phone' => '+79001234567'])->refresh();
        $this->actingAs($customer, 'customer');

        $this->post('/account/children', ['name' => ' Анна ', 'birthday' => '2019-03-14'])->assertSessionHasNoErrors();
        $child = $customer->children()->firstOrFail();
        $this->assertSame('Анна', $child->name);

        $this->put("/account/children/{$child->id}", ['name' => 'Аня', 'birthday' => '2019-03-15'])->assertSessionHasNoErrors();
        $this->assertSame('2019-03-15', $child->fresh()->birthday->toDateString());

        $this->get('/account/children')->assertInertia(fn (Assert $page) => $page
            ->component('account/Index')
            ->where('section', 'children')
            ->where('children.0.name', 'Аня')
            ->where('customer.phone', '+79001234567')
        );

        $this->delete("/account/children/{$child->id}");
        $this->assertSame(0, Child::query()->count());
    }

    #[Test]
    public function birthday_cannot_be_in_future(): void
    {
        $this->actingAs(Customer::query()->create(['phone' => '+79001234567'])->refresh(), 'customer');

        $this->post('/account/children', ['name' => 'Анна', 'birthday' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors(['birthday' => 'Дата рождения не может быть позже сегодняшней.']);
    }

    #[Test]
    public function parent_cannot_touch_other_children(): void
    {
        $other = Customer::query()->create(['phone' => '+79009999999']);
        $child = $other->children()->create(['name' => 'Чужой', 'birthday' => '2018-01-01']);

        $this->actingAs(Customer::query()->create(['phone' => '+79001234567'])->refresh(), 'customer');

        $this->put("/account/children/{$child->id}", ['name' => 'Мой', 'birthday' => '2018-01-01'])->assertNotFound();
        $this->delete("/account/children/{$child->id}")->assertNotFound();
        $this->assertSame('Чужой', $child->fresh()->name);
    }

    #[Test]
    public function parent_edits_profile(): void
    {
        $customer = Customer::query()->create(['phone' => '+79001234567'])->refresh();
        $this->actingAs($customer, 'customer');

        $this->get('/account/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('account/Index')
                ->where('section', 'profile')
                ->where('profile.phone', '+79001234567')
                ->where('profile.name', null));

        $this->put('/account/profile', ['name' => '  Ольга Иванова ', 'email' => 'Olga@Example.ru'])
            ->assertSessionHasNoErrors();

        $customer->refresh();
        $this->assertSame('Ольга Иванова', $customer->name);
        $this->assertSame('olga@example.ru', $customer->email);
        $this->assertSame('+79001234567', $customer->phone);

        $this->put('/account/profile', ['name' => '', 'email' => 'не почта'])
            ->assertSessionHasErrors(['name' => 'Введите имя.', 'email' => 'Проверьте адрес почты.']);
    }

    #[Test]
    public function parent_signs_out(): void
    {
        $this->actingAs(Customer::query()->create(['phone' => '+79001234567'])->refresh(), 'customer');

        $this->post('/account/logout')->assertRedirect('/');
        $this->assertGuest('customer');
    }

    #[Test]
    public function admin_sees_customers(): void
    {
        Customer::query()->create(['phone' => '+79001234567'])
            ->children()->create(['name' => 'Анна', 'birthday' => '2019-03-14']);

        $this->actingAs(User::factory()->create())
            ->get('/admin/customers')
            ->assertOk()
            ->assertSee('+79001234567');
    }

    private function requestCode(): void
    {
        config(['services.redsms.test_code' => '1234']);

        $this->post('/account/code', ['phone' => '+79001234567'])->assertSessionHasNoErrors();
    }
}
