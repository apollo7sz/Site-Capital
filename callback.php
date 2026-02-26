<?php
session_start();

$client_id     = '1188569775438299277';
$client_secret = 'TLqd24zHhtXJoZfJXdU4hu2uF4cIK54D';
$redirect_uri  = 'http://localhost/loja/callback.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    $ch = curl_init('https://discord.com/api/oauth2/token');
    curl_setopt_array($ch, [
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => http_build_query([
            'client_id'     => $client_id,
            'client_secret' => $client_secret,
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => $redirect_uri,
            'scope'         => 'identify'
        ]),
        CURLOPT_RETURNTRANSFER => true,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['access_token'])) {
        $ch = curl_init('https://discord.com/api/users/@me');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $data['access_token']],
            CURLOPT_RETURNTRANSFER => true,
        ]);
        $user = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (isset($user['id'])) {
            $_SESSION['discord_user'] = $user;
            header('Location: http://localhost/loja/loja.php');
            exit;
        }
    }
}

header('Location: http://localhost/loja/loja.php?error=login_failed');
exit;
?>