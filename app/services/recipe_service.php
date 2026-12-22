<?php

function format_datetime(string $datetime) {

    return new DateTimeImmutable(
        $datetime
    )->format("Y-m-d\TH:i:s.u\Z");

}

function get_query_params() {

    return [

        "page" => $_GET["page"] ?? 1,
        "per_page" => $_GET["per_page"] ?? 5,
        "category_id" => $_GET["category_id"] ?? null,
        "difficulty" => $_GET["difficulty"] ?? null,
        "time_min" => $_GET["time_min"] ?? null,
        "time_max" => $_GET["time_max"] ?? null,
        "price_min" => $_GET["price_min"] ?? null,
        "price_max" => $_GET["price_max"] ?? null,
        "sort" => $_GET["sort"] ?? null 

    ];

}

function validate_params(
    array $queryParams
) {

    $errors = [];

    if ($queryParams["page"] === null) {

        $errors["page"][] = "No page parametr";

    } else if (!filter_var($queryParams["page"], FILTER_VALIDATE_INT)) {

        $errors["page"][] = "Is not numeric";

    } else if ((int)$queryParams["page"] < 1) {

        $errors["page"][] = "Is less than 1";

    }


    if ($queryParams["per_page"] === null) {

        $errors["per_page"][] = "No per page parametr";

    } else if (!filter_var($queryParams["per_page"], FILTER_VALIDATE_INT)) {

        $errors["per_page"][] = "Per page parametr is not numeric";

    } else if ((int)$queryParams["per_page"] < 1 || (int)$queryParams["per_page"] > 100) {

        $errors["per_page"][] = "Per page parametr must be more than 1 and less than 100";

    }

    if ($queryParams["category_id"] !== null) {
        if (!filter_var($queryParams["category_id"], FILTER_VALIDATE_INT)) {

            $errors["category_id"][] = "Category id is not numeric";

        } else if ((int)$queryParams["category_id"] <= 0) {

            $errors["category_id"][] = "Category id must must be more than 0";

        }
    }

    if ($queryParams["difficulty"] !== null) {

        if (!is_string($queryParams["difficulty"])) {

            $errors["difficulty"][] = "Difficulty is not a string";

        } else if (!in_array($queryParams["difficulty"], ["легко", "средне", "сложно"])) {

            $errors["difficulty"][] = "Invalid difficulty value";

        }

    }

    $time_min_correct = false;
    $time_max_correct = false;

    if ($queryParams["time_min"] !== null) {

        $time_min_correct = true;

        if (filter_var($queryParams["time_min"], FILTER_VALIDATE_INT) === false) {

            $errors["time_min"][] = "Time min is not a string";
            $time_min_correct = false;

        } else if ((int)$queryParams["time_min"] < 0) {

            $errors["time_min"][] = "Time min must be 0 or more";
            $time_min_correct = false;

        }

    }

    if ($queryParams["time_max"] !== null) {

        $time_max_correct = true;

        if (filter_var($queryParams["time_max"], FILTER_VALIDATE_INT) === false) {

            $errors["time_max"][] = "Time max is not a string";

            $time_max_correct = false;

        } else if ((int)$queryParams["time_max"] < 0) {

            $errors["time_max"][] = "Time max must be 0 or more";

            $time_max_correct = false;

        }

    }

    if ($time_max_correct && $time_min_correct) {

        if ((int)$queryParams["time_min"] > (int)$queryParams["time_max"]) {

            $errors["time_max"][] = "Time min is more than time max";
            $errors["time_min"][] = "Time min is more than time max";

        }

    }

    $price_min_correct = false;
    $price_max_correct = false;

    if ($queryParams["price_min"] !== null) {

        $price_min_correct = true;

        if (filter_var($queryParams["price_min"], FILTER_VALIDATE_FLOAT) === false) {

            $price_min_correct = false;

            $errors["price_min"][] = "Time max is not a string";

        } else if ((float)$queryParams["price_min"] < 0) {

            $price_min_correct = false;

            $errors["price_min"][] = "Time max must be 0 or more";

        }

    }
    
    if ($queryParams["price_max"] !== null) {

        $price_max_correct = true;

        if (filter_var($queryParams["price_max"], FILTER_VALIDATE_FLOAT) === false) {

            $price_max_correct = false;

            $errors["price_max"][] = "Time max is not a string";

        } else if ((float)$queryParams["price_max"] < 0) {

            $price_max_correct = false;

            $errors["price_max"][] = "Time max must be 0 or more";

        }

    }

    if ($price_min_correct && $price_max_correct) {

        if ((float)$queryParams["price_min"] > (float)$queryParams["price_max"]) {

            $errors["price_max"][] = "Price min is more than price max";
            $errors["price_min"][] = "Price min is more than price max";

        }

    }

    if ($queryParams["sort"] !== null) {

        if (!is_string($queryParams["sort"])) {

            $errors["sort"][] = "Sort is not a string";

        } else if (!in_array($queryParams["sort"], ["newest_desc", "newest_asc", "time_asc", "time_desc"])) {

            $errors["sort"][] = "Invalid sort value";

        }

    }

    return $errors;

}

function get_params(
    array $queryParams
) {

    $conditions = [
            "r.deleted_at IS NULL"
        ];

    $params = [];

    $per_page = (int)$queryParams["per_page"];
    $offset = ((int)$queryParams["page"] - 1) * (int)$queryParams["per_page"]; 

    if ($queryParams["category_id"] !== null) {

        $conditions[] = "r.category_id = :category_id";

        $params["category_id"] = (int)$queryParams["category_id"];

    }

    if ($queryParams["difficulty"] !== null) {

        $conditions[] = "r.difficulty = :difficulty";

        $params["difficulty"] = $queryParams["difficulty"];

    }

    if ($queryParams["time_min"] !== null) {

        $conditions[] = "r.cooking_time >= :time_min";

        $params["time_min"] = (int)$queryParams["time_min"];

    }

    if ($queryParams["time_max"] !== null) {

        $conditions[] = "r.cooking_time <= :time_max";

        $params["time_max"] = (int)$queryParams["time_max"];

    }

    if ($queryParams["price_min"] !== null) {

        $conditions[] = "r.price >= :price_min";

        $params["price_min"] = (float)$queryParams["price_min"];

    }

    if ($queryParams["price_max"] !== null) {

        $conditions[] = "r.price <= :price_max";

        $params["price_max"] = (float)$queryParams["price_max"];

    }

    $to_return = [
        "page" => $queryParams["page"],
        "conditions" => $conditions,
        "params" => $params,
        "offset" => $offset,
        "per_page" => $per_page
    ]; 

    $allowedSorts = [
        "newest_desc" => "r.created_at DESC, r.id DESC", 
        "newest_asc" => "r.created_at ASC, r.id ASC", 
        "time_asc" => "r.cooking_time ASC, r.id ASC", 
        "time_desc" => "r.cooking_time DESC, r.id DESC"
    ];

    if ($queryParams["sort"] !== null) {

        $to_return["query_sort"] = $queryParams["sort"];
        $to_return["sort"] = $allowedSorts[$queryParams["sort"]];

    } else {

        $to_return["query_sort"] = "newest_desc";
        $to_return["sort"] = $allowedSorts["newest_desc"];

    }

    return $to_return;

}

function pagination_data(
    array $data,
    int $recipesCount,
    array $recipes,
    int $page,
    int $per_page,
    string $sort
) {

    $last_page = ceil($recipesCount / $per_page);

    if ($recipesCount === 0) {
        $last_page = 1;
    }

    $nextPage = $page + 1;

    $path = "http://127.0.0.1:8000/recipe-api/recipes";

    $nextPageUrl = "";

    if ($nextPage <= $last_page && $recipesCount !== 0) {
        $nextPageUrl = $path . "?page=" . $nextPage . "&";

    } else {
        $nextPageUrl = null;
    }

    $prevPage = $page - 1;

    $prevPageUrl = "";
    
    if ($prevPage >= 1) {
        $prevPageUrl = $path . "?page=" . $prevPage . "&";
    } else {
        $prevPageUrl = null;
    }

    if ($page > $last_page) {

        $recipes = [];

    }

    $params = [];

    foreach($data as $key => $value) {

        $params[$key] = $value;

    }

    $params = array_merge($params, ["sort" => $sort, "per_page" => $per_page]);

    $query = http_build_query($params);

    $fullNextPageUrl = null;
    $fullPrevPageUrl = null;

    if ($nextPageUrl !== null) {

        $fullNextPageUrl = $nextPageUrl . $query;

    }

    if ($prevPageUrl !== null) {

        $fullPrevPageUrl = $prevPageUrl . $query;

    }

    return [
        "current_page" => $page,
        "data" => $recipes,
        "first_page_url" => $path . "?page=1&" . $query,
        "last_page" => $last_page,
        "last_page_url" => $path . "?page=" . $last_page . "&" . $query,
        "next_page_url" => $fullNextPageUrl,
        "path" => $path,
        "per_page" => $per_page,
        "prev_page_url" => $fullPrevPageUrl,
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
                id,
                image_path,
                thumbnail_path,
                is_default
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

    return array_map(
        fn(array $row): array => [

            "id" => $row["id"],
            "path" => $row["image_path"],
            "thumbnail" => $row["thumbnail_path"],
            "is_default" => (bool)$row["is_default"]

        ],
        $images
    );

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
        fn(array $row): array => [

            "id" => (int)$row["id"],
            "title" => $row["title"],
            "pivot" => [
                "quantity" => (float)$row["quantity"],
                "unit" => $row["unit"]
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

    $stmt->execute();

    $steps = $stmt->fetchAll();

    return array_map(
        fn(array $steps): array => [

            "id" => (int)$steps["id"],
            "title" => $steps["title"],
            "description" => $steps["description"],
            "order" => (int)$steps["step_order"]

        ],
        $steps
    );
}

function time_formatting(
    int $cooking_time
) {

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

            $formatted_hours = $cooking_hours . " часов";

        } else if ($cooking_hours % 10 === 1) {

            $formatted_hours = $cooking_hours . " час"; 

        } else if (in_array($cooking_hours % 10, [2, 3, 4])) {

            $formatted_hours = $cooking_hours . " часа"; 

        }

    }

    if ($cooking_mins !== 0) { 

        if (
            $cooking_mins > 4 && $cooking_mins < 21 
            || $cooking_mins % 10 > 4 && $cooking_mins % 10 <= 9 
            || $cooking_mins % 10 == 0
        ) {
    
            $formatted_mins = $cooking_mins . " минут";
    
        } else if ($cooking_mins % 10 === 1) {
    
            $formatted_mins = $cooking_mins . " минута"; 
    
        } else if (in_array($cooking_mins % 10, [2, 3, 4])) {
    
            $formatted_mins = $cooking_mins . " минуты"; 
    
        }

    }

    return implode(" ", array_filter([$formatted_hours, $formatted_mins]));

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

    $formatted_time = time_formatting($cooking_time);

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
        "created_at" => format_datetime($recipe["created_at"]),
    ];

}