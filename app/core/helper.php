<?php

function sendjson(
    array $message,
    int $code
): never {

    http_response_code($code);
    header("Content-Type: application/json; charset=utf-8");

    echo json_encode(
        $message,
        JSON_UNESCAPED_UNICODE
    );

    exit;

}

function get_json_data(): array {

    $rawbody = file_get_contents("php://input");

    $decoded = json_decode($rawbody);

    if (json_last_error() !== JSON_ERROR_NONE) {
        sendjson(
            [
                "message" => "Invalid Json"
            ],
            422
        );
    }

    if (!is_object($decoded)) {
        sendjson(
            [
                "message" => "Upper level of JSON must be an object"
            ],
            422
        );
    }
    
    return get_object_vars($decoded);

}

function format_datetime(string $datetime) {

    return new DateTimeImmutable(
        $datetime
    )->format("Y-m-d\TH:i:s.u\Z");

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