<?php

/** @var string $path */

require_once __DIR__ . "/../core/session.php";

initializeSession();


if (
    $path === "/admin"
) {
    if (isset($_SESSION["admin_id"])) {
        header("Location: /admin/recipes", true, 302);
        exit;
    } else {
        header("Location: /admin/login", true, 302);
        exit;
    }
} else if (
    $path === "/admin/login"
) {
    require __DIR__ . "/login.php";
    return true; 
} else if (
    $path === "/admin/recipes"
) {
    if (isset($_SESSION["admin_id"])) {
        require __DIR__ . "/recipes.php";
        return true;
    } else {
        header("Location: /admin/login", true, 302);
        exit;
    }
} else if (
    $path === "/admin/logout"
) {
    if (isset($_SESSION["admin_id"])) {
        require __DIR__ . "/logout.php";
        return true;
    } else {
        header("Location: /admin/login", true, 302);
        exit;
    }
}
sendjson(
    [
        "message" => "Route not fount"
    ],
    404
);
return true;