<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index(){
        $client = auth()->user()->client ?? abort(403, 'Aucune fiche client rattachée à ce compte.');

        $docs = Document::with('documentable')
            ->where('client_id', $client->id)
            ->where('is_visible_to_client', true)
            ->latest()->paginate(15);
        return view('client.documents.index', compact('docs'));
    }
}