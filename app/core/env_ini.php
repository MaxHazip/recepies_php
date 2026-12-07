<?php

$envPath = __DIR__ . "/../../.env";

if (file_exists($envPath)) {

    $vars = parse_ini_file($envPath, false, INI_SCANNER_TYPED);

    if (!$vars) {

        sendjson(
            [
                "message" => "Error, while reading .env file"
            ],
            404
        );

    }

    $required = ["HOST", "DBNAME", "USERNAME", "PASSWORD"];

    if (!empty(array_diff($required, array_keys($vars)))) {

        sendjson(
            [
                "message" => "Required environment variables are missing"
            ],
            404
        );

    }

    foreach ($vars as $key => $value) {

        $_ENV[$key] = $value;
        putenv("$key=$value");

    }   

} else {

    throw new \RuntimeException("Файл окружения не найден: {$envPath}");

}