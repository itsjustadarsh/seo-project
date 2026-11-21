<?php
/**
 * Template Part: Pros & Cons
 *
 * @package SoleQuest
 */

$shoe_id = get_the_ID();
$pros = solequest_get_pros($shoe_id);
$cons = solequest_get_cons($shoe_id);

if (empty($pros) && empty($cons)) return;
?>

<div class="pros-cons">
    <?php if (!empty($pros)) : ?>
    <div class="pros-cons__col pros-cons__col--pros">
        <h3 class="pros-cons__heading">Pros</h3>
        <ul class="pros-cons__list">
            <?php foreach ($pros as $pro) : ?>
                <li class="pros-cons__item pros-cons__item--pro"><?php echo esc_html($pro); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if (!empty($cons)) : ?>
    <div class="pros-cons__col pros-cons__col--cons">
        <h3 class="pros-cons__heading">Cons</h3>
        <ul class="pros-cons__list">
            <?php foreach ($cons as $con) : ?>
                <li class="pros-cons__item pros-cons__item--con"><?php echo esc_html($con); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
