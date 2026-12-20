<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload']))
         {
    
	$filename=$_FILES["file"]["tmp_name"];
	$target_file = basename($_FILES["file"]["name"]);
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	if($FileType != "csv") {
           
    echo"<script>alert('Sorry, only csv files are allowed.');history.back();</script>";
    
}
	elseif($_FILES["file"]["size"] > 0)
    {
            
	$file = fopen($filename, "r");
	$count = 0; 
	while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
{
	$count++;                                     

    if($count>1){
         
	$qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
		if($emapData[4]=='')
            {
		$date = '';
            }
            else {
                $date = strtotime($emapData[4]);
		$date = date("Y-m-d",$date);
            }
            
            if($emapData[5]=='')
            {
		$next_call = '';
            }
            else {
		$next_call = strtotime($emapData[5]);
		$next_call = date("Y-m-d",$next_call);
            }
            
$query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,contact,email,date,next_call,address,remark,company) 
	values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."','".$rowuser['name']."','".$rowuser['name']."',
		'".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."','".mysql_real_escape_string($date)."',
		'".mysql_real_escape_string($next_call)."','".mysql_real_escape_string($emapData[6])."','".mysql_real_escape_string($emapData[7])."','".$_SESSION['company']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

	}
}
 print'<script>alert("Leads successfully added");window.location="lead.php?p=1";</script>';  
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?><?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

