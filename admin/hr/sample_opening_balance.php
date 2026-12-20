<?php
include_once('chklogin.php');
     if ($val==1)
     {
$aaa =  "company='".$_SESSION['company']."'";  
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
    $title = "Employee List";
   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Employee List .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0"); 
        $qrytrans="select * from employee where ".$aaa;
        $result1=  mysql_query($qrytrans);  
         $a = mysql_num_rows($result1);	  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
        echo "S.No" ."\t". "Employee Code/ID" ."\t". "Name \t Date \t CL \t PL \t SL \t LWP \t PAL \t MAL\n";
      while ($rowtrans = mysql_fetch_array($result1))
        {  	                          
	 echo $rowtrans['sno']."\t".$rowtrans['eid']."\t".$rowtrans['name']."\t".date('Y-m-d')."\t \t \t \t \t \t \t\n";
     
   }
 
   }
   ?>