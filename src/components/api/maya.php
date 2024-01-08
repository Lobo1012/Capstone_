<?php

// require_once '../../../../vendor/autoload.php';
require_once '../../../vendor/autoload.php';

$client = new \GuzzleHttp\Client();

// Please chance the data base on our customer system data provided //
$response = $client->request('POST', 'https://pg-sandbox.paymaya.com/checkout/v1/checkouts', 
[
    'body' => 
        '{"totalAmount":
        {"currency":"PHP","value":"1000","details":
        {"discount":"100.00","serviceCharge":"0.00","shippingFee":"200.00","tax":"120.00","subtotal":"780.00"}},
        "buyer":{"firstName":"Francis","lastName":"Gonzales","contact":
        {"phone":"+639180000123","email":"maya.juan@mail.com"},
        "shippingAddress":{"firstName":"Maya","lastName":"Juan","phone":"+639180000123","email":"maya.juan@mail.com","shippingType":"SD","line1":"6F Launchpad","line2":"Reliance Street","city":"Mandaluyong City","state":"Metro Manila","zipCode":"1552","countryCode":"PH"},
        "billingAddress":{"line1":"6F Launchpad","line2":"Reliance Street","city":"Mandaluyong City","state":"Metro Manila","zipCode":"1552","countryCode":"PH"}},
        "items":[{"name":"Canvas Slip Ons","code":"CVG-096732","description":"Shoes","quantity":"1","amount":{"value":"1000.00"},
        "totalAmount":{"value":"1000.00"}}],
        "redirectUrl":{"success":"https://www.merchantsite.com/success?id=5fc10b93-bdbd-4f31-b31d-4575a3785009",
        "failure":"https://www.mechantsite.com/failure?id=5fc10b93-bdbd-4f31-b31d-4575a3785009",
        "cancel":"https://www.merchantsite.com/cancel?id=5fc10b93-bdbd-4f31-b31d-4575a3785009"},
        "requestReferenceNumber":"5fc10b93-bdbd-4f31-b31d-4575a3785009"}',
    'headers' => [
        'accept' => 'application/json',
        'authorization' => 'Basic cGstWjBPU3pMdkljT0kyVUl2RGhkVEdWVmZSU1NlaUdTdG5jZXF3VUU3bjBBaDpway1aME9Tekx2SWNPSTJVSXZEaGRUR1ZWZlJTU2VpR1N0bmNlcXdVRTduMEFo',
        'content-type' => 'application/json',
    ],
]);

echo $response->getBody();