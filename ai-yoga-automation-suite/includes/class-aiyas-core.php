<?php

if (! defined('ABSPATH')) {
    exit;
}

require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-db.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-settings.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-leads.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-ai-service.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-automation.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-chatbot.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-content-generator.php';
require_once AIYAS_PLUGIN_DIR . 'includes/class-aiyas-seo.php';
require_once AIYAS_PLUGIN_DIR . 'admin/class-aiyas-admin.php';

class AIYAS_Core {
    /** @var AIYAS_Settings */
    private $settings;

    /** @var AIYAS_AI_Service */
    private $ai_service;

    /** @var AIYAS_Leads */
    private $leads;

    /** @var AIYAS_Automation */
    private $automation;

    public function __construct() {
        $this->settings   = new AIYAS_Settings();
        $this->ai_service = new AIYAS_AI_Service($this->settings);
        $this->leads      = new AIYAS_Leads();
        $this->automation = new AIYAS_Automation($this->settings);
    }

    public function run() {
        $this->settings->register();
        $this->leads->register();
        $this->automation->register();

        (new AIYAS_Admin($this->settings, $this->leads, $this->ai_service))->register();
        (new AIYAS_Chatbot($this->settings, $this->ai_service, $this->leads))->register();
        (new AIYAS_Content_Generator($this->settings, $this->ai_service))->register();
        (new AIYAS_SEO($this->settings, $this->ai_service))->register();
    }

    public static function activate() {
        AIYAS_DB::create_tables();
        AIYAS_Settings::set_defaults();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }
}
