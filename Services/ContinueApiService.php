<?php

namespace AsusOrder\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class ContinueApiService
{
    private string $url =
        'https://xml-hub.continue.de/automaticRequest.php';

    public function send(string $xml): string
    {
        $client = new Client();

        try {

            $response = $client->post($this->url, [

                'form_params' => [

                    'i' => 'Default',

                    'organisation' => 'apigmbh',

                    'input' => $xml,

                    'user' => getenv('CONTINUE_USER'),

                    'password' => getenv('CONTINUE_PASSWORD'),

                    'debug' => 1
                ]
            ]);

            return (string)$response->getBody();

        } catch (GuzzleException $e) {

            return $e->getMessage();
        }
    }
}
