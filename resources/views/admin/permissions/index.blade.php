@extends('layouts.admin')

@section('title', 'Permissions')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Permissions'],
    ]" />

    {{-- ========================================== --}}
    {{-- Formulaire de création                    --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem; background: #f8fafc;">
        <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
            <i class="fas fa-plus-circle" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Ajouter une permission
        </h3>
        <form method="POST" action="{{ route('admin.permissions.store') }}" class="inline-form">
            @csrf
            <input type="text" name="name" placeholder="ex. send_quote" value="{{ old('name') }}" required style="flex: 1; min-width: 200px;">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-check" style="margin-right: 0.35rem;"></i> Créer
            </button>
        </form>
        @error('name') <p class="error" style="margin-top: 0.5rem;">{{ $message }}</p> @enderror
    </div>

    {{-- ========================================== --}}
    {{-- Liste des permissions groupées            --}}
    {{-- ========================================== --}}
    <div style="display: grid; gap: 1.5rem;">
        @foreach ($groups as $resource => $perms)
            <div class="card" style="padding: 1.25rem;">
                <h3 style="margin-bottom: 1rem; font-size: 1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
                    <i class="fas fa-folder" style="color: var(--c-primary); margin-right: 0.5rem; opacity: 0.8;"></i>
                    {{ \App\Support\PermissionLabel::resource($resource) }}
                </h3>

                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    @foreach ($perms as $p)
                        <form method="POST" action="{{ route('admin.permissions.destroy', $p) }}"
                              onsubmit="return confirm('Supprimer {{ $p->name }} ?')"
                              style="margin: 0;">
                            @csrf @method('DELETE')
                            <span class="badge" title="{{ $p->name }}" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 0.75rem; font-size: 0.85rem; background: #e0e7ff; color: #3730a3; border-radius: 6px; border: 1px solid #c7d2fe;">
                                {{ \App\Support\PermissionLabel::action($p->name) }}
                                <small style="font-size: 0.75rem; opacity: 0.7; font-weight: normal;">({{ $p->name }})</small>
                                <button class="x" type="submit" title="Supprimer" style="background: none; border: none; cursor: pointer; color: #4338ca; font-size: 1.1rem; line-height: 1; padding: 0; opacity: 0.6; transition: opacity 0.15s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6">
                                    ×
                                </button>
                            </span>
                        </form>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection