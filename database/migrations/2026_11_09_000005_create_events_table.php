<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name');
            $table->foreignId('ministry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->string('image')->nullable();
            $table->string('category', 30)->index();
            $table->string('scope', 15)->default('comunitaria');
            $table->string('status', 15)->default('rascunho');
            $table->dateTime('publish_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'publish_at']);
        });

        Schema::create('community_event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->unique(['community_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_event');
        Schema::dropIfExists('events');
    }
};
