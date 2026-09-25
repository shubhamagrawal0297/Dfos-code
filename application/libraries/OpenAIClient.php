<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OpenAIClient
{
    private $apiKey;
    private $timeoutSeconds = 120;

    public function __construct($config = null)
    {
        $this->apiKey = function_exists('dag_ai_env')
            ? trim((string) dag_ai_env('OPENAI_API_KEY'))
            : trim((string) env('OPENAI_API_KEY'));
        if ($this->apiKey === '') {
            $CI =& get_instance();
            $this->apiKey = trim((string) $CI->config->item('openai_api_key'));
        }
        $timeout = 120;
        if (is_array($config) && isset($config['timeout'])) {
            $timeout = $config['timeout'];
        } else {
            $CI =& get_instance();
            $configured = $CI->config->item('openai_timeout_seconds');
            if ($configured !== null && $configured !== false) {
                $timeout = $configured;
            }
        }
        $this->timeoutSeconds = max(10, (int) $timeout);
    }

    public function json($method, $path, $body = null)
    {
        if ($this->apiKey === '') {
            throw new RuntimeException('Missing required environment variable: OPENAI_API_KEY');
        }

        $headers = ['Authorization: Bearer ' . $this->apiKey];
        $payload = null;
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $payload = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        }

        return $this->request($method, $path, $headers, $payload);
    }

    private function request($method, $path, array $headers, $body)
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
