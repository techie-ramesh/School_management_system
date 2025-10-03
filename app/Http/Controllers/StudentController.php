<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['parents', 'guardians'])->paginate(20);
        return view('students', compact('students'));
    }

    public function create()
    {
        return view('students.create'); // your add-student blade
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year' => 'nullable|string|max:50',
            'admission_number' => 'nullable|unique:students,admission_number',
            'admission_date' => 'nullable|date',
            'roll_number' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'class' => 'nullable|string|max:50',
            'section' => 'nullable|string|max:10',
            'gender' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'primary_contact' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'mother_tongue' => 'nullable|string|max:100',
            'languages' => 'nullable|array',
            'siblings' => 'nullable|array',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:4096',
            // add other fields as needed...
        ]);

        // handle file
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        // ensure JSON-able fields are arrays (Student model will cast)
        if (!empty($validated['languages']) && !is_array($validated['languages'])) {
            $validated['languages'] = explode(',', $validated['languages']);
        }

        if (!empty($validated['siblings'])) {
            // assume 'siblings' array is passed from the front-end as array of arrays
            $validated['siblings'] = $validated['siblings'];
        }

        Student::create($validated);

        return redirect()->route('students')->with('success', 'Student created.');
    }

    public function show(Student $student)
    {
        $student->load(['parents', 'guardians']);
        return view('students.show', compact('student'));
    }

    // add edit, update, destroy as needed
}
