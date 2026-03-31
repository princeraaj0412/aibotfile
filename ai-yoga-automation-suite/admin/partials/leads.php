<div class="aiyas-card">
    <h2><?php esc_html_e('Lead Management', 'ai-yoga-automation-suite'); ?></h2>
    <p><?php esc_html_e('Track leads from chatbot and forms.', 'ai-yoga-automation-suite'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="aiyas_export_leads_csv" />
        <?php wp_nonce_field('aiyas_export_leads'); ?>
        <button class="button button-primary" type="submit"><?php esc_html_e('Export CSV', 'ai-yoga-automation-suite'); ?></button>
    </form>

    <table class="widefat striped">
        <thead>
        <tr>
            <th>ID</th><th><?php esc_html_e('Name', 'ai-yoga-automation-suite'); ?></th><th><?php esc_html_e('Email', 'ai-yoga-automation-suite'); ?></th>
            <th><?php esc_html_e('Phone', 'ai-yoga-automation-suite'); ?></th><th><?php esc_html_e('Source', 'ai-yoga-automation-suite'); ?></th>
            <th><?php esc_html_e('Status', 'ai-yoga-automation-suite'); ?></th><th><?php esc_html_e('Created', 'ai-yoga-automation-suite'); ?></th><th><?php esc_html_e('Action', 'ai-yoga-automation-suite'); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($leads as $lead) : ?>
            <tr>
                <td><?php echo esc_html($lead['id']); ?></td>
                <td><?php echo esc_html($lead['name']); ?></td>
                <td><?php echo esc_html($lead['email']); ?></td>
                <td><?php echo esc_html($lead['phone']); ?></td>
                <td><?php echo esc_html($lead['source']); ?></td>
                <td><span class="status status-<?php echo esc_attr($lead['status']); ?>"><?php echo esc_html(ucfirst($lead['status'])); ?></span></td>
                <td><?php echo esc_html($lead['created_at']); ?></td>
                <td>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="aiyas_update_lead_status" />
                        <input type="hidden" name="lead_id" value="<?php echo esc_attr($lead['id']); ?>" />
                        <?php wp_nonce_field('aiyas_update_lead_status'); ?>
                        <select name="status">
                            <option value="new" <?php selected($lead['status'], 'new'); ?>>New</option>
                            <option value="contacted" <?php selected($lead['status'], 'contacted'); ?>>Contacted</option>
                            <option value="converted" <?php selected($lead['status'], 'converted'); ?>>Converted</option>
                        </select>
                        <button class="button" type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
