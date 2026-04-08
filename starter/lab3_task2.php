<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     [Michelle Muthoni Mwangi]
 * @student    [ENE212-0064/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [08/04/2026]
 */

// ── Test Data Sets (A–E) 
$testSets = [
    'Set A' => [
        'name' => 'Michelle Muthoni Mwangi',
        'cat1' => 8, 'cat2' => 7, 'cat3' => 9, 'cat4' => 6, 'exam' => 52
    ],
    'Set B' => [
        'name' => 'Michelle Muthoni Mwangi',
        'cat1' => 9, 'cat2' => 8, 'cat3' => 0, 'cat4' => 9, 'exam' => 55
    ],
    'Set C' => [
        'name' => 'Michelle Muthoni Mwangi',
        'cat1' => 0, 'cat2' => 0, 'cat3' => 7, 'cat4' => 0, 'exam' => 48
    ],
    'Set D' => [
        'name' => 'Michelle Muthoni Mwangi',
        'cat1' => 5, 'cat2' => 4, 'cat3' => 6, 'cat4' => 3, 'exam' => 22
    ],
    'Set E' => [
        'name' => 'Michelle Muthoni Mwangi',
        'cat1' => 0, 'cat2' => 0, 'cat3' => 0, 'cat4' => 0, 'exam' => 15
    ],
];

function generate_report($label, $name, $cat1, $cat2, $cat3, $cat4, $exam) {
    // STEP 1
    $total = $cat1 + $cat2 + $cat3 + $cat4 + $exam;

    // STEP 2
    $cats_attended = 0;
    foreach ([$cat1, $cat2, $cat3, $cat4] as $cat) {
        if ($cat > 0) $cats_attended++;
    }

    // STEP 3
    if ($cats_attended >= 3 && $exam >= 20) {
        $eligibility = 'ELIGIBLE';

        if ($total >= 70) { $grade = 'A'; $remark = 'Distinction'; }
        elseif ($total >= 65) { $grade = 'B+'; $remark = 'Credit Upper'; }
        elseif ($total >= 60) { $grade = 'B'; $remark = 'Credit Lower'; }
        elseif ($total >= 55) { $grade = 'C+'; $remark = 'Pass Upper'; }
        elseif ($total >= 50) { $grade = 'C'; $remark = 'Pass Lower'; }
        elseif ($total >= 40) { $grade = 'D'; $remark = 'Marginal Pass'; }
        else { $grade = 'E'; $remark = 'Fail'; }

        $supplementary = ($grade === 'D') ? 'Eligible for Supplementary Exam' : 'Not eligible for supplementary';

    } else {
        $eligibility = 'DISQUALIFIED — Exam conditions not met';
        $grade = 'N/A';
        $remark = 'DISQUALIFIED';
        $supplementary = 'Not eligible for supplementary';
    }

    // STEP 4: Output
    echo "<hr><h3>$label</h3>";
    echo "<strong>Name:</strong> $name<br>";
    echo "<strong>CAT1:</strong> $cat1 &nbsp; <strong>CAT2:</strong> $cat2 &nbsp; <strong>CAT3:</strong> $cat3 &nbsp; <strong>CAT4:</strong> $cat4<br>";
    echo "<strong>Exam:</strong> $exam<br>";
    echo "<strong>Total:</strong> $total<br>";
    echo "<strong>CATs attended:</strong> $cats_attended<br>";
    echo "<strong>Eligibility:</strong> $eligibility<br>";
    echo "<strong>Grade:</strong> $grade<br>";
    echo "<strong>Remark:</strong> $remark<br>";
    echo "<strong>Supplementary:</strong> $supplementary<br>";
}

// Run reports for all test sets
foreach ($testSets as $label => $data) {
    generate_report($label, $data['name'], $data['cat1'], $data['cat2'], $data['cat3'], $data['cat4'], $data['exam']);
}
?>
