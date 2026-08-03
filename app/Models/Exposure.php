<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exposure extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'name',
        'order',
        'is_final',
        'carry_percentage',
        'top_n',
        'is_locked',
    ];

    protected $casts = [
        'is_final' => 'boolean',
        'is_locked' => 'boolean',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function criteria()
    {
        return $this->hasMany(Criteria::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
