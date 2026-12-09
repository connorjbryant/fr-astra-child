<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// add_action('wp', 'connorInfo');
// function connorInfo(){
//     WC()->session->set('info', 'connor');

//     $info = WC()->session->get('info');

//     echo $info;
// }

// add_action('the_content', 'connorMessage');
// function connorMessage($content){
//     if(is_singular()){
//         $new = '<p id="ajax">Test</p><button class="js-btn">Click</button>';
//     }

//     return $new . $content;
// }

add_filter('the_content', 'connor_message');
function connor_message($content){
    if (is_checkout()){
        $notice = '<p class=woocommerce-info>Connor was here</p>';
        $content = $notice . $content;
    }
    return $content;
}