<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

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
        $document = Document::findOrFail($id);
        return view('documents.editor', compact('document'));
    }

    public function shared($token)
    {
        $document = Document::where('share_token', $token)->firstOrFail();
        return view('documents.editor', compact('document'));
    }

    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);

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

    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        return redirect()->route('dashboard');
    }
}