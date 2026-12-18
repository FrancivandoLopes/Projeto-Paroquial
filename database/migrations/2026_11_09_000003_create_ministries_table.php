<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Grupos (type = grupo) e Pastorais/Movimentos (type = pastoral)
        Schema::create('ministries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('purpose')->nullable();        // finalidade / objetivo e missão
            $table->text('how_to_join')->nullable();    // informações para interessados
            $table->string('image')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 40)->nullable();
            $table->string('contact_email')->nullable();
            $table->boolean('show_contact')->default(false); // contato só aparece se autorizado
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Um grupo/pastoral pode atuar em várias comunidades
        Schema::create('community_ministry', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ministry_id')->constrained()->cascadeOnDelete();
            $table->unique(['community_id', 'ministry_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_ministry');
        Schema::dropIfExists('ministries');
    }
};
