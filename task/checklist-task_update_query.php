<?php 
                  
include_once('chklogin.php');
if (isset($_POST['submit'])) {
	
	$task_company_id = $_POST['task_company_id'];
	if($_SESSION['company_id']!=$task_company_id){
		echo "<script>alert('Invalid access! This task does not belong to your account.'); window.location.href='task_calender.php';</script>";
		exit;
	}
	
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
	
	//repeat type
	if(isset($_POST['repeat_type']) && $_POST['repeat_type'] != ""){
    $recurring_type = $_POST['repeat_type'];
} else {
    $recurring_type = "none"; 
}


//weekly_days

$recurring_days = NULL;
if(isset($_POST['repeat_days'])){
    $recurring_days = implode(",", $_POST['repeat_days']);
}


//repeat end date this for weekly and daily occuring
if(empty($_POST['repeat_end_date'])) {
    $recurring_end = NULL;
} else {
    $recurring_end = $_POST['repeat_end_date'];
}

//cron job kab hit ho uska code hai ye
if(empty($_POST['recurring_time'])) {
    $recurring_time = NULL;
} else {
    $recurring_time = $_POST['recurring_time'];
}

if(!empty($recurring_type)){
	$is_recurring= $_POST['is_recurring'];
}
else{
	$is_recurring=0;
}



//repeat_interval
if(isset($_POST['repeat_interval'])){
    $repeat_interval =$_POST['repeat_interval'];
}

//repeat_unit
if(isset($_POST['repeat_unit'])){
    $repeat_unit =$_POST['repeat_unit'];
}

  
//repeat end type
if(isset($_POST['repeat_end_type'])){
    $repeat_end_type =$_POST['repeat_end_type'];
}



if(empty($_POST['repeat_end_on'])) {
    $repeat_end_on = NULL;
} else {
    $repeat_end_on = $_POST['repeat_end_on'];
}  

//repeat count occurrence
$repeat_count=0;
if(!empty($_POST['repeat_count'])){
    $repeat_count =$_POST['repeat_count'];
}


//monthly weekly_days

$repeat_weekly_days = NULL;
if(isset($_POST['repeat_weekly_days'])){
    $repeat_weekly_days = implode(",", $_POST['repeat_weekly_days']);
}

//month date

$repeat_month = NULL;
if(isset($_POST['repeat_month'])){
    $repeat_month = $_POST['repeat_month'];
}


	
	//fetch old Date 
	
	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 
 
	if (!isset($_POST['comment']) || trim(strip_tags($_POST['comment'])) === '') {
		echo "<script>
			alert('❌ Please fill Task Comment!');
			window.history.back();
		</script>";
		exit;
	}

 
	
	$old_category= $_POST['old_category'];
	$old_task_headline = $_POST['old_task'];
	$old_status= $_POST['old_status'];
	$old_com_date= $_POST['old_com_date'];
	$old_assignee= $_POST['old_assignee'];  

	//old data fetched end	 
	 
	 
	// Fetch input data  
	$task_headline = mysqli_real_escape_string($conn,$_POST['task']);    
	$task_details = mysqli_real_escape_string($conn,$_POST['task_details']);    
	$task_content = isset($_POST['content']) ? json_encode($_POST['content']) : '[]';  


	$newly_task = isset($_POST['newly_task']) ? json_encode($_POST['newly_task']) : '[]'; 
   
	$status= $_POST['status'];
    $custom_date = $_POST['com_date'];
    $deadline = $_POST['com_data'];
    $customer = mysqli_real_escape_string($conn,$_POST['Customer']);
    $category = $_POST['category'];
    $task_update_at = date('Y-m-d H:i:s');
	
	// print_r($_POST['completed_task']);
	// die; 
	
	 $task_type = $_POST['task_type']; 
if(empty($task_type))	{
	$task_type = $_POST['old_task_type'];
} 
	 $old_task_type = $_POST['old_task_type'];    
	
	if (isset($_POST['completed_task'])) {
		
		$completed_tasks = $_POST['completed_task'];
		$checklist_status = array();
		
		foreach ($_POST['content'] as $index => $content_item) {
			$checklist_status[] = in_array($index, $completed_tasks) ? 1 : 0;
		}
		
		$newly_task_array = json_decode($newly_task, true);
		$final_checklist_status = array_merge($newly_task_array, $checklist_status);

		$checklist_status_json = json_encode($final_checklist_status);
		    
	} else {
		$checklist_status_json = json_encode(array());
	}  
  
	
	$old_deadline_Date = $_POST['old_custom_date'];
	
	
	if($custom_date=='Today'){
		$deadline_formatted = date('Y-m-d 19:00:00');	
	}else if($custom_date=='ASAP'){
		$deadline_formatted = date('Y-m-d H:i:s', strtotime('+3 hours'));
	}else if($custom_date=='Custom Date'){
		$deadline_formatted = date('Y-m-d H:i:s', strtotime($deadline));	
	}else{
		$deadline_formatted ='0000:00:00 00:00:00';	
	}
   
    $assignees = !empty($_POST['Assignee']) ? implode(',', $_POST['Assignee']) : '';
 
    
    $user_details_query = "SELECT name FROM user WHERE sno='" . $_SESSION['user_sno'] . "'";
    $user_details_result = mysqli_query($conn, $user_details_query);

    if ($user_details_result) {
        $user_info = mysqli_fetch_assoc($user_details_result);
        $username = $user_info['name'];
    } else {
        $username = 'Unknown User'; 
    }

     
    $assignee_names = array();  
    if (!empty($assignees)) {
        $assignee_details_query = "SELECT name FROM user WHERE sno IN ($assignees)";
        $assignee_details_result = mysqli_query($conn, $assignee_details_query);

        while ($row = mysqli_fetch_assoc($assignee_details_result)) {
            $assignee_names[] = $row['name'];
        }
    }
    $assignee_names_string = implode(', ', $assignee_names);
	
	
	$task_log = "<strong>Update Task</strong><br>";
	
	if ($old_task_headline != $task_headline) {
		$task_log .= "<strong>Task Headline:</strong> $old_task_headline <b>To</b> $task_headline &nbsp|&nbsp"; 
	}

	if ($old_status != $status) {
		
		if($status=='Completed'){
        $qry_update_status = "update task_content set status='$status', Completed_date='".date('Y-m-d H:i:s')."' where sno='".$_POST['task_id']."'";
		mysqli_query($conn,$qry_update_status);
    }
		$task_log .= "<strong>Status change:</strong> $old_status <b>To</b> $status &nbsp|&nbsp";
	}


	if ($old_category != $category) {
		$task_log .= "<strong>Category:</strong> $old_category <b>To</b> $category &nbsp|&nbsp";
	}

	if ($old_com_date != $custom_date) {
		$task_log .= "<strong>Deadline Format change:</strong> $old_com_date <b>To</b> $custom_date &nbsp|&nbsp";
	}
	
	if($old_deadline_Date != $deadline_formatted){
		$task_log .= "<strong>Deadline change:</strong> $old_deadline_Date <b>To</b> $deadline_formatted &nbsp|&nbsp";
	}
	  
	if ($old_task_type!= $task_type) {
		$task_log .= "<strong>Task Type change:</strong> $old_task_type <b>To</b> $task_type &nbsp|&nbsp";
	}


	if($old_assignee != $assignees) {     
      $old_assignee_names = array();
        if (!empty($old_assignee)) {
            $old_assignee_details_query = "SELECT name FROM user WHERE sno IN ($old_assignee)";
            $old_assignee_details_result = mysqli_query($conn, $old_assignee_details_query);

            while ($row = mysqli_fetch_assoc($old_assignee_details_result)) {
                $old_assignee_names[] = $row['name'];
            }
        }
        $old_assignee_names_string = implode(', ', $old_assignee_names);
        $task_log .= "<strong>Assignee Name change:</strong> $old_assignee_names_string <b>To</b> $assignee_names_string &nbsp|&nbsp";
    }                                    


	$task_log .= "<strong>Updated By Name:</strong> $username &nbsp|&nbsp";
	
	 
    	// Code for task log while adding and removing checklist sub task on 15-03-2025//
		

		// Ensure old content is properly decoded
		$old_content = json_decode($_POST['old_content'], true);
		$new_content = $_POST['content'];

		

		// Ensure both variables are arrays
		if (!is_array($old_content)) {
			$old_content = array();
		}

		if (!is_array($new_content)) {
			$new_content = array();
		}

		// Trim spaces from tasks (to avoid false mismatches)
		$old_content = array_map('trim', $old_content);
		$new_content = array_map('trim', $new_content);

		// Find added tasks
		$added_tasks = array_diff($new_content, $old_content);

		// Find removed tasks
		$removed_tasks = array_diff($old_content, $new_content);

		if (!empty($added_tasks)){
			$task_log .= "<strong>Added Sub Task:</strong><br>";
			$count = 1;
			foreach ($added_tasks as $task) {
				$task_log .= $count . ". $task<br>";
				$count++;
			}
		}

		if (!empty($removed_tasks)) {
			$task_log .= "<strong>Removed Sub Task:</strong><br>";
			$count = 1;
			foreach ($removed_tasks as $task) {
				$task_log .= $count . ". $task<br>";
				$count++;
			}
		}

		if (empty($task_log)) {
			$task_log = "No tasks were added or removed.";
		}


$task_file = mysqli_real_escape_string($conn, $_POST['old_image']);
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
		
	// Code for task log while adding and removing checklist sub task on 15-03-2025//
	
	if($old_deadline_Date != $deadline_formatted){
		$qry_updatedd= "update task_content set last_deadline = '$old_deadline_Date' where sno='".$_POST['task_id']."'";
		mysqli_query($conn,$qry_updatedd);
	}
   
	$query = "Update task_content set task='$task_headline',content='$task_details',checklist_content='".mysqli_real_escape_string($conn,$task_content)."',checklist_check='$checklist_status_json',com_date='$custom_date',com_data='$deadline_formatted',cust_id='$customer',category='$category',emp_id='$assignees',status='$status',task_update_at='$task_update_at', task_file = '$task_file',task_type_new='$task_type',
	recurring_type='$recurring_type',
	recurring_days='$recurring_days',
	recurring_end=".($recurring_end === NULL ? "NULL" : "'$recurring_end'").",
	recurring_time=".($recurring_time === NULL ? "NULL" : "'$recurring_time'").",
	is_recurring=$is_recurring,
	repeat_interval='$repeat_interval',
	repeat_unit='$repeat_unit',
	repeat_count='$repeat_count',
	repeat_end_type= '$repeat_end_type',
	repeat_end_on=".($repeat_end_on === NULL ? "NULL" : "'$repeat_end_on'").",
	repeat_weekly_days='$repeat_weekly_days',
	repeat_month='$repeat_month'
 where sno='".$_POST['task_id']."'"; 
	$result = mysqli_query($conn, $query);

    if ($result) {
        
		$last_id = $_POST['task_id'];
		if ($task_log != "<strong>Update Task</strong><br>"){
			
			$task_log_query = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id,update_by) 
			VALUES ('$last_id', '" . $_SESSION['user_sno'] . "', '" . mysqli_real_escape_string($conn, $task_log) . "', '" . $_SESSION['company_id'] . "','".$_SESSION['user_sno']."')";
			
			mysqli_query($conn, $task_log_query); 

			$dlt_tasks= "delete from checklist_tasks where edit_task='Yes' and company_id='".$_SESSION['company_id']."' and task_content_sno = '$last_id'";
			
			mysqli_query($conn,$dlt_tasks);

		}
		
		//image log 
		
		if (!empty($newfile)) {
	 $file_url = "https://mudserp.co.in/task_manage/$newfile";        
$task_log_c1  = "<strong>File Uploaded:</strong>&nbsp";  
$task_log_c1 .= "<a href=\"$file_url\" download class=\"btn btn-sm btn-info\">Download File</a>&nbsp|&nbsp";
$task_log_c1 .= "<strong>Uploaded By:</strong> $username";
$task_log_c1 = mysqli_real_escape_string($conn, $task_log_c1);
	
	$task_log_query1 = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES (
'$last_id',
'" . $assignees . "',
'$task_log_c1',
'" . $_SESSION['company_id'] . "',
'" .$_SESSION['user_sno'] . "'
)";
mysqli_query($conn, $task_log_query1);        
}  

	if (isset($_POST['comment']) && trim(strip_tags($_POST['comment'])) != '') {

    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $insert_comment = "
    INSERT INTO task_comment_details
    (task_id, comment_user_id, comments, created_at)
    VALUES
    ('$last_id', '{$_SESSION['user_sno']}', '$comment', NOW())
    ";

    $results = mysqli_query($conn, $insert_comment);

			
			//====================SEND WHATSAPP MESSAGE=========================//
			
			$qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
			$rs_info = mysqli_query($conn,$qry_info) or die (mysqli_error($conn));
			$setting_row = mysqli_fetch_assoc($rs_info);
			
			
			
		
			
			$sno = $_POST['task_id'];
			$ta_h= trim(strip_tags($task_headline));  
			$created_by = $_SESSION['user_id'];
			$deadline_Date= $deadline_formatted;
			$task_status=$_REQUEST['status'];
			
			
			$qry_sel= "select * from task_content where sno='$sno'";
		$res_fetch= mysqli_query($conn,$qry_sel);
		$rowre_get_data= mysqli_fetch_assoc($res_fetch);
			 
			 
					  $emp_code = $_REQUEST["Assignee"];  

 $emp_code_str = implode("','", $emp_code);  
  $qry12 = "SELECT mobile, name,email,display_username FROM user WHERE sno IN ('$emp_code_str')"; 
$get_em_detai = mysqli_query($conn,$qry12);
$employees = []; 
while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
    $employees[] = [
        'mobile' => $print_deta['mobile'],
        'name' => $print_deta['name']
    ];
	
	if (!empty($print_deta['display_username'])) {
    $replaceText = $print_deta['display_username'];
} else if (!empty($print_deta['name'])) {
    $replaceText = $print_deta['name'];
} else {
    $replaceText = '';
}


				if($setting_row['task_wttsup'] == 'Yes') {
		
		
		
				
	 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'update_task' AND company_id = '".$_SESSION['company_id']."'";
						$rs_chk = mysqli_query($conn,$qry_chk) or die (mysqli_error($conn));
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

$comment = trim($_POST['comment']);

if($comment != ''){
    $messages = str_replace('#message', mysqli_real_escape_string($conn, $comment), $messages);
}else{
    $messages = str_replace('#message', '-', $messages);
}

						$mobile = $print_deta['mobile']; 
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
								}
								
	
	
							if ($setting_row["email_alert_sup"] == 1) {
                if ($setting_row["email_alert_user"] == 1) {
                    $from_name = $setting_row["sender_email_name"];
                    $from_email = $setting_row["sender_email"];
					 $reply_to_name = $setting_row["reply_to_name"];
            $reply_to_email = $setting_row["reply_to_email"];
					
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
						$rs_email_temp= mysqli_query($conn,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						 $email_messages = str_replace('#mail_data', $a_temp_message, $email_messages);
						$email_messages = str_replace('#assignee_name',$replaceText,$email_messages);
					 $email_messages = str_replace('#update_by',$username,$email_messages);
						 $email_messages = str_replace('#task_id',$sno,$email_messages);
						 $email_messages = str_replace('#task_headline',$ta_h,$email_messages);
						 $email_messages = str_replace('#deadline',$deadline_formatted,$email_messages);
						 $email_messages = str_replace('#status',$task_status,$email_messages);
						$email_messages = str_replace('#message', mysqli_real_escape_string($conn,$_POST['comment']), $email_messages);        
						
						//$api_key = getEmailApiKey($db);
				task_leadofy_mail_api(
                        'ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=',
                        $res_email_temp['subject'],
                        $print_deta['email'],
                        "1",
                        $email_messages,
                        "#",
                        $from_name,
                        $from_email,
						$reply_to_name,
						$reply_to_email
                    );						
	}
							}

}

          
		if ($_SESSION["level"] == "admin" || $_SESSION["level"] =='admin_right'){
			visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated Task  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

			$redirect_page = isset($_POST['redirect_page']) ? $_POST['redirect_page'] : 'all_task.php';
$query_string = isset($_POST['query_string']) ? $_POST['query_string'] : '';
$redirect = $redirect_page;
if(!empty($query_string)){
    $redirect .= '?' . $query_string;
}
echo "<script>
alert('Task updated successfully');
window.location.href='".$redirect."';
</script>";
exit;


			
		}else{
						visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated checklist Task  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

				$redirect_page = isset($_POST['redirect_page']) ? $_POST['redirect_page'] : 'all_task.php';
$query_string = isset($_POST['query_string']) ? $_POST['query_string'] : '';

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
		}
		
	}
}
?>
