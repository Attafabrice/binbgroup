@extends('layouts.admin')

@section('title', 'Clients')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1150px; margin: 0 auto;">

    {{-- Fil d'Ariane --}}
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Clients'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec filtres                      --}}
    {{-- ========================================== --}}
    <div style="margin-bottom: 1.5rem;">
        <h2 style="margin: 0 0 1rem; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-users" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Gestion des clients
        </h2>
        
        <form method="GET" class="card inline-form" style="background: #f8fafc; padding: 1rem; margin: 0;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 250px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un nom, email, téléphone..." style="margin: 0;">
            </div>
            
            <div class="form-group" style="margin: 0; min-width: 150px;">
                <select name="type" style="margin: 0;">
                    <option value="">Tous types</option>
                    @foreach ($types as $t) 
                        <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ ucfirst($t->value) }}</option> 
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="margin: 0; min-width: 150px;">
                <select name="status" style="margin: 0;">
                    <option value="">Tous comptes</option>
                    <option value="active" @selected(request('status') === 'active')>Actifs</option>
                    <option value="suspended" @selected(request('status') === 'suspended')>Suspendus</option>
                </select>
            </div>
            
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-filter" style="margin-right: 0.35rem;"></i> Filtrer
            </button>
            
            <a class="btn btn-ghost" href="{{ route('admin.clients.index') }}">
                <i class="fas fa-undo" style="margin-right: 0.35rem;"></i> Réinitialiser
            </a>
        </form>
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des clients                       --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Contact</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Type</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Demandes</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Devis</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Projets</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Compte</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $c)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                @if ($c->user?->avatar_url) 
                                    <img class="avatar" src="{{ $c->user->avatar_url }}" alt="" style="width: 32px; height: 32px;"> 
                                @else
                                    <span class="avatar" style="width: 32px; height: 32px; font-size: 0.75rem; background: var(--c-bg); color: var(--c-text);">
                                        {{ mb_substr($c->display_name, 0, 1) }}
                                    </span>
                                @endif
                                <strong style="color: var(--c-text);">{{ $c->display_name }}</strong>
                            </div>
                        </td>
                        
                        <td style="padding: 1rem;">
                            <div style="font-size: 0.9rem;">{{ $c->email }}</div>
                            <div class="muted" style="font-size: 0.85rem;">{{ $c->phone }}</div>
                        </td>
                        
                        <td style="padding: 1rem;">
                            <span class="badge badge-gray">{{ ucfirst($c->type->value) }}</span>
                        </td>
                        
                        <td style="padding: 1rem; text-align: center; font-weight: 600; color: var(--c-text);">
                            {{ $c->quote_requests_count }}
                        </td>
                        
                        <td style="padding: 1rem; text-align: center; font-weight: 600; color: var(--c-text);">
                            {{ $c->quotes_count }}
                        </td>
                        
                        <td style="padding: 1rem; text-align: center; font-weight: 600; color: var(--c-text);">
                            {{ $c->projects_count }}
                        </td>
                        
                        <td style="padding: 1rem;">
                            @if (! $c->user) 
                                <span class="badge badge-gray">Sans compte</span>
                            @elseif ($c->user->is_active) 
                                <span class="badge badge-success">Actif</span>
                            @else 
                                <span class="badge badge-danger">Suspendu</span> 
                            @endif
                        </td>
                        
                        <td style="padding: 1rem; text-align: right;">
                            <a class="btn btn-ghost" href="{{ route('admin.clients.show', $c) }}" style="font-size: 0.85rem;">
                                Voir <i class="fas fa-arrow-right" style="margin-left: 0.25rem;"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 3rem 1rem; text-align: center; color: var(--c-muted);">
                            <i class="fas fa-users-slash" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.4;"></i>
                            Aucun client trouvé.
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
        {{ $clients->links() }}
    </div>

</div>
@endsection