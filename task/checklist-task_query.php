<?php 
include 'chklogin.php';

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

if (isset($_POST['submit'])) {
	
	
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


//echo $_POST['repeat_end_on']; die;






    // Fetch input data
    $task_headline = mysqli_real_escape_string($conn,$_POST['task']); 
	if (!empty($_POST['project_id'])) {
    $task_headline = 'Project Task - ' . $task_headline;
}

   $task_content = isset($_POST['content']) ? json_encode($_POST['content']) : '[]'; 
	
	$qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
	$rs_info = mysqli_query($conn,$qry_info) or die (mysqli_error($conn));
	$row_info = mysqli_fetch_assoc($rs_info);
    
    $task_content_array = json_decode($task_content, true);
    $task_content_formatted = is_array($task_content_array) 
        ? implode('<br>', $task_content_array) 
        : $task_content; 
	
	
    $custom_date = $_POST['com_date'];
    $deadline = $_POST['com_data'];
    $customer = mysqli_real_escape_string($conn,$_POST['Customer']);
$task_details = mysqli_real_escape_string(
    $conn,
    isset($_POST['task_details']) ? $_POST['task_details'] : ''
);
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
    $user_details_result = mysqli_query($conn, $user_details_query);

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
        $assignee_details_result = mysqli_query($conn, $assignee_details_query);

        while ($row = mysqli_fetch_assoc($assignee_details_result)) {
            $assignee_names[] = $row['name'];
			
			
        }
    }
    $assignee_names_string = implode(', ', $assignee_names);

   
   
	
	/* ---------- hidden inputs ---------- */
$ticket_subject = mysqli_real_escape_string($conn, isset($_POST['ticket_subject']) ? $_POST['ticket_subject'] : '');

$sub_task = mysqli_real_escape_string($conn, isset($_POST['sub_task']) ? $_POST['sub_task'] : '');

$task_sn = mysqli_real_escape_string($conn, isset($_POST['task_sn']) ? $_POST['task_sn'] : '0');

$ticket_id = mysqli_real_escape_string($conn, isset($_POST['ticket_id']) ? $_POST['ticket_id'] : '0');

$ticket_user_id = mysqli_real_escape_string($conn, isset($_POST['ticket_user_id']) ? $_POST['ticket_user_id'] : '0');

$tid = mysqli_real_escape_string($conn, isset($_POST['tid']) ? $_POST['tid'] : '0');

$ord_id = mysqli_real_escape_string($conn, isset($_POST['ord_id']) ? $_POST['ord_id'] : '0');

$m_id = mysqli_real_escape_string($conn, isset($_POST['m_id']) ? $_POST['m_id'] : '0');

$project_id = mysqli_real_escape_string($conn, isset($_POST['project_id']) ? $_POST['project_id'] : '0');


$task_type_new = $_POST['task_type']; 
if (!empty($tid))              $task_type_new = 'Sales-Task';
if (!empty($ord_id))           $task_type_new = 'Order-Task';
if (!empty($sub_task))         $task_type_new = 'Sub-Task';
if (!empty($ticket_id) && !empty($ticket_subject))       $task_type_new = 'Service-Task';
if (!empty($ticket_user_id) && !empty($ticket_subject))  $task_type_new = 'Service-Task'; 
if (!empty($m_id))           $task_type_new = 'Project-Task';   

	
$task_log  = "<strong>Add New Task</strong><br>";
$task_log .= "<strong>Deadline:</strong> $custom_date &nbsp|&nbsp";
$task_log .= "<strong>Date:</strong> $deadline_formatted &nbsp|&nbsp";
$task_log .= "<strong>Category:</strong> $category &nbsp|&nbsp";
$task_log .= "<strong>Add By ID:</strong> " . (isset($_SESSION['user_sno']) ? $_SESSION['user_sno'] : '') . "&nbsp|&nbsp";
$task_log .= "<strong>Add By Name:</strong> $username &nbsp|&nbsp";
$task_log .= "<strong>Assignee ID:</strong> $assignees &nbsp|&nbsp";
$task_log .= "<strong>Assignee Name:</strong> $assignee_names_string &nbsp|&nbsp";
$task_log .= "<strong>Task Type:</strong> $task_type_new &nbsp|&nbsp";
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
if (!empty($_REQUEST['m_id'])) {
    $task_log .= "<strong>Milestone ID:</strong> $m_id<br>";
} 
  
$task_log .= "<strong>Task Headline:</strong> " . (isset($task_headline) ? $task_headline : '') . "<br>";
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

   
    $query = "INSERT INTO task_content (task, content,checklist_content,com_date, com_data, cust_id, category, emp_id, add_by, company_id, status, task_type,task_update_at,task_type_new,task_file,ticket_id,tid,order_id,m_id,project_id,recurring_type,recurring_days,recurring_end,recurring_time,is_recurring,repeat_interval,repeat_unit,repeat_count,repeat_end_type,repeat_end_on,repeat_weekly_days,repeat_month)  
              VALUES ('$task_headline', '$task_details','".mysqli_real_escape_string($conn,$task_content)."', '$custom_date', '$deadline_formatted', '$customer', '$category', '$assignees', '" . $_SESSION['user_sno'] . "', '" . $_SESSION['company_id'] . "', 'New Open','Yes','$task_update_at','$task_type_new','$task_file','$ticket_id','$tid','$ord_id','$m_id','$project_id','$recurring_type','$recurring_days',".($recurring_end === NULL ? "NULL" : "'$recurring_end'").",".($recurring_time === NULL ? "NULL" : "'$recurring_time'").",'$is_recurring','$repeat_interval','$repeat_unit','$repeat_count','$repeat_end_type',".($repeat_end_on === NULL ? "NULL" : "'$repeat_end_on'").",'$repeat_weekly_days','$repeat_month')";    
    $result = mysqli_query($conn, $query);         

	
    if ($result) {
       
        $last_id = mysqli_insert_id($conn);
		
if (!empty($_REQUEST['m_id'])) {
    $qry_update_milestone = "
        UPDATE project_milestone 
        SET task_id = 
            CASE 
                WHEN task_id IS NULL OR task_id = '' 
                THEN '$last_id'
                ELSE CONCAT(task_id, ',$last_id')
            END
        WHERE sno = '".$_REQUEST['m_id']."'
    ";
    mysqli_query($conn, $qry_update_milestone);
}

       
        $task_log_query = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id,update_by)   
                           VALUES ('$last_id', '" . $_SESSION['user_sno'] . "', '" . mysqli_real_escape_string($conn, $task_log) . "', '" . $_SESSION['company_id'] . "','" . $_SESSION['user_sno'] . "')";
        mysqli_query($conn, $task_log_query);
		
		
//image log 

//image log 

if(!empty($task_file)){           
	
	$file_url = "http://mudserp.co.in/task_manage/$task_file";         
$task_log_c1  = "<strong>File Uploaded:</strong>&nbsp";
$task_log_c1 .= "<a href=\"$file_url\" download class=\"btn btn-sm btn-info\">Download File</a>&nbsp|&nbsp";
$task_log_c1 .= "<strong>Uploaded By:</strong> $username";
$task_log_c1 = mysqli_real_escape_string($conn, $task_log_c1);
	
	$task_log_query1 = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$last_id', '" . $assignees . "', '$task_log_c1', '" . $_SESSION['company_id'] . "','" . $_SESSION['user_sno'] . "')";
mysqli_query($conn, $task_log_query1);          
	
}   
	
$deadline_Date= $deadline;

if (!empty($assignees)) {
    

    $qry12 = "SELECT mobile, name, email,display_username FROM user WHERE sno IN ($assignees)";
    $get_em_detai = mysqli_query($conn, $qry12);

    

    while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
        $employees[] = [
            'mobile' => $print_deta['mobile'],
            'name'   => $print_deta['name'],
            'email'  => $print_deta['email']
        ];
		
		if (!empty($print_deta['display_username'])) {
    $replaceText = $print_deta['display_username'];
} else if (!empty($print_deta['name'])) {
    $replaceText = $print_deta['name'];
} else {
    $replaceText = '';
}

        if ($row_info['task_wttsup'] == 'Yes') {
            $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'add_task' AND company_id = '" . $_SESSION['company_id'] . "'";
            $rs_chk = mysqli_query($conn, $qry_chk) or die(mysqli_error($conn));
            $row_chk = mysqli_fetch_assoc($rs_chk);
            $type = $row_chk['type']; 
            $messages = trim($row_chk['content']);
            $template_name = $row_chk['template_name'];
            $messages = str_replace('#assignee_name', $replaceText, $messages);
            $messages = str_replace('#creator_name', $username, $messages);
            $messages = str_replace('#create_date', date('Y-m-d'), $messages);
            $messages = str_replace('#task_id', $last_id, $messages);
            $messages = str_replace('#task_headline', $task_headline, $messages);
            $messages = str_replace('#update_by', $username, $messages);
            $messages = str_replace('#status', 'New Open', $messages);
            $messages = str_replace('#deadline', $deadline_formatted, $messages);
            $messages = str_replace('#message', '-', $messages);
            $mobile = $print_deta['mobile']; 
            send_whatsapp_msg_queqe($mobile, $template_name, $type, $messages); 
        }

        /* ---------- email notifications ---------- */
   if ($row_info["email_alert_sup"] == 1 && $row_info["email_alert_user"] == 1) {

    $from_name      = $row_info["sender_email_name"];
    $from_email     = $row_info["sender_email"];
    $reply_to_name  = $row_info["reply_to_name"];
    $reply_to_email = $row_info["reply_to_email"];

    // Get Email Template
    $qry_email_temp = "
        SELECT *
        FROM email_template
        WHERE (company_id = '" . $_SESSION['company_id'] . "' OR company_id = 0)
          AND type = 'Task Add'
        ORDER BY (company_id = '" . $_SESSION['company_id'] . "') DESC, id DESC
        LIMIT 1
    ";

    $rs_email_temp  = mysqli_query($conn, $qry_email_temp);
    $res_email_temp = mysqli_fetch_assoc($rs_email_temp);

    $email_messages = $res_email_temp['content'];

    $email_messages = str_replace('#mail_data', $a_temp_message, $email_messages);

    $email_messages = str_replace(
        '#assignee_name',
        isset($replaceText) ? $replaceText : '',
        $email_messages
    );

    $email_messages = str_replace(
        '#creator_name',
        isset($username) ? $username : '',
        $email_messages
    );

    $email_messages = str_replace(
        '#task_id',
        isset($last_id) ? $last_id : '',
        $email_messages
    );

    $email_messages = str_replace(
        '#task_headline',
        isset($task_headline) ? $task_headline : '',
        $email_messages
    );

    $email_messages = str_replace(
        '#deadline',
        isset($deadline_formatted) ? $deadline_formatted : '',
        $email_messages
    );
	
	//echo $email_messages; die;

    task_leadofy_mail_api(
        'ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=',
        isset($res_email_temp['subject']) ? $res_email_temp['subject'] : '',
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
}

else {

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Added:Task Management/Added Task',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    if (!empty($_REQUEST['m_id'])) {

        $mid = $_REQUEST['m_id'];
        echo "<script>
            alert('Task is added successfully');
            window.location.href = 'all_task.php?p=1&m_id={$mid}&search';
        </script>";

    } 
    else if (!empty($_REQUEST['tid'])) {

        $tid = $_REQUEST['tid'];
        echo "<script>
            alert('Task is added successfully');
            window.location.href = 'all_task.php?p=1&l_id={$tid}&search';
        </script>";

    } 
	else if (!empty($_REQUEST['ord_id'])) {

        $order_id = $_REQUEST['ord_id'];
        echo "<script>
            alert('Task is added successfully');
            window.location.href = 'all_task.php?p=1&o_id={$order_id}&search';
        </script>";

    } 
    else {

        echo "<script>
            alert('Task is added successfully');
            window.location.href = 'all_task.php?p=1';
        </script>";
    }
}

exit;   
}
}
?>
