<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\Student;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    /**
     * Display a listing of parents with their associated students.
     */
    public function index()
    {
        // Eager load students for performance
        $parents = ParentModel::with('student')->paginate(20);
        $students = Student::all();

        return view('parents', compact('parents', 'students'));
    }

    /**
     * Store a newly created parent in the database.
     */
    public function store(Request $request)
    {
        // Validate incoming request data
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'nullable|email|max:255',
            'student_id' => 'nullable|exists:students,id',
            'occupation' => 'nullable|string|max:255',
            'photo'      => 'required|image|mimes:jpg,jpeg,png,svg|max:4096',
        ]);

        // Handle file upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('parents', 'public');
        }

        // Create parent record
        ParentModel::create($validated);

        return redirect()->back()->with('success', 'Parent added successfully!');
    }

    /**
     * Add additional methods for edit, update, and delete as needed.
     */
    
}
