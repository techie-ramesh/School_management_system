<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Teacher extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'teacher_id','first_name','last_name','class','subject','gender',
        'primary_contact','email','blood_group','date_of_joining','father_name',
        'mother_name','dob','marital_status','languages','qualification',
        'work_experience','previous_school','previous_school_address',
        'previous_school_phone','address','permanent_address','pan_number','status',
        'epf_no','basic_salary','contract_type','work_shift','work_location','date_of_leaving',
        'medical_leaves','casual_leaves','maternity_leaves','sick_leaves',
        'account_name','account_number','bank_name','ifsc_code','branch_name',
        'route','vehicle_number','pickup_point','hostel','room_no',
        'facebook','instagram','linkedin','youtube','twitter',
        'resume','joining_letter','password'
    ];

    protected $hidden = ['password'];
}
