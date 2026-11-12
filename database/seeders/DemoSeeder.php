<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\LegalDocumentKind;
use App\Enums\PageKey;
use App\Models\Album;
use App\Models\Faq;
use App\Models\LegalDocument;
use App\Models\MenuCategory;
use App\Models\Page;
use App\Models\PartyOffer;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        SiteSetting::current()->update([
            'site_name' => 'Детский центр',
            'tagline' => 'Игры, праздники и кафе для детей от 0 до 14 лет',
            'email' => 'hello@example.ru',
            'phones' => [['number' => '+7 (423) 200-00-00', 'label' => 'администратор']],
            'messengers' => [
                ['type' => 'telegram', 'value' => '@kidscenter'],
                ['type' => 'whatsapp', 'value' => '+7 900 000-00-00'],
                ['type' => 'max', 'value' => 'https://max.ru/'],
            ],
            'address' => 'Владивосток, ул. Примерная, 1',
            'latitude' => 43.115536,
            'longitude' => 131.885485,
            'working_hours' => 'Ежедневно с 10:00 до 21:00',
            'parking_info' => 'Бесплатная парковка у входа.',
            'transport_info' => 'Остановка «Центр», автобусы 31, 49.',
        ]);

        Page::query()->where('key', PageKey::Home)->update([
            'title' => 'Детский центр во Владивостоке',
            'lead' => 'Игровые зоны, квесты и дни рождения под ключ',
        ]);

        Page::query()->firstOrCreate(['slug' => 'safety'], [
            'title' => 'Безопасность',
            'body' => '<p>Текст предоставит заказчик.</p>',
            'show_in_footer' => true,
        ]);

        Page::query()->firstOrCreate(['slug' => 'rules'], [
            'title' => 'Правила посещения',
            'body' => '<p>Текст предоставит заказчик.</p>',
            'show_in_footer' => true,
        ]);

        foreach ([
            ['Мягкая зона', 'soft', 0, 3],
            ['Лабиринт', 'maze', 3, 10],
            ['Батуты', 'trampolines', 5, 14],
        ] as $sort => [$name, $slug, $from, $to]) {
            Zone::query()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'age_from' => $from, 'age_to' => $to, 'sort' => $sort,
                'summary' => 'Описание появится, когда заказчик пришлёт тексты.',
            ]);
        }

        foreach ([
            ['Входной билет', 'Свободная игра во всех зонах', 700],
            ['Праздник под ключ', 'Пакет с аниматором, квестом и угощением', 15000],
            ['Пати-комната', 'Бронирование комнаты для праздника', 3000],
        ] as $sort => [$title, $description, $price]) {
            PartyOffer::query()->firstOrCreate(['title' => $title], [
                'description' => $description,
                'price_from' => $price,
                'booking_url' => 'https://example.ru/lime-widget',
                'sort' => $sort,
            ]);
        }

        $drinks = MenuCategory::query()->firstOrCreate(['name' => 'Напитки']);
        $drinks->items()->firstOrCreate(['name' => 'Морс'], ['price' => 150, 'weight' => '300 мл']);
        $drinks->items()->firstOrCreate(['name' => 'Какао'], ['price' => 180, 'weight' => '250 мл']);

        Faq::query()->firstOrCreate(
            ['question' => 'С какого возраста можно приходить?'],
            ['answer' => '<p>С рождения, малыши до 3 лет — с взрослым.</p>'],
        );

        LegalDocument::query()->firstOrCreate(['slug' => 'offer'], [
            'kind' => LegalDocumentKind::Offer,
            'title' => 'Публичный договор',
            'body' => '<p>Текст предоставит заказчик.</p>',
        ]);

        LegalDocument::query()->firstOrCreate(['slug' => 'privacy-policy'], [
            'kind' => LegalDocumentKind::Privacy,
            'title' => 'Политика обработки персональных данных',
            'body' => '<p>Текст предоставит заказчик.</p>',
        ]);

        $this->seedGallery();
        $this->seedAdmin();
    }

    private function seedGallery(): void
    {
        $album = Album::query()->firstOrCreate(['slug' => 'space'], ['title' => 'Пространство']);

        if ($album->photos()->exists()) {
            return;
        }

        foreach (['#ff6b3d', '#3db5ff', '#ffc83d', '#7ed957'] as $sort => $color) {
            $path = "gallery/demo-{$sort}.svg";

            Storage::disk('public')->put($path, <<<SVG
                <svg xmlns="http://www.w3.org/2000/svg" width="800" height="800"><rect width="100%" height="100%" fill="{$color}"/></svg>
                SVG);

            $album->photos()->create(['path' => $path, 'sort' => $sort]);
        }
    }

    private function seedAdmin(): void
    {
        $email = env('DEMO_ADMIN_EMAIL');
        $password = env('DEMO_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            return;
        }

        User::query()->updateOrCreate(['email' => $email], ['name' => 'Админ', 'password' => $password]);
    }
}
