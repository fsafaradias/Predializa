<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa_utilizador', function (Blueprint $table) {
            $table->id();

            $table->foreignUuid('empresa_id')
                ->constrained('empresas')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->boolean('ativo')->default(true);
            $table->date('data_entrada')->nullable();

            $table->timestamps();

            $table->unique(['empresa_id', 'user_id']);
            $table->index(['user_id', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa_utilizador');
    }
};