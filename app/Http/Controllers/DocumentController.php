<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\DocumentHistory;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Auth::user()->documents()->latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function store()
    {
        $document = Document::create([
            'title' => 'Untitled Document',
            'content' => '',
            'user_id' => Auth::id()
        ]);

        return redirect('/documents/' . $document->id);
    }

    public function show($id)
{
    $document = Document::with('collaborators')->findOrFail($id);

    return view('documents.editor', compact('document'));
}

    public function shared($token)
{
    $document = Document::with('collaborators')
        ->where('share_token', $token)
        ->firstOrFail();

    if (auth()->check()) {
        $document->collaborators()->syncWithoutDetaching([
            auth()->id()
        ]);
    }

    return view('documents.editor', compact('document'));
}

    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        if ($document->content !== $request->content) {
    DocumentHistory::create([
        'document_id' => $document->id,
        'content' => $request->content
    ]);
}

        $document->update([
            'content' => $request->content
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function updateTitle(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $document->update([
            'title' => $request->title
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function history($id)
    {
        $document = Document::findOrFail($id);
        $histories = $document->histories()->latest()->get();

        return response()->json($histories);
    }

    public function restoreHistory($historyId)
{
    $history = DocumentHistory::findOrFail($historyId);
    $document = Document::findOrFail($history->document_id);

    $document->update([
        'content' => $history->content
    ]);

    return response()->json([
        'success' => true,
        'content' => $history->content
    ]);
}

    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        return redirect()->route('dashboard');
    }

    public function addCollaborator(Request $request, $id)
{
    $document = Document::findOrFail($id);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found'
        ]);
    }

    $document->collaborators()->syncWithoutDetaching([$user->id]);

    return response()->json([
        'success' => true,
        'user' => $user
    ]);
}
}