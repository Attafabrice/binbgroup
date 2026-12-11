@extends('layouts.admin')

@section('title', 'Services')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Services'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec bouton de création           --}}
    {{-- ========================================== --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="margin: 0; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-concierge-bell" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Gestion des services
        </h2>
        
        @can('create', App\Models\Service::class)
            <a class="btn btn-primary" href="{{ route('admin.services.create') }}">
                <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Nouveau service
            </a>
        @endcan
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des services                      --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center; width: 100px;">Ordre</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Service</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Demandes</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Projets</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $s)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.25rem; justify-content: center;">
                                @can('update', $s)
                                    <form method="POST" action="{{ route('admin.services.move', [$s, 'up']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->first) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->first ? 'opacity: 0.3; cursor: not-allowed;' : '' }}" title="Monter">
                                            <i class="fas fa-arrow-up"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.services.move', [$s, 'down']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->last) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->last ? 'opacity: 0.3; cursor: not-allowed;' : '' }}" title="Descendre">
                                            <i class="fas fa-arrow-down"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                        <td style="padding: 1rem; font-weight: 600; color: var(--c-text);">{{ $s->name }}</td>
                        <td style="padding: 1rem;">
                            <span class="badge {{ $s->is_active ? 'badge-success' : 'badge-gray' }}">
                                {{ $s->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center; color: var(--c-muted);">
                            <strong>{{ $s->quote_requests_count }}</strong>
                        </td>
                        <td style="padding: 1rem; text-align: center; color: var(--c-muted);">
                            <strong>{{ $s->projects_count }}</strong>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                <a class="btn btn-ghost" href="{{ route('admin.services.edit', $s) }}" style="font-size: 0.85rem;">
                                    <i class="fas fa-edit" style="margin-right: 0.25rem;"></i> Modifier
                                </a>
                                @can('delete', $s)
                                    <form method="POST" action="{{ route('admin.services.destroy', $s) }}"
                                        data-confirm="Supprimer ce service ?"
                                        style="margin: 0;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; color: var(--c-danger); border-color: var(--c-danger);">
                                            <i class="fas fa-trash-alt" style="margin-right: 0.25rem;"></i> Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-concierge-bell" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun service configuré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection