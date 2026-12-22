<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'angkatan',
        'posisi',
        'no_hp',
        'status',
        'tanggal_gabung',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_gabung' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function sawResults()
    {
        return $this->hasMany(SawResult::class);
    }

    public function kategori(): string
    {
        return $this->posisi === 'Kiper' ? 'kiper' : 'pemain';
    }

    public function scopeKategori($query, string $kategori)
    {
        return $kategori === 'kiper'
            ? $query->where('posisi', 'Kiper')
            : $query->where('posisi', '!=', 'Kiper');
    }

    public function joinDateString(): ?string
    {
        return $this->tanggal_gabung ? $this->tanggal_gabung->format('Y-m-d') : null;
    }

    public function hasJoinedOn(string $sessionDate): bool
    {
        $joined = $this->joinDateString();
        if (! $joined) {
            return true;
        }

        return $joined <= $sessionDate;
    }
}
