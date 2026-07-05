<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Email;

class EmailController extends Controller
{
    public function index()
    {
        $emails = Email::with(['recipients', 'attachments'])->get();
        return response()->json([
            'success' => true,
            'data' => $emails
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'sender_id' => 'required|exists:users,id',
            'subject' => 'required|string',
            'body' => 'nullable|string',
            'message_id' => 'required|string|unique:emails',
            'thread_id' => 'nullable|string',
            'status' => 'in:draft,sent,received',
            'is_starred' => 'boolean',
            'is_read' => 'boolean',
            'folder' => 'in:inbox,sent,drafts,trash'
        ]);

        $email = Email::create($validated);
        return response()->json([
            'success' => true,
            'data' => $email
        ], 201);
    }

    public function show($id)
    {
        $email = Email::with(['recipients', 'attachments', 'sender'])->find($id);
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $email
        ]);
    }

    public function update(Request $request, $id)
    {
        $email = Email::find($id);
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found'
            ], 404);
        }

        $validated = $request->validate([
            'subject' => 'string',
            'body' => 'nullable|string',
            'status' => 'in:draft,sent,received',
            'is_starred' => 'boolean',
            'is_read' => 'boolean',
            'folder' => 'in:inbox,sent,drafts,trash'
        ]);

        $email->update($validated);
        return response()->json([
            'success' => true,
            'data' => $email
        ]);
    }

    public function destroy($id)
    {
        $email = Email::find($id);
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found'
            ], 404);
        }

        $email->delete();
        return response()->json([
            'success' => true,
            'message' => 'Email deleted successfully'
        ]);
    }

    public function toggleStar($id)
    {
        $email = Email::find($id);
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found'
            ], 404);
        }

        $email->is_starred = !$email->is_starred;
        $email->save();

        return response()->json([
            'success' => true,
            'data' => $email
        ]);
    }
}
