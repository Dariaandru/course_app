<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function tabs()
    {
        return $this->hasMany(Tab::class);
    }

    public function totalMark()
    {
        $result = 0;
        foreach ($this->tabs as $tab) {
            $result += $tab->totalMark();
        }

        return $result;
    }

    public function myMark()
    {
        $result = 0;
        foreach ($this->tabs as $tab) {
            $result += $tab->myMark();
        }
        return $result;
    }
}
