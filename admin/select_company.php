<?php 

require_once('../config.php');
$q = $_REQUEST['q'];

    $qry_company="select company,company_id from user where userid='".$_SESSION['user_id']."' and company_id='".$q."'";
    $rs_company=mysql_query($qry_company) or die(mysql_error($db));
    $row_company=mysql_fetch_array($rs_company);
    
    	
	$_SESSION['company']=$row_company['company'];
    $_SESSION['company_id']=$row_company['company_id'];
	
	$hour = time() + 36000;
	setcookie('company', $row_company['company'], $hour); 
	setcookie('company_id', $row_company['company_id'], $hour); 

?>



