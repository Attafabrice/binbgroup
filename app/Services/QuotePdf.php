<?php

namespace App\Services;

use App\Enums\DocumentOrigin;
use App\Enums\DocumentType;
use App\Models\{Document, Quote};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class QuotePdf
{
    public function render(Quote $q, bool $draft = false){
        $q->loadMissing(['client', 'service', 'items']);
        $logoFile = public_path(config('company.logo'));

        return Pdf::loadView('pdf.quote', [
            'q'       => $q,
            'company' => config('company'),
            'draft'   => $draft,
            'logo'    => is_file($logoFile) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoFile)) : null,
        ])->setPaper('a4');
    }

    /** Génère et enregistre le PDF d'un devis envoyé (visible par le client). */
    public function store(Quote $q): Document{
        $content = $this->render($q)->output();
        $path = 'quotes/'.$q->reference.'.pdf';
        Storage::disk('local')->put($path, $content);

        return $q->documents()->updateOrCreate(
            ['type' => DocumentType::Devis->value],
            [
                'origin' => DocumentOrigin::Staff, 'title' => 'Devis '.$q->reference,
                'disk' => 'local', 'file_path' => $path, 'original_name' => $q->reference.'.pdf',
                'mime_type' => 'application/pdf', 'size' => strlen($content), 'checksum' => hash('sha256', $content),
                'is_visible_to_client' => true, 'uploaded_by' => auth()->id(),
            ]
        );
    }

    public function download(Quote $q){
        if (! $q->isLocked()) { // brouillon : aperçu filigrané, rien n'est enregistré
            return $this->render($q, true)->stream($q->reference.'-brouillon.pdf');
        }

        $doc = $q->documents()->where('type', DocumentType::Devis->value)->latest()->first();
        if (! $doc || ! Storage::disk($doc->disk)->exists($doc->file_path)) {
            $doc = $this->store($q); // anciens devis envoyés avant cette fonction
        }

        return Storage::disk($doc->disk)->download($doc->file_path, $q->reference.'.pdf');
    }
}