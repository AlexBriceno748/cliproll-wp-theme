/**
 * ClipRoll Theme - Main JavaScript
 * Handles video feed, interactions, and UI functionality
 */

(function($) {
    'use strict';

    // Global variables
    let currentVideoIndex = 0;
    let videos = [];
    let isLoading = false;
    let currentPage = 1;
    let hasMoreVideos = true;

    // Initialize when DOM is ready
    $(document).ready(function() {
        initializeClipRoll();
    });

    /**
     * Main initialization function
     */
    function initializeClipRoll() {
        initializeVideoFeed();
        initializeHeaderInteractions();
        initializeMobileMenu();
        initializeInfiniteScroll();
        initializeNotifications();
        initializeBackToTop();
        initializeVideoUpload();
        initializeSearch();
        initializeUserMenu();
    }

    /**
     * Initialize vertical video feed
     */
    function initializeVideoFeed() {
        const videoFeed = $('.video-feed-container');
        if (videoFeed.length === 0) return;

        // Get all video items
        videos = $('.video-item');
        currentVideoIndex = 0;

        // Initialize first video
        if (videos.length > 0) {
            initializeVideo(videos.eq(0));
        }

        // Handle scroll events for video feed
        videoFeed.on('scroll', function() {
            handleVideoFeedScroll();
        });

        // Handle touch events for mobile
        let startY = 0;
        let currentY = 0;

        videoFeed.on('touchstart', function(e) {
            startY = e.originalEvent.touches[0].clientY;
        });

        videoFeed.on('touchmove', function(e) {
            currentY = e.originalEvent.touches[0].clientY;
        });

        videoFeed.on('touchend', function() {
            const diff = startY - currentY;
            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    // Swipe up - next video
                    nextVideo();
                } else {
                    // Swipe down - previous video
                    previousVideo();
                }
            }
        });

        // Keyboard navigation
        $(document).on('keydown', function(e) {
            if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                e.preventDefault();
                previousVideo();
            } else if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                e.preventDefault();
                nextVideo();
            } else if (e.key === ' ') {
                e.preventDefault();
                toggleCurrentVideo();
            }
        });
    }

    /**
     * Initialize individual video
     */
    function initializeVideo(videoElement) {
        const video = videoElement.find('video')[0];
        const iframe = videoElement.find('iframe')[0];
        const loadingElement = videoElement.find('.video-loading');
        const progressBar = videoElement.find('.video-progress-bar');

        if (video) {
            // Video element
            video.addEventListener('loadedmetadata', function() {
                loadingElement.hide();
                video.play().catch(function(error) {
                    console.log('Auto-play prevented:', error);
                });
            });

            video.addEventListener('timeupdate', function() {
                if (video.duration > 0) {
                    const progress = (video.currentTime / video.duration) * 100;
                    progressBar.css('width', progress + '%');
                }
            });

            video.addEventListener('ended', function() {
                video.currentTime = 0;
                video.play();
            });

            // Handle video errors
            video.addEventListener('error', function() {
                loadingElement.html('<p>Error loading video</p>');
            });

        } else if (iframe) {
            // Iframe (YouTube, TikTok, etc.)
            loadingElement.hide();
            
            // For YouTube iframes, we can't control autoplay directly
            // The iframe src should already include autoplay parameters
        }

        // Initialize video controls
        initializeVideoControls(videoElement);
    }

    /**
     * Initialize video controls
     */
    function initializeVideoControls(videoElement) {
        const likeBtn = videoElement.find('.like-btn');
        const commentBtn = videoElement.find('.comment-btn');
        const shareBtn = videoElement.find('.share-btn');
        const followBtn = videoElement.find('.follow-btn');

        // Like button
        likeBtn.on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            likeVideo(postId, $(this));
        });

        // Comment button
        commentBtn.on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            openComments(postId);
        });

        // Share button
        shareBtn.on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            shareVideo(postId);
        });

        // Follow button
        followBtn.on('click', function(e) {
            e.preventDefault();
            const authorId = $(this).data('author-id');
            followUser(authorId, $(this));
        });
    }

    /**
     * Handle video feed scroll
     */
    function handleVideoFeedScroll() {
        const videoFeed = $('.video-feed-container');
        const scrollTop = videoFeed.scrollTop();
        const windowHeight = videoFeed.height();
        const currentIndex = Math.round(scrollTop / windowHeight);

        if (currentIndex !== currentVideoIndex && currentIndex < videos.length) {
            // Pause previous video
            pauseVideo(videos.eq(currentVideoIndex));
            
            // Update current index
            currentVideoIndex = currentIndex;
            
            // Play current video
            playVideo(videos.eq(currentVideoIndex));
            
            // Load more videos if needed
            if (currentIndex >= videos.length - 2 && hasMoreVideos && !isLoading) {
                loadMoreVideos();
            }
        }
    }

    /**
     * Play video
     */
    function playVideo(videoElement) {
        const video = videoElement.find('video')[0];
        const iframe = videoElement.find('iframe')[0];

        if (video) {
            video.play().catch(function(error) {
                console.log('Play prevented:', error);
            });
        }
        // For iframes, we can't control play/pause directly
    }

    /**
     * Pause video
     */
    function pauseVideo(videoElement) {
        const video = videoElement.find('video')[0];
        
        if (video) {
            video.pause();
        }
    }

    /**
     * Toggle current video play/pause
     */
    function toggleCurrentVideo() {
        const currentVideo = videos.eq(currentVideoIndex);
        const video = currentVideo.find('video')[0];
        
        if (video) {
            if (video.paused) {
                video.play();
            } else {
                video.pause();
            }
        }
    }

    /**
     * Next video
     */
    function nextVideo() {
        if (currentVideoIndex < videos.length - 1) {
            currentVideoIndex++;
            scrollToVideo(currentVideoIndex);
        }
    }

    /**
     * Previous video
     */
    function previousVideo() {
        if (currentVideoIndex > 0) {
            currentVideoIndex--;
            scrollToVideo(currentVideoIndex);
        }
    }

    /**
     * Scroll to specific video
     */
    function scrollToVideo(index) {
        const videoFeed = $('.video-feed-container');
        const targetPosition = index * videoFeed.height();
        
        videoFeed.animate({
            scrollTop: targetPosition
        }, 300);
    }

    /**
     * Initialize header interactions
     */
    function initializeHeaderInteractions() {
        // Search toggle
        $('.search-toggle').on('click', function(e) {
            e.preventDefault();
            $('.search-bar').toggleClass('active');
            if ($('.search-bar').hasClass('active')) {
                $('.search-bar input[type="search"]').focus();
            }
        });

        // Close search when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-bar, .search-toggle').length) {
                $('.search-bar').removeClass('active');
            }
        });
    }

    /**
     * Initialize mobile menu
     */
    function initializeMobileMenu() {
        $('.menu-toggle').on('click', function() {
            $('.mobile-menu-overlay').addClass('active');
            $('body').addClass('menu-open');
        });

        $('.mobile-menu-close').on('click', function() {
            $('.mobile-menu-overlay').removeClass('active');
            $('body').removeClass('menu-open');
        });

        // Close menu when clicking outside
        $('.mobile-menu-overlay').on('click', function(e) {
            if (e.target === this) {
                $(this).removeClass('active');
                $('body').removeClass('menu-open');
            }
        });
    }

    /**
     * Initialize infinite scroll
     */
    function initializeInfiniteScroll() {
        $(window).on('scroll', function() {
            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                if (hasMoreVideos && !isLoading) {
                    loadMoreVideos();
                }
            }
        });
    }

    /**
     * Load more videos
     */
    function loadMoreVideos() {
        if (isLoading || !hasMoreVideos) return;

        isLoading = true;
        currentPage++;

        $.ajax({
            url: cliproll_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cliproll_load_more_videos',
                nonce: cliproll_ajax.nonce,
                page: currentPage
            },
            success: function(response) {
                if (response.success) {
                    if (response.data.html) {
                        $('.video-feed-container').append(response.data.html);
                        $('.video-grid').append(response.data.html);
                        
                        // Reinitialize videos array
                        videos = $('.video-item');
                        
                        // Initialize new videos
                        const newVideos = videos.slice(-10); // Last 10 videos
                        newVideos.each(function() {
                            initializeVideo($(this));
                        });
                    }
                    
                    hasMoreVideos = response.data.has_more;
                }
                isLoading = false;
            },
            error: function() {
                isLoading = false;
                showNotification('Error loading more videos', 'error');
            }
        });
    }

    /**
     * Initialize notifications
     */
    function initializeNotifications() {
        // Create notification container if it doesn't exist
        if ($('.notification-container').length === 0) {
            $('body').append('<div class="notification-container"></div>');
        }
    }

    /**
     * Show notification
     */
    function showNotification(message, type = 'success') {
        const notification = $(`
            <div class="notification notification-${type}">
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `);

        $('.notification-container').append(notification);

        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);

        // Close button
        notification.find('.notification-close').on('click', function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        });
    }

    /**
     * Initialize back to top button
     */
    function initializeBackToTop() {
        const backToTop = $('#back-to-top');

        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 300) {
                backToTop.addClass('visible');
            } else {
                backToTop.removeClass('visible');
            }
        });

        backToTop.on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
        });
    }

    /**
     * Initialize video upload
     */
    function initializeVideoUpload() {
        const uploadForm = $('.video-upload-form');
        if (uploadForm.length === 0) return;

        const fileInput = uploadForm.find('input[type="file"]');
        const uploadArea = uploadForm.find('.file-upload-area');
        const videoPreview = uploadForm.find('.video-preview');

        // Drag and drop functionality
        uploadArea.on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('dragover');
        });

        uploadArea.on('dragleave', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
        });

        uploadArea.on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
            
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                fileInput[0].files = files;
                handleFileSelect(files[0]);
            }
        });

        // File input change
        fileInput.on('change', function() {
            if (this.files.length > 0) {
                handleFileSelect(this.files[0]);
            }
        });

        // Form submission
        uploadForm.on('submit', function(e) {
            e.preventDefault();
            submitVideoUpload($(this));
        });
    }

    /**
     * Handle file selection
     */
    function handleFileSelect(file) {
        const uploadArea = $('.file-upload-area');
        const videoPreview = $('.video-preview');

        // Validate file type
        const allowedTypes = ['video/mp4', 'video/webm', 'video/ogg', 'video/mov'];
        if (!allowedTypes.includes(file.type)) {
            showNotification('Please select a valid video file (MP4, WebM, OGG, or MOV)', 'error');
            return;
        }

        // Validate file size (100MB)
        if (file.size > 100 * 1024 * 1024) {
            showNotification('Video file is too large. Maximum size is 100MB.', 'error');
            return;
        }

        // Create video preview
        const video = document.createElement('video');
        video.src = URL.createObjectURL(file);
        video.controls = true;
        video.style.width = '100%';
        video.style.maxHeight = '300px';

        videoPreview.html(video);
        uploadArea.addClass('has-file');
    }

    /**
     * Submit video upload
     */
    function submitVideoUpload(form) {
        const formData = new FormData(form[0]);
        formData.append('action', 'cliproll_upload_video');
        formData.append('nonce', cliproll_ajax.nonce);

        $.ajax({
            url: cliproll_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                form.find('button[type="submit"]').prop('disabled', true).text('Uploading...');
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    if (response.data.redirect_url) {
                        setTimeout(function() {
                            window.location.href = response.data.redirect_url;
                        }, 2000);
                    }
                } else {
                    showNotification(response.data.message, 'error');
                }
            },
            error: function() {
                showNotification('Upload failed. Please try again.', 'error');
            },
            complete: function() {
                form.find('button[type="submit"]').prop('disabled', false).text('Upload Video');
            }
        });
    }

    /**
     * Initialize search functionality
     */
    function initializeSearch() {
        $('.search-form').on('submit', function(e) {
            e.preventDefault();
            const query = $(this).find('input[type="search"]').val().trim();
            
            if (query) {
                window.location.href = cliproll_ajax.home_url + '/?s=' + encodeURIComponent(query);
            }
        });
    }

    /**
     * Initialize user menu
     */
    function initializeUserMenu() {
        $('.user-toggle').on('click', function(e) {
            e.preventDefault();
            $(this).siblings('.user-dropdown').toggleClass('active');
        });

        // Close user menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.user-menu').length) {
                $('.user-dropdown').removeClass('active');
            }
        });
    }

    /**
     * Like video
     */
    function likeVideo(postId, button) {
        $.ajax({
            url: cliproll_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cliproll_like_video',
                nonce: cliproll_ajax.nonce,
                post_id: postId
            },
            success: function(response) {
                if (response.success) {
                    const action = response.data.action;
                    const likesCount = response.data.likes_count;
                    
                    if (action === 'liked') {
                        button.addClass('liked');
                        button.find('svg').css('fill', 'currentColor');
                    } else {
                        button.removeClass('liked');
                        button.find('svg').css('fill', 'none');
                    }
                    
                    // Update likes count
                    button.closest('.video-item').find('.stat-value').first().text(formatNumber(likesCount));
                }
            },
            error: function() {
                showNotification('Error liking video', 'error');
            }
        });
    }

    /**
     * Follow user
     */
    function followUser(userId, button) {
        $.ajax({
            url: cliproll_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'cliproll_follow_user',
                nonce: cliproll_ajax.nonce,
                user_id: userId
            },
            success: function(response) {
                if (response.success) {
                    const action = response.data.action;
                    
                    if (action === 'followed') {
                        button.text('Following').addClass('following');
                    } else {
                        button.text('Follow').removeClass('following');
                    }
                }
            },
            error: function() {
                showNotification('Error following user', 'error');
            }
        });
    }

    /**
     * Open comments
     */
    function openComments(postId) {
        // This could open a modal or navigate to the video page
        window.location.href = cliproll_ajax.home_url + '/?p=' + postId + '#comments';
    }

    /**
     * Share video
     */
    function shareVideo(postId) {
        const url = cliproll_ajax.home_url + '/?p=' + postId;
        const title = $('.video-item[data-post-id="' + postId + '"] .video-title').text();
        
        if (navigator.share) {
            navigator.share({
                title: title,
                url: url
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(url).then(function() {
                showNotification('Link copied to clipboard!', 'success');
            });
        }
    }

    /**
     * Format number with K, M suffixes
     */
    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num;
    }

    /**
     * Utility function to check if element is in viewport
     */
    function isInViewport(element) {
        const rect = element[0].getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    /**
     * Utility function to debounce function calls
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    // Debounce scroll events for better performance
    $(window).on('scroll', debounce(function() {
        // Handle scroll events
    }, 100));

})(jQuery); 