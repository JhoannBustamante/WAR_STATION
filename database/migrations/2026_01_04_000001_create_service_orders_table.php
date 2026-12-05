<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20)->unique()->nullable();
            $table->string('tracking_code', 20)->unique()->nullable();
            $table->foreignId('customer_id')->constrained('customers')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('equipment_id')->constrained('equipment')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('technician_id')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('set null');
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->text('reported_problem');
            $table->enum('status', [
                'recibido',
                'en_diagnostico',
                'en_reparacion',
                'esperando_repuesto',
                'reparado',
                'listo_para_entrega',
                'entregado',
            ])->default('recibido');
            $table->date('estimated_delivery')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index('tracking_code');
            $table->index('status');
            $table->index('customer_id');
            $table->index('technician_id');
            $table->index('received_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
