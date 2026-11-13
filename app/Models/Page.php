<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PageKey;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property ?PageKey $key
 * @property string $slug
 * @property string $title
 * @property ?string $menu_title
 * @property ?string $lead
 * @property ?string $body
 * @property ?string $image
 * @property bool $is_published
 * @property bool $show_in_menu
 * @property bool $show_in_footer
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property ?string $seo_keywords
 */
#[Guarded(['id'])]
class Page extends Model
{
    use Publishable;

    public const RESERVED_SLUGS = [
        'admin', 'tickets-and-services', 'space', 'party-rooms', 'quests', 'party-packages',
        'animators', 'cafe', 'contacts', 'documents', 'contact-requests', 'storage', 'images',
        'fonts', 'build', 'sitemap.xml', 'robots.txt', 'up', 'livewire',
    ];

    protected function casts(): array
    {
        return [
            'key' => PageKey::class,
            'is_published' => 'boolean',
            'show_in_menu' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    public static function forKey(PageKey $key): ?self
    {
        return static::query()->published()->where('key', $key)->first();
    }

    public function url(): string
    {
        return $this->key
            ? route($this->key->routeName())
            : route('page', $this->slug);
    }

    public function navTitle(): string
    {
        return $this->menu_title ?: $this->title;
    }
}
