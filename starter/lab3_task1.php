<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     [Tim Kiplimo]
 * @student    [ENE212-0063/2021]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [3/04/2026]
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
// --- Exercise A: Temperature Alert System ---
echo "<h3>Exercise A</h3>";
$temperature = 34.5; // Change this value to 36.8 and 34.5 for your screenshots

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

// TODO: Exercise B — your code here
echo "<h3>Exercise B</h3>";
$number = 47;

if ($number % 2 == 0) {
    echo "$number is EVEN<br>";
} else {
    echo "$number is ODD<br>";
}
// Additional checks
echo ($number % 3 == 0) ? "$number is divisible by 3<br>" : "$number is NOT divisible by 3<br>";
echo ($number % 5 == 0) ? "$number is divisible by 5<br>" : "$number is NOT divisible by 5<br>";
echo ($number % 3 == 0 && $number % 5 == 0) ? "$number is divisible by both<br>" : "$number is NOT divisible by both<br>";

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
$user_color = null;
$session_color = null;
$theme_default = "dark-mode";
$final_theme = $user_color ?? $session_color ?? $theme_default;
echo "Active Theme: $final_theme<br>";
?>