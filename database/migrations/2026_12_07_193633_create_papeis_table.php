<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('papeis', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('empresa_id')
                ->nullable()
                ->constrained('empresas')
                ->restrictOnDelete();

            $table->string('codigo', 100);
            $table->string('nome');
            $table->text('descricao')->nullable();

            $table->string('tipo', 20);
            $table->string('ambito', 20);

            $table->boolean('protegido')->default(false);
            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->unique(['empresa_id', 'codigo']);
            $table->index(['tipo', 'ambito']);
            $table->index(['empresa_id', 'ativo']);
        });

        DB::statement("
            ALTER TABLE papeis
            ADD CONSTRAINT papeis_tipo_check
            CHECK (tipo IN ('GLOBAL', 'PERSONALIZADO'))
        ");

        DB::statement("
            ALTER TABLE papeis
            ADD CONSTRAINT papeis_ambito_check
            CHECK (ambito IN ('GLOBAL', 'EMPRESA', 'CONDOMINIO', 'FRACAO'))
        ");

        DB::statement("
            ALTER TABLE papeis
            ADD CONSTRAINT papeis_origem_check
            CHECK (
                (tipo = 'GLOBAL' AND empresa_id IS NULL)
                OR
                (tipo = 'PERSONALIZADO' AND empresa_id IS NOT NULL)
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('papeis');
    }
};