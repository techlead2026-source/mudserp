<?php
   include 'chklogin.php';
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
HEADER("Content-Disposition: attachment; filename=Task Summary .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

		$sno= $_GET['task_id']; 
		

  $timer_query  = "Select * from task_timer_history where task_id =  '".$sno."' order by sno desc ";
 $timer_re = mysqli_query($conn,$timer_query) or die(mysqli_error($conn));

 $total_second='00:.00:00';   

 
 $stmt_comment = $conn->prepare(
    "SELECT GROUP_CONCAT(comments SEPARATOR ' | ') AS all_comments 
     FROM task_comment_details 
     WHERE task_id = ?"
);


echo "SNo" ."\t". "Task ID"."\t". "Started By"."\t". "Start Time"."\t". "End By" ."\t". "End Time" ."\t". "Comments" ."\t". "Total Time" ."\n";
$i=1; 
while ($value = mysqli_fetch_assoc($timer_re)) {

	$stopped_by= $value['stopped_by'];
	
	$qry_tsk_comment = "select comments from task_comment_details where task_id = '".$value['task_id']."'";
	mysqli_query($conn,$qry_tsk_comment);

                                  $total_second += $value['total_second'];
								  if($value['end_time']!=''){
                                  $formattedTime = gmdate("H:i:s", $value['total_second']);
								  }
								  else{
									  $formattedTime='00:00:00';
								  }	
								  
								  $user_query = "select name, userid, department from user where userid = '".$value['user_id']."' AND company_id = '".logged_userdata('company_id')."'";
								  $cstrU = mysqli_query($conn,$user_query) or die(mysqli_error($conn));
								  $vals = mysqli_fetch_assoc($cstrU);
								  
								  $user_query1 = "select name, userid, department from user where userid = '$stopped_by' AND company_id = '".logged_userdata('company_id')."'";
								  $cstrU1 = mysqli_query($conn,$user_query1) or die(mysqli_error($conn));
								  $vals1 = mysqli_fetch_assoc($cstrU1);
								  
								  
				
    $stmt_comment->bind_param("s", $value['task_id']);
    $stmt_comment->execute();
    $res_comment = $stmt_comment->get_result();
    $row_comment = $res_comment->fetch_assoc();
   $comments = isset($row_comment['all_comments']) 
    ? $row_comment['all_comments'] 
    : '';

    // Excel safe
    $comments = str_replace(["\n", "\r", "\t"], ' ', $comments);
    
    echo $i."\t".$value['task_id']."\t".display_usernamebyname($vals['name'])."\t".$value['start_date'].'  '.$value['start_time']."\t".display_usernamebyname($vals1['name'])."\t".$value['end_date'].'  '.$value['end_time']."\t".$comments."\t".$formattedTime."\n";

$i++; 
     
}

$total_seconds = $total_second;

$days = floor($total_seconds / 86400); 
$remaining_seconds = $total_seconds % 86400;
$hours = str_pad(floor($remaining_seconds / 3600), 2, "0", STR_PAD_LEFT);
$minutes = str_pad(floor(($remaining_seconds % 3600) / 60), 2, "0", STR_PAD_LEFT);
$seconds = str_pad($remaining_seconds % 60, 2, "0", STR_PAD_LEFT);
echo "Total time tracked for Task Id-" . $sno . " Time " . $days . " days " . $hours . ":" . $minutes . ":" . $seconds;




}
