<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function averageRating()
    {
        return $this->ratings()->avg('value') ?? 0;
    }

    public function marksQuantity()
    {
        return $this->ratings()->count();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_courses');
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }

    public function calctaskQuantity() {
        $result = 0;
        foreach ($this->stages as $stage ) {
            foreach ($stage->tabs as $tab) {
                $result += $tab->tasks()->count();
            }
        }

        return $result;
    }

    public function totalMark()
    {
        $result = 0;
        foreach ($this->stages as $stage) {
            $result += $stage->totalMark();
        }

        return $result;
    }

    public function myMark()
    {
        $result = 0;
        foreach ($this->stages as $stage) {
            $result += $stage->myMark();
        }
        return $result;
    }
}
