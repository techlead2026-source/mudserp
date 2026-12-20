<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload']))
         {
			 visited($_SERVER['REMOTE_ADDR'], 'Uploaded:Human Resource/Leave Opening Balance', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    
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
        $count_2=0;
	while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
{
//            print_r($emapData);
            $count++;     
            

    if($count>1){
         
        $emp_id = $emapData[0]; 
         if($emapData[3]=='')
        {
            $leave_months = date('Y-m-d');
        }
        else {
            $date = strtotime($emapData[3]);
            $leave_months = date("Y-m-d",$date);
        }
        $cl = $emapData[4];
        $pl = $emapData[5];
        $sl = $emapData[6];
        $lwp = $emapData[7];
        $pal = $emapData[8];
        $mal = $emapData[9];
        ####$sq_ins="INSERT INTO `leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','$cl', '', '$pl', '', '$sl', '', '$lwp', '', '$pal', '', '$mal', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        $sq_ins="INSERT INTO `leave_details` (`emp_id`, `cl_cr`, `pl_cr`, `sl_cr`, `lwp_cr`, `pal_cr`, `mal_cr`, `company_id`,`leave_months`, `add_date`) 
                 VALUES ('".$emp_id."','".$cl."', '".$pl."', '".$sl."', '".$lwp."', '".$pal."', '".$mal."', '".$_SESSION['company_id']."','".$leave_months."',CURRENT_TIMESTAMP);";
//    echo "<br>";
    if(($emp_id!='') && ($leave_months!='')) {
        mysql_query($sq_ins, $db) or die (mysql_error($db));
        $count_2++;
        }
	}
}

//$count_2 =$count-1;
// print'<script>alert("'.$count_2.'  Employee have been uplaoded successfully");";</script>';   
 print'<script>alert("'.$count_2.'  Employee have been uplaoded successfully");window.location="leave_details.php?p=1";</script>';   
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?>