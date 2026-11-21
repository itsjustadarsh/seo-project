<?php
/**
 * Comments Template (minimal — comments disabled on shoes via functions.php)
 *
 * @package SoleQuest
 */

if (post_password_required()) return;
if (!comments_open() && !get_comments_number()) return;
?>

<div id="comments" class="comments-section">
    <?php if (have_comments()) : ?>
        <h2 class="comments-section__title">
            <?php
            printf(
                esc_html(_n('%d Comment', '%d Comments', get_comments_number(), 'solequest')),
                get_comments_number()
            );
            ?>
        </h2>
        <ol class="comment-list">
            <?php wp_list_comments(array('style' => 'ol', 'short_ping' => true)); ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php comment_form(); ?>
</div>
