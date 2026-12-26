@extends('layouts.public')

@section('title', 'MA-ORIENTATION — L\'orientation en Côte d\'Ivoire')

@section('content')
@php
    $isStudent = auth()->check() && auth()->user()->hasRole('eleve');
    $exploreMetiers = $isStudent ? route('student.recommendations') : route('login');
    $exploreFormations = $isStudent ? route('student.establishments') : route('login');
    $exploreCap = $isStudent ? route('student.cap-parcours') : route('login');
    $startUrl = auth()->check() ? route('dashboard') : route('register');
@endphp

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="h-16 flex items-center justify-between gap-4">
            <x-brand-logo class="shrink-0" />

            <nav class="hidden xl:flex items-center gap-3 2xl:gap-5 text-[13px] 2xl:text-sm text-slate-600 whitespace-nowrap">
                <a href="#accueil" class="hover:text-brand">Accueil</a>
                <a href="#mission" class="hover:text-brand">Notre mission</a>
                <a href="#comment-ca-marche" class="hover:text-brand">Comment ça marche ?</a>
                <a href="#outils" class="hover:text-brand">Explorer les métiers</a>
                <a href="#outils" class="hover:text-brand">Explorer les formations</a>
                <a href="#ecosysteme" class="hover:text-brand">Opportunités</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-brand">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-brand">Connexion</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $startUrl }}" class="hidden sm:inline-flex btn-primary text-sm whitespace-nowrap">
                    {{ auth()->check() ? 'Mon espace' : 'Commencer mon parcours' }}
                </a>
                <button type="button" class="xl:hidden p-2 rounded-lg border border-slate-200 text-navy" @click="open = !open" aria-label="Ouvrir le menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="xl:hidden pb-4 space-y-2 text-sm">
            <a href="#accueil" class="block py-2 text-slate-600" @click="open = false">Accueil</a>
            <a href="#mission" class="block py-2 text-slate-600" @click="open = false">Notre mission</a>
            <a href="#comment-ca-marche" class="block py-2 text-slate-600" @click="open = false">Comment ça marche ?</a>
            <a href="#outils" class="block py-2 text-slate-600" @click="open = false">Explorer les métiers</a>
            <a href="#outils" class="block py-2 text-slate-600" @click="open = false">Explorer les formations</a>
            <a href="#ecosysteme" class="block py-2 text-slate-600" @click="open = false">Opportunités</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block py-2 text-brand font-medium">Mon espace</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-slate-600">Connexion</a>
                <a href="{{ route('register') }}" class="btn-primary w-full mt-2">Commencer mon parcours</a>
            @endauth
        </div>
    </div>
</header>

<section id="accueil" class="bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <div class="flex items-center gap-3 mb-5">
                <span class="inline-flex overflow-hidden rounded-sm border border-slate-200" aria-hidden="true">
                    <span class="w-3 h-5 bg-[#F77F00]"></span>
                    <span class="w-3 h-5 bg-white"></span>
                    <span class="w-3 h-5 bg-[#009E60]"></span>
                </span>
                <p class="text-xs sm:text-sm font-semibold tracking-[0.18em] text-blue-600 uppercase">L'ORIENTATION EN CÔTE D'IVOIRE</p>
            </div>
            <h1 class="text-4xl sm:text-5xl font-bold text-[#142B4A] leading-tight">
                Ton avenir ne se choisit pas au hasard.
                <span class="text-blue-600">Il se</span>
                construit étape par étape.
            </h1>
            <p class="mt-5 text-lg text-slate-500 leading-relaxed">
                MA-ORIENTATION accompagne chaque élève de la 3ème à la Terminale, ses parents et ses conseillers d'orientation en Côte d'Ivoire grâce au suivi scolaire, aux métiers, aux formations et au passeport CAP PARCOURS.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn-primary">Construire mon parcours →</a>
                <a href="#mission" class="btn-secondary">Découvrir la plateforme</a>
            </div>
        </div>

        <div class="relative">
            <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white">
                <img src="{{ asset('images/hero-abidjan.svg') }}" alt="Élèves ivoiriens collaborant autour d'un ordinateur dans une salle de classe à Abidjan" class="w-full h-auto">
            </div>
            <div class="absolute left-4 bottom-4 sm:left-6 sm:bottom-6 bg-white/90 backdrop-blur rounded-xl shadow-lg border border-white px-4 py-3">
                <p class="font-bold text-[#142B4A]">Grandir, ici et maintenant</p>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    Scène illustrative - Abidjan
                </p>
            </div>
        </div>
    </div>
</section>

<section id="mission" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-semibold tracking-[0.18em] text-blue-600 uppercase">NOTRE MISSION</p>
            <h2 class="mt-3 text-3xl font-bold text-[#142B4A]">Bien plus qu'une plateforme d'orientation.</h2>
            <p class="mt-3 text-slate-500">Un espace clair pour suivre ses résultats, découvrir des métiers et des formations, et valoriser ses compétences avec un accompagnement humain.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 4-6"/></svg>
                </div>
                <h3 class="font-semibold text-[#142B4A]">Suivi scolaire personnalisé</h3>
                <p class="mt-2 text-sm text-slate-500">Saisis tes bulletins, suis ta moyenne et visualise tes progrès trimestre après trimestre.</p>
            </article>
            <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="h-11 w-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v3m0 12v3M3 12h3m12 0h3M6.3 6.3l2.1 2.1m7.2 7.2l2.1 2.1m0-11.4l-2.1 2.1M8.4 15.6l-2.1 2.1"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3 class="font-semibold text-[#142B4A]">Métiers et formations</h3>
                <p class="mt-2 text-sm text-slate-500">Explore des pistes concrètes adaptées à ta série, tes résultats et les réalités ivoiriennes.</p>
            </article>
            <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="h-11 w-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15l-3.5 2 1-4-3-2.6 4.1-.3L12 6.5l1.4 3.6 4.1.3-3 2.6 1 4z"/><circle cx="12" cy="12" r="9"/></svg>
                </div>
                <h3 class="font-semibold text-[#142B4A]">Passeport de compétences</h3>
                <p class="mt-2 text-sm text-slate-500">Le CAP PARCOURS rassemble tes expériences scolaires, stages et projets dans un portfolio vivant.</p>
            </article>
            <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="h-11 w-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/><circle cx="9.5" cy="7" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 8v6m3-3h-6"/></svg>
                </div>
                <h3 class="font-semibold text-[#142B4A]">Accompagnement humain</h3>
                <p class="mt-2 text-sm text-slate-500">Parents et conseillers suivent le parcours, valident les expériences et restent présents à chaque étape.</p>
            </article>
        </div>
    </div>
</section>

<section id="comment-ca-marche" class="bg-slate-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-semibold tracking-[0.18em] text-blue-600 uppercase">COMMENT ÇA MARCHE ?</p>
            <h2 class="mt-3 text-3xl font-bold text-[#142B4A]">Quatre étapes pour avancer à ton rythme</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <article class="card p-6">
                <p class="text-4xl font-bold text-blue-100">01</p>
                <div class="mt-3 h-10 w-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-[#142B4A]">01. Je découvre mon profil</h3>
                <p class="mt-2 text-sm text-slate-500">Je crée mon compte, je renseigne ma classe et je commence à comprendre mes forces.</p>
            </article>
            <article class="card p-6">
                <p class="text-4xl font-bold text-orange-100">02</p>
                <div class="mt-3 h-10 w-10 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 4-6"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-[#142B4A]">02. Je suis mes résultats</h3>
                <p class="mt-2 text-sm text-slate-500">J'ajoute mes bulletins avec les coefficients MENA et je suis l'évolution de ma moyenne.</p>
            </article>
            <article class="card p-6">
                <p class="text-4xl font-bold text-purple-100">03</p>
                <div class="mt-3 h-10 w-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l2.2 6.6H21l-5.4 4 2.1 6.4L12 16.8 6.3 20l2.1-6.4L3 9.6h6.8z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-[#142B4A]">03. J'explore métiers & formations</h3>
                <p class="mt-2 text-sm text-slate-500">Je consulte des recommandations indicatives, des établissements et des ressources utiles.</p>
            </article>
            <article class="card p-6">
                <p class="text-4xl font-bold text-teal-100">04</p>
                <div class="mt-3 h-10 w-10 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-[#142B4A]">04. Je valide mon CAP PARCOURS</h3>
                <p class="mt-2 text-sm text-slate-500">J'ajoute mes expériences, je mobilise mes compétences et je fais valider mon passeport.</p>
            </article>
        </div>
    </div>
</section>

<section id="outils" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-semibold tracking-[0.18em] text-blue-600 uppercase">LES OUTILS DU PARCOURS</p>
            <h2 class="mt-3 text-3xl font-bold text-[#142B4A]">À chaque découverte, un outil pour aller plus loin.</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="card overflow-hidden">
                <div class="h-1.5 bg-blue-500"></div>
                <div class="p-6">
                    <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6m18 0v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6m18 0H3"/></svg>
                    </div>
                    <h3 class="font-semibold text-[#142B4A]">Catalogue des métiers</h3>
                    <p class="mt-2 text-sm text-slate-500">Des idées de métiers fréquents en Côte d'Ivoire, présentées comme des pistes à explorer.</p>
                    <a href="{{ $exploreMetiers }}" class="inline-flex mt-4 text-sm font-medium text-blue-600 hover:text-blue-800">Explorer →</a>
                </div>
            </article>
            <article class="card overflow-hidden">
                <div class="h-1.5 bg-orange-400"></div>
                <div class="p-6">
                    <div class="h-11 w-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V8l7-4 7 4v13"/></svg>
                    </div>
                    <h3 class="font-semibold text-[#142B4A]">Catalogue des formations</h3>
                    <p class="mt-2 text-sm text-slate-500">Établissements, filières et niveaux pour préparer tes choix après le collège et le lycée.</p>
                    <a href="{{ $exploreFormations }}" class="inline-flex mt-4 text-sm font-medium text-blue-600 hover:text-blue-800">Explorer →</a>
                </div>
            </article>
            <article class="card overflow-hidden">
                <div class="h-1.5 bg-teal-500"></div>
                <div class="p-6">
                    <div class="h-11 w-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15l-3.5 2 1-4-3-2.6 4.1-.3L12 6.5l1.4 3.6 4.1.3-3 2.6 1 4z"/></svg>
                    </div>
                    <h3 class="font-semibold text-[#142B4A]">CAP PARCOURS</h3>
                    <p class="mt-2 text-sm text-slate-500">Ton passeport de compétences : expériences, validations et preuves de progression.</p>
                    <a href="{{ $exploreCap }}" class="inline-flex mt-4 text-sm font-medium text-blue-600 hover:text-blue-800">Explorer →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="ecosysteme" class="bg-slate-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-semibold tracking-[0.18em] text-blue-600 uppercase">ÉCOSYSTÈME ÉDUCATIF</p>
            <h2 class="mt-3 text-3xl font-bold text-[#142B4A]">Un projet à construire ensemble.</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ([
                ['title' => 'Établissements scolaires', 'text' => 'Un espace dédié pour les collèges et lycées partenaires.'],
                ['title' => 'Organismes de formation', 'text' => 'Des fiches et opportunités pour les centres et universités.'],
                ['title' => 'Entreprises & partenaires', 'text' => 'Des stages, immersions et rencontres métiers à venir.'],
            ] as $partner)
                <article class="rounded-xl border border-slate-200 bg-slate-100/80 p-6 text-slate-400">
                    <div class="h-11 w-11 rounded-xl bg-slate-200 text-slate-500 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11V8a5 5 0 0110 0v3M6 11h12v10H6z"/></svg>
                    </div>
                    <h3 class="font-semibold text-slate-500">{{ $partner['title'] }}</h3>
                    <p class="mt-2 text-sm">{{ $partner['text'] }}</p>
                    <p class="mt-4 text-xs uppercase tracking-wider">Espace partenaire à venir</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <h2 class="text-2xl font-bold text-[#142B4A]">Prêt à explorer ton avenir ?</h2>
            <p class="mt-2 text-slate-500">Connecte-toi à la démonstration et découvre les espaces élève, parent, conseiller et admin.</p>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">Ouvrir la démonstration →</a>
    </div>
</section>

<footer class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <x-brand-logo />
            <nav class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-500">
                <a href="#mission" class="hover:text-brand">À propos</a>
                <a href="mailto:contact@ma-orientation.ci" class="hover:text-brand">Contact</a>
                <a href="#accueil" class="hover:text-brand">Mentions légales</a>
                <a href="#accueil" class="hover:text-brand">Politique de confidentialité</a>
                <a href="#ecosysteme" class="hover:text-brand">Réseaux sociaux</a>
            </nav>
        </div>
        <div class="mt-8 flex justify-end text-sm text-slate-400">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                Abidjan, Côte d'Ivoire
            </span>
        </div>
    </div>
</footer>
@endsection
