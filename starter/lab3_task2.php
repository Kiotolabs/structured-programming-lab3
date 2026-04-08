<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
* @author     [Amoke Ken Odhiambo]
 * @student    [ENE212-0220/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [4rth April 2026]
 */

<?php
/* Task 2 — Grade Classification System */

// TEST DATA SETS 
// Set A: 8, 7, 9, 6, 52
// Set B: 9, 8, 0, 9, 55
// Set C: 0, 0, 7, 0, 48 
// Set D: 5, 4, 6, 3, 22
// Set E: 0, 0, 0, 0, 15
$cat1 = 0; $cat2 = 0; $cat3 = 0; $cat4 = 0; $exam = 15;

// 1. Calculate Attendance
$cats_attended = 0;
if ($cat1 > 0) $cats_attended++;
if ($cat2 > 0) $cats_attended++;
if ($cat3 > 0) $cats_attended++;
if ($cat4 > 0) $cats_attended++;

$total = $cat1 + $cat2 + $cat3 + $cat4 + $exam;
$output_message = "";

// 2. Eligibility Rule (Nested IF)
if ($cats_attended >= 3 && $exam >= 20) {
    
    // 3. Grading Rules (if-elseif-else, highest first)
    if ($total >= 70) {
        $grade = "A";
        $desc  = "Distinction";
    } elseif ($total >= 65) {
        $grade = "B+";
        $desc  = "Credit Upper";
    } elseif ($total >= 60) {
        $grade = "B";
        $desc  = "Credit Lower";
    } elseif ($total >= 55) {
        $grade = "C+";
        $desc  = "Pass Upper";
    } elseif ($total >= 50) {
        $grade = "C";
        $desc  = "Pass Lower";
    } elseif ($total >= 40) {
        $grade = "D";
        $desc  = "Marginal Pass";
    } else {
        $grade = "E";
        $desc  = "Fail";
    }

    // 4. Supplementary Rule (Ternary)
    $supp_msg = ($grade == "D") ? "Eligible for Supplementary Exam" : "Not eligible for supplementary";

    $output_message = "Total Score: $total<br>Grade: $grade ($desc)<br>Status: $supp_msg";

} else {
    // Failure to meet conditions
    $output_message = "<strong>DISQUALIFIED — Exam conditions not met</strong><br>";
    $output_message .= "Reason: Attended $cats_attended CATs and Exam score was $exam.";
}

// 5. Final Output (SESE Principle)
echo "<h2>Student Result Card</h2>";
echo $output_message;
?>