<!DOCTYPE html> 
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	
	 
	 if (isset($_POST['submit']))
         {
			 
			 $qry5="select * from account_type where sno='".$_POST['acc_t']."'";
      $rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
      $row5 = mysql_fetch_assoc($rs5);
    	
$query1="insert into profit_loss (date,acc_type,acc_name,amount,company) 
	values ('".mysql_real_escape_string($_POST['s_date'])."','".mysql_real_escape_string($row5['name'])."',
		'".mysql_real_escape_string($_POST['acc_n'])."' ,'".mysql_real_escape_string($_POST['acc_blnc'])."','".mysql_real_escape_string($_SESSION['company'])."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

    print'<script>alert ("Account Note Added Successfully");</script>';  
	print'<script>window.location="acc_chart.php?p=1";</script>';
	

 
}

}
	 ?>
