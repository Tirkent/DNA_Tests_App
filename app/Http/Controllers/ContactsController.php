<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactsController extends Controller
{
    public function submit(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        Mail::to('hikaryplay123@gmail.com')->send(new ContactMail($validated));

        return back()->with('success', 'Благодарим че ни писахте!');
    }
}
