<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
    
    date_default_timezone_set('Asia/Calcutta');
	$HOST = 'localhost';
    $USER = 'gsumer';
    $PASS = 'Kp_Sumer@09876';
    $db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
    mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

    ?>