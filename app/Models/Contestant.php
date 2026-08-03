<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contestant extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'number',
        'name',
        'second_name',
        'team_name',
        'gender',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
