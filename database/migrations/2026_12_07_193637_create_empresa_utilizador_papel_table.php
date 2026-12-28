<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa_utilizador_papel', function (Blueprint $table) {
            $table->id();

            $table->foreignId('empresa_utilizador_id')
                ->constrained('empresa_utilizador')
                ->cascadeOnDelete();

            $table->foreignUuid('papel_id')
                ->constrained('papeis')
                ->restrictOnDelete();

            $table->foreignId('atribuido_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['empresa_utilizador_id', 'papel_id']);
            $table->index('atribuido_por');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa_utilizador_papel');
    }
};