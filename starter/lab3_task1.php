<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     Johnray Mwendwa
 * @student    ENE212-0070/2022
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       06/04/2026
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
$temperature = 39.2;
echo "Test temperature: $temperature \n";

if ($temperature >= 36.1 && $temperature <= 37.5) {
    echo "Result:Normal \n";
}
if ($temperature > 37.5) {
    echo "Result:Fever \n";
}
if ($temperature < 36.1) {
    echo "Result:Hypothermia Warning \n";
}
//line break 
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Even or Odd
// ══════════════════════════════════════════════════════════════
// Declare $number = 47
// Use if-else to print "$number is EVEN" or "$number is ODD"
// Also check divisibility by 3, by 5, and by both 3 and 5 — one line each

// TODO: Exercise B — your code here
$number = 47;
if ($number % 2 == 0) {
    echo "$number is EVEN";
} else {
    echo "$number is ODD";
}

//fizzbuzz type of problem
if ($number % 3 == 0) {
    echo "$number is divisible by 3";
}
if ($number % 5 == 0) {
    echo "$number is divisible by 5";
}
if ($number % 3 == 0 && $number % 5 == 0) {
    echo "$number is divisible by both 3 and 5";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Comparison Chain
// ══════════════════════════════════════════════════════════════
// Run this code EXACTLY as written.
// Record all six outputs in your report and explain each result.

$x = 10; $y = "10"; $z = 10.0;

var_dump($x == $y);   // A: boolean true — because == does type juggling and considers 10 and "10" equal
var_dump($x === $y);  // B: boolean false — because === checks for both value and type, and 10 (integer) is not the same type as "10" (string)
var_dump($x == $z);   // C: boolean true — because == does type juggling and considers 10 and 10.0 equal (both are numeric and have the same value)
var_dump($x === $z);  // D: boolean false — because === checks for both value and type, and 10 (integer) is not the same type as 10.0 (float)
var_dump($y === $z);  // E: boolean false — because === checks for both value and type, and "10" (string) is not the same type as 10.0 (float)
var_dump($x <=> $y);  // F: int(0) — because the spaceship operator <=> returns 0 when the two operands are equal in value (after type juggling)

// Your explanation of each result goes in your PDF report (not here).


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Null & Default Values
// ══════════════════════════════════════════════════════════════
// Run this code as written, then extend it as instructed below.

$username = null;
$display  = $username ?? "Guest";
echo "Welcome, $display<br>";


$config_val = null;
$env_val    = null;
$default    = "system_default";
$result     = $config_val ?? $env_val ?? $default;
echo "Config: $result<br>";

// TODO: Add one more chained ?? example of your own and explain it in your report.
$custom_val = null;
$result2 = $custom_val ?? $env_val ?? $default;
echo "Custom: $result2<br>";

