<?php
/**
 * Template Name: Homepage
 *
 * Express Finance Luxembourg — Landing page structure:
 * 1. H1 + sous-titre + hooks
 * 2. Simulateur (hero)
 * 3. Social proof bar
 * 4. Nos solutions (grid produits)
 * 5. Pourquoi nous (avantages)
 * 6. Exemples representatifs
 * 7. 3 etapes
 * 8. FAQ conversion
 * 9. Contact
 * 10. CTA final
 */
get_template_part('parts/header');
?>

<main>

    <!-- 1. HERO HEADER -->
    <section style="background:linear-gradient(135deg,#1f2126 0%,#3c4d6c 100%);color:#fff;" class="py-4 py-lg-5">
        <div class="container text-center">
            <h1 class="fw-bold mb-2" style="font-size:clamp(1.6rem,4vw,2.6rem);color:#fff;">
                Votre <span style="color:#c48f7d;">cr&eacute;dit au Luxembourg</span>
            </h1>
            <p class="mb-2" style="opacity:.85;max-width:600px;margin:0 auto;">
                Pr&ecirc;t personnel, voiture, travaux, &eacute;nergie, regroupement ou hypoth&eacute;caire : simulez et obtenez votre financement.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2 gap-lg-4 mt-2 mb-0">
                <span style="opacity:.9;font-size:.85rem;"><i class="bi bi-check-circle-fill me-1" style="color:#c48f7d;"></i> Taux avantageux d&egrave;s 5,95%</span>
                <span style="opacity:.9;font-size:.85rem;"><i class="bi bi-check-circle-fill me-1" style="color:#c48f7d;"></i> Jusqu'&agrave; 100 000 &euro;</span>
                <span style="opacity:.9;font-size:.85rem;"><i class="bi bi-check-circle-fill me-1" style="color:#c48f7d;"></i> R&eacute;ponse imm&eacute;diate</span>
                <span style="opacity:.9;font-size:.85rem;"><i class="bi bi-check-circle-fill me-1" style="color:#c48f7d;"></i> 4.9/5 sur Trustpilot</span>
            </div>
        </div>
    </section>

    <!-- 2. SIMULATEUR -->
    <section class="bg-light py-4 py-lg-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <?php get_template_part('parts/part-simulator', null, [
                        'product_code'  => 'PAT',
                        'product_title' => 'votre cr&eacute;dit',
                    ]); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SOCIAL PROOF BAR -->
    <?php get_template_part('parts/part-social-proof'); ?>

    <!-- 4. NOS SOLUTIONS -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Quelle solution de cr&eacute;dit pour votre projet ?</h2>
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/pret-personnel/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-wallet2 fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Cr&eacute;dit personnel</span>
                        <span class="text-muted" style="font-size:11px;">Sans justificatif</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/credit-voiture/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-car-front fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Cr&eacute;dit voiture</span>
                        <span class="text-muted" style="font-size:11px;">Neuf ou occasion</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/credit-travaux/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-house-gear fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Cr&eacute;dit travaux</span>
                        <span class="text-muted" style="font-size:11px;">R&eacute;novation &amp; am&eacute;nagement</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/credit-energie/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-lightning-charge fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Cr&eacute;dit &eacute;nergie</span>
                        <span class="text-muted" style="font-size:11px;">Isolation, panneaux</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/regroupement-de-credits/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-arrow-repeat fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Regroupement</span>
                        <span class="text-muted" style="font-size:11px;">1 seule mensualit&eacute;</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?php echo esc_url(home_url('/credits/credit-hypothecaire/')); ?>" class="d-block p-3 bg-white rounded-3 shadow-sm text-decoration-none text-center h-100">
                        <i class="bi bi-house-door fs-2 text-primary d-block mb-2"></i>
                        <span class="small fw-bold text-dark d-block">Hypoth&eacute;caire</span>
                        <span class="text-muted" style="font-size:11px;">Cr&eacute;dit immobilier</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. POURQUOI EXPRESS FINANCE -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-2 fw-bold">Pour votre libert&eacute; et &agrave; toutes fins utiles</h2>
            <p class="text-center text-muted mb-4">Express Finance, sp&eacute;cialiste dans l'octroi de pr&ecirc;ts personnels aux particuliers et ind&eacute;pendants au Grand-Duch&eacute; de Luxembourg.</p>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                        <div class="fs-1 mb-2 text-primary"><i class="bi bi-star-fill"></i></div>
                        <h3 class="fs-6 fw-bold">4.9/5 sur Trustpilot</h3>
                        <p class="small text-muted mb-0">Chez Express Finance, le sp&eacute;cialiste du cr&eacute;dit par excellence, vous &ecirc;tes &agrave; la bonne adresse.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                        <div class="fs-1 mb-2 text-primary"><i class="bi bi-calendar-check"></i></div>
                        <h3 class="fs-6 fw-bold">Cr&eacute;dit &agrave; temp&eacute;rament</h3>
                        <p class="small text-muted mb-0">Le cr&eacute;dit &agrave; temp&eacute;rament vous procure une capacit&eacute; financi&egrave;re sur base d'un plan de remboursement fixe.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                        <div class="fs-1 mb-2 text-primary"><i class="bi bi-sliders"></i></div>
                        <h3 class="fs-6 fw-bold">Solution sur-mesure</h3>
                        <p class="small text-muted mb-0">Nos sp&eacute;cialistes &eacute;laborent une solution sur-mesure en prenant vos souhaits en compte.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                        <div class="fs-1 mb-2 text-primary"><i class="bi bi-shield-check"></i></div>
                        <h3 class="fs-6 fw-bold">&Eacute;quilibre garanti</h3>
                        <p class="small text-muted mb-0">Express Finance veille &agrave; ce que vos revenus et d&eacute;penses restent en &eacute;quilibre.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. EXEMPLES REPRESENTATIFS -->
    <section class="py-5">
        <div class="container" style="max-width:900px;">
            <h2 class="text-center mb-4 fw-bold">Exemples repr&eacute;sentatifs</h2>
            <div class="table-responsive">
                <table class="table table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Montant</th>
                            <th>Dur&eacute;e</th>
                            <th>Mensualit&eacute;</th>
                            <th>Co&ucirc;t total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>17 000 &euro;</td><td>84 mois</td><td>302,60 &euro;</td><td>25 418,40 &euro;</td></tr>
                        <tr><td>20 000 &euro;</td><td>84 mois</td><td>356,00 &euro;</td><td>29 904,00 &euro;</td></tr>
                        <tr><td>35 000 &euro;</td><td>96 mois</td><td>574,15 &euro;</td><td>55 118,40 &euro;</td></tr>
                        <tr><td>45 000 &euro;</td><td>96 mois</td><td>738,20 &euro;</td><td>70 867,20 &euro;</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="small text-muted mt-2">
                Exemple repr&eacute;sentatif en appliquant le bar&egrave;me l&eacute;gal : pr&ecirc;t &agrave; temp&eacute;rament tous motifs de 25 000 &euro;.
                TAEG (Taux Annuel Effectif Global) de 12,99%. Taux d&eacute;biteur annuel fixe : 12,99%.
                84 mensualit&eacute;s de 445,00 &euro;. Montant total d&ucirc; : 37 380,00 &euro;.
                Sous r&eacute;serve d'acceptation du dossier.
            </p>
        </div>
    </section>

    <!-- 7. 3 ETAPES -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Votre cr&eacute;dit en 3 &eacute;tapes</h2>
            <div class="row g-4 text-center">
                <div class="col-lg-4">
                    <div class="p-4">
                        <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;font-size:1.5rem;font-weight:700;background:#D30404;">1</div>
                        <h3 class="fs-6 fw-bold">Simulez en 30 secondes</h3>
                        <p class="small text-muted">Choisissez votre type de cr&eacute;dit, le montant et la dur&eacute;e &mdash; voyez imm&eacute;diatement vos mensualit&eacute;s.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4">
                        <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;font-size:1.5rem;font-weight:700;background:#D30404;">2</div>
                        <h3 class="fs-6 fw-bold">Faites votre demande en ligne</h3>
                        <p class="small text-muted">Recevez une r&eacute;ponse imm&eacute;diate. Nos experts analysent votre dossier dans les meilleurs d&eacute;lais.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4">
                        <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;font-size:1.5rem;font-weight:700;background:#D30404;">3</div>
                        <h3 class="fs-6 fw-bold">Fonds d&eacute;bloqu&eacute;s rapidement</h3>
                        <p class="small text-muted">Apr&egrave;s acceptation et signature, vos fonds sont vers&eacute;s sur votre compte.</p>
                    </div>
                </div>
            </div>
            <p class="text-center mt-4">
                <a href="#content-sim" class="btn btn-lg px-5 py-3 fw-bold shadow" style="background:#D30404;color:#fff;">
                    Simuler mon cr&eacute;dit maintenant <i class="bi bi-arrow-right"></i>
                </a>
            </p>
        </div>
    </section>

    <!-- 8. FAQ CONVERSION -->
    <section class="py-5">
        <div class="container" style="max-width:800px;">
            <h2 class="text-center mb-4 fw-bold">Questions fr&eacute;quentes</h2>

            <div class="accordion" id="accordionFAQ">
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1">Combien puis-je emprunter ?</button>
                    </h3>
                    <div id="faq-1" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <strong>De 5 000 &agrave; 100 000 EUR selon votre capacit&eacute; de remboursement.</strong> Le montant d&eacute;pend de vos revenus, charges et cr&eacute;dits en cours. Utilisez notre simulateur pour une estimation rapide.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2">Comment faire une demande de cr&eacute;dit ?</button>
                    </h3>
                    <div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <strong>Simulez en ligne, puis faites votre demande en quelques clics.</strong> S&eacute;lectionnez votre type de pr&ecirc;t, le montant et la dur&eacute;e. Remplissez le formulaire et recevez une r&eacute;ponse imm&eacute;diate.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3">Quel est le taux ?</button>
                    </h3>
                    <div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <strong>Taux pr&eacute;f&eacute;rentiel &agrave; partir de 5,95% TAEG</strong> applicable sur les pr&ecirc;ts &agrave; temp&eacute;rament. Conditions : propri&eacute;taire, CDI, taux d'endettement inf&eacute;rieur &agrave; 35%. Sous r&eacute;serve d'acceptation.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-4">Quels documents fournir ?</button>
                    </h3>
                    <div id="faq-4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <strong>Pi&egrave;ce d'identit&eacute;, 3 derni&egrave;res fiches de paie et relev&eacute;s bancaires.</strong> Pour un co-emprunteur, ajoutez sa pi&egrave;ce d'identit&eacute;. Tout autre revenu est aussi &agrave; fournir.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-5">Je peux changer d'avis ?</button>
                    </h3>
                    <div id="faq-5" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <strong>14 jours pour vous r&eacute;tracter, sans p&eacute;nalit&eacute;.</strong> C'est la loi luxembourgeoise. Remboursement anticip&eacute; possible &agrave; tout moment.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. CONTACT -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Nous sommes l&agrave; pour vous aider</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <i class="bi bi-geo-alt fs-1 text-primary"></i>
                    <h3 class="fs-6 fw-bold mt-2">Venez nous voir</h3>
                    <p class="small text-muted">13 rue de Reims<br>L-2417 Luxembourg<br>Lun-Ven : 9h30 &agrave; 19h</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-telephone fs-1 text-primary"></i>
                    <h3 class="fs-6 fw-bold mt-2">Appelez-nous</h3>
                    <p><a href="tel:+35220331412" class="text-decoration-none fw-bold">20 33 14 12</a></p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-envelope fs-1 text-primary"></i>
                    <h3 class="fs-6 fw-bold mt-2">&Eacute;crivez-nous</h3>
                    <p><a href="mailto:contact@expressfinance.lu" class="text-decoration-none fw-bold">contact@expressfinance.lu</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. CTA FINAL -->
    <section class="py-5 text-center" style="background:#1f2126;color:#fff;">
        <div class="container">
            <h2 class="mb-3 fw-bold" style="color:#fff;">Votre projet m&eacute;rite le bon financement.</h2>
            <p class="mb-4 fs-5" style="opacity:.7;max-width:500px;margin:0 auto;">
                Simulez votre cr&eacute;dit et recevez une r&eacute;ponse imm&eacute;diate.
            </p>
            <a href="#content-sim" class="btn btn-lg px-5 py-3 fw-bold shadow-lg" style="font-size:1.1rem;background:#D30404;color:#fff;">
                Simuler mon cr&eacute;dit maintenant <i class="bi bi-arrow-right"></i>
            </a>
            <p class="mt-3 small" style="opacity:.35;">
                Sans engagement &bull; Sous r&eacute;serve d'acceptation &bull; FIMAX Sarl &mdash; CSSF n&deg; 10084152
            </p>
        </div>
    </section>

    <!-- Disclaimer -->
    <div class="py-2 text-center bg-warning-subtle">
        <span class="fw-bold small">ATTENTION, EMPRUNTER DE L'ARGENT COUTE AUSSI DE L'ARGENT</span>
    </div>

</main>

<?php get_template_part('parts/footer'); ?>
