<?php

/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     Bramuel Barack Kuloba
 * @student    ENE212-0150/2023
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       4/3/26
 */

// ── Test Data Set A (change values to run other test sets) ─────────────────
$name  = "Jane Doe";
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
$qualified = false;
if ($cat1 > 0) $cats_attended += 1;
if ($cat2 > 0) $cats_attended += 1;
if ($cat3 > 0) $cats_attended += 1;
if ($cat4 > 0) $cats_attended += 1;
if ($cats_attended >= 3) $qualified = true;


// ── STEP 3: Eligibility check (nested if) ─────────────────────────────────
// TODO: nested if — eligibility → grade classification → supplementary ternary
if ($qualified && ($exam >= 20)) {
    $eligibility = "ELIGIBLE";
} else {
    $eligibility = "DISQUALIFIED - Exam conditions not met";
};

if ($eligibility == "ELIGIBLE") {

    if ($total >= 70) {
        $grade = "A";
        $remark = "Distinction";
    } elseif ($total >= 65) {
        $grade = "B+";
        $remark = "Credit Upper";
    } elseif ($total >= 60) {
        $grade = "B";
        $remark = "Credit Lower";
    } elseif ($total >= 55) {
        $grade = "C+";
        $remark = "Pass Upper";
    } elseif ($total >= 50) {
        $grade = "C";
        $remark = "Pass Lower";
    } elseif ($total >= 40) {
        $grade = "D";
        $remark = "Marginal Pass";
    } else {
        $grade = "E";
        $remark = "Fail";
    }

    $supplementary = ($grade == "D")
        ? "Eligible for Supplementary Exam"
        : "Not eligible for supplementary";
}
// A  (Distinction):    Total >= 70
// B+ (Credit Upper):   Total >= 65
// B  (Credit Lower):   Total >= 60
// C+ (Pass Upper):     Total >= 55
// C  (Pass Lower):     Total >= 50
// D  (Marginal Pass):  Total >= 40
// E  (Fail):           Total <  40


// ── STEP 4: Display formatted HTML report card ────────────────────────────
// TODO: output a clear, formatted report card showing:
//       student name, each CAT score, exam score, total,
//       cats attended, eligibility status, grade, remark, supplementary status
echo "<hr>";
echo "<h3>Student Report Card</h3>";

echo "<b>Name:</b> $name<br><br>";

echo "<b>CAT Scores:</b><br>";
echo "CAT1: $cat1<br>";
echo "CAT2: $cat2<br>";
echo "CAT3: $cat3<br>";
echo "CAT4: $cat4<br><br>";

echo "<b>Exam:</b> $exam<br>";
echo "<b>Total:</b> $total<br>";
echo "<b>CATs Attended:</b> $cats_attended<br><br>";

echo "<b>Eligibility:</b> $eligibility<br>";

if ($eligibility == "ELIGIBLE") {
    echo "<b>Grade:</b> $grade<br>";
    echo "<b>Remark:</b> $remark<br>";
    echo "<b>Supplementary:</b> $supplementary<br>";
}
// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: cat1=8, cat2=7, cat3=9, cat4=6,  exam=52  → expect grade B
// Set B: cat1=9, cat2=8, cat3=0, cat4=9,  exam=55  → expect grade A (check cats_attended)
// Set C: cat1=0, cat2=0, cat3=7, cat4=0,  exam=48  → expect DISQUALIFIED
// Set D: cat1=5, cat2=4, cat3=6, cat4=3,  exam=22  → expect grade D + supp eligible
// Set E: cat1=0, cat2=0, cat3=0, cat4=0,  exam=15  → expect DISQUALIFIED
