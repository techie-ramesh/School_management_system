<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'student_id',
        'occupation',
        'photo',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
