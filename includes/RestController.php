<?php

namespace Emre\LeadRouter;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;

final class RestController
{
    private LeadRepository $repository;
    private WebhookClient $webhook;

    public function __construct(LeadRepository $repository, WebhookClient $webhook)
    {
        $this->repository = $repository;
        $this->webhook = $webhook;
    }

    public function register(): void
    {
        register_rest_route('wpslr/v1', '/leads', [
            'methods' => 'POST',
            'callback' => [$this, 'store'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function store(WP_REST_Request $request)
    {
        $lead = [
            'name' => sanitize_text_field($request->get_param('name')),
            'email' => sanitize_email($request->get_param('email')),
            'phone' => sanitize_text_field($request->get_param('phone')),
            'source' => sanitize_key($request->get_param('source') ?: 'website'),
            'message' => sanitize_textarea_field($request->get_param('message')),
        ];

        if (! is_email($lead['email'])) {
            return new WP_Error('wpslr_invalid_email', __('A valid email address is required.', 'wp-smart-lead-router'), ['status' => 422]);
        }

        $id = $this->repository->insert($lead);

        if ($this->webhook->deliver($lead)) {
            $this->repository->markDelivered($id);
        }

        return new WP_REST_Response(['id' => $id, 'status' => 'received'], 201);
    }
}
