@extends('layouts.admin')

@section('title', 'Projet '.$p->reference)
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">
    <x-breadcrumb :items="[
        ['label' => 'Tableau de bord', 'url' => route('admin.dashboard'), 'icon' => 'fa-home'],
        ['label' => 'Projets', 'url' => route('admin.projects.index')],
        ['label' => $p->reference],
    ]" />

    {{-- ========================================================= --}}
    {{-- En-tête du projet --}}
    {{-- ========================================================= --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="actions" style="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="margin-bottom: 0.5rem;">
                    <x-status-badge :status="$p->status" />
                </div>
                <h2 style="margin: 0 0 0.25rem; font-size: 1.3rem; color: var(--c-text);">
                    {{ $p->client?->display_name }}
                </h2>
                <p class="muted" style="margin: 0; font-size: 0.9rem;">
                    <i class="fas fa-concierge-bell" style="margin-right: 0.35rem;"></i>
                    {{ $p->service?->name }}
                    @if ($p->quote) @can('view_quote') · devis <a href="{{ route('admin.quotes.show', $p->quote) }}">{{ $p->quote->reference }}</a> ({{ \App\Models\Quote::money($p->quote->total) }} TTC) @endcan @endif
                </p>
            </div>
            <a class="btn btn-ghost" href="{{ route('admin.projects.index') }}">
                <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
            </a>
        </div>

        <div style="margin-top: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <span class="muted" style="font-weight: 500;">Avancement du projet</span>
                <strong style="color: var(--c-primary); font-size: 1.1rem;">{{ $p->progress }} %</strong>
            </div>
            <div class="progress" style="width: 100%; height: 10px;">
                <span style="width: {{ $p->progress }}%"></span>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- Informations --}}
    {{-- ========================================================= --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-info-circle" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Informations
        </h3>

        @can('update', $p)
            <form method="POST" action="{{ route('admin.projects.update', $p) }}">
                @csrf
                @method('PUT')
                <div class="grid-2">
                    <div class="form-group">
                        <label>Titre</label>
                        <input type="text" name="title" value="{{ old('title', $p->title) }}" required>
                        @error('title') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Lieu</label>
                        <input type="text" name="location" value="{{ old('location', $p->location) }}">
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="status">
                            @foreach ($statuses as $s)
                                <option value="{{ $s->value }}" @selected(old('status', $p->status->value) === $s->value)>{{ $s->getLabel() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Responsable</label>
                        <select name="manager_id">
                            <option value="">— aucun —</option>
                            @foreach ($managers as $m)
                                <option value="{{ $m->id }}" @selected((int) old('manager_id', $p->manager_id) === $m->id)>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Début</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $p->start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label>Fin prévue</label>
                        <input type="date" name="planned_end_date" value="{{ old('planned_end_date', $p->planned_end_date?->format('Y-m-d')) }}">
                        @error('planned_end_date') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Fin réelle</label>
                        <input type="date" name="actual_end_date" value="{{ old('actual_end_date', $p->actual_end_date?->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ old('description', $p->description) }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
                </button>
            </form>
        @else
            <div style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius);">
                <p style="margin: 0; white-space: pre-line;">{{ $p->description ?: 'Aucune description.' }}</p>
            </div>
        @endcan
    </div>

    {{-- ========================================================= --}}
    {{-- Étapes --}}
    {{-- ========================================================= --}}
    <div class="card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem 0;">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
                <i class="fas fa-tasks" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                Étapes
            </h3>
        </div>

        <div style="overflow-x: auto;">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr style="background: var(--c-bg);">
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Étape</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Poids</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Statut</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Date prévue</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Visible client</th>
                        <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($p->steps as $s)
                        @php $done = $s->status === \App\Enums\StepStatus::Termine; @endphp
                        <tr @class(['step-done' => $done]) style="border-bottom: 1px solid var(--c-border);">
                            @can('manageSteps', $p)
                                <td style="padding: 1rem; font-weight: 500;">{{ $s->name }}</td>
                                <td style="padding: 1rem; text-align: center;"><span class="badge badge-primary">{{ $s->weight }}</span></td>
                                @if ($done)
                                    <td style="padding: 1rem;"><x-status-badge :status="$s->status" /></td>
                                    <td style="padding: 1rem; color: var(--c-muted);">{{ $s->planned_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td style="padding: 1rem; text-align: center;">
                                        @if($s->is_visible_to_client)
                                            <i class="fas fa-eye" style="color: var(--c-success);"></i>
                                        @else
                                            <i class="fas fa-eye-slash" style="color: var(--c-muted);"></i>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem; text-align: right;" class="muted">Terminée le {{ $s->completed_at?->format('d/m/Y') }}</td>
                                @else
                                    <form method="POST" action="{{ route('admin.projects.steps.update', [$p, $s]) }}" id="step-{{ $s->id }}">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    <td style="padding: 1rem;">
                                        <select name="status" form="step-{{ $s->id }}" style="padding: 0.4rem; font-size: 0.85rem;">
                                            @foreach ($stepStatuses as $ss)
                                                <option value="{{ $ss->value }}" @selected($s->status === $ss)>{{ $ss->getLabel() }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <input type="date" name="planned_date" form="step-{{ $s->id }}" value="{{ $s->planned_date?->format('Y-m-d') }}" style="padding: 0.4rem; font-size: 0.85rem;">
                                    </td>
                                    <td style="padding: 1rem; text-align: center;">
                                        <input type="checkbox" name="is_visible_to_client" value="1" form="step-{{ $s->id }}" @checked($s->is_visible_to_client)>
                                    </td>
                                    <td style="padding: 1rem; text-align: right;">
                                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                            <button class="btn btn-ghost" form="step-{{ $s->id }}" style="font-size: 0.85rem;">OK</button>
                                            <form method="POST" action="{{ route('admin.projects.steps.destroy', [$p, $s]) }}" onsubmit="return confirm('Supprimer cette étape ?')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-ghost" style="font-size: 0.85rem; color: var(--c-danger); border-color: var(--c-danger);">×</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            @else
                                <td style="padding: 1rem; font-weight: 500;">{{ $s->name }}</td>
                                <td style="padding: 1rem; text-align: center;"><span class="badge badge-primary">{{ $s->weight }}</span></td>
                                <td style="padding: 1rem;"><x-status-badge :status="$s->status" /></td>
                                <td style="padding: 1rem; color: var(--c-muted);">{{ $s->planned_date?->format('d/m/Y') }}</td>
                                <td style="padding: 1rem; text-align: center;">
                                    @if($s->is_visible_to_client)
                                        <i class="fas fa-eye" style="color: var(--c-success);"></i>
                                    @else
                                        <i class="fas fa-eye-slash" style="color: var(--c-muted);"></i>
                                    @endif
                                </td>
                                <td></td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 2rem; text-align: center; color: var(--c-muted);">Aucune étape.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 1.25rem; background: #f8fafc; border-top: 1px solid var(--c-border);">
            <p class="muted" style="margin-bottom: 1rem; font-size: 0.9rem;">
                Total des poids : <strong style="color: var(--c-text);">{{ $p->steps->sum('weight') }}</strong> <span style="opacity: 0.7;">(idéalement 100)</span>
            </p>

            @can('manageSteps', $p)
                <form method="POST" action="{{ route('admin.projects.steps.store', $p) }}" class="inline-form">
                    @csrf
                    <input type="text" name="name" placeholder="Nouvelle étape" required style="flex: 1; min-width: 200px;">
                    <input type="number" name="weight" placeholder="Poids" value="10" min="1" max="100" style="width: 90px;" required>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Ajouter
                    </button>
                </form>
                @foreach (['name', 'weight'] as $f)
                    @error($f) <p class="error" style="margin-top: 0.5rem;">{{ $message }}</p> @enderror
                @endforeach
            @endcan
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- Journal du chantier --}}
    {{-- ========================================================= --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-book" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Journal du chantier
        </h3>

        @can('publishUpdate', $p)
            <form method="POST" action="{{ route('admin.projects.journal.store', $p) }}" style="margin-bottom: 2rem; background: #f8fafc; padding: 1.25rem; border-radius: var(--radius); border: 1px solid var(--c-border);">
                @csrf
                <h4 style="margin-bottom: 1rem; font-size: 1rem; color: var(--c-text);">Publier une actualité</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Titre</label>
                        <input type="text" name="title" value="{{ old('title') }}" required style="background: #fff;">
                        @error('title') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Étape liée (facultatif)</label>
                        <select name="project_step_id" style="background: #fff;">
                            <option value="">— aucune —</option>
                            @foreach ($p->steps as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Contenu</label>
                    <textarea name="content" rows="3" style="background: #fff;">{{ old('content') }}</textarea>
                </div>
                <label class="check">
                    <input type="checkbox" name="is_visible_to_client" value="1" checked>
                    Visible par le client
                </label>
                <button class="btn btn-primary" type="submit" style="margin-top: 0.5rem;">
                    <i class="fas fa-paper-plane" style="margin-right: 0.35rem;"></i> Publier
                </button>
            </form>
        @endcan

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse ($p->updates as $u)
                <div class="entry" style="border: 1px solid var(--c-border); border-radius: var(--radius); padding: 1.25rem; background: #fff;">
                    <div class="actions" style="justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                        <strong style="font-size: 1.05rem; color: var(--c-text);">{{ $u->title }}</strong>
                        <span class="muted" style="font-size: 0.85rem; text-align: right;">
                            {{ $u->created_at->format('d/m/Y H:i') }} · {{ $u->author?->name }}<br>
                            @if ($u->step)
                                <span class="badge badge-gray" style="font-size: 0.75rem; margin-top: 0.25rem;">{{ $u->step->name }}</span>
                            @endif
                            · <span style="color: {{ $u->is_visible_to_client ? 'var(--c-success)' : 'var(--c-muted)' }}; font-weight: 600;">{{ $u->is_visible_to_client ? 'Visible client' : 'Interne' }}</span>
                        </span>
                    </div>
                    @if ($u->content)
                        <p style="margin-bottom: 1rem; color: var(--c-text); line-height: 1.6;">{{ $u->content }}</p>
                    @endif

                    @can('publishUpdate', $p)
                        <details style="margin-top: 0.5rem;">
                            <summary style="font-size: 0.85rem;">Modifier</summary>
                            <div style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius); margin-top: 0.5rem;">
                                <form method="POST" action="{{ route('admin.projects.journal.update', [$p, $u]) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <input type="text" name="title" value="{{ $u->title }}" required style="background: #fff;">
                                    </div>
                                    <div class="form-group">
                                        <select name="project_step_id" style="background: #fff;">
                                            <option value="">— aucune étape —</option>
                                            @foreach ($p->steps as $s)
                                                <option value="{{ $s->id }}" @selected($u->project_step_id === $s->id)>{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <textarea name="content" rows="3" style="background: #fff;">{{ $u->content }}</textarea>
                                    </div>
                                    <label class="check">
                                        <input type="checkbox" name="is_visible_to_client" value="1" @checked($u->is_visible_to_client)>
                                        Visible par le client
                                    </label>
                                    <button class="btn btn-primary" type="submit" style="font-size: 0.85rem;">Enregistrer</button>
                                </form>
                                <form method="POST" action="{{ route('admin.projects.journal.destroy', [$p, $u]) }}" onsubmit="return confirm('Supprimer cette actualité ?')" style="margin-top: 0.5rem;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; color: var(--c-danger); border-color: var(--c-danger);">Supprimer</button>
                                </form>
                            </div>
                        </details>
                    @endcan
                </div>
            @empty
                <p class="muted" style="text-align: center; padding: 2rem;">Aucune actualité pour le moment.</p>
            @endforelse
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- Photos --}}
    {{-- ========================================================= --}}
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-images" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Photos du chantier
        </h3>

        @can('managePhotos', $p)
            <form method="POST" action="{{ route('admin.projects.photos.store', $p) }}" enctype="multipart/form-data" style="margin-bottom: 2rem; background: #f8fafc; padding: 1.25rem; border-radius: var(--radius); border: 1px solid var(--c-border);">
                @csrf
                <h4 style="margin-bottom: 1rem; font-size: 1rem; color: var(--c-text);">Ajouter des photos</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Photos (10 max, JPG/PNG/WEBP, 10 Mo)</label>
                        <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" required style="background: #fff;">
                        @error('photos') <p class="error">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label>Légende</label>
                        <input type="text" name="caption" value="{{ old('caption') }}" style="background: #fff;">
                    </div>
                </div>
                <div class="inline-form">
                    <select name="project_step_id" style="background: #fff;">
                        <option value="">— aucune étape —</option>
                        @foreach ($p->steps as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <label class="check" style="margin: 0;">
                        <input type="checkbox" name="is_visible_to_client" value="1" checked>
                        Visible par le client
                    </label>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-upload" style="margin-right: 0.35rem;"></i> Téléverser
                    </button>
                </div>
            </form>
        @endcan

        <div class="photo-grid">
            @forelse ($p->photos as $ph)
                <div class="photo" style="border: 1px solid var(--c-border); border-radius: var(--radius); padding: 0.75rem; background: #fff;">
                    <a href="{{ route('files.photo', $ph) }}" target="_blank">
                        <img src="{{ route('files.photo', $ph) }}" alt="{{ $ph->caption }}" loading="lazy" style="border-radius: calc(var(--radius) - 2px);">
                    </a>
                    <p class="muted" style="margin-top: 0.5rem; margin-bottom: 0.5rem; font-size: 0.85rem;">
                        {{ $ph->caption ?: 'Sans légende' }}<br>
                        <span style="color: {{ $ph->is_visible_to_client ? 'var(--c-success)' : 'var(--c-muted)' }};">
                            {{ $ph->is_visible_to_client ? 'Visible client' : 'Interne' }}
                        </span>
                    </p>
                    @can('managePhotos', $p)
                        <details>
                            <summary style="font-size: 0.85rem;">Modifier</summary>
                            <div style="background: var(--c-bg); padding: 0.75rem; border-radius: var(--radius); margin-top: 0.5rem;">
                                <form method="POST" action="{{ route('admin.projects.photos.update', [$p, $ph]) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="caption" value="{{ $ph->caption }}" placeholder="Légende" style="background: #fff; margin-bottom: 0.5rem;">
                                    <select name="project_step_id" style="background: #fff; margin-bottom: 0.5rem;">
                                        <option value="">— aucune étape —</option>
                                        @foreach ($p->steps as $s)
                                            <option value="{{ $s->id }}" @selected($ph->project_step_id === $s->id)>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                    <label class="check" style="margin-bottom: 0.5rem;">
                                        <input type="checkbox" name="is_visible_to_client" value="1" @checked($ph->is_visible_to_client)>
                                        Visible client
                                    </label>
                                    <button class="btn btn-primary" type="submit" style="font-size: 0.85rem; width: 100%;">OK</button>
                                </form>
                                <form method="POST" action="{{ route('admin.projects.photos.destroy', [$p, $ph]) }}" onsubmit="return confirm('Supprimer cette photo ?')" style="margin-top: 0.5rem;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; width: 100%; color: var(--c-danger); border-color: var(--c-danger);">Supprimer</button>
                                </form>
                            </div>
                        </details>
                    @endcan
                </div>
            @empty
                <p class="muted" style="text-align: center; padding: 2rem; grid-column: 1 / -1;">Aucune photo pour le moment.</p>
            @endforelse
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- Documents                                 --}}
    {{-- ========================================================= --}}
    @can('viewAny', App\Models\Document::class)
    <div class="card" style="margin-top: 1rem;">
        <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-folder-open" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Documents
        </h3>

        @can('create', App\Models\Document::class)
        <form method="POST" action="{{ route('admin.projects.documents.store', $p) }}" enctype="multipart/form-data" style="margin-bottom: 1rem; background: #f8fafc; padding: 1.25rem; border-radius: var(--radius); border: 1px solid var(--c-border);">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="title" value="{{ old('title') }}" required style="background: #fff;">
                    @error('title') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required style="background: #fff;">
                        @foreach (\App\Enums\DocumentType::cases() as $t)
                            @continue($t === \App\Enums\DocumentType::Devis)
                            <option value="{{ $t->value }}" @selected(old('type') === $t->value)>{{ $t->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="form-group">
                <label>Fichier (PDF, image, Word, Excel, 20 Mo max)</label>
                <input type="file" name="file" required style="background: #fff;">
                @error('file') <p class="error">{{ $message }}</p> @enderror
            </div>
            <label class="check">
                <input type="checkbox" name="is_visible_to_client" value="1">
                Visible par le client
            </label>
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-upload" style="margin-right: 0.35rem;"></i> Téléverser
            </button>
        </form>
        @endcan

        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @forelse ($p->documents as $d)
            <div class="entry" style="border: 1px solid var(--c-border); border-radius: var(--radius); padding: 0.75rem 1rem; background: #fff;">
                <div class="actions" style="justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <span>
                        <a href="{{ route('files.document', $d) }}" target="_blank" style="color: var(--c-text); text-decoration: none;">
                            <i class="fas fa-file-alt" style="color: var(--c-primary); margin-right: 0.35rem;"></i>
                            <strong>{{ $d->title }}</strong>
                        </a>
                        <span class="muted" style="font-size: 0.85rem;">
                            · {{ $d->type->getLabel() }} · {{ $d->original_name }} · {{ number_format($d->size / 1024, 0, ',', ' ') }} Ko
                        </span>
                    </span>
                    <span class="badge {{ $d->is_visible_to_client ? 'badge-success' : 'badge-gray' }}">
                        {{ $d->is_visible_to_client ? 'Visible client' : 'Interne' }}
                    </span>
                </div>
                @can('update', $d) @if ($d->type !== \App\Enums\DocumentType::Devis)
                <details style="margin-top: 0.5rem;">
                    <summary style="font-size: 0.85rem; cursor: pointer;">Modifier</summary>
                    <div style="background: var(--c-bg); padding: 0.75rem; border-radius: var(--radius); margin-top: 0.5rem;">
                        <form method="POST" action="{{ route('admin.documents.update', $d) }}">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $d->title }}" required style="background: #fff; margin-bottom: 0.5rem; width: 100%;">
                            <select name="type" style="background: #fff; margin-bottom: 0.5rem; width: 100%;">
                                @foreach (\App\Enums\DocumentType::cases() as $t)
                                    @continue($t === \App\Enums\DocumentType::Devis)
                                    <option value="{{ $t->value }}" @selected($d->type === $t)>{{ $t->getLabel() }}</option>
                                @endforeach
                            </select>
                            <label class="check" style="margin-bottom: 0.5rem;">
                                <input type="checkbox" name="is_visible_to_client" value="1" @checked($d->is_visible_to_client)>
                                Visible par le client
                            </label>
                            <button class="btn btn-primary" type="submit" style="font-size: 0.85rem; width: 100%;">Enregistrer</button>
                        </form>
                        @can('delete', $d)
                        <form method="POST" action="{{ route('admin.documents.destroy', $d) }}" onsubmit="return confirm('Supprimer ce document ?')" style="margin-top: 0.5rem;">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; width: 100%; color: var(--c-danger); border-color: var(--c-danger);">Supprimer</button>
                        </form>
                        @endcan
                    </div>
                </details>
                @endif @endcan
            </div>
            @empty
                <p class="muted" style="margin: 0;">Aucun document.</p>
            @endforelse
        </div>
    </div>
    @endcan
</div>
@endsection