<?php
$title = get_field('faq_title') ?: 'Questions & Reponses';
$items = get_field('faq_items');
$block_id = $block['id'] ?? 'faq-' . wp_unique_id();

if (empty($items) && is_admin()) {
    echo '<p class="text-muted text-center p-4">Ajoutez des questions/reponses dans les champs ACF.</p>';
    return;
}
if (empty($items)) return;
?>
<section class="faq-section py-4">
    <h2 class="text-center mb-4 fw-bold"><?php echo esc_html($title); ?></h2>
    <div class="accordion" id="accordion-<?php echo esc_attr($block_id); ?>">
        <?php foreach ($items as $i => $item) : ?>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr($block_id); ?>-<?php echo $i; ?>">
                        <?php echo esc_html($item['question']); ?>
                    </button>
                </h3>
                <div id="<?php echo esc_attr($block_id); ?>-<?php echo $i; ?>" class="accordion-collapse collapse" data-bs-parent="#accordion-<?php echo esc_attr($block_id); ?>">
                    <div class="accordion-body"><?php echo wp_kses_post($item['answer']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
