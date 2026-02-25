<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tab extends Model
{
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function tasks()
    {
        return $this->HasMany(Task::class);
    }

    public function totalMark() {
        $result = 0;
        foreach ($this->tasks as $task) {
            $result += $task->mark;
        }

        return $result;
    }

    public function myMark()
    {
        $result = 0;
        foreach ($this->tasks as $task) {
            $result += $task->myMark();
        }
        return $result;
    }

}
