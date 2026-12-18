<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Horários de missas, reuniões, encontros, catequese, crisma e atividades especiais
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->index();
            $table->string('title');
            // null = horário paroquial (geral); só o administrador geral cria esse tipo
            $table->foreignId('community_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('ministry_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday')->nullable();   // 0 = domingo ... 6 = sábado
            $table->date('special_date')->nullable();             // para atividades em data única
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location')->nullable();
            $table->string('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
