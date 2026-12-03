@extends('layouts.admin')
@section('title', 'Documents')
@section('nav') @include('admin._nav') @endsection

@section('content')
<form method="GET" class="card inline-form" style="margin-bottom: 1rem;">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Titre ou fichier">
    <select name="type">
        <option value="">Tous types</option>
        @foreach ($types as $t)
            <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ $t->getLabel() }}</option>
        @endforeach
    </select>
    <select name="visible">
        <option value="">Toute visibilité</option>
        <option value="1" @selected(request('visible') === '1')>Visibles client</option>
        <option value="0" @selected(request('visible') === '0')>Internes</option>
    </select>
    <button class="btn btn-primary">
        <i class="fas fa-filter" style="margin-right: 0.35rem;"></i> Filtrer
    </button>
    <a class="btn btn-ghost" href="{{ route('admin.documents.index') }}">Réinitialiser</a>
</form>

<div class="card">
    <table class="table">
        <tr>
            <th>Document</th>
            <th>Type</th>
            <th>Rattaché à</th>
            <th>Client</th>
            <th>Visibilité</th>
            <th>Ajouté le</th>
        </tr>
        @forelse ($docs as $d)
        <tr>
            <td>
                @can('view', $d)
                    <a href="{{ route('files.document', $d) }}" target="_blank">
                        <i class="fas fa-file-alt" style="color: var(--c-primary); margin-right: 0.35rem;"></i>
                        <strong>{{ $d->title }}</strong>
                    </a>
                @else
                    <span class="muted" title="Accès non autorisé pour ce type de document">
                        <i class="fas fa-lock" style="margin-right: 0.35rem;"></i>
                        {{ $d->title }}
                    </span>
                @endcan
                <br>
                <span class="muted" style="font-size: 0.85rem;">{{ $d->original_name }}</span>
            </td>
            <td>{{ $d->type->getLabel() }}</td>
            <td>{{ $d->source_label }}</td>
            <td>{{ $d->client?->display_name ?? '—' }}</td>
            <td>
                <span class="badge {{ $d->is_visible_to_client ? 'badge-success' : 'badge-gray' }}">
                    {{ $d->is_visible_to_client ? 'Visible' : 'Interne' }}
                </span>
            </td>
            <td class="muted">{{ $d->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="muted" style="text-align: center; padding: 2rem;">
                Aucun document.
            </td>
        </tr>
        @endforelse
    </table>
</div>
<div style="margin-top: 1rem;">{{ $docs->links() }}</div>
@endsection