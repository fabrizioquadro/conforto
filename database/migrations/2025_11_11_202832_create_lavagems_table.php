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
        Schema::create('lavagems', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->date('dt_lavagem');
            $table->date('dt_pagamento')->nullable();
            $table->double('vl_lavagem',10,2);
            $table->text('obs')->nullable();
            $table->text('st_lavagem');
            $table->text('st_pagamento');
            $table->double('vl_desconto',10,2)->nullable();
            $table->double('vl_adicional',10,2)->nullable();
            $table->double('vl_pagamento',10,2)->nullable();
            $table->string('forma_pagamento')->nullable();
            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lavagems');
    }
};
