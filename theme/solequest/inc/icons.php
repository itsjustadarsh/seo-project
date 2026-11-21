<?php
/**
 * Inline SVG icons for activities.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_activity_icon($slug) {
    $p = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
    $icons = array(
        'gym'           => '<svg viewBox="0 0 24 24" ' . $p . '><path d="M6 7v10M18 7v10M3 10v4M21 10v4M6 12h12"/></svg>',
        'marathon'      => '<svg viewBox="0 0 24 24" ' . $p . '><path d="M4 21V4M4 4h11l-2 4 2 4H4"/><path d="M14 21c0-3 6-3 6-7"/></svg>',
        'sprint'        => '<svg viewBox="0 0 24 24" ' . $p . '><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>',
        'daily-running' => '<svg viewBox="0 0 24 24" ' . $p . '><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',
        'training'      => '<svg viewBox="0 0 24 24" ' . $p . '><path d="M4 4l16 16M20 4L4 20"/><circle cx="12" cy="12" r="3"/></svg>',
    );
    return isset($icons[$slug]) ? $icons[$slug] : '<svg viewBox="0 0 24 24" ' . $p . '><path d="M3 16c3 0 4-1 6-4s3-6 5-6c1.5 0 2 1.5 2 3 0 2 2 3 4 3.5V16H3z"/></svg>';
}
