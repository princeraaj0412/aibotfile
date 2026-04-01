<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Automation {
    /** @var AIYAS_Settings */
    private $settings;

    public function __construct($settings) {
        $this->settings = $settings;
    }

    public function register() {
        add_action('aiyas_lead_captured', [$this, 'send_notifications'], 10, 2);
        add_action('aiyas_followup_event', [$this, 'send_followup'], 10, 1);
    }

    public function send_notifications($lead, $context = []) {
        $this->send_whatsapp($lead, $context);
        $this->send_email($lead);
        $this->send_google_sheets($lead, $context);

        if ($this->settings->get('followup_enabled')) {
            $delay = max(1, absint($this->settings->get('followup_delay_minutes', 1440)));
            wp_schedule_single_event(time() + ($delay * MINUTE_IN_SECONDS), 'aiyas_followup_event', [$lead]);
        }
    }

    private function replace_vars($template, $lead, $context = []) {
        $course = isset($context['course']) ? $context['course'] : __('Yoga Program', 'ai-yoga-automation-suite');
        return strtr($template, [
            '{{name}}'   => $lead['name'] ?? '',
            '{{course}}' => $course,
        ]);
    }

    private function send_whatsapp($lead, $context = []) {
        if (! $this->settings->get('module_whatsapp')) {
            return;
        }

        $provider = $this->settings->get('whatsapp_provider', 'webhook');
        $template = $this->settings->get('whatsapp_template');
        $message  = $this->replace_vars($template, $lead, $context);

        if ($provider === 'webhook') {
            $url = $this->settings->get('whatsapp_webhook');
            if (! $url) {
                return;
            }

            wp_remote_post($url, [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => wp_json_encode(['phone' => $lead['phone'], 'message' => $message, 'lead' => $lead]),
                'timeout' => 20,
            ]);
            return;
        }

        if ($provider === 'twilio') {
            $sid   = $this->settings->get('twilio_sid');
            $token = $this->settings->get('twilio_token');
            $from  = $this->settings->get('twilio_from');
            if (! $sid || ! $token || ! $from || empty($lead['phone'])) {
                return;
            }

            wp_remote_post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'headers' => ['Authorization' => 'Basic ' . base64_encode($sid . ':' . $token)],
                'body'    => [
                    'From' => 'whatsapp:' . $from,
                    'To'   => 'whatsapp:' . $lead['phone'],
                    'Body' => $message,
                ],
                'timeout' => 20,
            ]);
        }
    }

    private function send_email($lead) {
        if (empty($lead['email'])) {
            return;
        }

        $subject = __('Thanks for contacting our yoga team', 'ai-yoga-automation-suite');
        $body    = sprintf(
            __('Hi %1$s,\n\nThank you for your interest. Our team will contact you shortly.\n\nWarm regards,\nYoga Team', 'ai-yoga-automation-suite'),
            $lead['name']
        );

        wp_mail($lead['email'], $subject, $body);
    }

    private function send_google_sheets($lead, $context = []) {
        $url = $this->settings->get('google_sheets_webhook');
        if (! $url) {
            return;
        }

        wp_remote_post($url, [
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => wp_json_encode(['lead' => $lead, 'context' => $context]),
            'timeout' => 20,
        ]);
    }

    public function send_followup($lead) {
        $template = $this->settings->get('followup_template');
        $message  = $this->replace_vars($template, $lead);

        if ($this->settings->get('whatsapp_provider') === 'webhook') {
            $url = $this->settings->get('whatsapp_webhook');
            if ($url) {
                wp_remote_post($url, [
                    'headers' => ['Content-Type' => 'application/json'],
                    'body'    => wp_json_encode(['phone' => $lead['phone'], 'message' => $message, 'type' => 'followup']),
                    'timeout' => 20,
                ]);
            }
        }
    }
}
