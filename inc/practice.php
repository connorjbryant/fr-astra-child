<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action('the_content', 'howMany');
function howMany($content){
    $pattern = '/\bthe\b/i';

    $match = preg_match_all($pattern, $content);

    return $content . $match;
}

add_action('the_content', 'changeWord');
function changeWord($content){
    if(isset($_GET['string'])){
        $string = $_GET['string'];
    } else {
        $string = '';
    }

    $changeMe = preg_replace('/\bthe\b/i', $string, $content);

    $form = '<form method="GET"><input type="text" name="string"><button type="submit">Submit</button></form>';

    return $changeMe . $form;
}

add_action('wp', 'wooCookie');
function wooCookie(){
    WC()->session->set('connorCookie', 'Connor');

    $myCookie = WC()->session->get('connorCookie');

    echo $myCookie;
}

add_action('the_content', 'addAJAX');
function addAJAX($content){
    if(is_singular()){
        $rand = rand(1, 50);
        $new = '<p>' . $rand . '</p>';
    }

    return $content . $new;
}

add_action('the_title', 'updateTitle', 10, 2);
function updateTitle($title, $id){
    if(get_post_type($id) === 'product'){
        $shorttitle = substr($title, rand(0, 4), rand(5, 8));
        $newtitle = strlen($shorttitle);
        $target = 7;

        $isMatch = match(true){
            $newtitle <= $target => 'Match',
            $newtitle > $target => 'No match',
        };

        return $shorttitle . ' - ' . $isMatch;
    }
    return $title;
}