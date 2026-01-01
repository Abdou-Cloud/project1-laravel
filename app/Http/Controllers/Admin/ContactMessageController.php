<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();

        return view('admin.contact.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('admin.contact.show', compact('contactMessage'));
    }

    public function reply(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string'],
        ]);

        $contactMessage->update([
            'admin_reply' => $validated['admin_reply'],
            'replied_at' => now(),
            'status' => 'replied',
        ]);

        Mail::to($contactMessage->email)->send(new ContactReplyMail($contactMessage, $validated['admin_reply']));

        return redirect()->route('admin.contact-messages.show', $contactMessage)
            ->with('success', 'Reply sent successfully.');
    }
}
