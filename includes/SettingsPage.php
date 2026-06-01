<?php

namespace Emre\LeadRouter;

final class SettingsPage
{
    public const OPTION = 'wpslr_settings';

    public function registerMenu(): void
    {
        add_options_page(
            __('Lead Router', 'wp-smart-lead-router'),
            __('Lead Router', 'wp-smart-lead-router'),
            'manage_options',
            'wp-smart-lead-router',
            [$this, 'render']
        );
    }

    public function registerSettings(): void
    {
        register_setting('wpslr', self::OPTION, [$this, 'sanitize']);
    }

    public function sanitize(array $settings): array
    {
        return [
            'webhook_url' => esc_url_raw($settings['webhook_url'] ?? ''),
            'shared_secret' => sanitize_text_field($settings['shared_secret'] ?? ''),
            'routing_mode' => sanitize_key($settings['routing_mode'] ?? 'all'),
        ];
    }

    public function render(): void
    {
        $settings = get_option(self::OPTION, []);
        ?>
        <div class="wrap wpslr">
            <h1><?php esc_html_e('Lead Router Settings', 'wp-smart-lead-router'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields('wpslr'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="webhook_url"><?php esc_html_e('Webhook URL', 'wp-smart-lead-router'); ?></label></th>
                        <td><input class="regular-text" id="webhook_url" name="<?php echo esc_attr(self::OPTION); ?>[webhook_url]" value="<?php echo esc_attr($settings['webhook_url'] ?? ''); ?>" type="url"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="shared_secret"><?php esc_html_e('Shared Secret', 'wp-smart-lead-router'); ?></label></th>
                        <td><input class="regular-text" id="shared_secret" name="<?php echo esc_attr(self::OPTION); ?>[shared_secret]" value="<?php echo esc_attr($settings['shared_secret'] ?? ''); ?>" type="text"></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
