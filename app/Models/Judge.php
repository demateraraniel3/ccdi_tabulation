<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'name',
        'access_code',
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
