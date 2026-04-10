<?php
$product_code = get_field('product_code') ?: 'PAT';
$sim_title    = get_field('sim_title');

if (!$sim_title) {
    $sim_title = 'Simulez ' . strtolower(get_the_title());
}

get_template_part('parts/part-simulator', null, [
    'product_code'  => $product_code,
    'product_title' => $sim_title,
]);
