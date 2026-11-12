@extends('layouts.app')

@section('titre', 'J\'ai été victime d\'une arnaque')

@section('contenu')
    <style>
        .aide-page { max-width: 52rem; }
        .aide-page .intro { font-size: 1.1rem; color: var(--discret); max-width: var(--mesure); margin: -.25rem 0 1.5rem; }
        .urgence { display: flex; align-items: center; gap: 1rem 1.5rem; flex-wrap: wrap; background: var(--nuit); color: #fff; border-radius: 10px; padding: 1rem 1.3rem; margin-bottom: 1.75rem; }
        .urgence .numero { font-size: 2.2rem; font-weight: 700; line-height: 1; color: #fff; text-decoration: none; }
        .urgence p { margin: 0; max-width: 46ch; color: #dfe7f1; }
        ol.etapes-victime { list-style: none; padding: 0; margin: 0; counter-reset: etape; }
        ol.etapes-victime > li { counter-increment: etape; position: relative; padding: 0 0 1.4rem 3.2rem; }
        ol.etapes-victime > li::before { content: counter(etape); position: absolute; left: 0; top: 0; width: 2.1rem; height: 2.1rem; border-radius: 50%; display: grid; place-items: center; background: var(--ardoise); color: #fff; font-weight: 700; }
        ol.etapes-victime > li:not(:last-child)::after { content: ""; position: absolute; left: 1.02rem; top: 2.4rem; bottom: .3rem; width: 2px; background: var(--trait); }
        ol.etapes-victime h2 { font-size: 1.15rem; margin: .2rem 0 .35rem; }
        ol.etapes-victime p { margin: 0 0 .4rem; max-width: var(--mesure); }
        .ressources { display: grid; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); gap: 1rem; margin-top: .5rem; }
        .ressource { display: block; background: #fff; border: 1px solid var(--trait); border-radius: 10px; padding: .9rem 1.1rem; text-decoration: none; color: var(--texte); }
        .ressource:hover { border-color: var(--ardoise); }
        .ressource strong { display: block; color: var(--ardoise); margin-bottom: .2rem; }
        .ressource span { font-size: .92rem; color: var(--discret); }
        .verifie { font-size: .85rem; color: var(--discret); margin-top: 1.25rem; }
    </style>

    <div class="aide-page">
        <h1>J'ai été victime d'une arnaque : que faire ?</h1>
        <p class="intro">Ça arrive à beaucoup de monde, les escrocs sont très bien organisés. L'important est d'agir vite, dans cet ordre.</p>

        <div class="urgence">
            <a class="numero" href="tel:117">117</a>
            <p>Si vous êtes en danger, si quelqu'un doit venir chez vous chercher de l'argent ou des objets, ou si l'escroc est encore en contact avec vous : appelez la police tout de suite.</p>
        </div>

        <ol class="etapes-victime">
            <li>
                <h2>Coupez le contact</h2>
                <p>Raccrochez, ne répondez plus aux messages et n'ouvrez plus les liens reçus. Si un logiciel a été installé sur votre ordinateur, déconnectez-le d'Internet.</p>
            </li>
            <li>
                <h2>Protégez votre argent</h2>
                <p>Appelez votre banque au numéro habituel, celui de votre carte ou de votre contrat, jamais un numéro reçu de l'escroc. Faites bloquer la carte ou l'accès e-banking concerné, et demandez si un paiement peut encore être arrêté. Changez les mots de passe que vous avez donnés.</p>
            </li>
            <li>
                <h2>Gardez toutes les preuves</h2>
                <p>Ne supprimez rien : numéros, adresses e-mail, captures d'écran des messages et des sites, reçus de paiement, date et heure des appels. Ils serviront à la police et à votre banque.</p>
            </li>
            <li>
                <h2>Portez plainte</h2>
                <p>Rendez-vous dans un poste de police avec vos preuves. Dans le Jura, la police cantonale vous indique les postes et les horaires.</p>
            </li>
            <li>
                <h2>Signalez-le, pour protéger les autres</h2>
                <p>L'Office fédéral de la cybersécurité recueille les annonces de la population. Un faux site se signale aussi à antiphishing.ch, pour qu'il soit bloqué. Et sur ScamShield.ch, votre signalement aidera les prochaines personnes contactées.</p>
            </li>
        </ol>

        <h2 style="margin-top:.5rem">Les adresses utiles</h2>
        <div class="ressources">
            <a class="ressource" href="https://www.jura.ch/police" target="_blank" rel="noopener"><strong>Police cantonale jurassienne</strong><span>Postes, horaires et dépôt de plainte</span></a>
            <a class="ressource" href="https://www.report.ncsc.admin.ch/" target="_blank" rel="noopener"><strong>Annoncer à l'OFCS</strong><span>Formulaire de l'Office fédéral de la cybersécurité</span></a>
            <a class="ressource" href="https://antiphishing.ch/" target="_blank" rel="noopener"><strong>antiphishing.ch</strong><span>Signaler un faux site pour qu'il soit bloqué</span></a>
            <a class="ressource" href="https://www.bacs.admin.ch/fr" target="_blank" rel="noopener"><strong>Office fédéral de la cybersécurité</strong><span>Informations et alertes sur les arnaques en cours</span></a>
            <a class="ressource" href="https://www.skppsc.ch/fr/" target="_blank" rel="noopener"><strong>Prévention Suisse de la Criminalité</strong><span>Conseils pour se protéger</span></a>
            <a class="ressource" href="/signaler"><strong>Signaler sur ScamShield.ch</strong><span>Pour prévenir les prochaines personnes contactées</span></a>
        </div>
        <p class="verifie">Adresses vérifiées le 12 novembre 2026.</p>
    </div>
@endsection
