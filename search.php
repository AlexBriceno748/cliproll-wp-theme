<?php
/**
 * The template for displaying search results pages
 *
 * @package TikTok_Style
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <!-- Search Header -->
        <header class="search-header">
            <h1 class="search-title">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'tiktok-style'),
                    '<span class="search-query">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            
            <div class="search-stats">
                <?php
                global $wp_query;
                printf(
                    esc_html(_n('%s result found', '%s results found', $wp_query->found_posts, 'tiktok-style')),
                    number_format_i18n($wp_query->found_posts)
                );
                ?>
            </div>
        </header>

        <!-- Search Results -->
        <?php if (have_posts()) : ?>
            
            <div class="search-results">
                <div class="video-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article class="video-card search-result-item">
                            <div class="video-thumbnail">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('tiktok-thumbnail'); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php the_permalink(); ?>" class="no-thumbnail">
                                        <div class="play-icon">▶</div>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="video-info">
                                <h3 class="video-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <div class="video-meta">
                                    <span class="video-author"><?php the_author(); ?></span>
                                    <span class="video-date"><?php echo get_the_date(); ?></span>
                                    <span class="video-views"><?php echo get_comments_number(); ?> views</span>
                                </div>
                                
                                <div class="video-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <!-- Highlight search terms -->
                                <div class="search-highlight">
                                    <?php
                                    $content = get_the_content();
                                    $search_query = get_search_query();
                                    $highlighted_content = preg_replace('/(' . preg_quote($search_query, '/') . ')/i', '<mark>$1</mark>', $content);
                                    echo wp_trim_words($highlighted_content, 20);
                                    ?>
                                </div>
                                
                                <!-- Post type indicator -->
                                <div class="post-type-indicator">
                                    <span class="post-type-badge">
                                        <?php
                                        $post_type = get_post_type();
                                        if ($post_type === 'post') {
                                            echo 'Video';
                                        } else {
                                            echo ucfirst($post_type);
                                        }
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </article>
                        
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => '← Previous',
                        'next_text' => 'Next →',
                    ));
                    ?>
                </div>

            </div>

        <?php else : ?>
            
            <!-- No Results -->
            <div class="no-results">
                <div class="no-results-content">
                    <div class="no-results-icon">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </div>
                    
                    <h2><?php esc_html_e('No videos found', 'tiktok-style'); ?></h2>
                    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'tiktok-style'); ?></p>
                    
                    <!-- Search Form -->
                    <div class="search-form-container">
                        <?php get_search_form(); ?>
                    </div>
                    
                    <!-- Suggested Searches -->
                    <div class="suggested-searches">
                        <h3><?php esc_html_e('Try these popular searches:', 'tiktok-style'); ?></h3>
                        <div class="suggested-tags">
                            <?php
                            $popular_tags = get_tags(array(
                                'number' => 8,
                                'orderby' => 'count',
                                'order' => 'DESC'
                            ));
                            
                            if ($popular_tags) {
                                foreach ($popular_tags as $tag) {
                                    echo '<a href="' . get_tag_link($tag->term_id) . '" class="suggested-tag">#' . $tag->name . '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Recent Videos -->
                    <div class="recent-videos-suggestion">
                        <h3><?php esc_html_e('Or check out our recent videos:', 'tiktok-style'); ?></h3>
                        <a href="<?php echo home_url(); ?>" class="cta-button">
                            <?php esc_html_e('Browse Recent Videos', 'tiktok-style'); ?>
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?> 