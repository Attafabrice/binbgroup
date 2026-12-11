@extends('layouts.client')
@section('title', 'Mes documents')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Tableau de bord', 'url' => route('client.dashboard'), 'icon' => 'fa-home'],
    ['label' => 'Mes documents'],
]" />
<div class="card">
    <table class="table">
        <tr>
            <th>Document</th>
            <th>Type</th>
            <th>Concerne</th>
            <th>Date</th>
            <th></th>
        </tr>
        @forelse ($docs as $d)
        <tr>
            <td>
                <strong>{{ $d->title }}</strong><br>
                <span class="muted" style="font-size: 0.85rem;">{{ $d->original_name }}</span>
            </td>
            <td>{{ $d->type->getLabel() }}</td>
            <td>{{ $d->source_label }}</td>
            <td>{{ ($d->visible_at ?? $d->created_at)->format('d/m/Y') }}</td>
            <td style="text-align: right;">
                <a class="btn btn-ghost" href="{{ route('files.document', $d) }}" target="_blank">
                    <i class="fas fa-download" style="margin-right: 0.35rem;"></i> Télécharger
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="muted" style="text-align: center; padding: 2rem;">
                Aucun document pour le moment.
            </td>
        </tr>
        @endforelse
    </table>
</div>
<div style="margin-top: 1rem;">{{ $docs->links() }}</div>
@endsection