<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 20);
            $table->text('comment')->nullable();
            $table->string('source')->nullable();
            $table->string('status')->default('new')->index();
            $table->text('manager_note')->nullable();
            $table->unsignedInteger('privacy_version')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
