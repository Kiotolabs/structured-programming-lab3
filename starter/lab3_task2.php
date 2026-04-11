<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     BRANICE NAFULA
 * @student    ENE212-0088/2023
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       7TH APRIL 2026
 */

// ── Test Data Set A (change values to run other test sets) ─────────────────
$name  = "BRANICE NAFULA";
$cat1  = 8;  // out of 10
$cat2  = 7;  // out of 10
$cat3  = 9;  // out of 10
$cat4  = 6;  // out of 10
$exam  = 52; // out of 60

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


// ── STEP 2: Count CATs attended ───────────────────────────────────────────
// TODO: compute $cats_attended (each CAT > 0 counts as attended)


// ── STEP 3: Eligibility check (nested if) ─────────────────────────────────
// TODO: nested if — eligibility → grade classification → supplementary ternary


// ── STEP 4: Display formatted HTML report card ────────────────────────────
// TODO: output a clear, formatted report card showing:
//       student name, each CAT score, exam score, total,
//       cats attended, eligibility status, grade, remark, supplementary status


// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: cat1=8, cat2=7, cat3=9, cat4=6,  exam=52  → expect grade B
// Set B: cat1=9, cat2=8, cat3=0, cat4=9,  exam=55  → expect grade A (check cats_attended)
// Set C: cat1=0, cat2=0, cat3=7, cat4=0,  exam=48  → expect DISQUALIFIED
// Set D: cat1=5, cat2=4, cat3=6, cat4=3,  exam=22  → expect grade D + supp eligible
// Set E: cat1=0, cat2=0, cat3=0, cat4=0,  exam=15  → expect DISQUALIFIED
<?php
//input data Set B
$cat1 = 8;
$cat2 = 7;
$cat3 = 9;
$cat4 = 6;
$exam = 45;
// Calculating total score
$total = $cat1 + $cat2 + $cat3 + $cat4 + $exam;
// determining eligibility
$attendance_count = 0;
$scores = [$cat1, $cat2, $cat3, $cat4];
foreach ($scores as $score) {
    if ($score > 0) {
        $attendance_count++;
    }
}
if ($attendance_count >= 3) {
    if ($exam >= 20) {
        $status = "Qualified";
    } else {
        $status = "Disqualified - Exam condition not met";
    }
} else {
    $status = "Disqualified - Exam conditions not met";
}
//Determining the grade
if ($total >= 70) {
    $grade = "A";
    $description = "Distinction";
} elseif ($total >= 65) {
    $grade = "B+";
    $description = "Credit Upper";
} elseif ($total >= 60) {
    $grade = "B";
    $description = "Credit Lower";
} elseif ($total >= 55) {
    $grade = "C+";
    $description = "Pass Upper";
} elseif ($total >= 50) {
    $grade = "C";
    $description = "Pass Lower";
} else if ($total >= 40) {
    $grade = "D";
    $description = "Marginal Pass";
} else {
    $grade = "E";
    $description = "Fail";
}
//Supplimentary Rule 
$supp_status = ($grade === "D") 
? "Eligible for supplimentary Exam"
: "Not eligible for supplimentary Exams";
//Displaying Results
echo "<h2>Students Results</h2>";
echo "Total Marks: $total / 100<br>";
echo "Eligibility: $status<br>";
echo "Grade: $grade ($description)<br>";
echo "Supplimentary Status: $supp_status<br>";
?>
