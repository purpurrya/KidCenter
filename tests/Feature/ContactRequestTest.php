<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ContactRequestStatus;
use App\Enums\LegalDocumentKind;
use App\Filament\Resources\ContactRequests\Pages\ManageContactRequests;
use App\Integrations\Max\MaxClient;
use App\Models\ContactRequest;
use App\Models\LegalDocument;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);

        config(['services.max.token' => 'bot-token', 'services.max.chat_id' => '-100500']);
        $this->app->forgetInstance(MaxClient::class);

        Http::fake(['platform-api.max.ru/*' => Http::response(['message' => []])]);
    }

    #[Test]
    public function request_is_saved_and_managers_are_notified(): void
    {
        LegalDocument::query()->create([
            'kind' => LegalDocumentKind::Privacy,
            'title' => 'Политика',
            'slug' => 'privacy',
        ]);

        $this->from('/parties')
            ->post('/contact-requests', [
                'name' => 'Анна',
                'phone' => '8 (900) 123-45-67',
                'comment' => 'День рождения на 12 детей',
                'source' => '/parties',
                'consent' => true,
            ])
            ->assertRedirect('/parties')
            ->assertSessionHas('contactRequestSent', true);

        $request = ContactRequest::query()->sole();
        $this->assertSame('+79001234567', $request->phone);
        $this->assertSame(ContactRequestStatus::New, $request->status);
        $this->assertSame(1, $request->privacy_version);

        Http::assertSent(fn (Request $sent) => str_contains($sent->url(), 'chat_id=-100500')
            && str_contains($sent['text'], 'Анна')
            && str_contains($sent['text'], '+79001234567')
            && str_contains($sent['text'], 'День рождения на 12 детей'));
    }

    #[Test]
    public function request_is_saved_even_if_max_is_down(): void
    {
        Http::fake(['platform-api.max.ru/*' => Http::response(['message' => 'Internal error'], 500)]);

        $this->post('/contact-requests', ['name' => 'Анна', 'phone' => '+79001234567', 'consent' => true])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, ContactRequest::query()->count());
    }

    #[Test]
    public function invalid_request_is_rejected(): void
    {
        $this->post('/contact-requests', ['name' => '', 'phone' => '123', 'consent' => false])
            ->assertSessionHasErrors(['name', 'phone', 'consent']);

        $this->assertSame(0, ContactRequest::query()->count());
        Http::assertNothingSent();
    }

    #[Test]
    public function bots_filling_hidden_field_are_rejected(): void
    {
        $this->post('/contact-requests', [
            'name' => 'Бот',
            'phone' => '+79001234567',
            'consent' => true,
            'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, ContactRequest::query()->count());
    }

    #[Test]
    public function too_many_requests_are_throttled(): void
    {
        foreach (range(1, 5) as $_) {
            $this->post('/contact-requests', ['name' => 'Анна', 'phone' => '+79001234567', 'consent' => true]);
        }

        $this->from('/contacts')
            ->post('/contact-requests', ['name' => 'Анна', 'phone' => '+79001234567', 'consent' => true])
            ->assertRedirect('/contacts')
            ->assertSessionHasErrors('phone');

        $this->assertSame(5, ContactRequest::query()->count());
    }

    #[Test]
    public function manager_marks_request_as_processed(): void
    {
        $this->actingAs(User::factory()->create());

        $request = ContactRequest::query()->create(['name' => 'Анна', 'phone' => '+79001234567']);

        $this->get('/admin/contact-requests')->assertOk()->assertSee('Анна');

        Livewire::test(ManageContactRequests::class)
            ->callAction(TestAction::make('process')->table($request), ['note' => 'Записали на субботу']);

        $request->refresh();
        $this->assertSame(ContactRequestStatus::Processed, $request->status);
        $this->assertSame('Записали на субботу', $request->manager_note);
        $this->assertNotNull($request->processed_at);
    }
}
