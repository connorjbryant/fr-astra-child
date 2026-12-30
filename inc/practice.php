<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter('the_content', 'CrazyLink');
function CrazyLink($content){
    $link = '';
    $products = get_posts(array(
        'fields'    => 'ids',
        'post_type' => 'product',
        'posts_per_page'    => rand(1, 8),
    ));

    foreach($products as $p){
        $url = add_query_arg(
            array(
                'add-to-cart'   => $p,
                'quantity'      => rand(1, 8),
            ),
            wc_get_cart_url()
        );

        $link .= '<a href=' . esc_url($url) . '>Click me</a>';
    }

    return $content . $link;
}