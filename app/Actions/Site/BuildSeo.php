<?php

declare(strict_types=1);

namespace App\Actions\Site;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BuildSeo
{
    /**
     * @param  ?string  $description  можно передать HTML, из него возьмётся начало текста
     * @return array{title: string, description: ?string, image: ?string, canonical: string}
     */
    public function handle(?string $title = null, ?string $description = null, ?string $image = null): array
    {
        $settings = SiteSetting::current();

        $image = $image ?: $settings->og_image;

        return [
            'title' => filled($title) && $title !== $settings->site_name
                ? "{$title} — {$settings->site_name}"
                : ($settings->seo_title ?: $settings->site_name),
            'description' => $this->excerpt($description) ?: $settings->seo_description,
            'image' => $image ? Storage::disk('public')->url($image) : null,
            'canonical' => url()->current(),
        ];
    }

    private function excerpt(?string $html): ?string
    {
        if (blank($html)) {
            return null;
        }

        return Str::of(strip_tags($html))->squish()->limit(160)->value();
    }
}
