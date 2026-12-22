<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCriteria extends Model
{
    protected $table = 'sub_criteria';

    protected $fillable = [
        'criteria_id',
        'label',
        'nilai',
    ];

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
