<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property ?string $image
 * @property ?string $image_alt
 * @property ?string $body
 * @property Carbon $published_at
 * @property bool $is_published
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property ?string $seo_keywords
 * @property Carbon $updated_at
 */
#[Guarded(['id'])]
class News extends Model
{
    protected $table = 'news';

    /** @var array<string, bool> */
    protected $attributes = ['is_published' => true];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_published', true)
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /** @return array{slug: string, title: string, image: ?string, imageAlt: string, publishedAt: string} */
    public function card(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'image' => Media::url($this->image),
            'imageAlt' => $this->image_alt ?: $this->title,
            'publishedAt' => $this->published_at->toIso8601String(),
        ];
    }
}
