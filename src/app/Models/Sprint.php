<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'duree',
        'order_chronologique',
        'class_id',
        'start_date',
        'end_date'
    ];

    
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'class_id');
    }
        public function briefs()
    {
        return $this->hasMany(Brief::class);
    }

  
}
