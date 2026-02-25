<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use App\Models\Answer;

class Mark extends Model
{
    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
