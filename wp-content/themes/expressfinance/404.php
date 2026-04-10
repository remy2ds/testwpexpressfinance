<?php
get_template_part('parts/header');
get_template_part('parts/part-layout-open');
?>

<h1>Page introuvable</h1>
<p>La page que vous recherchez n'existe pas ou a ete deplacee.</p>
<p><a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Retour a l'accueil</a></p>

<?php
get_template_part('parts/part-layout-close');
get_template_part('parts/footer');
?>
