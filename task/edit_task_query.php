<?php 
include_once 'chklogin.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$sno = $_REQUEST['sno'];
		$qry_sel= "select * from task_content where sno='$sno'";
		$res_fetch= mysqli_query($db,$qry_sel);
		$rowre_get_data= mysqli_fetch_assoc($res_fetch);
		

$current_time = date('Y-m-d H:i:s');

$setting_query = "SELECT * FROM user_task WHERE company_id='" . $_SESSION["company_id"] . "'";
($setting_record = mysqli_query($db, $setting_query)) or die(mysqli_error($db));
$setting_row = mysqli_fetch_assoc($setting_record);



/* ---------- user details (current user) ---------- */
$user_sno = $_SESSION['user_sno'];
$user_details_query = "SELECT name, display_username FROM user WHERE sno='$user_sno' LIMIT 1";
$user_details_result = mysqli_query($db, $user_details_query);
$user_row = mysqli_fetch_assoc($user_details_result);
$username = !empty($user_row['display_username']) ? $user_row['display_username'] : $user_row['name'];

/* ---------- form inputs (escaped) ---------- */
$task_headline  = mysqli_real_escape_string($db, $_POST['task'] ?? '');
$task_type      = mysqli_real_escape_string($db, $_POST['task_type'] ?? '');
$comment      = mysqli_real_escape_string($db, $_POST['comment'] ?? '');
$task_content   = mysqli_real_escape_string($db, $_POST['content'] ?? '');
$status   = mysqli_real_escape_string($db, $_POST['status'] ?? '');
$category       = mysqli_real_escape_string($db, $_POST['category'] ?? '');
$customer       = mysqli_real_escape_string($db, $_POST['Customer'] ?? '');

/* ---------- Assignees ---------- */
$assignees = !empty($_POST['Assignee']) ? implode(',', $_POST['Assignee']) : '';
$assignee_names = [];
if (!empty($assignees)) {
    $assignee_query = "SELECT name, display_username FROM user WHERE sno IN ($assignees)";
    $assignee_result = mysqli_query($db, $assignee_query);
    while ($row = mysqli_fetch_assoc($assignee_result)) {
        $assignee_names[] = !empty($row['display_username']) ? $row['display_username'] : $row['name'];
    }
}
$assignee_names_string = implode(', ', $assignee_names);

if(isset($_POST['com_date'])){
$custom_date    = $_POST['com_date'] ?? '';
}
else{
$custom_date=$rowre_get_data['com_date'];	
}

if(isset($_POST['com_data'])){
$deadline       = $_POST['com_data'] ?? '';
}
else{
	$deadline= $rowre_get_data['com_data'];
}
//echo $deadline; die; 





/* ---------- Deadline logic ---------- */
switch ($custom_date) {
    case 'Today':
        $deadline_formatted = date('Y-m-d 19:00:00');
        break;
    case 'ASAP':
        $deadline_formatted = date('Y-m-d H:i:s', strtotime('+3 hours'));
        break;
    case 'Custom Date':
        $deadline_formatted = date('Y-m-d H:i:s', strtotime($deadline));
        break;
    case 'Ongoing':
        $deadline_formatted = '0000-00-00 00:00:00';
        break;
    default:
        $deadline_formatted = '';
}

if($_REQUEST['status']=='Completed'){
                    $completed_date = date("Y-m-d H:i:s");
                   
                }
				else{
				$completed_date="0000-00-00 00:00:00";	
				}


/* ---------- file upload ---------- */



$task_file = mysqli_real_escape_string($db, $_POST['old_image']);
if (!empty($_FILES['task_file']['tmp_name'])) {
    $dir = $_SERVER["DOCUMENT_ROOT"] . "/task_manage/";
    $filename = time() . "_" . basename($_FILES['task_file']['name']);
    $filepath = $dir . $filename;
    if (move_uploaded_file($_FILES['task_file']['tmp_name'], $filepath)) {
        $task_file = $filename; 
    }
}

if (!empty($_FILES['task_file']['tmp_name'])) {
	 $newfile= $task_file;
}

//echo $newfile; die;


//now fetch all olld data 

$old_headline= mysqli_real_escape_string($db,$rowre_get_data['task']);
$old_content= mysqli_real_escape_string($db,$rowre_get_data['content']);
$old_status= mysqli_real_escape_string($db,$rowre_get_data['status']);
$old_category= mysqli_real_escape_string($db,$rowre_get_data['category']);
$old_assignee= mysqli_real_escape_string($db,$rowre_get_data['emp_id']);
$old_com_date= mysqli_real_escape_string($db,$rowre_get_data['com_date']);
$old_com_data= mysqli_real_escape_string($db,$rowre_get_data['com_data']);
$old_assignee= $rowre_get_data['emp_id'];

if (!empty($old_assignee)) {
    $old_assignee_query = "SELECT name, display_username FROM user WHERE sno IN ($old_assignee)";
    $old_assignee_result = mysqli_query($db, $old_assignee_query);
    while ($old_row = mysqli_fetch_assoc($old_assignee_result)) {
        $old_assignee_names[] = !empty($old_row['display_username']) ? $old_row['display_username'] : $old_row['name'];
    }
}
$old_assignee_names_string = implode(', ', $old_assignee_names);




$task_log_c  = "<strong>Update Task</strong><br>";

if ($old_headline != $task_headline) {
    $task_log_c .= "<strong> Task Headline Change : </strong>$old_headline To $task_headline&nbsp|&nbsp";
}

if ($old_content != $task_content) {
    $task_log_c .= "<strong> Task Details: </strong>Task details has been changed&nbsp|&nbsp";
}

if ($old_status != $status) {
    $task_log_c .= "<strong> Status change : </strong>$old_status <b>To</b> $status&nbsp|&nbsp";
}

if ($category != $old_category) {
    $task_log_c .= "<strong> Category : </strong>$old_category <b>To</b> $category&nbsp|&nbsp";
}

if ($custom_date) {
    if ($custom_date != $old_com_date) {
        $task_log_c .= "<strong> Deadline change : </strong>$old_com_date To $custom_date&nbsp|&nbsp";
    }
}

if ($deadline) {
    if ($custom_date == 'Custom Date') {
        $task_log_c .= "<strong> Date: </strong>" . date('Y-m-d H:i:s', strtotime($deadline)) . "&nbsp|&nbsp";
    }
}

if ($old_assignee != $assignees) {
    $task_log_c .= "<strong> Assignee Name change : </strong>$old_assignee_names_string <b>To</b> $assignee_names_string&nbsp|&nbsp";
    $task_log_c .= "<strong> New Assignee Name: </strong>$assignee_names_string&nbsp|&nbsp";
}

if (!empty($task_log_c)) {
    $task_log_c .= "<strong> Updated By Name: </strong>$username<br>";
}





/* ---------- insert task_content ---------- */

if (isset($deadline_formatted) && $deadline_formatted != '') {
 $qry_insert = "
    update task_content 
    SET 
        task            = '$task_headline',
        status          = '$status',
        task_update_at  = '$current_time',
        task_type       = '$task_type',
        content         = '$task_content',
        com_date        = '$custom_date',
        com_data        = '$deadline_formatted',
        category        = '$category',
        emp_id          = '$assignees',
        cust_id         = '$customer',
        task_file       = '$task_file',
        company_id      = '".$_SESSION['company_id']."' where sno='$sno'
";
}
else{
	 $qry_insert = "
    update task_content 
    SET 
        task            = '$task_headline',
        status          = '$status',
        task_update_at  = '$current_time',
        task_type       = '$task_type',
        content         = '$task_content',
        com_date        = '$custom_date',
        category        = '$category',
        emp_id          = '$assignees',
        cust_id         = '$customer',
        task_file       = '$task_file',
        company_id      = '".$_SESSION['company_id']."' where sno='$sno'
";
}
mysqli_query($db, $qry_insert);

/* ---------- insert into task_log ---------- */
$task_log_query = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$sno', '" . $assignees . "', '" . mysqli_real_escape_string($db, $task_log_c) . "', '" . $_SESSION['company_id'] . "','" . ($_SESSION['user_sno'] ?? '') . "')";
mysqli_query($db, $task_log_query); 


//img inserting code 





if (!empty($newfile)) {
    
	 $file_url = "https://v1app.borgerp.com/task_manage/$newfile";        
$task_log_c1  = "<strong>File Uploaded:</strong>&nbsp";  
$task_log_c1 .= "<a href=\"$file_url\" download class=\"btn btn-sm btn-info\">Download File</a>&nbsp|&nbsp";
$task_log_c1 .= "<strong>Uploaded By:</strong> $username";
$task_log_c1 = mysqli_real_escape_string($db, $task_log_c1);
	
	$task_log_query1 = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$sno', '" . $assignees . "', '$task_log_c1', '" . $_SESSION['company_id'] . "','" . ($_SESSION['user_sno'] ?? '') . "')";
mysqli_query($db, $task_log_query1);        
}      


$insert_comment = "INSERT INTO task_comment_details 
                        (task_id, comment_user_id, comments, created_at)
                        VALUES
                        ('".$sno."', '".$_SESSION['user_sno']."', '".mysqli_real_escape_string($db,$_REQUEST['comment'])."', NOW());";
                    $results = mysqli_query($db,$insert_comment) or die (mysqli_error($db));

                        $task_log_query = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$sno', '" . $assignees . "', '" . $comment . "', '" . $_SESSION['company_id'] . "','" . ($_SESSION['user_sno'] ?? '') . "')";
mysqli_query($db, $task_log_query); 




			$ta_h= trim(strip_tags($task_headline));  
			$created_by= $_SESSION['user_id'];
			
			 $task_status=$_REQUEST['status'];
			 
			 
					  $emp_code = $_REQUEST["Assignee"];  

 $emp_code_str = implode("','", $emp_code);  
  $qry12 = "SELECT mobile, name,email,display_username FROM user WHERE sno IN ('$emp_code_str')"; 
$get_em_detai = mysqli_query($db, $qry12);
$employees = []; 
while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
    $employees[] = [
        'mobile' => $print_deta['mobile'],
        'name' => $print_deta['name']
    ];
	if($setting_row['task_wttsup'] == 'Yes') {
		
		if (!empty($print_deta['display_username'])) {
    $replaceText = $print_deta['display_username'];
} else if (!empty($print_deta['name'])) {
    $replaceText = $print_deta['name'];
} else {
    $replaceText = '';
}
		
				
	 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'update_task' AND company_id = '".$_SESSION['company_id']."'";
						$rs_chk = mysqli_query($db,$qry_chk) or die (mysqli_error($db));
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						$messages = trim($row_chk['content']);
						$template_name = $row_chk['template_name'];
						
						
						if (isset($print_deta['name']) && $print_deta['name'] != '') {
    $messages = str_replace('#assignee_name', $replaceText, $messages);
} else {
    $messages = str_replace('#assignee_name', '', $messages);
}


    $messages = str_replace('#creator_name', $username, $messages);


$messages = str_replace('#create_date', $rowre_get_data['add_date'], $messages);

if (isset($sno) && $sno != '') {
    $messages = str_replace('#task_id', $sno, $messages);
} else {
    $messages = str_replace('#task_id', '', $messages);
}

if (isset($ta_h) && $ta_h != '') {
    $messages = str_replace('#task_headline', $ta_h, $messages);
} else {
    $messages = str_replace('#task_headline', '', $messages);
}

    $messages = str_replace('#update_by', $username, $messages);


if (isset($task_status) && $task_status != '') {
    $messages = str_replace('#status', $task_status, $messages);
} else {
    $messages = str_replace('#status', '', $messages);
}



if (isset($deadline_formatted) && $deadline_formatted != '') {
    $messages = str_replace('#deadline', $deadline_formatted, $messages);
} else {
    $messages = str_replace('#deadline', '', $messages);
}

if (isset($comment) && $comment != '') {
    $messages = str_replace('#message', $comment, $messages);
} else {
    $messages = str_replace('#message', '-', $messages);
}

						$mobile = $print_deta['mobile']; 
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
								}
								
								
								
								//email code start now 
								
						if ($setting_row["email_alert_sup"] == 1) {
                if ($setting_row["email_alert_user"] == 1) {
                    $from_name = $setting_row["sender_email_name"];
                    $from_email = $setting_row["sender_email"];
					
					if (!empty($print_deta['display_username'])) {
    $replaceText = $print_deta['display_username'];
} else if (!empty($print_deta['name'])) {
    $replaceText = $print_deta['name'];
} else {
    $replaceText = '';
}            
					
					
						$qry_email_temp = "
    SELECT * 
    FROM email_template 
    WHERE (company_id = '".$_SESSION['company_id']."' OR company_id = 0) 
      AND type = 'Update task' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						  $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message);
						$email_messages = str_replace('#assignee_name',$replaceText,$email_messages);
					 $email_messages = str_replace('#update_by',$username,$email_messages);
						 $email_messages = str_replace('#task_id',$sno,$email_messages);
						 $email_messages = str_replace('#task_headline',$ta_h,$email_messages);
						 $email_messages = str_replace('#deadline',$deadline_formatted,$email_messages);
						 $email_messages = str_replace('#status',$task_status,$email_messages);

						


				leadofy_mail_api(
                        "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                        $res_email_temp['subject'],
                        $print_deta['email'],
                        "1",
                        $email_messages,
                        "#",
                        $from_name,
                        $from_email
                    );						
	}
}
	
}
                     
 
$_SESSION["success"] = "Task is updated successfully";
if($_SESSION['level']=='user'){
	
$redirect_page = $_POST['redirect_page'] ?? 'all_task.php';
$query_string  = $_POST['query_string'] ?? '';
$redirect = $redirect_page;
if(!empty($query_string)){
    $redirect .= '?' . $query_string;
}
echo "<script>
alert('Task updated successfully');
window.location.href='".$redirect."';
</script>";
exit;


}

else{
	visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated Task ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	
	
$redirect_page = $_POST['redirect_page'] ?? 'all_task.php';
$query_string  = $_POST['query_string'] ?? '';
$redirect = $redirect_page;
if(!empty($query_string)){
    $redirect .= '?' . $query_string;
}
echo "<script>
alert('Task updated successfully');
window.location.href='".$redirect."';
</script>";
exit;

}  
exit;   
?>
