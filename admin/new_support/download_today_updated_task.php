<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Customer Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Today_Updated_Ticket .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php


$s_date = date('Y-m-d');

    
		
			
      

 function get_user_id($user_e_to,$col_n,$db){
                                                $qrytrans="select * from customer where MD5(email)='".MD5($user_e_to)."' and company='".$_SESSION['company']."'";
                                                $rstrans_o = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
                                                while ($row_o = mysqli_fetch_array($rstrans_o))
                                                {
                                                   $emp_id= $row_o[$col_n];
                                                }
                                                return $emp_id;
                                            }


 $qrytrans = "SELECT support_tktdetails.*,tc.sno 
    FROM 
        support_tktdetails 
     Left JOIN 
        task_content as tc 
    ON 
        support_tktdetails.tkt_id = tc.ticket_id where support_tktdetails.company_id='" . $_SESSION['company_id'] . "' and Date(last_update)='$s_date'order by tkt_id DESC"; 

$result1 = mysqli_query($db,$qrytrans) or die (mysqli_error($db));



echo "SNo" ."\t". "Ticket ID"."\t". "Task ID"."\t". "Priority" ."\t". "Date & Time" ."\t". "Subject" ."\t". "Status" ."\t". "Department" ."\t". "Assigned to" ."\t". "Contact Person" ."\t". "Company Name" ."\t". "Service" ."\t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	
	$add_date = formatDateByCompany($rowtrans['date']);
		$hasTime = (date('H:i:s', strtotime($rowtrans['date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $add_date)) {
    $add_date .= ' ' . date('H:i:s', strtotime($rowtrans['date']));
}

	$c_m_id =$rowtrans['cust_id'];
    $comp_name =  get_user_id($c_m_id,'name',$db);
    $c_name =  get_user_id($c_m_id,'userid',$db);
			
    
    echo $i."\t".$rowtrans['tkt_id']."\t".$rowtrans['sno']."\t".display_priority_name($rowtrans['level'])."\t". $add_date."\t".$rowtrans['subject']."\t".$rowtrans['status']."\t".display_department_name($rowtrans['department'])."\t".display_usernamebyuserid($rowtrans['assign_to'])."\t".$c_name."\t".$comp_name."\t".$rowtrans['service']."\t"."$data_sho \n";
$data_sho='';
$i++; 
     
}



?>



<?php
}
?>