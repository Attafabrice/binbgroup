@extends('layouts.admin')

@section('title', $service->exists ? 'Service : '.$service->name : 'Nouveau service')
@section('nav') @include('admin._nav') @endsection

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">

    {{-- ========================================== --}}
    {{-- En-tête de la page                        --}}
    {{-- ========================================== --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="margin: 0; font-size: 1.25rem; color: var(--c-text);">
            <i class="fas fa-concierge-bell" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            {{ $service->exists ? 'Modifier le service' : 'Créer un nouveau service' }}
        </h2>
        <a class="btn btn-ghost" href="{{ route('admin.services.index') }}">
            <i class="fas fa-arrow-left" style="margin-right: 0.35rem;"></i> Retour
        </a>
    </div>

    {{-- ========================================== --}}
    {{-- Informations générales                    --}}
    {{-- ========================================== --}}
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--c-text); border-bottom: 1px solid var(--c-border); padding-bottom: 0.75rem;">
            <i class="fas fa-info-circle" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
            Informations
        </h3>
        
        <form method="POST" enctype="multipart/form-data"
              action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
            @csrf
            @if ($service->exists) @method('PUT') @endif
            
            <div class="grid-2">
                <div class="form-group">
                    <label>Nom du service</label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}" required>
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>Phrase d'accroche</label>
                    <input type="text" name="lead" value="{{ old('lead', $service->lead) }}">
                    @error('lead') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4">{{ old('description', $service->description) }}</textarea>
            </div>
            
            <div class="form-group" style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius);">
                <label>Image (JPG/PNG/WEBP, 3 Mo)</label>
                @if ($service->image_url) 
                    <div style="margin-bottom: 0.75rem;">
                        <img src="{{ $service->image_url }}" alt="" style="height: 80px; border-radius: var(--radius); border: 1px solid var(--c-border); object-fit: cover;"> 
                    </div>
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" style="background: #fff;">
                @error('image') <p class="error">{{ $message }}</p> @enderror
            </div>
            
            <label class="check" style="margin-bottom: 1.5rem;">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> 
                <span style="font-weight: 500;">Visible sur le site public</span>
            </label>
            
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save" style="margin-right: 0.35rem;"></i> Enregistrer
            </button>
        </form>
    </div>

    @if ($service->exists)

        {{-- ========================================== --}}
        {{-- Champs du formulaire                      --}}
        {{-- ========================================== --}}
        <div class="card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden;">
            <div style="padding: 1.25rem 1.25rem 0;">
                <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
                    <i class="fas fa-list-alt" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                    Champs du formulaire de demande
                </h3>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table" style="margin: 0;">
                    <thead>
                        <tr style="background: var(--c-bg);">
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center; width: 100px;">Ordre</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Libellé</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Type</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Obligatoire</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($service->fields as $f)
                        <tr style="border-bottom: 1px solid var(--c-border);">
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.25rem; justify-content: center;">
                                    <form method="POST" action="{{ route('admin.services.fields.move', [$service, $f, 'up']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->first) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->first ? 'opacity: 0.3;' : '' }}"><i class="fas fa-arrow-up"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.services.fields.move', [$service, $f, 'down']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->last) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->last ? 'opacity: 0.3;' : '' }}"><i class="fas fa-arrow-down"></i></button>
                                    </form>
                                </div>
                            </td>
                            <td style="padding: 1rem; font-weight: 500;">{{ $f->label }}</td>
                            <td style="padding: 1rem;"><span class="badge badge-gray">{{ $f->type->getLabel() }}</span></td>
                            <td style="padding: 1rem; text-align: center;">
                                @if($f->is_required)
                                    <span class="badge badge-danger">Oui</span>
                                @else
                                    <span class="muted">Non</span>
                                @endif
                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <details style="display: inline-block; text-align: left;">
                                    <summary style="cursor: pointer; color: var(--c-primary); font-size: 0.85rem; font-weight: 500;">Modifier</summary>
                                    <div style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius); margin-top: 0.5rem; border: 1px solid var(--c-border); min-width: 300px;">
                                        <form method="POST" action="{{ route('admin.services.fields.update', [$service, $f]) }}">
                                            @csrf @method('PUT')
                                            <div class="form-group">
                                                <label style="font-size: 0.85rem;">Libellé</label>
                                                <input type="text" name="label" value="{{ $f->label }}" required style="background: #fff;">
                                            </div>
                                            <div class="form-group">
                                                <label style="font-size: 0.85rem;">Type</label>
                                                <select name="type" style="background: #fff;">
                                                    @foreach ($types as $t) 
                                                        <option value="{{ $t->value }}" @selected($f->type === $t)>{{ $t->getLabel() }}</option> 
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label style="font-size: 0.85rem;">Options</label>
                                                <textarea name="options" rows="3" placeholder="Choix, un par ligne (liste de choix uniquement)" style="background: #fff;">{{ implode("\n", $f->options ?? []) }}</textarea>
                                            </div>
                                            <label class="check" style="margin-bottom: 0.5rem;">
                                                <input type="checkbox" name="is_required" value="1" @checked($f->is_required)> Obligatoire
                                            </label>
                                            <button class="btn btn-primary" type="submit" style="font-size: 0.85rem; width: 100%;">Enregistrer</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.services.fields.destroy', [$service, $f]) }}" onsubmit="return confirm('Supprimer ce champ ?')" style="margin-top: 0.5rem;">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; width: 100%; color: var(--c-danger); border-color: var(--c-danger);">Supprimer</button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 2rem; text-align: center; color: var(--c-muted);">Aucun champ configuré.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="padding: 1.25rem; background: #f8fafc; border-top: 1px solid var(--c-border);">
                <h4 style="margin-bottom: 1rem; font-size: 0.95rem; color: var(--c-text);">Ajouter un champ</h4>
                <form method="POST" action="{{ route('admin.services.fields.store', $service) }}">
                    @csrf
                    <div class="inline-form" style="margin-bottom: 0.75rem;">
                        <input type="text" name="label" placeholder="Libellé du champ" required style="flex: 1; min-width: 200px;">
                        <select name="type" style="min-width: 150px;">
                            @foreach ($types as $t) <option value="{{ $t->value }}">{{ $t->getLabel() }}</option> @endforeach
                        </select>
                        <label class="check" style="margin: 0; background: #fff; padding: 0.5rem 0.75rem; border-radius: var(--radius); border: 1px solid var(--c-border);">
                            <input type="checkbox" name="is_required" value="1"> Obligatoire
                        </label>
                    </div>
                    <div class="form-group">
                        <textarea name="options" rows="2" placeholder="Choix, un par ligne (liste de choix uniquement)"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Ajouter le champ
                    </button>
                </form>
                @foreach (['label', 'type', 'options'] as $f) @error($f) <p class="error">{{ $message }}</p> @enderror @endforeach
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- Étapes types des projets                  --}}
        {{-- ========================================== --}}
        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="padding: 1.25rem 1.25rem 0;">
                <h3 style="margin-bottom: 1rem; font-size: 1.1rem; color: var(--c-text);">
                    <i class="fas fa-tasks" style="color: var(--c-primary); margin-right: 0.5rem;"></i>
                    Étapes types des projets
                </h3>
            </div>

            <div style="overflow-x: auto;">
                <table class="table" style="margin: 0;">
                    <thead>
                        <tr style="background: var(--c-bg);">
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center; width: 100px;">Ordre</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border);">Étape</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: center;">Poids</th>
                            <th style="padding: 1rem; border-bottom: 1px solid var(--c-border); text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($service->stepTemplates as $s)
                        <tr style="border-bottom: 1px solid var(--c-border);">
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.25rem; justify-content: center;">
                                    <form method="POST" action="{{ route('admin.services.steps.move', [$service, $s, 'up']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->first) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->first ? 'opacity: 0.3;' : '' }}"><i class="fas fa-arrow-up"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.services.steps.move', [$service, $s, 'down']) }}" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-ghost" type="submit" @disabled($loop->last) style="padding: 0.25rem 0.5rem; font-size: 1rem; line-height: 1; {{ $loop->last ? 'opacity: 0.3;' : '' }}"><i class="fas fa-arrow-down"></i></button>
                                    </form>
                                </div>
                            </td>
                            <td style="padding: 1rem; font-weight: 500;">{{ $s->name }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <span class="badge badge-primary">{{ $s->weight }}</span>
                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <details style="display: inline-block; text-align: left;">
                                    <summary style="cursor: pointer; color: var(--c-primary); font-size: 0.85rem; font-weight: 500;">Modifier</summary>
                                    <div style="background: var(--c-bg); padding: 1rem; border-radius: var(--radius); margin-top: 0.5rem; border: 1px solid var(--c-border); min-width: 250px;">
                                        <form method="POST" action="{{ route('admin.services.steps.update', [$service, $s]) }}" class="inline-form">
                                            @csrf @method('PUT')
                                            <input type="text" name="name" value="{{ $s->name }}" required style="background: #fff; flex: 1;">
                                            <input type="number" name="weight" value="{{ $s->weight }}" min="1" max="100" style="width: 80px; background: #fff;" required>
                                            <button class="btn btn-primary" type="submit" style="font-size: 0.85rem;">OK</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.services.steps.destroy', [$service, $s]) }}" onsubmit="return confirm('Supprimer cette étape type ?')" style="margin-top: 0.5rem;">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-ghost" type="submit" style="font-size: 0.85rem; width: 100%; color: var(--c-danger); border-color: var(--c-danger);">Supprimer</button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="padding: 2rem; text-align: center; color: var(--c-muted);">Aucune étape type : les projets de ce service naîtront vides.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="padding: 1.25rem; background: #f8fafc; border-top: 1px solid var(--c-border);">
                @php $total = $service->stepTemplates->sum('weight'); @endphp
                <p style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--c-muted);">
                    Total des poids : <strong style="color: var(--c-text);">{{ $total }}</strong>.
                    @if ($service->stepTemplates->isNotEmpty() && $total !== 100)
                        <span style="color: var(--c-danger); font-weight: 600; margin-left: 0.5rem;">
                            <i class="fas fa-exclamation-triangle"></i> Attention : l'avancement sera faussé, le total devrait faire 100.
                        </span>
                    @endif
                </p>

                <h4 style="margin-bottom: 1rem; font-size: 0.95rem; color: var(--c-text);">Ajouter une étape type</h4>
                <form method="POST" action="{{ route('admin.services.steps.store', $service) }}" class="inline-form">
                    @csrf
                    <input type="text" name="name" placeholder="Nouvelle étape" required style="flex: 1; min-width: 200px;">
                    <input type="number" name="weight" placeholder="Poids" value="10" min="1" max="100" style="width: 100px;" required>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-plus" style="margin-right: 0.35rem;"></i> Ajouter
                    </button>
                </form>
                @foreach (['name', 'weight'] as $f) @error($f) <p class="error">{{ $message }}</p> @enderror @endforeach
            </div>
        </div>
    @endif

</div>
@endsection