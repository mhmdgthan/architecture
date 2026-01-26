<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactSettingsController extends Controller
{
    public function index()
    {
        $contact = Contact::getSettings();
        return view('admin.contact-settings.index', compact('contact'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'section_title' => 'required|string|max:255',
            'section_description' => 'required|string',
            'contact_title' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'response_time' => 'required|string|max:255'
        ]);

        $contact = Contact::first();
        if ($contact) {
            $contact->update($request->all());
        } else {
            Contact::create($request->all());
        }

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact settings updated successfully!');
    }
}