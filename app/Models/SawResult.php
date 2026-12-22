<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SawResult extends Model
{
    protected $fillable = [
        'period_id',
        'member_id',
        'kategori',
        'total_nilai',
        'peringkat',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'total_nilai' => 'float',
            'calculated_at' => 'datetime',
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
}
