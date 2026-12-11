@extends('layouts.admin')

@section('title', 'Projets')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
        <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Projets'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec filtres                      --}}
    {{-- ========================================== --}}
    <div style="margin-bottom: 1.5rem;">
        <h2 style="margin: 0 0 1rem; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-building" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Projets
        </h2>
        
        <form method="GET" class="card inline-form" style="background: #f8fafc; padding: 1rem; margin: 0;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 250px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par référence ou titre..." style="margin: 0;">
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
            <a class="btn btn-ghost" href="{{ route('admin.projects.index') }}">
                <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
            </a>
        </form>
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des projets                       --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Référence</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Titre</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Responsable</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); min-width: 150px;">Avancement</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $p)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 600; color: var(--c-text);">{{ $p->reference }}</td>
                        <td style="padding: 1rem; font-weight: 500;">{{ $p->title }}</td>
                        <td style="padding: 1rem;">{{ $p->client?->display_name }}</td>
                        <td style="padding: 1rem;">
                            @if($p->manager)
                                <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                    <i class="fas fa-user-tie" style="color: var(--c-muted); font-size: 0.8rem;"></i>
                                    {{ $p->manager->name }}
                                </span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div class="progress" style="flex: 1; min-width: 80px;">
                                    <span style="width: {{ $p->progress }}%"></span>
                                </div>
                                <span style="font-size: 0.85rem; font-weight: 600; color: var(--c-text);">{{ $p->progress }}%</span>
                            </div>
                        </td>
                        <td style="padding: 1rem;"><x-status-badge :status="$p->status" /></td>
                        <td style="padding: 1rem; text-align: right;">
                            <a class="btn btn-ghost" href="{{ route('admin.projects.show', $p) }}" style="font-size: 0.85rem;">
                                Voir <i class="fas fa-arrow-right" style="margin-left: 0.25rem;"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-building" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun projet trouvé.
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
        {{ $projects->links() }}
    </div>

</div>
@endsection