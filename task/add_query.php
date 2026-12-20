<?php 
include_once 'chklogin.php';

ini_set('display_errors', '1'); 
 ini_set('display_startup_errors', '1'); 
 error_reporting(E_ALL);

$current_time = date('Y-m-d H:i:s');

$setting_query = "SELECT * FROM user_task WHERE company_id='" . $_SESSION["company_id"] . "'";
($setting_record = mysqli_query($conn, $setting_query)) or die(mysqli_error($conn));
$setting_row = mysqli_fetch_assoc($setting_record);

/* ---------- user details (current user) ---------- */
$user_sno = $_SESSION['user_sno'];
$user_details_query = "SELECT name, display_username FROM user WHERE sno='$user_sno' LIMIT 1";
$user_details_result = mysqli_query($conn, $user_details_query);
$user_row = mysqli_fetch_assoc($user_details_result);

$username = !empty($user_row['display_username'])
    ? $user_row['display_username']
    : $user_row['name'];

/* ---------- form inputs (escaped) ---------- */
$task_headline = mysqli_real_escape_string($conn, isset($_POST['task']) ? $_POST['task'] : '');
$task_content  = mysqli_real_escape_string($conn, isset($_POST['content']) ? $_POST['content'] : '');
$customer      = mysqli_real_escape_string($conn, isset($_POST['Customer']) ? $_POST['Customer'] : '');
$category      = mysqli_real_escape_string($conn, isset($_POST['category']) ? $_POST['category'] : '');
$task_type     = mysqli_real_escape_string($conn, isset($_POST['task_type']) ? $_POST['task_type'] : '');
$custom_date   = isset($_POST['com_date']) ? $_POST['com_date'] : '';
$deadline      = isset($_POST['com_data']) ? $_POST['com_data'] : '';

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
        $deadline_formatted = NULL;
}

/* ---------- Assignees ---------- */
$assignees = (!empty($_POST['Assignee']) && is_array($_POST['Assignee']))
    ? implode(',', $_POST['Assignee'])
    : '';

$assignee_names = array();

if (!empty($assignees)) {

    $assignee_query = "SELECT name, display_username
                       FROM user
                       WHERE sno IN ($assignees)";

    $assignee_result = mysqli_query($conn, $assignee_query);

    while ($row = mysqli_fetch_assoc($assignee_result)) {

        $assignee_names[] = !empty($row['display_username'])
            ? $row['display_username']
            : $row['name'];
    }
}

$assignee_names_string = implode(', ', $assignee_names);

/* ---------- hidden inputs ---------- */
$ticket_subject = mysqli_real_escape_string(
    $conn,
    isset($_POST['ticket_subject']) ? $_POST['ticket_subject'] : ''
);

$sub_task = mysqli_real_escape_string(
    $conn,
    isset($_POST['sub_task']) ? $_POST['sub_task'] : ''
);

$task_sn = mysqli_real_escape_string(
    $conn,
    isset($_POST['task_sn']) ? $_POST['task_sn'] : '0'
);

$ticket_id = mysqli_real_escape_string(
    $conn,
    isset($_POST['ticket_id']) ? $_POST['ticket_id'] : '0'
);

$ticket_user_id = mysqli_real_escape_string(
    $conn,
    isset($_POST['ticket_user_id']) ? $_POST['ticket_user_id'] : '0'
);

$tid = mysqli_real_escape_string(
    $conn,
    isset($_POST['tid']) ? $_POST['tid'] : '0'
);

$ord_id = mysqli_real_escape_string(
    $conn,
    isset($_POST['ord_id']) ? $_POST['ord_id'] : '0'
);

$redirect_url = isset($_POST['redirect_url'])
    ? $_POST['redirect_url']
    : 'all_task';

/* ---------- file upload ---------- */
// $task_file = ''; 
// if (!empty($_FILES['task_file']['tmp_name'])) { 
// $dir = $_SERVER["DOCUMENT_ROOT"] . "/task_manage/"; 
// $filename = time() . "_" . basename($_FILES['task_file']['name']); 
// $filepath = $dir . $filename; 
// if (move_uploaded_file($_FILES['task_file']['tmp_name'], $filepath)) { 
// $task_file = $filename; 
// } 
// }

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





if (!empty($tid))              $task_type_new = 'Sales-Task';
if (!empty($ord_id))           $task_type_new = 'Order-Task';
if (!empty($sub_task))         $task_type_new = 'Sub-Task';
if (!empty($ticket_id) && !empty($ticket_subject))       $task_type_new = 'Service-Task';
if (!empty($ticket_user_id) && !empty($ticket_subject))  $task_type_new = 'Service-Task';



$task_type_new = 'Sub-Task';



if($sub_task == 'Service-Task'){
	$task_type_new = 'Service-Sub-Task';          
}


if($sub_task == 'Order-Task'){
	$task_type_new = 'Order-Sub-Task';
}

if($sub_task == 'Sales-Task'){
	$task_type_new = 'Sales-Sub-Task';
}

if($sub_task == 'Project-Task'){
	$task_type_new = 'Project-Sub-Task';
}                 

/* ---------- redirect logic ---------- */
if (!empty($task_sn)) {
    $redirect_url = 'edit_checklist_task.php?task_id=' . $task_sn;
} else if (!empty($sub_task)) {
    $redirect_url = 'checklist-task1';
}

/* ---------- task log build (single variable) ---------- */
$task_log_c  = "<strong>Add New Task</strong><br>";
$task_log_c .= "<strong>Deadline:</strong> $custom_date &nbsp|&nbsp";
$task_log_c .= "<strong>Date:</strong> $deadline_formatted&nbsp|&nbsp";
$task_log_c .= "<strong>Category:</strong> $category&nbsp|&nbsp";
$task_log_c .= "<strong>Add By ID:</strong> " . (isset($_SESSION['user_sno']) ? $_SESSION['user_sno'] : '') . "&nbsp|&nbsp";
$task_log_c .= "<strong>Add By Name:</strong> $username&nbsp|&nbsp";
$task_log_c .= "<strong>Assignee ID:</strong> $assignees&nbsp|&nbsp";
$task_log_c .= "<strong>Assignee Name:</strong> $assignee_names_string&nbsp|&nbsp";
if (!empty($_REQUEST['ticket_id']) && 
    !empty($_REQUEST['ticket_subject']) && 
    $_REQUEST['ticket_id'] != '0') {

    $task_log_c .= "<strong>Ticket ID:</strong> $ticket_id&nbsp|&nbsp";
}


if (!empty($_REQUEST['ticket_user_id']) && 
    !empty($_REQUEST['ticket_subject']) && 
    $_REQUEST['ticket_id'] != '0') {

    $task_log_c .= "<strong>Ticket ID:</strong> $ticket_id&nbsp|&nbsp";
}


if (!empty($_REQUEST['tid'])) {
    $task_log_c .= "<strong>Sales ID:</strong> $tid&nbsp|&nbsp";
}

if (!empty($_REQUEST['ord_id'])) {
    $task_log_c .= "<strong>Order ID:</strong> $ord_id<br>";
}


$task_log_c .= "<strong>Task Headline:</strong> " . (isset($_REQUEST['task']) ? $_REQUEST['task'] : '') . "<br>";
$task_log_c .= "<strong>Task Details:</strong> $task_content<br>";




/* ---------- insert task_content ---------- */
$qry_insert = "
    INSERT INTO task_content 
    SET 
        task            = '$task_headline',
        status          = 'New Open',
        task_update_at  = '$current_time',
        task_type       = '$task_type',
        content         = '$task_content',
        com_date        = '$custom_date',
        com_data        = '$deadline_formatted',
        category        = '$category',
        emp_id          = '$assignees',
        ticket_id       = '$ticket_id',
        task_type_new   = '$task_type_new',
        tid             = '$tid',
        order_id        = '$ord_id',
        add_by          = '".$user_sno."',
        add_date        = '$current_time',
        cust_id         = '$customer',
        task_file       = '$task_file',  
        is_sub_task       = 'Yes',  
        company_id      = '".$_SESSION['company_id']."'
";
mysqli_query($conn, $qry_insert);
$last_id = mysqli_insert_id($conn);

/* ---------- insert into sub_task (kept same) ---------- */
/* Note: original code used $_SESSION['company'] — keeping it identical */
$log_query = "INSERT INTO `sub_task` SET task_id='$last_id',company='".$_SESSION['company']."'";
$r_log = mysqli_query($conn, $log_query); 

/* ---------- insert into task_log ---------- */
$task_log_query = "INSERT INTO task_log
(task_id, assignee_id, task_comment, company_id, update_by)
VALUES
(
    '$last_id',
    '$assignees',
    '" . mysqli_real_escape_string($conn, $task_log_c) . "',
    '" . $_SESSION['company_id'] . "',
    '" . (isset($_SESSION['user_sno']) ? $_SESSION['user_sno'] : '') . "'
)";

mysqli_query($conn, $task_log_query);


//added sub-task from edit page of task 




//image log 

if(!empty($task_file)){
	
	$file_url = "http://mudserp.co.in/task_manage/$task_file";         
$task_log_c1  = "<strong>File Uploaded:</strong>&nbsp";
$task_log_c1 .= "<a href=\"$file_url\" download class=\"btn btn-sm btn-info\">Download File</a>&nbsp|&nbsp";
$task_log_c1 .= "<strong>Uploaded By:</strong> $username";
$task_log_c1 = mysqli_real_escape_string($conn, $task_log_c1);
	
	$task_log_query1 = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)   
VALUES ('$last_id', '" . $assignees . "', '$task_log_c1', '" . $_SESSION['company_id'] . "','" . (isset($_SESSION['user_sno']) ? $_SESSION['user_sno'] : '') . "')";
mysqli_query($conn, $task_log_query1);          
	
}




$_SESSION["success"] = "Task is added successfully";


if (!empty($error_msg)) {
    echo "<script>alert('" . addslashes($error_msg) . "');</script>";
}

if(!empty($_POST['sub_task'])){
	 $task_id_subject = $last_id . "-" . $task_headline;
    $sql_subtask = "INSERT INTO checklist_tasks (task_id_subject, company_id,edit_task,user_id,task_content_sno) VALUES ('$task_id_subject', '".$_SESSION['company_id']."','Yes','".$_SESSION['user_sno']."','$task_sn')";
	mysqli_query($conn,$sql_subtask); 
 header("Location: edit_checklist_task.php?task_id=$task_sn");	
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
?>
