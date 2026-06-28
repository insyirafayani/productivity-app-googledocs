<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index($documentId)
    {
        $document = Document::findOrFail($documentId);

        $comments = $document->comments()
            ->with('user')
            ->latest()
            ->get();

        return response()->json($comments);
    }

    public function store(Request $request, $documentId)
    {
        $request->validate([
            'comment' => 'required|string'
        ]);

        $document = Document::findOrFail($documentId);

        $comment = Comment::create([
            'document_id' => $document->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'comment' => $comment
        ]);
    }
}