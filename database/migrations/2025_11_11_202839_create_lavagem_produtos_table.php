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
        Schema::create('lavagem_produtos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lavagem_id');
            $table->unsignedBigInteger('produto_id');
            $table->date('dt_lavagem');
            $table->integer('quantidade');
            $table->double('vl_unit',10,2);
            $table->double('vl_total',10,2);
            $table->foreign('lavagem_id')->references('id')->on('lavagems');
            $table->foreign('produto_id')->references('id')->on('produtos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lavagem_produtos');
    }
};
