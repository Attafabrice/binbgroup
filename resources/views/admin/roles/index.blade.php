@extends('layouts.admin')

@section('title', 'Rôles')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Rôles'],
    ]" />

    {{-- ========================================== --}}
    {{-- En-tête avec bouton de création           --}}
    {{-- ========================================== --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="margin: 0; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-user-shield" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Gestion des rôles
        </h2>
        <a class="btn btn-primary" href="{{ route('admin.roles.create') }}">
            <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Nouveau rôle
        </a>
    </div>

    {{-- ========================================== --}}
    {{-- Tableau des rôles                         --}}
    {{-- ========================================== --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Rôle</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Permissions</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Utilisateurs</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $r)
                    <tr style="border-bottom: 1px solid var(--c-border);">
                        <td style="padding: 1rem; font-weight: 600; color: var(--c-text);">
                            {{ $r->name }}
                            @if ($r->name === 'super_admin')
                                <span class="badge badge-primary" style="margin-left: 0.5rem; font-size: 0.75rem;">Protégé</span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: center; color: var(--c-muted);">
                            @if ($r->name === 'super_admin')
                                <span class="badge badge-success">Toutes</span>
                            @else
                                <strong>{{ $r->permissions_count }}</strong>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: center; color: var(--c-muted);">
                            <strong>{{ $r->users_count }}</strong>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                @if ($r->name !== 'super_admin')
                                    <a class="btn btn-ghost" href="{{ route('admin.roles.edit', $r) }}" style="font-size: 0.85rem;">
                                        <i class="fas fa-edit" style="margin-right: 0.25rem;"></i> Modifier
                                    </a>
                                @endif
                                
                                @unless (in_array($r->name, $protected))
                                    <form method="POST" action="{{ route('admin.roles.destroy', $r) }}" onsubmit="return confirm('Supprimer ce rôle ?')" style="margin: 0;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; color: var(--c-danger); border-color: var(--c-danger);">
                                            <i class="fas fa-trash-alt" style="margin-right: 0.25rem;"></i> Supprimer
                                        </button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection