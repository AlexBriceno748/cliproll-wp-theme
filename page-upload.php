<?php
/**
 * Template Name: Upload Video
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
?>

<div class="upload-page">
    <div class="upload-container">
        <div class="upload-header">
            <h1><?php esc_html_e('Upload Video', 'cliproll'); ?></h1>
            <p><?php esc_html_e('Share your creativity with the world', 'cliproll'); ?></p>
        </div>

        <div class="upload-form-container">
            <form id="video-upload-form" class="upload-form" method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('cliproll_upload_video', 'video_upload_nonce'); ?>
                
                <!-- Video Upload Area -->
                <div class="upload-area" id="upload-area">
                    <div class="upload-placeholder">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7,10 12,15 17,10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <h3><?php esc_html_e('Drop your video here', 'cliproll'); ?></h3>
                        <p><?php esc_html_e('or click to browse files', 'cliproll'); ?></p>
                        <span class="file-info"><?php esc_html_e('MP4, WebM, OGG, MOV up to 100MB', 'cliproll'); ?></span>
                    </div>
                    <input type="file" id="video-file" name="video_file" accept="video/*" required style="display: none;">
                    <div class="upload-progress" style="display: none;">
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                        <span class="progress-text">0%</span>
                    </div>
                </div>

                <!-- Video Preview -->
                <div class="video-preview" id="video-preview" style="display: none;">
                    <video id="preview-video" controls>
                        <source src="" type="video/mp4">
                        <?php esc_html_e('Your browser does not support the video tag.', 'cliproll'); ?>
                    </video>
                    <button type="button" class="remove-video" id="remove-video">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <!-- Video Details -->
                <div class="video-details">
                    <div class="form-group">
                        <label for="video-title"><?php esc_html_e('Title', 'cliproll'); ?> *</label>
                        <input type="text" id="video-title" name="video_title" required 
                               placeholder="<?php esc_attr_e('Write a catchy title...', 'cliproll'); ?>" maxlength="100">
                        <span class="char-count">0/100</span>
                    </div>

                    <div class="form-group">
                        <label for="video-description"><?php esc_html_e('Description', 'cliproll'); ?></label>
                        <textarea id="video-description" name="video_description" rows="4" 
                                  placeholder="<?php esc_attr_e('Tell people about your video...', 'cliproll'); ?>" maxlength="500"></textarea>
                        <span class="char-count">0/500</span>
                    </div>

                    <div class="form-group">
                        <label for="video-tags"><?php esc_html_e('Tags', 'cliproll'); ?></label>
                        <input type="text" id="video-tags" name="video_tags" 
                               placeholder="<?php esc_attr_e('funny, dance, tutorial (separate with commas)', 'cliproll'); ?>">
                        <p class="help-text"><?php esc_html_e('Add relevant tags to help people discover your video', 'cliproll'); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="video-category"><?php esc_html_e('Category', 'cliproll'); ?></label>
                        <select id="video-category" name="video_category">
                            <option value=""><?php esc_html_e('Select a category', 'cliproll'); ?></option>
                            <option value="entertainment"><?php esc_html_e('Entertainment', 'cliproll'); ?></option>
                            <option value="music"><?php esc_html_e('Music', 'cliproll'); ?></option>
                            <option value="dance"><?php esc_html_e('Dance', 'cliproll'); ?></option>
                            <option value="comedy"><?php esc_html_e('Comedy', 'cliproll'); ?></option>
                            <option value="tutorial"><?php esc_html_e('Tutorial', 'cliproll'); ?></option>
                            <option value="lifestyle"><?php esc_html_e('Lifestyle', 'cliproll'); ?></option>
                            <option value="gaming"><?php esc_html_e('Gaming', 'cliproll'); ?></option>
                            <option value="news"><?php esc_html_e('News', 'cliproll'); ?></option>
                            <option value="other"><?php esc_html_e('Other', 'cliproll'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="video_public" value="1" checked>
                            <span class="checkmark"></span>
                            <?php esc_html_e('Make this video public', 'cliproll'); ?>
                        </label>
                        <p class="help-text"><?php esc_html_e('Uncheck to make this video private', 'cliproll'); ?></p>
                    </div>
                </div>

                <!-- Upload Button -->
                <div class="upload-actions">
                    <button type="submit" class="upload-btn" id="submit-upload" disabled>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                        <?php esc_html_e('Upload Video', 'cliproll'); ?>
                    </button>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="cancel-btn">
                        <?php esc_html_e('Cancel', 'cliproll'); ?>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('upload-area');
    const videoFile = document.getElementById('video-file');
    const videoPreview = document.getElementById('video-preview');
    const previewVideo = document.getElementById('preview-video');
    const removeVideo = document.getElementById('remove-video');
    const submitBtn = document.getElementById('submit-upload');
    const titleInput = document.getElementById('video-title');
    const descriptionInput = document.getElementById('video-description');
    const uploadForm = document.getElementById('video-upload-form');

    // Character counters
    function updateCharCount(input, counter) {
        const count = input.value.length;
        const maxLength = input.maxLength;
        counter.textContent = `${count}/${maxLength}`;
        
        if (count > maxLength * 0.9) {
            counter.style.color = '#ff6b9d';
        } else {
            counter.style.color = '#666';
        }
    }

    titleInput.addEventListener('input', function() {
        updateCharCount(this, this.parentNode.querySelector('.char-count'));
    });

    descriptionInput.addEventListener('input', function() {
        updateCharCount(this, this.parentNode.querySelector('.char-count'));
    });

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    uploadArea.addEventListener('click', function() {
        videoFile.click();
    });

    videoFile.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFileSelect(this.files[0]);
        }
    });

    removeVideo.addEventListener('click', function() {
        videoFile.value = '';
        videoPreview.style.display = 'none';
        uploadArea.style.display = 'block';
        submitBtn.disabled = true;
    });

    function handleFileSelect(file) {
        // Validate file type
        const allowedTypes = ['video/mp4', 'video/webm', 'video/ogg', 'video/mov'];
        if (!allowedTypes.includes(file.type)) {
            alert('<?php esc_html_e('Please select a valid video file (MP4, WebM, OGG, or MOV)', 'cliproll'); ?>');
            return;
        }

        // Validate file size (100MB)
        if (file.size > 100 * 1024 * 1024) {
            alert('<?php esc_html_e('File size must be less than 100MB', 'cliproll'); ?>');
            return;
        }

        // Show preview
        const url = URL.createObjectURL(file);
        previewVideo.src = url;
        videoPreview.style.display = 'block';
        uploadArea.style.display = 'none';
        submitBtn.disabled = false;
    }

    // Form submission
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!videoFile.files[0]) {
            alert('<?php esc_html_e('Please select a video file', 'cliproll'); ?>');
            return;
        }

        if (!titleInput.value.trim()) {
            alert('<?php esc_html_e('Please enter a title for your video', 'cliproll'); ?>');
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="spinner" width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" stroke-dasharray="31.416" stroke-dashoffset="31.416"><animate attributeName="stroke-dasharray" dur="2s" values="0 31.416;15.708 15.708;0 31.416" repeatCount="indefinite"/><animate attributeName="stroke-dashoffset" dur="2s" values="0;-15.708;-31.416" repeatCount="indefinite"/></circle></svg> <?php esc_html_e('Uploading...', 'cliproll'); ?>';

        // Submit form
        const formData = new FormData(uploadForm);
        formData.append('action', 'cliproll_upload_video');

        // Debug: Log form data
        console.log('Uploading file:', videoFile.files[0].name);
        console.log('File size:', videoFile.files[0].size);
        console.log('File type:', videoFile.files[0].type);

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                window.location.href = data.data.redirect_url;
            } else {
                alert(data.data.message || '<?php esc_html_e('Upload failed. Please try again.', 'cliproll'); ?>');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"></path></svg> <?php esc_html_e('Upload Video', 'cliproll'); ?>';
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            alert('<?php esc_html_e('Upload failed. Please try again.', 'cliproll'); ?>');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"></path></svg> <?php esc_html_e('Upload Video', 'cliproll'); ?>';
        });
    });
});
</script>

<?php get_footer(); ?> 