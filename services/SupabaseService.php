<?php

class SupabaseService
{
    private string $restUrl;
    private string $apiKey;

    public function __construct(?string $restUrl = null, ?string $apiKey = null)
    {
        $this->restUrl = rtrim($restUrl ?? getenv('SUPABASE_REST_URL') ?: '', '/');
        $this->apiKey = $apiKey ?? getenv('SUPABASE_SERVICE_ROLE_KEY') ?: getenv('SUPABASE_ANON_KEY') ?: '';
    }

    public function isConfigured(): bool
    {
        return !empty($this->restUrl) && !empty($this->apiKey);
    }

    public function request(string $method, string $endpoint, array $queryParams = [], ?array $body = null): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $url = $this->restUrl . '/' . ltrim($endpoint, '/');
        if (!empty($queryParams)) {
            $url .= '?' . http_build_query($queryParams);
        }

        $ch = curl_init($url);
        $headers = [
            'Content-Type: application/json',
            'apikey: ' . $this->apiKey,
            'Authorization: Bearer ' . $this->apiKey,
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($error) {
            error_log('Supabase request error: ' . $error);
            return null;
        }

        if ($status >= 400) {
            error_log('Supabase request HTTP ' . $status . ': ' . $response);
            return null;
        }

        return json_decode($response, true);
    }
}
