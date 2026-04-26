<?php
/**
 * Template Name: User Profile
 *
 * @package ClipRoll
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get user ID from URL or current user
$user_id = get_query_var('user_id') ? get_query_var('user_id') : get_current_user_id();
$user = get_user_by('id', $user_id);

if (!$user) {
    wp_redirect(home_url('/'));
    exit;
}

$current_user_id = get_current_user_id();
$is_own_profile = ($user_id == $current_user_id);
$is_following = cliproll_user_follows($current_user_id, $user_id);
$video_count = cliproll_user_video_count($user_id);
$follower_count = cliproll_user_follower_count($user_id);
$following_count = cliproll_user_following_count($user_id);
?>

<div class="profile-page">
    <div class="profile-container" style="position: relative;">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-cover">
                <div class="profile-avatar">
                    <?php if (function_exists('get_avatar')) : ?>
                        <?php echo get_avatar($user_id, 120); ?>
                    <?php else : ?>
                        <div class="avatar-placeholder">
                            <?php echo substr($user->display_name, 0, 1); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="profile-info">
                <div class="profile-name">
                    <h1><?php echo esc_html($user->display_name); ?></h1>
                    <span class="username">@<?php echo esc_html($user->user_login); ?></span>
                </div>
                
                <div class="profile-stats">
                    <div class="stat">
                        <span class="stat-number"><?php echo esc_html($video_count); ?></span>
                        <span class="stat-label"><?php esc_html_e('Videos', 'cliproll'); ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?php echo esc_html($follower_count); ?></span>
                        <span class="stat-label"><?php esc_html_e('Followers', 'cliproll'); ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?php echo esc_html($following_count); ?></span>
                        <span class="stat-label"><?php esc_html_e('Following', 'cliproll'); ?></span>
                    </div>
                </div>
                
                <?php if ($user->description) : ?>
                    <div class="profile-bio">
                        <p><?php echo esc_html($user->description); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="profile-actions">
                    <?php if ($is_own_profile) : ?>
                        <a href="<?php echo esc_url(home_url('/upload')); ?>" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            <?php esc_html_e('Upload Video', 'cliproll'); ?>
                        </a>
                        <a href="<?php echo esc_url(admin_url('profile.php')); ?>" class="btn btn-secondary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1 1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                            <?php esc_html_e('Edit Profile', 'cliproll'); ?>
                        </a>
                    <?php else : ?>
                        <button class="btn btn-primary follow-btn <?php echo $is_following ? 'following' : ''; ?>" 
                                data-user-id="<?php echo esc_attr($user_id); ?>">
                            <?php if ($is_following) : ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>
                                <?php esc_html_e('Following', 'cliproll'); ?>
                            <?php else : ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                                <?php esc_html_e('Follow', 'cliproll'); ?>
                            <?php endif; ?>
                        </button>
                        <button class="btn btn-secondary share-btn" data-url="<?php echo esc_url(get_author_posts_url($user_id)); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="18" cy="5" r="3"></circle>
                                <circle cx="6" cy="12" r="3"></circle>
                                <circle cx="18" cy="19" r="3"></circle>
                                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                            </svg>
                            <?php esc_html_e('Share', 'cliproll'); ?>
                        </button>
                    <?php endif; ?>
                </div>
                
                <!-- Logout Button (only for own profile) -->
                <?php if ($is_own_profile && is_user_logged_in()) : ?>
                    <div class="profile-logout">
                        <a href="<?php echo wp_logout_url(home_url()); ?>" class="logout-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16,17 21,12 16,7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Profile Navigation -->
        <div class="profile-nav">
            <button class="nav-tab active" data-tab="videos">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21,15 16,10 5,21"></polyline>
                </svg>
                <?php esc_html_e('Videos', 'cliproll'); ?>
            </button>
            <button class="nav-tab" data-tab="liked">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <?php esc_html_e('Liked', 'cliproll'); ?>
            </button>
            <?php if ($is_own_profile) : ?>
                <button class="nav-tab" data-tab="drafts">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14,2 14,8 20,8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10,9 9,9 8,9"></polyline>
                    </svg>
                    <?php esc_html_e('Drafts', 'cliproll'); ?>
                </button>
            <?php endif; ?>
        </div>

        <!-- Profile Content -->
        <div class="profile-content">
            <!-- Videos Tab -->
            <div class="tab-content active" id="videos-tab">
                <?php
                $videos_query = new WP_Query(array(
                    'post_type' => 'video',
                    'author' => $user_id,
                    'post_status' => 'publish',
                    'posts_per_page' => 12,
                    'paged' => get_query_var('paged') ? get_query_var('paged') : 1
                ));

                if ($videos_query->have_posts()) : ?>
                    <div class="videos-grid">
                        <?php while ($videos_query->have_posts()) : $videos_query->the_post(); ?>
                            <div class="video-card">
                                <a href="<?php the_permalink(); ?>" class="video-thumbnail">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('cliproll-video-preview'); ?>
                                    <?php else : ?>
                                        <div class="video-placeholder">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polygon points="5,3 19,12 5,21"></polygon>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                    <div class="video-overlay">
                                        <div class="video-stats">
                                            <span class="views">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                                <?php echo esc_html(cliproll_format_number(get_post_meta(get_the_ID(), 'views_count', true) ?: 0)); ?>
                                            </span>
                                            <span class="likes">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                                </svg>
                                                <?php echo esc_html(cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: 0)); ?>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                <div class="video-info">
                                    <h3 class="video-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <div class="video-meta">
                                        <span class="video-date"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp'))); ?> <?php esc_html_e('ago', 'cliproll'); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <?php if ($videos_query->max_num_pages > 1) : ?>
                        <div class="load-more-container">
                            <button class="load-more-btn" data-page="1" data-user="<?php echo esc_attr($user_id); ?>">
                                <?php esc_html_e('Load More Videos', 'cliproll'); ?>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                <?php else : ?>
                    <div class="empty-state">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="5,3 19,12 5,21"></polygon>
                        </svg>
                        <h3><?php esc_html_e('No videos yet', 'cliproll'); ?></h3>
                        <p><?php esc_html_e('This user hasn\'t uploaded any videos yet.', 'cliproll'); ?></p>
                        <?php if ($is_own_profile) : ?>
                            <a href="<?php echo esc_url(home_url('/upload')); ?>" class="btn btn-primary">
                                <?php esc_html_e('Upload Your First Video', 'cliproll'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <!-- Liked Videos Tab -->
            <div class="tab-content" id="liked-tab">
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    <h3><?php esc_html_e('Coming Soon', 'cliproll'); ?></h3>
                    <p><?php esc_html_e('Liked videos feature will be available soon.', 'cliproll'); ?></p>
                </div>
            </div>

            <!-- Drafts Tab -->
            <?php if ($is_own_profile) : ?>
                <div class="tab-content" id="drafts-tab">
                    <div class="empty-state">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14,2 14,8 20,8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10,9 9,9 8,9"></polyline>
                        </svg>
                        <h3><?php esc_html_e('No drafts yet', 'cliproll'); ?></h3>
                        <p><?php esc_html_e('Your draft videos will appear here.', 'cliproll'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navTabs = document.querySelectorAll('.nav-tab');
    const tabContents = document.querySelectorAll('.tab-content');
    const followBtn = document.querySelector('.follow-btn');
    const shareBtn = document.querySelector('.share-btn');

    // Tab switching
    navTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and contents
            navTabs.forEach(t => t.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding content
            this.classList.add('active');
            document.getElementById(targetTab + '-tab').classList.add('active');
        });
    });

    // Follow button functionality
    if (followBtn) {
        followBtn.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const isFollowing = this.classList.contains('following');
            
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=cliproll_follow_user&user_id=' + userId + '&nonce=<?php echo wp_create_nonce('cliproll_follow_nonce'); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (isFollowing) {
                        this.classList.remove('following');
                        this.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg> <?php esc_html_e('Follow', 'cliproll'); ?>';
                    } else {
                        this.classList.add('following');
                        this.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"></path></svg> <?php esc_html_e('Following', 'cliproll'); ?>';
                    }
                    
                    // Update follower count
                    const followerStat = document.querySelector('.stat:nth-child(2) .stat-number');
                    if (followerStat) {
                        const currentCount = parseInt(followerStat.textContent);
                        followerStat.textContent = isFollowing ? currentCount - 1 : currentCount + 1;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    }

    // Share button functionality
    if (shareBtn) {
        shareBtn.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo esc_js($user->display_name); ?> - <?php echo esc_js(get_bloginfo('name')); ?>',
                    url: url
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(url).then(() => {
                    alert('<?php esc_html_e('Profile link copied to clipboard!', 'cliproll'); ?>');
                });
            }
        });
    }
});
</script>

<?php get_footer(); ?> 