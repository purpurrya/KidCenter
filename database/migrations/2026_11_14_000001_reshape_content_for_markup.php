<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('party_offers');
        Schema::dropIfExists('zones');

        Schema::create('tickets', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('days')->nullable();
            $table->unsignedInteger('price');
            $table->string('unit')->default('за ребёнка');
            $table->jsonb('features')->default('[]');
            $table->string('style')->default('weekday');
            $table->string('booking_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('type')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('price');
            $table->string('price_unit')->nullable();
            $table->string('age')->nullable();
            $table->string('duration')->nullable();
            $table->string('participants')->nullable();
            $table->jsonb('activities')->default('[]');
            $table->jsonb('included')->default('[]');
            $table->string('tone')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('booking_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('attractions', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('group')->default('younger');
            $table->unsignedTinyInteger('age_from')->default(0);
            $table->unsignedTinyInteger('age_to')->nullable();
            $table->string('age_label')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->string('section')->default('visit')->index();
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('venue_name')->nullable();
            $table->string('floor')->nullable();
            $table->string('working_days')->nullable();
            $table->text('entrance_info')->nullable();
            $table->string('lime_booking_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn(['venue_name', 'floor', 'working_days', 'entrance_info', 'lime_booking_url']);
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->dropColumn('section');
        });

        Schema::dropIfExists('attractions');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tickets');
    }
};
