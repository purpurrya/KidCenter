<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FaqSection;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property FaqSection $section
 * @property string $question
 * @property string $answer
 */
#[Guarded(['id'])]
class Faq extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'section' => FaqSection::class,
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function inSection(Builder $query, FaqSection $section): void
    {
        $query->where('section', $section);
    }

    /** @return Collection<int, array{question: string, answer: string}> */
    public static function forSection(FaqSection $section): Collection
    {
        return static::query()->published()->ordered()->inSection($section)->get()
            ->map(fn (self $faq) => ['question' => $faq->question, 'answer' => $faq->answer]);
    }
}
