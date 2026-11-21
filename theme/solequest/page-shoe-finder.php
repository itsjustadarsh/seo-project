<?php
/**
 * Template Name: Smart Shoe Finder
 *
 * @package SoleQuest
 */

get_header();

$intro = get_option('solequest_finder_intro', 'Answer 8 quick questions and we\'ll recommend the best shoes for you.');
$cta_text = get_option('solequest_finder_cta_text', 'Find My Shoes');

// Non-AJAX fallback: process form if submitted
$results = array();
if (!empty($_POST['solequest_finder_nonce']) && wp_verify_nonce($_POST['solequest_finder_nonce'], 'solequest_finder')) {
    $answers = array(
        'activity'   => sanitize_text_field($_POST['activity'] ?? ''),
        'budget'     => sanitize_text_field($_POST['budget'] ?? ''),
        'cushioning' => sanitize_text_field($_POST['cushioning'] ?? ''),
        'experience' => sanitize_text_field($_POST['experience'] ?? ''),
        'km_per_week'=> sanitize_text_field($_POST['km_per_week'] ?? ''),
        'surface'    => isset($_POST['surface']) ? array_map('sanitize_text_field', (array) $_POST['surface']) : array(),
        'width'      => sanitize_text_field($_POST['width'] ?? ''),
        'support'    => sanitize_text_field($_POST['support'] ?? ''),
    );
    $results = solequest_finder_get_recommendations($answers);
}
?>

<div class="page-header page-header--finder">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <span class="eyebrow">8 questions · ~60 seconds</span>
        <h1 class="page-header__title">Shoe <span>Finder</span></h1>
        <p class="page-header__subtitle"><?php echo esc_html($intro); ?></p>
    </div>
</div>

<div class="container container--narrow">
    <div class="finder" id="shoe-finder">
        <!-- Progress Bar -->
        <div class="finder__progress">
            <div class="finder__progress-bar" id="finder-progress" style="width: 12.5%"></div>
        </div>
        <div class="finder__step-count" id="finder-step-label">Question 1 of 8</div>

        <form method="post" class="finder__form" id="finder-form" action="">
            <?php wp_nonce_field('solequest_finder', 'solequest_finder_nonce'); ?>

            <!-- Step 1: Activity -->
            <div class="finder__step" data-step="1">
                <h2 class="finder__question">What will you primarily use the shoes for?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $activities = array(
                        'gym'      => array('label' => 'Gym / Weight Training', 'desc' => 'Lifting, HIIT, cross-training'),
                        'marathon' => array('label' => 'Marathon / Long Distance', 'desc' => 'Half and full marathons'),
                        'sprint'   => array('label' => 'Sprint / Track', 'desc' => 'Short-distance speed work'),
                        'daily'    => array('label' => 'Daily Running', 'desc' => 'Casual runs, jogging'),
                        'training' => array('label' => 'Cross-Training', 'desc' => 'Mixed workouts, versatility'),
                    );
                    foreach ($activities as $val => $opt) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="activity" value="<?php echo esc_attr($val); ?>" required>
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($opt['label']); ?></span>
                            <span class="finder__option-desc"><?php echo esc_html($opt['desc']); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 2: Budget -->
            <div class="finder__step" data-step="2" hidden>
                <h2 class="finder__question">What is your budget?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $budgets = array(
                        'under-2000'  => 'Under ₹2,000',
                        '2000-4000'   => '₹2,000 – ₹4,000',
                        '4000-7000'   => '₹4,000 – ₹7,000',
                        '7000-10000'  => '₹7,000 – ₹10,000',
                        '10000-15000' => '₹10,000 – ₹15,000',
                        'above-15000' => 'Above ₹15,000',
                    );
                    foreach ($budgets as $val => $label) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="budget" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($label); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 3: Cushioning -->
            <div class="finder__step" data-step="3" hidden>
                <h2 class="finder__question">How much cushioning do you prefer?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $cushions = array(
                        'minimal'  => array('label' => 'Minimal', 'desc' => 'Ground feel, natural movement'),
                        'moderate' => array('label' => 'Moderate', 'desc' => 'Balanced support and flexibility'),
                        'maximum'  => array('label' => 'Maximum', 'desc' => 'Cloud-like comfort, impact protection'),
                    );
                    foreach ($cushions as $val => $opt) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="cushioning" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($opt['label']); ?></span>
                            <span class="finder__option-desc"><?php echo esc_html($opt['desc']); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 4: Experience -->
            <div class="finder__step" data-step="4" hidden>
                <h2 class="finder__question">What is your running/training experience?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $experiences = array(
                        'beginner'     => array('label' => 'Beginner', 'desc' => 'Just getting started'),
                        'intermediate' => array('label' => 'Intermediate', 'desc' => '1–3 years of regular training'),
                        'advanced'     => array('label' => 'Advanced', 'desc' => '3+ years, competitive level'),
                    );
                    foreach ($experiences as $val => $opt) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="experience" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($opt['label']); ?></span>
                            <span class="finder__option-desc"><?php echo esc_html($opt['desc']); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 5: Weekly Distance -->
            <div class="finder__step" data-step="5" hidden>
                <h2 class="finder__question">How many km do you run per week?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $distances = array(
                        'under-10' => 'Under 10 km',
                        '10-30'    => '10 – 30 km',
                        '30-60'    => '30 – 60 km',
                        '60-plus'  => '60+ km',
                    );
                    foreach ($distances as $val => $label) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="km_per_week" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($label); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 6: Surface (checkbox) -->
            <div class="finder__step" data-step="6" hidden>
                <h2 class="finder__question">What surface do you mostly train on?</h2>
                <p class="finder__hint">Select all that apply</p>
                <div class="finder__options finder__options--checkbox">
                    <?php
                    $surfaces = array('Road', 'Trail', 'Track', 'Gym Floor', 'Treadmill');
                    foreach ($surfaces as $s) :
                    ?>
                    <label class="finder__option">
                        <input type="checkbox" name="surface[]" value="<?php echo esc_attr(strtolower($s)); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($s); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 7: Width -->
            <div class="finder__step" data-step="7" hidden>
                <h2 class="finder__question">What is your foot width?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $widths = array(
                        'narrow'   => 'Narrow',
                        'standard' => 'Standard',
                        'wide'     => 'Wide',
                        'not-sure' => 'Not sure',
                    );
                    foreach ($widths as $val => $label) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="width" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($label); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 8: Support -->
            <div class="finder__step" data-step="8" hidden>
                <h2 class="finder__question">Do you need any special support?</h2>
                <div class="finder__options finder__options--radio">
                    <?php
                    $supports = array(
                        'neutral'        => array('label' => 'Neutral', 'desc' => 'No special support needed'),
                        'stability'      => array('label' => 'Stability', 'desc' => 'Mild overpronation support'),
                        'motion-control' => array('label' => 'Motion Control', 'desc' => 'Severe overpronation support'),
                        'not-sure'       => array('label' => 'Not sure', 'desc' => 'Skip this question'),
                    );
                    foreach ($supports as $val => $opt) :
                    ?>
                    <label class="finder__option">
                        <input type="radio" name="support" value="<?php echo esc_attr($val); ?>">
                        <span class="finder__option-card">
                            <span class="finder__option-label"><?php echo esc_html($opt['label']); ?></span>
                            <span class="finder__option-desc"><?php echo esc_html($opt['desc']); ?></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Navigation -->
            <div class="finder__nav">
                <button type="button" class="btn btn--outline finder__prev" id="finder-prev" disabled>← Back</button>
                <button type="button" class="btn btn--accent finder__next" id="finder-next">Next →</button>
                <button type="submit" class="btn btn--accent btn--lg finder__submit" id="finder-submit" hidden>
                    <?php echo esc_html($cta_text); ?>
                </button>
            </div>
        </form>

        <!-- Results (AJAX-populated or server-rendered) -->
        <div class="finder__results" id="finder-results" <?php echo empty($results) ? 'hidden' : ''; ?>>
            <h2 class="finder__results-title">Your Top Shoe Matches</h2>
            <div class="finder__results-grid" id="finder-results-grid">
                <?php
                if (!empty($results)) :
                    foreach ($results as $shoe) :
                ?>
                <div class="finder-result-card">
                    <?php if (!empty($shoe['image'])) : ?>
                        <a href="<?php echo esc_url($shoe['url']); ?>" class="finder-result-card__image">
                            <img src="<?php echo esc_url($shoe['image']); ?>" alt="<?php echo esc_attr($shoe['title']); ?>" loading="lazy">
                        </a>
                    <?php endif; ?>
                    <div class="finder-result-card__body">
                        <div class="finder-result-card__match">
                            <span class="match-badge"><?php echo esc_html($shoe['score']); ?>% Match</span>
                        </div>
                        <?php if (!empty($shoe['brand'])) : ?>
                            <span class="finder-result-card__brand"><?php echo esc_html($shoe['brand']); ?></span>
                        <?php endif; ?>
                        <h3 class="finder-result-card__title">
                            <a href="<?php echo esc_url($shoe['url']); ?>"><?php echo esc_html($shoe['title']); ?></a>
                        </h3>
                        <?php if (!empty($shoe['price'])) : ?>
                            <span class="finder-result-card__price"><?php echo esc_html($shoe['price']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($shoe['reasons'])) : ?>
                            <ul class="finder-result-card__reasons">
                                <?php foreach ($shoe['reasons'] as $reason) : ?>
                                    <li><?php echo esc_html($reason); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (!empty($shoe['affiliate_links'])) : ?>
                            <div class="finder-result-card__ctas">
                                <?php foreach ($shoe['affiliate_links'] as $link) : ?>
                                    <a href="<?php echo esc_url($link['url']); ?>" class="btn btn--sm btn--accent" target="_blank" rel="noopener noreferrer sponsored">
                                        Buy on <?php echo esc_html($link['label']); ?> →
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
            <div class="finder__results-actions">
                <button type="button" class="btn btn--outline" id="finder-restart">Start Over</button>
                <a href="<?php echo esc_url(home_url('/shoes/')); ?>" class="btn btn--outline">Browse All Shoes</a>
            </div>
        </div>

        <!-- Loading -->
        <div class="finder__loading" id="finder-loading" hidden>
            <div class="spinner"></div>
            <p>Finding your perfect shoes...</p>
        </div>
    </div>
</div>

<?php get_footer(); ?>
