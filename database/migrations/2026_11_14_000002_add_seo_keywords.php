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
            $table->string('seo_keywords', 300)->nullable()->after('seo_description');
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('seo_keywords', 300)->nullable()->after('seo_description');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn('seo_keywords');
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn('seo_keywords');
        });
    }
};
