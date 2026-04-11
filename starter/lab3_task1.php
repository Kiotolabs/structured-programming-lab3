<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 1: Simple if and if-else — Warm-Up Exercises [5 marks]
 *
 * @author     BRANICE NAFULA
 * @student    ENE212-0088/2023
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       7TH APRIL 2026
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


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Even or Odd
// ══════════════════════════════════════════════════════════════
// Declare $number = 47
// Use if-else to print "$number is EVEN" or "$number is ODD"
// Also check divisibility by 3, by 5, and by both 3 and 5 — one line each

// TODO: Exercise B — your code here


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
<?php
echo "<h3>Exercise A - Temperature Alert system</h3>";
$temperatures = [36.8, 39.2, 34.5];
foreach ($temperatures as $temperature) {
echo "Temperature: $temperature C";
if ($temperature >= 36.1 && $temperature <= 37.5) {
    echo "normal\n";
}
if ($temperature > 37.5) {
    echo "fever\n";
}
if ($temperature < 36.1) {
    echo "hypothermia warning\n";
}
    echo "<br>";
}
echo "<h3>Exercise B </h3>";
// Even or Odd
$number = 47;
if ($number % 2 == 0) {
    echo "$number is EVEN\n";
} else {
    echo "$number is ODD\n";
    echo "<br>";
}
// Divisibility by 3
if ($number % 3 == 0) {
    echo "Divisible by 3\n";
} else {
    echo "Not Divisible by 3\n";
    echo "<br>";
}
// Divisibity by 5
if ($number % 5 == 0) {
    echo "Divisible by 5\n";
} else {
    echo "Not Divisible by 5\n";
    echo "<br>";
}
// Divisibility by 3 and 5
if ($number % 3 == 0 && $number % 5 == 0) {
    echo "Divisible by both 3 and 5\n";
} else {
    echo "Not divisible by both 3 and 5\n";
    echo "<br>";
}
echo " <h3>Exercise C - Comparison Chain </h3> ";
$x = 10; 
$y = "10";
$z = 10.0;
var_dump($x == $y);
var_dump($x === $y);
var_dump($x == $z);
var_dump($x === $z);
var_dump($y === $z);
var_dump($x <=> $y );
echo "<br>";
echo "<h3>Exercise D - Null and Default Values</h3>";
$username = null;
$display = $username ?? "Guest";
echo "welcome, $display<br>";
$config_val = null;
$env_val = null;
$default = "system_default";
$result = $config_val ?? $env_val ?? $default;
echo "Config: $result<br>";
$user_color_pref = null;
$theme_color = null;
$fallback_color = "black";
$final_color = $user_color_pref ?? $theme_color ?? $fallback_color;
echo "Selected Color: $fallback_color";
?>
