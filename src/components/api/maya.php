<?php

// require_once '../../../../vendor/autoload.php';
require_once '../../../vendor/autoload.php';

$client = new \GuzzleHttp\Client();

try {
    $response = $client->request('POST', 'https://pg-sandbox.paymaya.com/checkout/v1/checkouts', 
        [
            'body' => json_encode($requestData),
            'headers' => [
                'accept' => 'application/json',
                'authorization' => 'Basic cGstWjBPU3pMdkljT0kyVUl2RGhkVEdWVmZSU1NlaUdTdG5jZXF3VUU3bjBBaDpway1aME9Tekx2SWNPSTJVSXZEaGRUR1ZWZlJTU2VpR1N0bmNlcXdVRTduMEFo', // Replace with your actual authorization header
                'content-type' => 'application/json',
            ],
        ]
    );

    $responseData = json_decode($response->getBody(), true);

    if (isset($responseData['redirectUrl'])) {
        header('Location: ' . $responseData['redirectUrl']);
        exit;
    } else {
        echo 'Error: Unable to retrieve redirect URL';
    }
} catch (\GuzzleHttp\Exception\RequestException $e) {
    echo 'Error: ' . $e->getMessage();
}
