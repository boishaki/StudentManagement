<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_id',
        'grade',
        'marks',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}
