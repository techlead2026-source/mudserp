<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$emp_id=$_REQUEST['emp_id'];
$q=$_REQUEST['emp_level'];
 $qryuser_34_q="select * from user where userid='".$emp_id."' and company='".$company."'";
$qryuser_34 = mysql_query($qryuser_34_q) or die (mysql_error($db));
$check4 = mysql_num_rows($qryuser_34);
if($check4 == 1)
    {
    if($q==4)
	{
            $qry_level4="select name from user where userid='".$company."' ";
            $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
            while($row_level4=mysql_fetch_array($rs_level4))
            {
                 $rowlead_3[] = array('name'=>$row_level4['name']);
//                $rowlead_3[] = $row_level4;
            }
	}
    elseif($q==5)
	{
	 $qry_level4="select name from user where company='".$company."' and (level='distributor')";
        $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
        while($row_level4=mysql_fetch_array($rs_level4))
            {
             $rowlead_3[] = array('name'=>$row_level4['name']);
//            $manager .='<option value="'.$row_level4['name'].'">'.$row_level4['name'].'</option>';
            }
	}
	elseif($q==3)
	{
            $qry_level4="select name from user where userid='".$company."'";
            $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
            $row_level4=mysql_fetch_array($rs_level4);
            $name=$row_level4['name'];
            $qry_level3="select name from user where manager='".$name."' and company='".$company."'";
            $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
            while($row_level3=mysql_fetch_array($rs_level3))
                {
                 $rowlead_3[] = array('name'=>$row_level3['name']);
                }
	}
	elseif($q==2)
	{
	$qry_level4="select name from user where userid='".$company."' and company='".$company."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
	$row_level4=mysql_fetch_array($rs_level4);
	$name=$row_level4['name'];
	
	$qry_level3="select name from user where manager='".$name."' and company='".$company."'";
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
	
	$qry_level2="select name from user where manager IN (".$userid.") and company='".$company."'";
    $rs_level2=mysql_query($qry_level2) or die(mysql_error($db));
    while($row_level2=mysql_fetch_array($rs_level2))
	{
        $rowlead_3[] = array('name'=>$row_level2['name']);
//	$manager .='<option value="'.$row_level2['name'].'">'.$row_level2['name'].'</option>';
	}
	
	}
	
	
	elseif($q==1)
	{
	$qry_level4="select name from user where userid='".$company."' and company='".$company."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
	$row_level4=mysql_fetch_array($rs_level4);
	$name=$row_level4['name'];
	
	$qry_level3="select name from user where manager='".$name."' and company='".$company."'";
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
	
	$qry_level2="select name from user where manager IN (".$userid.") and company='".$company."'";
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
	
	
	
	
	$qry_level1="select name from user where manager IN (".$userid1.") and company='".$company."'";
    $rs_level1=mysql_query($qry_level1) or die(mysql_error($db));
    while($row_level1=mysql_fetch_array($rs_level1))
	{
         $rowlead_3[] = array('name'=>$row_level1['name']);
//	$manager .='<option value="'.$row_level1['name'].'">'.$row_level1['name'].'</option>';
	}
	
	}
//	echo $manager;
 echo json_encode($rowlead_3);
}
else{
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
 

