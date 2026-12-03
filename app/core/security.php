<?php

function get_bearer_token(): ?string {

    $authorization = $_SERVER["HTTP_AUTHORIZATION"] ?? null;

    if (
        preg_match(
            "#^(Bearer|bearer) ([1-9][0-9]*\|[a-f0-9]{64})$#",
            $authorization,
            $matches
        )
    ) {

        return $matches[2];

    }

    return null;

}

function get_authentificated_user(
    PDO $pdo
): ?array {

    $token = get_bearer_token();

    if (!$token) {

        sendjson(
            [
                "message" => "Token is missing"
            ],
            404
        );

    }

    $tokenData = explode("|", $token);

    $token_id = $tokenData[0];

    $stmt = $pdo->prepare(
        "
            SELECT 
                t.id AS id, 
                t.token_hash, 
                t.expires_at,
                u.id AS user_id,
                u.email,
                u.role
            FROM api_tokens AS t
            INNER JOIN users AS u
                ON t.user_id = u.id
            WHERE t.id = :token_id
            AND (
                t.expires_at IS NULL
                OR t.expires_at > CURRENT_TIMESTAMP
            )
        "
    );

    $stmt->execute(
        [
            "token_id" => $token_id,
        ]
    );

    $tokenDbData = $stmt->fetch();

    if (!$tokenDbData) {

        sendjson(
            [
                "message" => "Token in db is missing"
            ],
            404
        );

    }

    $providedHash = hash(
        "sha256",
        $tokenData[1]
    );

    $isTokenValid = hash_equals(
        $tokenDbData["token_hash"],
        $providedHash
    );

    if ($isTokenValid) {

        $stmt = $pdo->prepare(
            "
                UPDATE api_tokens
                SET last_used_at = CURRENT_TIMESTAMP
                WHERE id = :token_id;
            "
        );

        $stmt->execute(
            [
                "token_id" => $tokenDbData["id"]
            ]
        );

        return [
            "user_id" => $tokenDbData["user_id"],
            "email" => $tokenDbData["email"],
            "role" => $tokenDbData["role"]
        ];

    }

    sendjson(
        [
            "message" => "Token is not valid"
        ],
        401
    );

}

function require_user(
    PDO $pdo
): ?array {

    $current_user = get_authentificated_user(pdo: $pdo);

    if ($current_user["role"] == "admin") {

        return $current_user;

    }

    sendjson(
        [
            "message" => "You have no rights for this operation"
        ],
        403
    );

}