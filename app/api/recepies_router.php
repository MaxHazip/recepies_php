<?php

require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/../core/security.php";

$path = parse_url(
    $_SERVER["REQUEST_URI"],
    PHP_URL_PATH
);

if (
    $path == "/recipe-api/register" || $path == "/recipe-api/auth"
) {

    require __DIR__ . "/auth.php";
    return true;

} else if (
    $path == "/recipe-api/recipes"
) {

    

    require __DIR__ . "/recipes.php";
    return true;

}

sendjson(
    [
        "message" => "Route not found"
    ],
    404
);

return true;