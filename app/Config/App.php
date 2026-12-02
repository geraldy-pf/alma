<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost/ALMA/';

    public array $allowedHostnames = [];

    public string $indexPage = '';

    public string $uriProtocol = 'REQUEST_URI';

    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    public string $defaultLocale = 'id';

    public bool $negotiateLocale = false;

    public array $supportedLocales = ['id', 'en'];

    public string $appTimezone = 'Asia/Jakarta';

    public string $charset = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    public array $proxyIPs = [];

    public bool $CSPEnabled = false;

    public function __construct()
    {
        parent::__construct();

        // Auto-detect Base URL dynamically for XAMPP subfolder, spark serve, or hosting domain (including InfinityFree / Cloudflare SSL)
        $configuredBaseUrl = env('app.baseURL');
        if (! is_cli() && empty($configuredBaseUrl) && isset($_SERVER['HTTP_HOST'])) {
            $isHttps = (! empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
                || (isset($_SERVER['HTTP_CF_VISITOR']) && str_contains(strtolower((string) $_SERVER['HTTP_CF_VISITOR']), 'https'))
                || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

            $scheme     = $isHttps ? 'https' : 'http';
            $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
            $basePath   = rtrim(dirname($scriptName), '/');
            $requestUri = $_SERVER['REQUEST_URI'] ?? '';

            if ($basePath === '.' || $basePath === '/') {
                $basePath = '';
            } elseif (str_ends_with($basePath, '/public') && ! str_starts_with($requestUri, $basePath)) {
                $basePath = substr($basePath, 0, -7);
            }

            $this->baseURL = $scheme . '://' . $_SERVER['HTTP_HOST'] . ($basePath !== '' ? $basePath . '/' : '/');
        }
    }
}
