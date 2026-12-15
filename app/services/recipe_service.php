<?php

function validate_params() {

    $errors = [];

    if (!isset($_GET["page"])) {

        $errors["page"][] = "No page parametr";

    } else if (!is_numeric($_GET["page"])) {

        $errors["page"][] = "Is not numeric";

    } else if ((int)$_GET["page"] < 1) {

        $errors["page"][] = "Is less than 1";

    }

    if (!isset($errors["page"])) {



    }

    if (!isset($_GET["per_page"])) {

        $errors["per_page"][] = "No per page parametr";

    } else if (!is_numeric($_GET["per_page"])) {

        $errors["per_page"][] = "Per page parametr is not numeric";

    } else if ((int)$_GET["per_page"] < 1 || (int)$_GET["per_page"] > 100) {

        $errors["per_page"][] = "Per page parametr must be more than 1 and less than 100";

    }

    if (isset($_GET["category_id"])) {
        if (!is_numeric($_GET["category_id"])) {

            $errors["category_id"][] = "Category id is not numeric";

        } else if ((int)$_GET["category_id"] <= 0) {

            $errors["category_id"][] = "Category id must must be more than 0";

        }
    }

    if (isset($_GET["difficulty"])) {

        if (!is_string($_GET["difficulty"])) {

            $errors["difficulty"][] = "Difficulty is not a string";

        } else if (!in_array($_GET["difficulty"], ["легко", "средне", "сложно"])) {

            $errors["difficulty"][] = "Invalid difficulty value";

        }

    }

    $time_min_correct = false;
    $time_max_correct = false;

    if (isset($_GET["time_min"])) {

        $time_min_correct = true;

        if (!is_numeric($_GET("time_min"))) {

            $errors["time_min"][] = "Time min is not a string";
            $time_min_correct = false;

        } else if ((int)$_GET("time_min") < 0) {

            $errors["time_min"][] = "Time min must be 0 or more";
            $time_min_correct = false;

        }

    }

    if (isset($_GET["time_max"])) {

        $time_max_correct = true;

        if (!is_numeric($_GET("time_max"))) {

            $errors["time_max"][] = "Time max is not a string";

            $time_max_correct = false;

        } else if ((int)$_GET("time_max") < 0) {

            $errors["time_max"][] = "Time max must be 0 or more";

            $time_max_correct = false;

        }

    }

    if ($time_max_correct && $time_min_correct) {

        if ((int)$_GET["time_min"] > (int)$_GET["time_max"]) {

            $errors["time_max"][] = "Time min is more than time max";
            $errors["time_min"][] = "Time min is more than time max";

        }

    }

    $price_min_correct = false;
    $price_max_correct = false;

    if (isset($_GET["price_min"])) {

        $price_min_correct = true;

        if (!is_numeric($_GET("price_min"))) {

            $price_min_correct = false;

            $errors["price_min"][] = "Time max is not a string";

        } else if ((int)$_GET("price_min") < 0) {

            $price_min_correct = false;

            $errors["price_min"][] = "Time max must be 0 or more";

        }

    }
    
    if (isset($_GET["price_max"])) {

        $price_max_correct = true;

        if (!is_numeric($_GET("price_max"))) {

            $price_max_correct = false;

            $errors["price_max"][] = "Time max is not a string";

        } else if ((int)$_GET("price_max") < 0) {

            $price_max_correct = false;

            $errors["price_max"][] = "Time max must be 0 or more";

        }

    }

    if ($price_min_correct && $price_max_correct) {

        if ((int)$_GET["price_min"] > (int)$_GET["price_max"]) {

            $errors["price_max"][] = "Price min is more than price max";
            $errors["price_min"][] = "Price min is more than price max";

        }

    }

    if (isset($_GET["sort"])) {

        if (!is_string($_GET["sort"])) {

            $errors["sort"][] = "Sort is not a string";

        } else if (!in_array($_GET["sort"], ["newest_desc", "newest_asc", "time_asc", "time_desc"])) {

            $errors["sort"][] = "Invalid sort value";

        }

    }

    return $errors;

}

function get_params() {

    $conditions = [
            "r.deleted_at IS NULL"
        ];

    $params = [];

    $params["per_page"] = $_GET["per_page"];
    $params["offset"] = ($_GET["page"] - 1) * $_GET["per_page"]; 

    if (isset($_GET["category_id"])) {

        $conditions[] = "r.category_id = :category_id";

        $params["category_id"] = $_GET["category_id"];

    }

    if (isset($_GET["difficulty"])) {

        $conditions[] = "r.difficulty = :difficulty";

        $params["difficulty"] = $_GET["difficulty"];

    }

    if (isset($_GET["time_min"])) {

        $conditions[] = "r.cooking_time >= :time_min";

        $params["time_min"] = $_GET["time_min"];

    }

    if (isset($_GET["time_max"])) {

        $conditions[] = "r.cooking_time <= :time_max";

        $params["time_max"] = $_GET["time_max"];

    }

    if (isset($_GET["price_min"])) {

        $conditions[] = "r.price >= :price_min";

        $params["price_min"] = $_GET["price_min"];

    }

    if (isset($_GET["price_max"])) {

        $conditions[] = "r.price <= :price_max";

        $params["price_max"] = $_GET["price_max"];

    }

    $to_return = [
        "page" => $_GET["page"],
        "conditions" => $conditions,
        "params" => $params
    ]; 

    $allowedSorts = [
        "newest_desc" => "r.created_at DESC, r.id DESC", 
        "newest_asc" => "r.created_at ASC, r.id ASC", 
        "time_asc" => "r.cooking_time ASC, r.id ASC", 
        "time_desc" => "r.cooking_time DECS, r.id DESC"
    ];

    if (isset($_GET["sort"])) {

        $to_return["sort"] = $allowedSorts[$_GET["sort"]];

    } else {

        $to_return["sort"] = $allowedSorts["newest_desc"];

    }

    return $to_return;

}

function pagination_data(
    array $data,
    int $recipesCount,
    array $recipes,
    int $page
) {

    $last_page = ceil($recipesCount / $data["per_page"]);

    if ($recipesCount === 0) {
        $last_page = 1;
    }

    $nextPage = $page + 1;

    $path = "http://127.0.0.1:8000/recipe-api/recipes";

    $nextPageUrl = "";

    if ($nextPage <= $last_page && $recipesCount !== 0) {
        $nextPageUrl = $path . "/?page=" . $nextPage;

    } else {
        $nextPageUrl = null;
    }

    $prevPage = $page - 1;

    $prevPageUrl = "";
    
    if ($prevPage >= 1) {
        $prevPageUrl = $path . "/?page=" . $prevPage;
    } else {
        $prevPageUrl = null;
    }

    if ($data["page"] > $last_page) {

        $recipes = [];

    }

    $params = [
        "page" => $page,
        "per_page" => $data["per_page"],
        "category_id" => $data["category_id"],
        "difficulty" => $data["difficulty"],
        "time_min" => $data["time_min"],
        "time_max" => $data["time_max"],
        "price_min" => $data["price_min"],
        "price_max" => $data["price_max"],
        "sort" => $_GET["sort"]
    ];

    $query = http_build_query($params);

    return [
        "current_page" => $data["page"],
        "data" => $recipes,
        "first_page_url" => $path . "/?page=1" . $query,
        "last_page" => $last_page . $query,
        "last_page_url" => $path . "/?page=" . $last_page . $query,
        "next_page_url" => $nextPageUrl . $query,
        "path" => $path,
        "per_page" => $data["per_page"],
        "prev_page_url" => $prevPageUrl . $query,
        "total" => $recipesCount
    ];

}

function get_recipe_images(
    int $recipe_id,
    PDO $pdo
) {

    $stmt = $pdo->prepare(
        "
            SELECT
                image_path
            FROM recipe_images
            WHERE
                recipe_id = :recipe_id
        "
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $images = $stmt->fetchAll();

    if (!$images) {

        $images = [];

    }

    return $images;

}

function get_recipe_ingridients(
    int $recipe_id,
    PDO $pdo
) {

    $stmt = $pdo->prepare(
        "
            SELECT
                i.id,
                i.title,
                i.unit,
                ri.quantity
            FROM ingredients AS i
            INNER JOIN recipe_ingredients AS ri
                ON ri.ingredient_id = i.id
                AND ri.recipe_id = :recipe_id
        "
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $rows = $stmt->fetchAll();

    return array_map(
        fn(array $rows): array => [

            "id" => (int)$rows["id"],
            "title" => $rows["title"],
            "pivot" => [
                "quantity" => (float)$rows["quantity"],
                "unit" => $rows["unit"]
            ]
        ],
        $rows
    );

}

function get_recipe_steps(
    int $recipe_id,
    PDO $pdo
) {

    $stmt = $pdo->prepare(
        "
            SELECT
                id,
                title,
                description,
                step_order
            FROM recipe_steps
            WHERE recipe_id = :recipe_id
            ORDER BY step_order
        "
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $steps = $stmt->fetchAll();

    return array_map(
        fn(array $steps): array => [

            "id" => (int)$steps["id"],
            "title" => $steps["title"],
            "description" => $steps["description"],
            "step_order" => (int)$steps["step_ordered"]

        ],
        $steps
    );
}

function get_recipe_by_id(
    int $recipe_id,
    PDO $pdo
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
                c.id AS category_id,
                c.name AS category_name,
                r.created_at,
                r.deleted_at
            FROM recipes AS r
            INNER JOIN categories AS c
                ON r.category_id = c.id
            WHERE r.id = :recipe_id
        "
    );

    $stmt->bindValue(
        ":recipe_id",
        $recipe_id,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $recipe = $stmt->fetch();

    if (!$recipe || $recipe["deleted_at"] !== null) {

        sendjson(
            [
                "message" => "Recipe not found"
            ],
            404
        );

    }

    $images = get_recipe_images(
        recipe_id: $recipe_id,
        pdo: $pdo
    );

    $ingridients = get_recipe_ingridients(
        recipe_id: $recipe_id,
        pdo: $pdo
    );

    $steps = get_recipe_steps(
        recipe_id: $recipe_id,
        pdo: $pdo
    );

    if (! is_numeric($recipe["cooking_time"])) {
        sendjson(
            [
                "message" => "cooking_time is not numeric"
            ],
            422
        );
    }

    $cooking_time = (int)$recipe["cooking_time"];

    $cooking_hours = intdiv($cooking_time, 60);
    $cooking_mins = $cooking_time % 60;

    $formatted_hours = "";
    $formatted_mins = "";

    if ($cooking_hours !== 0) {

        if (
            $cooking_hours > 4 && $cooking_hours < 21 
            || $cooking_hours % 10 > 4 && $cooking_hours % 10 <= 9 
            || $cooking_hours % 10 == 0
        ) {

            $formatted_hours = $cooking_hours . "часов";

        } else if ($cooking_hours % 10 === 1) {

            $formatted_hours = $cooking_hours . "час"; 

        } else if (in_array($cooking_hours % 10, [2, 3, 4])) {

            $formatted_hours = $cooking_hours . "часа"; 

        }

    }

    if ($cooking_mins !== 0) { 

        if (
            $cooking_mins > 4 && $cooking_mins < 21 
            || $cooking_mins % 10 > 4 && $cooking_mins % 10 <= 9 
            || $cooking_mins % 10 == 0
        ) {
    
            $formatted_mins = $cooking_mins . "минут";
    
        } else if ($cooking_mins % 10 === 1) {
    
            $formatted_mins = $cooking_mins . "минута"; 
    
        } else if (in_array($cooking_mins % 10, [2, 3, 4])) {
    
            $formatted_mins = $cooking_mins . "минуты"; 
    
        }

    }

    $formatted_time = implode(" ", array_filter([$formatted_hours, $formatted_mins]));

    return [
        "id" => (int)$recipe["id"],
        "title" => $recipe["title"],
        "description" => $recipe["description"],
        "cooking_time" => (int)$recipe["cooking_time"],
        "difficulty" => $recipe["difficulty"],
        "price" => (float)$recipe["price"],
        "category" => [
            "id" => (int)$recipe["category_id"],
            "name" => $recipe["category_name"]
        ],
        "images" => $images,
        "ingredients" => $ingridients,
        "steps" => $steps,
        "formatted_time" => $formatted_time,
        "created_at" => $recipe["created_at"]
    ];

}