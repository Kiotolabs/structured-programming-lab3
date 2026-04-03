<?php

/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 4: Nested Conditions — Loan Eligibility Checker [6 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below.
 *
 * @author     Bramuel Barack Kuloba
 * @student    ENE212-0150/2023
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       4/3/26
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
$gpa            = 2.0;
$annual_income  = 50000;
$previous_loan  = true;

// ── STEP 1: Outer enrollment check ────────────────────────────────────────
// TODO: nested if structure implementing all rules above
if (!$enrolled) {
    $decision = "Not eligible — must be an active student";
} else {
    if ($gpa < 2.0) {
        $decision = "Not eligible — GPA below minimum (2.0)";
    } else {
        if ($annual_income < 100000) {
            $decision = "Eligible — Full loan award";
        } elseif ($annual_income < 250000) {
            $decision = "Eligible — Partial loan (75%)";
        } elseif ($annual_income < 500000) {
            $decision = "Eligible — Partial loan (50%)";
        } else {
            $decision = "Not eligible — household income exceeds threshold";
        }


        if (str_contains($decision, "Eligible")) {
            $decision .= $previous_loan ? " | Renewal application" : " | New application";
        }
    }
}


// ── STEP 2: Display result ────────────────────────────────────────────────
// TODO: output formatted result showing all input values and the decision
echo "Student Loan Eligibility Checker<br>";
echo "--------------------------------<br>";
echo "Enrolled       : " . ($enrolled ? "Yes" : "No") . "<br>";
echo "GPA            : $gpa<br>";
echo "Annual Income  : KES $annual_income<br>";
echo "Previous Loan  : " . ($previous_loan ? "Yes" : "No") . "<br>";
echo "Decision       : $decision<br>";

// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: enrolled=true,  gpa=3.1, income=180000,  previous=false → Partial 75%
// Set B: enrolled=true,  gpa=1.8, income=80000,   previous=false → GPA fail
// Set C: enrolled=false, gpa=3.5, income=60000,   previous=true  → Not enrolled
// Set D: enrolled=true,  gpa=2.5, income=600000,  previous=true  → Income fail
// Set E: enrolled=true,  gpa=2.0, income=50000,   previous=true  → Full | Renewal
