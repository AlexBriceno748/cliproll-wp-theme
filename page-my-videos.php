<?php
/**
 * Template Name: My Videos
 *
 * @package ClipRoll
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Redirect if user is not logged in
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

get_header();

$current_user_id = get_current_user_id();
?>

<div class="my-videos-page">
    <div class="my-videos-container">
        <div class="page-header">
            <h1><?php esc_html_e('My Videos', 'cliproll'); ?></h1>
            <a href="<?php echo esc_url(home_url('/upload')); ?>" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                <?php esc_html_e('Upload New Video', 'cliproll'); ?>
            </a>
        </div>

        <!-- Video Management Tabs -->
        <div class="video-tabs">
            <button class="tab-btn active" data-tab="published">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="5,3 19,12 5,21"></polygon>
                </svg>
                <?php esc_html_e('Published', 'cliproll'); ?>
            </button>
            <button class="tab-btn" data-tab="drafts">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14,2 14,8 20,8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10,9 9,9 8,9"></polyline>
                </svg>
                <?php esc_html_e('Drafts', 'cliproll'); ?>
            </button>
            <button class="tab-btn" data-tab="private">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <circle cx="12" cy="16" r="1"></circle>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <?php esc_html_e('Private', 'cliproll'); ?>
            </button>
        </div>

        <!-- Published Videos -->
        <div class="tab-content active" id="published-tab">
            <?php
            $published_videos = new WP_Query(array(
                'post_type' => 'video',
                'author' => $current_user_id,
                'post_status' => 'publish',
                'posts_per_page' => 12,
                'paged' => get_query_var('paged') ? get_query_var('paged') : 1
            ));

            if ($published_videos->have_posts()) : ?>
                <div class="videos-grid">
                    <?php while ($published_videos->have_posts()) : $published_videos->the_post(); ?>
                        <div class="video-card" data-video-id="<?php echo get_the_ID(); ?>">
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
                                            <?php echo esc_html(cliproll_format_number(get_post_meta(get_the_ID(), 'views_count', true) ?: 0)); ?>
                                        </span>
                                        <span class="likes">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                            </svg>
                                            <?php echo esc_html(cliproll_format_number(get_post_meta(get_the_ID(), 'likes_count', true) ?: 0)); ?>
                                        </span>
                                    </div>
                                    <div class="video-actions">
                                        <button class="action-btn edit-btn" data-video-id="<?php echo get_the_ID(); ?>">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>
                                        <button class="action-btn delete-btn" data-video-id="<?php echo get_the_ID(); ?>">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3,6 5,6 21,6"></polyline>
                                                <path d="M19,6v14a2,2,0,0,1-2,2H7a2,2,0,0,1-2-2V6m3,0V4a2,2,0,0,1,2-2h4a2,2,0,0,1,2,2V6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="video-info">
                                <h3 class="video-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="video-meta">
                                    <span class="video-date"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp'))); ?> <?php esc_html_e('ago', 'cliproll'); ?></span>
                                    <span class="video-status published"><?php esc_html_e('Published', 'cliproll'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <?php if ($published_videos->max_num_pages > 1) : ?>
                    <div class="load-more-container">
                        <button class="load-more-btn" data-page="1" data-status="publish">
                            <?php esc_html_e('Load More Videos', 'cliproll'); ?>
                        </button>
                    </div>
                <?php endif; ?>
                
            <?php else : ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="5,3 19,12 5,21"></polygon>
                    </svg>
                    <h3><?php esc_html_e('No published videos yet', 'cliproll'); ?></h3>
                    <p><?php esc_html_e('Start sharing your creativity with the world!', 'cliproll'); ?></p>
                    <a href="<?php echo esc_url(home_url('/upload')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Upload Your First Video', 'cliproll'); ?>
                    </a>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>

        <!-- Draft Videos -->
        <div class="tab-content" id="drafts-tab">
            <?php
            $draft_videos = new WP_Query(array(
                'post_type' => 'video',
                'author' => $current_user_id,
                'post_status' => 'draft',
                'posts_per_page' => 12
            ));

            if ($draft_videos->have_posts()) : ?>
                <div class="videos-grid">
                    <?php while ($draft_videos->have_posts()) : $draft_videos->the_post(); ?>
                        <div class="video-card draft" data-video-id="<?php echo get_the_ID(); ?>">
                            <div class="video-thumbnail">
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
                                    <div class="video-actions">
                                        <button class="action-btn edit-btn" data-video-id="<?php echo get_the_ID(); ?>">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>
                                        <button class="action-btn delete-btn" data-video-id="<?php echo get_the_ID(); ?>">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3,6 5,6 21,6"></polyline>
                                                <path d="M19,6v14a2,2,0,0,1-2,2H7a2,2,0,0,1-2-2V6m3,0V4a2,2,0,0,1,2-2h4a2,2,0,0,1,2,2V6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="video-info">
                                <h3 class="video-title"><?php the_title(); ?></h3>
                                <div class="video-meta">
                                    <span class="video-date"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp'))); ?> <?php esc_html_e('ago', 'cliproll'); ?></span>
                                    <span class="video-status draft"><?php esc_html_e('Draft', 'cliproll'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14,2 14,8 20,8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10,9 9,9 8,9"></polyline>
                    </svg>
                    <h3><?php esc_html_e('No draft videos', 'cliproll'); ?></h3>
                    <p><?php esc_html_e('Your draft videos will appear here.', 'cliproll'); ?></p>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>

        <!-- Private Videos -->
        <div class="tab-content" id="private-tab">
            <div class="empty-state">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <circle cx="12" cy="16" r="1"></circle>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <h3><?php esc_html_e('No private videos', 'cliproll'); ?></h3>
                <p><?php esc_html_e('Your private videos will appear here.', 'cliproll'); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="delete-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><?php esc_html_e('Delete Video', 'cliproll'); ?></h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <p><?php esc_html_e('Are you sure you want to delete this video? This action cannot be undone.', 'cliproll'); ?></p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="cancel-delete"><?php esc_html_e('Cancel', 'cliproll'); ?></button>
            <button class="btn btn-danger" id="confirm-delete"><?php esc_html_e('Delete', 'cliproll'); ?></button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    const deleteModal = document.getElementById('delete-modal');
    const cancelDelete = document.getElementById('cancel-delete');
    const confirmDelete = document.getElementById('confirm-delete');
    let videoToDelete = null;

    // Tab switching
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and contents
            tabBtns.forEach(t => t.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding content
            this.classList.add('active');
            document.getElementById(targetTab + '-tab').classList.add('active');
        });
    });

    // Edit button functionality
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const videoId = this.getAttribute('data-video-id');
            window.location.href = '<?php echo admin_url('post.php?action=edit&post='); ?>' + videoId;
        });
    });

    // Delete button functionality
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            videoToDelete = this.getAttribute('data-video-id');
            deleteModal.style.display = 'flex';
        });
    });

    // Modal close functionality
    cancelDelete.addEventListener('click', function() {
        deleteModal.style.display = 'none';
        videoToDelete = null;
    });

    document.querySelector('.modal-close').addEventListener('click', function() {
        deleteModal.style.display = 'none';
        videoToDelete = null;
    });

    // Confirm delete
    confirmDelete.addEventListener('click', function() {
        if (videoToDelete) {
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=cliproll_delete_video&video_id=' + videoToDelete + '&nonce=<?php echo wp_create_nonce('cliproll_delete_nonce'); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove video card from DOM
                    const videoCard = document.querySelector('[data-video-id="' + videoToDelete + '"]');
                    if (videoCard) {
                        videoCard.remove();
                    }
                    deleteModal.style.display = 'none';
                    videoToDelete = null;
                    
                    // Show success message
                    alert('<?php esc_html_e('Video deleted successfully!', 'cliproll'); ?>');
                } else {
                    alert(data.data.message || '<?php esc_html_e('Failed to delete video. Please try again.', 'cliproll'); ?>');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php esc_html_e('Failed to delete video. Please try again.', 'cliproll'); ?>');
            });
        }
    });

    // Close modal when clicking outside
    deleteModal.addEventListener('click', function(e) {
        if (e.target === deleteModal) {
            deleteModal.style.display = 'none';
            videoToDelete = null;
        }
    });
});
</script>

<?php get_footer(); ?> 