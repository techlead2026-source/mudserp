
<?php 

include 'chklogin.php';


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

if (isset($_POST['submit'])) {
	
	if(isset($_POST['repeat_type']) && $_POST['repeat_type'] != ""){
    $recurring_type = $_POST['repeat_type'];
} else {
    $recurring_type = "none"; 
}






$recurring_days = NULL;
if(isset($_POST['repeat_days'])){
    $recurring_days = implode(",", $_POST['repeat_days']);
}

if(empty($_POST['custom_repeat_date'])) {
    $recurring_date = NULL;
} else {
    $recurring_date = $_POST['custom_repeat_date'];
}

if(empty($_POST['repeat_end_date'])) {
    $recurring_end = NULL;
} else {
    $recurring_end = $_POST['repeat_end_date'];
}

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


    // Fetch input data
    $task_headline = mysqli_real_escape_string($db,$_POST['task']); 
	if (!empty($_POST['project_id'])) {
    $task_headline = 'Project Task - ' . $task_headline;
}
   $task_content = isset($_POST['content']) ? json_encode($_POST['content']) : '[]'; 
	
	$qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
	$rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
	$row_info = mysqli_fetch_assoc($rs_info);
    
    $task_content_array = json_decode($task_content, true);
    $task_content_formatted = is_array($task_content_array) 
        ? implode('<br>', $task_content_array) 
        : $task_content; 
	
	
    $custom_date = $_POST['com_date'];
    $deadline = $_POST['com_data'];
    $customer = mysqli_real_escape_string($db,$_POST['Customer']);
	$task_details   = mysqli_real_escape_string($db, $_POST['task_details'] ?? '');
    $category = $_POST['category'];
    $task_update_at = date('Y-m-d H:i:s');
	
	
	
	  
	
	
	if($custom_date=='Today'){
	$deadline_formatted = date('Y-m-d 19:00:00');	
	}
	else if($custom_date=='ASAP'){
		 $deadline_formatted = date('Y-m-d H:i:s', strtotime('+3 hours'));
	}
	else if($custom_date=='Custom Date'){
	 $deadline_formatted = date('Y-m-d H:i:s', strtotime($deadline));	
	}
	else if($custom_date=='Ongoing'){
	 $deadline_formatted ='0000:00:00 00:00:00';	
	}
else{
	$deadline_formatted=NULL;
}

//echo $deadline_formatted; die;
   
    $assignees = !empty($_POST['Assignee']) ? implode(',', $_POST['Assignee']) : '';

    
    $user_details_query = "SELECT name FROM user WHERE sno='" . $_SESSION['user_sno'] . "'";
    $user_details_result = mysqli_query($db, $user_details_query);

    if ($user_details_result) {
        $user_info = mysqli_fetch_assoc($user_details_result);
        $username = $user_info['name'];
    } else {
        $username = 'Unknown User'; 
    }

   $created_by= $_SESSION['user_id'];
    $assignee_names = [];
    if (!empty($assignees)) {
        $assignee_details_query = "SELECT name FROM user WHERE sno IN ($assignees)";
        $assignee_details_result = mysqli_query($db, $assignee_details_query);

        while ($row = mysqli_fetch_assoc($assignee_details_result)) {
            $assignee_names[] = $row['name'];
			
			
        }
    }
    $assignee_names_string = implode(', ', $assignee_names);

   
    // $task_log = "
        // <strong>Add New Task</strong><br>
        // <strong>Deadline:</strong> $custom_date &nbsp|&nbsp
        // <strong>Date:</strong> $deadline_formatted &nbsp|&nbsp
        // <strong>Category:</strong> $category &nbsp|&nbsp
        // <strong>Add By ID:</strong> " . $_SESSION['user_sno'] . "&nbsp|&nbsp
        // <strong>Add By Name:</strong> $username &nbsp|&nbsp
        // <strong>Assignee ID:</strong> $assignees &nbsp|&nbsp
        // <strong>Assignee Name:</strong> $assignee_names_string &nbsp|&nbsp
		 // <strong>Task Headline:</strong> $task_headline<br>
        // <strong>Task Details:</strong> $task_content_formatted<br>
		
    // ";
	
	
	/* ---------- hidden inputs ---------- */
$ticket_subject  = mysqli_real_escape_string($db, $_POST['ticket_subject'] ?? '');
$sub_task        = mysqli_real_escape_string($db, $_POST['sub_task'] ?? '');
$task_sn         = mysqli_real_escape_string($db, $_POST['task_sn'] ?? '0');
$ticket_id       = mysqli_real_escape_string($db, $_POST['ticket_id'] ?? '0');
$ticket_user_id  = mysqli_real_escape_string($db, $_POST['ticket_user_id'] ?? '0');
$tid             = mysqli_real_escape_string($db, $_POST['tid'] ?? '0');
$ord_id          = mysqli_real_escape_string($db, $_POST['ord_id'] ?? '0');


$task_type_new = $_POST['task_type']; 
if (!empty($tid))              $task_type_new = 'Sales-Task';
if (!empty($ord_id))           $task_type_new = 'Order-Task';
if (!empty($sub_task))         $task_type_new = 'Sub-Task';
if (!empty($ticket_id) && !empty($ticket_subject))       $task_type_new = 'Service-Task';
if (!empty($ticket_user_id) && !empty($ticket_subject))  $task_type_new = 'Service-Task';    

	
$task_log  = "<strong>Add New Task</strong><br>";
$task_log .= "<strong>Deadline:</strong> $custom_date &nbsp|&nbsp";
$task_log .= "<strong>Date:</strong> $deadline_formatted &nbsp|&nbsp";
$task_log .= "<strong>Category:</strong> $category &nbsp|&nbsp";
$task_log .= "<strong>Add By ID:</strong> " . ($_SESSION['user_sno'] ?? '') . "&nbsp|&nbsp";
$task_log .= "<strong>Add By Name:</strong> $username &nbsp|&nbsp";
$task_log .= "<strong>Assignee ID:</strong> $assignees &nbsp|&nbsp";
$task_log .= "<strong>Assignee Name:</strong> $assignee_names_string &nbsp|&nbsp";
$task_log .= "<strong>Task Type:</strong> $task_type &nbsp|&nbsp";
if (!empty($_REQUEST['ticket_id']) && 
    !empty($_REQUEST['ticket_subject']) && 
    $_REQUEST['ticket_id'] != '0') {

    $task_log .= "<strong>Ticket ID:</strong> $ticket_id&nbsp|&nbsp";
}
if (!empty($_REQUEST['ticket_user_id']) && 
    !empty($_REQUEST['ticket_subject']) && 
    $_REQUEST['ticket_id'] != '0') {
    $task_log .= "<strong>Ticket ID:</strong> $ticket_id&nbsp|&nbsp";
}
if (!empty($_REQUEST['tid'])) {
    $task_log .= "<strong>Sales ID:</strong> $tid&nbsp|&nbsp";
}
if (!empty($_REQUEST['ord_id'])) {
    $task_log .= "<strong>Order ID:</strong> $ord_id<br>";
}    
$task_log .= "<strong>Task Headline:</strong> " . ($task_headline ?? '') . "<br>";
if (!empty($task_details) || !empty($task_content_formatted)) {

    $task_log .= "<strong>Task Details:</strong><br>";

    if (!empty($task_details)) {
        $task_log .= $task_details . "<br>";
    }

    if (!empty($task_content_formatted)) {
        $task_log .= $task_content_formatted;
    }
}




//image logic

$task_file = '';
$error_msg = '';
if (!empty($_FILES['task_file']['tmp_name'])) {
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $max_size = 2 * 1024 * 1024;
    $file_name = $_FILES['task_file']['name'];
    $file_size = $_FILES['task_file']['size'];
    $file_tmp  = $_FILES['task_file']['tmp_name'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_extensions)) {
		 $error_msg = "Image not uploaded Only JPG, JPEG, PNG, WEBP files are allowed.";
    }
    
    elseif ($file_size > $max_size) {
         $error_msg = "Image not uploaded File size must be less than 2MB.";
    }
    else {
        $dir = $_SERVER["DOCUMENT_ROOT"] . "/task_manage/";
        $filename = time() . "_" . basename($file_name);
        $filepath = $dir . $filename;

        if (move_uploaded_file($file_tmp, $filepath)) {
            $task_file = $filename;
        }
    }
}

   
    $query = "INSERT INTO task_content (task, content,checklist_content,com_date, com_data, cust_id, category, emp_id, add_by, company_id, status, task_type,task_update_at,task_type_new,task_file,ticket_id,tid,order_id,recurring_type,recurring_days,recurring_date,recurring_end,recurring_time,is_recurring) 
              VALUES ('$task_headline', '$task_details','".mysqli_real_escape_string($db,$task_content)."', '$custom_date', '$deadline_formatted', '$customer', '$category', '$assignees', '" . $_SESSION['user_sno'] . "', '" . $_SESSION['company_id'] . "', 'New Open','Yes','$task_update_at','$task_type_new','$task_file','$ticket_id','$tid','$ord_id','$recurring_type','$recurring_days',".($recurring_date === NULL ? "NULL" : "'$recurring_date'").",".($recurring_end === NULL ? "NULL" : "'$recurring_end'").",".($recurring_time === NULL ? "NULL" : "'$recurring_time'").",'$is_recurring')";    
    $result = mysqli_query($db, $query);     

	
    if ($result) {
       
        $last_id = mysqli_insert_id($db);

       
        $task_log_query = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id,update_by)   
                           VALUES ('$last_id', '" . $_SESSION['user_sno'] . "', '" . mysqli_real_escape_string($db, $task_log) . "', '" . $_SESSION['company_id'] . "','" . $_SESSION['user_sno'] . "')";
        mysqli_query($db, $task_log_query);
		
		
//image log 

//image log 

if(!empty($task_file)){           
	
	$file_url = "https://v1app.borgerp.com/task_manage/$task_file";         
$task_log_c1  = "<strong>File Uploaded:</strong>&nbsp";
$task_log_c1 .= "<a href=\"$file_url\" download class=\"btn btn-sm btn-info\">Download File</a>&nbsp|&nbsp";
$task_log_c1 .= "<strong>Uploaded By:</strong> $username";
$task_log_c1 = mysqli_real_escape_string($db, $task_log_c1);
	
	$task_log_query1 = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$last_id', '" . $assignees . "', '$task_log_c1', '" . $_SESSION['company_id'] . "','" . ($_SESSION['user_sno'] ?? '') . "')";
mysqli_query($db, $task_log_query1);          
	
}   
		
		
		
		$deadline_Date= $deadline;


if (!empty($assignees)) {
    

    $qry12 = "SELECT mobile, name, email,display_username FROM user WHERE sno IN ('$assignees')";
    $get_em_detai = mysqli_query($db, $qry12);

    

    while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
        $employees[] = [
            'mobile' => $print_deta['mobile'],
            'name'   => $print_deta['name'],
            'email'  => $print_deta['email']
        ];

        if ($row_info['task_wttsup'] == 'Yes') {
			
			if (!empty($print_deta['display_username'])) {
    $replaceText = $print_deta['display_username'];
} else if (!empty($print_deta['name'])) {
    $replaceText = $print_deta['name'];
} else {
    $replaceText = '';
}


            $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'add_task' AND company_id = '" . $_SESSION['company_id'] . "'";
            $rs_chk = mysqli_query($db, $qry_chk) or die(mysqli_error($db));
            $row_chk = mysqli_fetch_assoc($rs_chk);
            $type = $row_chk['type']; 
            $messages = trim($row_chk['content']);
            $template_name = $row_chk['template_name'];
            $messages = str_replace('#assignee_name', $replaceText ?? '', $messages);
            $messages = str_replace('#creator_name', $username ?? '', $messages);
            $messages = str_replace('#create_date', date('Y-m-d'), $messages);
            $messages = str_replace('#task_id', $last_id ?? '', $messages);
            $messages = str_replace('#task_headline', $task_headline ?? '', $messages);
            $messages = str_replace('#update_by', $username ?? '', $messages);
            $messages = str_replace('#status', 'New Open', $messages);
            $messages = str_replace('#deadline', $deadline_formatted ?? '', $messages);
            $messages = str_replace('#message', '-', $messages);
            $mobile = $print_deta['mobile']; 
            send_whatsapp_msg_queqe($mobile, $template_name, $type, $messages); 
        }

        /* ---------- email notifications ---------- */
        if ($row_info["email_alert_sup"] == 1 && $row_info["email_alert_user"] == 1) {
            $from_name = $row_info["sender_email_name"];
            $from_email = $row_info["sender_email"];

            // get best email template (same logic you had)
            $qry_email_temp = "
                SELECT * 
                FROM email_template 
                WHERE (company_id = '" . $_SESSION['company_id'] . "' OR company_id = 0) 
                  AND type = 'Task Add' 
                ORDER BY (company_id = '" . $_SESSION['company_id'] . "') DESC, id DESC 
                LIMIT 1
            ";
            $rs_email_temp = mysqli_query($db, $qry_email_temp);
            $res_email_temp = mysqli_fetch_assoc($rs_email_temp);
            $email_messages = $res_email_temp['content'] ?? '';
           $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message); 
            $email_messages = str_replace('#assignee_name', $replaceText ?? '', $email_messages);
            $email_messages = str_replace('#creator_name', $username ?? '', $email_messages);
            $email_messages = str_replace('#task_id', $last_id ?? '', $email_messages);
            $email_messages = str_replace('#task_headline', $task_headline ?? '', $email_messages);
            $email_messages = str_replace('#deadline', $deadline_formatted ?? '', $email_messages);

            leadofy_mail_api(
                "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                $res_email_temp['subject'] ?? '',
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
		

if (!empty($ticket_id)) {
    header("Location:" . SITE_URL . "admin/support/ticket_add.php?id=" . $ticket_id);
    exit;
}
if (!empty($ticket_user_id)) {
    header("Location:" . SITE_URL . "user/support/ticket_add.php?id=" . $ticket_user_id);
    exit;
}
if($_SESSION['level']=='user'){  
echo "<script>alert('Task is added successfully');window.location.href='task_list.php?p=1'</script>";
}else{
echo "<script>alert('Task is added successfully');window.location.href='all_task.php?p=1'</script>";
}
exit;   
}
}
?>
