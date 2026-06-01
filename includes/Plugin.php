<?php

namespace Emre\LeadRouter;

final class Plugin
{
    private string $pluginFile;

    public function __construct(string $pluginFile)
    {
        $this->pluginFile = $pluginFile;
    }

    public function boot(): void
    {
        add_action('admin_menu', [$this, 'registerSettings']);
        add_action('admin_init', [$this, 'registerSettingFields']);
        add_action('rest_api_init', [$this, 'registerRoutes']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function registerSettings(): void
    {
        (new SettingsPage())->registerMenu();
    }

    public function registerSettingFields(): void
    {
        (new SettingsPage())->registerSettings();
    }

    public function registerRoutes(): void
    {
        $repository = new LeadRepository();
        $webhook = new WebhookClient();
        (new RestController($repository, $webhook))->register();
    }

    public function enqueueAssets(string $hook): void
    {
        if ($hook !== 'settings_page_wp-smart-lead-router') {
            return;
        }

        wp_enqueue_style('wpslr-admin', plugin_dir_url($this->pluginFile) . 'assets/admin.css', [], '1.0.0');
    }
}
