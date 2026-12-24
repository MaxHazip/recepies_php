<?php

use const Dom\VALIDATION_ERR;

function validate_recipe_id(
    mixed $recipe_id
) {

    $errors = [];

    if ($recipe_id === null || $recipe_id === []) {

        $errors["recipe_id"][] = "Нет id рецепта";
        $recipe_id = null;

    } else if (!is_int($recipe_id) && !is_string($recipe_id)) {

        $errors["recipe_id"][] = "id рецепта не в формате целого числа";
        $recipe_id = null;

    } else {

        $recipe_id = filter_var($recipe_id, FILTER_VALIDATE_INT);

        if ($recipe_id === false) {

            $errors["recipe_id"][] = "id рецепта не в формате целого числа";
            $recipe_id = null;

        } else if ($recipe_id < 1) {

            $errors["recipe_id"][] = "id рецепта меньше нуля";
            $recipe_id = null;

        }
    
    }

    return [
        "errors" => $errors,
        "recipe_id" => $recipe_id
    ];

}

function is_recipe_exists(
    int $recipe_id,
    PDO $pdo
) {

    $stmt = $pdo->prepare(
        "
            SELECT 1
            FROM recipes
            WHERE recipes.id = :recipe_id
                AND deleted_at IS NULL
        "
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $result = (bool)$stmt->fetchColumn();

    return $result;

}

function add_recipe_to_favorites(
    PDO $pdo,
    int $recipe_id,
    int $user_id
) {

    $is_recipe_exists = is_recipe_exists(recipe_id: $recipe_id, pdo: $pdo);

    if (!$is_recipe_exists) {

        sendjson(
            [
                "message" => "Recipe not found"
            ],
            404
        );

    }

    $stmt = $pdo->prepare(
        "
            INSERT INTO favorites (user_id, recipe_id)
            VALUES (:user_id, :recipe_id);
        "
    );

    $stmt->bindValue(
        ":user_id",
        $user_id,
        PDO::PARAM_INT
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    try {

        $stmt->execute();

    } catch (PDOException $exc) {

        $code = $exc->errorInfo[1] ?? null;

        if ($code === 1062) {

            sendjson(
                [
                    "message" => "Recipe already in favorites"
                ],
                409
            );

        } else {

            error_log($exc->getMessage());

            sendjson(
                [
                    "message" => "Internal server error"
                ],
                500
            );

        }

    }

}

function delete_recipe_from_favorites(
    PDO $pdo,
    int $recipe_id,
    int $user_id
) {

    $stmt = $pdo->prepare(
        "
            DELETE FROM favorites
            WHERE user_id = :user_id AND recipe_id = :recipe_id
        "
    );

    $stmt->bindValue(
        ":user_id",
        $user_id,
        PDO::PARAM_INT
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    return $stmt->rowCount();
    
}

function get_favorite_recipes(
    PDO $pdo,
    int $user_id
) {

    $stmt = $pdo->prepare(
        "
            SELECT
                r.id,
                r.title,
                r.description,
                r.cooking_time,
                r.difficulty,
                r.price,
                ri.thumbnail_path,
                f.favorited_at
            FROM recipes AS r
            LEFT JOIN recipe_images AS ri
                ON ri.recipe_id = r.id
                AND ri.is_default = 1
            INNER JOIN favorites AS f
                ON f.recipe_id = r.id
                AND f.user_id = :user_id
            WHERE r.deleted_at IS NULL
        "
    );

    $stmt->bindValue(
        ":user_id",
        $user_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $favRecipes = $stmt->fetchAll();

    return array_map(
        fn(array $row): array => [

            "id" => (int)$row["id"],
            "title" => $row["title"],
            "description" => $row["description"],
            "cooking_time" => (int)$row["cooking_time"],
            "difficulty" => $row["difficulty"],
            "price" => (float)$row["price"],
            "default_image" => $row["thumbnail_path"],
            "formatted_time" => time_formatting((int)$row["cooking_time"]),
            "favorited_at" => format_datetime($row["favorited_at"])

        ],
        $favRecipes
    );

}