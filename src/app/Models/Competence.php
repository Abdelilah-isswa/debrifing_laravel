<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'description',
    ];
    public function briefs()
    {
        return $this->belongsToMany(Brief::class, 'brief_competence');
    }
        public function submissions()
    {
        return $this->belongsToMany(BriefSubmission::class, 'brief_submission_competence')
                    ->withPivot('level')
                    ->withTimestamps();
    }
}