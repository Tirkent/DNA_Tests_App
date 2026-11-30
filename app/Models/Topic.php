<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    //
    protected $fillable = [
        'title',
        'number_questions',
        'description',
        'image',
        'text_file'

    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function flashcards()
    {
        return $this->belongsToMany(FlashCard::class);
    }
}
