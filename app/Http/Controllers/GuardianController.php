<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function index()
    {
        $guardians = Guardian::with('student')->paginate(20);
        $students = Student::all();
        return view('guardians', compact('guardians', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'relation'   => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'nullable|email|max:255',
            'student_id' => 'nullable|exists:students,id',
            'occupation' => 'nullable|string|max:255',
            'address'    => 'nullable|string|max:1000',
            'photo'      => 'required|image|mimes:jpg,jpeg,png,svg|max:4096', // required
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('guardians', 'public');
        }

        Guardian::create($validated);

        return redirect()->back()->with('success', 'Guardian added successfully!');
    }
}
