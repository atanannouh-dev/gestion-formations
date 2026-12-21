
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une formation — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')
    <main class="page-shell">
        <span class="eyebrow">Mettez à jour le catalogue</span>
        <h1>Modifier une formation</h1>
        <form class="form-card" method="POST" action="{{ route('updateFormation', $formation->id) }}">
            @csrf
            @method('PUT')

            <label for="titre">Titre</label>
            <input id="titre" type="text" name="titre"
                value="{{ old('titre', $formation->titre) }}">
            @error('titre')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="prix">Prix</label>
            <input id="prix" type="number" name="prix" min="0" step="0.01"
                value="{{ old('prix', $formation->prix) }}">
            @error('prix')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $formation->description) }}</textarea>
            @error('description')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="duree">Durée (en heures)</label>
            <input id="duree" type="number" name="duree" min="1"
                value="{{ old('duree', $formation->duree) }}">
            @error('duree')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="submit">Enregistrer les modifications</button>
                <a class="button button-secondary" href="{{ route('formations') }}">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
```