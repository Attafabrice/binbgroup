@extends('layouts.admin')

@section('title', $role->exists ? 'Rôle : '.$role->name : 'Nouveau rôle')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Rôles', 'url' => route('admin.roles.index')],
        ['label' => $role->exists ? $role->name : 'Nouveau rôle'],
    ]" />

    <div style="margin-bottom: 1.5rem;">
        <h2 style="margin: 0; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-user-shield" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            {{ $role->exists ? 'Modifier le rôle' : 'Créer un nouveau rôle' }}
        </h2>
    </div>

    <form method="POST" class="card" style="padding: 2rem;"
          action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
        @csrf
        @if ($role->exists) @method('PUT') @endif

        {{-- Nom du rôle (uniquement en création) --}}
        @unless ($role->exists)
            <div class="form-group" style="margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--c-border);">
                <label for="name" style="font-size: 1rem;">Nom du rôle <span class="muted" style="font-weight: normal;">(minuscules et _)</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="ex. manager, client, staff..." style="max-width: 400px;">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
        @endunless

        {{-- Liste des permissions --}}
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text);">
                Permissions
            </h3>

            @forelse ($groups as $resource => $perms)
                <fieldset class="perm-group" style="background: #f8fafc; border: 1px solid var(--c-border); padding: 1.25rem; border-radius: var(--radius); margin-bottom: 1rem;">
                    <legend style="font-weight: 600; color: var(--c-primary); font-size: 0.95rem; padding: 0 0.5rem; text-transform: capitalize;">
                        {{ \App\Support\PermissionLabel::resource($resource) }}
                    </legend>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 0.5rem;">
                        @foreach ($perms as $p)
                            <label class="check" style="margin-bottom: 0; background: #fff; padding: 0.5rem 0.75rem; border-radius: var(--radius); border: 1px solid var(--c-border); cursor: pointer; transition: border-color 0.15s;" onmouseover="this.style.borderColor='var(--c-primary)'" onmouseout="this.style.borderColor='var(--c-border)'">
                                <input type="checkbox" name="permissions[]" value="{{ $p->name }}"
                                    @checked(in_array($p->name, old('permissions', $granted)))>
                                <span style="font-size: 0.9rem;">
                                    {{ \App\Support\PermissionLabel::action($p->name) }}
                                    <small class="muted">({{ $p->name }})</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @empty
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                    Aucune permission. Crée-les d'abord dans « <a href="{{ route('admin.permissions.index') }}" style="color: inherit; text-decoration: underline;">Permissions</a> ».
                </div>
            @endforelse
        </div>

        {{-- Actions --}}
        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--c-border);">
            <a class="btn btn-ghost" href="{{ route('admin.roles.index') }}">Annuler</a>
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
            </button>
        </div>
    </form>

</div>
@endsection