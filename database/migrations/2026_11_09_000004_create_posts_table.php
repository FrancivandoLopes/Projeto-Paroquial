<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // Autoria: guardamos o nome também, para a publicação manter a assinatura mesmo se o usuário for removido.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name');
            $table->foreignId('ministry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 300)->nullable();
            $table->longText('body');
            $table->string('image')->nullable();
            $table->string('category', 30)->index();
            $table->string('scope', 15)->default('comunitaria'); // paroquial | comunitaria
            $table->string('status', 15)->default('rascunho');   // rascunho | publicado | agendado
            $table->boolean('is_featured')->default(false);
            $table->dateTime('publish_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'publish_at']);
        });

        Schema::create('community_post', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->unique(['community_id', 'post_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_post');
        Schema::dropIfExists('posts');
    }
};
