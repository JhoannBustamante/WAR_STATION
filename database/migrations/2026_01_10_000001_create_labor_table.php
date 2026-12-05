<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->onUpdate('cascade')->onDelete('cascade');
            $table->string('description', 255);
            $table->decimal('hours', 5, 2)->nullable();
            $table->decimal('rate_per_hour', 10, 2)->nullable();
            $table->decimal('flat_cost', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->foreignId('performed_by')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();

            $table->index('service_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labor');
    }
};
