<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    //
    protected $fillable = [
        'topic_id',     // Връзката с темите (замества старото test_id)
        'filename',     // Име на JSON файла
        'number_answer', // Номерът на въпроса
        'type',         // Тип на въпроса (multiple_choice, fill_blank и др.)
        'answer',      // Масив с отговорите
    ];

    protected $casts = [
        'answer' => 'array', // Автоматично превръща JSON колоната в PHP масив
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
