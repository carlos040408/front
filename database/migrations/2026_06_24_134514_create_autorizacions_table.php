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
    Schema::create('autorizacions', function (Blueprint $table) {
        $table->id();
        $table->string('paciente');
        $table->foreignId('servicio_id')->constrained('servicios')->onDelete('cascade');
        $table->string('estado')->default('Pendiente'); // Pendiente, Aprobado
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorizacions');
    }
};
