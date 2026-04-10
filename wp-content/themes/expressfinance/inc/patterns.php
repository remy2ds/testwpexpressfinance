<?php
/**
 * inc/patterns.php — Block Patterns
 */
add_action('init', function () {

    register_block_pattern_category('expressfinance', [
        'label' => 'Credit Express',
    ]);

    // ── Trust Badges ─────────────────────────────────────
    register_block_pattern('expressfinance/trust-badges', [
        'title'       => 'Trust Badges',
        'description' => 'Signaux de confiance (SSL, CSSF, independant, gratuit)',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:html -->
<div class="trust-bar">
  <div class="trust-item"><i class="bi bi-lock-fill" style="color:#5DB3B6"></i><span>Site securise SSL</span></div>
  <div class="trust-item"><i class="bi bi-shield-check" style="color:#5DB3B6"></i><span>Courtier agree CSSF</span></div>
  <div class="trust-item"><i class="bi bi-person-badge" style="color:#5DB3B6"></i><span>Independant</span></div>
  <div class="trust-item"><i class="bi bi-star-fill" style="color:#5DB3B6"></i><span>Simulation gratuite</span></div>
</div>
<!-- /wp:html -->',
    ]);

    // ── CTA Banner (dark) ─────────────────────────────────
    register_block_pattern('expressfinance/cta-banner', [
        'title'       => 'CTA Banner (sombre)',
        'description' => 'Bandeau CTA sombre avec bouton rouge',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:html -->
<div class="cta-banner">
  <div class="cta-banner-text">
    <strong>Simulez votre credit en 2 minutes</strong>
    <p>Obtenez une estimation gratuite de votre mensualite, sans engagement.</p>
  </div>
  <a href="/#content-sim" class="btn-red">Lancer la simulation</a>
</div>
<!-- /wp:html -->',
    ]);

    // ── CTA Block (teal, ACF block shortcut) ───────────
    register_block_pattern('expressfinance/cta-block', [
        'title'       => 'CTA Block (teal)',
        'description' => 'Bloc CTA avec fond teal — utilise le bloc ACF',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:acf/cta-block /-->',
    ]);

    // ── Disclaimer Legal ─────────────────────────────────
    register_block_pattern('expressfinance/disclaimer', [
        'title'       => 'Disclaimer legal',
        'description' => 'Avertissement legal avec exemple representatif',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:html -->
<div class="disclaimer">
  <p><strong>ATTENTION, EMPRUNTER DE L\'ARGENT COUTE AUSSI DE L\'ARGENT.</strong></p>
  <p>Exemple representatif : pret de 15 000 EUR sur 48 mois au TAEG de 4,54%.
  Mensualite de 341,75 EUR. Montant total du : 16 404 EUR.
  FIMAX Sarl &mdash; courtier agree CSSF n&deg; 10084152.</p>
</div>
<!-- /wp:html -->',
    ]);

    // ── Author Box (E-E-A-T) ─────────────────────────────
    register_block_pattern('expressfinance/author-box', [
        'title'       => 'Author Box E-E-A-T',
        'description' => 'Encart auteur pour credibilite',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:html -->
<div class="author-box">
  <img class="author-avatar" src="" alt="" width="48" height="48">
  <div>
    <strong class="author-name">{Auteur}</strong>
    <span class="author-role">Expert credit &middot; FIMAX Sarl</span>
    <p class="author-bio">Bio courte...</p>
  </div>
</div>
<!-- /wp:html -->',
    ]);

    // ── Maillage interne ─────────────────────────────────
    register_block_pattern('expressfinance/maillage', [
        'title'       => 'Maillage interne',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:html -->
<aside class="maillage">
  <h3>A lire aussi</h3>
  <a href="#">&rarr; Titre lien 1</a>
  <a href="#">&rarr; Titre lien 2</a>
  <a href="#">&rarr; Titre lien 3</a>
</aside>
<!-- /wp:html -->',
    ]);

    // ── Seed: Pret personnel ─────────────────────────────
    register_block_pattern('expressfinance/produit-pret-personnel', [
        'title'       => 'Contenu: Pret personnel',
        'description' => 'Contenu editorial complet pour la page Pret personnel',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:acf/product-summary /-->

<!-- wp:heading -->
<h2>Qu\'est-ce qu\'un pret personnel ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Le pret personnel est un credit a la consommation non affecte : vous empruntez un montant et l\'utilisez librement, sans justificatif d\'achat. Ideal pour financer des projets varies (voyages, evenements, equipements), il offre une grande flexibilite.</p>
<!-- /wp:paragraph -->

<!-- wp:acf/faq-section /-->

<!-- wp:acf/cta-block /-->',
    ]);

    // ── Seed: Credit voiture ─────────────────────────────
    register_block_pattern('expressfinance/produit-credit-voiture', [
        'title'       => 'Contenu: Credit voiture',
        'description' => 'Contenu editorial complet pour la page Credit voiture',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:acf/product-summary /-->

<!-- wp:heading -->
<h2>Financez votre vehicule au meilleur taux</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Le credit auto est un pret affecte a l\'achat d\'un vehicule. Il permet de financer une voiture neuve ou d\'occasion avec des taux avantageux. Credit Express compare les offres de 10+ organismes pour vous obtenir le meilleur taux.</p>
<!-- /wp:paragraph -->

<!-- wp:acf/faq-section /-->

<!-- wp:acf/cta-block /-->',
    ]);

    // ── Seed: Credit travaux ─────────────────────────────
    register_block_pattern('expressfinance/produit-credit-travaux', [
        'title'       => 'Contenu: Credit travaux',
        'description' => 'Contenu editorial complet pour la page Credit travaux',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:acf/product-summary /-->

<!-- wp:heading -->
<h2>Financez vos travaux de renovation</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Le credit travaux finance vos projets de renovation, d\'amenagement ou d\'amelioration energetique. Que ce soit pour une cuisine, une salle de bain ou une isolation, Credit Express vous aide a trouver le financement adapte.</p>
<!-- /wp:paragraph -->

<!-- wp:acf/faq-section /-->

<!-- wp:acf/cta-block /-->',
    ]);

    // ── Seed: Regroupement ───────────────────────────────
    register_block_pattern('expressfinance/produit-regroupement', [
        'title'       => 'Contenu: Regroupement de credits',
        'description' => 'Contenu editorial complet pour la page Regroupement',
        'categories'  => ['expressfinance'],
        'content'     => '<!-- wp:acf/product-summary /-->

<!-- wp:heading -->
<h2>Simplifiez vos finances avec le regroupement de credits</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Le regroupement de credits consiste a reunir plusieurs prets en un seul. Resultat : une seule mensualite, souvent reduite, et une gestion simplifiee de votre budget. Credit Express analyse votre situation pour trouver la meilleure solution.</p>
<!-- /wp:paragraph -->

<!-- wp:acf/faq-section /-->

<!-- wp:acf/cta-block /-->',
    ]);
});
