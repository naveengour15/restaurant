<?php

use Firebase\JWT\JWT;

if (!function_exists('getFirebaseAccessToken')) {

    function getFirebaseAccessToken()
    {
        $credentialsPath = storage_path('app/firebase.json');

        if (!file_exists($credentialsPath)) {
            dd("❌ firebase.json file not found");
        }

        $credentials = json_decode(file_get_contents($credentialsPath), true);

        if (!$credentials) {
            dd("❌ Invalid firebase.json");
        }

        $now = time();

        $payload = [
            "iss" => $credentials['client_email'],
            "sub" => $credentials['client_email'],
            "aud" => "https://oauth2.googleapis.com/token",
            "iat" => $now,
            "exp" => $now + 3600,
            "scope" => "https://www.googleapis.com/auth/firebase.messaging"
        ];

        $jwt = JWT::encode($payload, $credentials['private_key'], 'RS256');

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://oauth2.googleapis.com/token");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // 🔥 SSL FIX (IMPORTANT)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwt
        ]));

        $response = curl_exec($ch);

        // 🔥 CURL ERROR CHECK
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            dd("❌ CURL ERROR:", $error);
        }

        curl_close($ch);

        $data = json_decode($response, true);

        // 🔥 FIREBASE ERROR CHECK
        if (!isset($data['access_token'])) {
            dd("❌ Firebase Auth Error:", $data);
        }

        return $data['access_token'];
    }
}

if (!function_exists('sendFirebaseNotification')) {

    function sendFirebaseNotification($token, $title, $body)
    {
        $accessToken = getFirebaseAccessToken();

        $credentials = json_decode(file_get_contents(storage_path('app/firebase.json')), true);
        $projectId = $credentials['project_id'];

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $postData = [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => $title,
                    "body" => $body
                ]
            ]
        ];

        $headers = [
            "Authorization: Bearer " . $accessToken,
            "Content-Type: application/json"
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // 🔥 SSL FIX
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

        $response = curl_exec($ch);

        // 🔥 ERROR CHECK
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            dd("❌ CURL ERROR:", $error);
        }

        curl_close($ch);

        return $response;
    }
}