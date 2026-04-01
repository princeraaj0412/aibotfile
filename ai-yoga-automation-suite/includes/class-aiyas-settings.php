<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Settings {
    const OPTION_KEY = 'aiyas_settings';

    public function register() {
        add_action('admin_init', [$this, 'register_settings']);
    }

    public static function set_defaults() {
        $defaults = [
            'openai_api_key'          => '',
            'openai_model'            => 'gpt-4.1-mini',
            'chatbot_prompt'          => 'You are a helpful yoga studio assistant. Answer clearly and collect lead details naturally.',
            'language'                => 'en',
            'whatsapp_provider'       => 'webhook',
            'whatsapp_webhook'        => '',
            'twilio_sid'              => '',
            'twilio_token'            => '',
            'twilio_from'             => '',
            'whatsapp_template'       => 'Hi {{name}}, thanks for contacting us about {{course}}. Our team will reach you shortly.',
            'google_sheets_webhook'   => '',
            'module_chatbot'          => 1,
            'module_leads'            => 1,
            'module_whatsapp'         => 1,
            'module_event_generator'  => 1,
            'module_blog_generator'   => 1,
            'module_seo'              => 1,
            'followup_enabled'        => 0,
            'followup_template'       => 'Hi {{name}}, following up regarding {{course}}. Reply here to reserve your seat.',
            'followup_delay_minutes'  => 1440,
        ];

        $existing = get_option(self::OPTION_KEY, []);
        update_option(self::OPTION_KEY, wp_parse_args($existing, $defaults));
    }

    public function register_settings() {
        register_setting(self::OPTION_KEY, self::OPTION_KEY, [
            'type'              => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'default'           => [],
        ]);
    }

    public function get($key, $default = '') {
        $settings = get_option(self::OPTION_KEY, []);
        return isset($settings[$key]) ? $settings[$key] : $default;
    }

    public function all() {
        return get_option(self::OPTION_KEY, []);
    }

    public function sanitize($input) {
        $sanitized = [];
        $text_keys = ['openai_api_key', 'openai_model', 'language', 'whatsapp_provider', 'twilio_sid', 'twilio_token', 'twilio_from'];
        foreach ($text_keys as $key) {
            $sanitized[$key] = isset($input[$key]) ? sanitize_text_field($input[$key]) : '';
        }

        $url_keys = ['whatsapp_webhook', 'google_sheets_webhook'];
        foreach ($url_keys as $key) {
            $sanitized[$key] = isset($input[$key]) ? esc_url_raw($input[$key]) : '';
        }

        $textarea_keys = ['chatbot_prompt', 'whatsapp_template', 'followup_template'];
        foreach ($textarea_keys as $key) {
            $sanitized[$key] = isset($input[$key]) ? sanitize_textarea_field($input[$key]) : '';
        }

        $int_keys = ['followup_delay_minutes'];
        foreach ($int_keys as $key) {
            $sanitized[$key] = isset($input[$key]) ? absint($input[$key]) : 0;
        }

        $toggle_keys = ['module_chatbot', 'module_leads', 'module_whatsapp', 'module_event_generator', 'module_blog_generator', 'module_seo', 'followup_enabled'];
        foreach ($toggle_keys as $key) {
            $sanitized[$key] = isset($input[$key]) ? 1 : 0;
        }

        return $sanitized;
    }
}
