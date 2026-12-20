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
HEADER("Content-Disposition: attachment; filename=Task History .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

 $keyword= $_GET['keyword'];
 $customer= $_GET['customer'];
 $userid= $_GET['userid'];
 $s_date= $_GET['s_date'];
 $e_date= $_GET['e_date'];
 
	 if($customer!=''){
					$agg.= " and cust_id like '%".$customer."%'";
				}
				if($userid!=''){
					$agg.= " and user_id like '%".$userid."%'";
				}
				if(!empty($s_date)){
				 $agg.=" and start_date between '$s_date' and '$e_date' and end_date between '$s_date' and '$e_date' ";
			}
			if(!empty($keyword)){
          $agg.=" and task_content.sno like '%".$keyword."%' ";
        }
			
			


 $qrytrans="
   SELECT task_content.sno AS task_content_sno,
	task_content.task AS task_headline,
	task_content.ticket_id AS tkt_id,
	task_content.*, task_timer_history.*
FROM task_content 
LEFT JOIN task_timer_history 
ON task_content.sno = task_timer_history.task_id 
    WHERE task_content.company_id = '".$_SESSION['company_id']."' and task_content.cust_id!='0' and cust_id!='' $agg ORDER BY STR_TO_DATE(task_content.add_date, '%Y-%m-%d %H:%i:%s') Desc";  

$result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));





echo "SNo" ."\t". "Task ID"."\t". "Ticket ID"."\t". "Task Headline"."\t". "Customer Name" ."\t". "Username" ."\t". "Start date" ."\t". "End Date" ."\t". "Start Time" ."\t". "End Time" ."\t". "Total Time" ."\t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	
	$seconds = (int)$rowtrans['total_second']; // Cast to integer
								$hours = floor($seconds / 3600);
									$minutes = floor(($seconds % 3600) / 60);
									$seconds = $seconds % 60;
									
									
									$userid= $rowtrans['user_id'];
									$username = "SELECT * From user  WHERE userid='$userid'";
//                
                  $userdetails = mysqli_query($conn,$username) or die (mysqli_error($conn)) ;
//                             
                $getdet = mysqli_fetch_array($userdetails);
				
				$user_names= $getdet['display_username'];
										
										
    
    echo $i."\t".$rowtrans['task_content_sno']."\t".$rowtrans['tkt_id']."\t".mysqli_real_escape_string($conn,$rowtrans['task_headline'])."\t".$rowtrans['cust_id']."\t".$user_names."\t".$rowtrans['start_date']."\t".$rowtrans['end_date']."\t".$rowtrans['start_time']."\t".$rowtrans['end_time']."\t".sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds)."\t"."$data_sho \n";
$data_sho='';
$i++; 
     
}

?>



<?php
}
?>