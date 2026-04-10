<div class='attention mt-4 mb-3'>
    <span class='bg-light rounded p-2'>ATTENTION, EMPRUNTER DE L'ARGENT COUTE AUSSI DE L'ARGENT</span>
</div>
<footer id="footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-top">
                <img class="footer-logo" alt="logo Express Finance Luxembourg" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-lu.png" width="140">
                <ul id='social' class="footer-social">
                    <li>
                        <a href="https://www.facebook.com/expressfinance.lu/" aria-label="Facebook" rel="nofollow noopener noreferrer">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/expressfinance.lu/" aria-label="Instagram" rel="nofollow noopener noreferrer">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Footer 4 colonnes -->
            <div class="footer-columns">
                <div class="footer-col">
                    <h4 class="footer-col-title">Nos credits</h4>
                    <a href="<?php echo esc_url(home_url('/credits/pret-personnel/')); ?>">Pret personnel</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-voiture/')); ?>">Credit voiture</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-voiture-neuve/')); ?>">Voiture neuve</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-voiture-occasion/')); ?>">Voiture occasion</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-travaux/')); ?>">Credit travaux</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-energie/')); ?>">Credit energie</a>
                    <a href="<?php echo esc_url(home_url('/credits/regroupement-de-credits/')); ?>">Regroupement</a>
                    <a href="<?php echo esc_url(home_url('/credits/credit-hypothecaire/')); ?>">Credit hypothecaire</a>
                </div>
                <div class="footer-col">
                    <h4 class="footer-col-title">Organismes</h4>
                    <a href="<?php echo esc_url(home_url('/organismes/')); ?>">Tous les organismes</a>
                    <h4 class="footer-col-title mt-3">Simuler</h4>
                    <a href="<?php echo esc_url(home_url('/#content-sim')); ?>">Simuler mon credit</a>
                </div>
                <div class="footer-col">
                    <h4 class="footer-col-title">Ressources</h4>
                    <a href="<?php echo esc_url(home_url('/guide-pratique/')); ?>">Guides pratiques</a>
                    <a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
                    <a href="<?php echo esc_url(home_url('/a-propos/')); ?>">A propos</a>
                    <h4 class="footer-col-title mt-3">Legal</h4>
                    <a href="<?php echo esc_url(home_url('/mentions-legales/')); ?>">Mentions legales</a>
                    <a href="<?php echo esc_url(home_url('/politique-de-confidentialite/')); ?>">Politique de confidentialite</a>
                    <a href="<?php echo esc_url(home_url('/vie-privee/')); ?>">Vie privee</a>
                </div>
                <div class="footer-col">
                    <h4 class="footer-col-title">Contact</h4>
                    <a href="tel:+35220331412" class="footer-phone"><i class="bi bi-telephone"></i> 20.33.14.12</a>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>">Formulaire de contact</a>
                    <p class="footer-schedule">Lun-Ven : 9h-18h</p>
                </div>
            </div>

            <div class="footer-legal">
                <p>Express Finance&reg; marque commerciale de FIMAX S&agrave;rl &mdash; Courtier et interm&eacute;diaire ind&eacute;pendant en cr&eacute;dit</p>
                <p>RC N&deg; B218873 &mdash; Autorisation N&deg; 10084152 &mdash; Agr&eacute;&eacute; par le Minist&egrave;re de l'Economie</p>
            </div>
            <div class="footer-copyright">
                &copy; expressfinance.lu | <?php echo date('Y'); ?> - Tous droits reserves.
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
