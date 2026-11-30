<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisplayDBTest extends Model
{
    protected $table = 'questions';
    protected $fillable = [
        'topic_id',
        'filename',
        'question_text',
        'type',
        'options',

    ];

    protected $casts = [
        'options' => 'array'

    ];
}
