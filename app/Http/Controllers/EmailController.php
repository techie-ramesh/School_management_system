<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;

class EmailController extends Controller
{
    public function inbox()
    {
        $emails = Email::orderBy('created_at', 'desc')->get();
        return view('emails.inbox', compact('emails'));
    }

    public function toggleStar(Email $email)
    {
        $email->is_starred = !$email->is_starred;
        $email->save();
        return response()->json(['status' => 'success', 'is_starred' => $email->is_starred]);
    }
}
