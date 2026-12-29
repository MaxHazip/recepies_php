<?php

$method = $_SERVER["REQUEST_METHOD"];

$allowedMethod = ["GET"];

if (
    in_array(
        $method,
        $allowedMethod,
        true
    )
) {

    if ($method === "GET") {

        sendjson(
            [
                "message" => "Everything is OK"
            ],
            200
        );

    }

}

sendjson(
    [
        "message" => "Method not allowed"
    ],
    405
);