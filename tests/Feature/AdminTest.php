<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PageKey;
use App\Enums\ServiceType;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public static function screens(): array
    {
        return [
            ['/admin'],
            ['/admin/pages'],
            ['/admin/pages/create'],
            ['/admin/tickets'],
            ['/admin/services'],
            ['/admin/services/create'],
            ['/admin/attractions'],
            ['/admin/albums'],
            ['/admin/faqs'],
            ['/admin/legal-documents'],
            ['/admin/menu-items'],
            ['/admin/menu-categories'],
            ['/admin/customers'],
            ['/admin/users'],
            ['/admin/site-settings'],
        ];
    }

    #[Test]
    #[DataProvider('screens')]
    public function screen_opens(string $url): void
    {
        $this->get($url)->assertOk();
    }

    #[Test]
    public function guest_is_redirected_to_login(): void
    {
        auth()->logout();

        $this->get('/admin/pages')->assertRedirect('/admin/login');
    }

    #[Test]
    public function page_cannot_take_section_address(): void
    {
        Livewire::test(CreatePage::class)
            ->fillForm(['title' => 'Кафе', 'slug' => 'cafe'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'not_in']);
    }

    #[Test]
    public function custom_page_is_created(): void
    {
        Livewire::test(CreatePage::class)
            ->fillForm(['title' => 'Аренда зала', 'slug' => 'arenda', 'body' => '<p>Текст</p>'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/arenda')->assertOk();
    }

    #[Test]
    public function section_page_cannot_be_deleted(): void
    {
        $section = Page::forKey(PageKey::Cafe);
        $custom = Page::query()->where('slug', 'safety')->first();

        Livewire::test(ListPages::class)
            ->assertActionHidden(TestAction::make('delete')->table($section))
            ->assertActionVisible(TestAction::make('delete')->table($custom));
    }

    #[Test]
    public function section_page_hides_fields_it_does_not_use(): void
    {
        Livewire::test(EditPage::class, ['record' => Page::forKey(PageKey::Cafe)->getKey()])
            ->assertActionHidden('delete')
            ->assertFormFieldHidden('body')
            ->assertFormFieldHidden('show_in_footer')
            ->assertFormFieldVisible('lead')
            ->assertFormFieldVisible('image');
    }

    #[Test]
    public function album_photos_go_to_space_gallery(): void
    {
        Storage::fake('public');

        Livewire::test(CreateAlbum::class)
            ->fillForm([
                'title' => 'Выпускной',
                'photos' => [['path' => [UploadedFile::fake()->image('party.jpg')], 'caption' => 'Торт']],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/space')->assertInertia(fn (Assert $page) => $page
            ->where('slides', fn ($slides) => collect($slides)->contains('alt', 'Торт'))
        );
    }

    #[Test]
    public function quest_created_in_admin_appears_on_site(): void
    {
        Livewire::test(CreateService::class)
            ->fillForm([
                'type' => ServiceType::Quest->value,
                'title' => 'Подводная лодка',
                'price' => 5000,
                'price_unit' => 'за команду',
                'age' => '7–11 лет',
                'activities' => ['Найти перископ'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/quests')->assertInertia(fn (Assert $page) => $page
            ->where('services.3.title', 'Подводная лодка')
            ->where('services.3.activities', ['Найти перископ'])
        );
    }

    #[Test]
    public function settings_are_saved_without_empty_rows(): void
    {
        Livewire::test(SiteSettings::class)
            ->fillForm([
                'site_name' => 'Новое имя',
                'lime_booking_url' => 'https://lime.example/booking',
                'phones' => [['number' => '+7 423 111-11-11', 'label' => null]],
                'messengers' => [['type' => 'telegram', 'value' => '@new']],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = SiteSetting::current();
        $this->assertSame('Новое имя', $settings->site_name);
        $this->assertSame('https://lime.example/booking', $settings->lime_booking_url);
        $this->assertCount(1, $settings->phones);
        $this->assertSame([['type' => 'telegram', 'value' => '@new']], $settings->messengers);
    }

    #[Test]
    public function settings_accept_phone_with_brackets(): void
    {
        Livewire::test(SiteSettings::class)
            ->fillForm(['phones' => [['number' => '+7 (423) 200-00-00', 'label' => 'администратор']]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('+7 (423) 200-00-00', SiteSetting::current()->phones[0]['number']);
    }

    #[Test]
    public function validation_messages_are_in_russian(): void
    {
        Livewire::test(SiteSettings::class)
            ->fillForm(['site_name' => '', 'phones' => [['number' => 'позвоните', 'label' => null]]])
            ->call('save')
            ->assertHasFormErrors(['site_name' => 'required'])
            ->assertSee('Заполните поле');
    }
}
