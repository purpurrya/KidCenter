<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\Content\EnsureSystemPages;
use App\Enums\LegalDocumentKind;
use App\Enums\PageKey;
use App\Models\Album;
use App\Models\Attraction;
use App\Models\Faq;
use App\Models\LegalDocument;
use App\Models\MenuCategory;
use App\Models\News;
use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(EnsureSystemPages $systemPages): void
    {
        $systemPages->handle();

        $content = json_decode(File::get(database_path('seeders/demo/content.json')), true);

        $this->seedSettings();
        $this->seedPages($content['pages']);
        $this->seedLegalDocuments($content['documents']);

        foreach ($content['tickets'] as $sort => $ticket) {
            Ticket::query()->firstOrCreate(['title' => $ticket['title']], [...$ticket, 'sort' => $sort]);
        }

        foreach ($content['services'] as $sort => $service) {
            Service::query()->firstOrCreate(['type' => $service['type'], 'title' => $service['title']], [
                ...$service,
                'image' => $this->image($service['image'] ?? null),
                'sort' => $sort,
            ]);
        }

        foreach ($content['faq'] as $sort => $faq) {
            Faq::query()->firstOrCreate(['section' => $faq['section'], 'question' => $faq['question']], [
                'answer' => $faq['answer'],
                'sort' => $sort,
            ]);
        }

        foreach ($content['attractions'] as $sort => $attraction) {
            Attraction::query()->firstOrCreate(['title' => $attraction['title']], [
                ...$attraction,
                'image' => $this->image($attraction['image']),
                'sort' => $sort,
            ]);
        }

        foreach ($content['menu'] as $sort => $category) {
            $model = MenuCategory::query()->firstOrCreate(['name' => $category['name']], ['sort' => $sort]);

            foreach ($category['items'] as $itemSort => $item) {
                $model->items()->firstOrCreate(['name' => $item['name']], [
                    ...$item,
                    'image' => $this->image($item['image']),
                    'sort' => $itemSort,
                ]);
            }
        }

        $this->seedGallery();
        $this->seedNews();
        $this->seedAdmin();
    }

    private function seedNews(): void
    {
        $items = json_decode(File::get(database_path('seeders/demo/news.json')), true);

        foreach ($items as $item) {
            News::query()->firstOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'image' => $this->image($item['image']),
                'image_alt' => $item['image_alt'],
                'body' => $item['body'],
                'published_at' => $item['published_at'].' 10:00:00',
            ]);
        }
    }

    private function seedSettings(): void
    {
        $settings = SiteSetting::current();

        if (filled($settings->address)) {
            return;
        }

        $settings->update([
            'site_name' => 'Балаганчик',
            'email' => 'feip@feip.co',
            'phones' => [['number' => '+7 (423) 200-00-00', 'label' => null]],
            'messengers' => [
                ['type' => 'telegram', 'value' => '@balaganchik'],
                ['type' => 'vk', 'value' => 'balaganchik'],
            ],
            'address' => 'Владивосток, Полетаева, 6Д',
            'venue_name' => 'ТРК «Седанка Сити»',
            'floor' => '4 этаж',
            'working_days' => 'Ежедневно',
            'working_hours' => '10:00–22:00',
            'latitude' => 43.212514,
            'longitude' => 131.951206,
            'parking_info' => 'Постройте маршрут до ТРК «Седанка Сити» на Полетаева, 6Д. На месте следуйте указателям парковки торгового центра.',
            'transport_info' => 'Выберите пункт назначения «Седанка Сити», Полетаева, 6Д, в приложении с расписанием. Проверьте остановку и время обратной поездки.',
            'entrance_info' => 'Войдите в ТРК «Седанка Сити» и поднимитесь на 4 этаж. Внутри ориентируйтесь на вывеску «Балаганчик».',
            'legal_info' => 'ООО «Балаганчик», ИНН 2536000000, ОГРН 1252500000000, 690105, г. Владивосток, ул. Полетаева, 6Д',
            'seo_title' => 'Балаганчик — детский центр в Седанка Сити',
        ]);
    }

    /** @param  array<string, string>  $bodies */
    private function seedPages(array $bodies): void
    {
        $leads = [
            PageKey::Space->value => 'Горки, лабиринты и город профессий — для первых открытий малышей и больших приключений детей постарше.',
            PageKey::Rooms->value => 'Пространство для поздравлений, торта и паузы между играми — для вашей компании',
            PageKey::Quests->value => 'Командные приключения с загадками и заданиями — для тех, кто любит разгадывать и действовать вместе',
            PageKey::Packages->value => 'Встреча друзей, семейный повод или день рождения — выберите, как провести время вместе.',
            PageKey::Animators->value => 'Игровые программы с ведущими для вашей компании',
        ];

        foreach ($leads as $key => $lead) {
            Page::query()->where('key', $key)->whereNull('lead')->update(['lead' => $lead]);
        }

        foreach (['safety' => 'Безопасность', 'rules' => 'Правила посещения'] as $slug => $title) {
            Page::query()->firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'body' => $bodies[$slug],
                'show_in_footer' => true,
            ]);
        }
    }

    /** @param  array<string, string>  $bodies */
    private function seedLegalDocuments(array $bodies): void
    {
        $documents = [
            'privacy-policy' => [LegalDocumentKind::Privacy, 'Политика обработки персональных данных'],
            'offer' => [LegalDocumentKind::Offer, 'Публичный договор'],
        ];

        foreach ($documents as $slug => [$kind, $title]) {
            LegalDocument::query()->firstOrCreate(['slug' => $slug], [
                'kind' => $kind,
                'title' => $title,
                'body' => $bodies[$slug],
            ]);
        }
    }

    private function seedGallery(): void
    {
        $album = Album::query()->firstOrCreate(['title' => 'Пространство']);

        if ($album->photos()->exists()) {
            return;
        }

        $slides = [
            '/images/space/gallery.webp' => 'Игровое пространство: горки, лабиринт и бассейн с шариками',
            '/images/attractions.webp' => 'Ребёнок на горке у бассейна с шариками',
            '/images/toddlers.webp' => 'Зона для малышей с мягкими игровыми модулями',
        ];

        foreach (array_keys($slides) as $sort => $image) {
            $album->photos()->create(['path' => $this->image($image), 'caption' => $slides[$image], 'sort' => $sort]);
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

    private function image(?string $publicPath): ?string
    {
        if ($publicPath === null) {
            return null;
        }

        $path = 'demo/'.ltrim(str_replace('/images/', '', $publicPath), '/');

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, File::get(public_path($publicPath)));
        }

        return $path;
    }
}
