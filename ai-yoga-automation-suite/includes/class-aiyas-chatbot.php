<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Chatbot {
    private $settings;
    private $ai;
    private $leads;

    public function __construct($settings, $ai, $leads) {
        $this->settings = $settings;
        $this->ai       = $ai;
        $this->leads    = $leads;
    }

    public function register() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_widget']);
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function enqueue_assets() {
        if (! $this->settings->get('module_chatbot')) {
            return;
        }

        wp_enqueue_style('aiyas-chatbot', AIYAS_PLUGIN_URL . 'public/assets/css/chatbot.css', [], AIYAS_VERSION);
        wp_enqueue_script('aiyas-chatbot', AIYAS_PLUGIN_URL . 'public/assets/js/chatbot.js', ['jquery'], AIYAS_VERSION, true);

        wp_localize_script('aiyas-chatbot', 'AIYAS_CHATBOT', [
            'restUrl' => esc_url_raw(rest_url('aiyas/v1/chat')),
            'leadUrl' => esc_url_raw(rest_url('aiyas/v1/lead')),
            'nonce'   => wp_create_nonce('wp_rest'),
            'lang'    => $this->settings->get('language', 'en'),
        ]);
    }

    public function render_widget() {
        if (! $this->settings->get('module_chatbot')) {
            return;
        }
        ?>
        <div id="aiyas-chatbot" class="aiyas-chatbot">
            <button class="aiyas-chatbot__toggle" type="button" aria-label="Open chat">💬</button>
            <div class="aiyas-chatbot__panel" hidden>
                <div class="aiyas-chatbot__header"><?php esc_html_e('AI Yoga Assistant', 'ai-yoga-automation-suite'); ?></div>
                <div class="aiyas-chatbot__messages" id="aiyas-chat-messages"></div>
                <form id="aiyas-chat-form" class="aiyas-chatbot__form">
                    <input type="text" name="message" placeholder="Ask about courses, fees, schedule..." required />
                    <button type="submit"><?php esc_html_e('Send', 'ai-yoga-automation-suite'); ?></button>
                </form>
                <form id="aiyas-lead-form" class="aiyas-chatbot__lead-form">
                    <input type="text" name="name" placeholder="Name" required />
                    <input type="email" name="email" placeholder="Email" required />
                    <input type="tel" name="phone" placeholder="Phone" required />
                    <button type="submit"><?php esc_html_e('Share details', 'ai-yoga-automation-suite'); ?></button>
                </form>
            </div>
        </div>
        <?php
    }

    public function register_routes() {
        register_rest_route('aiyas/v1', '/chat', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_chat'],
            'permission_callback' => '__return_true',
        ]);

        register_rest_route('aiyas/v1', '/lead', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_lead'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function handle_chat(WP_REST_Request $request) {
        $message = sanitize_text_field((string) $request->get_param('message'));
        if (empty($message)) {
            return new WP_REST_Response([
                'success' => false,
                'error'   => __('Message is required.', 'ai-yoga-automation-suite'),
            ], 400);
        }

        $prompt = $this->settings->get('chatbot_prompt');
        $result = $this->ai->chat_completion([
            ['role' => 'system', 'content' => $prompt],
            ['role' => 'user', 'content' => $message],
        ]);

        if (is_wp_error($result)) {
            return new WP_REST_Response([
                'success' => false,
                'error'   => $result->get_error_message(),
            ], 500);
        }

        return new WP_REST_Response([
            'success' => true,
            'reply'   => wp_kses_post($result),
        ], 200);
    }

    public function handle_lead(WP_REST_Request $request) {
        $lead = [
            'name'    => sanitize_text_field((string) $request->get_param('name')),
            'email'   => sanitize_email((string) $request->get_param('email')),
            'phone'   => sanitize_text_field((string) $request->get_param('phone')),
            'message' => sanitize_textarea_field((string) $request->get_param('message')),
            'source'  => 'chatbot',
            'status'  => 'new',
        ];

        if (empty($lead['name']) || empty($lead['email'])) {
            return new WP_REST_Response([
                'success' => false,
                'error'   => __('Name and email are required.', 'ai-yoga-automation-suite'),
            ], 400);
        }

        if (! is_email($lead['email'])) {
            return new WP_REST_Response([
                'success' => false,
                'error'   => __('Please enter a valid email.', 'ai-yoga-automation-suite'),
            ], 400);
        }

        $lead_id = $this->leads->insert_lead($lead);
        if (! $lead_id) {
            return new WP_REST_Response([
                'success' => false,
                'error'   => __('Unable to store lead details. Please try again.', 'ai-yoga-automation-suite'),
            ], 500);
        }

        do_action('aiyas_lead_captured', $lead, ['course' => sanitize_text_field((string) $request->get_param('course'))]);

        return new WP_REST_Response([
            'success' => true,
            'message' => __('Thanks! Your details were saved.', 'ai-yoga-automation-suite'),
        ], 200);
    }
}
