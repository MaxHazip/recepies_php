<?php

/** @var string $path */

require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/../core/security.php";

date_default_timezone_set("UTC");

if (
    $path == "/recipe-api/register" || $path == "/recipe-api/auth"
) {

    require __DIR__ . "/auth.php";
    return true;

} else if (
    preg_match(
        "#^/recipe-api/recipes#",
        $path
    )
) {

    

    require __DIR__ . "/recipes.php";
    return true;

} else if (
    preg_match(
        "#^/recipe-api/favorites#",
        $path
    )
) {

    require __DIR__ . "/favorites.php";
    return true;

}

sendjson(
    [
        "message" => "Route not found"
    ],
    404
);

return true;