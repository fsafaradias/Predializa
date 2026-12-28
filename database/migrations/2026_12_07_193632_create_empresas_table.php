<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nome');
            $table->string('nome_fiscal')->nullable();
            $table->string('nif', 20)->nullable()->unique();
            $table->string('email')->nullable();
            $table->string('telefone', 30)->nullable();
            $table->text('morada')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'nome']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};