<?php

use Illuminate\Support\Facades\Http;

function getFirebaseAccessToken()
{
    $credentials = json_decode(file_get_contents(storage_path('app/firebase.json')), true);

    $now = time();

    $payload = [
        "iss" => $credentials['client_email'],
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud" => "https://oauth2.googleapis.com/token",
        "iat" => $now,
        "exp" => $now + 3600
    ];

    $jwt = \Firebase\JWT\JWT::encode($payload, $credentials['private_key'], 'RS256');

    $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt,
    ]);

    return $response->json()['access_token'];
}