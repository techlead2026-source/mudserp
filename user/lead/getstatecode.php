<?php
$stateId = $_GET['state_id'];

include_once('chklogin.php');
if ($val == 1) {
    $qry = "SELECT state_code FROM states WHERE sno = '" . $stateId . "'";
    $res = mysql_query($qry, $db) or die(mysql_error($db));

    if ($row = mysql_fetch_assoc($res)) {
        echo $row['state_code'];
    } else {
        echo "";
    }

    mysql_close($db);
}
?>
