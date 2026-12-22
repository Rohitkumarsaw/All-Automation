<?php
/**
 * ResellerClub HTTP/REST API Helper
 * Supports: Availability, Customer Creation, Registration, Transfer, Renewal
 * Includes IP-auth-ready cURL requests, error handling & transaction logging.
 */
class ResellerClubAPI
{
    private array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? require __DIR__ . '/../config/resellerclub_config.php';
    }

    public function isConfigured(): bool
    {
        return !empty($this->config['auth_userid']) && !empty($this->config['api_key']);
    }

    public function getEnv(): string
    {
        return $this->config['env'];
    }

    private function log(string $endpoint, string $method, array $params, $response, ?string $error = null, int $httpCode = 0): void
    {
        $safeParams = $params;
        if (isset($safeParams['api-key'])) {
            $safeParams['api-key'] = '***MASKED***';
        }
        $entry = [
            'time'      => date('Y-m-d H:i:s'),
            'env'       => $this->config['env'],
            'method'    => $method,
            'endpoint'  => $endpoint,
            'http_code' => $httpCode,
            'params'    => $safeParams,
            'error'     => $error,
            'response'  => $response,
        ];
        $dir = dirname($this->config['log_file']);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $this->config['log_file'],
            json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }

    /**
     * Core cURL request handler
     */
    public function request(string $method, string $endpoint, array $params = []): array
    {
        if (!$this->isConfigured()) {
            $this->log($endpoint, $method, $params, null, 'API credentials not configured', 0);
            return [
                'ok'    => false,
                'error' => 'ResellerClub API credentials are not configured yet.',
                'code'  => 'NOT_CONFIGURED',
            ];
        }

        $params['auth-userid'] = $this->config['auth_userid'];
        $params['api-key']     = $this->config['api_key'];

        $url = rtrim($this->config['base_url'], '/') . '/' . ltrim($endpoint, '/');
        $ch = curl_init();

        $query = http_build_query($params);
        // Support repeated keys for arrays (e.g., tlds=com&tlds=in)
        $query = preg_replace('/%5B\d+%5D=/', '=', $query);

        if (strtoupper($method) === 'GET') {
            $url .= '?' . $query;
        } else {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
        }

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->config['timeout'],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);

        $raw = curl_exec($ch);
        $curlErr = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlErr) {
            $this->log($endpoint, $method, $params, null, $curlErr, $httpCode);
            return ['ok' => false, 'error' => $curlErr, 'code' => 'CURL_ERROR'];
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->log($endpoint, $method, $params, $raw, 'Invalid JSON response', $httpCode);
            return ['ok' => false, 'error' => 'Invalid JSON from ResellerClub', 'raw' => $raw, 'http_code' => $httpCode];
        }

        if ($httpCode >= 400 || (isset($decoded['status']) && strtolower($decoded['status']) === 'error')) {
            $msg = $decoded['message'] ?? $decoded['error'] ?? ('HTTP ' . $httpCode);
            $this->log($endpoint, $method, $params, $decoded, $msg, $httpCode);
            return ['ok' => false, 'error' => $msg, 'data' => $decoded, 'http_code' => $httpCode];
        }

        $this->log($endpoint, $method, $params, $decoded, null, $httpCode);
        return ['ok' => true, 'data' => $decoded, 'http_code' => $httpCode];
    }

    /** 1. Check domain availability */
    public function checkAvailability(string $domainName, array $tlds = ['com', 'in', 'net']): array
    {
        return $this->request('GET', 'domains/available.json', [
            'domain-name' => $domainName,
            'tlds'        => $tlds,
        ]);
    }

    /** 2. Create a Customer account in ResellerClub */
    public function createCustomer(array $c): array
    {
        return $this->request('POST', 'customers/signup.json', [
            'username'       => $c['email'],
            'passwd'         => $c['password'] ?? bin2hex(random_bytes(8)) . 'A1!',
            'name'           => $c['name'],
            'company'        => $c['company'] ?? 'N/A',
            'address-line-1' => $c['address'],
            'city'           => $c['city'],
            'state'          => $c['state'],
            'country'        => $c['country'] ?? 'IN',
            'zipcode'        => $c['zipcode'],
            'phone-cc'       => $c['phone_cc'] ?? '91',
            'phone'          => $c['phone'],
            'lang-pref'      => 'en',
        ]);
    }

    /** 3. Register a domain */
    public function registerDomain(string $domain, int $years, int $customerId, int $contactId, array $ns = []): array
    {
        return $this->request('POST', 'domains/register.json', [
            'domain-name'        => $domain,
            'years'              => $years,
            'ns'                 => !empty($ns) ? $ns : $this->config['default_ns'],
            'customer-id'        => $customerId,
            'reg-contact-id'     => $contactId,
            'admin-contact-id'   => $contactId,
            'tech-contact-id'    => $contactId,
            'billing-contact-id' => $contactId,
            'invoice-option'     => 'NoInvoice',
            'protect-privacy'    => 'true',
        ]);
    }

    /** 4. Transfer a domain */
    public function transferDomain(string $domain, string $authCode, int $customerId, int $contactId): array
    {
        return $this->request('POST', 'domains/transfer.json', [
            'domain-name'        => $domain,
            'auth-code'          => $authCode,
            'customer-id'        => $customerId,
            'reg-contact-id'     => $contactId,
            'admin-contact-id'   => $contactId,
            'tech-contact-id'    => $contactId,
            'billing-contact-id' => $contactId,
            'invoice-option'     => 'NoInvoice',
        ]);
    }

    /** 5. Renew a domain */
    public function renewDomain(int $orderId, int $years, int $expDateEpoch): array
    {
        return $this->request('POST', 'domains/renew.json', [
            'order-id'       => $orderId,
            'years'          => $years,
            'exp-date'       => $expDateEpoch,
            'invoice-option' => 'NoInvoice',
        ]);
    }
}
