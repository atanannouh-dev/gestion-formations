
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')

    <main class="page-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Suivez votre parcours</span>
                <h1>Demandes de formation</h1>
                <p>Consultez le statut de vos demandes et gérez vos inscriptions.</p>
            </div>
            <a class="button" href="{{ route('demandes.create') }}">+ Ajouter une demande</a>
        </div>

        @if (session('success'))
            <p class="notice-success">{{ session('success') }}</p>
        @endif

        <form class="filter-form" action="{{ route('demandes') }}" method="GET">
            <label for="statut">Filtrer par statut</label>
            <select id="statut" name="statut">
                <option value="">Tous les statuts</option>
                <option value="En attente" @selected(($statut ?? '') === 'En attente')>En attente</option>
                <option value="Acceptée" @selected(($statut ?? '') === 'Acceptée')>Acceptée</option>
                <option value="Refusée" @selected(($statut ?? '') === 'Refusée')>Refusée</option>
            </select>
            <button type="submit">Filtrer</button>
            <a href="{{ route('demandes') }}">Réinitialiser</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom complet</th>
                        <th>Date demande</th>
                        <th>Statut</th>
                        <th>Formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($demandes as $d)
                        <tr>
                            <td>{{ $d->id }}</td>
                            <td>{{ $d->nom_complet }}</td>
                            <td>{{ $d->date_demande }}</td>
                            <td>{{ $d->statut }}</td>
                            <td>{{ $d->formation->titre ?? 'Aucune formation' }}</td>
                            <td>
                                <a class="button button-secondary table-action"
                                    href="{{ route('demandes.show', $d->id) }}">Détails</a>
                                <a class="button button-secondary table-action"
                                    href="{{ route('demandes.edit', $d->id) }}">Modifier</a>
                                <form action="{{ route('demandes.destroy', $d->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Voulez-vous supprimer cette demande ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Aucune demande trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
