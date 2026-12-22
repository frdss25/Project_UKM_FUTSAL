<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $fillable = [
        'period_id',
        'judul_sesi',
        'jenis',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'qr_token',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }
}
