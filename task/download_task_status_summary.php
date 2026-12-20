<?php

   include 'chklogin.php';
     if ($val==1)
     {
		 
		 // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);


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

 $emp_array=[];
    $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    }
	
	 $search_user_id=$_REQUEST['search_user_id'];
            $search_creator_id=$_REQUEST['search_creator_id'];
            $search_category_id = mysqli_real_escape_string($db,$_REQUEST['search_category_id']);
            $search_status_id = mysqli_real_escape_string($db,$_REQUEST['search_status_id']);
            $search_deadline=$_REQUEST['search_deadline'];
            $customers = mysqli_real_escape_string($db,$_REQUEST["customers"]);
			
			$user_sno = $_SESSION["user_sno"];
   $query = "";
 if ($_SESSION["level"] != "admin") {
// USER FILTER
if (!empty($user_sno)) {
    $query .= " AND (add_by='$user_sno' OR FIND_IN_SET('$user_sno',emp_id))";
}
 }

// CREATOR FILTER
if (!empty($search_creator_id)) {
    $query .= " AND add_by = '".mysqli_real_escape_string($db,$search_creator_id)."'";
}

// CATEGORY FILTER
if (!empty($search_category_id)) {
    $query .= " AND category LIKE '%".mysqli_real_escape_string($db,$search_category_id)."%'";
}

// CUSTOMER FILTER
if (!empty($customers)) {
    $query .= " AND cust_id LIKE '%".mysqli_real_escape_string($db,$customers)."%'";
}

// STATUS FILTER
if (!empty($search_status_id)) {
    $query .= " AND task_content.status LIKE '%".mysqli_real_escape_string($db,$search_status_id)."%'";
}


if (!empty($search_deadline)) {

    if ($search_deadline == 'Ongoing' || $search_deadline == 'ASAP' || $search_deadline == 'Today') {

        $query .= " AND com_date LIKE '%" . mysqli_real_escape_string($db,$search_deadline) . "%'";

    } else {

       
        $start_input = $_REQUEST['start_date'];
        $end_input   = $_REQUEST['end_date'];

        
        if (empty($start_input)) {
            $start_input = '1970-01-01';
        }

        if (empty($end_input)) {
            $end_input = date("Y-m-d");
        }

        $start = date("Y-m-d 00:00:00", strtotime($start_input));
        $end   = date("Y-m-d 23:59:59", strtotime($end_input));

        $query .= " AND (com_data BETWEEN '$start' AND '$end')";
    }
}

// ASSIGNED USER FILTER
if (!empty($search_user_id)) {
    $query .= " AND FIND_IN_SET('".mysqli_real_escape_string($db,$search_user_id)."', emp_id)";
}
				  

	$company_id= $_SESSION['company_id'];
	 
	if (!empty($_REQUEST['keywords'])) {
    $keyword = mysqli_real_escape_string($db,$_REQUEST['keywords']);
    $agg = "WHERE (task_content.sno LIKE '%$keyword%' 
            OR task LIKE '%$keyword%' 
            OR task_content.status LIKE '%$keyword%' 
            OR content LIKE '%$keyword%')
            AND task_content.company_id='$company_id'";
} else {
    $agg = "WHERE task_content.company_id='$company_id'";
}


  
			 
			     $qrytrans=" SELECT task_content.*, task_timer_history.status AS timer_status,task_timer_history.start_time AS start_time,task_timer_history.end_time AS end_time,task_timer_history.total_second AS total_second 
             FROM task_content Left JOIN task_timer_history ON task_content.sno = task_timer_history.task_id  $agg $query order by task_content.sno desc";
			 
			 


$result1 = mysqli_query($db,$qrytrans) or die (mysqli_error($db));





// echo "SNo" ."\t". "Task ID"."\t". "Ticket ID"."\t". "Task Headline" ."\t". "Customer" ."\t". "Category" ."\t". "Creator" ."\t". "Assignee" ."\t". "Create Date" ."\t". "Deadline" ."\t". "Status" ."\t". "Start Time" ."\t". "End Time" ."\t". "Total Time" ."\t". "Task Comments" ."\t $col_det" ."\n";

echo "SNo" ."\t". "Task ID"."\t". "Ticket ID"."\t". "Task Headline" ."\t". "Customer" ."\t". "Category" ."\t". "Creator" ."\t". "Assignee" ."\t". "Create Date" ."\t". "Deadline" ."\t". "Status" ."\t". "Start Time" ."\t". "End Time" ."\t". "Total Time" ."\t $col_det" ."\n";

$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	
	$create_Date = formatDateByCompany($rowtrans['add_date']);
		$hasTime = (date('H:i:s', strtotime($rowtrans['add_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $create_Date)) {
    $create_Date .= ' ' . date('H:i:s', strtotime($rowtrans['add_date']));
}


	
	  if (
                                        $rowtrans["com_date"] == "Custom Date"
                                    ) {
                                        
										
										$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}

                                    }
									else if($rowtrans["com_date"] == "Today"){
									 $da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else if($rowtrans["com_date"] == "ASAP"){
									$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else{
									 $da_c = $rowtrans["com_date"];	
									}
									
									
	$total_seconds_print += floatval($rowtrans['total_second']);
	$user_list = '';
                                        $task_sno = base64_encode($rowtrans['sno']);
                                        $da_c =$rowtrans['com_date'];
                                        if($rowtrans['com_date'] =='Custom Date'){
                                            $da_c =$rowtrans['com_data'];
                                        }
                                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                        $emp_name1 =$rowtrans['emp_id'];                           
                                        $emp_name_1 =$rowtrans['add_by'];                           
                                        $emp_name_ = array_search(
                                        $emp_name_1,
                                        $emp_array
                                    );
                                        $emp_name =array_search($emp_name1,$emp_array);
                                        $a_down_link='&nbsp;&nbsp;&nbsp;';
										
										
                                        $user_id_arr = explode(",", $emp_name1);
if (is_array($user_id_arr)) {
    foreach ($user_id_arr as $user_id) {
        $display_name = get_display_username_by_id($user_id);
        $display_name = mb_substr($display_name, 0, 15);
        $user_list .= "$display_name";
    }
    
}
										
										
										
										
								$totalSeconds = floatval($rowtrans['total_second']);
			$formattedTime = gmdate("H:i:s", $totalSeconds);		
    
    // echo $i."\t".$rowtrans['sno']."\t".$rowtrans['ticket_id']."\t".$rowtrans['task']."\t".$rowtrans['cust_id']."\t".$rowtrans['category']."\t".display_usernamebyname($emp_name_)."\t".$user_list."\t".$create_Date."\t".$da_c."\t".$rowtrans['status']."\t".$rowtrans['start_time']."\t".$rowtrans['end_time']."\t".$formattedTime."\t".strip_tags($rowtrans['comment_text'])."\t"."$data_sho \n";
	
	 echo $i."\t".$rowtrans['sno']."\t".$rowtrans['ticket_id']."\t".$rowtrans['task']."\t".$rowtrans['cust_id']."\t".$rowtrans['category']."\t".display_usernamebyname($emp_name_)."\t".$user_list."\t".$create_Date."\t".$da_c."\t".$rowtrans['status']."\t".$rowtrans['start_time']."\t".$rowtrans['end_time']."\t".$formattedTime."\t"."$data_sho \n";
	 
$data_sho='';
$i++; 
     
}

echo "Total_Time:- " . $total_time = gmdate("H:i:s", $total_seconds_print);

?>



<?php
}
?>