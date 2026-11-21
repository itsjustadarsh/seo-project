<?php
/**
 * Shoe data layer: one cached dataset that powers stats, leaderboards,
 * percentiles, similar-shoe matching, filters and the data-drawn shoe art.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/** Cushioning scale used across the site. */
function solequest_cushion_level($label) {
    $map = array('minimal' => 1, 'light' => 2, 'moderate' => 3, 'high' => 4, 'maximum' => 5);
    $k = strtolower(trim((string) $label));
    return isset($map[$k]) ? $map[$k] : 3;
}

/** Brand colour pair [primary, secondary] for visuals. */
function solequest_brand_colors($brand) {
    $p = array(
        'nike'         => array('#ff5a1f', '#ffd2bf'),
        'adidas'       => array('#3b6dff', '#c9d6ff'),
        'asics'        => array('#00a3e0', '#c2ecff'),
        'puma'         => array('#ff2d55', '#ffc6d2'),
        'new balance'  => array('#9aa4b1', '#ff4b4b'),
        'reebok'       => array('#ff3b3b', '#ffd0d0'),
        'skechers'     => array('#4a6cff', '#d5dcff'),
        'kalenji'      => array('#0094d8', '#c8ff00'),
        'decathlon'    => array('#0094d8', '#c8ff00'),
        'brooks'       => array('#2f7bff', '#b9f5ff'),
        'hoka'         => array('#36d1ff', '#b48cff'),
        'saucony'      => array('#ff7a2f', '#ffe3a1'),
        'on'           => array('#e8e8e3', '#9aa0a6'),
        'under armour' => array('#ff3d3d', '#3a3a3a'),
    );
    $k = strtolower(trim((string) $brand));
    return isset($p[$k]) ? $p[$k] : array('#c8ff00', '#ffffff');
}

/**
 * Full normalised dataset of published shoes (cached).
 */
function solequest_shoes_dataset() {
    static $memo = null;
    if ($memo !== null) return $memo;

    $cached = get_transient('sq_shoes_dataset_v2');
    if (is_array($cached)) return $memo = $cached;

    $posts = get_posts(array(
        'post_type' => 'shoe', 'post_status' => 'publish', 'numberposts' => -1,
        'orderby' => 'date', 'order' => 'DESC',
    ));
    $out = array();
    foreach ($posts as $p) {
        $id = $p->ID;
        $m = function ($k) use ($id) { return get_post_meta($id, $k, true); };
        $acts = array();
        foreach ((array) get_the_terms($id, 'activity') as $t) {
            if ($t && !is_wp_error($t)) $acts[$t->slug] = $t->name;
        }
        $types = get_the_terms($id, 'shoe_category');
        $brand_terms = get_the_terms($id, 'brand');
        $pmin = (float) $m('shoe_price_min');
        $pmax = (float) $m('shoe_price_max');
        $out[$id] = array(
            'id'          => $id,
            'slug'        => $p->post_name,
            'title'       => get_the_title($p),
            'url'         => get_permalink($p),
            'date'        => get_post_time('U', true, $p),
            'excerpt'     => $p->post_excerpt,
            'brand'       => $m('shoe_brand_name') ?: (($brand_terms && !is_wp_error($brand_terms)) ? $brand_terms[0]->name : ''),
            'brand_slug'  => ($brand_terms && !is_wp_error($brand_terms)) ? $brand_terms[0]->slug : '',
            'model'       => $m('shoe_model_name'),
            'type'        => ($types && !is_wp_error($types)) ? $types[0]->name : '',
            'activities'  => $acts,
            'price_min'   => $pmin,
            'price_max'   => $pmax ?: $pmin,
            'price'       => $pmin ?: $pmax,
            'rating'      => (float) $m('shoe_rating'),
            'weight'      => (float) $m('shoe_weight'),
            'drop'        => (float) $m('shoe_heel_drop'),
            'stack'       => (float) $m('shoe_stack_height'),
            'cushioning'  => (string) $m('shoe_cushioning'),
            'cushion_lvl' => solequest_cushion_level($m('shoe_cushioning')),
            'support'     => (string) $m('shoe_support'),
            'width'       => (string) $m('shoe_width'),
            'surfaces'    => array_values(array_filter((array) $m('shoe_surface'))),
            'experience'  => array_values(array_filter((array) $m('shoe_experience'))),
            'midsole'     => (string) $m('shoe_midsole'),
            'comfort'     => (float) $m('shoe_comfort_rating'),
            'performance' => (float) $m('shoe_performance_rating'),
            'value'       => (float) $m('shoe_value_rating'),
            'durability'  => (float) $m('shoe_durability'),
        );
    }
    foreach ($out as $id => $s) {
        $out[$id]['value_index'] = solequest_value_index($s);
    }
    set_transient('sq_shoes_dataset_v2', $out, 12 * HOUR_IN_SECONDS);
    return $memo = $out;
}

/** Bust the dataset cache whenever shoe data changes. */
function solequest_flush_shoes_dataset($post_id = 0) {
    if ($post_id && get_post_type($post_id) !== 'shoe') return;
    delete_transient('sq_shoes_dataset_v2');
}
add_action('save_post_shoe', 'solequest_flush_shoes_dataset');
add_action('deleted_post', 'solequest_flush_shoes_dataset');
add_action('updated_post_meta', function ($mid, $post_id) { solequest_flush_shoes_dataset($post_id); }, 10, 2);
add_action('added_post_meta', function ($mid, $post_id) { solequest_flush_shoes_dataset($post_id); }, 10, 2);
add_action('set_object_terms', function ($post_id) { solequest_flush_shoes_dataset($post_id); });

/**
 * Value index: rating points per ₹10k, softened so cheap-but-bad shoes don't win.
 * Returns 0–100.
 */
function solequest_value_index($s) {
    if (empty($s['rating']) || empty($s['price'])) return 0;
    $q = max(0, ($s['rating'] - 6) / 4);            // quality 0..1 for ratings 6..10
    $cost = log10(max(1500, $s['price']) / 1000);    // ~0.18 (₹1.5k) .. ~1.48 (₹30k)
    return (int) round(min(100, max(0, ($q / max(0.2, $cost)) * 55)));
}

/** Get one shoe's data row. */
function solequest_shoe($id = null) {
    $id = $id ?: get_the_ID();
    $d = solequest_shoes_dataset();
    return isset($d[$id]) ? $d[$id] : null;
}

/** Site-wide stats for the homepage band. */
function solequest_shoe_stats() {
    $d = solequest_shoes_dataset();
    if (!$d) return array('count' => 0, 'brands' => 0, 'avg_rating' => 0, 'min_price' => 0, 'lightest' => 0);
    $ratings = array_filter(wp_list_pluck($d, 'rating'));
    $prices  = array_filter(wp_list_pluck($d, 'price'));
    $weights = array_filter(wp_list_pluck($d, 'weight'));
    return array(
        'count'      => count($d),
        'brands'     => count(array_unique(array_filter(wp_list_pluck($d, 'brand')))),
        'avg_rating' => $ratings ? round(array_sum($ratings) / count($ratings), 1) : 0,
        'min_price'  => $prices ? min($prices) : 0,
        'lightest'   => $weights ? min($weights) : 0,
    );
}

/** Stats per activity term: count, avg price, top shoe. */
function solequest_activity_stats() {
    $res = array();
    foreach (solequest_shoes_dataset() as $s) {
        foreach ($s['activities'] as $slug => $name) {
            if (!isset($res[$slug])) $res[$slug] = array('name' => $name, 'count' => 0, 'prices' => array(), 'top' => null);
            $res[$slug]['count']++;
            if ($s['price']) $res[$slug]['prices'][] = $s['price'];
            if (!$res[$slug]['top'] || $s['rating'] > $res[$slug]['top']['rating']) $res[$slug]['top'] = $s;
        }
    }
    foreach ($res as $k => $r) {
        $res[$k]['avg_price'] = $r['prices'] ? array_sum($r['prices']) / count($r['prices']) : 0;
        $res[$k]['min_price'] = $r['prices'] ? min($r['prices']) : 0;
    }
    return $res;
}

/** Leaderboards. */
function solequest_leaderboards($n = 5) {
    $d = array_values(solequest_shoes_dataset());
    $sorter = function ($key, $dir) use ($d, $n) {
        $rows = array_values(array_filter($d, function ($s) use ($key) { return !empty($s[$key]); }));
        usort($rows, function ($a, $b) use ($key, $dir) { return $dir * ($a[$key] <=> $b[$key]); });
        return array_slice($rows, 0, $n);
    };
    return array(
        'top-rated'  => array('label' => 'Top Rated',      'metric' => 'rating',      'unit' => '/10', 'rows' => $sorter('rating', -1)),
        'best-value' => array('label' => 'Best Value',     'metric' => 'value_index', 'unit' => '',    'rows' => $sorter('value_index', -1)),
        'lightest'   => array('label' => 'Lightest',       'metric' => 'weight',      'unit' => 'g',   'rows' => $sorter('weight', 1)),
        'cushioned'  => array('label' => 'Most Cushioned', 'metric' => 'stack',       'unit' => 'mm',  'rows' => $sorter('stack', -1)),
    );
}

/**
 * Percentile (0–100) of $value for $field among $pool (defaults to whole dataset).
 * "What share of shoes have a LOWER value than this one."
 */
function solequest_percentile($field, $value, $pool = null) {
    $pool = $pool ?: solequest_shoes_dataset();
    $vals = array_values(array_filter(wp_list_pluck($pool, $field), function ($v) { return $v !== '' && $v !== null && $v > 0; }));
    if (count($vals) < 2 || !$value) return null;
    $below = count(array_filter($vals, function ($v) use ($value) { return $v < $value; }));
    $equal = count(array_filter($vals, function ($v) use ($value) { return $v == $value; }));
    return (int) round((($below + 0.5 * max(0, $equal - 1)) / (count($vals) - 1)) * 100);
}

/** Pool of shoes sharing at least one activity with $shoe (falls back to all). */
function solequest_peer_pool($shoe) {
    $all = solequest_shoes_dataset();
    if (empty($shoe['activities'])) return $all;
    $keys = array_keys($shoe['activities']);
    $pool = array_filter($all, function ($s) use ($keys) { return (bool) array_intersect($keys, array_keys($s['activities'])); });
    return count($pool) >= 4 ? $pool : $all;
}

/**
 * Nearest-neighbour similar shoes on normalised specs.
 * Returns [ ['shoe'=>row, 'match'=>0-100], ... ]
 */
function solequest_similar_shoes($id, $n = 3) {
    $all = solequest_shoes_dataset();
    if (!isset($all[$id])) return array();
    $me = $all[$id];
    $ranges = array();
    foreach (array('weight', 'drop', 'stack', 'price', 'cushion_lvl', 'rating') as $f) {
        $v = array_filter(wp_list_pluck($all, $f));
        $ranges[$f] = $v ? max(1, max($v) - min($v)) : 1;
    }
    $w = array('weight' => 1.0, 'drop' => 0.7, 'stack' => 1.0, 'price' => 1.2, 'cushion_lvl' => 1.0, 'rating' => 0.5);
    $scored = array();
    foreach ($all as $oid => $s) {
        if ($oid == $id) continue;
        $dist = 0;
        foreach ($w as $f => $wt) {
            $dist += $wt * pow((($me[$f] ?: 0) - ($s[$f] ?: 0)) / $ranges[$f], 2);
        }
        $dist = sqrt($dist / array_sum($w));
        $shared = count(array_intersect(array_keys($me['activities']), array_keys($s['activities'])));
        $support_pen = (strtolower($me['support']) === strtolower($s['support'])) ? 0 : 0.12;
        $score = max(0, 1 - $dist - $support_pen) * 100 + ($shared ? 8 : -15);
        $scored[] = array('shoe' => $s, 'match' => (int) max(1, min(99, round($score))));
    }
    usort($scored, function ($a, $b) { return $b['match'] <=> $a['match']; });
    return array_slice($scored, 0, $n);
}

/**
 * Data-drawn shoe art (inline SVG). Midsole thickness = stack height,
 * slope = heel drop, carbon/plate line, spikes or lugs by type, brand colours.
 */
function solequest_shoe_art($shoe = null, $class = '') {
    if (!is_array($shoe)) $shoe = solequest_shoe($shoe);
    if (!$shoe) return '';
    static $n = 0; $n++;
    $uid = 'sq' . $n . '_' . $shoe['id'];

    list($c1, $c2) = solequest_brand_colors($shoe['brand']);
    $G = 196;
    $stack = $shoe['stack'] ?: 30;
    $drop  = $shoe['drop'] !== '' ? (float) $shoe['drop'] : 8;
    $Hh = 10 + max(0, $stack - 14) * 1.25;
    $Hf = max(7, $Hh - $drop * 1.25);
    $yh = $G - $Hh;
    $yf = $G - $Hf;
    $mid = ($yh + $yf) / 2;
    $type = strtolower($shoe['type']);
    $is_spike = strpos($type, 'spike') !== false;
    $is_trail = strpos($type, 'trail') !== false;
    $plated = (bool) preg_match('/carbon|plate|rods|speedboard/i', $shoe['midsole']);
    $f = function ($v) { return round($v, 1); };

    $upper = sprintf(
        'M44 %1$s C34 %2$s 40 %3$s 66 %4$s C88 %5$s 104 %6$s 128 %7$s C140 %7$s 150 %8$s 168 %9$s C205 %10$s 230 %11$s 262 %12$s C312 %13$s 352 %14$s 366 %15$s Q372 %16$s 360 %17$s Q200 %18$s 44 %1$s Z',
        $f($yh), $f($yh - 30), $f($yh - 62), $f($yh - 70), $f($yh - 74), $f($yh - 60), $f($yh - 58),
        $f($yh - 82), $f($yh - 86), $f($yh - 88), $f($yf - 62), $f($yf - 48), $f($yf - 36), $f($yf - 34),
        $f($yf - 16), $f($yf - 3), $f($yf + 1), $f($mid + 3)
    );
    $midsole = sprintf(
        'M42 %1$s Q200 %2$s 360 %3$s Q378 %4$s 374 %5$s Q368 %6$s 338 %7$s L72 %7$s Q40 %7$s 38 %8$s L38 %9$s Q38 %1$s 42 %1$s Z',
        $f($yh), $f($mid + 3), $f($yf + 1), $f($yf + 3), $f(min($G - 4, $yf + 12)), $f($G - 3), $G, $G - 12, $f($yh + 6)
    );
    $outsole = sprintf('M70 %1$s L338 %1$s Q366 %2$s 374 %3$s', $G - 1, $G - 4, $f(min($G - 4, $yf + 12)));

    // Laces along the lace line
    $laces = '';
    for ($i = 0; $i < 4; $i++) {
        $x = 176 + $i * 21;
        $t = ($x - 168) / 94;
        $y = ($yh - 86) + $t * (($yf - 48) - ($yh - 86));
        $laces .= sprintf('<path d="M%s %s l14 7" />', $f($x - 4), $f($y + 3));
    }

    $extras = '';
    if ($plated) {
        $extras .= sprintf('<path d="M70 %s Q210 %s 352 %s" stroke="#c8ff00" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".9"/>',
            $f($yh + $Hh * 0.55), $f($mid + $Hf * 0.35), $f($yf + $Hf * 0.3));
    }
    if ($is_spike) {
        for ($i = 0; $i < 6; $i++) {
            $x = 240 + $i * 21;
            $extras .= sprintf('<path d="M%s %s l5 9 l5 -9z" fill="#d9d9d4"/>', $x, $G);
        }
    }
    if ($is_trail) {
        for ($i = 0; $i < 13; $i++) {
            $x = 74 + $i * 22;
            $extras .= sprintf('<rect x="%s" y="%s" width="12" height="6" rx="1.5" fill="#1c1c1f"/>', $x, $G - 1);
        }
    }
    $sculpt = sprintf('<path d="M60 %s Q210 %s 350 %s" stroke="rgba(0,0,0,.12)" stroke-width="2" fill="none"/>',
        $f($yh + $Hh * 0.35), $f($mid + $Hf * 0.1), $f($yf + $Hf * 0.15));

    ob_start(); ?>
<svg class="shoe-art <?php echo esc_attr($class); ?>" viewBox="0 0 420 230" role="img" aria-label="<?php echo esc_attr(sprintf('%s profile: %smm stack, %smm drop', $shoe['title'], $stack, $drop)); ?>" style="--brand:<?php echo esc_attr($c1); ?>">
  <defs>
    <linearGradient id="u<?php echo $uid; ?>" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="<?php echo esc_attr($c1); ?>"/>
      <stop offset="1" stop-color="<?php echo esc_attr($c1); ?>" stop-opacity=".72"/>
    </linearGradient>
    <linearGradient id="m<?php echo $uid; ?>" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#f6f6f1"/>
      <stop offset="1" stop-color="#cfcfc8"/>
    </linearGradient>
    <radialGradient id="s<?php echo $uid; ?>" cx=".5" cy=".5" r=".5">
      <stop offset="0" stop-color="#000" stop-opacity=".55"/>
      <stop offset="1" stop-color="#000" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="212" cy="<?php echo $G + 12; ?>" rx="190" ry="14" fill="url(#s<?php echo $uid; ?>)"/>
  <g class="shoe-art__body">
    <path d="<?php echo $upper; ?>" fill="url(#u<?php echo $uid; ?>)"/>
    <path d="M96 <?php echo $f($yh - 24); ?> C150 <?php echo $f($yh - 38); ?> 222 <?php echo $f($yf - 34); ?> 304 <?php echo $f($yf - 22); ?>" stroke="<?php echo esc_attr($c2); ?>" stroke-width="7" stroke-linecap="round" fill="none" opacity=".9"/>
    <path d="M46 <?php echo $f($yh - 8); ?> C42 <?php echo $f($yh - 34); ?> 46 <?php echo $f($yh - 56); ?> 62 <?php echo $f($yh - 64); ?>" stroke="rgba(0,0,0,.25)" stroke-width="10" fill="none" stroke-linecap="round"/>
    <path d="M150 <?php echo $f($yh - 76); ?> C190 <?php echo $f($yh - 84); ?> 222 <?php echo $f($yf - 64); ?> 262 <?php echo $f($yf - 44); ?>" stroke="rgba(0,0,0,.18)" stroke-width="16" fill="none" stroke-linecap="round"/>
    <g stroke="rgba(255,255,255,.85)" stroke-width="3" stroke-linecap="round" fill="none"><?php echo $laces; ?></g>
    <path d="<?php echo $midsole; ?>" fill="url(#m<?php echo $uid; ?>)"/>
    <?php echo $sculpt . $extras; ?>
    <path d="<?php echo $outsole; ?>" stroke="#1c1c1f" stroke-width="5" fill="none" stroke-linecap="round"/>
  </g>
</svg>
<?php
    return trim(ob_get_clean());
}

/** Small helper: format ₹ */
function solequest_inr($n) {
    return $n ? '₹' . number_format((float) $n) : '';
}

/**
 * Show every shoe on shoe archives so the client-side filters work over the full set.
 */
function solequest_shoe_archive_query($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if ($q->is_post_type_archive('shoe') || $q->is_tax(array('activity', 'brand', 'shoe_category'))) {
        $q->set('posts_per_page', 100);
    }
}
add_action('pre_get_posts', 'solequest_shoe_archive_query');
