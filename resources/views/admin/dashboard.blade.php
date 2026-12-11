@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h2 style="margin:0 0 .25rem; font-size:1.5rem; color:var(--c-text);">Bonjour, {{ auth()->user()->name }}</h2>
            <p class="muted" style="margin:0;">Activité de BinB' Group · {{ auth()->user()->getRoleNames()->implode(', ') }}</p>
        </div>
        <span class="muted" style="font-size:.9rem;">
            <i class="far fa-calendar-alt" style="margin-right:.35rem;"></i>{{ now()->translatedFormat('l j F Y') }}
        </span>
    </div>

    {{-- KPI --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
        @isset($newRequests)
            <x-kpi label="Nouvelles demandes" :value="$newRequests" icon="fa-inbox" tone="indigo"
                   :href="route('admin.quote-requests.index', ['status' => 'nouvelle'])" :alert="$newRequests > 0" />
        @endisset
        @isset($pendingQuotes)
            <x-kpi label="Devis en attente de réponse" :value="$pendingQuotes" icon="fa-file-invoice" tone="blue"
                   :hint="\App\Models\Quote::money($pendingAmount).' TTC en jeu'"
                   :href="route('admin.quotes.index', ['status' => 'envoye'])" />
            <x-kpi label="Devis acceptés ce mois" :value="\App\Models\Quote::money($acceptedMonth)" icon="fa-handshake" tone="green" />
        @endisset
        @isset($activeProjects)
            <x-kpi label="Chantiers actifs" :value="$activeProjects" icon="fa-hard-hat" tone="green"
                   :hint="$lateProjects ? $lateProjects.' en retard' : 'Aucun retard'"
                   :href="route('admin.projects.index')" />
        @endisset
        @isset($unreadMessages)
            <x-kpi label="Messages non lus" :value="$unreadMessages" icon="fa-envelope" tone="red"
                   :alert="$unreadMessages > 0" :href="route('admin.contact-messages.index', ['filter' => 'unread'])" />
        @endisset
        @isset($totalClients)
            <x-kpi label="Clients" :value="$totalClients" icon="fa-user-tie" tone="amber" :href="route('admin.clients.index')" />
        @endisset
    </div>

    <div class="grid-2" style="align-items:start;">

        {{-- Chantiers --}}
        @isset($projects)
        <div class="card" style="padding:0; overflow:hidden; margin:0;">
            <div style="padding:1.25rem 1.25rem .5rem; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0; font-size:1.05rem;"><i class="fas fa-hard-hat" style="color:var(--c-primary); margin-right:.5rem;"></i>Chantiers en cours</h3>
                <a href="{{ route('admin.projects.index') }}" style="font-size:.85rem;">Tout voir</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="table" style="margin:0;">
                    @forelse ($projects as $p)
                        @php $late = $p->planned_end_date?->isPast(); @endphp
                        <tr>
                            <td style="padding:.9rem 1.25rem;">
                                <a href="{{ route('admin.projects.show', $p) }}" style="font-weight:600; color:var(--c-text); text-decoration:none;">{{ $p->reference }}</a>
                                <div class="muted" style="font-size:.8rem;">{{ $p->client?->display_name }}{{ $p->manager ? ' · '.$p->manager->name : '' }}</div>
                            </td>
                            <td style="min-width:130px;">
                                <div style="display:flex; align-items:center; gap:.5rem;">
                                    <div class="progress" style="flex:1;"><span style="width:{{ $p->progress }}%"></span></div>
                                    <small>{{ $p->progress }}%</small>
                                </div>
                            </td>
                            <td style="font-size:.85rem; white-space:nowrap; {{ $late ? 'color:var(--c-danger); font-weight:600;' : '' }}">
                                @if ($late)<i class="fas fa-exclamation-circle"></i>@endif
                                {{ $p->planned_end_date?->format('d/m/Y') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td class="muted" style="padding:2rem; text-align:center;">Aucun chantier actif.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        @endisset

        <div style="display:flex; flex-direction:column; gap:1rem;">

            {{-- Dernières demandes --}}
            @isset($recentRequests)
            <div class="card" style="margin:0;">
                <h3 style="margin:0 0 .75rem; font-size:1.05rem;"><i class="fas fa-inbox" style="color:var(--c-primary); margin-right:.5rem;"></i>Dernières demandes</h3>
                @forelse ($recentRequests as $r)
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:.75rem; padding:.6rem 0; border-top:1px solid var(--c-border);">
                        <div>
                            <a href="{{ route('admin.quote-requests.show', $r) }}" style="font-weight:600; color:var(--c-text); text-decoration:none;">{{ $r->reference }}</a>
                            <div class="muted" style="font-size:.8rem;">{{ $r->client?->display_name ?? $r->name }} · {{ $r->service?->name }} · {{ $r->created_at->diffForHumans() }}</div>
                        </div>
                        <x-status-badge :status="$r->status" />
                    </div>
                @empty
                    <p class="muted" style="margin:0;">Aucune demande.</p>
                @endforelse
            </div>
            @endisset

            {{-- Devis expirant --}}
            @isset($expiringQuotes)
            <div class="card" style="margin:0; {{ $expiringQuotes->isNotEmpty() ? 'border-left:4px solid #f59e0b;' : '' }}">
                <h3 style="margin:0 0 .75rem; font-size:1.05rem;"><i class="fas fa-hourglass-half" style="color:#f59e0b; margin-right:.5rem;"></i>Devis expirant sous 7 jours</h3>
                @forelse ($expiringQuotes as $q)
                    <div style="display:flex; justify-content:space-between; gap:.75rem; padding:.6rem 0; border-top:1px solid var(--c-border);">
                        <div>
                            <a href="{{ route('admin.quotes.show', $q) }}" style="font-weight:600; color:var(--c-text); text-decoration:none;">{{ $q->reference }}</a>
                            <div class="muted" style="font-size:.8rem;">{{ $q->client?->display_name }}</div>
                        </div>
                        <div style="text-align:right; font-size:.85rem;">
                            <strong>{{ \App\Models\Quote::money($q->total) }}</strong>
                            <div class="muted">{{ $q->valid_until->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <p class="muted" style="margin:0;">Aucun devis proche de l'expiration.</p>
                @endforelse
            </div>
            @endisset
        </div>
    </div>
</div>
@endsection