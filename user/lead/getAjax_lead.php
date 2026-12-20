<?php 

include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
echo $_POST['remark'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Service===--------------
{
	$qry_email="select * from services where service='".$_POST['service']."' and sno<>'".$_POST['serid']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		$query1="update services set service='".mysql_real_escape_string($_POST['service'])."',category='".mysql_real_escape_string($_POST['category'])."', remark='".mysql_real_escape_string($_POST['remark'])."' where sno='".$_POST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{echo "Service (".$_POST['service'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This service is already exists, use another email";  
	}
}
?>