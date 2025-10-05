<?php

namespace Otomaties\Wefact;

class Client
{
    public function __construct(private string $apiKey, private string $baseUri = 'https://api.mijnwefact.nl/v2')
    {
        //
    }

    public function baseUri(): string
    {
        return rtrim($this->baseUri, '/').'/';
    }

    public function send(Request $request): \Psr\Http\Message\ResponseInterface
    {
        $client = new \GuzzleHttp\Client;

        $body = array_merge([
            'api_key' => $this->apiKey,
            'controller' => $request->controller(),
            'action' => $request->action(),
        ], $request->parameters());

        return $client->post($this->baseUri(), [
            'form_params' => $body,
        ]);
    }
}
