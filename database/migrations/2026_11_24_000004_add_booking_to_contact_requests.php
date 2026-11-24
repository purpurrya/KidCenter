<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_requests', function (Blueprint $table): void {
            $table->foreignId('customer_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('booking_title')->nullable()->after('source');
            $table->date('visit_date')->nullable()->after('booking_title');
            $table->string('visit_time', 5)->nullable()->after('visit_date');
            $table->unsignedSmallInteger('children_count')->nullable()->after('visit_time');
            $table->unsignedInteger('price')->nullable()->after('children_count');
        });
    }

    public function down(): void
    {
        Schema::table('contact_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropColumn(['booking_title', 'visit_date', 'visit_time', 'children_count', 'price']);
        });
    }
};
