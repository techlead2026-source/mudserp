<?php
     include_once('chklogin.php');
     if ($val==1){

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right'){
       
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Lead Details";


   $file_type = "vnd.ms-excel";
 $file_ending = "xls";


HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Lead data .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0"); 

?>
<?php


function cleanData($str) {

    $str = str_replace('"', '""', $str);
    return '"' . $str . '"';
}


// === SEARCH
$s_date = date('Y-m-d',strtotime($_REQUEST['from_date']));
if(isset($_REQUEST['e_date'])){
    $e_date = date('Y-m-d',strtotime($_REQUEST['to_date']));
}else{
    $e_date = date('Y-m-d');
}

$aaa = "company='".$_SESSION['company']."' and date(date) between '$s_date' and '$e_date'";







$qrytrans = "
SELECT t1.*
FROM lead_logs_trans t1
WHERE $aaa
AND (
    SELECT COUNT(*)
    FROM lead_logs_trans t2
    WHERE t2.lead_id = t1.lead_id
    AND t2.sno >= t1.sno
) <= 2
ORDER BY t1.lead_id, t1.sno DESC
";




$result1 = mysql_query($qrytrans);
echo $_SESSION['company']."\n";
// echo "\t\t\t".$title."\n";  


echo "SNo" ."\t". "Lead ID" ."\t". "Tracking ID" ."\t". "Sales Person" ."\t". "Comment" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
    $comment = str_replace(
        array("<br>", "<br/>", "<br />", "\r", "\n", "\t"),
        " ",
        $rowtrans['comment']
    );
	
	$name = display_usernamebyuserid($rowtrans['user_id']); 

    echo cleanData($i) . "\t" . 
         cleanData($rowtrans['lead_id']) . "\t" .
         cleanData($rowtrans['sno']) . "\t" .
         cleanData($name) . "\t" .
         cleanData($comment) . "\n";

    $i++; 
}

?>



<?php
}
}
?>


