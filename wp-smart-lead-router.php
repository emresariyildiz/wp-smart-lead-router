<?php
/**
 * Plugin Name: WP Smart Lead Router
 * Description: Captures WordPress leads and routes qualified submissions to CRM webhooks.
 * Plugin URI: https://www.yellowstardesign.com/
 * Version: 1.0.0
 * Author: Emre Sariyildiz
 * Author URI: https://www.yellowstardesign.com/
 * License: MIT
 * Text Domain: wp-smart-lead-router
 */

if (! defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/includes/Plugin.php';
require_once __DIR__ . '/includes/Installer.php';
require_once __DIR__ . '/includes/LeadRepository.php';
require_once __DIR__ . '/includes/SettingsPage.php';
require_once __DIR__ . '/includes/WebhookClient.php';
require_once __DIR__ . '/includes/RestController.php';

register_activation_hook(__FILE__, [Emre\LeadRouter\Installer::class, 'activate']);

add_action('plugins_loaded', static function (): void {
    (new Emre\LeadRouter\Plugin(__FILE__))->boot();
});
