<?php
   include_once('chklogin.php');
     if ($val==1)
     {
		  visited($_SERVER['REMOTE_ADDR'], 'Downloaded:Human Resource/Employee On roll download', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
		  
$aaa =  $_POST['down_data'];
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
    $title = "Employee List";

   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Employee List .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
?>
<?php
//      $qrytrans="select * from `leave` where ".$aaa." order by id limit $s,15";
//  $qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."' order by id";
        $qrytrans="select * from employee where ".$aaa;
        $result1=  mysql_query($qrytrans);  
        // echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';        
         $a = mysql_num_rows($result1);	  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
         echo $_SESSION['company']."\n";
     echo " \t   \t ".$title."\n";


  echo "S.No  \t Name \t Full Name \t DOB \t Gender \t Reporting Manager \t Job Type \t Date Of Joining \t Mobile No \t Emgcy Contact Person \t Emgcy Contact Number \t Employee Code \t Designation \t Department \t Grade \t Location \t Basic Salary \t HRA  \t Education Allowance \t Transport Allowance \t Medical Allowance \t Compensatory Allowance \t Special Allowance  \t Father Name \t Email \t status \t Confirmation Date \t Pan Number \t ESI Number \t company\n";
    $i=1; 
      while ($rowtrans = mysql_fetch_array($result1))
        {  
	                          
	 echo $i." \t ".$rowtrans['name']." \t ".$rowtrans['full_name']." \t ".$rowtrans['dob']." \t ".$rowtrans['gender']." \t ".$rowtrans['report_to']." \t ".$rowtrans['p_type']." \t ".$rowtrans['join_date']." \t ".$rowtrans['contact']." \t ".$rowtrans['e_name']." \t ".$rowtrans['e_contact']." \t ".$rowtrans['eid']." \t ".$rowtrans['designation']." \t ".$rowtrans['department']." \t ".$rowtrans['grade']." \t ".$rowtrans['location']." \t ".$rowtrans['b_salary']." \t ".$rowtrans['hra']." \t ".$rowtrans['ea']." \t ".$rowtrans['ta']." \t ".$rowtrans['emp_tBouns']." \t ".$rowtrans['emp_tCompensatory']." \t ".$rowtrans['emp_tVehicle_maintenance']." \t ".$rowtrans['f_name']." \t ".$rowtrans['email']." \t ".$rowtrans['status']." \t ".$rowtrans['confirmation_date']." \t ".$rowtrans['pf']." \t ".$rowtrans['esi']." \t ".$rowtrans['company']."\n";

    $i++; 
     
   }

   ?>



   <?php
   }
   ?>