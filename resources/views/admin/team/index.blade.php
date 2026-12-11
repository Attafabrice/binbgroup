@extends('layouts.admin')

@section('title', 'Équipe')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Équipe'],
    ]" />

    {{-- ========================================== --}}
    {{-- Barre d'actions                           --}}
    {{-- ========================================== --}}
    <div class="actions" style="margin-bottom: 1.5rem; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <form method="GET" class="inline-form" style="margin: 0;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 250px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un membre..." style="margin: 0;">
            </div>
            <button class="btn btn-ghost" type="submit">
                <i class="fas fa-search" style="margin-right: 0.35rem;"></i> Rechercher
            </button>
        </form>
        
        @can('create', App\Models\User::class)
            <a class="btn btn-primary" href="{{ route('admin.team.create') }}">
                <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Ajouter un membre
            </a>
        @endcan
    </div>

    {{-- ========================================== --}}
    {{-- Tableau de l'équipe                       --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Membre</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Rôle</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Dernière connexion</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $m)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                @if ($m->avatar_url) 
                                    <img class="avatar" src="{{ $m->avatar_url }}" alt="" style="width: 40px; height: 40px;"> 
                                @else 
                                    <span class="avatar" style="width: 40px; height: 40px; font-size: 0.9rem;">{{ $m->initials }}</span> 
                                @endif
                                <div>
                                    <strong style="display: block; color: var(--c-text);">{{ $m->name }}</strong>
                                    <span class="muted" style="font-size: 0.85rem;">{{ $m->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            @php $roles = $m->getRoleNames()->implode(', '); @endphp
                            @if($roles)
                                <span class="badge badge-primary" style="background: #e0e7ff; color: #3730a3;">{{ $roles }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <span class="badge {{ $m->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $m->is_active ? 'Actif' : 'Suspendu' }}
                            </span>
                        </td>
                        <td style="padding: 1rem; color: var(--c-muted); font-size: 0.9rem;">
                            @if($m->last_login_at)
                                {{ $m->last_login_at->format('d/m/Y H:i') }}
                            @else
                                <span style="font-style: italic; opacity: 0.7;">Invitation en attente</span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            @if (auth()->id() !== $m->id) 
                                <a class="btn btn-ghost" href="{{ route('admin.team.edit', $m) }}" style="font-size: 0.85rem;">
                                    <i class="fas fa-cog" style="margin-right: 0.25rem;"></i> Gérer
                                </a> 
                            @else 
                                <span class="badge badge-gray" style="font-size: 0.75rem;">Vous</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-users" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun membre d'équipe trouvé.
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
        {{ $members->links() }}
    </div>

</div>
@endsection