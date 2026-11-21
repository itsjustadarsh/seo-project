<?php
/**
 * Sidebar
 *
 * @package SoleQuest
 */

if (!is_active_sidebar('sidebar-blog')) return;
?>

<div class="sidebar" role="complementary">
    <?php dynamic_sidebar('sidebar-blog'); ?>
</div>
