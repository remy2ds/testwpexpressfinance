<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index,follow">
    <?php wp_head(); ?>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MZG48QM');</script>
    <!-- End Google Tag Manager -->

    <!-- TrustBox script -->
    <script type="text/javascript" src="//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
    <!-- End TrustBox script -->
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// ── Barre environnement (alpha/beta uniquement) ──
$_cx_host = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : '';
$_cx_env  = '';
if (strpos($_cx_host, 'alpha.') === 0) {
    $_cx_env = 'ALPHA';
} elseif (strpos($_cx_host, 'beta.') === 0) {
    $_cx_env = 'BETA';
}
if ($_cx_env !== '') :
    $_cx_env_color = ($_cx_env === 'ALPHA') ? '#E23F17' : '#FBC900';
    $_cx_env_text  = ($_cx_env === 'ALPHA') ? '#fff' : '#01202C';
?>
<div id="cx-envbar" style="position:fixed;bottom:0;left:0;right:0;z-index:100000;background:<?php echo $_cx_env_color; ?>;color:<?php echo $_cx_env_text; ?>;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:13px;font-weight:600;text-align:center;user-select:none;line-height:1">
    <div style="padding:6px 0;letter-spacing:1px"><?php echo $_cx_env; ?> &mdash; <?php echo esc_html($_cx_host); ?></div>
</div>
<?php endif; ?>

<header>
    <nav class="navbar">
        <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <img class="img-logo" alt="<?php bloginfo('name'); ?>" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-lu.png" width="140">
            </a>
        <?php endif; ?>

        <?php if (has_nav_menu('header-menu')) : ?>
            <button class="menu-toggle" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <?php wp_nav_menu([
                'theme_location' => 'header-menu',
                'container'      => 'div',
                'container_class'=> 'header-nav',
                'menu_class'     => 'nav-menu',
                'depth'          => 2,
                'fallback_cb'    => false,
            ]); ?>
        <?php endif; ?>

        <div class="header-contact">
            <!-- TrustBox widget - Micro TrustScore -->
            <div class="trustpilot-widget" data-locale="fr-FR" data-template-id="5419b637fa0340045cd0c936" data-businessunit-id="5fb7a9dfd036950001bc7008" data-style-height="20px" data-style-width="100%">
                <a href="https://www.trustpilot.com/review/expressfinance.lu" target="_blank" rel="noopener">Trustpilot</a>
            </div>
            <!-- End TrustBox widget -->
            <a class="btn-phone" href="tel:+35220331412">
                <i class="bi bi-telephone-fill"></i> <strong>20.33.14.12</strong>
            </a>
        </div>
    </nav>
</header>
