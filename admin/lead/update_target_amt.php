<?php
include_once('chklogin.php');

include_once('target_sync_function.php');

// $sno = $_POST['sno'];

// $fixed_target_amt = (float)$_POST['fixed_target_amt'];
// $variable_target_amt = (float)$_POST['variable_target_amt'];
// $target_amt = (float)$_POST['target_amt'];

// $qry = "UPDATE emp_target 
// SET 
// fixed_target_amt = '$fixed_target_amt',
// variable_target_amt = '$variable_target_amt',
// target_amt = '$target_amt'
// WHERE sno = '$sno'";

// mysqli_query($conn, $qry);

// echo "Updated";





/*
|--------------------------------------------------------------------------
| GET POST DATA
|--------------------------------------------------------------------------
*/

$sno = isset($_POST['sno'])
    ? (int)$_POST['sno']
    : 0;

$fixed_target_amt = isset($_POST['fixed_target_amt'])
    ? (float)$_POST['fixed_target_amt']
    : 0;

$variable_target_amt = isset($_POST['variable_target_amt'])
    ? (float)$_POST['variable_target_amt']
    : 0;


/*
|--------------------------------------------------------------------------
| CALCULATE TOTAL SERVER SIDE
|--------------------------------------------------------------------------
|
| JS se target_amt aane par depend mat karo.
|
*/

$target_amt = $fixed_target_amt + $variable_target_amt;


/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if ($sno <= 0)
{
    echo json_encode(array(
        'status' => false,
        'message' => 'Invalid target id'
    ));

    exit;
}


/*
|--------------------------------------------------------------------------
| UPDATE NS3 TARGET
|--------------------------------------------------------------------------
*/

$qry = "
    UPDATE emp_target
    SET
        fixed_target_amt    = '".$fixed_target_amt."',
        variable_target_amt = '".$variable_target_amt."',
        target_amt          = '".$target_amt."'
    WHERE sno = '".$sno."'
      AND company_id = '".$_SESSION['company_id']."'
    LIMIT 1
";

if (!mysqli_query($conn, $qry))
{
    echo json_encode(array(
        'status' => false,
        'message' => 'Target update failed',
        'error' => mysqli_error($conn)
    ));

    exit;
}


/*
|--------------------------------------------------------------------------
| SYNC UPDATED TARGET TO NS9
|--------------------------------------------------------------------------
*/

$sync_result = sync_target_to_ns9($sno);


/*
|--------------------------------------------------------------------------
| RESPONSE
|--------------------------------------------------------------------------
*/

echo json_encode(array(
    'status' => true,
    'message' => 'Target updated',
    'target_id' => $sno,
    'target_amt' => $target_amt,
    'ns9_sync' => $sync_result ? true : false
));

?>