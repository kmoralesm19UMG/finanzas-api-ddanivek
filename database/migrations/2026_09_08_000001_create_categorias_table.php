<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('nombre', 80);
            $table->enum('tipo', ['ingreso', 'egreso']);
            $table->timestamps();

            $table->unique(['user_id', 'nombre', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
