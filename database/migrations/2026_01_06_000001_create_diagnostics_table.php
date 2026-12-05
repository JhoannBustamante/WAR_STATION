<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->unique()->constrained('service_orders')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('diagnosed_by')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->text('findings');
            $table->text('recommended_action');
            $table->date('diagnosis_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};
