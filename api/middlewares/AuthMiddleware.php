<?php

require_once __DIR__ . '/../helpers/Response.php';

$headers = getallheaders();

if (!isset($headers['Authorization'])) {

    Response::send(
        false,
        "Authorization Token Required",
        [],
        401
    );

    exit;
}

$authHeader = $headers['Authorization'];

$token = str_replace("Bearer ", "", $authHeader);

$tokensFile = __DIR__ . '/../storage/tokens.json';

if (!file_exists($tokensFile)) {

    Response::send(
        false,
        "Invalid Token",
        [],
        401
    );

    exit;
}

$tokens = json_decode(
    file_get_contents($tokensFile),
    true
);

if (!isset($tokens[$token])) {

    Response::send(
        false,
        "Unauthorized Access",
        [],
        401
    );

    exit;
}
?>