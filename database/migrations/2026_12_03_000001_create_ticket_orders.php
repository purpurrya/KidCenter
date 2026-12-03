<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->unsignedBigInteger('lime_good_type_id')->nullable()->after('booking_url');
        });

        Schema::create('ticket_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ticket_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('public_id')->unique();
            $table->unsignedBigInteger('lime_order_number')->nullable();
            $table->string('title');
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('amount');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_orders');

        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropColumn('lime_good_type_id');
        });
    }
};
