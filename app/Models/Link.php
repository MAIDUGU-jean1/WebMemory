<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
     protected $fillable = [
       'user_id',
       'title',
       'url',
       'project',
       'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    //
}
