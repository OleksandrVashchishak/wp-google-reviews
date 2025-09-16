<?php

/**
 * Plugin Name: AX Events
 * Version: 1.0.0
 * Description: AX Events
 * Author: Alex Vashch
 * Requires at least: 4.0
 * Tested up to: 4.0
 *
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once 'includes/class-ax_google_review.php';
require_once 'includes/lib/cpt/class-ax_google_review_cpt.php';
require_once 'includes/lib/metaboxes/class-ax_google_review_metabox.php';

function ax_google_review()
{
    $instance = ax_google_review::instance(__FILE__, '1.0.0');
    return $instance;
}

ax_google_review();

register_activation_hook(__FILE__, 'on_activation_set_cron');
register_deactivation_hook(__FILE__,  'on_deactivation_remove_cron');