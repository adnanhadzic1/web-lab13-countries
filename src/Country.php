<?php
namespace App;

final class Country
{
    public static function summarize(array $raw): array
    {
        $countries = [];
        foreach ($raw as $item) {
            if (!is_array($item) || !isset($item['name']['common'])) {
                continue;
            }
            $countries[] = [
                'name' => $item['name']['common'],
                'capital' => $item['capital'][0] ?? 'Unknown',
                'population' => $item['population'] ?? null,
                'region' => $item['region'] ?? 'Unknown',
                'flag' => $item['flag'] ?? '🌍',
            ];
        }
        return $countries;
    }
}
