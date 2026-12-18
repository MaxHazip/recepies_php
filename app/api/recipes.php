<?php

require_once __DIR__ . "/../core/helper.php";
require_once __DIR__ . "/recepies_router.php";
require_once __DIR__ . "/../core/database.php";
require_once __DIR__ . "/../services/recipe_service.php";

$method = $_SERVER["REQUEST_METHOD"];

$recipesMethods = ["GET"];
$recipeMethods = ["GET"];

if (
    preg_match(
        "#^/recipe-api/recipes$#",
        $path,
        $matches
    )
) {

    if (!in_array($method, $recipesMethods, true)) {
        
        header("Allow:" . join(", ", $recipesMethods));

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );
    }

    if ($method == "GET") {

        $currentUser = require_user(pdo: $pdo);

        $queryParams = get_query_params();

        $errors = validate_params(queryParams: $queryParams);

        if ($errors) {

            sendjson(
                [
                    "message" => "Invalid fields",
                    "errors" => $errors
                ],
                422
            );

        }

        $forSelect = get_params(queryParams: $queryParams);

        $where = implode(" AND ", $forSelect["conditions"]);

        $sort = $forSelect["sort"];

        $stmt = $pdo->prepare(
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
                    r.updated_at,
                    ri.original_path,
                    ri.image_path,
                    ri.thumbnail_path
                FROM recipes AS r
                INNER JOIN categories AS c
                    ON r.category_id = c.id
                LEFT JOIN recipe_images AS ri
                    ON ri.recipe_id = r.id
                    AND ri.is_default = 1
                WHERE $where
                ORDER BY $sort
                LIMIT :per_page OFFSET :offset;
            "
        );

        foreach($forSelect["params"] as $key => $value) {

            $stmt->bindValue(
                ":" . $key,
                $value,
                is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
            );  


        }

        $stmt->bindValue(
            ":per_page",
            $forSelect["per_page"],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ":offest",
            $forSelect["offset"],
            PDO::PARAM_INT
        );

        $stmt->execute();

        $recipes = $stmt->fetchAll();

        $stmtCount = $pdo->prepare(
            "
                SELECT COUNT(*)
                FROM recipes AS r
                WHERE $where
            "
        );

        foreach($forSelect["params"] as $key => $value) {

            if ($key !== "per_page" && $key !== "offset") {

                $stmtCount->bindValue(
                    ":" . $key,
                    $value,
                    is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
                );  
            
            }

        }

        $stmtCount->execute();

        $recipesCount = $stmtCount->fetchColumn();

        $toSend = pagination_data(
            data: $forSelect["params"], 
            recipesCount: $recipesCount, 
            recipes: $recipes, 
            page: $forSelect["page"],
            per_page: $forSelect["per_page"]
        );

        sendjson(
            $toSend,
            200
        );

    }

}

if (
    preg_match(
        "#^/recipe-api/recipes/([1-9][0-9]*)$#",
        $path,
        $matches
    )
) {

    if (!in_array($method, $recipeMethods, true)) {
        
        header("Allow:" . join(", ", $recipeMethods));

        sendjson(
            [
                "message" => "Method not allowed"
            ],
            405
        );
    }

    if ($method === "GET") {

        $currentUser = require_user(pdo: $pdo);

        $recipeId = $matches[1];

        $recipe = get_recipe_by_id(recipe_id: $recipeId, pdo: $pdo);

        sendjson(
            $recipe,
            200
        );

    }


}