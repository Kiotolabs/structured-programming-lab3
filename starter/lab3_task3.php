<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 3: switch-case and match Expression [6 marks]
 *
 * @author     [Michelle Muthoni Mwangi]
 * @student    [ENE212-0064/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [08/04/2026]
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Day of Week Classifier
// ══════════════════════════════════════════════════════════════
// Given $day (integer 1–7, where 1=Monday):
// Use switch-case to print the day name.
// Group Saturday and Sunday under "Weekend".
// All weekdays print their name and "— Lecture day".
// Remember: break is NOT optional. Missing break = fall-through.

$day = 3; // change this to test all cases

// Exercise A: switch-case for day classifier
switch ($day) {
    case 1:
        echo "Monday — Lecture day<br>";
        break;
    case 2:
        echo "Tuesday — Lecture day<br>";
        break;
    case 3:
        echo "Wednesday — Lecture day<br>";
        break;
    case 4:
        echo "Thursday — Lecture day<br>";
        break;
    case 5:
        echo "Friday — Lecture day<br>";
        break;
    case 6:
    case 7:
        echo "Weekend<br>";
        break;
    default:
        echo "Invalid day (must be 1–7)<br>";
        break;
}


// ══════════════════════════════════════════════════════════════
// EXERCISE B — HTTP Status Code Explainer
// ══════════════════════════════════════════════════════════════
// Given $status_code, use switch-case to explain it:
//   200 → "OK — request succeeded"
//   301 → "Moved Permanently — resource relocated"
//   400 → "Bad Request — client error"
//   401 → "Unauthorized — authentication required"
//   403 → "Forbidden — access denied"
//   404 → "Not Found — resource missing"
//   500 → "Internal Server Error — server fault"
// default → "Unknown status code"

$status_code = 404;

// switch-case implementation
switch ($status_code) {
    case 200:
        $explain = "OK — request succeeded";
        break;
    case 301:
        $explain = "Moved Permanently — resource relocated";
        break;
    case 400:
        $explain = "Bad Request — client error";
        break;
    case 401:
        $explain = "Unauthorized — authentication required";
        break;
    case 403:
        $explain = "Forbidden — access denied";
        break;
    case 404:
        $explain = "Not Found — resource missing";
        break;
    case 500:
        $explain = "Internal Server Error — server fault";
        break;
    default:
        $explain = "Unknown status code";
        break;
}

echo "Switch: $status_code -> $explain<br>";


// ══════════════════════════════════════════════════════════════
// EXERCISE C — PHP 8 match Expression
// ══════════════════════════════════════════════════════════════
// Rewrite Exercise B using match (strict comparison)

$explain_match = match ($status_code) {
    200 => "OK — request succeeded",
    301 => "Moved Permanently — resource relocated",
    400 => "Bad Request — client error",
    401 => "Unauthorized — authentication required",
    403 => "Forbidden — access denied",
    404 => "Not Found — resource missing",
    500 => "Internal Server Error — server fault",
    default => "Unknown status code",
};

echo "Match: $status_code -> $explain_match<br>";

// TODO: match expression for HTTP status — same logic as Exercise B


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Rewrite comparison
// ══════════════════════════════════════════════════════════════
// In your PDF report, answer:
// 1. What is the key difference between switch (==) and match (===)?
// 2. Give one example where this difference changes the output.
// 3. When would you prefer switch over match, and why?
