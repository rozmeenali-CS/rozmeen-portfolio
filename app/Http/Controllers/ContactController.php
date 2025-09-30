<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
{
    return view('contact');
}

public function send(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'subject' => 'required',
        'message' => 'required',
    ]);

    Mail::send([], [], function ($message) use ($validated) {
        $message->to('rozmeenali413@gmail.com')  // your Gmail
                ->subject($validated['subject'])
                ->setBody(
                    "Name: {$validated['name']}\nEmail: {$validated['email']}\n\nMessage:\n{$validated['message']}",
                    'text/plain'
                );
    });

    return back()->with('success', 'Your message has been sent!');
}
}
