<?php

require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/recepies_router.php";
require_once __DIR__ . "/../core/database.php";

$method = $_SERVER["REQUEST_METHOD"];

$recepiesMethods = ["GET"];

if (
    $path == "/recipe-api/recipes"
) {

    if (!in_array($method, $recepiesMethods, true)) {
        
        header("Allow" . join(", ", $recepiesMethods));

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );
    }

    if ($method == "GET") {

        $currentUser = get_authentificated_user(pdo: $pdo);

        $stmt = $pdo->query(
            "
                SELECT
                    r.id AS id,
                    c.name AS category,
                    r.title,
                    r.description,
                    r.cooking_time,
                    r.difficulty,
                    r.price,
                    r.created_at,
                    r.updated_at
                FROM recipes AS r
                INNER JOIN categories AS c
                    ON r.category_id = categories.id
                WHERE deleted_at IS NULL;
            "
        );

        $recepies = $stmt->fetchAll();

        sendjson(
            [
                "data" => $recepies
            ],
            200
        );

    }

}