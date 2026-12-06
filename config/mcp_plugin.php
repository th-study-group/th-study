<?php

$appName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) env('APP_NAME', 'TH-Study'));
$appUrl = rtrim((string) env('APP_URL', 'http://localhost'), '/');

return [
    'name' => env('MCP_PLUGIN_NAME', 'app-6a1c1dd908a4819184b43b373c0ccbb8'),
    'version' => env('MCP_PLUGIN_VERSION', '3.0.0'),
    'display_name' => env('MCP_PLUGIN_DISPLAY_NAME', '티에이치스터디'),
    'description' => env('MCP_PLUGIN_DESCRIPTION', '티에이치스터디 콘텐츠 조회 서비스'),
    'category' => 'Productivity',
    'developer' => env('MCP_PLUGIN_DEVELOPER', '티에이치스터디'),
    'developer_email' => env('MCP_PLUGIN_DEVELOPER_EMAIL', env('MAIL_FROM_ADDRESS', 'support@th-study.com')),

    'mcp_url' => $appUrl . '/api/mcp',
    'website_url' => $appUrl,
    'support_url' => $appUrl . '/#contact',
    'privacy_url' => $appUrl . '/privacy-policy',
    'terms_url' => $appUrl . '/terms-of-service',

    'icon_directory' => 'images',
    'icon' => 'favicon/th_favicon_and_512.png',
    'default_icon' => 'favicon/th_favicon_and_256.png',
    'review_directory' => resource_path('openai_plugin/review'),
    'resource_uri' => 'ui://' . strtolower($appName) . '/info',
    'domain_verification_token' => env('OPENAI_APPS_CHALLENGE_TOKEN'),

    'oauth' => [
        'client_mode' => 'provided',
        'client_id' => env('OAUTH_CLIENT_ID', 'thstudy-chatgpt'),
        'authorization_url' => $appUrl . '/mcp/oauth/authorize',
        'token_url' => $appUrl . '/api/mcp/oauth/token',
        'token_endpoint_auth_method' => 'client_secret_post',
    ],
];
