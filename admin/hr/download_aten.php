<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
    $title = "Attendance Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Attendance Details .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
?>
<?php

////========================////
if (isset($_REQUEST['submit'])) {
   $sDate = date('Y-m-d',strtotime($_REQUEST['s_date']));  
   $eDate = isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != NULL ? date('Y-m-d',strtotime($_REQUEST['e_date'])) : date('Y-m-d');                                        
   $aaa="";
   if($sDate){
      $aaa .= "(date between '" . $sDate . "' and '" . $eDate . "') and ";
   }
   if($_REQUEST['empname']){
      $aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
   }
   if($_REQUEST['empcode']){
      $aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
   } 
   $aaa .= "company_id='" . $_SESSION['company_id'] . "'";
} elseif (isset($_REQUEST['c_search'])) {
   $aaa = "(empid like '%" . $_REQUEST['keyword'] . "%' or name like '%" . $_REQUEST['keyword'] . "%' or date like '%" . $_REQUEST['keyword'] . "%' or punch_in like '%" . $_REQUEST['keyword'] . "%' or punch_out like '%" . $_REQUEST['keyword'] . "%'  or work_hour like '%" . $_REQUEST['keyword'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
} else {
   $to_day =date('Y-m-d');
   $aaa = "company_id='" . $_SESSION['company_id'] . "' and date='".$to_day."'";
}

$qrytrans="select * from `attendance` where $aaa";



//// ======================////


			  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
         echo $_SESSION['company']."\n";
     echo "\t\t\t".$title."\n";


  echo "sno" ."\t". "EMP.ID" ."\t". "NAME" ."\t". "Designation" ."\t". "DATE" ."\t". "PUNCH-IN" ."\t". "PUNCH-OUT" ."\t". "WORK HOUR"."\n";
    $i=1; 
      while ($rowtrans = mysql_fetch_array($result1))
{
	$qry_desig = "select designation from employee where eid ='".$rowtrans['empid']."'";
								$rs_desig = mysqli_fetch_assoc(mysqli_query($conn,$qry_desig));
								
	 echo $i."\t".$rowtrans['empid']."\t".$rowtrans['name']."\t".$rs_desig['designation']."\t".$rowtrans['date']."\t".$rowtrans['punch_in']."\t".$rowtrans['punch_out']."\t".$rowtrans['work_hour']."\n";

    $i++; 
     
   }

   ?>



   <?php
   }
   ?>