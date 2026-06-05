<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Show all messages
     */
    public function index()
    {
        $messages = Message::all();

        return view('admin.projects.messages.index', compact('messages'));
    }

    public function store(Request $request)
{
   

    Message::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Your message has been sent successfully!');
}

    /**
     * Show single message
     */
    public function show($id)
    {
        $message = Message::findOrFail($id);

        

        return view('admin.projects.messages.show', compact('message'));
    }

    /**
     * Delete message
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Message deleted successfully');
    }
}