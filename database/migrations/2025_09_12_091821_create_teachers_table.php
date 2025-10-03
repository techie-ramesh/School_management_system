<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            // $table->id();
            $table->string('teacher_id')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('class')->nullable();
            $table->string('subject')->nullable();
            $table->string('gender')->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('email')->nullable();
            $table->string('blood_group')->nullable();
            $table->date('date_of_joining')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('languages')->nullable();
            $table->string('qualification')->nullable();
            $table->string('work_experience')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_school_address')->nullable();
            $table->string('previous_school_phone')->nullable();
            $table->text('address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('status')->nullable();

            // Payroll
            $table->string('epf_no')->nullable();
            $table->string('basic_salary')->nullable();
            $table->string('contract_type')->nullable();
            $table->string('work_shift')->nullable();
            $table->string('work_location')->nullable();
            $table->date('date_of_leaving')->nullable();

            // Leaves
            $table->integer('medical_leaves')->nullable();
            $table->integer('casual_leaves')->nullable();
            $table->integer('maternity_leaves')->nullable();
            $table->integer('sick_leaves')->nullable();

            // Bank
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('branch_name')->nullable();

            // Transport
            $table->string('route')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('pickup_point')->nullable();

            // Hostel
            $table->string('hostel')->nullable();
            $table->string('room_no')->nullable();

            // Social
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('twitter')->nullable();

            // Documents
            $table->string('resume')->nullable();
            $table->string('joining_letter')->nullable();

            // Password
            $table->string('password');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
