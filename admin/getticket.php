<!DOCTYPE html>
<html>
<head>

</head>
<body>

<?php
$q = $_REQUEST['q'];

include_once('chklogin.php');
if ($val==1)
     {

        $qrytransv = "select * from customer where contact ='".$q."' and company_id='" . $_SESSION['company_id'] . "'";

  $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));


		$qryser="select * from stage_master_status WHERE cust_email = '".$rstransv['email']."' and company_id='".$_SESSION['company_id']."'";
      $rsser = mysql_query($qryser,$db) or die (mysql_error($db));

      $ticket_list='<option value="">-- Select Ticket --</option>';
	  while($rowser = mysql_fetch_assoc($rsser))
      {

        if (strlen($rowser['sub_ticket'] > 3)) {
        $ticket = $rowser['sub_ticket'];
      }else{
        $ticket = $rowser['cust_id'].$rowser['sub_ticket'];
      }
          $ticket_list.='<option value="'.$rowser['cust_id'].'">'.$ticket.'</option>';
	  }
	 

echo $ticket_list;

mysql_close($db);
	 }
?>
</body>
</html>
