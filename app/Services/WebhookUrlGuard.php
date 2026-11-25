<?php

namespace App\Services;

use InvalidArgumentException;

class WebhookUrlGuard
{
    /**
     * Validate a webhook URL and pin one of its public addresses for delivery.
     *
     * @return array{host:string,port:int,ip:string,curl_resolve:string}
     */
    public function resolvePublicDestination(string $url): array
    {
        $parts = parse_url(trim($url));
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])) {
            throw new InvalidArgumentException('Webhook URL must be an HTTPS URL without embedded credentials.');
        }

        $host = strtolower(rtrim((string) $parts['host'], '.'));
        $port = (int) ($parts['port'] ?? 443);
        if ($host === '' || $port < 1 || $port > 65535) {
            throw new InvalidArgumentException('Webhook URL is invalid.');
        }

        // Only accept ordinary DNS hostnames. This excludes IP literals and
        // alternative numeric IP notations that URL parsers may normalize.
        if (! filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            || ! preg_match('/[a-z]/i', $host)) {
            throw new InvalidArgumentException('Webhook URL must use a public DNS hostname.');
        }

        $records = @dns_get_record($host, DNS_A | DNS_AAAA);
        $addresses = [];
        foreach (is_array($records) ? $records : [] as $record) {
            $address = $record['ip'] ?? $record['ipv6'] ?? null;
            if (is_string($address) && $address !== '') {
                $addresses[] = $address;
            }
        }

        if ($addresses === []) {
            throw new InvalidArgumentException('Webhook hostname does not resolve to a public address.');
        }

        foreach ($addresses as $address) {
            if (! filter_var(
                $address,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            )) {
                throw new InvalidArgumentException('Webhook hostname resolves to a non-public address.');
            }
        }

        $ip = $addresses[0];
        $curlAddress = str_contains($ip, ':') ? '['.$ip.']' : $ip;

        return [
            'host' => $host,
            'port' => $port,
            'ip' => $ip,
            'curl_resolve' => $host.':'.$port.':'.$curlAddress,
        ];
    }
}
