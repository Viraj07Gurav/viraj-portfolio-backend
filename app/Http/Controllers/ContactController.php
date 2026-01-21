<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    //
     public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'subject' => 'nullable|string',
            'message' => 'required|string',
        ]);

        // Send email to your Gmail
        Mail::to('viraj07gurav@gmail.com')->send(new ContactFormMail($validated));

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully'
        ], 200);
    }
}
