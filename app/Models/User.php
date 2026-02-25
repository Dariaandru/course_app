<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'email',
        'password',
    ];

     public function courses() {
       return $this->belongsToMany(Course::class, 'user_courses'); // если используете дополнительную модель
   }

    public function review() {
        return $this->hasOne(Review::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }



}
