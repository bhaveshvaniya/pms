<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function index(Project $project)
    {
        $documents = $project->documents()
            ->with('uploader')
            ->orderByDesc('created_at')
            ->paginate(20);

        $categories = [
            'general' => $project->documents()->where('category', 'general')->count(),
            'contract' => $project->documents()->where('category', 'contract')->count(),
            'invoice' => $project->documents()->where('category', 'invoice')->count(),
            'report' => $project->documents()->where('category', 'report')->count(),
            'design' => $project->documents()->where('category', 'design')->count(),
            'other' => $project->documents()->where('category', 'other')->count(),
        ];

        return view('documents.index', compact('project', 'documents', 'categories'));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:general,contract,invoice,report,design,other',
            'file' => 'required|file|max:51200', // 50MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('documents/' . $project->id, 'public');

        Document::create([
            'project_id' => $project->id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'category' => $request->category,
            'uploaded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    public function download(Project $project, Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(Project $project, Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted!');
    }
}
