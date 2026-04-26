<?php
/**
 * The sidebar containing the main widget area
 *
 * @package ClipRoll
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar">
    <?php dynamic_sidebar('sidebar-1'); ?>
    
    <!-- Trending Videos Widget -->
    <div class="widget">
        <h3 class="widget-title">Trending Videos</h3>
        <?php
        $trending_videos = new WP_Query(array(
            'post_type' => 'video',
            'posts_per_page' => 5,
            'meta_key' => 'likes_count',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
            'meta_query' => array(
                array(
                    'key' => 'likes_count',
                    'value' => '0',
                    'compare' => '>'
                )
            )
        ));
        
        if ($trending_videos->have_posts()) : ?>
            <div class="trending-videos">
                <?php while ($trending_videos->have_posts()) : $trending_videos->the_post(); ?>
                    <div class="trending-video-item">
                        <a href="<?php the_permalink(); ?>" class="trending-video-link">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="trending-video-thumbnail">
                                    <?php the_post_thumbnail('cliproll-thumbnail'); ?>
                                    <div class="play-overlay">▶</div>
                                </div>
                            <?php endif; ?>
                            <div class="trending-video-info">
                                <h4 class="trending-video-title"><?php the_title(); ?></h4>
                                <div class="trending-video-meta">
                                    <span class="author"><?php the_author(); ?></span>
                                    <span class="likes"><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: '0'); ?> likes</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p>No trending videos yet.</p>
        <?php endif;
        wp_reset_postdata(); ?>
    </div>
    
    <!-- Popular Categories Widget -->
    <div class="widget">
        <h3 class="widget-title">Popular Categories</h3>
        <?php
        $categories = get_categories(array(
            'orderby' => 'count',
            'order' => 'DESC',
            'number' => 8,
            'hide_empty' => true,
        ));
        
        if ($categories) : ?>
            <ul class="category-list">
                <?php foreach ($categories as $category) : ?>
                    <li class="category-item">
                        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="category-link">
                            <span class="category-name"><?php echo esc_html($category->name); ?></span>
                            <span class="category-count"><?php echo esc_html($category->count); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No categories found.</p>
        <?php endif; ?>
    </div>
    
    <!-- Suggested Users Widget -->
    <div class="widget">
        <h3 class="widget-title">Suggested Users</h3>
        <?php
        $suggested_users = get_users(array(
            'number' => 5,
            'orderby' => 'post_count',
            'order' => 'DESC',
            'who' => 'authors'
        ));
        
        if ($suggested_users) : ?>
            <div class="suggested-users">
                <?php foreach ($suggested_users as $user) : 
                    $video_count = count_user_posts($user->ID, 'video');
                    if ($video_count > 0) : ?>
                        <div class="suggested-user-item">
                            <div class="user-avatar">
                                <?php echo get_avatar($user->ID, 50); ?>
                            </div>
                            <div class="user-info">
                                <h4 class="user-name"><?php echo esc_html($user->display_name); ?></h4>
                                <p class="user-stats"><?php echo $video_count; ?> videos</p>
                                <?php if (is_user_logged_in() && get_current_user_id() !== $user->ID) : ?>
                                    <button class="follow-btn-small" data-user-id="<?php echo $user->ID; ?>">
                                        <?php echo cliproll_user_follows(get_current_user_id(), $user->ID) ? 'Following' : 'Follow'; ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif;
                endforeach; ?>
            </div>
        <?php else : ?>
            <p>No users found.</p>
        <?php endif; ?>
    </div>
    
    <!-- Upload CTA Widget -->
    <?php if (is_user_logged_in()) : ?>
        <div class="widget upload-cta-widget">
            <h3 class="widget-title">Share Your Content</h3>
            <p>Ready to share your creativity with the world?</p>
            <a href="<?php echo esc_url(home_url('/upload')); ?>" class="upload-cta-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Upload Video
            </a>
        </div>
    <?php else : ?>
        <div class="widget login-cta-widget">
            <h3 class="widget-title">Join ClipRoll</h3>
            <p>Create an account to upload videos and connect with creators.</p>
            <div class="cta-buttons">
                <a href="<?php echo esc_url(wp_login_url()); ?>" class="login-btn">Login</a>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="register-btn">Register</a>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Newsletter Widget -->
    <div class="widget newsletter-widget">
        <h3 class="widget-title">Stay Updated</h3>
        <p>Get notified about new features and trending videos.</p>
        <form class="sidebar-newsletter-form" action="#" method="post">
            <input type="email" name="newsletter_email" placeholder="Enter your email" required>
            <button type="submit">Subscribe</button>
        </form>
    </div>
    
    <!-- Social Links Widget -->
    <div class="widget social-widget">
        <h3 class="widget-title">Follow Us</h3>
        <div class="social-links">
            <?php if (get_theme_mod('social_facebook')) : ?>
                <a href="<?php echo esc_url(get_theme_mod('social_facebook')); ?>" class="social-link facebook" aria-label="Facebook">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
            <?php endif; ?>
            
            <?php if (get_theme_mod('social_twitter')) : ?>
                <a href="<?php echo esc_url(get_theme_mod('social_twitter')); ?>" class="social-link twitter" aria-label="Twitter">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                </a>
            <?php endif; ?>
            
            <?php if (get_theme_mod('social_instagram')) : ?>
                <a href="<?php echo esc_url(get_theme_mod('social_instagram')); ?>" class="social-link instagram" aria-label="Instagram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
            <?php endif; ?>
            
            <?php if (get_theme_mod('social_youtube')) : ?>
                <a href="<?php echo esc_url(get_theme_mod('social_youtube')); ?>" class="social-link youtube" aria-label="YouTube">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</aside><!-- #secondary --> 