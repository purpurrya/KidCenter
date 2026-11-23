<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('legal_documents')
            ->where('slug', 'privacy-policy')
            ->where('title', 'Политика конфиденциальности')
            ->update(['title' => 'Политика обработки персональных данных']);

        $path = database_path('seeders/demo/content.json');
        $body = File::exists($path) ? json_decode(File::get($path), true)['documents']['offer'] ?? null : null;

        DB::table('legal_documents')
            ->where('slug', 'offer')
            ->where('title', 'Пользовательское соглашение')
            ->update(array_filter(['title' => 'Публичный договор', 'body' => $body]));
    }

    public function down(): void {}
};
