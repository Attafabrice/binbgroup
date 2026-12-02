@extends('layouts.admin')

@section('title', 'Demande '.$r->reference)
@section('nav') @include('admin._nav') @endsection

@section('content')
@php
    use App\Enums\QuoteRequestStatus as S;
    $open = in_array($r->status, [S::Nouvelle, S::EnCours], true);
@endphp

<div style="max-width: 1000px; margin: 0 auto;">

    {{-- ========================================== --}}
    {{-- En-tête de la demande                     --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="actions" style="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="margin-bottom: 0.5rem;">
                    <x-status-badge :status="$r->status" />
                </div>
                <h2 style="margin: 0 0 0.25rem; font-size: 1.3rem; color: var(--c-text);">
                    {{ $r->service?->name }}
                </h2>
                <p class="muted" style="margin: 0; font-size: 0.9rem;">
                    <i class="far fa-clock" style="margin-right: 0.35rem;"></i>
                    Reçue le {{ $r->created_at->format('d/m/Y à H:i') }}
                </p>
            </div>
            <a class="btn btn-ghost" href="{{ route('admin.quote-requests.index') }}">
                <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
            </a>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Client & Détails                          --}}
    {{-- ========================================== --}}
    <div class="grid-2" style="margin-bottom: 1.5rem;">
        {{-- Bloc Client --}}
        <div class="card" style="margin: 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                <i class="fas fa-user" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Client
            </h3>
            <p style="margin: 0 0 0.5rem; font-size: 1.1rem; font-weight: 600; color: var(--c-text);">
                {{ $r->client?->display_name ?? $r->name }}
            </p>
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">
                <i class="far fa-envelope" style="margin-right: 0.35rem;"></i>
                <a href="mailto:{{ $r->email }}" style="color: inherit; text-decoration: none;">{{ $r->email }}</a>
            </p>
            <p style="margin: 0 0 0.5rem; color: var(--c-muted);">
                <i class="fas fa-phone-alt" style="margin-right: 0.35rem;"></i>
                <a href="tel:{{ $r->phone }}" style="color: inherit; text-decoration: none;">{{ $r->phone }}</a>
            </p>

            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed var(--c-border);">
                <p class="muted" style="margin: 0; font-size: 0.85rem;">
                    Assignée à :
                    @if($r->assignee)
                        <strong style="color: var(--c-text);">{{ $r->assignee->name }}</strong>
                    @else
                        <em>Personne</em>
                    @endif
                </p>
            </div>
        </div>

        {{-- Bloc Détails --}}
        <div class="card" style="margin: 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                <i class="fas fa-list-alt" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Détails de la demande
            </h3>
            @forelse ($answers as $a)
                <p style="margin: 0 0 0.5rem; display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    <span class="muted" style="min-width: 120px; font-weight: 500;">{{ $a['label'] }}</span>
                    <span style="flex: 1; color: var(--c-text);">{{ $a['value'] }}</span>
                </p>
            @empty
                <p class="muted" style="margin: 0;">Aucun détail.</p>
            @endforelse

            @if ($r->message)
                <div style="margin-top: 1rem; background: var(--c-bg); padding: 1rem; border-radius: var(--radius);">
                    <p class="muted" style="margin: 0 0 0.5rem; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Précisions</p>
                    <p style="margin: 0; white-space: pre-line;">{{ $r->message }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Documents joints                          --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-paperclip" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Documents joints
        </h3>
        @forelse ($r->documents as $d)
            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: var(--c-bg); border-radius: var(--radius); margin-bottom: 0.5rem;">
                <i class="fas fa-file-alt" style="color: var(--c-primary); font-size: 1.2rem;"></i>
                <div>
                    <a href="{{ route('files.document', $d) }}" target="_blank" style="display: block; font-weight: 500; color: var(--c-text); text-decoration: none;">{{ $d->title }}</a>
                    <span class="muted" style="font-size: 0.8rem;">{{ $d->original_name }}</span>
                </div>
            </div>
        @empty
            <p class="muted" style="margin: 0;">Aucun document.</p>
        @endforelse
    </div>

    {{-- ========================================== --}}
    {{-- Décision (si déjà traitée)                --}}
    {{-- ========================================== --}}
    @if ($r->decision_note)
    <div class="card" style="margin-bottom: 1.5rem; border-left: 4px solid var(--c-primary); background: #f0f7ff;">
        <h3 style="margin-bottom: 0.75rem; font-size: 1.1rem; color: var(--c-text);">
            <i class="fas fa-comment-dots" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Décision
        </h3>
        <p style="margin: 0 0 0.5rem; color: var(--c-text); line-height: 1.6;">{{ $r->decision_note }}</p>
        <p class="muted" style="margin: 0; font-size: 0.85rem;">
            Par <strong>{{ $r->reviewer?->name }}</strong> le {{ $r->reviewed_at?->format('d/m/Y H:i') }}
        </p>
    </div>
    @endif

    {{-- ========================================== --}}
    {{-- Devis liés (protégé par view_quote)       --}}
    {{-- ========================================== --}}
    @can('view_quote')
        @if ($r->quotes->isNotEmpty())
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                <i class="fas fa-file-invoice-dollar" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Devis liés
            </h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach ($r->quotes as $q)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--c-bg); border-radius: var(--radius);">
                        <span style="font-weight: 600; color: var(--c-text);">{{ $q->reference }}</span>
                        <x-status-badge :status="$q->status" />
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    @endcan

    {{-- ========================================== --}}
    {{-- Actions (si demande en cours)             --}}
    {{-- ========================================== --}}
    @if ($open)
    <div class="card" style="background: #f8fafc;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text);">
            <i class="fas fa-tasks" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Actions
        </h3>

        @can('take', $r)
            @if ($r->status === S::Nouvelle)
                <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px dashed var(--c-border);">
                    <form method="POST" action="{{ route('admin.quote-requests.take', $r) }}">
                        @csrf
                        <button class="btn btn-ghost" type="submit">
                            <i class="fas fa-hand-paper" style="margin-right: 0.35rem;"></i> Prendre en charge la demande
                        </button>
                    </form>
                </div>
            @endif
        @endcan

        <div class="grid-2">
            {{-- Acceptation --}}
            @can('accept', $r)
            <div style="background: #f0fdf4; padding: 1.5rem; border-radius: var(--radius); border: 1px solid #bbf7d0;">
                <h4 style="margin: 0 0 0.75rem; color: #166534;">Valider la demande</h4>
                <form method="POST" action="{{ route('admin.quote-requests.accept', $r) }}">
                    @csrf
                    <div class="form-group">
                        <label style="font-size: 0.9rem;">Message au client <span class="muted" style="font-weight: normal;">(facultatif)</span></label>
                        <textarea name="note" rows="3" style="background: #fff;">{{ old('note') }}</textarea>
                    </div>
                    <button class="btn btn-success" type="submit" style="width: 100%;" onclick="return confirm('Valider cette demande ? Un devis brouillon sera créé.')">
                        <i class="fas fa-check" style="margin-right: 0.35rem;"></i> Valider
                    </button>
                </form>
            </div>
            @endcan

            {{-- Refus --}}
            @can('reject', $r)
            <div style="background: #fef2f2; padding: 1.5rem; border-radius: var(--radius); border: 1px solid #fecaca;">
                <h4 style="margin: 0 0 0.75rem; color: #991b1b;">Refuser la demande</h4>
                <form method="POST" action="{{ route('admin.quote-requests.reject', $r) }}">
                    @csrf
                    <div class="form-group">
                        <label style="font-size: 0.9rem;">Motif du refus <span style="color: #991b1b;">*</span></label>
                        <textarea name="reason" rows="3" required style="background: #fff;">{{ old('reason') }}</textarea>
                        @error('reason') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <button class="btn btn-danger" type="submit" style="width: 100%;" onclick="return confirm('Refuser cette demande ?')">
                        <i class="fas fa-times" style="margin-right: 0.35rem;"></i> Refuser
                    </button>
                </form>
            </div>
            @endcan
        </div>
    </div>
    @endif

</div>
@endsection