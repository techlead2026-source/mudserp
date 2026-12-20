<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');


// die;
        $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$_SESSION['user_id']."'";
	  $qryuser="select userid from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $userid .= ','."'".$rowuser['userid']."'";
	  }
        $aaa = '';
        if ($_REQUEST['L_id']) {
            $aaa .= "lead_id='" . $_REQUEST['L_id'] . "'  ";
        }
        if ($_REQUEST['s_date']) {
            $aaa .= "date >= '" . $_REQUEST['s_date'] . "' AND date <= '" . $_REQUEST['e_date'] . "'  ";
        }
      if (!empty($aaa)) {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "' AND $aaa order by sno DESC";
    } else {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "'  order by sno DESC";
    }
		 
		//echo $userid;	  
	  // $qrytra="select * from lead_logs_trans where company='".$_SESSION['company']."' order by sno";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
	   $chat_logs = '';
	  while($row_log = mysql_fetch_assoc($rstr))
	  {
			$qry_user="select name from user where userid='".$row_log['user_id']."'";
			$rs_user=mysql_query($qry_user);
			$row_user=mysql_fetch_assoc($rs_user);
			$user_name=display_usernamebyuserid($row_user['name']);
	$qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
    $row_lead = mysql_fetch_assoc($rs_lead);		
		  $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
		  $chat_logs .="<b>Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br>".$row_log['comment']."<br><br>";
	  }

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "All Lead Logs";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "text/plain";
 $file_ending = "txt";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=All Lead Logs .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

echo $_SESSION['company']."\r\n";
echo "\t\t\t".$title."\r\n";
$chat_logs = str_replace("<br>","\r\n",$chat_logs);
$chat_logs = str_replace("<b>","",$chat_logs);
$chat_logs = str_replace("</b>","",$chat_logs);
echo $chat_logs;


?>



<?php
}
?>