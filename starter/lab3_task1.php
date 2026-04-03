<?php

/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     Bramuel Barack Kuloba
 * @student    ENE212-0150/2023
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       4/3/26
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

$temperature = 36.8;

if ($temperature >= 36.1 && $temperature < 37.5) {
    echo "Normal temperature<br>";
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
$number = 47;
if (($number % 2) == 0) {
    echo $number . " is EVEN";
} else {
    echo $number . "is ODD";
}
if (($number % 3) == 0) {
    echo $number . "divisble by 3";
}
if (($number % 5) == 0) {
    echo $number . "divisble by 5";
}
if ((($number % 5) == 0) && ($number % 3)) {
    echo $number . "divisble by 3";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Comparison Chain
// ══════════════════════════════════════════════════════════════
// Run this code EXACTLY as written.
// Record all six outputs in your report and explain each result.
echo "<hr>";
$x = 10;
$y = "10";
$z = 10.0;

var_dump($x == $y) . "<br>";   // A: ?
var_dump($x === $y) . "<br>";  // B: ?
var_dump($x == $z) . "<br>";   // C: ?
var_dump($x === $z) . "<br>";  // D: ?
var_dump($y === $z) . "<br>";  // E: ?
var_dump($x <=> $y) . "<br>";  // F: spaceship — what type? what value? -->

// Your explanation of each result goes in your PDF report (not here).


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Null & Default Values
// ══════════════════════════════════════════════════════════════
// Run this code as written, then extend it as instructed below.
echo "<hr>";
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
$class_attendance = null;
$class_default = "Average";
$class_performance = "Poor";
$resultclass = $class_performance ?? $class_attendance ?? $class_default;
echo "Perfomance: $resultclass<br>";
