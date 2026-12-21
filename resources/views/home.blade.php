<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez nos formations et faites évoluer vos compétences avec FormaPro.">
    <title>FormaPro — Apprendre et évoluer</title>
    @include('partials.assets')
</head>
<body>
    @include('partials.navbar')

    <main class="home-main">
        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">Votre avenir commence ici</span>
                <h1>Apprenez.<br>Progressez.<br><span>Réalisez-vous.</span></h1>
                <p>Des formations pensées pour vos ambitions, avec un accompagnement qui vous aide à passer à l'étape suivante.</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('formations') }}">Découvrir les formations</a>
                    <a class="button button-secondary" href="{{ route('demandes.create') }}">Faire une demande</a>
                </div>
            </div>

            <div class="hero-visual" aria-label="Illustration des parcours de formation">
                <div class="floating-note note-top"><strong>01</strong>Un parcours pour vous</div>
                <div class="learning-card">
                    <strong>FP</strong>
                    <span>APPRENDRE</span>
                    <small>à votre rythme</small>
                </div>
                <div class="floating-note note-bottom">Compétences<br>pour demain</div>
            </div>
        </section>

        <section class="home-section">
            <span class="eyebrow">FormaPro</span>
            <h2>Tout commence par une nouvelle compétence.</h2>
            <p class="section-intro">Parcourez notre catalogue ou envoyez votre demande de formation en quelques instants.</p>

            <div class="feature-grid">
                <a class="feature-card" href="{{ route('formations') }}">
                    <span class="feature-icon">F</span>
                    <h3>Nos formations</h3>
                    <p>Explorez les formations disponibles, comparez les détails et choisissez votre prochain parcours.</p>
                    <span class="text-link">Voir les formations &rarr;</span>
                </a>
                <a class="feature-card" href="{{ route('demandes') }}">
                    <span class="feature-icon">D</span>
                    <h3>Vos demandes</h3>
                    <p>Créez et suivez vos demandes de formation depuis un espace simple et organisé.</p>
                    <span class="text-link">Gérer les demandes &rarr;</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="home-footer">
        <p>&copy; {{ date('Y') }} FormaPro — Apprendre aujourd'hui, réussir demain.</p>
    </footer>
</body>
</html>