<?php

function initializeSession(): void {

    if (session_status() === PHP_SESSION_NONE) {

        session_set_cookie_params([
            "lifetime" => 7200,
            "path" => "/admin",
            "secure" => false,
            "httponly" => true,
            "samesite" => "Lax"
        ]);

        ini_set("session.use_strict_mode", "1");
        ini_set("session.use_only_cookies", "1");

        session_name("ADMINSESSID");

        session_start();

    }

}