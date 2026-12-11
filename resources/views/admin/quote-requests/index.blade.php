@extends('layouts.admin')

@section('title', 'Demandes de devis')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Demandes de devis'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec filtres                      --}}
    {{-- ========================================== --}}
    <div style="margin-bottom: 1.5rem;">
        <h2 style="margin: 0 0 1rem; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-inbox" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Demandes de devis
        </h2>
        
        <form method="GET" class="card inline-form" style="background: #f8fafc; padding: 1rem; margin: 0;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 250px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par référence ou nom..." style="margin: 0;">
            </div>
            <div class="form-group" style="margin: 0; min-width: 200px;">
                <select name="status" style="margin: 0;">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->getLabel() }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-filter" style="margin-right: 0.35rem;"></i> Filtrer
            </button>
            <a class="btn btn-ghost" href="{{ route('admin.quote-requests.index') }}">
                <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
            </a>
        </form>
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des demandes                      --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Référence</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Service</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Assignée à</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Reçue le</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $r)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 600; color: var(--c-text);">{{ $r->reference }}</td>
                        <td style="padding: 1rem;">{{ $r->client?->display_name ?? $r->name }}</td>
                        <td style="padding: 1rem; color: var(--c-muted);">{{ $r->service?->name }}</td>
                        <td style="padding: 1rem;"><x-status-badge :status="$r->status" /></td>
                        <td style="padding: 1rem;">
                            @if($r->assignee)
                                <span style="display: inline-flex; align-items: center; gap: 0.35rem; background: var(--c-bg); padding: 0.25rem 0.5rem; border-radius: var(--radius); font-size: 0.85rem;">
                                    <i class="fas fa-user" style="color: var(--c-muted); font-size: 0.75rem;"></i>
                                    {{ $r->assignee->name }}
                                </span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td style="padding: 1rem; color: var(--c-muted); font-size: 0.9rem;">{{ $r->created_at->format('d/m/Y') }}</td>
                        <td style="padding: 1rem; text-align: right;">
                            <a class="btn btn-ghost" href="{{ route('admin.quote-requests.show', $r) }}" style="font-size: 0.85rem;">
                                Voir <i class="fas fa-arrow-right" style="margin-left: 0.25rem;"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucune demande trouvée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Pagination                                --}}
    {{-- ========================================== --}}
    <div style="margin-top: 1.5rem;">
        {{ $requests->links() }}
    </div>

</div>
@endsection