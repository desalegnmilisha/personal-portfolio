<?php

function normalizePortfolioSocialUrl($value, $platform) {
    $value = trim((string) $value);

    if ($value === "") {
        return "";
    }

    $platforms = [
        "github" => [
            "base_url" => "https://github.com/",
            "hosts" => ["github.com", "www.github.com"]
        ],
        "linkedin" => [
            "base_url" => "https://www.linkedin.com/in/",
            "hosts" => ["linkedin.com", "www.linkedin.com"]
        ],
        "telegram" => [
            "base_url" => "https://t.me/",
            "hosts" => ["t.me", "www.t.me", "telegram.me", "www.telegram.me"]
        ],
        "tiktok" => [
            "base_url" => "https://www.tiktok.com/@",
            "hosts" => ["tiktok.com", "www.tiktok.com", "m.tiktok.com"]
        ]
    ];

    if (!isset($platforms[$platform])) {
        return null;
    }

    $handle = ltrim($value, "@");
    if (
        strpos($value, "/") === false
        && strpos($value, ":") === false
        && preg_match('/^[A-Za-z0-9._-]+$/D', $handle)
    ) {
        if (in_array(strtolower($handle), ["yourusername", "yourname", "username"], true)) {
            return null;
        }

        return $platforms[$platform]["base_url"] . rawurlencode($handle);
    }

    $url = preg_match('/^https?:\/\//i', $value)
        ? $value
        : "https://" . ltrim($value, "/");

    if (strlen($url) > 255 || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return null;
    }

    $parts = parse_url($url);
    $host = strtolower($parts["host"] ?? "");
    $path = $parts["path"] ?? "";
    $scheme = strtolower($parts["scheme"] ?? "");
    $pathSegments = explode("/", trim($path, "/"));
    $profileHandle = strtolower(ltrim(rawurldecode(end($pathSegments)), "@"));

    if (
        !in_array($scheme, ["http", "https"], true)
        || !in_array($host, $platforms[$platform]["hosts"], true)
        || $path === ""
        || $path === "/"
        || in_array($profileHandle, ["yourusername", "yourname", "username"], true)
        || isset($parts["user"])
        || isset($parts["pass"])
    ) {
        return null;
    }

    return $url;
}
