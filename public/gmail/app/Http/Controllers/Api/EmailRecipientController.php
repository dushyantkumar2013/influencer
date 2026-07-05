<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmailRecipient;

class EmailRecipientController extends Controller
{
    public function index()
    {
        $recipients = EmailRecipient::all();
        return response()->json([
            'success' => true,
            'data' => $recipients
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email_id' => 'required|exists:emails,id',
            'recipient_email' => 'required|email',
            'recipient_name' => 'nullable|string',
            'type' => 'in:to,cc,bcc',
            'is_read' => 'boolean'
        ]);

        $recipient = EmailRecipient::create($validated);
        return response()->json([
            'success' => true,
            'data' => $recipient
        ], 201);
    }

    public function show($id)
    {
        $recipient = EmailRecipient::find($id);
        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Email recipient not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $recipient
        ]);
    }

    public function update(Request $request, $id)
    {
        $recipient = EmailRecipient::find($id);
        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Email recipient not found'
            ], 404);
        }

        $validated = $request->validate([
            'email_id' => 'exists:emails,id',
            'recipient_email' => 'email',
            'recipient_name' => 'nullable|string',
            'type' => 'in:to,cc,bcc',
            'is_read' => 'boolean'
        ]);

        $recipient->update($validated);
        return response()->json([
            'success' => true,
            'data' => $recipient
        ]);
    }

    public function destroy($id)
    {
        $recipient = EmailRecipient::find($id);
        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Email recipient not found'
            ], 404);
        }

        $recipient->delete();
        return response()->json([
            'success' => true,
            'message' => 'Email recipient deleted successfully'
        ]);
    }
}
