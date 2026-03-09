<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao');
            $table->integer('quantidade');
            $table->decimal('preco_varejo', 10, 2);
            $table->decimal('preco_atacado', 10, 2);
            $table->decimal('custo', 10, 2);
            $table->decimal('lucro', 10, 2);
            $table->string('imagem')->nullable();
            $table->foreignId('catalogo_id')->constrained('catalogos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produtos');
    }
};