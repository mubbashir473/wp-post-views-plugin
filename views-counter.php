<?php
/*
Plugin Name: Post View Counter
Description: Counts and displays post views.
Version: 1.0
Author: Mubbashir Hassan
*/

defined('ABSPATH') or die;
// Increment views on single post visit
function pvc_set_post_views($postID) {
    $views = get_post_meta($postID, 'pvc_views', true);
    $views = ($views == '') ? 0 : $views;
    $views++;
    update_post_meta($postID, 'pvc_views', $views);
}

function pvc_track_views() {
    if (is_single()) {
        pvc_set_post_views(get_the_ID());
    }
}
add_action('wp_head', 'pvc_track_views');


// function pvc_display_views($content) {
//     if (is_single() || is_home() || is_archive()) {
//         $views = get_post_meta(get_the_ID(), 'pvc_views', true);
//         $views = ($views == '') ? 0 : $views;
//         $views_output = "<div><strong> Views: " . $views . "</strong></div>";
//         $content = $views_output . $content;


//     }
//     return $content;
// }
// add_filter('the_content', 'pvc_display_views');


function pvc_display_views_content($content){
    if (is_single()) {
        $views = (int) get_post_meta(get_the_ID(), 'pvc_views', true);
        $html  = '<div class="pvc-views" style="margin-bottom:8px;"><strong>👁️ Views: ' . $views . '</strong></div>';
        return $html . $content;
    }
    return $content;
}

function pvc_display_views_excerpt($excerpt){
    $views = (int) get_post_meta(get_the_ID(), 'pvc_views', true);
    $html  = '<div class="pvc-views" style="margin-bottom:8px;"><strong>👁️ Views: ' . $views . '</strong></div>';
    return $html . $excerpt;
}

add_filter('the_content', 'pvc_display_views_content');
add_filter('the_excerpt', 'pvc_display_views_excerpt');