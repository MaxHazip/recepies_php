<?php

/** @var string $path */

if (
    preg_match(
        "#^/admin#",
        $path
    )
) {

    if (
        preg_match(
            "#/login#",
            $path
        )
    ) {

        require __DIR__ . "/login.php";
        return true; 

    } else if (
        preg_match(
            "#/recipes#",
            $path
        )
    ) {

        if (isset($_SESSION["admin_id"])) {

            require __DIR__ . "/recipes.php";
            return true;

        } else {

            header("Location: /admin/login", true, 302);
            exit;

        }

    } else if (
        preg_match(
            "#/logout#",
            $path
        )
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

}

sendjson(
    [
        "message" => "Route not fount"
    ],
    404
);