<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     [Tim Kiplimo]
 * @student    [ENE212-0063/2021]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [3/04/2026]
 */

// ── Test Data Set A (change values to run other test sets) ─────────────────
$name  = "Your Name";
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
/**
 * Lab 3 - Task 2: Student Grading & Eligibility System
 * Course: Structural Programming
 */

// --- TEST DATA SETS ---
// Uncomment the set you want to test (Shift + /)
// Set A: Expected Grade B
//$cat1 = 8; $cat2 = 7; $cat3 = 9; $cat4 = 6; $exam = 52; 

// Set B: Expected Grade A (Check attendance)
// $cat1 = 9; $cat2 = 8; $cat3 = 0; $cat4 = 9; $exam = 55; 

// Set C: Expected DISQUALIFIED
//$cat1 = 0; $cat2 = 0; $cat3 = 7; $cat4 = 0; $exam = 48; 

// Set D: Expected Grade D + Supp Eligible
// $cat1 = 5; $cat2 = 4; $cat3 = 6; $cat4 = 3; $exam = 22; 

// Set E: Expected DISQUALIFIED
$cat1 = 0; $cat2 = 0; $cat3 = 0; $cat4 = 0; $exam = 15; 


// 1. Calculate Total Score
$total = $cat1 + $cat2 + $cat3 + $cat4 + $exam;

// 2. Determine CAT Attendance (Score > 0 counts as attended)
$cats_array = [$cat1, $cat2, $cat3, $cat4];
$cats_attended = 0;
foreach ($cats_array as $score) {
    if ($score > 0) {
        $cats_attended++;
    }
}

echo "<h2>Student Results</h2>";
echo "Total Score: $total / 100<br>";
echo "CATs Attended: $cats_attended<br><br>";

// 3. Eligibility Rule (NESTED IF)
if ($cats_attended >= 3 && $exam >= 20) {
    
    // 4. Grade Rules (if-elseif-else, highest first)
    if ($total >= 70) {
        $grade = "A";
        $desc = "Distinction";
    } elseif ($total >= 65) {
        $grade = "B+";
        $desc = "Credit Upper";
    } elseif ($total >= 60) {
        $grade = "B";
        $desc = "Credit Lower";
    } elseif ($total >= 55) {
        $grade = "C+";
        $desc = "Pass Upper";
    } elseif ($total >= 50) {
        $grade = "C";
        $desc = "Pass Lower";
    } elseif ($total >= 40) {
        $grade = "D";
        $desc = "Marginal Pass";
    } else {
        $grade = "E";
        $desc = "Fail";
    }

    // 5. Supplementary Rule (TERNARY)
    $supp_status = ($grade === "D") ? "Eligible for Supplementary Exam" : "Not eligible for supplementary";

    // Output Results
    echo "<strong>GRADE: $grade ($desc)</strong><br>";
    echo "Status: $supp_status<br>";

} else {
    // Failure of Eligibility Gate
    echo "<strong style='color:red;'>DISQUALIFIED — Exam conditions not met</strong><br>";
}
?>