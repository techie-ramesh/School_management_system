<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    // Show all teachers
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers', compact('teachers'));
    }

    // Show create form
    public function create()
    {
        return view('teachers.create');
    }

    // Store teacher
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:teachers,email',
            'password' => 'required|string|min:6|confirmed',
            'resume' => 'nullable|file|mimes:pdf,doc,docx',
            'joining_letter' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $data = $request->all();

        // Hash password
        $data['password'] = Hash::make($request->password);

        // Handle file uploads
        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('teachers/resume', 'public');
        }
        if ($request->hasFile('joining_letter')) {
            $data['joining_letter'] = $request->file('joining_letter')->store('teachers/joining', 'public');
        }

        // Save teacher
        Teacher::create($data);

        return redirect()->route('teachers')->with('success', 'Teacher added successfully');
    }

    // Show single teacher
    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.show', compact('teacher'));
    }

    // Show edit form
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    // Update teacher
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:teachers,email,' . $teacher->id,
            'password' => 'nullable|string|min:6|confirmed',
            'resume' => 'nullable|file|mimes:pdf,doc,docx',
            'joining_letter' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $data = $request->all();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // keep old password
        }

        // Handle file uploads
        if ($request->hasFile('resume')) {
            if ($teacher->resume) {
                Storage::disk('public')->delete($teacher->resume);
            }
            $data['resume'] = $request->file('resume')->store('teachers/resume', 'public');
        }
        if ($request->hasFile('joining_letter')) {
            if ($teacher->joining_letter) {
                Storage::disk('public')->delete($teacher->joining_letter);
            }
            $data['joining_letter'] = $request->file('joining_letter')->store('teachers/joining', 'public');
        }

        $teacher->update($data);

        return redirect()->route('teachers')->with('success', 'Teacher updated successfully');
    }

    // Delete teacher
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        // Delete uploaded files
        if ($teacher->resume) Storage::disk('public')->delete($teacher->resume);
        if ($teacher->joining_letter) Storage::disk('public')->delete($teacher->joining_letter);

        $teacher->delete();

        return redirect()->route('teachers')->with('success', 'Teacher deleted successfully');
    }
    
}
