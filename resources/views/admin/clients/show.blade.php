@extends('layouts.admin')

@section('title', $c->display_name)
@section('nav') @include('admin._nav') @endsection

@section('content')
@php $company = $c->type === \App\Enums\ClientType::Entreprise; @endphp

<div style="max-width: 1100px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Clients', 'url' => route('admin.clients.index')],
        ['label' => $c->display_name],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête du client                         --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="actions" style="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="margin: 0 0 0.25rem; font-size: 1.3rem; color: var(--c-text);">
                    {{ $c->display_name }}
                </h2>
                <p class="muted" style="margin: 0; font-size: 0.9rem;">
                    <span class="badge badge-primary" style="background: #e0e7ff; color: #3730a3;">{{ ucfirst($c->type->value) }}</span>
                    · <i class="far fa-calendar-alt" style="margin: 0 0.25rem;"></i> Client depuis le {{ $c->created_at->format('d/m/Y') }}
                </p>
            </div>
            <a class="btn btn-ghost" href="{{ route('admin.clients.index') }}">
                <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
            </a>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Compte de connexion                       --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-user-lock" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Compte de connexion
        </h3>

        @if ($c->user)
            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;">
                @if ($c->user->is_active)
                    <span class="badge badge-success">Actif</span>
                @else
                    <span class="badge badge-danger">Suspendu</span>
                @endif
                <span style="font-weight: 500; color: var(--c-text);">{{ $c->user->email }}</span>
                <span class="muted" style="font-size: 0.85rem;">
                    <i class="far fa-clock" style="margin-right: 0.25rem;"></i>
                    Dernière connexion : {{ $c->user->last_login_at?->format('d/m/Y H:i') ?? 'jamais' }}
                </span>
            </div>

            @can('manageAccount', $c)
            <div class="actions" style="gap: 0.75rem;">
                <form method="POST" action="{{ route('admin.clients.toggle', $c) }}"
                      onsubmit="return confirm('{{ $c->user->is_active ? 'Suspendre ce compte ?' : 'Réactiver ce compte ?' }}')" style="margin: 0;">
                    @csrf
                    <button class="btn {{ $c->user->is_active ? 'btn-danger' : 'btn-success' }}" type="submit">
                        <i class="fas {{ $c->user->is_active ? 'fa-ban' : 'fa-check' }}" style="margin-right: 0.35rem;"></i>
                        {{ $c->user->is_active ? 'Suspendre' : 'Réactiver' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.clients.reset', $c) }}" onsubmit="return confirm('Envoyer un lien de réinitialisation à ce client ?')" style="margin: 0;">
                    @csrf
                    <button class="btn btn-ghost" type="submit">
                        <i class="fas fa-key" style="margin-right: 0.35rem;"></i> Envoyer un lien de réinitialisation
                    </button>
                </form>
            </div>
            @endcan
        @else
            <p class="muted" style="margin: 0;">Ce client n'a pas de compte de connexion.</p>
        @endif
    </div>

    {{-- ========================================== --}}
    {{-- Informations                              --}}
    {{-- ========================================== --}}
    <form method="POST" action="{{ route('admin.clients.update', $c) }}" class="card" style="margin-bottom: 1.5rem;">
        @csrf
        @method('PUT')
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-address-card" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Informations
        </h3>

        @cannot('update', $c) <fieldset disabled style="border:0; padding:0; margin:0;"> @endcannot
        <div class="grid-2">
            @if ($company)
            <div class="form-group">
                <label>Entreprise</label>
                <input type="text" name="company_name" value="{{ old('company_name', $c->company_name) }}" required>
                @error('company_name') <p class="error">{{ $message }}</p> @enderror
            </div>
            @endif
            <div class="form-group">
                <label>Contact</label>
                <input type="text" name="contact_name" value="{{ old('contact_name', $c->contact_name) }}" required>
                @error('contact_name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" value="{{ old('phone', $c->phone) }}" required>
                @error('phone') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $c->email) }}">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="address" value="{{ old('address', $c->address) }}">
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="city" value="{{ old('city', $c->city) }}">
            </div>
            @if ($company)
            <div class="form-group">
                <label>RCCM</label>
                <input type="text" name="rccm" value="{{ old('rccm', $c->rccm) }}">
            </div>
            <div class="form-group">
                <label>NCC</label>
                <input type="text" name="ncc" value="{{ old('ncc', $c->ncc) }}">
            </div>
            @endif
        </div>

        <div class="form-group">
            <label>Notes internes <span class="muted" style="font-weight: normal;">(jamais visibles par le client)</span></label>
            <textarea name="notes" rows="3">{{ old('notes', $c->notes) }}</textarea>
        </div>

        @can('update', $c)
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
            </button>
        @endcan
        @cannot('update', $c) </fieldset> @endcannot
    </form>

    {{-- ========================================== --}}
    {{-- Demandes et Devis (Devis protégé)         --}}
    {{-- ========================================== --}}
    <div class="grid-2" style="margin-bottom: 1.5rem;">
        {{-- Demandes --}}
        <div class="card" style="margin: 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                <i class="fas fa-inbox" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Demandes ({{ $c->quoteRequests->count() }})
            </h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @forelse ($c->quoteRequests as $r)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--c-bg); border-radius: var(--radius);">
                        <a href="{{ route('admin.quote-requests.show', $r) }}" style="font-weight: 600; color: var(--c-text); text-decoration: none;">{{ $r->reference }}</a>
                        <span class="muted" style="font-size: 0.85rem;">{{ $r->service?->name }}</span>
                        <x-status-badge :status="$r->status" />
                    </div>
                @empty
                    <p class="muted" style="margin: 0;">Aucune demande.</p>
                @endforelse
            </div>
        </div>

        {{-- Devis (protégé par view_quote) --}}
        @can('view_quote')
        <div class="card" style="margin: 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                <i class="fas fa-file-invoice-dollar" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Devis ({{ $c->quotes->count() }})
            </h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @forelse ($c->quotes as $q)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--c-bg); border-radius: var(--radius);">
                        <a href="{{ route('admin.quotes.show', $q) }}" style="font-weight: 600; color: var(--c-text); text-decoration: none;">{{ $q->reference }}</a>
                        <span style="font-weight: 500;">{{ \App\Models\Quote::money($q->total) }}</span>
                        <x-status-badge :status="$q->status" />
                    </div>
                @empty
                    <p class="muted" style="margin: 0;">Aucun devis.</p>
                @endforelse
            </div>
        </div>
        @endcan
    </div>

    {{-- ========================================== --}}
    {{-- Projets                                   --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-building" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Projets ({{ $c->projects->count() }})
        </h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @forelse ($c->projects as $p)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--c-bg); border-radius: var(--radius);">
                    <div>
                        <a href="{{ route('admin.projects.show', $p) }}" style="font-weight: 600; color: var(--c-text); text-decoration: none; display: block;">{{ $p->reference }}</a>
                        <span class="muted" style="font-size: 0.85rem;">{{ $p->title }}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span style="font-size: 0.9rem; font-weight: 600; color: var(--c-primary);">{{ $p->progress }} %</span>
                        <x-status-badge :status="$p->status" />
                    </div>
                </div>
            @empty
                <p class="muted" style="margin: 0;">Aucun projet.</p>
            @endforelse
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Zone sensible                             --}}
    {{-- ========================================== --}}
    @can('delete', $c)
    <div class="card" style="border: 1px solid var(--c-danger); background: #fef2f2;">
        <h3 style="margin-bottom: 0.75rem; font-size: 1.1rem; color: #991b1b;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
            Zone sensible
        </h3>
        <form method="POST" action="{{ route('admin.clients.destroy', $c) }}" onsubmit="return confirm('Supprimer définitivement ce client ?')" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">
                <i class="fas fa-trash-alt" style="margin-right: 0.35rem;"></i> Supprimer le client
            </button>
        </form>
        <p class="muted" style="margin-top: 0.75rem; margin-bottom: 0; font-size: 0.85rem;">
            Refusé si le client a des demandes, devis ou projets.
        </p>
    </div>
    @endcan

</div>
@endsection