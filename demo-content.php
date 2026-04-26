<?php
/**
 * Demo Content Importer for ClipRoll Theme
 *
 * @package ClipRoll
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Demo Content Setup
 */
function cliproll_demo_content_setup() {
    // Only run if demo content hasn't been imported
    if (get_option('cliproll_demo_imported')) {
        return;
    }

    // Create demo categories
    $categories = array(
        'comedy' => 'Comedy',
        'dance' => 'Dance',
        'food' => 'Food & Cooking',
        'travel' => 'Travel',
        'fashion' => 'Fashion & Beauty',
        'fitness' => 'Fitness & Health',
        'music' => 'Music',
        'education' => 'Education',
        'gaming' => 'Gaming',
        'lifestyle' => 'Lifestyle'
    );

    foreach ($categories as $slug => $name) {
        if (!term_exists($slug, 'category')) {
            wp_insert_term($name, 'category', array('slug' => $slug));
        }
    }

    // Create demo videos
    $demo_videos = array(
        array(
            'title' => 'Amazing Dance Moves',
            'content' => 'Check out these incredible dance moves! Perfect for TikTok-style content.',
            'category' => 'dance',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 1247,
            'shares_count' => 89,
            'views_count' => 15420
        ),
        array(
            'title' => 'Quick Cooking Tips',
            'content' => 'Learn how to make delicious meals in under 5 minutes!',
            'category' => 'food',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 892,
            'shares_count' => 156,
            'views_count' => 9876
        ),
        array(
            'title' => 'Travel Adventures',
            'content' => 'Exploring beautiful destinations around the world.',
            'category' => 'travel',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 2156,
            'shares_count' => 234,
            'views_count' => 23450
        ),
        array(
            'title' => 'Fashion Trends 2024',
            'content' => 'Latest fashion trends and styling tips for this year.',
            'category' => 'fashion',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 1678,
            'shares_count' => 123,
            'views_count' => 18920
        ),
        array(
            'title' => 'Workout Routine',
            'content' => 'Quick 10-minute workout you can do anywhere!',
            'category' => 'fitness',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 3456,
            'shares_count' => 567,
            'views_count' => 45670
        ),
        array(
            'title' => 'Music Cover',
            'content' => 'Beautiful acoustic cover of a popular song.',
            'category' => 'music',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 2987,
            'shares_count' => 445,
            'views_count' => 34560
        ),
        array(
            'title' => 'Life Hacks',
            'content' => 'Amazing life hacks that will make your life easier!',
            'category' => 'lifestyle',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 4321,
            'shares_count' => 789,
            'views_count' => 56780
        ),
        array(
            'title' => 'Gaming Highlights',
            'content' => 'Best gaming moments and epic plays!',
            'category' => 'gaming',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 1876,
            'shares_count' => 234,
            'views_count' => 23450
        ),
        array(
            'title' => 'Study Tips',
            'content' => 'Effective study techniques for better learning.',
            'category' => 'education',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 1456,
            'shares_count' => 123,
            'views_count' => 12340
        ),
        array(
            'title' => 'Funny Moments',
            'content' => 'Hilarious moments that will make you laugh!',
            'category' => 'comedy',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'likes_count' => 5678,
            'shares_count' => 890,
            'views_count' => 67890
        )
    );

    foreach ($demo_videos as $video) {
        $post_data = array(
            'post_title' => $video['title'],
            'post_content' => $video['content'],
            'post_status' => 'publish',
            'post_type' => 'video',
            'post_category' => array(get_cat_ID($video['category']))
        );

        $post_id = wp_insert_post($post_data);

        if ($post_id) {
            // Add video meta
            update_post_meta($post_id, 'video_url', $video['video_url']);
            update_post_meta($post_id, 'likes_count', $video['likes_count']);
            update_post_meta($post_id, 'shares_count', $video['shares_count']);
            update_post_meta($post_id, 'views_count', $video['views_count']);
            update_post_meta($post_id, 'video_duration', rand(15, 180)); // Random duration between 15-180 seconds
        }
    }

    // Create demo pages
    $pages = array(
        'about' => array(
            'title' => 'About Us',
            'content' => '<h2>Welcome to ClipRoll</h2><p>ClipRoll is a modern video-sharing platform inspired by TikTok, designed to help creators share their passion with the world. Our platform provides a seamless experience for uploading, discovering, and engaging with short-form video content.</p><p>Whether you\'re a dancer, chef, traveler, or just someone who loves to create, ClipRoll is the perfect place to showcase your talent and connect with like-minded individuals.</p>'
        ),
        'contact' => array(
            'title' => 'Contact Us',
            'content' => '<h2>Get in Touch</h2><p>Have questions or suggestions? We\'d love to hear from you!</p><p><strong>Email:</strong> hello@cliproll.com<br><strong>Phone:</strong> +1 (555) 123-4567<br><strong>Address:</strong> 123 Video Street, Content City, CC 12345</p>'
        ),
        'privacy' => array(
            'title' => 'Privacy Policy',
            'content' => '<h2>Privacy Policy</h2><p>Your privacy is important to us. This privacy policy explains how we collect, use, and protect your personal information when you use ClipRoll.</p>'
        ),
        'terms' => array(
            'title' => 'Terms of Service',
            'content' => '<h2>Terms of Service</h2><p>By using ClipRoll, you agree to these terms of service. Please read them carefully before using our platform.</p>'
        )
    );

    foreach ($pages as $slug => $page) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_title' => $page['title'],
                'post_content' => $page['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => $slug
            ));
        }
    }

    // Set up menus
    $menu_name = 'Primary Menu';
    $menu_exists = wp_get_nav_menu_object($menu_name);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
        
        // Add menu items
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Home',
            'menu-item-url' => home_url('/'),
            'menu-item-status' => 'publish'
        ));

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Videos',
            'menu-item-url' => home_url('/videos/'),
            'menu-item-status' => 'publish'
        ));

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'About',
            'menu-item-url' => home_url('/about/'),
            'menu-item-status' => 'publish'
        ));

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Contact',
            'menu-item-url' => home_url('/contact/'),
            'menu-item-status' => 'publish'
        ));

        // Assign menu to primary location
        $locations = get_theme_mod('nav_menu_locations');
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    // Mark demo content as imported
    update_option('cliproll_demo_imported', true);
}

/**
 * Admin notice for demo content
 */
function cliproll_demo_content_notice() {
    if (!get_option('cliproll_demo_imported') && current_user_can('manage_options')) {
        ?>
        <div class="notice notice-info is-dismissible">
            <p>
                <strong>ClipRoll Theme:</strong> 
                <a href="<?php echo admin_url('themes.php?page=cliproll-demo-setup'); ?>">Import demo content</a> 
                to get started with sample videos and pages.
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'cliproll_demo_content_notice');

/**
 * Demo setup page
 */
function cliproll_demo_setup_page() {
    add_theme_page(
        'Demo Setup',
        'Demo Setup',
        'manage_options',
        'cliproll-demo-setup',
        'cliproll_demo_setup_page_callback'
    );
}
add_action('admin_menu', 'cliproll_demo_setup_page');

/**
 * Demo setup page callback
 */
function cliproll_demo_setup_page_callback() {
    if (isset($_POST['import_demo']) && wp_verify_nonce($_POST['cliproll_demo_nonce'], 'cliproll_import_demo')) {
        cliproll_demo_content_setup();
        echo '<div class="notice notice-success"><p>Demo content imported successfully!</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>ClipRoll Demo Setup</h1>
        <p>Import demo content to get started with sample videos, categories, and pages.</p>
        
        <form method="post">
            <?php wp_nonce_field('cliproll_import_demo', 'cliproll_demo_nonce'); ?>
            <p>
                <input type="submit" name="import_demo" class="button button-primary" value="Import Demo Content">
            </p>
        </form>
        
        <h2>What will be imported:</h2>
        <ul>
            <li>10 sample videos with different categories</li>
            <li>Video categories (Comedy, Dance, Food, Travel, etc.)</li>
            <li>Sample pages (About, Contact, Privacy, Terms)</li>
            <li>Primary navigation menu</li>
        </ul>
        
        <p><strong>Note:</strong> This will only import content if it hasn't been imported before.</p>
    </div>
    <?php
} 