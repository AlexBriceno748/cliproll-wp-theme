<?php
/**
 * The main template file
 *
 * @package TikTok_Style
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php if (have_posts()) : ?>
        
        <!-- Vertical Video Feed (Mobile) -->
        <div class="video-feed-container">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('video-item'); ?>>
                    <div class="video-player">
                        <?php
                        // Get video URL from custom field or content
                        $video_url = get_post_meta(get_the_ID(), 'video_url', true);
                        $video_file = get_post_meta(get_the_ID(), 'video_file', true);
                        
                        if ($video_file) {
                            // Self-hosted video
                            echo '<video preload="metadata" loop muted playsinline>';
                            echo '<source src="' . esc_url($video_file) . '" type="video/mp4">';
                            echo 'Your browser does not support the video tag.';
                            echo '</video>';
                        } elseif ($video_url) {
                            // External video (YouTube, TikTok, etc.)
                            if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
                                $video_id = '';
                                if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $video_url, $matches)) {
                                    $video_id = $matches[1];
                                } elseif (preg_match('/youtu\.be\/([^?]+)/', $video_url, $matches)) {
                                    $video_id = $matches[1];
                                }
                                if ($video_id) {
                                    echo '<iframe src="https://www.youtube.com/embed/' . esc_attr($video_id) . '?autoplay=0&mute=1&loop=1&playlist=' . esc_attr($video_id) . '&controls=0&showinfo=0&rel=0" frameborder="0" allowfullscreen></iframe>';
                                }
                            } elseif (strpos($video_url, 'tiktok.com') !== false) {
                                // TikTok embed
                                echo '<blockquote class="tiktok-embed" cite="' . esc_url($video_url) . '" data-video-id="' . esc_attr(basename($video_url)) . '" style="max-width: 605px;min-width: 325px;">';
                                echo '<section></section>';
                                echo '</blockquote>';
                                echo '<script async src="https://www.tiktok.com/embed.js"></script>';
                            } else {
                                echo '<video preload="metadata" loop muted playsinline>';
                                echo '<source src="' . esc_url($video_url) . '" type="video/mp4">';
                                echo 'Your browser does not support the video tag.';
                                echo '</video>';
                            }
                        } else {
                            // Fallback to featured image or placeholder
                            if (has_post_thumbnail()) {
                                echo '<img src="' . esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')) . '" alt="' . esc_attr(get_the_title()) . '">';
                            } else {
                                echo '<div class="video-placeholder">';
                                echo '<svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                                echo '<polygon points="5,3 19,12 5,21"></polygon>';
                                echo '</svg>';
                                echo '<p>No video available</p>';
                                echo '</div>';
                            }
                        }
                        ?>
                        
                        <!-- Video Loading State -->
                        <div class="video-loading">
                            <div class="loading-spinner"></div>
                            <p>Loading video...</p>
                        </div>
                        
                        <!-- Video Progress Bar -->
                        <div class="video-progress">
                            <div class="video-progress-bar"></div>
                        </div>
                    </div>
                    
                    <!-- Video Controls -->
                    <div class="video-controls">
                        <button class="video-action-btn like-btn" data-post-id="<?php echo get_the_ID(); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>
                        
                        <button class="video-action-btn comment-btn" data-post-id="<?php echo get_the_ID(); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </button>
                        
                        <button class="video-action-btn share-btn" data-post-id="<?php echo get_the_ID(); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="18" cy="5" r="3"></circle>
                                <circle cx="6" cy="12" r="3"></circle>
                                <circle cx="18" cy="19" r="3"></circle>
                                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Video Stats -->
                    <div class="video-stats">
                        <div class="stat-item">
                            <span class="stat-value"><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: '0'); ?></span>
                            <span class="stat-label">Likes</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo cliproll_format_number(get_comments_number()); ?></span>
                            <span class="stat-label">Comments</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'shares_count', true) ?: '0'); ?></span>
                            <span class="stat-label">Shares</span>
                        </div>
                    </div>
                    
                    <!-- Video Info Overlay -->
                    <div class="video-info-overlay">
                        <h2 class="video-title"><?php the_title(); ?></h2>
                        
                        <div class="video-author">
                            <div class="author-avatar">
                                <?php 
                                $author_id = get_the_author_meta('ID');
                                if (function_exists('get_avatar')) {
                                    echo get_avatar($author_id, 40);
                                } else {
                                    echo '<img src="' . esc_url(get_template_directory_uri()) . '/assets/images/default-avatar.png" alt="User avatar">';
                                }
                                ?>
                            </div>
                            <div class="author-info">
                                <span class="author-name"><?php the_author(); ?></span>
                                <span class="author-handle">@<?php echo sanitize_title(get_the_author()); ?></span>
                            </div>
                            <?php if (is_user_logged_in() && get_current_user_id() !== $author_id) : ?>
                                <button class="follow-btn" data-author-id="<?php echo $author_id; ?>">
                                    <?php echo cliproll_user_follows(get_current_user_id(), $author_id) ? 'Following' : 'Follow'; ?>
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <div class="video-description">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <?php
                        // Display video tags
                        $tags = get_the_tags();
                        if ($tags) : ?>
                            <div class="video-tags">
                                <?php foreach ($tags as $tag) : ?>
                                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="video-tag">#<?php echo esc_html($tag->name); ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        
        <!-- Traditional Video Grid (Desktop) -->
        <div class="video-grid">
            <?php 
            // Reset the loop for desktop grid
            rewind_posts();
            while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('video-card'); ?>>
                    <div class="video-thumbnail">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                                <div class="play-icon">▶</div>
                            </a>
                        <?php else : ?>
                            <a href="<?php the_permalink(); ?>">
                                <div class="play-icon">▶</div>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="video-info">
                        <h3 class="video-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <div class="video-meta">
                            <div class="video-author">
                                <?php 
                                $author_id = get_the_author_meta('ID');
                                if (function_exists('get_avatar')) {
                                    echo get_avatar($author_id, 24);
                                }
                                ?>
                                <span><?php the_author(); ?></span>
                            </div>
                            <span class="date"><?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?> ago</span>
                        </div>
                        <div class="video-stats-grid">
                            <span><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: '0'); ?> likes</span>
                            <span><?php echo cliproll_format_number(get_comments_number()); ?> comments</span>
                            <span><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'views_count', true) ?: '0'); ?> views</span>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-container">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
                'class'     => 'pagination',
            ));
            ?>
        </div>
        
    <?php else : ?>
        <div class="no-videos">
            <h2>No videos found</h2>
            <p>Be the first to upload a video and start sharing your content!</p>
            <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo esc_url(home_url('/upload')); ?>" class="cta-button">Upload Video</a>
            <?php else : ?>
                <a href="<?php echo esc_url(wp_login_url()); ?>" class="cta-button">Login to Upload</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php get_sidebar(); ?>

<!-- Back to Top Button -->
<button class="back-to-top" id="back-to-top" aria-label="Back to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="18,15 12,9 6,15"></polyline>
    </svg>
</button>

<?php get_footer(); ?> 