<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action('wp', 'myMessage');
function myMessage(){
    WC()->session->set('message', 'howdy');

    $message = WC()->session->get('message');

    echo $message;
}

add_action('the_content', 'connorContent');
function connorContent($content){
    if(is_singular()){
        $new = '<p id="ajax">sdsdf</p><button class="js-start">Click Me</button>';
    }

    return $content . $new;
}