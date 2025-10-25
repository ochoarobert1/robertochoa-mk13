<?php
// Enable REST API
add_action('rest_api_init', function() {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function($value) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        return $value;
    });
});

// Add custom post meta fields
add_action('init', function() {
    register_meta('post', 'custom_field', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ]);
});

// Add theme support
add_theme_support('post-thumbnails');
add_theme_support('title-tag');

// Enqueue admin scripts for meta boxes
add_action('add_meta_boxes', function() {
    add_meta_box(
        'custom_fields',
        'Custom Fields',
        'custom_fields_callback',
        'post'
    );
});

function custom_fields_callback($post) {
    wp_nonce_field('custom_fields_nonce', 'custom_fields_nonce');
    $value = get_post_meta($post->ID, 'custom_field', true);
    echo '<label for="custom_field">Custom Field:</label>';
    echo '<input type="text" id="custom_field" name="custom_field" value="' . esc_attr($value) . '" />';
}

// Save custom fields
add_action('save_post', function($post_id) {
    if (!isset($_POST['custom_fields_nonce']) || !wp_verify_nonce($_POST['custom_fields_nonce'], 'custom_fields_nonce')) {
        return;
    }
    if (isset($_POST['custom_field'])) {
        update_post_meta($post_id, 'custom_field', sanitize_text_field($_POST['custom_field']));
    }
});
?>