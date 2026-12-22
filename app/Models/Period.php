<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = [
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function trainingSessions()
    {
        return $this->hasMany(TrainingSession::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function sawResults()
    {
        return $this->hasMany(SawResult::class);
    }
}
