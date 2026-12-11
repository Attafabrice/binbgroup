@extends('layouts.client')

@section('title', 'Devis '.$q->reference)

@section('content')
@php
    use App\Enums\QuoteStatus as S;
    $expired = $q->status === S::Envoye && $q->isExpired();
    $open = $q->status === S::Envoye && ! $expired;
@endphp

<div style="max-width: 900px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('client.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Mes devis', 'url' => route('client.quotes.index')],
        ['label' => $q->reference],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête du devis                          --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="actions" style="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="margin-bottom: 0.5rem;">
                    @if ($expired) 
                        <span class="badge badge-warning">Expiré</span> 
                    @else 
                        <x-status-badge :status="$q->status" /> 
                    @endif
                </div>
                <h2 style="margin: 0 0 0.25rem; font-size: 1.3rem; color: var(--c-text);">
                    {{ $q->title }}
                </h2>
                <p class="muted" style="margin: 0; font-size: 0.9rem;">
                    <i class="fas fa-concierge-bell" style="margin-right: 0.35rem;"></i>
                    {{ $q->service?->name }}
                </p>
            </div>
            
            <div class="actions" style="gap: 0.75rem;">
                <a class="btn btn-primary" href="{{ route('client.quotes.pdf', $q) }}" target="_blank">
                    <i class="fas fa-file-pdf" style="margin-right: 0.35rem;"></i> Télécharger le PDF
                </a>
                <a class="btn btn-ghost" href="{{ route('client.quotes.index') }}">
                    <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
                </a>
            </div>
        </div>

        <div class="muted" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed var(--c-border); display: flex; gap: 1.5rem; flex-wrap: wrap; font-size: 0.9rem;">
            <span>
                <i class="fas fa-paper-plane" style="margin-right: 0.35rem;"></i>
                Envoyé le {{ $q->sent_at->format('d/m/Y') }}
            </span>
            <span>
                <i class="far fa-calendar-alt" style="margin-right: 0.35rem;"></i>
                Valable jusqu'au {{ $q->valid_until?->format('d/m/Y') }}
            </span>
        </div>

        @if ($q->notes) 
            <div style="margin-top: 1rem; background: var(--c-bg); padding: 1rem; border-radius: var(--radius);">
                <p class="muted" style="margin: 0 0 0.5rem; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Notes</p>
                <p style="margin: 0; white-space: pre-line;">{{ $q->notes }}</p>
            </div>
        @endif
    </div>

    {{-- ========================================== --}}
    {{-- Détail chiffré                            --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
                <i class="fas fa-list-alt" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Détail chiffré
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
                    </tr>
                </thead>
                <tbody>
                    @foreach ($q->items as $i)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 500;">{{ $i->designation }}</td>
                        <td style="padding: 1rem; text-align: right;">{{ rtrim(rtrim($i->quantity, '0'), '.') }} {{ $i->unit }}</td>
                        <td style="padding: 1rem; text-align: right; color: var(--c-muted);">{{ \App\Models\Quote::money($i->unit_price) }}</td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600;">{{ \App\Models\Quote::money($i->total) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="padding: 1.25rem; background: var(--c-bg); text-align: right; border-top: 1px solid var(--c-border);">
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">Sous-total HT : <strong style="color: var(--c-text);">{{ \App\Models\Quote::money($q->subtotal) }}</strong></p>
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">TVA ({{ rtrim(rtrim($q->tax_rate, '0'), '.') }} %) : <strong style="color: var(--c-text);">{{ \App\Models\Quote::money($q->tax_amount) }}</strong></p>
            <p style="margin: 0; font-size: 1.2rem; color: var(--c-text);">Total TTC : <strong style="color: var(--c-primary);">{{ \App\Models\Quote::money($q->total) }}</strong></p>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Votre réponse                             --}}
    {{-- ========================================== --}}
    @if ($open)
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text);">
                <i class="fas fa-reply" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Votre réponse
            </h3>
            
            <div class="grid-2">
                {{-- Acceptation --}}
                <div style="background: #f0fdf4; padding: 1.5rem; border-radius: var(--radius); border: 1px solid #bbf7d0;">
                    <h4 style="margin: 0 0 0.75rem; color: #166534;">Accepter le devis</h4>
                    <p class="muted" style="margin-bottom: 1rem; font-size: 0.9rem;">En acceptant, votre projet est créé et notre équipe prend contact avec vous.</p>
                    <form method="POST" action="{{ route('client.quotes.accept', $q) }}" style="margin: 0;">
                        @csrf
                        <button class="btn btn-success" style="width: 100%;" onclick="return confirm('Accepter ce devis de {{ \App\Models\Quote::money($q->total) }} TTC ?')">
                            <i class="fas fa-check" style="margin-right: 0.35rem;"></i> Accepter le devis
                        </button>
                    </form>
                </div>
                
                {{-- Refus --}}
                <div style="background: #fef2f2; padding: 1.5rem; border-radius: var(--radius); border: 1px solid #fecaca;">
                    <h4 style="margin: 0 0 0.75rem; color: #991b1b;">Refuser le devis</h4>
                    <form method="POST" action="{{ route('client.quotes.refuse', $q) }}">
                        @csrf
                        <div class="form-group">
                            <label for="reason" style="font-size: 0.9rem;">Motif du refus <span class="muted" style="font-weight: normal;">(facultatif)</span></label>
                            <textarea name="reason" id="reason" rows="2" style="background: #fff;">{{ old('reason') }}</textarea>
                            @error('reason') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <button class="btn btn-danger" style="width: 100%;" onclick="return confirm('Refuser ce devis ?')">
                            <i class="fas fa-times" style="margin-right: 0.35rem;"></i> Refuser
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @elseif ($expired)
        <div class="card" style="border-left: 4px solid #f59e0b;">
            <p style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 1.2rem;"></i>
                Ce devis a expiré. Contactez-nous pour en obtenir un nouveau.
            </p>
        </div>
    @elseif ($q->status === S::Accepte)
        <div class="card" style="border-left: 4px solid var(--c-success); background: #f0fdf4;">
            <p style="margin: 0 0 0.5rem; color: #166534; font-weight: 600;">
                <i class="fas fa-check-circle" style="margin-right: 0.35rem;"></i>
                Accepté le {{ $q->accepted_at?->format('d/m/Y') }}
                @if ($q->accepted_by) <span style="font-weight: normal; color: var(--c-muted);">(enregistré par votre conseiller)</span> @endif
            </p>
            @if ($q->project) 
                <p style="margin: 0;">
                    <a href="{{ route('client.projects.show', $q->project) }}" style="color: var(--c-primary); font-weight: 600; text-decoration: none;">
                        Voir mon projet {{ $q->project->reference }} <i class="fas fa-arrow-right" style="margin-left: 0.25rem;"></i>
                    </a>
                </p> 
            @endif
        </div>
    @elseif ($q->status === S::Refuse)
        <div class="card" style="border-left: 4px solid var(--c-danger); background: #fef2f2;">
            <p style="margin: 0; color: #991b1b;">
                <i class="fas fa-times-circle" style="margin-right: 0.35rem;"></i>
                Vous avez refusé ce devis le {{ $q->refused_at?->format('d/m/Y') }}.
            </p>
        </div>
    @endif

</div>
@endsection