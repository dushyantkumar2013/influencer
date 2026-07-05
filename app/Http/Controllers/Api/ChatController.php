<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Get all conversations for the authenticated user/vendor.
     */
    public function getConversations(Request $request)
    {
        $guard = $this->getActiveGuard();
        if (!$guard) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $authUser = Auth::guard($guard)->user();
        
        if ($guard === 'vendor_sanctum') {
            $conversations = Conversation::with(['user:id,name,profile_photo', 'campaign:id,title'])
                ->where('vendor_id', $authUser->id)
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {
            $conversations = Conversation::with(['vendor:id,company_name,name,profile_photo', 'campaign:id,title'])
                ->where('user_id', $authUser->id)
                ->orderBy('updated_at', 'desc')
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $conversations
        ]);
    }

    /**
     * Get messages in a specific conversation.
     */
    public function getMessages(Request $request, $conversationId)
    {
        $guard = $this->getActiveGuard();
        if (!$guard) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $authUser = Auth::guard($guard)->user();

        $conversation = Conversation::findOrFail($conversationId);

        // Security check
        if ($guard === 'vendor_sanctum' && $conversation->vendor_id !== $authUser->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        if ($guard === 'sanctum' && $conversation->user_id !== $authUser->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $messages = Message::where('conversation_id', $conversationId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', '!=', get_class($authUser))
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Send a message in an existing conversation or create a new one.
     */
    public function sendMessage(Request $request)
    {
        $guard = $this->getActiveGuard();
        if (!$guard) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $authUser = Auth::guard($guard)->user();

        $request->validate([
            'content' => 'required|string',
            'conversation_id' => 'nullable|exists:conversations,id',
            'vendor_id' => 'required_if:conversation_id,null|exists:vendors,id',
            'user_id' => 'required_if:conversation_id,null|exists:users,id',
            'campaign_id' => 'nullable|exists:campaigns,id',
        ]);

        $conversationId = $request->conversation_id;

        if (!$conversationId) {
            // Find or create conversation
            $conversation = Conversation::firstOrCreate([
                'vendor_id' => $request->vendor_id,
                'user_id' => $request->user_id,
                'campaign_id' => $request->campaign_id,
            ]);
            $conversationId = $conversation->id;
        } else {
            $conversation = Conversation::findOrFail($conversationId);
            // Security check
            if ($guard === 'vendor_sanctum' && $conversation->vendor_id !== $authUser->id) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }
            if ($guard === 'sanctum' && $conversation->user_id !== $authUser->id) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }
        }

        $message = Message::create([
            'conversation_id' => $conversationId,
            'sender_type' => get_class($authUser),
            'sender_id' => $authUser->id,
            'content' => $request->content,
        ]);

        $conversation->touch(); // Update conversation's updated_at

        return response()->json([
            'success' => true,
            'message' => 'Message sent',
            'data' => $message
        ], 201);
    }

    private function getActiveGuard()
    {
        if (Auth::guard('vendor_sanctum')->check()) {
            return 'vendor_sanctum';
        }
        if (Auth::guard('sanctum')->check()) {
            return 'sanctum';
        }
        return null;
    }
}
