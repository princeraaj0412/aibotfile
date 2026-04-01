<div class="aiyas-card">
    <h2><?php esc_html_e('AI & Module Settings', 'ai-yoga-automation-suite'); ?></h2>
    <form method="post" action="options.php">
        <?php settings_fields(AIYAS_Settings::OPTION_KEY); ?>
        <table class="form-table">
            <tr><th>OpenAI API Key</th><td><input type="password" name="aiyas_settings[openai_api_key]" value="<?php echo esc_attr($settings['openai_api_key'] ?? ''); ?>" class="regular-text"/></td></tr>
            <tr><th>OpenAI Model</th><td><input type="text" name="aiyas_settings[openai_model]" value="<?php echo esc_attr($settings['openai_model'] ?? 'gpt-4.1-mini'); ?>" class="regular-text"/></td></tr>
            <tr><th>Language</th><td>
                <select name="aiyas_settings[language]">
                    <option value="en" <?php selected($settings['language'] ?? 'en', 'en'); ?>>English</option>
                    <option value="hi" <?php selected($settings['language'] ?? 'en', 'hi'); ?>>Hindi</option>
                </select>
            </td></tr>
            <tr><th>Chatbot Prompt</th><td><textarea name="aiyas_settings[chatbot_prompt]" rows="5" class="large-text"><?php echo esc_textarea($settings['chatbot_prompt'] ?? ''); ?></textarea></td></tr>
            <tr><th>Google Sheets Webhook</th><td><input type="url" name="aiyas_settings[google_sheets_webhook]" value="<?php echo esc_attr($settings['google_sheets_webhook'] ?? ''); ?>" class="regular-text"/></td></tr>
            <tr><th>Enable Chatbot</th><td><label><input type="checkbox" name="aiyas_settings[module_chatbot]" <?php checked(! empty($settings['module_chatbot'])); ?> /> Yes</label></td></tr>
            <tr><th>Enable WhatsApp</th><td><label><input type="checkbox" name="aiyas_settings[module_whatsapp]" <?php checked(! empty($settings['module_whatsapp'])); ?> /> Yes</label></td></tr>
            <tr><th>Enable Event Generator</th><td><label><input type="checkbox" name="aiyas_settings[module_event_generator]" <?php checked(! empty($settings['module_event_generator'])); ?> /> Yes</label></td></tr>
            <tr><th>Enable Blog Generator</th><td><label><input type="checkbox" name="aiyas_settings[module_blog_generator]" <?php checked(! empty($settings['module_blog_generator'])); ?> /> Yes</label></td></tr>
            <tr><th>Enable SEO</th><td><label><input type="checkbox" name="aiyas_settings[module_seo]" <?php checked(! empty($settings['module_seo'])); ?> /> Yes</label></td></tr>
        </table>
        <?php submit_button(__('Save Settings', 'ai-yoga-automation-suite')); ?>
    </form>
</div>
