<?php

/** @var string $path */

require_once __DIR__ . "/recepies_router.php";
require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/../core/database.php";
require_once __DIR__ . "/../services/favorites_service.php";

$method = $_SERVER["REQUEST_METHOD"];

$favorites_allowed_methods = ["POST", "GET"];
$favorite_allowed_methods = ["DELETE"];

if (
    preg_match(
        "#^/recipe-api/favorites$#",
        $path
    )
) {

    if (!in_array($method, $favorites_allowed_methods, true)) {

        header("Allow: " . join(", ", $favorites_allowed_methods));

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );

    }

    if ($method === "POST") {

        $currentUser = require_user(pdo: $pdo);

        $data = get_json_data();

        $recipe_id = $data["recipe_id"] ?? null;

        $validated = validate_recipe_id($recipe_id);

        if ($validated["errors"]) {

            sendjson(
                [
                    "message" => "Invalid fields",
                    "errors" => $validated["errors"]
                ],
                422
            );

        }

        add_recipe_to_favorites(
            pdo: $pdo, recipe_id: 
            $validated["recipe_id"], 
            user_id: $currentUser["user_id"]
        );

        sendjson(
            [            
                "success" => true,
                "message" => "Recipe added to favorites"
            ],
            201
        );

    } else if ($method === "GET") {

        $currentUser = require_user(pdo: $pdo);

        $favRecipes = get_favorite_recipes(
            pdo: $pdo,
            user_id: $currentUser["user_id"]
        );

        sendjson(
            $favRecipes,
            200
        );

    }

} else if (
    preg_match(
        "#^/recipe-api/favorites/([1-9][0-9]*)$#",
        $path,
        $matches
    )
) {

    if (!in_array($method, $favorite_allowed_methods, true)) {

        header("Allow: " . join(", ", $favorite_allowed_methods));

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );

    }

    if ($method === "DELETE") {

        $currentUser = require_user(pdo: $pdo);
        $recipe_id = $matches[1];
        $validated = validate_recipe_id($recipe_id);
        if ($validated["errors"]) {
            sendjson(
                [
                    "message" => "Invalid fields",
                    "errors" => $validated["errors"]
                ],
                422
            );
        }
        $recipe_id = $validated["recipe_id"];
        $deleted_count = delete_recipe_from_favorites(
            pdo: $pdo, 
            recipe_id: $recipe_id,
            user_id: $currentUser["user_id"] 
        );
        if ($deleted_count === 0) {
            sendjson(
                [
                    "message" => "Favorite not found"
                ],
                404
            );
        }
        sendjson(
            [
                "success" => true,
                "message" => "Recipe removed from favorites"
            ],
            200
        );

    }

} else {

    sendjson(
        [
            "message" => "Маршрут не найден"
        ],
        404
    );

}