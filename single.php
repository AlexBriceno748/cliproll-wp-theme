<?php
/**
 * The template for displaying all single posts
 *
 * @package ClipRoll
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-video-post'); ?>>
            
            <!-- Video Player Section -->
            <div class="video-player-section">
                <div class="video-container">
                    <?php
                    // Get video URL from custom field or content
                    $video_url = get_post_meta(get_the_ID(), 'video_url', true);
                    $video_file = get_post_meta(get_the_ID(), 'video_file', true);
                    
                    if ($video_file) {
                        // Self-hosted video
                        echo '<video controls preload="metadata" loop>';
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
                                echo '<iframe src="https://www.youtube.com/embed/' . esc_attr($video_id) . '?autoplay=0&mute=0&loop=1&playlist=' . esc_attr($video_id) . '" frameborder="0" allowfullscreen></iframe>';
                            }
                        } elseif (strpos($video_url, 'tiktok.com') !== false) {
                            // TikTok embed
                            echo '<blockquote class="tiktok-embed" cite="' . esc_url($video_url) . '" data-video-id="' . esc_attr(basename($video_url)) . '" style="max-width: 605px;min-width: 325px;">';
                            echo '<section></section>';
                            echo '</blockquote>';
                            echo '<script async src="https://www.tiktok.com/embed.js"></script>';
                        } else {
                            echo '<video controls preload="metadata" loop>';
                            echo '<source src="' . esc_url($video_url) . '" type="video/mp4">';
                            echo 'Your browser does not support the video tag.';
                            echo '</video>';
                        }
                    } else {
                        // Fallback to featured image
                        if (has_post_thumbnail()) {
                            echo '<div class="video-placeholder">';
                            the_post_thumbnail('large');
                            echo '<div class="play-overlay">▶</div>';
                            echo '</div>';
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
                </div>
            </div>

            <!-- Video Info Section -->
            <div class="video-info-section">
                <div class="container">
                    <div class="video-header">
                        <h1 class="video-title"><?php the_title(); ?></h1>
                        
                        <!-- Video Stats -->
                        <div class="video-stats-bar">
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
                            <div class="stat-item">
                                <span class="stat-value"><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'views_count', true) ?: '0'); ?></span>
                                <span class="stat-label">Views</span>
                            </div>
                        </div>

                        <!-- Video Actions -->
                        <div class="video-actions">
                            <button class="action-btn like-btn" data-post-id="<?php echo get_the_ID(); ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                <span>Like</span>
                            </button>
                            
                            <button class="action-btn comment-btn" onclick="document.getElementById('comment').focus()">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span>Comment</span>
                            </button>
                            
                            <button class="action-btn share-btn" data-post-id="<?php echo get_the_ID(); ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="18" cy="5" r="3"></circle>
                                    <circle cx="6" cy="12" r="3"></circle>
                                    <circle cx="18" cy="19" r="3"></circle>
                                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                </svg>
                                <span>Share</span>
                            </button>
                        </div>
                    </div>

                    <!-- Author Info -->
                    <div class="author-section">
                        <div class="author-info">
                            <div class="author-avatar">
                                <?php 
                                $author_id = get_the_author_meta('ID');
                                if (function_exists('get_avatar')) {
                                    echo get_avatar($author_id, 60);
                                } else {
                                    echo '<img src="' . esc_url(get_template_directory_uri()) . '/assets/images/default-avatar.png" alt="User avatar">';
                                }
                                ?>
                            </div>
                            <div class="author-details">
                                <h3 class="author-name"><?php the_author(); ?></h3>
                                <p class="author-handle">@<?php echo sanitize_title(get_the_author()); ?></p>
                                <div class="author-stats">
                                    <span><?php echo cliproll_user_video_count($author_id); ?> videos</span>
                                    <span><?php echo cliproll_user_follower_count($author_id); ?> followers</span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (is_user_logged_in() && get_current_user_id() !== $author_id) : ?>
                            <button class="follow-btn-large" data-author-id="<?php echo $author_id; ?>">
                                <?php echo cliproll_user_follows(get_current_user_id(), $author_id) ? 'Following' : 'Follow'; ?>
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Video Description -->
                    <div class="video-description-section">
                        <div class="video-description">
                            <?php the_content(); ?>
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
                        
                        <div class="video-meta">
                            <span class="publish-date"><?php echo get_the_date(); ?></span>
                            <?php if (get_post_meta(get_the_ID(), 'video_duration', true)) : ?>
                                <span class="video-duration"><?php echo gmdate('i:s', get_post_meta(get_the_ID(), 'video_duration', true)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="comments-section">
                <div class="container">
                    <h3 class="comments-title">Comments (<?php echo get_comments_number(); ?>)</h3>
                    
                    <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;
                    ?>
                </div>
            </div>

            <!-- Related Videos Section -->
            <div class="related-videos-section">
                <div class="container">
                    <h3 class="section-title">Related Videos</h3>
                    
                    <?php
                    $related_videos = new WP_Query(array(
                        'post_type' => 'video',
                        'posts_per_page' => 6,
                        'post__not_in' => array(get_the_ID()),
                        'meta_query' => array(
                            array(
                                'key' => 'likes_count',
                                'value' => '0',
                                'compare' => '>'
                            )
                        ),
                        'orderby' => 'meta_value_num',
                        'order' => 'DESC'
                    ));
                    
                    if ($related_videos->have_posts()) : ?>
                        <div class="related-videos-grid">
                            <?php while ($related_videos->have_posts()) : $related_videos->the_post(); ?>
                                <article class="related-video-card">
                                    <a href="<?php the_permalink(); ?>" class="video-link">
                                        <div class="video-thumbnail">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('cliproll-thumbnail'); ?>
                                            <?php else : ?>
                                                <div class="placeholder-thumbnail"></div>
                                            <?php endif; ?>
                                            <div class="play-overlay">▶</div>
                                        </div>
                                        <div class="video-info">
                                            <h4 class="video-title"><?php the_title(); ?></h4>
                                            <div class="video-meta">
                                                <span class="author"><?php the_author(); ?></span>
                                                <span class="likes"><?php echo cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: '0'); ?> likes</span>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                            <?php endwhile; ?>
                        </div>
                    <?php else : ?>
                        <p class="no-related-videos">No related videos found.</p>
                    <?php endif;
                    wp_reset_postdata(); ?>
                </div>
            </div>

        </article>
    <?php endwhile; ?>
</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?> 