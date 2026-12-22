<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'kode',
        'kategori',
        'nama_kriteria',
        'bobot',
        'jenis',
        'is_auto_attendance',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'float',
            'is_auto_attendance' => 'boolean',
        ];
    }

    public function subCriteria()
    {
        return $this->hasMany(SubCriteria::class)->orderBy('nilai');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function scopeKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}
