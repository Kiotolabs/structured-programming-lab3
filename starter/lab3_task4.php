<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 4: Nested Conditions — Loan Eligibility Checker [6 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below.
 *
 * @author     [Joseph Mwaura]
 * @student    [ENE212-0149/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [07-04-2023]
 */

// ── Problem: Student Loan Eligibility System ───────────────────────────────
//
// A student applies for a HELB loan. Eligibility rules (nested):
//
// OUTER CHECK — Is the student enrolled?
//   $enrolled = true/false
//   If NOT enrolled → "Not eligible — must be an active student"
//
// INNER CHECK 1 — GPA requirement (if enrolled)
//   $gpa (float, 0.0–4.0)
//   GPA >= 2.0 → proceed to inner check 2
//   GPA < 2.0  → "Not eligible — GPA below minimum (2.0)"
//
// INNER CHECK 2 — Household income bracket (if enrolled AND GPA >= 2.0)
//   $annual_income (KES)
//   < 100000   → "Eligible — Full loan award"
//   < 250000   → "Eligible — Partial loan (75%)"
//   < 500000   → "Eligible — Partial loan (50%)"
//   >= 500000  → "Not eligible — household income exceeds threshold"
//
// ADDITIONAL RULE — Ternary for renewal vs new application:
//   $previous_loan = true/false
//   If eligible: use ternary to append "| Renewal application" or "| New application"

// ── Test data (change to test all branches) ───────────────────────────────
$enrolled       = true;
$gpa            = 3.1;
$annual_income  = 180000;
$previous_loan  = false;

// ── STEP 1: Outer enrollment check ────────────────────────────────────────
// TODO: nested if structure implementing all rules above

echo "<h1>HELB Loan Eligibility System</h1>";

// ── STEP 1 & 2: Nested Logic and Display ──────────────────────────────────

// OUTER CHECK
if ($enrolled === true) {
    
    // INNER CHECK 1: GPA
    if ($gpa >= 2.0) {
        
        // INNER CHECK 2: Household Income
        $is_eligible = true;
        if ($annual_income < 100000) {
            $decision = "Eligible — Full loan award";
        } elseif ($annual_income < 250000) {
            $decision = "Eligible — Partial loan (75%)";
        } elseif ($annual_income < 500000) {
            $decision = "Eligible — Partial loan (50%)";
        } else {
            $decision = "Not eligible — household income exceeds threshold";
            $is_eligible = false;
        }

        // ADDITIONAL RULE: Ternary for renewal vs new
        if ($is_eligible) {
            $app_type = ($previous_loan === true) ? " | Renewal application" : " | New application";
            $final_result = $decision . $app_type;
        } else {
            $final_result = $decision;
        }

    } else {
        $final_result = "Not eligible — GPA below minimum (2.0)";
    }

} else {
    $final_result = "Not eligible — must be an active student";
}

// ── STEP 2: Display result ────────────────────────────────────────────────
// TODO: output formatted result showing all input values and the decision

// ── OUTPUT FORMATTED RESULT ───────────────────────────────────────────────
?>

<div style="font-family: sans-serif; border: 2px solid #34495e; padding: 20px; max-width: 500px;">
    <h3>Application Details</h3>
    <p><strong>Enrolled:</strong> <?php echo $enrolled ? 'Yes' : 'No'; ?></p>
    <p><strong>GPA:</strong> <?php echo $gpa; ?></p>
    <p><strong>Annual Income:</strong> KES <?php echo number_format($annual_income); ?></p>
    <p><strong>Previous Loan:</strong> <?php echo $previous_loan ? 'Yes' : 'No'; ?></p>
    <hr>
    <p><strong>FINAL DECISION:</strong><br>
       <span style="color: #2980b9; font-size: 1.2em;"><?php echo $final_result; ?></span>
    </p>
</div>

// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: enrolled=true,  gpa=3.1, income=180000,  previous=false → Partial 75%
// Set B: enrolled=true,  gpa=1.8, income=80000,   previous=false → GPA fail
// Set C: enrolled=false, gpa=3.5, income=60000,   previous=true  → Not enrolled
// Set D: enrolled=true,  gpa=2.5, income=600000,  previous=true  → Income fail
// Set E: enrolled=true,  gpa=2.0, income=50000,   previous=true  → Full | Renewal
