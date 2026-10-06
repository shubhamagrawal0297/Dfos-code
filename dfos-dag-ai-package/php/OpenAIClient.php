<?php
declare(strict_types=1);

final class OpenAIClient
{
    public function __construct(
        private readonly string $apiKey,
        private readonly int $timeoutSeconds = 120
    ) {}

    public function json(string $method, string $path, ?array $body = null): array
    {
        $headers = ['Authorization: Bearer ' . $this->apiKey];
        $payload = null;
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $payload = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        }

        return $this->request($method, $path, $headers, $payload);
    }

    public function uploadFile(string $absolutePath): array
    {
        if (!is_file($absolutePath)) {
            throw new RuntimeException("File does not exist: {$absolutePath}");
        }
        if (!is_readable($absolutePath)) {
            throw new RuntimeException("File is not readable: {$absolutePath}");
        }

        $body = [
            'purpose' => 'assistants',
            'file' => curl_file_create($absolutePath, mime_content_type($absolutePath) ?: 'application/octet-stream', basename($absolutePath)),
        ];

        return $this->request(
            'POST',
            '/v1/files',
            ['Authorization: Bearer ' . $this->apiKey],
            $body
        );
    }

    private function request(string $method, string $path, array $headers, array|string|null $body): array
    {
        $ch = curl_init('https://api.openai.com' . $path);
        if ($ch === false) {
            throw new RuntimeException('Could not initialize cURL.');
        }

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException('OpenAI request failed: ' . $curlError);
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException("OpenAI returned non-JSON data (HTTP {$status}).");
        }
        if ($status < 200 || $status >= 300) {
            $message = $decoded['error']['message'] ?? 'Unknown OpenAI API error';
            throw new RuntimeException("OpenAI API error (HTTP {$status}): {$message}");
        }

        return $decoded;
    }
}

