@extends('layouts.auth')

@section('title', 'Lien indisponible')
@section('auth-title', 'Lien indisponible')
@section('auth-subtitle', 'Ce lien a déjà été utilisé ou a expiré (validité : 60 minutes).')

@section('content')
    <p class="muted" style="margin-bottom:1.25rem">
        Si vous avez déjà choisi votre mot de passe, connectez-vous directement.
        Sinon, demandez un nouveau lien.
    </p>
    <a class="btn btn-primary" href="{{ route('login') }}">Se connecter</a>
    <p class="auth-signup"><a href="{{ route('password.request') }}">Recevoir un nouveau lien</a></p>
@endsection