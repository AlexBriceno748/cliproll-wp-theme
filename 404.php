<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package TikTok_Style
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <section class="error-404 not-found">
            
            <!-- 404 Header -->
            <header class="page-header">
                <div class="error-404-icon">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>
                
                <h1 class="page-title"><?php esc_html_e('Oops! Page Not Found', 'tiktok-style'); ?></h1>
                
                <div class="page-description">
                    <p><?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'tiktok-style'); ?></p>
                </div>
            </header>

            <!-- 404 Content -->
            <div class="error-404-content">
                
                <!-- Search Form -->
                <div class="search-section">
                    <h2><?php esc_html_e('Try searching for what you need:', 'tiktok-style'); ?></h2>
                    <div class="search-form-container">
                        <?php get_search_form(); ?>
                    </div>
                </div>

                <!-- Popular Categories -->
                <div class="popular-categories">
                    <h2><?php esc_html_e('Browse Popular Categories:', 'tiktok-style'); ?></h2>
                    <div class="categories-grid">
                        <?php
                        $categories = get_categories(array(
                            'number' => 6,
                            'orderby' => 'count',
                            'order' => 'DESC'
                        ));
                        
                        if ($categories) {
                            foreach ($categories as $category) {
                                echo '<a href="' . get_category_link($category->term_id) . '" class="category-card">';
                                echo '<div class="category-icon">';
                                echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                                echo '<polygon points="5,3 19,12 5,21"></polygon>';
                                echo '</svg>';
                                echo '</div>';
                                echo '<div class="category-info">';
                                echo '<h3>' . $category->name . '</h3>';
                                echo '<span class="category-count">' . $category->count . ' videos</span>';
                                echo '</div>';
                                echo '</a>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- Recent Videos -->
                <div class="recent-videos">
                    <h2><?php esc_html_e('Check Out Recent Videos:', 'tiktok-style'); ?></h2>
                    <div class="recent-videos-grid">
                        <?php
                        $recent_posts = new WP_Query(array(
                            'posts_per_page' => 4,
                            'post_type' => 'post',
                            'orderby' => 'date',
                            'order' => 'DESC'
                        ));
                        
                        if ($recent_posts->have_posts()) :
                            while ($recent_posts->have_posts()) : $recent_posts->the_post();
                        ?>
                            <article class="recent-video-item">
                                <div class="video-thumbnail-small">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('tiktok-thumbnail'); ?>
                                        <?php else : ?>
                                            <div class="no-thumbnail">
                                                <div class="play-icon-small">▶</div>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                </div>
                                <div class="video-info-small">
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <div class="video-meta-small">
                                        <span class="author"><?php the_author(); ?></span>
                                        <span class="date"><?php echo get_the_date('M j'); ?></span>
                                    </div>
                                </div>
                            </article>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="<?php echo home_url(); ?>" class="cta-button primary">
                        <?php esc_html_e('Go to Homepage', 'tiktok-style'); ?>
                    </a>
                    
                    <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="cta-button secondary">
                        <?php esc_html_e('Browse All Videos', 'tiktok-style'); ?>
                    </a>
                </div>

                <!-- Helpful Links -->
                <div class="helpful-links">
                    <h3><?php esc_html_e('Still can\'t find what you\'re looking for?', 'tiktok-style'); ?></h3>
                    <div class="links-grid">
                        <a href="<?php echo get_theme_mod('footer_contact_link', '#'); ?>" class="helpful-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <?php esc_html_e('Contact Support', 'tiktok-style'); ?>
                        </a>
                        
                        <a href="<?php echo get_theme_mod('footer_about_link', '#'); ?>" class="helpful-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            <?php esc_html_e('About Us', 'tiktok-style'); ?>
                        </a>
                        
                        <a href="<?php echo get_theme_mod('footer_privacy_link', '#'); ?>" class="helpful-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <?php esc_html_e('Privacy Policy', 'tiktok-style'); ?>
                        </a>
                        
                        <a href="<?php echo get_theme_mod('footer_terms_link', '#'); ?>" class="helpful-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14,2 14,8 20,8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10,9 9,9 8,9"></polyline>
                            </svg>
                            <?php esc_html_e('Terms of Service', 'tiktok-style'); ?>
                        </a>
                    </div>
                </div>

            </div>

        </section>

    </div>
</main>

<?php get_footer(); ?> 