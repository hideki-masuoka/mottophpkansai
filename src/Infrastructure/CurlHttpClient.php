<?php

declare(strict_types=1);

namespace App\Infrastructure;

final class CurlHttpClient implements HttpClientInterface
{
    public function get(string $url, int $timeoutSeconds = 5): ?array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return null;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => $timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => min(3, $timeoutSeconds),
        ]);

        $body = curl_exec($ch);
        if (!is_string($body)) {
            error_log(sprintf('[CurlHttpClient] curl_exec failed: %s', curl_error($ch)));
            return null;
        }

        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

        return [
            'status' => $status,
            'body' => $body,
            'contentType' => is_string($contentType) && $contentType !== '' ? $contentType : null,
        ];
    }
}
