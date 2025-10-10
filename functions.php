<?php
function bewitched_bargains_enqueue_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('bewitched-style', get_stylesheet_directory_uri() . '/css/allhallows-style.css');

    // Enqueue jQuery (comes with WordPress)
    wp_enqueue_script('jquery');

    // Enqueue custom JS
    wp_enqueue_script('bewitched-js', get_template_directory_uri() . '/js/jquery.allhallows.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'bewitched_bargains_enqueue_scripts');
?>
