<?php
 	include_once('chklogin.php');
	//-- ******************* Start : Apply Claim Form Submitting *************** --
	if(isset($_POST['info']))
    {
    	$qryemp = "select * from employee where name='".$_POST['info']."' and p_type='Internal' and company='".$_SESSION['company']."'";
    	$rsemp  = mysql_query($qryemp, $db) or die (mysql_error($db));
    	$rowemp = mysql_fetch_assoc($rsemp);
    	$rowemp = (array) $rowemp;
    	print_r( json_encode($rowemp));
    }
    //-- ******************* End : Apply Claim Form Submitting *************** --
    //-- $qrytra="select * from employee where p_type='Internal' and company='".$_SESSION['company']."'";
 ?>