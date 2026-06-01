<?php

namespace Emre\LeadRouter;

final class LeadRepository
{
    public function insert(array $lead): int
    {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'smart_leads',
            [
                'email' => $lead['email'],
                'name' => $lead['name'],
                'source' => $lead['source'],
                'payload' => wp_json_encode($lead),
                'status' => 'received',
                'created_at' => current_time('mysql'),
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s']
        );

        return (int) $wpdb->insert_id;
    }

    public function markDelivered(int $id): void
    {
        global $wpdb;

        $wpdb->update(
            $wpdb->prefix . 'smart_leads',
            ['status' => 'delivered'],
            ['id' => $id],
            ['%s'],
            ['%d']
        );
    }
}
