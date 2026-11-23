<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('phone', 16)->unique();
            $table->unsignedInteger('privacy_version')->nullable();
            $table->timestamp('privacy_accepted_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('children', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->date('birthday');
            $table->timestamps();
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn('lime_account_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('lime_account_url')->nullable();
        });

        Schema::dropIfExists('children');
        Schema::dropIfExists('customers');
    }
};
