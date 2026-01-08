<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $message = ContactMessage::create($validated);

        try {
        Mail::to('admin@ehb.be')->send(new ContactMessageMail($message));
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send contact message email: ' . $e->getMessage());
        }

        return redirect()->route('contact.index')
            ->with('success', 'Thank you! Your message has been sent.');
    }
}
