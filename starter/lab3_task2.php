<?php
/**
 * ICS 2371 — Lab 3: Control Structures I
 * Task 2: JKUAT Grade Classification System [8 marks]
 *
 * IMPORTANT: You must complete pseudocode AND flowchart in your PDF
 * report BEFORE writing any code below. Marks are awarded for all
 * three components: pseudocode, flowchart, and working code.
 *
 * @author     [Joseph Mwaura Thuo]
 * @student    [ENE212-0149/2023]
 * @lab        Lab 3 of 14
 * @unit       ICS 2371
 * @date       [Date 07-04-2026]
 */

// ── Test Data Set A (change values to run other test sets) ─────────────────
$name  = "Joseph Mwaura";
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

$eligible = false;
$grade = "N/A";
$remark = "N/A";
$supp_status = "N/A";

if ($cats_attended >= 3) {
    if ($exam >= 20) {
        $eligible = true;
        
        // Grade classification (Highest first)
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

        // Supplementary Rule (Ternary)
        $supp_status = ($grade == "D") ? "Eligible for Supplementary Exam" : "Not eligible for supplementary";
    }
}


// ── STEP 4: Display formatted HTML report card ────────────────────────────
// TODO: output a clear, formatted report card showing:
//       student name, each CAT score, exam score, total,
//       cats attended, eligibility status, grade, remark, supplementary status

?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        h1 { color: #2c3e50; border-bottom: 2px solid #2c3e50; padding-bottom: 10px; }
        .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .label { font-weight: bold; }
        .result-box { background: #f9f9f9; padding: 15px; border-left: 5px solid #2c3e50; }
        .disqualified { color: #c0392b; font-weight: bold; border-left-color: #c0392b; }
    </style>
</head>
<body>

    <h1>Student Report Card</h1>
    
    <div class="stat-grid">
        <div class="label">Name:</div> <div><?php echo $name; ?></div>
        <div class="label">Reg No:</div> <div><?php echo $reg_no; ?></div>
        <div class="label">CAT Scores:</div> <div><?php echo "$cat1, $cat2, $cat3, $cat4"; ?></div>
        <div class="label">Exam Score:</div> <div><?php echo $exam; ?></div>
        <div class="label">CATs Attended:</div> <div><?php echo $cats_attended; ?> / 4</div>
    </div>

    <div class="result-box <?php echo !$eligible ? 'disqualified' : ''; ?>">
        <?php if ($eligible): ?>
            <p><span class="label">Total Score:</span> <?php echo $total; ?> / 100</p>
            <p><span class="label">Grade:</span> <?php echo $grade; ?> (<?php echo $remark; ?>)</p>
            <p><span class="label">Status:</span> <?php echo $supp_status; ?></p>
        <?php else: ?>
            <p>ELIGIBILITY STATUS: DISQUALIFIED — Exam conditions not met</p>
            <p><small>(Reason: Must attend 3+ CATs and score 20+ in Exam)</small></p>
        <?php endif; ?>
    </div>

</body>
</html>


// ── Required Test Data Sets — screenshot each ─────────────────────────────
// Set A: cat1=8, cat2=7, cat3=9, cat4=6,  exam=52  → expect grade B
// Set B: cat1=9, cat2=8, cat3=0, cat4=9,  exam=55  → expect grade A (check cats_attended)
// Set C: cat1=0, cat2=0, cat3=7, cat4=0,  exam=48  → expect DISQUALIFIED
// Set D: cat1=5, cat2=4, cat3=6, cat4=3,  exam=22  → expect grade D + supp eligible
// Set E: cat1=0, cat2=0, cat3=0, cat4=0,  exam=15  → expect DISQUALIFIED

