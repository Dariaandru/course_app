<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public function tab()
    {
        return $this->belongsTo(Tab::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function myMark()
    {
        $user = $_SESSION['user'];
        $user_id = $user->id;
        $last_answer = $this->answers()->where('user_id', $user_id)->orderBy('id', 'desc')->first();
        // $last_answer = $this->answers;
        // dd($last_answer);
        // $last_answer = Answer::find(1)->mark;
        if ($last_answer) {
            $mark = $last_answer->mark;
            return $mark->mark ?? 0;
        } else {
            return 0;
        }
    }
}
