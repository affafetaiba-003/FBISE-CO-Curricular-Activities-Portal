<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        return view('admin.contact-messages', ['messages' => ContactMessage::latest()->paginate(25)]);
    }

    public function read(ContactMessage $message)
    {
        $message->update(['read_at' => now()]);

        return back();
    }
}
