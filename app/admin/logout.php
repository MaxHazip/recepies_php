<?php

$method = $_SERVER["REQUEST_METHOD"];

$allowedMethods = ["POST"];

if (
    in_array(
        $method,
        $allowedMethods,
        true
    )
) {

    if ($method === "POST") {

        sendjson(
            [
                "message" => "Everything is OK"
            ],
            200
        );

    } 

    header("Allow: " . join(", ", $allowedMethods));

    sendjson(
        [
            "message" => "Method now allowed"
        ],
        405
    );

}

