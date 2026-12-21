
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails formation — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')
    <main class="page-shell">
        <span class="eyebrow">Détails du parcours</span>
        <h1>{{ $formation->titre }}</h1>
        <section class="detail-card">
            <p><strong>Description :</strong> {{ $formation->description }}</p>
            <p><strong>Prix :</strong> {{ $formation->prix }}</p>
            <p><strong>Durée :</strong> {{ $formation->duree }}</p>
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('formations') }}">Retour aux formations</a>
                <a class="button" href="{{ route('demandes.create') }}">Faire une demande</a>
            </div>
        </section>

        <h2>Demandes associées</h2>
        <section class="detail-card">
            @forelse ($formation->demande as $d)
                <p>{{ $d->nom_complet }}</p>
            @empty
                <p>Aucune demande pour cette formation.</p>
            @endforelse
        </section>
    </main>
</body>
</html>
