<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Message::create($request->only(['name', 'email', 'message']));

        return redirect()->route('home')->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
