@extends('layouts.admin')

@section('title', 'Documents')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">

    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Documents'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec filtres                      --}}
    {{-- ========================================== --}}
    <div style="margin-bottom: 1.5rem;">
        <h2 style="margin: 0 0 1rem; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-folder-open" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Gestion des documents
        </h2>
        
        <form method="GET" class="card inline-form" style="background: #f8fafc; padding: 1rem; margin: 0;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 200px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un titre ou fichier..." style="margin: 0;">
            </div>
            
            <div class="form-group" style="margin: 0; min-width: 150px;">
                <select name="type" style="margin: 0;">
                    <option value="">Tous types</option>
                    @foreach ($types as $t)
                        <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ $t->getLabel() }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="margin: 0; min-width: 150px;">
                <select name="visible" style="margin: 0;">
                    <option value="">Toute visibilité</option>
                    <option value="1" @selected(request('visible') === '1')>Visibles client</option>
                    <option value="0" @selected(request('visible') === '0')>Internes</option>
                </select>
            </div>
            
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-filter" style="margin-right: 0.35rem;"></i> Filtrer
            </button>
            
            <a class="btn btn-ghost" href="{{ route('admin.documents.index') }}">
                <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
            </a>
        </form>
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des documents                     --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="table-wrap">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Document</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Type</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Rattaché à</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Visibilité</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Ajouté le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($docs as $d)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem;">
                            @can('view', $d)
                                <a href="{{ route('files.document', $d) }}" target="_blank" style="display: flex; align-items: center; text-decoration: none; color: var(--c-text); font-weight: 600; margin-bottom: 0.25rem;">
                                    <i class="fas fa-file-alt" style="color: var(--c-primary); margin-right: 0.5rem; font-size: 1.1rem;"></i>
                                    {{ $d->title }}
                                </a>
                            @else
                                <span class="muted" title="Accès non autorisé pour ce type de document" style="display: flex; align-items: center; font-weight: 600; margin-bottom: 0.25rem;">
                                    <i class="fas fa-lock" style="margin-right: 0.5rem; color: #9ca3af;"></i>
                                    {{ $d->title }}
                                </span>
                            @endcan
                            <span class="muted" style="font-size: 0.85rem; padding-left: 1.5rem;">
                                {{ $d->original_name }}
                            </span>
                        </td>
                        
                        <td style="padding: 1rem; color: var(--c-muted);">
                            {{ $d->type->getLabel() }}
                        </td>
                        
                        <td style="padding: 1rem;">
                            {{ $d->source_label }}
                        </td>
                        
                        <td style="padding: 1rem;">
                            {{ $d->client?->display_name ?? '—' }}
                        </td>
                        
                        <td style="padding: 1rem;">
                            <span class="badge {{ $d->is_visible_to_client ? 'badge-success' : 'badge-gray' }}">
                                {{ $d->is_visible_to_client ? 'Visible' : 'Interne' }}
                            </span>
                        </td>
                        
                        <td style="padding: 1rem; color: var(--c-muted); font-size: 0.9rem;">
                            {{ $d->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-folder-open" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun document trouvé.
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
        {{ $docs->links() }}
    </div>

</div>
@endsection