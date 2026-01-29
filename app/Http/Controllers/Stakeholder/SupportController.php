<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    /**
     * Get or create active conversation for current stakeholder
     */
    public function index()
    {
        $conversation = SupportConversation::where('user_id', Auth::id())
            ->where('status', 'open')
            ->with(['messages.sender'])
            ->first();

        return response()->json([
            'conversation' => $conversation
        ]);
    }

    /**
     * Send message
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $conversation = SupportConversation::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();

        $isNewConversation = false;

        if (!$conversation) {
            $isNewConversation = true;
            
            // Create conversation without assigning admin immediately (Pull model)
            $conversation = SupportConversation::create([
                'user_id' => Auth::id(),
                'status' => 'open',
                'admin_id' => null,
            ]);
        }

        $message = SupportMessage::create([
            'support_conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'content' => $request->content,
        ]);

        // Auto-reply if new conversation
        if ($isNewConversation) {
            SupportMessage::create([
                'support_conversation_id' => $conversation->id,
                'sender_id' => null, // System message
                'content' => 'Mohon tunggu admin, pesan Anda telah masuk antrian.',
                'is_read' => false,
            ]);
        }

        return response()->json([
            'message' => $message->load('sender'),
            'status' => 'success'
        ]);
    }
}
