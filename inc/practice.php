<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// add_filter('the_title', 'myTitle', 10, 2);
// function myTitle($title, $id){
//     if(get_post_type() === 'product'){
//         $newVal = substr($title, rand(0, 3), rand(4, 7));
//         $newValSize = strlen($newVal);
//         $target = 5;

//         $matchVal = match(true){
//             $target <= $newValSize => 'True',
//             $target > $newValSize => 'False',
//         };

//         return $matchVal . $newVal;
//     }
//     return $title;
// }