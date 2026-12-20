<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	
	 
	
	
		if(isset($_POST['update'])){//to run PHP script on submit
if(!empty($_POST['check_list'])){
// Loop to store and display values of individual checked checkbox.
$i=0;
$qry5="select * from account_type where sno='".$_POST['acc_t']."'";
      $rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
      $row5 = mysql_fetch_assoc($rs5);
foreach($_POST['check_list'] as $selected){
	
	

	$query3 = "update profit_loss set acc_name='".mysql_real_escape_string($_POST['acc_n'])."', acc_type='".mysql_real_escape_string($row5['name'])."' where sno ='".$selected."' and company='".$_SESSION['company']."'";
			 //echo $query3;
	$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
}

}
}
echo "<script>alert('Account Fund Successfully Allocated');</script>";
echo "<script>window.location='acc_fund.php?p=1'</script>";
	  
	  
		 }	 
	
	 ?>




