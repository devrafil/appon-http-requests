<?php
// composer require guzzlehttp/guzzle
require __DIR__.'/vendor/autoload.php';

$response = (new GuzzleHttp\Client(['http_errors' => false]))->post('https://appon.az/api/http-requests', [
    'headers' => ['Authorization' => 'Bearer '.getenv('API_KEY')],
    'json' => [
        'url' => 'https://example.com/api/items',
        'method' => 'GET',
        'country' => 'US',
    ],
    'timeout' => 40,
]);

$result = json_decode((string) $response->getBody(), true);

echo $result['data']['status'], PHP_EOL;
echo $result['data']['body'], PHP_EOL;
