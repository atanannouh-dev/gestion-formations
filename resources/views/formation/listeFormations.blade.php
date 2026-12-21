
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations — FormaPro</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')

    <main class="page-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Développez vos compétences</span>
                <h1>Nos formations</h1>
                <p>Choisissez le parcours qui vous aidera à atteindre vos objectifs.</p>
            </div>
            <a class="button" href="{{ route('ajouterFormation') }}">+ Ajouter une formation</a>
        </div>

        @if (session('success'))
            <p class="notice-success">{{ session('success') }}</p>
        @endif

        <form class="filter-form" action="{{ route('formations') }}" method="GET">
            <label for="search">Rechercher une formation</label>
            <input id="search" type="text" name="search" placeholder="Ex. développement web"
                value="{{ $search ?? '' }}">
            <button type="submit">Rechercher</button>
            <a href="{{ route('formations') }}">Réinitialiser</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Durée</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($formations as $f)
                        <tr>
                            <td>{{ $f->titre }}</td>
                            <td>{{ $f->description }}</td>
                            <td>{{ $f->prix }}</td>
                            <td>{{ $f->duree }}</td>
                            <td>
                                <a class="button button-secondary table-action"
                                    href="{{ route('formations.show', $f->id) }}">Détails</a>
                                <a class="button button-secondary table-action"
                                    href="{{ route('formations.edit', $f->id) }}">Modifier</a>
                                <form action="{{ route('deleteFormation', $f->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette formation ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Aucune formation trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
