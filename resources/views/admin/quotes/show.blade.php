@extends('layouts.admin')

@section('title', 'Devis '.$q->reference)
@section('nav') @include('admin._nav') @endsection

@section('content')
@php
    use App\Enums\QuoteStatus as S;
    $draft = ! $q->isLocked();
@endphp

<div style="max-width: 1000px; margin: 0 auto;">

    {{-- ========================================== --}}
    {{-- En-tête du devis                          --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="actions" style="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="margin-bottom: 0.5rem;">
                    <x-status-badge :status="$q->status" />
                </div>
                <h2 style="margin: 0 0 0.25rem; font-size: 1.3rem; color: var(--c-text);">
                    {{ $q->client?->display_name }}
                </h2>
                <p class="muted" style="margin: 0; font-size: 0.9rem;">
                    <i class="fas fa-concierge-bell" style="margin-right: 0.35rem;"></i>
                    {{ $q->service?->name }}
                    @if ($q->quoteRequest)
                        · <a href="{{ route('admin.quote-requests.show', $q->quoteRequest) }}" style="color: var(--c-primary); text-decoration: none;">Demande {{ $q->quoteRequest->reference }}</a>
                    @endif
                </p>
            </div>

            <div class="actions" style="gap: 0.75rem;">
                <a class="btn btn-primary" href="{{ route('admin.quotes.pdf', $q) }}" target="_blank">
                    <i class="fas fa-file-pdf" style="margin-right: 0.35rem;"></i> {{ $draft ? 'Aperçu PDF' : 'Télécharger le PDF' }}
                </a>
                <a class="btn btn-ghost" href="{{ route('admin.quotes.index') }}">
                    <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
                </a>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Informations                              --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text);">
            <i class="fas fa-info-circle" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Informations
        </h3>

        @if ($draft)
            @can('update', $q)
            <form method="POST" action="{{ route('admin.quotes.update', $q) }}">
                @csrf
                @method('PUT')
                <div class="grid-2">
                    <div class="form-group">
                        <label>Objet</label>
                        <input type="text" name="title" value="{{ old('title', $q->title) }}" required>
                        @error('title') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Valable jusqu'au</label>
                        <input type="date" name="valid_until" value="{{ old('valid_until', $q->valid_until?->format('Y-m-d')) }}" required>
                        @error('valid_until') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>TVA (%)</label>
                        <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', $q->tax_rate) }}" required>
                        @error('tax_rate') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" rows="2">{{ old('notes', $q->notes) }}</textarea>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
                </button>
            </form>
            @endcan
        @else
            <div style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius);">
                <p style="margin: 0 0 0.5rem; font-size: 1.1rem; font-weight: 600; color: var(--c-text);">{{ $q->title }}</p>
                <p class="muted" style="margin: 0 0 0.75rem; font-size: 0.9rem;">
                    <i class="far fa-calendar-alt" style="margin-right: 0.35rem;"></i>
                    Valable jusqu'au {{ $q->valid_until?->format('d/m/Y') }} ·
                    <i class="fas fa-paper-plane" style="margin-left: 0.5rem; margin-right: 0.35rem;"></i>
                    Envoyé le {{ $q->sent_at?->format('d/m/Y H:i') }}
                </p>
                @if ($q->notes)
                    <p style="margin: 0; white-space: pre-line;">{{ $q->notes }}</p>
                @endif
            </div>
        @endif
    </div>

    {{-- ========================================== --}}
    {{-- Lignes du devis                           --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
                <i class="fas fa-list-alt" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Lignes
            </h3>
        </div>

        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Désignation</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Qté</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Prix unitaire</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Total</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($q->items as $i)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 500;">{{ $i->designation }}</td>
                        <td style="padding: 1rem; text-align: right;">{{ rtrim(rtrim($i->quantity, '0'), '.') }} {{ $i->unit }}</td>
                        <td style="padding: 1rem; text-align: right; color: var(--c-muted);">{{ \App\Models\Quote::money($i->unit_price) }}</td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600;">{{ \App\Models\Quote::money($i->total) }}</td>
                        <td style="padding: 1rem; text-align: right; width: 50px;">
                            @if ($draft) @can('update', $q)
                                <form method="POST" action="{{ route('admin.quotes.items.destroy', [$q, $i]) }}" onsubmit="return confirm('Supprimer cette ligne ?')" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost" type="submit" style="color: var(--c-danger); border-color: var(--c-danger); padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1;">×</button>
                                </form>
                            @endcan @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 2rem 1rem; text-align: center; color: var(--c-muted);">Aucune ligne.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 1.25rem; background: var(--c-bg); text-align: right; border-top: 1px solid var(--c-border);">
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">Sous-total HT : <strong style="color: var(--c-text);">{{ \App\Models\Quote::money($q->subtotal) }}</strong></p>
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">TVA ({{ rtrim(rtrim($q->tax_rate, '0'), '.') }} %) : <strong style="color: var(--c-text);">{{ \App\Models\Quote::money($q->tax_amount) }}</strong></p>
            <p style="margin: 0; font-size: 1.2rem; color: var(--c-text);">Total TTC : <strong style="color: var(--c-primary);">{{ \App\Models\Quote::money($q->total) }}</strong></p>
        </div>
    </div>

    {{-- Formulaire d'ajout de ligne (si brouillon) --}}
    @if ($draft) @can('update', $q)
    <div class="card" style="margin-bottom: 1.5rem; background: #f8fafc;">
        <h3 style="margin-bottom: 1rem; font-size: 1rem; color: var(--c-text);">Ajouter une ligne</h3>
        <form method="POST" action="{{ route('admin.quotes.items.store', $q) }}" class="inline-form">
            @csrf
            <input type="text" name="designation" placeholder="Désignation" value="{{ old('designation') }}" required style="flex: 2; min-width: 200px;">
            <input type="number" step="0.01" name="quantity" placeholder="Qté" value="{{ old('quantity', 1) }}" required style="width: 90px;">
            <input type="text" name="unit" placeholder="Unité (m², forfait...)" value="{{ old('unit') }}" style="width: 150px;">
            <input type="number" name="unit_price" placeholder="Prix unitaire" value="{{ old('unit_price') }}" required style="width: 140px;">
            <button class="btn btn-primary" type="submit">Ajouter</button>
        </form>
        @foreach (['designation', 'quantity', 'unit', 'unit_price'] as $f)
            @error($f) <p class="error" style="margin-top: 0.5rem;">{{ $message }}</p> @enderror
        @endforeach
    </div>
    @endcan @endif

    {{-- ========================================== --}}
    {{-- Statut : Accepté                          --}}
    {{-- ========================================== --}}
    @if ($q->status === S::Accepte)
    <div class="card" style="margin-bottom: 1.5rem; border-left: 4px solid var(--c-success); background: #f0fdf4;">
        <h3 style="margin-bottom: 0.75rem; font-size: 1.1rem; color: #166534;">
            <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Acceptation
        </h3>
        <p style="margin: 0 0 0.5rem; color: #166534; font-weight: 500;">
            Le {{ $q->accepted_at?->format('d/m/Y H:i') }}
            @if ($q->accepted_by)
                par {{ $q->acceptedBy?->name }} (hors ligne : {{ $q->acceptance_channel }})
            @else
                par le client (portail)
            @endif
        </p>
        @if ($q->acceptance_note)
            <p class="muted" style="margin: 0 0 0.5rem;">{{ $q->acceptance_note }}</p>
        @endif
        @if ($q->acceptance_proof)
            <p style="margin: 0 0 0.5rem;">
                <a class="btn btn-ghost" href="{{ route('admin.quotes.proof', $q) }}">
                    <i class="fas fa-paperclip" style="margin-right: 0.35rem;"></i> Télécharger le justificatif
                </a>
            </p>
        @endif
        @if ($q->project)
            <p style="margin: 0;">
                Projet : <a href="{{ route('admin.projects.show', $q->project) }}" style="color: #166534; font-weight: 600; text-decoration: none;">{{ $q->project->reference }}</a>
            </p>
        @endif
    </div>
    @endif

    {{-- ========================================== --}}
    {{-- Statut : Refusé                           --}}
    {{-- ========================================== --}}
    @if ($q->status === S::Refuse)
    <div class="card" style="margin-bottom: 1.5rem; border-left: 4px solid var(--c-danger); background: #fef2f2;">
        <h3 style="margin-bottom: 0.75rem; font-size: 1.1rem; color: #991b1b;">
            <i class="fas fa-times-circle" style="margin-right: 0.5rem;"></i> Refus
        </h3>
        <p style="margin: 0 0 0.5rem; color: #991b1b; font-weight: 500;">
            Le {{ $q->refused_at?->format('d/m/Y H:i') }}
        </p>
        @if ($q->refusal_reason)
            <p class="muted" style="margin: 0;">{{ $q->refusal_reason }}</p>
        @endif
    </div>
    @endif

    {{-- ========================================== --}}
    {{-- Actions (Envoi / Acceptation hors ligne)  --}}
    {{-- ========================================== --}}
    @if ($draft)
        @can('send', $q)
        <div class="card" style="background: #eff6ff; border: 1px solid #bfdbfe;">
            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem; color: #1e40af;">
                <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i> Envoi
            </h3>
            <p class="muted" style="margin-bottom: 1rem; font-size: 0.9rem; color: #1e40af;">
                L'envoi fige le devis et prévient le client par email. Il ne sera plus modifiable.
            </p>
            <form method="POST" action="{{ route('admin.quotes.send', $q) }}">
                @csrf
                <button class="btn btn-primary" type="submit" onclick="return confirm('Envoyer ce devis ? Il ne sera plus modifiable.')">
                    <i class="fas fa-check" style="margin-right: 0.35rem;"></i> Envoyer au client
                </button>
            </form>
        </div>
        @endcan
    @elseif ($q->status === S::Envoye && ! $q->isExpired())
        @can('acceptOffline', $q)
        <div class="card" style="background: #fefce8; border: 1px solid #fef08a;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: #854d0e;">
                <i class="fas fa-handshake" style="margin-right: 0.5rem;"></i> Enregistrer une acceptation hors ligne
            </h3>
            <form method="POST" action="{{ route('admin.quotes.accept-offline', $q) }}" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label>Canal</label>
                        <select name="channel" required>
                            <option value="phone">Téléphone</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="paper">Papier signé</option>
                            <option value="email">Email</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Justificatif (facultatif)</label>
                        <input type="file" name="proof">
                    </div>
                </div>
                <div class="form-group">
                    <label>Précisions (date, interlocuteur)</label>
                    <textarea name="note" rows="2" required>{{ old('note') }}</textarea>
                    @error('note') <p class="error">{{ $message }}</p> @enderror
                </div>
                <button class="btn btn-primary" type="submit" onclick="return confirm('Enregistrer l\'acceptation et créer le projet ?')">
                    <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
                </button>
            </form>
        </div>
        @endcan
    @endif

</div>
@endsection