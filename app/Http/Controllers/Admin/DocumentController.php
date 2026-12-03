<?php

namespace App\Http\Controllers\Admin;

use App\Enums\{DocumentOrigin, DocumentType};
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDocumentRequest;
use App\Models\{Document, Project};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request){
        
        $this->authorize('viewAny', Document::class);

        $docs = Document::with('documentable', 'client')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', '%'.$request->q.'%')->orWhere('original_name', 'like', '%'.$request->q.'%')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->query('visible') === '1', fn ($q) => $q->where('is_visible_to_client', true))
            ->when($request->query('visible') === '0', fn ($q) => $q->where('is_visible_to_client', false))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.documents.index', ['docs' => $docs, 'types' => DocumentType::cases()]);
    }

    public function store(StoreDocumentRequest $request, Project $project){
        $this->authorize('create', Document::class);

        $file = $request->file('file');
        $original = $file->getClientOriginalName();
        $mime = $file->getMimeType() ?: 'application/octet-stream'; // détecté côté serveur
        $size = $file->getSize();
        $hash = hash_file('sha256', $file->getRealPath());
        $path = $file->storeAs("documents/{$project->id}", Str::uuid().'.'.$file->extension(), 'local');

        $project->documents()->create([ // client_id rempli par le modèle
            'origin' => DocumentOrigin::Staff,
            'type' => $request->type,
            'title' => $request->title,
            'disk' => 'local',
            'file_path' => $path,
            'original_name' => $original,
            'mime_type' => $mime,
            'size' => $size,
            'checksum' => $hash,
            'is_visible_to_client' => $request->boolean('is_visible_to_client'),
            'uploaded_by' => auth()->id(),
        ]);
        return back()->with('success', 'Document ajouté.');
    }

    public function update(Request $request, Document $document){

        $this->authorize('update', $document);
        abort_if($document->type === DocumentType::Devis, 403); // généré par le système

        $d = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type'  => ['required', Rule::in(StoreDocumentRequest::allowedTypes())],
        ]);
        $visible = $request->boolean('is_visible_to_client');

        $document->update($d + [
            'is_visible_to_client' => $visible,
            'visible_at' => $visible ? ($document->visible_at ?? now()) : null,
        ]);
        return back()->with('success', 'Document mis à jour.');
    }

    public function destroy(Document $document){
        $this->authorize('delete', $document);
        abort_if($document->type === DocumentType::Devis, 403);

        $document->delete(); // suppression logique : le fichier reste sur le disque pour l'audit
        return back()->with('success', 'Document supprimé.');
    }
}