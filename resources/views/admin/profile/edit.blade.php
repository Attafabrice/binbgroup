@extends('layouts.admin')

@section('title', 'Mon profil')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Mon profil'],
    ]" />

    {{-- ========================================== --}}
    {{-- Photo de profil                           --}}
    {{-- ========================================== --}}
    <div class="card avatar-card" style="margin-bottom: 1.5rem; display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap;">
        <div style="flex-shrink: 0;">
            @if ($user->avatar_url)
                <img class="avatar avatar-lg" src="{{ $user->avatar_url }}" alt="Ma photo" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--c-border);">
            @else
                <span class="avatar avatar-lg" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--c-primary); color: #fff; font-size: 2rem; font-weight: 700;">
                    {{ $user->initials }}
                </span>
            @endif
        </div>

        <div style="flex: 1; min-width: 250px;">
            <h3 style="margin-bottom: 0.75rem; font-size: 1.1rem;">Photo de profil</h3>
            <form method="POST" action="{{ route('admin.profile.avatar') }}" enctype="multipart/form-data" class="inline-form" style="gap: 0.75rem;">
                @csrf
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required style="font-size: 0.9rem;">
                <button class="btn btn-primary" type="submit">Envoyer</button>
            </form>
            <p class="muted" style="margin: 0.5rem 0; font-size: 0.85rem;">JPG, PNG ou WEBP, 2 Mo maximum.</p>
            @error('avatar') <p class="error">{{ $message }}</p> @enderror

            @if ($user->avatar_path)
            <form method="POST" action="{{ route('admin.profile.avatar.remove') }}" style="margin-top: 0.5rem;">
                @csrf 
                @method('DELETE')
                <button class="btn btn-ghost" type="submit" style="color: var(--c-danger); border-color: var(--c-danger); font-size: 0.85rem;">
                    <i class="fas fa-trash-alt" style="margin-right: 0.35rem;"></i> Supprimer ma photo
                </button>
            </form>
            @endif
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- Informations personnelles                 --}}
    {{-- ========================================== --}}
    <form method="POST" action="{{ route('admin.profile.update') }}" class="card" style="margin-bottom: 1.5rem;">
        @csrf 
        @method('PUT')
        <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">
            <i class="fas fa-user-edit" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Mes informations
        </h3>
        <p class="muted" style="margin-bottom: 1.5rem; font-size: 0.9rem;">
            Rôle : <span class="badge badge-primary" style="background: #e0e7ff; color: #3730a3;">{{ $user->getRoleNames()->implode(', ') }}</span>
        </p>

        <div class="grid-2">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
                @error('phone') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label>Email (identifiant de connexion)</label>
                <input type="email" value="{{ $user->email }}" disabled style="background: var(--c-bg); color: var(--c-muted); cursor: not-allowed;">
            </div>
        </div>
        
        <button class="btn btn-primary" type="submit" style="margin-top: 0.5rem;">
            <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
        </button>
    </form>

    {{-- ========================================== --}}
    {{-- Mot de passe                              --}}
    {{-- ========================================== --}}
    <form method="POST" action="{{ route('admin.profile.password') }}" class="card">
        @csrf 
        @method('PUT')
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem;">
            <i class="fas fa-lock" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Changer mon mot de passe
        </h3>
        
        <div class="grid-2">
            <div class="form-group">
                <label>Mot de passe actuel</label>
                <input type="password" name="current_password" autocomplete="current-password" required>
                @if ($errors->password->has('current_password')) <p class="error">{{ $errors->password->first('current_password') }}</p> @endif
            </div>
            <div></div>
            
            <div class="form-group">
                <label>Nouveau mot de passe (8 caractères min.)</label>
                <input type="password" name="password" autocomplete="new-password" required>
                @if ($errors->password->has('password')) <p class="error">{{ $errors->password->first('password') }}</p> @endif
            </div>
            <div class="form-group">
                <label>Confirmer</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>
        
        <button class="btn btn-primary" type="submit" style="margin-top: 0.5rem;">
            <i class="fas fa-key" style="margin-right: 0.35rem;"></i> Modifier le mot de passe
        </button>
    </form>

</div>
@endsection