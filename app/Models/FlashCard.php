<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashCard extends Model
{
    protected $fillable = [
        'topic_id',
        'term',
        'description',
    ];
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
