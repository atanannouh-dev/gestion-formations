 
<header class="site-header">
    <div class="topbar">
        <div class="topbar-inner">
            <span>Des formations pour faire évoluer vos compétences</span>
            <span>Apprendre aujourd'hui, réussir demain</span>
        </div>
    </div>

    <nav class="navbar" aria-label="Navigation principale">
        <a href="{{ route('home') }}" class="logo" aria-label="FormaPro - Accueil">
            <span class="logo-icon" aria-hidden="true">F</span>
            <span class="logo-word">Forma<span>Pro</span></span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}"
               @if (request()->routeIs('home')) aria-current="page" @endif>
                Accueil
            </a>
            <a href="{{ route('formations') }}"
               class="{{ request()->routeIs('formations', 'formations.*', 'ajouterFormation', 'storeFormation') ? 'active' : '' }}"
               @if (request()->routeIs('formations', 'formations.*', 'ajouterFormation', 'storeFormation')) aria-current="page" @endif>
                Formations
            </a>
            <a href="{{ route('demandes') }}"
               class="{{ request()->routeIs('demandes', 'demandes.*') ? 'active' : '' }}"
               @if (request()->routeIs('demandes', 'demandes.*')) aria-current="page" @endif>
                Demandes
            </a>
        </div>

        @if (request()->routeIs('formations.*', 'ajouterFormation', 'storeFormation'))
            <a href="{{ route('ajouterFormation') }}" class="nav-cta">
                <span aria-hidden="true">+</span> Nouvelle formation
            </a>
        @elseif (request()->routeIs('demandes.*'))
            <a href="{{ route('demandes.create') }}" class="nav-cta">
                <span aria-hidden="true">+</span> Nouvelle demande
            </a>
        @elseif (request()->routeIs('home'))
            <a href="{{ route('demandes.create') }}" class="nav-cta">
                Faire une demande <span aria-hidden="true">&rarr;</span>
            </a>
        @endif
    </nav>
</header>