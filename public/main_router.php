<?php

require_once __DIR__ . "/../app/core/helper.php";

date_default_timezone_set("UTC");

$path = parse_url(
    $_SERVER["REQUEST_URI"],
    PHP_URL_PATH
);

if (
    str_starts_with($path, "/static/") &&
    is_file(__DIR__ . $path)
) {

    return false;

}

if (
    preg_match(
        "#^/recipe-api#",
        $path
    )
) {

    require __DIR__ . "/../app/api/recepies_router.php";
    return true;

} else if (
    preg_match(
        "#^/admin#",
        $path
    )
) {

    require __DIR__ . "/../app/admin/admin_router.php";
    return true;

}

sendjson(
    [
        "message" => "Route not fount"
    ],
    404
);

return true;