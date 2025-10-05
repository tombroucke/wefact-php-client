<?php

use Otomaties\Wefact\Client;
use Otomaties\Wefact\Request;

test('list debtors', function () {
    $client = new Client(
        apiKey: $_ENV['WEFACT_API_KEY'],
    );

    $request = new Request(
        controller: 'debtor',
        action: 'list',
    );

    $response = $client->send($request);
    $data = json_decode((string) $response->getBody(), true);

    expect($response->getStatusCode())->toBe(200);
    expect($data['status'])->toBe('success');
    expect($data['debtors'])->not->toBeEmpty();
});

test('list debtors with filters', function () {
    $client = new Client(
        apiKey: $_ENV['WEFACT_API_KEY'],
    );

    $request = new Request(
        controller: 'debtor',
        action: 'list',
        parameters: [
            'modified' => [
                'from' => '2024-01-01 00:00:00',
                'to' => '2024-12-31 23:59:59',
            ],
        ]
    );

    $response = $client->send($request);
    $data = json_decode((string) $response->getBody(), true);
    expect($response->getStatusCode())->toBe(200);
    expect($data['status'])->toBe('success');
    expect($data)->not->toHaveKey('debtors');
});

test('show debtor', function () {
    $client = new Client(
        apiKey: $_ENV['WEFACT_API_KEY'],
    );

    $request = new Request(
        controller: 'debtor',
        action: 'show',
        parameters: ['DebtorCode' => 'DB10000'],
    );

    $response = $client->send($request);
    $data = json_decode((string) $response->getBody(), true);

    expect($response->getStatusCode())->toBe(200);
    expect($data['status'])->toBe('success');
    expect($data['debtor'])->toBeArray();
    expect($data['debtor'])->toHaveKey('DebtorCode');
});

test('error handling', function () {
    $client = new Client(
        apiKey: $_ENV['WEFACT_API_KEY'],
    );

    $request = new Request(
        controller: 'debtor',
        action: 'show',
        parameters: ['DebtorCode' => 'DB654987'],
    );

    $response = $client->send($request);
    $data = json_decode($response->getBody(), true);
    if ($data['status'] !== 'success') {
        throw new \Exception('API Error: '.$data['errors'][0]);
    }
})->throws(Exception::class);
