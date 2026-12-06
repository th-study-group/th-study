<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

class McpPluginBuild extends Command
{
    protected $signature = 'mcp:plugin-build {--allow-http : Allow HTTP URLs for local validation only}';

    protected $description = 'Build the OpenAI MCP plugin ZIP package';

    public function handle(): int
    {
        $config = config('mcp_plugin');
        $errors = $this->validateConfig($config);
        $iconPath = $this->iconPath($config, $errors);
        $testCases = $this->testCases($config, $errors);

        if ($errors !== []) {
            foreach ($errors as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $name = $config['name'];
        $buildDir = storage_path('app/openai_plugin/' . $name);
        $zipPath = storage_path('app/openai_plugin/' . $name . '.zip');
        File::deleteDirectory($buildDir);
        File::ensureDirectoryExists($buildDir . '/.codex-plugin');
        File::ensureDirectoryExists($buildDir . '/assets');

        $iconFile = 'assets/logo.' . strtolower(pathinfo($iconPath, PATHINFO_EXTENSION));
        File::copy($iconPath, $buildDir . '/' . $iconFile);

        $files = [
            '.codex-plugin/plugin.json' => $this->pluginJson($config, $iconFile, $testCases),
            '.mcp.json' => $this->mcpJson($config),
        ];
        foreach ($files as $path => $data) {
            File::put($buildDir . '/' . $path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");
        }

        $zip = new ZipArchive();
        File::ensureDirectoryExists(dirname($zipPath));
        File::delete($zipPath);
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error('Unable to create ZIP: ' . $zipPath);
            return self::FAILURE;
        }
        foreach (array_merge(array_keys($files), [$iconFile]) as $file) {
            $zip->addFile($buildDir . '/' . $file, $file);
        }
        $zip->close();

        $this->info('Plugin: ' . $config['display_name'] . ' (' . $name . ' ' . $config['version'] . ')');
        $this->info('ZIP: ' . $zipPath);
        return self::SUCCESS;
    }

    private function validateConfig(array $config): array
    {
        $errors = [];
        foreach (['name', 'version', 'display_name', 'description', 'category', 'developer'] as $key) {
            if (trim((string) ($config[$key] ?? '')) === '') {
                $errors[] = $key . ' must not be empty.';
            }
        }
        foreach (['display_name' => 30, 'description' => 30, 'developer' => 80] as $key => $max) {
            if (mb_strlen((string) $config[$key]) > $max) {
                $errors[] = $key . ' must be ' . $max . ' characters or fewer.';
            }
        }
        $urls = ['mcp_url', 'website_url', 'support_url', 'privacy_url', 'terms_url', 'oauth.authorization_url', 'oauth.token_url'];
        foreach ($urls as $key) {
            $url = (string) data_get($config, $key, '');
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                $errors[] = $key . ' is not a valid URL: ' . $url;
            } elseif (parse_url($url, PHP_URL_SCHEME) !== 'https' && !$this->option('allow-http')) {
                $errors[] = $key . ' must use HTTPS. Use --allow-http only for local validation.';
            }
        }
        return $errors;
    }

    private function iconPath(array $config, array &$errors): ?string
    {
        $path = public_path($config['icon_directory'] . '/' . $config['icon']);
        if (!is_file($path)) {
            $path = public_path($config['icon_directory'] . '/' . $config['default_icon']);
        }
        if (!is_file($path)) {
            $errors[] = 'Icon file not found: ' . $path;
            return null;
        }
        $size = @getimagesize($path);
        if (!$size || $size[0] !== $size[1] || $size[0] < 48) {
            $errors[] = 'Icon must be square and at least 48px: ' . $path;
        }
        return $path;
    }

    private function testCases(array $config, array &$errors): ?array
    {
        $path = $config['review_directory'] . '/' . $config['name'] . '.json';
        if (!is_file($path)) {
            $path = $config['review_directory'] . '/th-study.json';
        }
        if (!is_file($path)) {
            $errors[] = 'Review test case file not found: ' . $config['review_directory'] . '/' . $config['name'] . '.json';
            return null;
        }
        $data = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', File::get($path)), true);
        foreach (['positive' => ['count' => 5, 'fields' => ['description', 'prompt', 'tools_triggered', 'expected_behavior']], 'negative' => ['count' => 3, 'fields' => ['description', 'prompt']]] as $type => $rule) {
            if (!is_array($data[$type] ?? null) || count($data[$type]) !== $rule['count']) {
                $errors[] = $type . ' review cases must contain exactly ' . $rule['count'] . ' items.';
                continue;
            }
            foreach ($data[$type] as $item) {
                foreach ($rule['fields'] as $field) {
                    if (trim((string) ($item[$field] ?? '')) === '') {
                        $errors[] = $type . ' review case is missing: ' . $field;
                    }
                }
            }
        }
        return $data;
    }

    private function pluginJson(array $config, string $iconFile, array $testCases): array
    {
        return ['name' => $config['name'], 'version' => $config['version'], 'description' => $config['description'], 'author' => ['name' => $config['developer'], 'email' => $config['developer_email']], 'homepage' => $config['website_url'], 'mcpServers' => './.mcp.json', 'interface' => ['displayName' => $config['display_name'], 'shortDescription' => $config['description'], 'longDescription' => $config['description'], 'developerName' => $config['developer'], 'category' => $config['category'], 'capabilities' => [], 'websiteURL' => $config['website_url'], 'supportURL' => $config['support_url'], 'privacyPolicyURL' => $config['privacy_url'], 'termsOfServiceURL' => $config['terms_url'], 'composerIcon' => './' . $iconFile, 'logo' => './' . $iconFile], 'extensions' => ['com.openai' => ['review' => ['test_cases' => $testCases]]]];
    }

    private function mcpJson(array $config): array
    {
        return ['mcpServers' => [$config['name'] => ['type' => 'http', 'url' => $config['mcp_url'], 'extensions' => ['com.openai' => ['auth' => ['type' => 'oauth', 'client' => ['mode' => 'provided', 'clientId' => $config['oauth']['client_id'], 'tokenEndpointAuthMethod' => $config['oauth']['token_endpoint_auth_method']], 'authorizationUrl' => $config['oauth']['authorization_url'], 'tokenUrl' => $config['oauth']['token_url']]]]]]];
    }
}
