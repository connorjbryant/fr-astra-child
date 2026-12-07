<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action('wp', 'connorCookie');
function connorCookie(){
    WC()->session->set('woovar', 'bello');

    $var = WC()->session->get('woovar');

    echo $var;
}

add_action('the_content', 'myContent');
function myContent($content){
    if(is_singular()){
        $new = '<p id="ajax">Hi</p><button class="js-btn">Click me</button>';
    }

    return $new . $content;
}