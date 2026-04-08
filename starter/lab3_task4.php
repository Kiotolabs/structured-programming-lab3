<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 4: Nested Conditions — Loan Eligibility Checker [6 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below.
 *
 * @author     [Michelle Muthoni Mwangi]
 * @student    [ENE212-0064/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [8/04/2026]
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

// ── Test data sets A–E and runner ────────────────────────────────────────
$testSets = [
    'Set A' => [
        'enrolled' => true, 'gpa' => 3.1, 'annual_income' => 180000, 'previous_loan' => false
    ],
    'Set B' => [
        'enrolled' => true, 'gpa' => 1.8, 'annual_income' => 80000, 'previous_loan' => false
    ],
    'Set C' => [
        'enrolled' => false, 'gpa' => 3.5, 'annual_income' => 60000, 'previous_loan' => true
    ],
    'Set D' => [
        'enrolled' => true, 'gpa' => 2.5, 'annual_income' => 600000, 'previous_loan' => true
    ],
    'Set E' => [
        'enrolled' => true, 'gpa' => 2.0, 'annual_income' => 50000, 'previous_loan' => true
    ],
];

function evaluate_set($label, $data) {
    $enrolled = $data['enrolled'];
    $gpa = $data['gpa'];
    $annual_income = $data['annual_income'];
    $previous_loan = $data['previous_loan'];

    // decision logic
    $decision = '';
    if (!$enrolled) {
        $decision = 'Not eligible — must be an active student';
    } else {
        if ($gpa < 2.0) {
            $decision = 'Not eligible — GPA below minimum (2.0)';
        } else {
            if ($annual_income < 100000) {
                $decision = 'Eligible — Full loan award';
            } elseif ($annual_income < 250000) {
                $decision = 'Eligible — Partial loan (75%)';
            } elseif ($annual_income < 500000) {
                $decision = 'Eligible — Partial loan (50%)';
            } else {
                $decision = 'Not eligible — household income exceeds threshold';
            }

            if (strpos($decision, 'Eligible') === 0) {
                $decision .= ($previous_loan ? ' | Renewal application' : ' | New application');
            }
        }
    }

    // output
    echo "<hr><h3>$label</h3>";
    echo "<strong>Enrolled:</strong> " . ($enrolled ? 'Yes' : 'No') . "<br>";
    echo "<strong>GPA:</strong> $gpa<br>";
    echo "<strong>Annual Income:</strong> KES $annual_income<br>";
    echo "<strong>Previous Loan:</strong> " . ($previous_loan ? 'Yes' : 'No') . "<br>";
    echo "<strong>Decision:</strong> $decision<br>";
}

foreach ($testSets as $label => $data) {
    evaluate_set($label, $data);
}
