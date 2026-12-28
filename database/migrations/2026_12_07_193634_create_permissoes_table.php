<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissoes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('codigo', 150)->unique();
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->string('ambito', 20);
            $table->timestamps();

            $table->index('ambito');
        });

        DB::statement("
            ALTER TABLE permissoes
            ADD CONSTRAINT permissoes_ambito_check
            CHECK (ambito IN ('GLOBAL', 'EMPRESA', 'CONDOMINIO', 'FRACAO'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('permissoes');
    }
};