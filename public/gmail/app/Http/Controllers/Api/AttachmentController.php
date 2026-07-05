<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attachment;

class AttachmentController extends Controller
{
    public function index()
    {
        $attachments = Attachment::all();
        return response()->json([
            'success' => true,
            'data' => $attachments
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email_id' => 'required|exists:emails,id',
            'filename' => 'required|string',
            'original_name' => 'required|string',
            'mime_type' => 'nullable|string',
            'size' => 'required|integer',
            'path' => 'required|string'
        ]);

        $attachment = Attachment::create($validated);
        return response()->json([
            'success' => true,
            'data' => $attachment
        ], 201);
    }

    public function show($id)
    {
        $attachment = Attachment::find($id);
        if (!$attachment) {
            return response()->json([
                'success' => false,
                'message' => 'Attachment not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $attachment
        ]);
    }

    public function update(Request $request, $id)
    {
        $attachment = Attachment::find($id);
        if (!$attachment) {
            return response()->json([
                'success' => false,
                'message' => 'Attachment not found'
            ], 404);
        }

        $validated = $request->validate([
            'email_id' => 'exists:emails,id',
            'filename' => 'string',
            'original_name' => 'string',
            'mime_type' => 'nullable|string',
            'size' => 'integer',
            'path' => 'string'
        ]);

        $attachment->update($validated);
        return response()->json([
            'success' => true,
            'data' => $attachment
        ]);
    }

    public function destroy($id)
    {
        $attachment = Attachment::find($id);
        if (!$attachment) {
            return response()->json([
                'success' => false,
                'message' => 'Attachment not found'
            ], 404);
        }

        $attachment->delete();
        return response()->json([
            'success' => true,
            'message' => 'Attachment deleted successfully'
        ]);
    }
}
