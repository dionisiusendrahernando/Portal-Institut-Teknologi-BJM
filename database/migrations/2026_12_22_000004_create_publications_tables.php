<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('abstract')->nullable();
            $table->string('type', 50);
            $table->unsignedSmallInteger('year');
            $table->string('doi')->nullable()->unique();
            $table->string('publisher')->nullable();
            $table->date('published_at')->nullable();
            $table->string('file_path')->nullable();
            $table->json('keywords')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('citation_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'year']);
            $table->index(['type', 'year']);
        });

        Schema::create('publication_researcher', function (Blueprint $table) {
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->foreignId('researcher_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('author_order');
            $table->timestamps();

            $table->primary(['publication_id', 'researcher_id']);
            $table->unique(['publication_id', 'author_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_researcher');
        Schema::dropIfExists('publications');
    }
};
