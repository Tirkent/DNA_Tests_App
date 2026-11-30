<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    //
    protected $fillable = [
        'topic_id',     // Връзката с темите (замества старото test_id)
        'filename',     // Име на JSON файла
        'number_question',
        'question_text', // Текстът на въпроса
        'type',         // Тип на въпроса (multiple_choice, fill_blank и др.)
        'statement', //за  въпроси тип combination
        'options',      // Масив с отговорите
    ];

    protected $casts = [
        'options' => 'array', // Автоматично превръща JSON колоната в PHP масив
        'statement' => 'array'
    ];



    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
