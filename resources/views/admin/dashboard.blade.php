@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">

    {{-- En-tête de bienvenue --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="margin: 0 0 0.25rem; font-size: 1.5rem; color: var(--c-text);">Bonjour, {{ auth()->user()->name }} 👋</h2>
            <p class="muted" style="margin: 0;">
                Voici un aperçu de l'activité de BinB' Group. Vous êtes connecté en tant que 
                <strong style="color: var(--c-primary);">{{ auth()->user()->getRoleNames()->implode(', ') }}</strong>.
            </p>
        </div>
        <div class="muted" style="font-size: 0.9rem;">
            <i class="far fa-calendar-alt" style="margin-right: 0.35rem;"></i> {{ now()->translatedFormat('l j F Y') }}
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- SECTION : COMMERCIAL (Devis & Demandes)   --}}
    {{-- ========================================== --}}
    @canany(['view_quote_request', 'view_quote'])
    <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.5rem;">
        <i class="fas fa-chart-line" style="color: var(--c-primary); margin-right: 0.5rem;"></i> Activité commerciale
    </h3>
    <div class="stats" style="margin-bottom: 2rem;">
        @can('view_quote_request')
            @php $newRequests = \App\Models\QuoteRequest::where('status', \App\Enums\QuoteRequestStatus::Nouvelle)->count(); @endphp
            <a href="{{ route('admin.quote-requests.index', ['status' => 'nouvelle']) }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Demandes de devis en attente</p>
                        <div class="stat"><strong>{{ $newRequests }}</strong></div>
                    </div>
                    <div style="background: #e0e7ff; color: #3730a3; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-inbox"></i>
                    </div>
                </div>
            </a>
        @endcan

        @can('view_quote')
            @php $pendingQuotes = \App\Models\Quote::where('status', \App\Enums\QuoteStatus::Envoye)->count(); @endphp
            <a href="{{ route('admin.quotes.index', ['status' => 'envoye']) }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Devis envoyés (en attente)</p>
                        <div class="stat"><strong>{{ $pendingQuotes }}</strong></div>
                    </div>
                    <div style="background: #dbeafe; color: #1e40af; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </a>
        @endcan
    </div>
    @endcanany

    {{-- ========================================== --}}
    {{-- SECTION : OPÉRATIONNEL (Projets)          --}}
    {{-- ========================================== --}}
    @can('view_project')
    <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.5rem;">
        <i class="fas fa-hard-hat" style="color: var(--c-primary); margin-right: 0.5rem;"></i> Chantiers en cours
    </h3>
    <div class="stats" style="margin-bottom: 2rem;">
        @php $activeProjects = \App\Models\Project::whereNotIn('status', [\App\Enums\ProjectStatus::Termine, \App\Enums\ProjectStatus::Annule])->count(); @endphp
        <a href="{{ route('admin.projects.index') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Projets actifs</p>
                    <div class="stat"><strong>{{ $activeProjects }}</strong></div>
                </div>
                <div style="background: #dcfce7; color: #166534; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </a>
    </div>
    @endcan

    {{-- ========================================== --}}
    {{-- SECTION : COMMUNICATION (Messages)        --}}
    {{-- ========================================== --}}
    @can('view_contact_message')
    <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.5rem;">
        <i class="fas fa-comments" style="color: var(--c-primary); margin-right: 0.5rem;"></i> Communication
    </h3>
    <div class="stats" style="margin-bottom: 2rem;">
        @php $unreadMessages = \App\Models\ContactMessage::whereNull('read_at')->count(); @endphp
        <a href="{{ route('admin.contact-messages.index') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block; border-left: 4px solid {{ $unreadMessages > 0 ? 'var(--c-danger)' : 'var(--c-border)' }};" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Messages non lus</p>
                    <div class="stat"><strong style="{{ $unreadMessages > 0 ? 'color: var(--c-danger);' : '' }}">{{ $unreadMessages }}</strong></div>
                </div>
                <div style="background: {{ $unreadMessages > 0 ? '#fee2e2' : '#f3f4f6' }}; color: {{ $unreadMessages > 0 ? '#991b1b' : '#6b7280' }}; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </a>
    </div>
    @endcan

    {{-- ========================================== --}}
    {{-- SECTION : ADMINISTRATION (Équipe)         --}}
    {{-- ========================================== --}}
    @role('super_admin')
    @can('view_user')
    <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.5rem;">
        <i class="fas fa-shield-alt" style="color: var(--c-primary); margin-right: 0.5rem;"></i> Administration
    </h3>
    <div class="stats" style="margin-bottom: 2rem;">
        @php 
            $activeUsers = \App\Models\User::where('is_active', true)->count();
            $totalClients = \App\Models\Client::count();
        @endphp
        <a href="{{ route('admin.users.index') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Utilisateurs actifs</p>
                    <div class="stat"><strong>{{ $activeUsers }}</strong></div>
                </div>
                <div style="background: #e0e7ff; color: #3730a3; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </a>
        
        @can('view_client')
        <a href="{{ route('admin.clients.index') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; display: block;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p class="muted" style="margin: 0 0 0.5rem; font-size: 0.9rem;">Total clients</p>
                    <div class="stat"><strong>{{ $totalClients }}</strong></div>
                </div>
                <div style="background: #fef3c7; color: #92400e; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
        </a>
        @endcan
    </div>
    @endcan
    @endrole

</div>
@endsection