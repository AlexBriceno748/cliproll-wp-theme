<?php
/**
 * ClipRoll Theme Functions
 *
 * @package ClipRoll
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Include demo content if it exists
$demo_content_file = get_template_directory() . '/inc/demo-content.php';
if (file_exists($demo_content_file)) {
    require $demo_content_file;
}

/**
 * Theme Setup
 */
function cliproll_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('post-formats', array('video'));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'cliproll'),
        'footer' => esc_html__('Footer Menu', 'cliproll'),
    ));

    // Add image sizes
    add_image_size('cliproll-thumbnail', 300, 400, true);
    add_image_size('cliproll-avatar', 100, 100, true);
    add_image_size('cliproll-hero', 1200, 600, true);
    add_image_size('cliproll-video-preview', 320, 568, true); // 9:16 aspect ratio
}
add_action('after_setup_theme', 'cliproll_setup');

/**
 * Register Custom Post Type for Videos
 */
function cliproll_register_video_post_type() {
    $labels = array(
        'name'                  => _x('Videos', 'Post Type General Name', 'cliproll'),
        'singular_name'         => _x('Video', 'Post Type Singular Name', 'cliproll'),
        'menu_name'             => __('Videos', 'cliproll'),
        'name_admin_bar'        => __('Video', 'cliproll'),
        'archives'              => __('Video Archives', 'cliproll'),
        'attributes'            => __('Video Attributes', 'cliproll'),
        'parent_item_colon'     => __('Parent Video:', 'cliproll'),
        'all_items'             => __('All Videos', 'cliproll'),
        'add_new_item'          => __('Add New Video', 'cliproll'),
        'add_new'               => __('Add New', 'cliproll'),
        'new_item'              => __('New Video', 'cliproll'),
        'edit_item'             => __('Edit Video', 'cliproll'),
        'update_item'           => __('Update Video', 'cliproll'),
        'view_item'             => __('View Video', 'cliproll'),
        'view_items'            => __('View Videos', 'cliproll'),
        'search_items'          => __('Search Videos', 'cliproll'),
        'not_found'             => __('Not found', 'cliproll'),
        'not_found_in_trash'    => __('Not found in Trash', 'cliproll'),
        'featured_image'        => __('Featured Image', 'cliproll'),
        'set_featured_image'    => __('Set featured image', 'cliproll'),
        'remove_featured_image' => __('Remove featured image', 'cliproll'),
        'use_featured_image'    => __('Use as featured image', 'cliproll'),
        'insert_into_item'      => __('Insert into video', 'cliproll'),
        'uploaded_to_this_item' => __('Uploaded to this video', 'cliproll'),
        'items_list'            => __('Videos list', 'cliproll'),
        'items_list_navigation' => __('Videos list navigation', 'cliproll'),
        'filter_items_list'     => __('Filter videos list', 'cliproll'),
    );

    $args = array(
        'label'                 => __('Video', 'cliproll'),
        'description'           => __('ClipRoll videos', 'cliproll'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'thumbnail', 'comments', 'author', 'custom-fields'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-video-alt3',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => array('slug' => 'videos'),
    );

    register_post_type('video', $args);
}
add_action('init', 'cliproll_register_video_post_type');

/**
 * Add Video Meta Boxes
 */
function cliproll_add_video_meta_boxes() {
    add_meta_box(
        'video_details',
        __('Video Details', 'cliproll'),
        'cliproll_video_meta_box_callback',
        'video',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cliproll_add_video_meta_boxes');

/**
 * Video Meta Box Callback
 */
function cliproll_video_meta_box_callback($post) {
    wp_nonce_field('cliproll_save_video_meta', 'cliproll_video_meta_nonce');

    $video_url = get_post_meta($post->ID, 'video_url', true);
    $video_file = get_post_meta($post->ID, 'video_file', true);
    $likes_count = get_post_meta($post->ID, 'likes_count', true);
    $shares_count = get_post_meta($post->ID, 'shares_count', true);
    $views_count = get_post_meta($post->ID, 'views_count', true);
    $video_duration = get_post_meta($post->ID, 'video_duration', true);

    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="video_url"><?php _e('Video URL (YouTube, TikTok, etc.)', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="url" id="video_url" name="video_url" value="<?php echo esc_attr($video_url); ?>" class="regular-text" />
                <p class="description"><?php _e('Enter a video URL from YouTube, TikTok, or other video platforms.', 'cliproll'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="video_file"><?php _e('Video File', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="file" id="video_file" name="video_file" accept="video/*" />
                <?php if ($video_file) : ?>
                    <p><strong><?php _e('Current video:', 'cliproll'); ?></strong> <?php echo esc_html(basename($video_file)); ?></p>
                <?php endif; ?>
                <p class="description"><?php _e('Upload a video file (MP4 recommended). Maximum size: 100MB. For best results, use vertical videos (9:16 aspect ratio).', 'cliproll'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="likes_count"><?php _e('Likes Count', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="number" id="likes_count" name="likes_count" value="<?php echo esc_attr($likes_count); ?>" min="0" />
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="shares_count"><?php _e('Shares Count', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="number" id="shares_count" name="shares_count" value="<?php echo esc_attr($shares_count); ?>" min="0" />
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="views_count"><?php _e('Views Count', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="number" id="views_count" name="views_count" value="<?php echo esc_attr($views_count); ?>" min="0" />
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="video_duration"><?php _e('Video Duration (seconds)', 'cliproll'); ?></label>
            </th>
            <td>
                <input type="number" id="video_duration" name="video_duration" value="<?php echo esc_attr($video_duration); ?>" min="0" />
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save Video Meta Box Data
 */
function cliproll_save_video_meta($post_id) {
    if (!isset($_POST['cliproll_video_meta_nonce']) || !wp_verify_nonce($_POST['cliproll_video_meta_nonce'], 'cliproll_save_video_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save video URL
    if (isset($_POST['video_url'])) {
        update_post_meta($post_id, 'video_url', sanitize_url($_POST['video_url']));
    }

    // Handle video file upload
    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = wp_upload_dir();
        $video_dir = $upload_dir['basedir'] . '/videos/';
        
        // Create videos directory if it doesn't exist
        if (!file_exists($video_dir)) {
            wp_mkdir_p($video_dir);
        }

        $file_name = sanitize_file_name($_FILES['video_file']['name']);
        $file_path = $video_dir . $file_name;
        
        // Check file size (100MB limit)
        if ($_FILES['video_file']['size'] > 100 * 1024 * 1024) {
            wp_die(__('Video file is too large. Maximum size is 100MB.', 'cliproll'));
        }

        // Check file type
        $allowed_types = array('video/mp4', 'video/webm', 'video/ogg', 'video/mov');
        if (!in_array($_FILES['video_file']['type'], $allowed_types)) {
            wp_die(__('Invalid video file type. Please upload MP4, WebM, OGG, or MOV files.', 'cliproll'));
        }

        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $file_path)) {
            update_post_meta($post_id, 'video_file', $upload_dir['baseurl'] . '/videos/' . $file_name);
            
            // Generate thumbnail if possible
            cliproll_generate_video_thumbnail($file_path, $post_id);
        }
    }

    // Save counts
    if (isset($_POST['likes_count'])) {
        update_post_meta($post_id, 'likes_count', intval($_POST['likes_count']));
    }
    if (isset($_POST['shares_count'])) {
        update_post_meta($post_id, 'shares_count', intval($_POST['shares_count']));
    }
    if (isset($_POST['views_count'])) {
        update_post_meta($post_id, 'views_count', intval($_POST['views_count']));
    }
    if (isset($_POST['video_duration'])) {
        update_post_meta($post_id, 'video_duration', intval($_POST['video_duration']));
    }
}
add_action('save_post', 'cliproll_save_video_meta');

/**
 * Generate video thumbnail
 */
function cliproll_generate_video_thumbnail($video_path, $post_id) {
    // This would require FFmpeg to be installed on the server
    // For now, we'll use a placeholder
    if (!has_post_thumbnail($post_id)) {
        // Set a default thumbnail
        $default_thumbnail = get_template_directory_uri() . '/assets/images/video-placeholder.jpg';
        // You would need to create this placeholder image
    }
}

/**
 * Enqueue Scripts and Styles
 */
function cliproll_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('cliproll-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue custom CSS
    wp_enqueue_style('cliproll-custom', get_template_directory_uri() . '/assets/css/custom.css', array(), '1.0.0');
    
    // Enqueue editor styles
    wp_enqueue_style('cliproll-editor', get_template_directory_uri() . '/assets/css/editor-style.css', array(), '1.0.0');

    // Enqueue jQuery
    wp_enqueue_script('jquery');
    
    // Enqueue main JavaScript
    wp_enqueue_script('cliproll-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Enqueue navigation JavaScript
    wp_enqueue_script('cliproll-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array('jquery'), '1.0.0', true);

    // Localize script for AJAX
    wp_localize_script('cliproll-main', 'cliproll_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('cliproll_ajax_nonce'),
        'home_url' => home_url(),
    ));

    // Add comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'cliproll_scripts');

/**
 * Register Widget Areas
 */
function cliproll_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'cliproll'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'cliproll'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 1', 'cliproll'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here.', 'cliproll'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 2', 'cliproll'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here.', 'cliproll'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 3', 'cliproll'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Add widgets here.', 'cliproll'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'cliproll_widgets_init');

/**
 * Customizer Additions
 */
function cliproll_customize_register($wp_customize) {
    // Colors Section
    $wp_customize->add_section('cliproll_colors', array(
        'title'    => __('Theme Colors', 'cliproll'),
        'priority' => 20,
    ));

    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#ff6b9d',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'   => __('Primary Color', 'cliproll'),
        'section' => 'cliproll_colors',
        'description' => __('Main accent color for buttons and highlights', 'cliproll'),
    )));

    // Secondary Color
    $wp_customize->add_setting('secondary_color', array(
        'default'           => '#4ecdc4',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label'   => __('Secondary Color', 'cliproll'),
        'section' => 'cliproll_colors',
        'description' => __('Secondary accent color', 'cliproll'),
    )));

    // Background Color
    $wp_customize->add_setting('background_color', array(
        'default'           => '#0f0f23',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'background_color', array(
        'label'   => __('Background Color', 'cliproll'),
        'section' => 'cliproll_colors',
        'description' => __('Main background color', 'cliproll'),
    )));

    // Typography Section
    $wp_customize->add_section('cliproll_typography', array(
        'title'    => __('Typography', 'cliproll'),
        'priority' => 25,
    ));

    // Font Family
    $wp_customize->add_setting('font_family', array(
        'default'           => 'system',
        'sanitize_callback' => 'cliproll_sanitize_font_family',
    ));

    $wp_customize->add_control('font_family', array(
        'label'   => __('Font Family', 'cliproll'),
        'section' => 'cliproll_typography',
        'type'    => 'select',
        'choices' => array(
            'system' => 'System Fonts',
            'google' => 'Google Fonts',
            'custom' => 'Custom Font',
        ),
    ));

    // Google Font
    $wp_customize->add_setting('google_font', array(
        'default'           => 'Inter',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('google_font', array(
        'label'   => __('Google Font', 'cliproll'),
        'section' => 'cliproll_typography',
        'type'    => 'select',
        'choices' => array(
            'Inter' => 'Inter',
            'Poppins' => 'Poppins',
            'Roboto' => 'Roboto',
            'Open Sans' => 'Open Sans',
            'Montserrat' => 'Montserrat',
        ),
    ));

    // Hero Section
    $wp_customize->add_section('cliproll_hero', array(
        'title'    => __('Hero Section', 'cliproll'),
        'priority' => 30,
    ));

    // Show/Hide Hero
    $wp_customize->add_setting('show_hero', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('show_hero', array(
        'label'   => __('Show Hero Section', 'cliproll'),
        'section' => 'cliproll_hero',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Share Your Creativity',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title', array(
        'label'   => __('Hero Title', 'cliproll'),
        'section' => 'cliproll_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Create, share, and discover amazing short videos',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'cliproll'),
        'section' => 'cliproll_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_cta_text', array(
        'default'           => 'Start Creating',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_cta_text', array(
        'label'   => __('Hero CTA Text', 'cliproll'),
        'section' => 'cliproll_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_cta_link', array(
        'default'           => '#videos',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('hero_cta_link', array(
        'label'   => __('Hero CTA Link', 'cliproll'),
        'section' => 'cliproll_hero',
        'type'    => 'url',
    ));

    // Video Settings
    $wp_customize->add_section('cliproll_video', array(
        'title'    => __('Video Settings', 'cliproll'),
        'priority' => 35,
    ));

    // Auto-play videos
    $wp_customize->add_setting('autoplay_videos', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('autoplay_videos', array(
        'label'   => __('Auto-play Videos', 'cliproll'),
        'section' => 'cliproll_video',
        'type'    => 'checkbox',
        'description' => __('Automatically play videos when they come into view', 'cliproll'),
    ));

    // Videos per page
    $wp_customize->add_setting('videos_per_page', array(
        'default'           => 10,
        'sanitize_callback' => 'absint',
    ));

    $wp_customize->add_control('videos_per_page', array(
        'label'   => __('Videos per Page', 'cliproll'),
        'section' => 'cliproll_video',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 5,
            'max' => 50,
            'step' => 5,
        ),
    ));

    // Show video stats
    $wp_customize->add_setting('show_video_stats', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('show_video_stats', array(
        'label'   => __('Show Video Stats', 'cliproll'),
        'section' => 'cliproll_video',
        'type'    => 'checkbox',
        'description' => __('Display likes, comments, and shares count', 'cliproll'),
    ));

    // Social Media Links
    $wp_customize->add_section('cliproll_social', array(
        'title'    => __('Social Media', 'cliproll'),
        'priority' => 40,
    ));

    $social_platforms = array('facebook', 'twitter', 'instagram', 'youtube', 'tiktok', 'linkedin', 'pinterest');

    foreach ($social_platforms as $platform) {
        $wp_customize->add_setting('social_' . $platform, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control('social_' . $platform, array(
            'label'   => ucfirst($platform) . ' URL',
            'section' => 'cliproll_social',
            'type'    => 'url',
        ));
    }

    // Footer Section
    $wp_customize->add_section('cliproll_footer', array(
        'title'    => __('Footer Settings', 'cliproll'),
        'priority' => 45,
    ));

    $wp_customize->add_setting('footer_text', array(
        'default'           => '© 2024 ClipRoll. All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('footer_text', array(
        'label'   => __('Footer Text', 'cliproll'),
        'section' => 'cliproll_footer',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('show_footer_widgets', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('show_footer_widgets', array(
        'label'   => __('Show Footer Widgets', 'cliproll'),
        'section' => 'cliproll_footer',
        'type'    => 'checkbox',
    ));

    // Performance Section
    $wp_customize->add_section('cliproll_performance', array(
        'title'    => __('Performance', 'cliproll'),
        'priority' => 50,
    ));

    $wp_customize->add_setting('lazy_load_videos', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('lazy_load_videos', array(
        'label'   => __('Lazy Load Videos', 'cliproll'),
        'section' => 'cliproll_performance',
        'type'    => 'checkbox',
        'description' => __('Load videos only when they come into view', 'cliproll'),
    ));

    $wp_customize->add_setting('enable_infinite_scroll', array(
        'default'           => true,
        'sanitize_callback' => 'cliproll_sanitize_checkbox',
    ));

    $wp_customize->add_control('enable_infinite_scroll', array(
        'label'   => __('Enable Infinite Scroll', 'cliproll'),
        'section' => 'cliproll_performance',
        'type'    => 'checkbox',
        'description' => __('Automatically load more videos when scrolling', 'cliproll'),
    ));
}
add_action('customize_register', 'cliproll_customize_register');

/**
 * Customizer Sanitization Functions
 */
function cliproll_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? true : false);
}

function cliproll_sanitize_font_family($input) {
    $valid = array('system', 'google', 'custom');
    if (in_array($input, $valid)) {
        return $input;
    }
    return 'system';
}



/**
 * AJAX Handlers
 */

// Like Video
function cliproll_like_video() {
    check_ajax_referer('cliproll_ajax_nonce', 'nonce');

    $post_id = intval($_POST['post_id']);
    $user_id = get_current_user_id();

    if (!$user_id) {
        wp_die('User not logged in');
    }

    $liked_videos = get_user_meta($user_id, 'liked_videos', true);
    if (!is_array($liked_videos)) {
        $liked_videos = array();
    }

    $current_likes = get_post_meta($post_id, 'likes_count', true) ?: 0;

    if (in_array($post_id, $liked_videos)) {
        // Unlike
        $liked_videos = array_diff($liked_videos, array($post_id));
        $current_likes--;
        $action = 'unliked';
    } else {
        // Like
        $liked_videos[] = $post_id;
        $current_likes++;
        $action = 'liked';
    }

    update_user_meta($user_id, 'liked_videos', $liked_videos);
    update_post_meta($post_id, 'likes_count', $current_likes);

    wp_send_json_success(array(
        'action' => $action,
        'likes_count' => $current_likes
    ));
}
add_action('wp_ajax_cliproll_like_video', 'cliproll_like_video');
add_action('wp_ajax_nopriv_cliproll_like_video', 'cliproll_like_video');

// Follow User
function cliproll_follow_user() {
    check_ajax_referer('cliproll_ajax_nonce', 'nonce');

    $user_id = get_current_user_id();
    $follow_user_id = intval($_POST['user_id']);

    if (!$user_id || $user_id === $follow_user_id) {
        wp_die('Invalid request');
    }

    $following = get_user_meta($user_id, 'following_users', true);
    if (!is_array($following)) {
        $following = array();
    }

    $followers = get_user_meta($follow_user_id, 'followers', true);
    if (!is_array($followers)) {
        $followers = array();
    }

    if (in_array($follow_user_id, $following)) {
        // Unfollow
        $following = array_diff($following, array($follow_user_id));
        $followers = array_diff($followers, array($user_id));
        $action = 'unfollowed';
    } else {
        // Follow
        $following[] = $follow_user_id;
        $followers[] = $user_id;
        $action = 'followed';
    }

    update_user_meta($user_id, 'following_users', $following);
    update_user_meta($follow_user_id, 'followers', $followers);

    wp_send_json_success(array('action' => $action));
}
add_action('wp_ajax_cliproll_follow_user', 'cliproll_follow_user');
add_action('wp_ajax_nopriv_cliproll_follow_user', 'cliproll_follow_user');

// Load More Videos
function cliproll_load_more_videos() {
    check_ajax_referer('cliproll_ajax_nonce', 'nonce');

    $page = intval($_POST['page']);
    $posts_per_page = 10;

    $args = array(
        'post_type' => 'video',
        'post_status' => 'publish',
        'posts_per_page' => $posts_per_page,
        'paged' => $page,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $query = new WP_Query($args);
    $html = '';

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            ob_start();
            get_template_part('template-parts/content', 'video-item');
            $html .= ob_get_clean();
        }
        wp_reset_postdata();
    }

    wp_send_json_success(array(
        'html' => $html,
        'has_more' => $query->max_num_pages > $page
    ));
}
add_action('wp_ajax_cliproll_load_more_videos', 'cliproll_load_more_videos');
add_action('wp_ajax_nopriv_cliproll_load_more_videos', 'cliproll_load_more_videos');

// Upload Video
function cliproll_upload_video() {
    // Check nonce for upload form
    if (!wp_verify_nonce($_POST['video_upload_nonce'], 'cliproll_upload_video')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }

    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'User not logged in'));
    }

    if (!isset($_FILES['video_file']) || $_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error(array('message' => 'No video file uploaded'));
    }

    $upload_dir = wp_upload_dir();
    $video_dir = $upload_dir['basedir'] . '/videos/';
    
    if (!file_exists($video_dir)) {
        wp_mkdir_p($video_dir);
    }

    $file_name = sanitize_file_name($_FILES['video_file']['name']);
    $file_path = $video_dir . $file_name;
    
    // Check file size (100MB limit)
    if ($_FILES['video_file']['size'] > 100 * 1024 * 1024) {
        wp_send_json_error(array('message' => 'Video file is too large. Maximum size is 100MB.'));
    }

    // Check file type
    $allowed_types = array('video/mp4', 'video/webm', 'video/ogg', 'video/mov');
    if (!in_array($_FILES['video_file']['type'], $allowed_types)) {
        wp_send_json_error(array('message' => 'Invalid video file type. Please upload MP4, WebM, OGG, or MOV files.'));
    }

    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $file_path)) {
        // Create post
        $post_data = array(
            'post_title' => sanitize_text_field($_POST['video_title']),
            'post_content' => sanitize_textarea_field($_POST['video_description']),
            'post_status' => 'publish',
            'post_type' => 'video',
            'post_author' => get_current_user_id(),
        );

        $post_id = wp_insert_post($post_data);

        if ($post_id) {
            // Save video file path
            update_post_meta($post_id, 'video_file', $upload_dir['baseurl'] . '/videos/' . $file_name);
            
            // Set featured image if provided
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                require_once(ABSPATH . 'wp-admin/includes/media.php');
                
                $attachment_id = media_handle_upload('thumbnail', $post_id);
                if (!is_wp_error($attachment_id)) {
                    set_post_thumbnail($post_id, $attachment_id);
                }
            }

            wp_send_json_success(array(
                'message' => 'Video uploaded successfully!',
                'redirect_url' => get_permalink($post_id)
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to create post'));
        }
    } else {
        wp_send_json_error(array('message' => 'Failed to upload video file'));
    }
}
add_action('wp_ajax_cliproll_upload_video', 'cliproll_upload_video');

/**
 * Custom Template Functions
 */

// Get video duration
function cliproll_get_video_duration($post_id) {
    $video_file = get_post_meta($post_id, 'video_file', true);
    if (!$video_file) return '';

    $file_path = str_replace(wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $video_file);
    
    if (file_exists($file_path)) {
        $getID3 = new getID3;
        $file_info = $getID3->analyze($file_path);
        
        if (isset($file_info['playtime_seconds'])) {
            $duration = $file_info['playtime_seconds'];
            return gmdate('i:s', $duration);
        }
    }
    
    return '';
}

// Format number with K, M suffixes
function cliproll_format_number($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return $number;
}

// Check if user liked video
function cliproll_user_liked_video($post_id) {
    if (!is_user_logged_in()) return false;
    
    $user_id = get_current_user_id();
    $liked_videos = get_user_meta($user_id, 'liked_videos', true);
    
    if (!is_array($liked_videos)) return false;
    
    return in_array($post_id, $liked_videos);
}

// Check if user follows another user
function cliproll_user_follows($user_id, $follow_user_id) {
    if (!is_user_logged_in()) return false;
    
    $following = get_user_meta($user_id, 'following_users', true);
    
    if (!is_array($following)) return false;
    
    return in_array($follow_user_id, $following);
}

/**
 * Security Enhancements
 */

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Disable file editing in admin
define('DISALLOW_FILE_EDIT', true);

// Limit login attempts
function cliproll_limit_login_attempts($user, $username, $password) {
    if (!empty($username)) {
        $attempted_login = get_transient('attempted_login');
        
        if ($attempted_login === false) {
            $attempted_login = array();
        }
        
        if (isset($attempted_login[$username])) {
            $attempted_login[$username]++;
        } else {
            $attempted_login[$username] = 1;
        }
        
        set_transient('attempted_login', $attempted_login, 300);
        
        if ($attempted_login[$username] >= 5) {
            return new WP_Error('too_many_attempts', 'Too many failed login attempts. Please try again in 5 minutes.');
        }
    }
    
    return $user;
}
add_filter('authenticate', 'cliproll_limit_login_attempts', 30, 3);

/**
 * Performance Optimizations
 */

// Remove unnecessary WordPress features
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Optimize database
function cliproll_optimize_database() {
    global $wpdb;
    
    // Clean up post revisions
    $wpdb->query("DELETE FROM $wpdb->posts WHERE post_type = 'revision'");
    
    // Clean up auto drafts
    $wpdb->query("DELETE FROM $wpdb->posts WHERE post_status = 'auto-draft'");
    
    // Clean up spam comments
    $wpdb->query("DELETE FROM $wpdb->comments WHERE comment_approved = 'spam'");
    
    // Clean up trashed comments
    $wpdb->query("DELETE FROM $wpdb->comments WHERE comment_approved = 'trash'");
}
add_action('wp_scheduled_delete', 'cliproll_optimize_database');

/**
 * WooCommerce Support
 */
function cliproll_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'cliproll_woocommerce_support');

/**
 * BuddyPress Integration
 */
function cliproll_buddypress_integration() {
    if (function_exists('bp_is_active')) {
        // Add BuddyPress support
        add_theme_support('buddypress');
        
        // Customize BuddyPress profile fields
        add_filter('bp_get_the_profile_field_value', 'cliproll_customize_bp_profile_field', 10, 3);
    }
}
add_action('after_setup_theme', 'cliproll_buddypress_integration');

function cliproll_customize_bp_profile_field($value, $type, $id) {
    // Customize profile field display
    return $value;
}

/**
 * Customizer CSS
 */
function cliproll_customizer_css() {
    ?>
    <style type="text/css">
        .site-logo a {
            color: <?php echo get_theme_mod('primary_color', '#ff6b9d'); ?>;
        }
        
        .hero-section {
            background: linear-gradient(45deg, <?php echo get_theme_mod('primary_color', '#ff6b9d'); ?>, <?php echo get_theme_mod('secondary_color', '#4ecdc4'); ?>);
        }
    </style>
    <?php
}
add_action('wp_head', 'cliproll_customizer_css');

/**
 * Fallback Menu
 */
function cliproll_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/videos')) . '">Videos</a></li>';
    echo '<li><a href="' . esc_url(home_url('/trending')) . '">Trending</a></li>';
    if (is_user_logged_in()) {
        echo '<li><a href="' . esc_url(home_url('/upload')) . '">Upload</a></li>';
        echo '<li><a href="' . esc_url(home_url('/my-videos')) . '">My Videos</a></li>';
    } else {
        echo '<li><a href="' . esc_url(wp_login_url()) . '">Login</a></li>';
    }
    echo '</ul>';
}

/**
 * Add custom endpoints for video upload and user profiles
 */
function cliproll_add_rewrite_rules() {
    // Rewrite rules disabled - use WordPress admin pages instead
    // Create pages in WordPress admin with slugs: upload, profile, my-videos, trending, following
}
// add_action('init', 'cliproll_add_rewrite_rules');

/**
 * Flush rewrite rules on theme activation
 */
function cliproll_theme_activation() {
    cliproll_add_rewrite_rules();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'cliproll_theme_activation');

/**
 * Add custom query vars
 */
function cliproll_add_query_vars($vars) {
    $vars[] = 'video_upload';
    $vars[] = 'user_profile';
    return $vars;
}
add_filter('query_vars', 'cliproll_add_query_vars');

/**
 * Template redirect for custom pages
 */
function cliproll_template_redirect() {
    // This function is disabled - use WordPress admin pages instead
    // Create pages in WordPress admin with slugs: upload, profile, my-videos, trending, following
    // Then assign the corresponding page templates to each page
}
// add_action('template_redirect', 'cliproll_template_redirect');

/**
 * Add custom body classes
 */
function cliproll_body_classes($classes) {
    if (is_singular('video')) {
        $classes[] = 'single-video';
    }
    
    if (is_post_type_archive('video')) {
        $classes[] = 'video-archive';
    }
    
    return $classes;
}
add_filter('body_class', 'cliproll_body_classes');

/**
 * Custom excerpt length for videos
 */
function cliproll_excerpt_length($length) {
    if (is_singular('video') || is_post_type_archive('video')) {
        return 20;
    }
    return $length;
}
add_filter('excerpt_length', 'cliproll_excerpt_length');

/**
 * Custom excerpt more
 */
function cliproll_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'cliproll_excerpt_more');

/**
 * Add video support to search
 */
function cliproll_search_filter($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('post_type', array('post', 'video'));
    }
}
add_action('pre_get_posts', 'cliproll_search_filter');

/**
 * Add video count to user profiles
 */
function cliproll_user_video_count($user_id) {
    $args = array(
        'post_type' => 'video',
        'post_status' => 'publish',
        'author' => $user_id,
        'posts_per_page' => -1,
    );
    
    $query = new WP_Query($args);
    return $query->found_posts;
}

/**
 * Add follower count to user profiles
 */
function cliproll_user_follower_count($user_id) {
    $followers = get_user_meta($user_id, 'followers', true);
    return is_array($followers) ? count($followers) : 0;
}

/**
 * Add following count to user profiles
 */
function cliproll_user_following_count($user_id) {
    $following = get_user_meta($user_id, 'following_users', true);
    return is_array($following) ? count($following) : 0;
}

/**
 * Theme Demo Import Support
 */
function cliproll_demo_import_files() {
    return array(
        array(
            'import_file_name'           => 'ClipRoll Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo/demo-content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo/widgets.json',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/screenshot.png',
            'preview_url'                => 'https://demo.cliproll.com',
        ),
    );
}
add_filter('pt-ocdi/import_files', 'cliproll_demo_import_files');

/**
 * After demo import setup
 */
function cliproll_after_demo_import() {
    // Set up menus
    $primary_menu = get_term_by('name', 'Primary Menu', 'nav_menu');
    if ($primary_menu) {
        set_theme_mod('nav_menu_locations', array(
            'primary' => $primary_menu->term_id,
        ));
    }
    
    // Set up homepage
    $homepage = get_page_by_title('Home');
    if ($homepage) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $homepage->ID);
    }
    
    // Set up blog page
    $blog_page = get_page_by_title('Blog');
    if ($blog_page) {
        update_option('page_for_posts', $blog_page->ID);
    }
}
add_action('pt-ocdi/after_import', 'cliproll_after_demo_import');

/**
 * AJAX handler for video upload
 */
function cliproll_ajax_upload_video() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['video_upload_nonce'], 'cliproll_upload_video')) {
        wp_die('Security check failed');
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'You must be logged in to upload videos.'));
    }

    // Handle file upload
    if (!isset($_FILES['video_file']) || $_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error(array('message' => 'Please select a valid video file.'));
    }

    $upload_dir = wp_upload_dir();
    $video_dir = $upload_dir['basedir'] . '/videos/';
    
    // Create videos directory if it doesn't exist
    if (!file_exists($video_dir)) {
        wp_mkdir_p($video_dir);
    }

    $file_name = sanitize_file_name($_FILES['video_file']['name']);
    $file_path = $video_dir . $file_name;
    
    // Check file size (100MB limit)
    if ($_FILES['video_file']['size'] > 100 * 1024 * 1024) {
        wp_send_json_error(array('message' => 'Video file is too large. Maximum size is 100MB.'));
    }

    // Check file type
    $allowed_types = array('video/mp4', 'video/webm', 'video/ogg', 'video/mov');
    if (!in_array($_FILES['video_file']['type'], $allowed_types)) {
        wp_send_json_error(array('message' => 'Invalid video file type. Please upload MP4, WebM, OGG, or MOV files.'));
    }

    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $file_path)) {
        // Create video post
        $video_data = array(
            'post_title' => sanitize_text_field($_POST['video_title']),
            'post_content' => sanitize_textarea_field($_POST['video_description']),
            'post_status' => 'publish',
            'post_type' => 'video',
            'post_author' => get_current_user_id()
        );

        $video_id = wp_insert_post($video_data);

        if ($video_id) {
            // Save video meta
            update_post_meta($video_id, 'video_file', $upload_dir['baseurl'] . '/videos/' . $file_name);
            
            if (!empty($_POST['video_tags'])) {
                $tags = array_map('trim', explode(',', $_POST['video_tags']));
                wp_set_post_terms($video_id, $tags, 'post_tag');
            }
            
            if (!empty($_POST['video_category'])) {
                update_post_meta($video_id, 'video_category', sanitize_text_field($_POST['video_category']));
            }
            
            // Set privacy
            $is_public = isset($_POST['video_public']) && $_POST['video_public'] == '1';
            update_post_meta($video_id, 'video_public', $is_public);
            
            // Initialize stats
            update_post_meta($video_id, 'likes_count', 0);
            update_post_meta($video_id, 'views_count', 0);
            update_post_meta($video_id, 'shares_count', 0);

            wp_send_json_success(array(
                'message' => 'Video uploaded successfully!',
                'redirect_url' => get_permalink($video_id)
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to create video post. Please try again.'));
        }
    } else {
        wp_send_json_error(array('message' => 'Failed to upload video file. Please try again.'));
    }
}

/**
 * AJAX handler for following users
 */
function cliproll_ajax_follow_user() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'cliproll_follow_nonce')) {
        wp_die('Security check failed');
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'You must be logged in to follow users.'));
    }

    $current_user_id = get_current_user_id();
    $user_id = intval($_POST['user_id']);

    if ($user_id === $current_user_id) {
        wp_send_json_error(array('message' => 'You cannot follow yourself.'));
    }

    // Get current following lists
    $following = get_user_meta($current_user_id, 'following_users', true);
    $following = is_array($following) ? $following : array();
    
    $followers = get_user_meta($user_id, 'followers', true);
    $followers = is_array($followers) ? $followers : array();

    // Check if already following
    $is_following = in_array($user_id, $following);

    if ($is_following) {
        // Unfollow
        $following = array_diff($following, array($user_id));
        $followers = array_diff($followers, array($current_user_id));
    } else {
        // Follow
        $following[] = $user_id;
        $followers[] = $current_user_id;
    }

    // Update user meta
    update_user_meta($current_user_id, 'following_users', array_values($following));
    update_user_meta($user_id, 'followers', array_values($followers));

    wp_send_json_success(array(
        'following' => !$is_following,
        'message' => $is_following ? 'Unfollowed successfully.' : 'Followed successfully.'
    ));
}
add_action('wp_ajax_cliproll_follow_user', 'cliproll_ajax_follow_user');

/**
 * AJAX handler for deleting videos
 */
function cliproll_ajax_delete_video() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'cliproll_delete_nonce')) {
        wp_die('Security check failed');
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'You must be logged in to delete videos.'));
    }

    $video_id = intval($_POST['video_id']);
    $current_user_id = get_current_user_id();

    // Check if user owns the video
    $video = get_post($video_id);
    if (!$video || $video->post_author != $current_user_id) {
        wp_send_json_error(array('message' => 'You can only delete your own videos.'));
    }

    // Delete video file
    $video_file = get_post_meta($video_id, 'video_file', true);
    if ($video_file) {
        $file_path = str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $video_file);
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Delete post
    $result = wp_delete_post($video_id, true);

    if ($result) {
        wp_send_json_success(array('message' => 'Video deleted successfully.'));
    } else {
        wp_send_json_error(array('message' => 'Failed to delete video. Please try again.'));
    }
}
add_action('wp_ajax_cliproll_delete_video', 'cliproll_ajax_delete_video');



/**
 * AJAX handler for loading more videos
 */
function cliproll_ajax_load_more_videos() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'cliproll_load_more_nonce')) {
        wp_die('Security check failed');
    }

    $page = intval($_POST['page']);
    $type = sanitize_text_field($_POST['type']);
    
    $args = array(
        'post_type' => 'video',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $page,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    if ($type === 'following' && is_user_logged_in()) {
        $current_user_id = get_current_user_id();
        $following_users = get_user_meta($current_user_id, 'following_users', true);
        $following_users = is_array($following_users) ? $following_users : array();
        
        if (!empty($following_users)) {
            $args['author__in'] = $following_users;
        } else {
            wp_send_json_success(array('html' => '', 'has_more' => false));
        }
    }

    $videos_query = new WP_Query($args);
    
    ob_start();
    
    if ($videos_query->have_posts()) {
        while ($videos_query->have_posts()) {
            $videos_query->the_post();
            $likes_count = get_post_meta(get_the_ID(), 'likes_count', true) ?: 0;
            $views_count = get_post_meta(get_the_ID(), 'views_count', true) ?: 0;
            $author_id = get_the_author_meta('ID');
            ?>
            <div class="video-card">
                <div class="video-thumbnail">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('cliproll-video-preview'); ?>
                        <?php else : ?>
                            <div class="video-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="5,3 19,12 5,21"></polygon>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="video-overlay">
                        <div class="video-stats">
                            <span class="views">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <?php echo esc_html(cliproll_format_number($views_count)); ?>
                            </span>
                            <span class="likes">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                <?php echo esc_html(cliproll_format_number($likes_count)); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="video-info">
                    <h3 class="video-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="video-meta">
                        <span class="video-date"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp'))); ?> <?php esc_html_e('ago', 'cliproll'); ?></span>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    
    wp_reset_postdata();
    
    $html = ob_get_clean();
    $has_more = $videos_query->max_num_pages > $page;
    
    wp_send_json_success(array('html' => $html, 'has_more' => $has_more));
}
add_action('wp_ajax_cliproll_load_more_videos', 'cliproll_ajax_load_more_videos');
add_action('wp_ajax_nopriv_cliproll_load_more_videos', 'cliproll_ajax_load_more_videos');

/**
 * AJAX handler for getting trending videos
 */
function cliproll_ajax_get_trending_videos() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'cliproll_trending_nonce')) {
        wp_die('Security check failed');
    }

    $time_period = sanitize_text_field($_POST['time_period']);
    $sort_by = sanitize_text_field($_POST['sort_by']);
    $category = sanitize_text_field($_POST['category']);
    $page = intval($_POST['page']);
    
    // Calculate date range based on time period
    $date_query = array();
    switch ($time_period) {
        case 'today':
            $date_query = array(
                array(
                    'after' => '1 day ago'
                )
            );
            break;
        case 'week':
            $date_query = array(
                array(
                    'after' => '1 week ago'
                )
            );
            break;
        case 'month':
            $date_query = array(
                array(
                    'after' => '1 month ago'
                )
            );
            break;
        case 'year':
            $date_query = array(
                array(
                    'after' => '1 year ago'
                )
            );
            break;
    }
    
    $args = array(
        'post_type' => 'video',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $page,
        'date_query' => $date_query
    );
    
    // Add category filter
    if (!empty($category)) {
        $args['meta_query'] = array(
            array(
                'key' => 'video_category',
                'value' => $category,
                'compare' => '='
            )
        );
    }
    
    // Add sorting
    switch ($sort_by) {
        case 'views':
            $args['meta_key'] = 'views_count';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'likes':
            $args['meta_key'] = 'likes_count';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'comments':
            $args['orderby'] = 'comment_count';
            $args['order'] = 'DESC';
            break;
        case 'recent':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
    }
    
    $videos_query = new WP_Query($args);
    $videos = array();
    
    if ($videos_query->have_posts()) {
        while ($videos_query->have_posts()) {
            $videos_query->the_post();
            $post_id = get_the_ID();
            $author_id = get_the_author_meta('ID');
            
            $videos[] = array(
                'id' => $post_id,
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'thumbnail' => get_the_post_thumbnail_url($post_id, 'cliproll-video-preview'),
                'views_count' => get_post_meta($post_id, 'views_count', true) ?: 0,
                'views_formatted' => cliproll_format_number(get_post_meta($post_id, 'views_count', true) ?: 0),
                'likes_count' => get_post_meta($post_id, 'likes_count', true) ?: 0,
                'likes_formatted' => cliproll_format_number(get_post_meta($post_id, 'likes_count', true) ?: 0),
                'author_name' => get_the_author(),
                'author_url' => get_author_posts_url($author_id),
                'time_ago' => human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ' . __('ago', 'cliproll')
            );
        }
    }
    
    wp_reset_postdata();
    
    $has_more = $videos_query->max_num_pages > $page;
    
    wp_send_json_success(array(
        'videos' => $videos,
        'has_more' => $has_more
    ));
}
add_action('wp_ajax_cliproll_get_trending_videos', 'cliproll_ajax_get_trending_videos');
add_action('wp_ajax_nopriv_cliproll_get_trending_videos', 'cliproll_ajax_get_trending_videos');

/**
 * AJAX handler for getting following videos
 */
function cliproll_ajax_get_following_videos() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'cliproll_following_nonce')) {
        wp_die('Security check failed');
    }

    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'User not logged in'));
    }

    $current_user_id = get_current_user_id();
    $page = intval($_POST['page']);
    
    // Get users that the current user is following
    $following_users = get_user_meta($current_user_id, 'following_users', true);
    $following_users = is_array($following_users) ? $following_users : array();
    
    if (empty($following_users)) {
        wp_send_json_success(array(
            'videos' => array(),
            'has_more' => false
        ));
    }
    
    $args = array(
        'post_type' => 'video',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $page,
        'author__in' => $following_users,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $videos_query = new WP_Query($args);
    $videos = array();
    
    if ($videos_query->have_posts()) {
        while ($videos_query->have_posts()) {
            $videos_query->the_post();
            $post_id = get_the_ID();
            $author_id = get_the_author_meta('ID');
            
            $videos[] = array(
                'id' => $post_id,
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'thumbnail' => get_the_post_thumbnail_url($post_id, 'cliproll-video-preview'),
                'views_count' => get_post_meta($post_id, 'views_count', true) ?: 0,
                'views_formatted' => cliproll_format_number(get_post_meta($post_id, 'views_count', true) ?: 0),
                'likes_count' => get_post_meta($post_id, 'likes_count', true) ?: 0,
                'likes_formatted' => cliproll_format_number(get_post_meta($post_id, 'likes_count', true) ?: 0),
                'author_name' => get_the_author(),
                'author_url' => get_author_posts_url($author_id),
                'time_ago' => human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ' . __('ago', 'cliproll')
            );
        }
    }
    
    wp_reset_postdata();
    
    $has_more = $videos_query->max_num_pages > $page;
    
    wp_send_json_success(array(
        'videos' => $videos,
        'has_more' => $has_more
    ));
}
add_action('wp_ajax_cliproll_get_following_videos', 'cliproll_ajax_get_following_videos');

/**
 * Helper function to get following users
 */
function cliproll_get_following_users($user_id) {
    $following_users = get_user_meta($user_id, 'following_users', true);
    return is_array($following_users) ? $following_users : array();
} 