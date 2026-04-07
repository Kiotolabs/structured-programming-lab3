<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     Johnray Mwendwa
 * @student    ENE212-0070/2022
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       06/04/2026
 */

// ── Test Data Set A (change values to run other test sets) ─────────────────
$name  = "Johnray Mwendwa";
$cat1  = 0;  // out of 10
$cat2  = 0;  // out of 10
$cat3  = 0;  // out of 10
$cat4  = 0;  // out of 10
$exam  = 15; // out of 60

// ── Grade Rules (implement using if-elseif-else, ordered highest first) ────
// A  (Distinction):    Total >= 70
// B+ (Credit Upper):   Total >= 65
// B  (Credit Lower):   Total >= 60
// C+ (Pass Upper):     Total >= 55
// C  (Pass Lower):     Total >= 50
// D  (Marginal Pass):  Total >= 40
// E  (Fail):           Total <  40



// ── Eligibility Rule (implement using nested if) ───────────────────────────
// Must have attended at least 3 of 4 CATs (CAT score > 0 counts as attended)
// AND exam score >= 20
// Otherwise: "DISQUALIFIED — Exam conditions not met"

// ── Supplementary Rule (implement using ternary) ──────────────────────────
// If grade is D: "Eligible for Supplementary Exam"
// Otherwise:     "Not eligible for supplementary"

// ── STEP 1: Compute total ─────────────────────────────────────────────────
// TODO: compute $total
$total = $cat1 + $cat2 + $cat3 + $cat4 + $exam;


// ── STEP 2: Count CATs attended ───────────────────────────────────────────
// TODO: compute $cats_attended (each CAT > 0 counts as attended)
$cats_attended = 0;
if ($cat1 > 0) $cats_attended++;
if ($cat2 > 0) $cats_attended++;
if ($cat3 > 0) $cats_attended++;
if ($cat4 > 0) $cats_attended++;


// ── STEP 3: Eligibility check (nested if) ─────────────────────────────────
// TODO: nested if — eligibility → grade classification → supplementary ternary
if ($cats_attended >= 3 && $exam >= 20) {
    // eligible — now determine grade
    if ($total >= 70) {
        $grade = "A (Distinction)";
    } elseif ($total >= 65) {
        $grade = "B+ (Credit Upper)";
    } elseif ($total >= 60) {
        $grade = "B (Credit Lower)";
    } elseif ($total >= 55) {
        $grade = "C+ (Pass Upper)";
    } elseif ($total >= 50) {
        $grade = "C (Pass Lower)";
    } elseif ($total >= 40) {
        $grade = "D (Marginal Pass)";
    } else {
        $grade = "E (Fail)";
    }
} else {
    // not eligible
    $grade = "DISQUALIFIED — Exam conditions not met";
}



// ── STEP 4: Display formatted HTML report card ────────────────────────────
// TODO: output a clear, formatted report card showing:
//       student name, each CAT score, exam score, total,
//       cats attended, eligibility status, grade, remark, supplementary status
echo "<h2>Report Card</h2>";
echo "<p>Student Name: $name</p>";
echo "<p>CAT 1: $cat1</p>";
echo "<p>CAT 2: $cat2</p>";
echo "<p>CAT 3: $cat3</p>";
echo "<p>CAT 4: $cat4</p>";
echo "<p>Exam: $exam</p>";
echo "<p>Total: $total</p>";
echo "<p>CATs Attended: $cats_attended</p>";
echo "<p>Eligibility Status: " . ($cats_attended >= 3 && $exam >= 20 ? "Eligible" : "DISQUALIFIED") . "</p>";
echo "<p>Grade: $grade</p>";
echo "<p>Remark: " . ($grade == "E (Fail)" ? "Needs Improvement" : "Well Done") . "</p>";
echo "<p>Supplementary Status: " . ($grade == "D (Marginal Pass)" ? "Eligible for Supplementary Exam" : "Not eligible for supplementary") . "</p>";


// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: cat1=8, cat2=7, cat3=9, cat4=6,  exam=52  → expect grade B
// Set B: cat1=9, cat2=8, cat3=0, cat4=9,  exam=55  → expect grade A (check cats_attended)
// Set C: cat1=0, cat2=0, cat3=7, cat4=0,  exam=48  → expect DISQUALIFIED
// Set D: cat1=5, cat2=4, cat3=6, cat4=3,  exam=22  → expect grade D + supp eligible
// Set E: cat1=0, cat2=0, cat3=0, cat4=0,  exam=15  → expect DISQUALIFIED
