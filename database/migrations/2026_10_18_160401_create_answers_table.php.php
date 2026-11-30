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
        //
        Schema::create('answers', function (Blueprint $table) {
            $table->id();

            // Връзка с таблицата 'topics' (за да знаем към коя тема спада въпросът)
            $table->foreignId('topic_id')->constrained('topics')->onDelete('cascade');

            // Име на JSON файла, от който е зареден въпросът (опционално, но полезно)
            $table->string('filename')->nullable();

            // Текстът на самия въпрос
            $table->text('number_answer');

            // Тип на въпроса (напр. multiple_choice, true_false, fill_blank и т.н.)
            $table->string('type')->default('multiple_choice');

            // Възможните отговори (ще ги пазим като JSON в базата)
            $table->json('answer')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('answers');
    }
};
