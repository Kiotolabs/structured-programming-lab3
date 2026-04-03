<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 3: switch-case and match Expression [6 marks]
 *
 * @author     [Tim Kiplimo]
 * @student    [ENE212-0063/2021]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [3/04/2026]
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Day of Week Classifier
// ══════════════════════════════════════════════════════════════
// Given $day (integer 1–7, where 1=Monday):
// Use switch-case to print the day name.
// Group Saturday and Sunday under "Weekend".
// All weekdays print their name and "— Lecture day".
// Remember: break is NOT optional. Missing break = fall-through.
// --- Exercise A: Day of Week Classifier ---
echo "<h3>Exercise A: Day Classifier</h3>";
$day = 3; // Test with 1-7

switch ($day) {
    case 1: echo "Monday — Lecture day<br>"; break;
    case 2: echo "Tuesday — Lecture day<br>"; break;
    case 3: echo "Wednesday — Lecture day<br>"; break;
    case 4: echo "Thursday — Lecture day<br>"; break;
    case 5: echo "Friday — Lecture day<br>"; break;
    case 6:
    case 7: echo "Weekend<br>"; break;
    default: echo "Invalid Day<br>";
}

$day = 3; // change this to test all cases

// TODO: switch-case for day classifier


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

// TODO: switch-case for HTTP status
// --- Exercise B: HTTP Status Code (Switch) ---
echo "<h3>Exercise B: HTTP Switch</h3>";
$status_code = "200";

switch ($status_code) {
    case 200: echo "200: OK<br>"; break;
    case 301: echo "301: Moved Permanently<br>"; break;
    case 400: echo "400: Bad Request<br>"; break;
    case 401: echo "401: Unauthorized<br>"; break;
    case 403: echo "403: Forbidden<br>"; break;
    case 404: echo "404: Not Found<br>"; break;
    case 500: echo "500: Internal Server Error<br>"; break;
    default:  echo "Unknown Status Code<br>";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE C — PHP 8 match Expression
// ══════════════════════════════════════════════════════════════
// Rewrite Exercise B using PHP 8 match instead of switch-case.
// Note: match uses STRICT comparison (===). No break needed.
// Observe the difference in syntax and behaviour.

// TODO: match expression for HTTP status — same logic as Exercise B
// --- Exercise C: PHP 8 Match Rewrite ---
echo "<h3>Exercise C: HTTP Match Expression</h3>";
// Note: Match returns a value, so we assign it or echo it directly
$message = match ($status_code) {
    200 => "200: OK",
    301 => "301: Moved Permanently",
    400 => "400: Bad Request",
    401 => "401: Unauthorized",
    403 => "403: Forbidden",
    404 => "404: Not Found",
    500 => "500: Internal Server Error",
    default => "Unknown Status Code",
};
echo "$message<br>";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Rewrite comparison
// ══════════════════════════════════════════════════════════════
// In your PDF report, answer:
// 1. What is the key difference between switch (==) and match (===)?
// 2. Give one example where this difference changes the output.
// 3. When would you prefer switch over match, and why?
