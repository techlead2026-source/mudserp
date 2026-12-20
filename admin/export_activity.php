<?php
     include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Downloaded: Activity Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 

if (!empty($_GET['t_date'])) {
    $t_date = $_GET['t_date']; // Assume t_date is in 'YYYY-MM-DD' format
} else {
    $t_date = date('Y-m-d'); // Use current date if t_date is not set
}

$aaa = "DATE(timestamp) = '$t_date'";
	 					  
	  $qry_logs="select * from mudsborg_activities.user_activity where company_id='".$_SESSION['company_id']."' and $aaa order by id DESC";
      $rs_logs = mysql_query($qry_logs) or die (mysql_error());
	   $access_logs = '';
	  while($row_log = mysql_fetch_assoc($rs_logs))
	  {
			$qry_user="select name from user where userid='".$row_log['user_id']."'";
			$rs_user=mysql_query($qry_user);
			$row_user=mysql_fetch_assoc($rs_user);
			$user_name=$row_user['name'];
		  
		  $date = date('h:i:sa d-m-Y', strtotime($row_log['timestamp']));
		  $access_logs .="<b>IP Address: </b>".$row_log['ip_address'].", <b>User ID: </b>".$row_log['user_id'].", <b>User Name: </b>".$user_name.",<b> Time: </b>".$date.",<b> Activity:</b>".$row_log['action_performed']."<br>";
	  }
	 

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Activity Logs";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "text/plain";
 $file_ending = "txt";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=User Access Logs .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

echo $_SESSION['company']."\r\n";
echo "\t\t\t".$title."\r\n";
$access_logs = str_replace("<br>","\r\n",$access_logs);
$access_logs = str_replace("<b>","",$access_logs);
$access_logs = str_replace("</b>","",$access_logs);
echo $access_logs;


?>



<?php
}
?>