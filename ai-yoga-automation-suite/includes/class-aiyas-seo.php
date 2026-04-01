<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_SEO {
    private $settings;
    private $ai;

    public function __construct($settings, $ai) {
        $this->settings = $settings;
        $this->ai       = $ai;
    }

    public function register() {
        add_action('save_post', [$this, 'generate_seo_meta'], 20, 3);
        add_action('wp_head', [$this, 'output_meta_tags'], 3);
        add_action('wp_head', [$this, 'output_schema'], 4);
        add_filter('wp_insert_post_data', [$this, 'clean_slug'], 10, 2);
    }

    public function clean_slug($data, $postarr) {
        if (! empty($data['post_title']) && empty($postarr['post_name'])) {
            $data['post_name'] = sanitize_title($data['post_title']);
        }
        return $data;
    }

    public function generate_seo_meta($post_id, $post, $update) {
        if (! $this->settings->get('module_seo') || wp_is_post_revision($post_id) || defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! in_array($post->post_type, ['post', 'page'], true)) {
            return;
        }

        if (get_post_meta($post_id, '_aiyas_meta_title', true) && $update) {
            return;
        }

        $meta = $this->ai->generate_meta($post->post_title, $post->post_excerpt ?: $post->post_content);
        if (is_wp_error($meta)) {
            return;
        }

        update_post_meta($post_id, '_aiyas_meta_title', sanitize_text_field($meta['meta_title']));
        update_post_meta($post_id, '_aiyas_meta_description', sanitize_text_field($meta['meta_description']));
    }

    public function output_meta_tags() {
        if (! is_singular()) {
            return;
        }

        global $post;
        $meta_title = get_post_meta($post->ID, '_aiyas_meta_title', true);
        $meta_desc  = get_post_meta($post->ID, '_aiyas_meta_description', true);

        if ($meta_title) {
            echo '<meta name="title" content="' . esc_attr($meta_title) . '" />' . "\n";
        }

        if ($meta_desc) {
            echo '<meta name="description" content="' . esc_attr($meta_desc) . '" />' . "\n";
        }
    }

    public function output_schema() {
        if (! is_singular()) {
            return;
        }

        global $post;
        $type = $post->post_type === 'page' ? 'Event' : 'Course';

        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => $type,
            'name'        => get_the_title($post),
            'description' => wp_strip_all_tags(get_the_excerpt($post) ?: wp_trim_words($post->post_content, 40)),
            'url'         => get_permalink($post),
        ];

        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }
}
