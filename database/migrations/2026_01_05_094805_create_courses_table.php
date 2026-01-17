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
        Schema::create('courses', function (Blueprint $table) {
        $table->id();

        $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
        $table->foreignId('course_category_id')->constrained()->cascadeOnDelete();

        $table->string('title');
        $table->string('slug')->unique();

        $table->string('duration')->nullable();        // 3 years, 1 year
        $table->string('study_mode')->nullable();      // Full-time / Part-time
        $table->string('degree')->nullable();          // BSc, MSc, PhD

        $table->text('summary')->nullable();
        $table->longText('description');

        $table->json('entry_requirements')->nullable();
        $table->json('fees')->nullable();

        $table->boolean('is_published')->default(true);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
