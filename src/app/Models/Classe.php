<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $fillable = ['nom', 'start_date', 'end_date'];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
     public function students()
    {
        return $this->belongsToMany(
            User::class,
            'class_students',
            'class_id',
            'student_id'
        );
    }
        public function formateurs()
    {
        return $this->belongsToMany(
            User::class,
            'class_formateurs',
            'class_id',
            'formateur_id'
        );
    }
     public function sprints()
    {
        return $this->hasMany(Sprint::class,'class_id');
    }
  
}