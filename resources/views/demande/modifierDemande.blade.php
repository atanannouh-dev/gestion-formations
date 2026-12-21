<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une demande — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')
    <main class="page-shell">
        <span class="eyebrow">Mettez à jour votre dossier</span>
        <h1>Modifier une demande</h1>
        <form class="form-card" action="{{ route('demandes.update', $demande->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nom_complet">Nom complet</label>
            <input id="nom_complet" type="text" name="nom_complet"
                value="{{ old('nom_complet', $demande->nom_complet) }}">
            @error('nom_complet')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="date_demande">Date de la demande</label>
            <input id="date_demande" type="date" name="date_demande"
                value="{{ old('date_demande', $demande->date_demande) }}">
            @error('date_demande')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="statut">Statut</label>
            <select id="statut" name="statut">
                <option value="En attente" @selected(old('statut', $demande->statut) === 'En attente')>En attente</option>
                <option value="Acceptée" @selected(old('statut', $demande->statut) === 'Acceptée')>Acceptée</option>
                <option value="Refusée" @selected(old('statut', $demande->statut) === 'Refusée')>Refusée</option>
            </select>
            @error('statut')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="id_formation">Formation</label>
            <select id="id_formation" name="id_formation">
                @foreach ($formations as $f)
                    <option value="{{ $f->id }}"
                        @selected((string) old('id_formation', $demande->id_formation) === (string) $f->id)>
                        {{ $f->titre }}
                    </option>
                @endforeach
            </select>
            @error('id_formation')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="submit">Enregistrer les modifications</button>
                <a class="button button-secondary" href="{{ route('demandes') }}">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
