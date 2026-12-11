@extends('layouts.admin')

@section('title', 'Utilisateurs')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Utilisateurs'],
    ]" />

    {{-- ========================================== --}}
    {{-- Filtres                                   --}}
    {{-- ========================================== --}}
    <form method="GET" class="card inline-form" style="margin-bottom: 1.5rem; background: #f8fafc; padding: 1rem;">
        <div class="form-group" style="margin: 0; flex: 1; min-width: 200px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par nom ou email..." style="margin: 0;">
        </div>
        <div class="form-group" style="margin: 0; min-width: 160px;">
            <select name="type" style="margin: 0;">
                <option value="">Tous les comptes</option>
                <option value="staff" @selected(request('type') === 'staff')>Équipe</option>
                <option value="client" @selected(request('type') === 'client')>Clients</option>
                <option value="none" @selected(request('type') === 'none')>Sans rôle</option>
            </select>
        </div>
        <div class="form-group" style="margin: 0; min-width: 160px;">
            <select name="status" style="margin: 0;">
                <option value="">Tous statuts</option>
                <option value="active" @selected(request('status') === 'active')>Actifs</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspendus</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">
            <i class="fas fa-filter" style="margin-right: 0.35rem;"></i> Filtrer
        </button>
        <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">
            <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
        </a>
    </form>

    {{-- ========================================== --}}
    {{-- Tableau des utilisateurs                  --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Compte</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Rôle</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Dernière connexion</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                @if ($u->avatar_url) 
                                    <img class="avatar" src="{{ $u->avatar_url }}" alt="" style="width: 40px; height: 40px;"> 
                                @else 
                                    <span class="avatar" style="width: 40px; height: 40px; font-size: 0.9rem;">{{ $u->initials }}</span> 
                                @endif
                                <div>
                                    <strong style="display: block; color: var(--c-text);">{{ $u->name }}</strong>
                                    <span class="muted" style="font-size: 0.85rem;">{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            @php $roles = $u->getRoleNames()->implode(', '); @endphp
                            @if($roles)
                                <span class="badge badge-primary" style="background: #e0e7ff; color: #3730a3;">{{ $roles }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <span class="badge {{ $u->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $u->is_active ? 'Actif' : 'Suspendu' }}
                            </span>
                        </td>
                        <td style="padding: 1rem; color: var(--c-muted); font-size: 0.9rem;">
                            @if($u->last_login_at)
                                {{ $u->last_login_at->format('d/m/Y H:i') }}
                            @else
                                <span style="font-style: italic; opacity: 0.7;">Jamais connecté</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                @if ($u->client) 
                                    <a class="btn btn-ghost" href="{{ route('admin.clients.show', $u->client) }}" style="font-size: 0.85rem;">
                                        <i class="fas fa-user-tie" style="margin-right: 0.25rem;"></i> Fiche
                                    </a> 
                                @endif
                                
                                @can('manageAccount', $u)
                                    @if ($accounts->canManage(auth()->user(), $u))
                                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}" onsubmit="return confirm('{{ $u->is_active ? 'Suspendre' : 'Réactiver' }} ce compte ?')" style="margin: 0;">
                                            @csrf
                                            <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; color: {{ $u->is_active ? 'var(--c-danger)' : 'var(--c-success)' }}; border-color: {{ $u->is_active ? 'var(--c-danger)' : 'var(--c-success)' }};">
                                                <i class="fas {{ $u->is_active ? 'fa-ban' : 'fa-check' }}" style="margin-right: 0.25rem;"></i>
                                                {{ $u->is_active ? 'Suspendre' : 'Réactiver' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reset', $u) }}" onsubmit="return confirm('Envoyer un lien de réinitialisation ?')" style="margin: 0;">
                                            @csrf
                                            <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem;">
                                                <i class="fas fa-key" style="margin-right: 0.25rem;"></i> Mot de passe
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-users-slash" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun compte trouvé.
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
        {{ $users->links() }}
    </div>

</div>
@endsection