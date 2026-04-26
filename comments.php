<?php
/**
 * The template for displaying comments
 *
 * @package ClipRoll
 */

/*
 * If the current post is protected by a password and
 * the visitor has not entered the password we will
 * return early without loading the comments.
 */
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if (have_comments()) : ?>
        <h3 class="comments-title">
            <?php
            $cliproll_comment_count = get_comments_number();
            if ('1' === $cliproll_comment_count) {
                printf(
                    /* translators: 1: title. */
                    esc_html__('One comment on "%1$s"', 'cliproll'),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count number, 2: title. */
                    esc_html(_nx('%1$s comment on "%2$s"', '%1$s comments on "%2$s"', $cliproll_comment_count, 'comments title', 'cliproll')),
                    number_format_i18n($cliproll_comment_count),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            }
            ?>
        </h3>

        <ol class="comment-list">
            <?php
            wp_list_comments(
                array(
                    'style'      => 'ol',
                    'short_ping' => true,
                    'avatar_size' => 50,
                    'callback'   => 'cliproll_comment_callback',
                )
            );
            ?>
        </ol>

        <?php
        // Are there comments to navigate through?
        if (get_comment_pages_count() > 1 && get_option('page_comments')) :
            ?>
            <nav class="comment-navigation" aria-label="<?php esc_attr_e('Comment navigation', 'cliproll'); ?>">
                <div class="nav-links">
                    <div class="nav-previous"><?php previous_comments_link(esc_html__('Older Comments', 'cliproll')); ?></div>
                    <div class="nav-next"><?php next_comments_link(esc_html__('Newer Comments', 'cliproll')); ?></div>
                </div>
            </nav>
            <?php
        endif; // Check for comment navigation.

        // If comments are closed and there are comments, let's leave a little note, shall we?
        if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
            ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'cliproll'); ?></p>
            <?php
        endif;

    endif; // Check for have_comments().

    // Custom comment form
    comment_form(array(
        'title_reply' => __('Leave a Comment', 'cliproll'),
        'title_reply_to' => __('Reply to %s', 'cliproll'),
        'cancel_reply_link' => __('Cancel Reply', 'cliproll'),
        'label_submit' => __('Post Comment', 'cliproll'),
        'comment_field' => '<div class="comment-form-comment"><label for="comment">' . _x('Comment', 'noun', 'cliproll') . '</label><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true" placeholder="' . esc_attr__('Share your thoughts...', 'cliproll') . '"></textarea></div>',
        'comment_notes_before' => '<p class="comment-notes">' . __('Your email address will not be published. Required fields are marked *', 'cliproll') . '</p>',
        'class_form' => 'comment-form cliproll-comment-form',
        'class_submit' => 'submit cliproll-submit-btn',
    ));
    ?>

</div><!-- #comments -->

<?php
/**
 * Custom comment callback function
 */
function cliproll_comment_callback($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class('comment-item'); ?> id="comment-<?php comment_ID(); ?>">
        <article class="comment-body">
            <div class="comment-author">
                <div class="comment-avatar">
                    <?php echo get_avatar($comment, $args['avatar_size']); ?>
                </div>
                <div class="comment-meta">
                    <div class="comment-author-name">
                        <?php printf(__('%s', 'cliproll'), get_comment_author_link()); ?>
                    </div>
                    <div class="comment-meta-data">
                        <time datetime="<?php comment_time('c'); ?>">
                            <?php printf(__('%1$s at %2$s', 'cliproll'), get_comment_date(), get_comment_time()); ?>
                        </time>
                        <?php if ('0' == $comment->comment_approved) : ?>
                            <span class="comment-awaiting-moderation"><?php _e('Your comment is awaiting moderation.', 'cliproll'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="comment-content">
                <?php comment_text(); ?>
            </div>

            <div class="comment-actions">
                <?php
                comment_reply_link(array_merge($args, array(
                    'add_below' => 'div-comment',
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<span class="reply">',
                    'after'     => '</span>'
                )));
                ?>
                
                <?php if (current_user_can('edit_comment', $comment->comment_ID)) : ?>
                    <a href="<?php echo get_edit_comment_link($comment->comment_ID); ?>" class="edit-comment">
                        <?php _e('Edit', 'cliproll'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </article>
    <?php
}
?> 