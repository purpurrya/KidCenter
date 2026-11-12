<?php

declare(strict_types=1);

namespace App\Actions\Content;

use App\Enums\PageKey;
use App\Models\Page;

class EnsureSystemPages
{
    public function handle(): void
    {
        foreach (PageKey::cases() as $sort => $key) {
            Page::query()->firstOrCreate(['key' => $key], [
                'slug' => $key->value,
                'title' => $key->getLabel(),
                'show_in_menu' => $key !== PageKey::Home,
                'sort' => $sort,
            ]);
        }
    }
}
