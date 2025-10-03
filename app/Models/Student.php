<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'academic_year',
        'admission_number',
        'admission_date',
        'roll_number',
        'status',
        'first_name',
        'last_name',
        'class',
        'section',
        'gender',
        'dob',
        'blood_group',
        'house',
        'religion',
        'category',
        'primary_contact',
        'email',
        'caste',
        'mother_tongue',
        'languages',
        'siblings',
        'current_address',
        'permanent_address',
        'transport_route',
        'vehicle_number',
        'pickup_point',
        'hostel',
        'room_no',
        'photo',
        'medical_condition',
        'allergies',
        'medications',
        'previous_school_name',
        'previous_school_address',
        'bank_name',
        'branch',
        'ifsc',
        'other_information',
    ];

    protected $casts = [
        'languages' => 'array',
        'siblings' => 'array',
        'allergies' => 'array',
        'medications' => 'array',
        'admission_date' => 'date',
        'dob' => 'date',
    ];

    // relations
    public function parents()
    {
        return $this->hasMany(ParentModel::class, 'student_id');
    }

    public function guardians()
    {
        return $this->hasMany(Guardian::class, 'student_id');
    }
}
