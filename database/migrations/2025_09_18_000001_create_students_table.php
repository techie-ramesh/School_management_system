<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year')->nullable();
            $table->string('admission_number')->unique()->nullable();
            $table->date('admission_date')->nullable();
            $table->string('roll_number')->nullable();
            $table->string('status')->nullable(); // Active / Inactive
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('class')->nullable();
            $table->string('section')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('house')->nullable();
            $table->string('religion')->nullable();
            $table->string('category')->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('email')->nullable();
            $table->string('caste')->nullable();
            $table->string('mother_tongue')->nullable();
            $table->json('languages')->nullable();   // array of languages
            $table->json('siblings')->nullable();    // array of sibling objects
            $table->string('current_address')->nullable();
            $table->string('permanent_address')->nullable();

            // Transport
            $table->string('transport_route')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('pickup_point')->nullable();

            // Hostel
            $table->string('hostel')->nullable();
            $table->string('room_no')->nullable();

            // Documents / medical
            $table->string('photo')->nullable();
            $table->string('medical_condition')->nullable();
            $table->json('allergies')->nullable();   // array
            $table->json('medications')->nullable(); // array

            // previous school
            $table->string('previous_school_name')->nullable();
            $table->string('previous_school_address')->nullable();

            // other details
            $table->string('bank_name')->nullable();
            $table->string('branch')->nullable();
            $table->string('ifsc')->nullable();
            $table->text('other_information')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
