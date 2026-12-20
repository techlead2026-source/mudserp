

<?php
$q = $_REQUEST['q'];

include_once('chklogin.php');
	if ($val==1)
     {


		$admin_level="select userid from user where level = 'admin' AND company_id='".$_SESSION['company_id']."'";
    	$admin_level=mysql_query($admin_level) or die(mysql_error($db));
    	while($rowAL=mysql_fetch_array($admin_level)){
			$useridAdmin = $rowAL['userid'];
		}


		 
		 $manager='<option value="">-- Select Name --</option>';
    if($q==4)
	{
	$qry_level4="select name,userid from user where userid='".$useridAdmin."' and company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
    while($row_level4=mysql_fetch_array($rs_level4))
	{
	$manager .='<option value="'.$row_level4['name'].'">'.$row_level4['name'].'</option>';
	}
	}
    elseif($q==5)
	{
	echo $qry_level4="select * from user where company='".$_SESSION['company']."' and (level='distributor')";
        $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
        while($row_level4=mysql_fetch_array($rs_level4))
            {
            $manager .='<option value="'.$row_level4['name'].'">'.$row_level4['name'].'</option>';
            }
	}
	elseif($q==3)
	{
	$qry_level4="select name from user where userid='".$useridAdmin."' and company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
	$row_level4=mysql_fetch_array($rs_level4);
	$name=$row_level4['name'];
	
	$qry_level3="select name from user where manager='".$name."' and company_id='".$_SESSION['company_id']."'";
    $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
    while($row_level3=mysql_fetch_array($rs_level3))
	{
	$manager .='<option value="'.$row_level3['name'].'">'.$row_level3['name'].'</option>';
	}
	}
	elseif($q==2)
	{
	$qry_level4="select name from user where userid='".$useridAdmin."' and company_id='".$_SESSION['company_id']."'";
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
	
	$qry_level2="select name from user where manager IN (".$userid.") and company_id='".$_SESSION['company_id']."'";
    $rs_level2=mysql_query($qry_level2) or die(mysql_error($db));
    while($row_level2=mysql_fetch_array($rs_level2))
	{
	$manager .='<option value="'.$row_level2['name'].'">'.$row_level2['name'].'</option>';
	}
	
	}
	
	
	elseif($q==1)
	{
	$qry_level4="select name from user where userid='".$useridAdmin."' and company_id='".$_SESSION['company_id']."'";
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
	
	$qry_level2="select name from user where manager IN (".$userid.") and company_id='".$_SESSION['company_id']."'";
    $rs_level2=mysql_query($qry_level2) or die(mysql_error($db));
	$j=1;
	$userid1='';
	while($row_level2=mysql_fetch_array($rs_level2))
	{
	if($j==1)
	{
	$userid1 .="'".$row_level2['name']."'";
	}
	else{
	$userid1 .= ','."'".$row_level2['name']."'";
	}
	$j++;
	}
	
	
	
	
	$qry_level1="select name from user where manager IN (".$userid1.") and company_id='".$_SESSION['company_id']."'";
    $rs_level1=mysql_query($qry_level1) or die(mysql_error($db));
    while($row_level1=mysql_fetch_array($rs_level1))
	{
	$manager .='<option value="'.$row_level1['name'].'">'.$row_level1['name'].'</option>';
	}
	
	}
	
	echo $manager;
	
mysql_close($db);
	 }
?>

