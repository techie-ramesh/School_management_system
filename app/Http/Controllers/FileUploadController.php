<?php
// app/Http/Controllers/FileUploadController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'fileToUpload' => 'required|file|max:10240', // max 10 MB
        ]);

        // Store the file in 'storage/app/public/uploads' and get its path
        if ($request->file('fileToUpload')) {
            $path = $request->file('fileToUpload')->store('uploads', 'public');
            
            return back()->with('success', 'File uploaded successfully: ' . basename($path));
        }

        return back()->with('error', 'No file selected.');
    }
}
