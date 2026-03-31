<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Content_Generator {
    private $settings;
    private $ai;

    public function __construct($settings, $ai) {
        $this->settings = $settings;
        $this->ai       = $ai;
    }

    public function register() {
        add_action('wp_ajax_aiyas_generate_event', [$this, 'generate_event']);
        add_action('wp_ajax_aiyas_generate_blog', [$this, 'generate_blog']);
    }

    public function generate_event() {
        if (! current_user_can('edit_posts')) {
            wp_send_json_error(['message' => __('Unauthorized', 'ai-yoga-automation-suite')], 403);
        }

        check_ajax_referer('aiyas_admin_nonce', 'nonce');

        $payload = [
            'event_name' => sanitize_text_field((string) $_POST['event_name']),
            'duration'   => sanitize_text_field((string) $_POST['duration']),
            'location'   => sanitize_text_field((string) $_POST['location']),
            'price'      => sanitize_text_field((string) $_POST['price']),
            'language'   => $this->settings->get('language', 'English') === 'hi' ? 'Hindi' : 'English',
        ];

        $content = $this->ai->generate_event_page($payload);
        if (is_wp_error($content)) {
            wp_send_json_error(['message' => $content->get_error_message()], 500);
        }

        $post_id = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'draft',
            'post_title'   => wp_strip_all_tags($payload['event_name']),
            'post_content' => wp_kses_post($content),
        ]);

        if (is_wp_error($post_id)) {
            wp_send_json_error(['message' => __('Unable to create draft.', 'ai-yoga-automation-suite')], 500);
        }

        wp_send_json_success([
            'post_id'   => $post_id,
            'edit_link' => get_edit_post_link($post_id, 'raw'),
        ]);
    }

    public function generate_blog() {
        if (! current_user_can('edit_posts')) {
            wp_send_json_error(['message' => __('Unauthorized', 'ai-yoga-automation-suite')], 403);
        }

        check_ajax_referer('aiyas_admin_nonce', 'nonce');

        $keyword = sanitize_text_field((string) $_POST['keyword']);
        if (! $keyword) {
            wp_send_json_error(['message' => __('Keyword is required.', 'ai-yoga-automation-suite')], 422);
        }

        $language = $this->settings->get('language', 'en') === 'hi' ? 'Hindi' : 'English';
        $content  = $this->ai->generate_blog($keyword, $language);

        if (is_wp_error($content)) {
            wp_send_json_error(['message' => $content->get_error_message()], 500);
        }

        $post_id = wp_insert_post([
            'post_type'    => 'post',
            'post_status'  => 'draft',
            'post_title'   => $keyword,
            'post_content' => wp_kses_post($content),
        ]);

        if (is_wp_error($post_id)) {
            wp_send_json_error(['message' => __('Unable to create draft post.', 'ai-yoga-automation-suite')], 500);
        }

        wp_send_json_success([
            'post_id'   => $post_id,
            'edit_link' => get_edit_post_link($post_id, 'raw'),
        ]);
    }
}
