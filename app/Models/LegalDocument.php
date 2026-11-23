<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LegalDocumentKind;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property LegalDocumentKind $kind
 * @property string $title
 * @property string $slug
 * @property ?string $body
 * @property ?string $file
 * @property int $version
 * @property bool $is_published
 * @property bool $show_in_footer
 */
#[Guarded(['id', 'version'])]
class LegalDocument extends Model
{
    use Publishable;

    /** @var array<string, int> */
    protected $attributes = ['version' => 1];

    protected function casts(): array
    {
        return [
            'kind' => LegalDocumentKind::class,
            'version' => 'integer',
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (self $document): void {
            if ($document->isDirty(['body', 'file'])) {
                $document->version++;
            }
        });
    }
}
