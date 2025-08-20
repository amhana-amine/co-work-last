<?php

namespace App\Http\Controllers;



class ChatController extends Controller
{

    /**
     * Display the chat interface - redirect to Chatify
     */
    public function index()
    {
        return redirect()->route('chatify');
    }
}
