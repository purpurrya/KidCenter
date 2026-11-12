<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('site_name')->default('Детский центр');
            $table->string('tagline')->nullable();
            $table->string('email')->nullable();
            $table->jsonb('phones')->default('[]');
            $table->jsonb('messengers')->default('[]');
            $table->string('address')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->unsignedTinyInteger('map_zoom')->default(16);
            $table->text('working_hours')->nullable();
            $table->text('parking_info')->nullable();
            $table->text('transport_info')->nullable();
            $table->text('legal_info')->nullable();
            $table->string('lime_account_url')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
