<?php
require (PROJECT_ROOT . '/app/Core/admin-skin.php');
require_once (PROJECT_ROOT . '/app/Models/QuizAnalytics.php');

/* ==========================================
   QUIZ ANALYTICS CSV EXPORT
   MUST RUN BEFORE HTML OUTPUT
========================================== */

if (($_GET['export'] ?? '') === 'csv') {

    try {
        [$from, $to, $until] =
            QuizAnalytics::dates($_GET);
    } catch (InvalidArgumentException $e) {
        http_response_code(422);
        exit('Invalid report dates.');
    }

    $method = $_GET['method'] ?? 'all';
    $clarity = $_GET['clarity'] ?? 'all';
    $skinType = $_GET['skin_type'] ?? 'all';

    if (
        !is_string($method) ||
        !in_array($method, ['all', 'guided', 'manual'], true) ||
        !is_string($clarity) ||
        !in_array(
            $clarity,
            ['all', 'clear', 'ambiguous', 'insufficient'],
            true
        ) ||
        !is_string($skinType) ||
        !preg_match('/^[a-zA-Z _-]{1,100}$/', $skinType)
    ) {
        http_response_code(422);
        exit('Invalid report filters.');
    }

    $records = [];
    $page = 1;
    $pageSize = 100;

    do {
        $report = QuizAnalytics::report(
            $conn,
            $from,
            $until,
            $page,
            $pageSize
        );

        foreach ($report['rows'] as $row) {

            $rowMethod = strtolower(
                (string) ($row['assessment_method'] ?? '')
            );

            $rowClarity = strtolower(
                (string) ($row['clarity'] ?? '')
            );

            $rowType = strtolower(
                (string) ($row['skin_type_label'] ?? '')
            );

            if ($method !== 'all' && $rowMethod !== $method) {
                continue;
            }

            if ($clarity !== 'all' && $rowClarity !== $clarity) {
                continue;
            }

            if (
                $skinType !== 'all' &&
                $rowType !== strtolower($skinType)
            ) {
                continue;
            }

            $records[] = $row;
        }

        $pages = max(1, (int) ($report['pages'] ?? 1));

        $page++;

    } while ($page <= $pages);

    /* ======================================
       CALCULATE FILTERED TOTALS
    ====================================== */

    $total = count($records);

    $methods = ['guided' => 0, 'manual' => 0];

    $clarities = [
        'clear' => 0,
        'ambiguous' => 0,
        'insufficient' => 0
    ];

    $types = [];

    foreach ($records as $row) {

        $m = strtolower(
            (string) ($row['assessment_method'] ?? '')
        );

        $c = strtolower(
            (string) ($row['clarity'] ?? '')
        );

        $type = trim(
            (string) ($row['skin_type_label'] ?? '')
        ) ?: 'Undetermined';

        if (isset($methods[$m])) {
            $methods[$m]++;
        }

        if ($m === 'guided') {
            if (isset($clarities[$c])) {
                $clarities[$c]++;
            }

            $types[$type] = ($types[$type] ?? 0) + 1;
        }
    }

    ksort($types);

    $guided = $methods['guided'];

    /* ======================================
       DOWNLOAD HEADERS
    ====================================== */

    header('Content-Type: text/csv; charset=UTF-8');

    header(
        'Content-Disposition: attachment; filename="' .
        'purevia-quiz-analytics-' . $from .
        '-to-' . $to . '.csv"'
    );

    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');

    $out = fopen('php://output', 'w');

    if ($out === false) {
        exit('Unable to create CSV.');
    }

    fwrite($out, "\xEF\xBB\xBF");

    $write = static function (array $row) use ($out): void {
        $safe = array_map(
            static function ($value): string {
                $value = (string) ($value ?? '');
                return preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $value)
                    ? "'" . $value
                    : $value;
            },
            $row
        );
        fputcsv($out, $safe);
    };

    $percent = static function (int $count, int $base): string {
        return $base > 0
            ? number_format($count * 100 / $base, 2) . '%'
            : '0.00%';
    };

    /* ======================================
       SECTION 1: REPORT OVERVIEW
    ====================================== */

    $write(['PUREVIA QUIZ ANALYTICS REPORT']);
    $write(['Report From', $from]);
    $write(['Report To', $to]);
    $write(['Method Filter', ucfirst($method)]);
    $write(['Clarity Filter', ucfirst($clarity)]);
    $write(['Skin Type Filter', ucfirst($skinType)]);

    $write([]);
    $write(['ASSESSMENT OVERVIEW', 'COUNT']);

    $write(['Total Assessments', $total]);
    $write(['Guided Assessments', $methods['guided']]);
    $write(['Manual Assessments', $methods['manual']]);

    /* ======================================
       SECTION 2: ASSESSMENT METHODS
    ====================================== */

    $write([]);
    $write(['ASSESSMENT METHOD SUMMARY']);
    $write(['Method', 'Count', 'Percentage']);

    foreach ($methods as $name => $count) {
        $write([
            ucfirst($name),
            $count,
            $percent($count, $total)
        ]);
    }

    /* ======================================
       SECTION 3: SKIN TYPE RESULTS
    ====================================== */

    $write([]);
    $write(['SKIN TYPE RESULTS']);
    $write(['Skin Type', 'Count', 'Percentage']);

    foreach ($types as $type => $count) {
        $write([
            $type,
            $count,
            $percent($count, $guided)
        ]);
    }

    /* ======================================
       SECTION 4: RESULT CLARITY
    ====================================== */

    $write([]);
    $write(['GUIDED RESULT CLARITY']);
    $write(['Clarity', 'Count', 'Percentage']);

    foreach ($clarities as $name => $count) {
        $write([
            ucfirst($name),
            $count,
            $percent($count, $guided)
        ]);
    }

    /* ======================================
       SECTION 5: CUSTOMER ASSESSMENTS
    ====================================== */

    $write([]);
    $write(['DETAILED CUSTOMER ASSESSMENTS']);

    $write([
        'Assessment ID',
        'Assessment Date',
        'Customer Name',
        'Method',
        'Skin Type',
        'Result Clarity'
    ]);

    
foreach ($records as $row) {

    $customerName = trim(
        (string) ($row['customer'] ?? '')
    );

    $skinTypeResult = trim(
        (string) ($row['skin_type_label'] ?? '')
    );

    $write([
        $row['id'] ?? '',
        $row['created_at'] ?? '',

        $customerName !== ''
            ? $customerName
            : 'Unknown / Deleted Account',

        ucfirst(
            (string) ($row['assessment_method'] ?? '')
        ),

        $skinTypeResult !== ''
            ? $skinTypeResult
            : 'Undetermined',

        ucfirst(
            (string) ($row['clarity'] ?? '')
        )
    ]);
}


    if (!$records) {
        $write(['No matching assessments']);
    }

    $write([]);
    $write([
        'Note',
        'Clear results describe questionnaire clarity, not medical certainty.'
    ]);

    fclose($out);

    // CRITICAL: Do not print webpage HTML in CSV.
    exit;
}

/* ==========================================
   EXISTING QUIZ ANALYTICS PAGE
========================================== */

$pageTitle = 'Quiz Analytics';
$rangeError = '';


// LOAD QUIZ ANALYTICS EXPORT CSS
$saStyles = ['quiz-analytics-export'];


try{[$from,$to,$until]=QuizAnalytics::dates($_GET);}catch(InvalidArgumentException $e){$rangeError=$e->getMessage();[$from,$to,$until]=QuizAnalytics::dates([]);}
$all=($_GET['view']??'')==='all';$report=QuizAnalytics::report($conn,$from,$until,max(1,(int)($_GET['page']??1)),$all?25:10);$t=$report['totals'];
$guidedPercent=$t['total']?round($t['guided']/$t['total']*100):0;$clearPercent=$t['guided']?round($t['clear_count']/$t['guided']*100):0;
$clarityClear=$t['guided']?$t['clear_count']/$t['guided']*100:0;$clarityAmbiguous=$t['guided']?$t['ambiguous']/$t['guided']*100:0;
require_once (PROJECT_ROOT . '/app/Models/skin-questions.php');
$saConfig=['questions'=>skinQuestions(),'concerns'=>AssessmentQueries::querySkinConcerns2($conn)->fetch_all(MYSQLI_ASSOC),'ingredients'=>AssessmentQueries::queryIngredients($conn)->fetch_all(MYSQLI_ASSOC)];
require (PROJECT_ROOT . '/app/Controllers/layouts/_header.php');
?>
<?php
$quizSkinTypes = AssessmentQueries::querySkinTypes2($conn)->fetch_all(MYSQLI_ASSOC);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/quiz-analytics/quiz-analytics.php';
