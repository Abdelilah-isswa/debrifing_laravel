<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class BriefSubmission extends Model
{
    protected $fillable = [
        'brief_id',
        'student_id',
        'message',
        'url',
        'grade',
        'feedback',
        'status'
    ];

  public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
  public function competences()
    {
        return $this->belongsToMany(Competence::class, 'brief_submission_competence')
                    ->withPivot('level')
                    ->withTimestamps();
    }
    public function grade(array $levels, ?string $feedback, string $status, User $formateur)
    {
        if ($this->brief->formateur_id !== $formateur->id) {
            abort(403);
        }

        $validCompetences = $this->brief->competences->pluck('id')->toArray();
        $data = [];

        foreach ($levels as $competenceId => $level) {
            if (in_array($competenceId, $validCompetences)) {
                $data[$competenceId] = ['level' => $level];
            }
        }

        $this->competences()->syncWithoutDetaching($data);

        $this->update([
            'feedback' => $feedback,
            'status' => $status,
        ]);
    }



}
