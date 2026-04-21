<?php
//
// Recommended way to include parent theme styles.
//  (Please see http://codex.wordpress.org/Child_Themes#How_to_Create_a_Child_Theme)
//  
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
function theme_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style')
    );
    wp_enqueue_script('custom_javascript', get_stylesheet_directory_uri() . '/customElements.js');
}
//
// Your code goes below
//
function auto_assign_category_from_user_meta($post_id, $post, $update) {
    // Only run on new posts
    if ($update) return;

    // Only apply to standard posts (or change to your CPT)
    if ($post->post_type !== 'post') return;

    $user_id = $post->post_author;

    // Get saved kit type
    $kit_type = get_user_meta($user_id, 'kit_type', true);

    if (!$kit_type) return;

    // Map dropdown values to category slugs
    $map = array(
        'Tech & Electronics' => 'tech-electronics',
        'Craft & Textile' => 'craft-textile',
        'Wellness' => 'wellness',
        'Science & Educational' => 'science-educational',
        'Art & Printmaking' => 'art-printmaking',
        'Food & Kitchen' => 'food-kitchen',
        'Outdoor & Nature' => 'outdoor-nature',
        'Kids & Family' => 'kids-family',
        'Other' => 'other'
    );

    if (isset($map[$kit_type])) {
        wp_set_post_categories($post_id, array(
            get_category_by_slug($map[$kit_type])->term_id
        ));
    }
}
add_action('wp_insert_post', 'auto_assign_category_from_user_meta', 10, 3);