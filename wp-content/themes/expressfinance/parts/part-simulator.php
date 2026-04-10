<?php
/**
 * Template part: Simulateur Express Finance
 * Charge le simulateur legacy (dpi-Sim-plugins.js) avec le formulaire qui poste vers demande.expressfinance.lu
 *
 * Args (via $args):
 *   product_code  — Code CSV (PAT, PAnew, PAnewoccase, PAoccase, PT, PE, REGR, PH, PATCL)
 *   product_title — Titre affiche (ex: "votre credit")
 */
$product_code  = $args['product_code'] ?? 'PAT';
$product_title = $args['product_title'] ?? 'votre credit';
?>

<div id="content-sim" data-product="<?php echo esc_attr($product_code); ?>">
    <h2 class="text-center mb-3 fw-bold">Simulez <?php echo esc_html($product_title); ?></h2>

    <div id="SimM" class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="bg-white rounded-4 p-4">

                <div class="row intro">
                    <div class="col-sm-8 col-xs-6">
                        <p class="fw-bold">Votre cr&eacute;dit au Luxembourg</p>
                    </div>
                    <div class="col-sm-4 col-xs-6">
                        <p class="badgeTaux inside">Taux avantageux<br>&agrave; partir de<br><span id="tauxAnn">5,95%<span>*</span></span></p>
                    </div>
                </div>

                <div id="SimM" class="row">
                    <!-- Step 1: Product type -->
                    <div class="col-md-12 simCol">
                        <span class="tSim tSim1">
                            <span>1</span>S&eacute;lectionnez votre type de pr&ecirc;t
                            <select id="simCho" class="simCho" style="display: none;">
                                <option value="PAT" <?php selected($product_code, 'PAT'); ?>>Cr&eacute;dit Personnel</option>
                                <option value="PT" <?php selected($product_code, 'PT'); ?>>Cr&eacute;dit Travaux</option>
                                <option value="PE" <?php selected($product_code, 'PE'); ?>>Cr&eacute;dit Travaux &Eacute;nergie</option>
                                <option value="PAnew" <?php selected($product_code, 'PAnew'); ?>>Cr&eacute;dit Voiture Neuve</option>
                                <option value="PAnewoccase" <?php selected($product_code, 'PAnewoccase'); ?>>Voiture Occasion moins de 3 ans</option>
                                <option value="PAoccase" <?php selected($product_code, 'PAoccase'); ?>>Voiture Occasion plus de 3 ans</option>
                                <option value="REGR" <?php selected($product_code, 'REGR'); ?>>Rachats des Cr&eacute;dits Personnels</option>
                                <option value="PATCL" <?php selected($product_code, 'PATCL'); ?>>Cr&eacute;dit Personnel - Bar&egrave;me l&eacute;gal</option>
                            </select>
                        </span>
                    </div>

                    <!-- Step 2: Amount slider -->
                    <div class="col-md-12 simCol">
                        <span class="tSim">
                            <span>2</span>S&eacute;lectionnez votre montant <a id="selectMount"><i id="toggleIcon" class="bi bi-toggle-off"></i> montant pr&eacute;cis</a>
                        </span>
                        <div id="countAmou" class="countAmou col-md-12 clear">
                            <button id="slider_less" type="button" class="slider_less"><i class="bi bi-dash"></i></button>
                            <button id="slider_more" type="button" class="slider_more"><i class="bi bi-plus"></i></button>
                            <div id="ui-slider-cont" class="ui-slider-cont row">
                                <div id="sliderAmount" class="sliderAmount ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content">
                                    <span class="tick" style="left: 0%;"><span id="sliderAmouMin">5000&euro;</span></span>
                                    <?php for ($i = 5; $i <= 95; $i += 5) : ?>
                                        <span class="tick <?php echo ($i % 10 !== 0) ? 'd-none d-md-inline' : ''; ?>" style="left:<?php echo $i; ?>%;"><span></span></span>
                                    <?php endfor; ?>
                                    <span class="tick" style="left: 100%;"><span id="sliderAmouMax">100000&euro;</span></span>
                                    <div id="bg" class="bg"></div>
                                    <span class="ui-slider-handle ui-state-default ui-corner-all" tabindex="0" style="left: 50%;"><span class="val">50.000,00 &euro;</span></span>
                                </div>
                            </div>
                        </div>
                        <div id="inputAmountContainer" class="col-md-12 clear d-none">
                            <form class="form-inline">
                                <div class="form-group">
                                    <label class="visually-hidden" for="exampleInputAmount">Montant (en euros)</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" step="500" id="exampleInputAmount" placeholder="Montant" min="5000" max="100000">
                                        <div class="input-group-text">&euro;</div>
                                    </div>
                                    <button id="exampleInputAmountSubmit" type="submit" class="btn btn-primary">Appliquer</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Step 3: Monthly payment -->
                    <div class="col-md-12 simCol">
                        <span class="tSim noSlider"><span>3</span>Choisissez votre mensualit&eacute;</span>
                        <div id="propal"><div id="firstPack"></div><div id="propalMoreContainer"><div id="propalSeeMoreBtn" class="d-none"><span>Voir plus <i class="bi bi-chevron-double-right"></i></span></div><div id="propalMore" class="d-none"></div></div></div>
                        <div class="CB"></div>
                    </div>

                    <!-- Step 4: CTA -->
                    <div class="col-md-12 ctaCol simCol">
                        <div id="cta" class="row">
                            <span class="tSim noSlider"><span>4</span>Demandez votre cr&eacute;dit Luxembourg en ligne</span>

                            <div class="col-md-8 col-sm-8 ctaColInside">
                                <form id="ASKyy" method="POST" action="https://demande.expressfinance.lu/1qpp/Simulation/fr">
                                    <button id="SimAsk" type="submit" class="SimAsk">
                                        <div class="dpi-ContainerCTA-Text">
                                            <strong>Je fais ma demande en ligne</strong><br>
                                            Je re&ccedil;ois une r&eacute;ponse imm&eacute;diate
                                            <i class="bi bi-chevron-right"></i>
                                        </div>
                                    </button>
                                </form>
                            </div>

                            <div class="col-md-4 col-sm-4 ctaColInside">
                                <ul class="resum">
                                    <li>Montant&nbsp;:&nbsp;<span id="amount" class="amount">0&euro;</span></li>
                                    <li><span id="resumTauxLabel">TAEG</span>&nbsp;:&nbsp;<span id="JKP" class="JKP">0%*</span></li>
                                    <li>Mensualit&eacute;&nbsp;:&nbsp;<span id="mensu" class="mensu">0&euro;</span></li>
                                    <li>Dur&eacute;e&nbsp;:&nbsp;<span id="time" class="time">0 mois</span></li>
                                    <li>Co&ucirc;t Total&nbsp;:&nbsp;<span id="allCost" class="allCost">0&euro;</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Legal text (populated by dpi-Sim-plugins.js) -->
    <div id="legal" class="bg-body-tertiary p-3 rounded mt-3"></div>

    <script>
    jQuery(function($) {
        var la = $('html').attr('lang') || 'fr-FR';
        if (document.getElementById('SimM')) {
            $('#SimM').dpiSim({mensuMode: 'slybox'});
        }
    });
    </script>
</div>
