<div class="aiyas-card">
    <h2><?php esc_html_e('WhatsApp Automation', 'ai-yoga-automation-suite'); ?></h2>
    <form method="post" action="options.php">
        <?php settings_fields(AIYAS_Settings::OPTION_KEY); ?>
        <table class="form-table">
            <tr><th>Provider</th><td>
                <select name="aiyas_settings[whatsapp_provider]">
                    <option value="webhook" <?php selected($settings['whatsapp_provider'] ?? 'webhook', 'webhook'); ?>>Webhook</option>
                    <option value="twilio" <?php selected($settings['whatsapp_provider'] ?? 'webhook', 'twilio'); ?>>Twilio</option>
                </select>
            </td></tr>
            <tr><th>Webhook URL</th><td><input type="url" class="regular-text" name="aiyas_settings[whatsapp_webhook]" value="<?php echo esc_attr($settings['whatsapp_webhook'] ?? ''); ?>"/></td></tr>
            <tr><th>Twilio SID</th><td><input type="text" class="regular-text" name="aiyas_settings[twilio_sid]" value="<?php echo esc_attr($settings['twilio_sid'] ?? ''); ?>"/></td></tr>
            <tr><th>Twilio Token</th><td><input type="password" class="regular-text" name="aiyas_settings[twilio_token]" value="<?php echo esc_attr($settings['twilio_token'] ?? ''); ?>"/></td></tr>
            <tr><th>Twilio WhatsApp From</th><td><input type="text" class="regular-text" name="aiyas_settings[twilio_from]" value="<?php echo esc_attr($settings['twilio_from'] ?? ''); ?>" placeholder="+14155238886"/></td></tr>
            <tr><th>Welcome Template</th><td><textarea class="large-text" rows="4" name="aiyas_settings[whatsapp_template]"><?php echo esc_textarea($settings['whatsapp_template'] ?? ''); ?></textarea><p>{{name}}, {{course}}</p></td></tr>
            <tr><th>Follow-up Enabled</th><td><label><input type="checkbox" name="aiyas_settings[followup_enabled]" <?php checked(! empty($settings['followup_enabled'])); ?>/> Yes</label></td></tr>
            <tr><th>Follow-up Delay (minutes)</th><td><input type="number" name="aiyas_settings[followup_delay_minutes]" value="<?php echo esc_attr($settings['followup_delay_minutes'] ?? 1440); ?>"/></td></tr>
            <tr><th>Follow-up Template</th><td><textarea class="large-text" rows="3" name="aiyas_settings[followup_template]"><?php echo esc_textarea($settings['followup_template'] ?? ''); ?></textarea></td></tr>
        </table>
        <?php submit_button(__('Save Automation', 'ai-yoga-automation-suite')); ?>
    </form>
</div>
