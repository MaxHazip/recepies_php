<?php

use const Dom\VALIDATION_ERR;

function validate_recipe_id(
    string $recipe_id
) {

    $errors = [];

    if ($recipe_id === null) {

        $errors["recipe_id"][] = "Нет id рецепта";

    } else {

        $recipe_id = filter_var($recipe_id, FILTER_VALIDATE_INT);

        if ($recipe_id === false) {

            $errors["recipe_id"][] = "id рецепта не в формате целого числа";

        } else if ($recipe_id < 1) {

            $errors["recipe_id"][] = "id рецепта меньше нуля";

        }
    
    }

    return [
        "errors" => $errors,
        "recipe_id" => $recipe_id
    ];

}

function add_recipe_to_favorites(
    PDO $pdo,
    int $recipe_id,
    int $user_id
) {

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

    $stmt->execute();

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
            INNER JOIN recipe_images AS ri
                ON ri.recipe_id = r.id
                AND ri.is_default = 1
            INNER JOIN favorites AS f
                ON f.recipe_id = r.id
                AND f.user_id = :user_id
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