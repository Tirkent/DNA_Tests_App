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
        Schema::create('user_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID на ученика (или връзка към users таблицата)
            $table->unsignedBigInteger('question_id'); // ID на въпроса
            $table->unsignedBigInteger('topic_id'); // ID на темата по биология
            $table->string('question_type'); // 'single_choice', 'multiple_choice', 'open_text'
            $table->boolean('is_correct'); // 1 (верен) или 0 (грешен)
            $table->float('time_spent_sec'); // Време за отговор в секунди
            $table->integer('attempt_number')->default(1); // Пореден номер на опита (retry)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_answers');
    }
};
