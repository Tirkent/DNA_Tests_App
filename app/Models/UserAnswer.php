<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAnswer extends Model
{
    use HasFactory;

    // Указваме кои полета могат да се попълват софтуерно
    protected $fillable = [
        'user_id',
        'question_id',
        'topic_id',
        'question_type',
        'is_correct',
        'time_spent_sec',
        'attempt_number',
    ];
}
