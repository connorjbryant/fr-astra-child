<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// add_filter('the_title', 'newTitle', 10, 2);
// function newTitle($title, $id){
//     if(get_post_type() === 'product'){
//         $newtitle = substr($title, rand(0, 4), rand(5, 8));
//         $newTLength = strlen($newtitle);
//         $target = 7;

//         $check = match(true) {
//             $newtitle < $target => 'No match',
//             $newtitle > $target => 'Match',
//         };
//         return $newtitle . $check;
//     }
//     return $title;
// }