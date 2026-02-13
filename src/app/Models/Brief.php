<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Brief extends Model
{
    protected $fillable = [
        'sprint_id',
        'formateur_id',
        'title',
        'description',
        'estimated_time',
        'type',
        'status',
    ];

    public function sprint()
    {
        return $this->belongsTo(Sprint::class);
    }

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }
  public function competences()
    {
        return $this->belongsToMany(Competence::class, 'brief_competence')
                    ->withTimestamps();
    }
    public function submissions()
{
    return $this->hasMany(BriefSubmission::class);
}
}
