<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     [Joseph Mwaura Thuo]
 * @student    [ENE212-0149/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [7-04-2026]
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Temperature Alert System
// ══════════════════════════════════════════════════════════════
// Declare $temperature = 39.2
// Use separate if statements (not if-else) to print:
//   "Normal"            if temp is between 36.1 and 37.5 inclusive
//   "Fever"             if temp > 37.5
//   "Hypothermia Warning" if temp < 36.1
// Test with: 36.8, 39.2, 34.5 — screenshot each

// TODO: Exercise A — your code here
     
echo "<h1>Lab 3 - Task 1</h1>";

// --- EXERCISE A: Temperature Alert System ---
echo "<h2>Exercise A</h2>";
$temperature = 39.2; // Test with 36.8, 39.2, 34.5

echo "Current Temp: $temperature °C<br>";

if ($temperature >= 36.1 && $temperature <= 37.5) {
    echo "Status: Normal<br>";
}
if ($temperature > 37.5) {
    echo "Status: Fever<br>";
}
if ($temperature < 36.1) {
    echo "Status: Hypothermia Warning<br>";
}

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Even or Odd
// ══════════════════════════════════════════════════════════════
// Declare $number = 47
// Use if-else to print "$number is EVEN" or "$number is ODD"
// Also check divisibility by 3, by 5, and by both 3 and 5 — one line each

// TODO: Exercise B — your code here

// --- EXERCISE B: Even or Odd ---
echo "<h2>Exercise B</h2>";
$number = 47;

if ($number % 2 == 0) {
    echo "$number is EVEN<br>";
} else {
    echo "$number is ODD<br>";
}

// Divisibility checks
if ($number % 3 == 0) { echo "$number is divisible by 3<br>"; } else { echo "$number is NOT divisible by 3<br>"; }
if ($number % 5 == 0) { echo "$number is divisible by 5<br>"; } else { echo "$number is NOT divisible by 5<br>"; }
if ($number % 3 == 0 && $number % 5 == 0) { echo "$number is divisible by BOTH 3 and 5<br>"; } else { echo "$number is NOT divisible by both<br>"; }

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Comparison Chain
// ══════════════════════════════════════════════════════════════
// Run this code EXACTLY as written.
// Record all six outputs in your report and explain each result.

$x = 10; $y = "10"; $z = 10.0;

var_dump($x == $y);   // A: ?
var_dump($x === $y);  // B: ?
var_dump($x == $z);   // C: ?
var_dump($x === $z);  // D: ?
var_dump($y === $z);  // E: ?
var_dump($x <=> $y);  // F: spaceship — what type? what value?

// Your explanation of each result goes in your PDF report (not here).


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Null & Default Values
// ══════════════════════════════════════════════════════════════
// Run this code as written, then extend it as instructed below.

$username = null;
$display  = $username ?? "Guest";
echo "Welcome, $display<br>";

// Chained null coalescing
$config_val = null;
$env_val    = null;
$default    = "system_default";
$result     = $config_val ?? $env_val ?? $default;
echo "Config: $result<br>";

// TODO: Add one more chained ?? example of your own and explain it in your report.
$user_upload = null;
$avatar_link = "cool_avatar.png";
$placeholder = "no_image.jpg";

$final_image = $user_upload ?? $avatar_link ?? $placeholder;
echo "Profile Picture selected: $final_image<br>";