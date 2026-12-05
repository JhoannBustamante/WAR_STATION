<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->unique()->constrained('service_orders')->onUpdate('cascade')->onDelete('cascade');
            $table->decimal('parts_total', 10, 2)->default(0);
            $table->decimal('labor_total', 10, 2)->default(0);
            $table->decimal('other_costs', 10, 2)->default(0);
            $table->text('other_costs_detail')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('costs');
    }
};
