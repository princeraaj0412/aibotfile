<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Admin {
    private $settings;
    private $leads;
    private $ai;

    public function __construct($settings, $leads, $ai) {
        $this->settings = $settings;
        $this->leads    = $leads;
        $this->ai       = $ai;
    }

    public function register() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
        add_action('admin_post_aiyas_update_lead_status', [$this, 'update_lead_status']);
    }

    public function menu() {
        add_menu_page(
            __('AI Yoga Suite', 'ai-yoga-automation-suite'),
            __('AI Yoga Suite', 'ai-yoga-automation-suite'),
            'manage_options',
            'aiyas-dashboard',
            [$this, 'render_dashboard'],
            'dashicons-admin-generic',
            58
        );
    }

    public function assets($hook) {
        if ($hook !== 'toplevel_page_aiyas-dashboard') {
            return;
        }

        wp_enqueue_style('aiyas-admin', AIYAS_PLUGIN_URL . 'admin/assets/css/admin.css', [], AIYAS_VERSION);
        wp_enqueue_script('aiyas-admin', AIYAS_PLUGIN_URL . 'admin/assets/js/admin.js', ['jquery'], AIYAS_VERSION, true);

        wp_localize_script('aiyas-admin', 'AIYAS_ADMIN', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('aiyas_admin_nonce'),
        ]);
    }

    public function update_lead_status() {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized', 'ai-yoga-automation-suite'));
        }

        check_admin_referer('aiyas_update_lead_status');

        $id     = absint($_POST['lead_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? 'new');
        $this->leads->update_status($id, $status);

        wp_safe_redirect(admin_url('admin.php?page=aiyas-dashboard&tab=leads'));
        exit;
    }

    public function render_dashboard() {
        $tab      = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'leads';
        $leads    = $this->leads->get_leads();
        $settings = $this->settings->all();
        ?>
        <div class="wrap aiyas-admin-wrap">
            <h1><?php esc_html_e('AI Yoga Automation Suite', 'ai-yoga-automation-suite'); ?></h1>
            <nav class="nav-tab-wrapper">
                <a href="<?php echo esc_url(admin_url('admin.php?page=aiyas-dashboard&tab=leads')); ?>" class="nav-tab <?php echo $tab === 'leads' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e('Leads', 'ai-yoga-automation-suite'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=aiyas-dashboard&tab=settings')); ?>" class="nav-tab <?php echo $tab === 'settings' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e('AI Settings', 'ai-yoga-automation-suite'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=aiyas-dashboard&tab=automation')); ?>" class="nav-tab <?php echo $tab === 'automation' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e('Automation', 'ai-yoga-automation-suite'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=aiyas-dashboard&tab=content')); ?>" class="nav-tab <?php echo $tab === 'content' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e('Content Generator', 'ai-yoga-automation-suite'); ?></a>
            </nav>

            <?php if ($tab === 'leads') : ?>
                <?php include AIYAS_PLUGIN_DIR . 'admin/partials/leads.php'; ?>
            <?php elseif ($tab === 'settings') : ?>
                <?php include AIYAS_PLUGIN_DIR . 'admin/partials/settings.php'; ?>
            <?php elseif ($tab === 'automation') : ?>
                <?php include AIYAS_PLUGIN_DIR . 'admin/partials/automation.php'; ?>
            <?php elseif ($tab === 'content') : ?>
                <?php include AIYAS_PLUGIN_DIR . 'admin/partials/content.php'; ?>
            <?php endif; ?>
        </div>
        <?php
    }
}
