<?php

if (! defined('ABSPATH')) {
    exit;
}

class AIYAS_Leads {
    public function register() {
        add_action('admin_post_aiyas_export_leads_csv', [$this, 'export_csv']);
    }

    public function insert_lead($data) {
        global $wpdb;

        $table = AIYAS_DB::leads_table_name();
        $meta  = isset($data['meta']) ? wp_json_encode($data['meta']) : null;

        $inserted = $wpdb->insert(
            $table,
            [
                'name'       => sanitize_text_field($data['name'] ?? ''),
                'email'      => sanitize_email($data['email'] ?? ''),
                'phone'      => sanitize_text_field($data['phone'] ?? ''),
                'message'    => sanitize_textarea_field($data['message'] ?? ''),
                'source'     => sanitize_text_field($data['source'] ?? 'chatbot'),
                'status'     => sanitize_text_field($data['status'] ?? 'new'),
                'meta'       => $meta,
                'created_at' => current_time('mysql'),
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s']
        );

        return $inserted ? $wpdb->insert_id : 0;
    }

    public function update_status($id, $status) {
        global $wpdb;
        $allowed = ['new', 'contacted', 'converted'];
        if (! in_array($status, $allowed, true)) {
            return false;
        }

        return (bool) $wpdb->update(
            AIYAS_DB::leads_table_name(),
            ['status' => $status],
            ['id' => absint($id)],
            ['%s'],
            ['%d']
        );
    }

    public function get_leads($limit = 100, $offset = 0) {
        global $wpdb;
        $table = AIYAS_DB::leads_table_name();
        $sql   = $wpdb->prepare("SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d OFFSET %d", absint($limit), absint($offset));
        return $wpdb->get_results($sql, ARRAY_A);
    }

    public function export_csv() {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized', 'ai-yoga-automation-suite'));
        }

        check_admin_referer('aiyas_export_leads');

        $leads = $this->get_leads(10000, 0);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="aiyas-leads-' . gmdate('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Message', 'Source', 'Status', 'Created At']);

        foreach ($leads as $lead) {
            fputcsv($output, [
                $lead['id'],
                $lead['name'],
                $lead['email'],
                $lead['phone'],
                $lead['message'],
                $lead['source'],
                $lead['status'],
                $lead['created_at'],
            ]);
        }

        fclose($output);
        exit;
    }
}
