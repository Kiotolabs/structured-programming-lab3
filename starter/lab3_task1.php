<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     [Michelle Muthoni Mwangi]
 * @student    [ENE212-0064/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [08/04/2026]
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

// Exercise A implementation
$temperature = 39.2;

if ($temperature >= 36.1 && $temperature <= 37.5) {
    echo "Normal<br>";
}

if ($temperature > 37.5) {
    echo "Fever<br>";
}

if ($temperature < 36.1) {
    echo "Hypothermia Warning<br>";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Even or Odd
// ══════════════════════════════════════════════════════════════
// Declare $number = 47
// Use if-else to print "$number is EVEN" or "$number is ODD"
// Also check divisibility by 3, by 5, and by both 3 and 5 — one line each

// Exercise B implementation
$number = 47;

// Even or Odd
if ($number % 2 === 0) {
    echo "$number is EVEN<br>";
} else {
    echo "$number is ODD<br>";
}

// Divisibility checks 
echo ($number % 3 === 0) ? "$number is divisible by 3<br>" : "$number is not divisible by 3<br>";
echo ($number % 5 === 0) ? "$number is divisible by 5<br>" : "$number is not divisible by 5<br>";
echo ($number % 3 === 0 && $number % 5 === 0) ? "$number is divisible by both 3 and 5<br>" : "$number is not divisible by both 3 and 5<br>";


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

// Additional chained null coalescing example
$user_pref   = null;           // user has not set a preference
$system_pref = "dark";       // system-wide preference
$fallback    = "light";      // ultimate fallback
$theme       = $user_pref ?? $system_pref ?? $fallback;
echo "Theme: $theme<br>";

// TODO: Add one more chained ?? example of your own and explain it in your report.
