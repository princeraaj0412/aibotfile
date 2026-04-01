<?php
/**
 * Plugin Name: AI Yoga Automation Suite
 * Description: AI-powered lead automation, chatbot, content generation, and SEO tools for yoga schools and retreats.
 * Version: 1.0.0
 * Author: AI Yoga Labs
 * Text Domain: ai-yoga-automation-suite
 */

if (! defined('ABSPATH')) {
    exit;
}

define('AIYAS_VERSION', '1.0.0');
define('AIYAS_PLUGIN_FILE', __FILE__);
define('AIYAS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AIYAS_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-core.php';

function aiyas_bootstrap() {
    $plugin = new AIYAS_Core();
    $plugin->run();
}

register_activation_hook(__FILE__, ['AIYAS_Core', 'activate']);
register_deactivation_hook(__FILE__, ['AIYAS_Core', 'deactivate']);

aiyas_bootstrap();
