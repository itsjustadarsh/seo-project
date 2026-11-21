<?php
/**
 * Template Part: Related Shoes (nearest neighbours)
 *
 * @package SoleQuest
 */
$similar = solequest_similar_shoes(get_the_ID(), 3);
if (!$similar) return;
?>
<h2 class="section__title">Related shoes</h2>
<div class="shoe-grid shoe-grid--3">
    <?php
    global $post;
    foreach ($similar as $sim) {
        $post = get_post($sim['shoe']['id']);
        setup_postdata($post);
        get_template_part('template-parts/shoe-card', null, array('match' => $sim['match']));
    }
    wp_reset_postdata();
    ?>
</div>
