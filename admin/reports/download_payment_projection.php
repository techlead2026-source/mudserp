<?php

/*
|--------------------------------------------------------------------------
| Download Expected Payment Projection
|--------------------------------------------------------------------------
| Existing payment_projection.php ka same calculated report use hoga.
| Isliye calculation duplicate nahi karni padegi.
|--------------------------------------------------------------------------
*/

ob_start();


/*
|--------------------------------------------------------------------------
| Force Normal Report Processing
|--------------------------------------------------------------------------
*/

$_GET['submit'] = 1;


/*
|--------------------------------------------------------------------------
| Remove Download Flag Before Loading Report
|--------------------------------------------------------------------------
*/

if (isset($_GET['download'])) {
    unset($_GET['download']);
}


/*
|--------------------------------------------------------------------------
| Load Existing Report
|--------------------------------------------------------------------------
*/

include 'payment_projection.php';


/*
|--------------------------------------------------------------------------
| Capture Full Generated HTML
|--------------------------------------------------------------------------
*/

$html = ob_get_clean();


/*
|--------------------------------------------------------------------------
| Extract Expected Payment Projection Table
|--------------------------------------------------------------------------
*/

$tableHtml = '';

if (
    preg_match(
        '/<table[^>]*class=["\'][^"\']*table-hover[^"\']*table-bordered[^"\']*["\'][^>]*>.*?<\/table>/is',
        $html,
        $matches
    )
) {
    $tableHtml = $matches[0];
}


/*
|--------------------------------------------------------------------------
| No Table Found
|--------------------------------------------------------------------------
*/

if ($tableHtml == '') {
    die('Unable to generate payment projection report.');
}


/*
|--------------------------------------------------------------------------
| Excel File Name
|--------------------------------------------------------------------------
*/

$assignTo = isset($_GET['assign_to'])
    ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['assign_to'])
    : 'all';

$selectYear = isset($_GET['select_year'])
    ? preg_replace('/[^0-9]/', '', $_GET['select_year'])
    : date('Y');


$fileName = 'Expected_Payment_Projection_' .
            $assignTo . '_' .
            $selectYear . '.xls';


/*
|--------------------------------------------------------------------------
| Excel Download Headers
|--------------------------------------------------------------------------
*/

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');

header(
    'Content-Disposition: attachment; filename="' .
    $fileName .
    '"'
);

header('Pragma: no-cache');
header('Expires: 0');


/*
|--------------------------------------------------------------------------
| Excel HTML
|--------------------------------------------------------------------------
*/

echo '
<html>

<head>

<meta http-equiv="Content-Type"
      content="text/html; charset=UTF-8">

<style>

table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    border: 1px solid #000000;
    padding: 6px;
    text-align: right;
}

th {
    background: #eeeeee;
    font-weight: bold;
}

th:first-child,
th:nth-child(2),
td:first-child,
td:nth-child(2) {
    text-align: left;
}


/*
|--------------------------------------------------------------------------
| Excel Text Color Fix
|--------------------------------------------------------------------------
| payment_projection.php ke original HTML me kuch labels white color
| inherit kar rahe the. Excel me white background ki wajah se text
| visible nahi ho raha tha.
|--------------------------------------------------------------------------
*/

table td,
table th,
table td *,
table th * {
    color: #000000 !important;
}


/*
|--------------------------------------------------------------------------
| Links / Span / Strong Text Fix
|--------------------------------------------------------------------------
*/

table span,
table strong,
table b,
table a,
table label {
    color: #000000 !important;
}

</style>

</head>


<body>

<h3 style="color:#000000;">
    Expected Payment Projection
</h3>

' . $tableHtml . '

</body>

</html>
';

exit;

?>