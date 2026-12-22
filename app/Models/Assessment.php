<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'period_id',
        'member_id',
        'criteria_id',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'float',
        ];
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
