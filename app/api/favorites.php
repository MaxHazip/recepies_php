<?php

require_once __DIR__ . "/recepies_router.php";
require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/../core/database.php";
require_once __DIR__ . "/../services/favorites_service.php";

$method = $_SERVER["REQUEST_METHOD"];

$allowed_methods = ["POST", "DELETE", "GET"];

if (
    preg_match(
        "#^/recipe-api/favorites#",
        $path
    )
) {

    if (!in_array($method, $allowed_methods, true)) {

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );

    }

    if (
        $method === "POST"
        &&  preg_match(
            "#^/recipe-api/favorites$#",
            $path
        )
    ) {

        $currentUser = require_user(pdo: $pdo);

        $data = get_json_data();

        $recipe_id = $data["recipe_id"] ?? null;

        $validated = validate_recipe_id($recipe_id);

        if ($validated["errors"]) {

            sendjson(
                [
                    "message" => "Invalid Fields",
                    "errors" => $validated["errors"]
                ],
                422
            );

        }

        add_recipe_to_favorites(
            pdo: $pdo, recipe_id: 
            $validated["recipe_id"], 
            user_id: $currentUser["id"]
        );

        sendjson(
            [            
                "success" => true,
                "message" => "Recipe added to favorites"
            ],
            201
        );

    } else if (
        $method === "DELETE"
        &&  preg_match(
            "#^/recipe-api/favorites/([1-9][0-9]*)$#",
            $path,
            $matches
        )
    ) {

        $currentUser = require_user(pdo: $pdo);

        $recipe_id = $matches[1];

        $validated = validate_recipe_id($recipe_id);

        if ($validated["errors"]) {

            sendjson(
                [
                    "message" => "Invalid Fields",
                    "errors" => $validated["errors"]
                ],
                422
            );

        }

        $recipe_id = $validated["recipe_id"];

        $deleted_count = delete_recipe_from_favorites(
            pdo: $pdo, 
            recipe_id: $recipe_id,
            user_id: $currentUser["id"] 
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

    } else if (
        $method === "GET"
        && preg_match(
            "#^/recipe-api/favorites/$#",
            $path
        )
    ) {

        $currentUser = require_user(pdo: $pdo);

        $favRecipes = get_favorite_recipes(
            pdo: $pdo,
            user_id: $currentUser["id"]
        );

        sendjson(
            [
                "data" => $favRecipes
            ],
            200
        );

    }

}