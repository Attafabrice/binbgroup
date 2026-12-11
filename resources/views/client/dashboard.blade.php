@extends('layouts.client')
@section('title', 'Mon espace')
@section('nav') @include('client._nav') @endsection

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h2 style="margin:0 0 .25rem; font-size:1.5rem; color:var(--c-text);">Bonjour, {{ auth()->user()->name }}</h2>
            <p class="muted" style="margin:0;">Suivez vos projets, devis et demandes en un coup d'œil.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('client.requests.create') }}">
            <i class="fas fa-plus" style="margin-right:.35rem;"></i> Nouvelle demande de devis
        </a>
    </div>

    {{-- KPI --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
        <x-kpi label="Projets en cours" :value="$projectsCount" icon="fa-hard-hat" tone="green" :href="route('client.projects.index')" />
        <x-kpi label="Devis à consulter" :value="$quotesCount" icon="fa-file-invoice" tone="blue"
               :href="route('client.quotes.index')" :alert="$quotesCount > 0" />
        <x-kpi label="Demandes en traitement" :value="$requestsCount" icon="fa-inbox" tone="indigo" :href="route('client.requests.index')" />
    </div>

    {{-- Devis à traiter --}}
    @if ($quotesToReview->isNotEmpty())
    <div class="card" style="margin-bottom:1.5rem; border-left:4px solid var(--c-primary);">
        <h3 style="margin:0 0 .75rem; font-size:1.05rem;">
            <i class="fas fa-file-signature" style="color:var(--c-primary); margin-right:.5rem;"></i>Devis en attente de votre réponse
        </h3>
        @foreach ($quotesToReview as $q)
            <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; padding:.75rem 0; border-top:1px solid var(--c-border);">
                <div>
                    <strong>{{ $q->reference }}</strong>
                    <div class="muted" style="font-size:.85rem;">
                        {{ $q->title }}
                        @if ($q->valid_until) · valable jusqu'au {{ $q->valid_until->format('d/m/Y') }} @endif
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:1rem;">
                    <strong>{{ \App\Models\Quote::money($q->total) }}</strong>
                    <a class="btn btn-primary" href="{{ route('client.quotes.show', $q) }}">Consulter</a>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    <div class="grid-2" style="align-items:start;">

        {{-- Projets --}}
        <div class="card" style="margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.75rem;">
                <h3 style="margin:0; font-size:1.05rem;"><i class="fas fa-hard-hat" style="color:var(--c-primary); margin-right:.5rem;"></i>Mes projets</h3>
                <a href="{{ route('client.projects.index') }}" style="font-size:.85rem;">Tout voir</a>
            </div>
            @forelse ($projects as $p)
                <a href="{{ route('client.projects.show', $p) }}" style="display:block; text-decoration:none; color:inherit; padding:.75rem 0; border-top:1px solid var(--c-border);">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:.75rem;">
                        <strong>{{ $p->title }}</strong>
                        <x-status-badge :status="$p->status" />
                    </div>
                    <div class="muted" style="font-size:.8rem; margin:.15rem 0 .5rem;">
                        {{ $p->reference }}@if ($p->service) · {{ $p->service->name }}@endif
                        @if ($p->planned_end_date) · fin prévue {{ $p->planned_end_date->format('d/m/Y') }}@endif
                    </div>
                    <div style="display:flex; align-items:center; gap:.5rem;">
                        <div class="progress" style="flex:1;"><span style="width:{{ $p->progress }}%"></span></div>
                        <small style="font-weight:600;">{{ $p->progress }}%</small>
                    </div>
                </a>
            @empty
                <p class="muted" style="margin:0;">Aucun projet en cours. Il sera créé dès l'acceptation d'un devis.</p>
            @endforelse
        </div>

        {{-- Demandes récentes --}}
        <div class="card" style="margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.75rem;">
                <h3 style="margin:0; font-size:1.05rem;"><i class="fas fa-inbox" style="color:var(--c-primary); margin-right:.5rem;"></i>Mes dernières demandes</h3>
                <a href="{{ route('client.requests.index') }}" style="font-size:.85rem;">Tout voir</a>
            </div>
            @forelse ($recentRequests as $r)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:.75rem; padding:.6rem 0; border-top:1px solid var(--c-border);">
                    <div>
                        <a href="{{ route('client.requests.show', $r) }}" style="font-weight:600; color:var(--c-text); text-decoration:none;">{{ $r->reference }}</a>
                        <div class="muted" style="font-size:.8rem;">{{ $r->service?->name }} · {{ $r->created_at->format('d/m/Y') }}</div>
                    </div>
                    <x-status-badge :status="$r->status" />
                </div>
            @empty
                <p class="muted" style="margin:0;">Aucune demande pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection