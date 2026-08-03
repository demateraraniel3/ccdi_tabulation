<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

     protected $table = 'criteria';


    protected $fillable = [
        'exposure_id',
        'name',
        'percentage',
        'min_score',
        'max_score',
        'sort_order',
    ];

    public function exposure()
    {
        return $this->belongsTo(Exposure::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
