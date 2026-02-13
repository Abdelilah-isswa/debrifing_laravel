<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable
{
    use Notifiable;
    use HasFactory;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isFormateur()
    {
        return $this->role === 'Formateur';
    }

    public function isApprenant()
    {
        return $this->role === 'Apprenant';
    }
        public function classesAsStudent()
    {
        return $this->belongsToMany(
            Classe::class,
            'class_students',
            'student_id',
            'class_id'
        );
    }
        public function classesAsFormateur()
    {
        return $this->belongsToMany(
            Classe::class,
            'class_formateurs',
            'formateur_id',
            'class_id'
        );
    }
    public function classes()
{
    return $this->belongsToMany(
        Classe::class,
        'class_students',
        'student_id',
        'class_id'
    );
}
public function briefSubmissions()
{
    return $this->hasMany(BriefSubmission::class, 'student_id');
}

}
