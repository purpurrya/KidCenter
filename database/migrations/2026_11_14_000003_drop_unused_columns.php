<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn('show_in_menu');
        });

        Schema::table('albums', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }

    public function down(): void
    {
        Schema::table('albums', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->boolean('show_in_menu')->default(false)->after('is_published');
        });
    }
};
