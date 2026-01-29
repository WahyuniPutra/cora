<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    /**
     * List all support conversations
     */
    public function index()
    {
        $conversations = SupportConversation::with(['user', 'latestMessage'])
            ->orderBy('status', 'asc') // Open first
            ->latest('updated_at')
            ->paginate(10);

        return view('admin.support.index', compact('conversations'));
    }

    /**
     * Check for unread messages count
     */
    public function checkUnread()
    {
        // Count conversations (not just messages) that have unread messages
        // Prioritizing:
        // 1. Unassigned conversations (status=open, admin_id=null) -> Global notification for all admins
        // 2. Assigned to current admin (status=open, admin_id=Auth::id()) -> My notifications
        
        $unreadConversationsCount = SupportConversation::where('status', 'open')
            ->where(function($query) {
                $query->whereNull('admin_id')
                      ->orWhere('admin_id', Auth::id());
            })
            ->whereHas('messages', function($q) {
                $q->where('is_read', false)
                  ->where('sender_id', '!=', Auth::id()); // Only count messages from stakeholder
            })
            ->count();

        return response()->json(['unread_count' => $unreadConversationsCount]);
    }

    /**
     * Show single conversation and reply
     */
    public function show($id)
    {
        $conversation = SupportConversation::with(['messages.sender', 'user'])
            ->findOrFail($id);
        
        // Mark as read if admin opens it
        $conversation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->update(['is_read' => true]);

        return view('admin.support.show', compact('conversation'));
    }

    /**
     * Reply to conversation
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $conversation = SupportConversation::findOrFail($id);

        // Assign to current admin if not assigned
        if (!$conversation->admin_id) {
            $conversation->update(['admin_id' => Auth::id()]);
        }

        SupportMessage::create([
            'support_conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'content' => $request->content,
        ]);

        $conversation->touch(); // Update updated_at

        return back()->with('success', 'Pesan terkirim.');
    }

    /**
     * Close ticket
     */
    public function close($id)
    {
        $conversation = SupportConversation::findOrFail($id);
        $conversation->update(['status' => 'closed']);
        return back()->with('success', 'Percakapan ditutup.');
    }
}
