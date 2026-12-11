@extends('layouts.admin')

@section('title', 'Devis')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">

    {{-- ========================================== --}}
    {{-- Filtres                                   --}}
    {{-- ========================================== --}}
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Devis'],
    ]" />
    <form method="GET" class="card inline-form" style="margin-bottom: 1.5rem; background: #f8fafc; padding: 1rem;">
        <div class="form-group" style="margin: 0; flex: 1; min-width: 200px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par référence..." style="margin: 0;">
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
        <a class="btn btn-ghost" href="{{ route('admin.quotes.index') }}">
            <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
        </a>
    </form>

    {{-- ========================================== --}}
    {{-- Tableau des devis                         --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Référence</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Service</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Total TTC</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Valable jusqu'au</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($quotes as $q)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 600; color: var(--c-text);">{{ $q->reference }}</td>
                        <td style="padding: 1rem;">{{ $q->client?->display_name }}</td>
                        <td style="padding: 1rem; color: var(--c-muted);">{{ $q->service?->name }}</td>
                        <td style="padding: 1rem; text-align: right; font-weight: 500;">{{ \App\Models\Quote::money($q->total) }}</td>
                        <td style="padding: 1rem;"><x-status-badge :status="$q->status" /></td>
                        <td style="padding: 1rem; color: var(--c-muted);">{{ $q->valid_until?->format('d/m/Y') }}</td>
                        <td style="padding: 1rem; text-align: right;">
                            <a class="btn btn-ghost" href="{{ route('admin.quotes.show', $q) }}" style="font-size: 0.85rem;">
                                Voir <i class="fas fa-arrow-right" style="margin-left: 0.25rem;"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-file-invoice" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun devis trouvé.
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
        {{ $quotes->links() }}
    </div>

</div>
@endsection