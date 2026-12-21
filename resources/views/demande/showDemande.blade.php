
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails demande — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')
    <main class="page-shell">
        <span class="eyebrow">Suivi de votre dossier</span>
        <h1>Détails de la demande</h1>
        <section class="detail-card">
            <p><strong>ID :</strong> {{ $demande->id }}</p>
            <p><strong>Nom complet :</strong> {{ $demande->nom_complet }}</p>
            <p><strong>Date de la demande :</strong> {{ $demande->date_demande }}</p>
            <p><strong>Statut :</strong> {{ $demande->statut }}</p>
            <p><strong>Formation :</strong> {{ $demande->formation->titre ?? 'Aucune formation' }}</p>
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('demandes') }}">Retour aux demandes</a>
                <a class="button" href="{{ route('demandes.edit', $demande->id) }}">Modifier la demande</a>
            </div>
        </section>
    </main>
</body>
</html>
