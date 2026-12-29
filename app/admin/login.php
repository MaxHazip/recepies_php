<?php

require_once __DIR__ . "/../core/session.php";

$method = $_SERVER["REQUEST_METHOD"];

$allowdMethods = ["GET", "POST"];

if (
    in_array(
        $method,
        $allowdMethods,
        true
    )
) {

    if (
        $method === "GET"
    ) {

        initializeSession();

        require __DIR__ . "/../templates/login.html";
        exit;

    } else if (
        $method === "POST"
    ) {

        sendjson(
            [
                "message" => "everything is OK"
            ],
            200
        );

    }

}


header("Allow: " . join(", ", $allowdMethods));
sendjson(
    [
        "message" => "Method not allowed"
    ],
    405
);