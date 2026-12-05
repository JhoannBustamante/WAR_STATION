<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('part_id')->nullable()->constrained('parts')->onUpdate('cascade')->onDelete('set null');
            $table->string('part_name', 150);
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('added_by')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();

            $table->index('service_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_parts');
    }
};
