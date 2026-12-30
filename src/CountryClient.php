<?php
namespace App;

use RuntimeException;

final class CountryClient
{
    public function search(string $name): array
    {
        $url = 'https://restcountries.com/v3.1/name/' . rawurlencode($name)
            . '?fields=name,capital,population,region,flag';
        $context = stream_context_create(['http' => [
            'timeout' => 10,
            'ignore_errors' => true,
            'follow_location' => 0,
            'header' => "Accept: application/json\r\n",
        ]]);
        $body = @file_get_contents($url, false, $context);
        $status = $http_response_header[0] ?? '';
        if (preg_match('/^HTTP\/\S+ 404\b/', $status)) {
            return [];
        }
        if ($body === false || !preg_match('/^HTTP\/\S+ 200\b/', $status)) {
            throw new RuntimeException('Country data is temporarily unavailable.');
        }
        $data = json_decode($body, true);
        if (!is_array($data) || !array_is_list($data)) {
            throw new RuntimeException('Invalid response from the country API.');
        }
        return $data;
    }
}
