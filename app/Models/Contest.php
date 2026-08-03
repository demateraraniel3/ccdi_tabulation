<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'judge_limit',
        'contestant_limit',
        'tabulator_name',
        'logo',
        'pageant_logo',
        'is_active',
        'is_completed',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_completed' => 'boolean',
    ];

    public function exposures()
    {
        return $this->hasMany(Exposure::class);
    }

    public function contestants()
    {
        return $this->hasMany(Contestant::class);
    }

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
