<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('entregador_id')->nullable();
            $table->date('dt_pedido');
            $table->date('dt_entrega');
            $table->date('dt_recolher');
            $table->date('dt_pagamento')->nullable();
            $table->double('vl_pedido',10,2);
            $table->double('vl_entrega',10,2)->nullable();
            $table->text('ds_entrega')->nullable();
            $table->text('obs')->nullable();
            $table->string('codigo_reserva')->nullable();
            $table->text('st_pedido');
            $table->text('st_pagamento');
            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->foreign('entregador_id')->references('id')->on('entregadors');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
