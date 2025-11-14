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
        Schema::create('conta_pagars', function (Blueprint $table) {
            $table->id();
            $table->string('fornecedor')->nullable();
            $table->text('descricao')->nullable();
            $table->date('dt_vencimento');
            $table->double('vl_conta',10,2);
            $table->date('dt_pagamento')->nullable();
            $table->double('vl_pagamento',10,2)->nullable();
            $table->string('st_conta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conta_pagars');
    }
};
