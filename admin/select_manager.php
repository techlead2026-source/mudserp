<?php 

require_once('../config.php');
$q = $_REQUEST['q'];

    
    
	$manager='<option value="">Select Reporting Manager</option>';
    if($q==4)
	{
	$qry_level4="select name,userid from user where userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
    while($row_level4=mysql_fetch_array($rs_level4))
	{
	$manager .='<option value="'.$row_level4['name'].'">'.$row_level4['name'].'</option>';
	}
	}
	elseif($q==3)
	{
	$qry_level4="select name from user where userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
	$row_level4=mysql_fetch_array($rs_level4);
	$name=$row_level4['name'];
	
	$qry_level3="select name from user where manager='".$name."' and company_id='".$_SESSION['company_id']."'   ORDER BY `name` ASC";
    $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
    while($row_level3=mysql_fetch_array($rs_level3))
	{
	$manager .='<option value="'.$row_level3['name'].'">'.$row_level3['name'].'</option>';
	}
	}
	elseif($q==2)
	{
	$qry_level4="select name from user where userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
	$row_level4=mysql_fetch_array($rs_level4);
	$name=$row_level4['name'];
	
	$qry_level3="select name from user where manager='".$name."' and company_id='".$_SESSION['company_id']."'";
    $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
    $i=1;
	$userid='';
	while($row_level3=mysql_fetch_array($rs_level3))
	{
	if($i==1)
	{
	$userid .="'".$row_level3['name']."'";
	}
	else{
	$userid .= ','."'".$row_level3['name']."'";
	}
	$i++;
	}
	
	//echo $userid;
	
	$qry_level2="select name from user where manager IN (".$userid.") and company_id='".$_SESSION['company_id']."'   ORDER BY `name` ASC";
    $rs_level2=mysql_query($qry_level2) or die(mysql_error($db));
    while($row_level2=mysql_fetch_array($rs_level2))
	{
	$manager .='<option value="'.$row_level2['name'].'">'.$row_level2['name'].'</option>';
	}
	
	}
	echo $manager;
	

?>



