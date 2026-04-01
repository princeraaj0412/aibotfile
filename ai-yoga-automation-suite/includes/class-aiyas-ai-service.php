<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_AI_Service {
    /** @var AIYAS_Settings */
    private $settings;

    public function __construct($settings) {
        $this->settings = $settings;
    }

    public function chat_completion($messages, $temperature = 0.6) {
        $api_key = $this->settings->get('openai_api_key');
        if (empty($api_key)) {
            return new WP_Error('missing_api_key', __('OpenAI API key is missing.', 'ai-yoga-automation-suite'));
        }

        $model = $this->settings->get('openai_model', 'gpt-4.1-mini');
        $body  = [
            'model'       => $model,
            'messages'    => $messages,
            'temperature' => $temperature,
        ];

        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ],
            'body'    => wp_json_encode($body),
            'timeout' => 35,
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $status = wp_remote_retrieve_response_code($response);
        $raw    = wp_remote_retrieve_body($response);
        $data   = json_decode($raw, true);

        if ($status >= 300 || empty($data['choices'][0]['message']['content'])) {
            return new WP_Error('openai_error', __('Unable to generate AI response.', 'ai-yoga-automation-suite'), ['status' => $status, 'body' => $raw]);
        }

        return $data['choices'][0]['message']['content'];
    }

    public function generate_event_page($payload) {
        $prompt = "Generate a complete SEO-friendly yoga event page in {$payload['language']} language. Include:\n" .
            "1) SEO title\n2) Meta description\n3) Engaging introduction\n4) Day-wise schedule for {$payload['duration']} days\n5) Benefits\n6) Call-to-action\n\n" .
            "Event: {$payload['event_name']}\nLocation: {$payload['location']}\nPrice: {$payload['price']}\n" .
            "Return in valid HTML with heading tags.";

        return $this->chat_completion([
            ['role' => 'system', 'content' => 'You are an expert yoga retreat copywriter and SEO strategist.'],
            ['role' => 'user', 'content' => $prompt],
        ], 0.7);
    }

    public function generate_blog($keyword, $language = 'English') {
        $prompt = "Write an SEO blog post of at least 1500 words in {$language} about: {$keyword}. " .
            "Return: SEO title, meta description, and full article using H1/H2/H3 headings in HTML.";

        return $this->chat_completion([
            ['role' => 'system', 'content' => 'You are a senior yoga content strategist and SEO writer.'],
            ['role' => 'user', 'content' => $prompt],
        ], 0.75);
    }

    public function generate_meta($title, $excerpt = '') {
        $prompt = "Generate concise SEO meta title and description for a yoga page.\nTitle: {$title}\nExcerpt: {$excerpt}\n" .
            "Respond in JSON with keys meta_title and meta_description.";

        $response = $this->chat_completion([
            ['role' => 'system', 'content' => 'You are an SEO assistant. Respond in strict JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ], 0.4);

        if (is_wp_error($response)) {
            return $response;
        }

        $json = json_decode($response, true);
        if (! is_array($json) || empty($json['meta_title'])) {
            return [
                'meta_title'       => wp_strip_all_tags($title),
                'meta_description' => wp_trim_words(wp_strip_all_tags($excerpt), 24),
            ];
        }

        return [
            'meta_title'       => sanitize_text_field($json['meta_title']),
            'meta_description' => sanitize_text_field($json['meta_description'] ?? ''),
        ];
    }
}
