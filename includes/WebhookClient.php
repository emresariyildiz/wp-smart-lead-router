<?php

namespace Emre\LeadRouter;

final class WebhookClient
{
    public function deliver(array $lead): bool
    {
        $settings = get_option(SettingsPage::OPTION, []);
        $url = $settings['webhook_url'] ?? '';

        if (! $url) {
            return false;
        }

        $body = wp_json_encode($lead);
        $secret = (string) ($settings['shared_secret'] ?? '');

        $response = wp_remote_post($url, [
            'timeout' => 8,
            'headers' => [
                'Content-Type' => 'application/json',
                'X-WP-Signature' => hash_hmac('sha256', $body, $secret),
            ],
            'body' => $body,
        ]);

        return ! is_wp_error($response) && wp_remote_retrieve_response_code($response) < 300;
    }
}
