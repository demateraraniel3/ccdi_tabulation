<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'exposure_id',
        'contestant_id',
        'judge_id',
        'criteria_id',
        'score',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function exposure()
    {
        return $this->belongsTo(Exposure::class);
    }

    public function contestant()
    {
        return $this->belongsTo(Contestant::class);
    }

    public function judge()
    {
        return $this->belongsTo(Judge::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
