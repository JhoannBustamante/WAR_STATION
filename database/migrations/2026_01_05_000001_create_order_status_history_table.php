<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('changed_by')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->enum('from_status', [
                'recibido',
                'en_diagnostico',
                'en_reparacion',
                'esperando_repuesto',
                'reparado',
                'listo_para_entrega',
                'entregado',
            ])->nullable();
            $table->enum('to_status', [
                'recibido',
                'en_diagnostico',
                'en_reparacion',
                'esperando_repuesto',
                'reparado',
                'listo_para_entrega',
                'entregado',
            ]);
            $table->text('notes')->nullable();
            $table->timestamp('changed_at')->useCurrent();

            $table->index('service_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_history');
    }
};
