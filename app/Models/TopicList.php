<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicList extends Model
{
    //
    protected $table = 'topics';
    protected $fillable = [
        'id',
        'title'
    ];
}
