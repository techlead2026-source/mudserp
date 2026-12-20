<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);


													
													
$qrytra =
    "select * from user where company='" .
    $_SESSION["company"] .
    "' and user_status='Active' order by name";
($rstr = mysqli_query($db,$qrytra)) or die(mysqli_error($db));
$assign_email = $rst["email"] ?? '';
$assign = "";
while ($rst = mysqli_fetch_assoc($rstr)) {
    $assign .=
        '<option value="' . $rst["sno"] . '">' . $rst["name"] . "</option>";
}



/*$single_query="select * from user where sno='".$_SESSION['user_sno']."' order by name";
$single_record = mysqli_query($db,$single_query) or die (mysqli_error($db));
$login_row = mysqli_fetch_assoc($single_record);*/

$setting_query =
    "select * from user_task where company_id='" .
    $_SESSION["company_id"] .
    "'";
($setting_record = mysqli_query($db,$setting_query)) or die(mysqli_error($db));
$setting_row = mysqli_fetch_assoc($setting_record);
//print_r($row);

$emp_array = [];
$assignee_arr = [];
$qrytra =
    "select * from user where company='" .
    $_SESSION["company"] .
    "' order by name";
($rstr = mysqli_query($db,$qrytra)) or die(mysqli_error($db));
$assign = "";
while ($rst = mysqli_fetch_assoc($rstr)) {
    $rst1 = $rst["name"];
    $rst2 = $rst["sno"];
    $rst3 = $rst["email"];
    $emp_array[$rst1] = $rst2;
    $assignee_arr[$rst3] = $rst2;
}

if (isset($_POST["submit"])) {
    $errors = [];
	$er2 = '';
    $content = $_POST['content'];  // Get content from textarea
  
   

    if (isset($_POST["task"]) && $_POST["task"] == "") {
        $errors[] = "Please enter task headline";
    }


    if (isset($_POST["task_type"]) && $_POST["task_type"] == "Yes") {
        if (isset($_POST["content"]) && empty($_POST["content"][0])) {
            $errors[] = "Please enter task details";
        }
    } else {
        if (isset($_POST["content"]) && empty($_POST["content"])) {
            $errors[] = "Please enter task details";
        }
    }

    if (!isset($_POST["Assignee"])) {
        $errors[] = "Please select atlease one assignee";
    }
    if (isset($_POST["Assignee"]) && empty($_POST["Assignee"])) {
        $errors[] = "Please select atlease one assignee";
    }

    if (isset($_POST["com_date"]) && $_POST["com_date"] == "") {
        $errors[] = "Please enter task deadline date";
    }

    if (isset($_POST["comment"]) && $_POST["comment"] == "") {
        $errors[] = "Please enter comment";
    }

    if (php8_count($errors) > 0) {
        $_SESSION["errors"] = $errors;
        header("Location:" . $_SERVER["PHP_SELF"]);
        exit();
    } else {
        $target_dir = $_SERVER["DOCUMENT_ROOT"] . "/task_manage/";
        $target_file = $target_dir . basename($_FILES["task_file"]["name"]);
        $uploadOk = 1;
        $img_name = date("Y-md:h:s");
        $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
        $upload_file = $target_dir . $img_name . "." . $imageFileType;
        $task_file = $img_name . "." . $imageFileType;
        // Check if image file is a actual image or fake image
        $task_log_c = "";
		
		
		$check = false;
        if(isset($_FILES["task_file"]) && !empty($_FILES["task_file"]["tmp_name"])){
            $check = getimagesize($_FILES["task_file"]["tmp_name"]);
        }
		
		
		
		
		
		
        $task_headline = "";
        if ($_REQUEST["task"]) {
            $er .=
                "task='" . mysqli_real_escape_string($db,$_REQUEST["task"]) . "',";
            $task_log_c .=
                "<strong>Add New Task</strong><br> <strong> Task Headline: </strong>" .
                $_REQUEST["task"];
            $er .= "status='New Open',";
            $current_date = date("Y-m-d H:i:s");
            $er .= "task_update_at='" . $current_date . "',";
            $task_headline = $_REQUEST["task"];
        }
		
		
		
        if (isset($_REQUEST["task_type"]) && $_REQUEST["task_type"] != '') {
            $er .=
                "task_type='" .
                mysqli_real_escape_string($db,$_REQUEST["task_type"]) .
                "',";
        }
		
		
		
        $task_details_email = "";
		
        if (is_array($content)) {
    $content = implode('', $content);
}
if (preg_match('/<img[^>]+src="([^">]+)"/', $content, $matches)) {
    $content1 = htmlspecialchars($matches[1]);
    $er .= "content='" . mysqli_real_escape_string($db, $content1) . "',";
}

        else if (!empty($_REQUEST["content"])) {
            $t_data = $_REQUEST["content"];
            if (isset($_REQUEST["task_type"]) && $_REQUEST["task_type"] == "Yes") {
                $da = $_REQUEST["content"];
                $custom_data = json_encode($da);
                $t_data = "";
                $mail_content = "<ul>";
                foreach ($_REQUEST["content"] as $re) {
                    $t_data .= $re . "<br>";
                    $mail_content .= "<li>" . $re . "</li>";
                }
                $mail_content .= "</ul>";
                $er .=
                    "content='" . mysqli_real_escape_string($db,$custom_data) . "',";
					
                $task_log_c .=
                    "<strong> Task Details: </strong>" . implode(",", $da);	
                $task_details_email = $mail_content; //implode(",",$da);
				
				
            }else {
                $er .=
                    "content='" .
                    mysqli_real_escape_string($db,$_REQUEST["content"]) .
                    "',";
                $task_log_c .=
                    "<strong> Task Details: </strong>" .
                    substr(mysqli_real_escape_string($db,$_REQUEST["content"]), 0, 70);
                $task_details_email = $_REQUEST["content"];
            }
        }
		
		
		
        //
        /*echo "<pre>";
        echo "@@@";
        print_r($task_details_email);die;*/

        if ($_REQUEST["com_date"]) {
            $er .=
                "com_date='" .
                mysqli_real_escape_string($db,$_REQUEST["com_date"]) .
                "',";
            $task_log_c .=
                "<strong> Deadline: </strong>" . $_REQUEST["com_date"];
        }
		
		
        $deadline = "";
        if ($_REQUEST["com_data"]) {
            $er .=
                "com_data='" .
                mysqli_real_escape_string($db,
                    date("Y-m-d H:i:s", strtotime($_REQUEST["com_data"]))
                ) .
                "',";
				
				
            if ($_REQUEST["com_date"] == "Custom Date") {
                $task_log_c .=
                    "<strong> Date: </strong>" .
                    date("Y-m-d H:i:s", strtotime($_REQUEST["com_data"]));
                $deadline = date(
                    "Y-m-d H:i:s",
                    strtotime($_REQUEST["com_data"])
                );
            }
        } 
		
		
		else {
            if (
                $_REQUEST["com_date"] == "Custom Date" ||
                $_REQUEST["com_date"] == "Today" ||
                $_REQUEST["com_date"] == "ASAP"
            ) {
                $task_log_c .= "<br> Date: " . date("Y-m-d H:i:s");
            }
            if ($_REQUEST["com_date"] == "Today") {
                $er .= "com_data='" . date("Y-m-d 19:00:00") . "',";
                $deadline = date("Y-m-d 19:00:00");
            }
            if ($_REQUEST["com_date"] == "ASAP") {
                $new_time = date("Y-m-d H:i:s", strtotime("+3 hours"));
                $er .= "com_data='" . $new_time . "',";
                $deadline = $new_time;
            }
        }
		
		
		
		
        if ($_REQUEST["category"]) {
            $er .=
                "category='" .
                mysqli_real_escape_string($db,$_REQUEST["category"]) .
                "',";
            $task_log_c .=
                "<strong> Category: </strong>" . $_REQUEST["category"];
        }
		
		
        $assignee_id = [];
        if ($_REQUEST["Assignee"]) {
            $assignee_id = implode(",", $_REQUEST["Assignee"]);
            $er .= "emp_id='" . mysqli_real_escape_string($db,$assignee_id) . "',";
            $task_log_c .=
                "<strong> Add By ID: </strong>" . $_SESSION["user_sno"];
            $task_log_c .=
                "<strong> Add By Name: </strong>" . $_SESSION["user_name"];

            $user_list = "";
            if (is_array($_REQUEST["Assignee"])) {
                foreach ($_REQUEST["Assignee"] as $value) {
                    $emp_name = array_search($value, $emp_array);
                    $user_list .= "$emp_name" . ",";
                }
                $user_list = rtrim($user_list, ",");
            }
            $task_log_c .= "<strong> Assignee ID: </strong>" . $assignee_id;
            $task_log_c .= "<strong> Assignee Name: </strong>" . $user_list;
        }
		
		

        if (
            isset($_REQUEST["ticket_id"]) &&
            $_REQUEST["ticket_id"] != "" &&
            isset($_REQUEST["ticket_subject"]) &&
            $_REQUEST["ticket_subject"] != ""
        ) {
            $ticket_id = mysqli_real_escape_string($db,$_REQUEST["ticket_id"]);
            $er .= "ticket_id='" . $ticket_id . "',";
			$er .= "task_type_new='Service-Task',";
            $task_log_c .= "<strong> Ticket ID: </strong>" . $ticket_id;
        }
		
        if (
            isset($_REQUEST["ticket_user_id"]) &&
            $_REQUEST["ticket_user_id"] != "" &&
            isset($_REQUEST["ticket_subject"]) &&
            $_REQUEST["ticket_subject"] != ""
        ) {
            $ticket_id = mysqli_real_escape_string($db,$_REQUEST["ticket_user_id"]);
            $er .= "ticket_id='" . $ticket_id . "',";
			$er .= "task_type_new='Service-Task',";
            $task_log_c .= "<strong> Ticket ID: </strong>" . $ticket_id;
        }
		
		
		if (
            isset($_REQUEST["tid"]) &&
            $_REQUEST["tid"] != ""
        ) {
            $tid = mysqli_real_escape_string($db,$_REQUEST["tid"]);
            $er .= "tid='" . $tid . "',";
            $er .= "task_type_new='Sales-Task',";
            $task_log_c .= "<strong> Sales ID: </strong>" . $tid;
        }
		
		
		if (
            isset($_REQUEST["ord_id"]) &&
            $_REQUEST["ord_id"] != ""
        ) {
            $ord_id = mysqli_real_escape_string($db,$_REQUEST["ord_id"]);
            $er .= "order_id='" . $ord_id . "',";
            $er .= "task_type_new='Order-Task',";
            $task_log_c .= "<strong> Order ID: </strong>" . $ord_id; 
        }
		
		
		
		if (isset($_REQUEST['sub_task'])) {
    $er .= "task_type_new='Sub-Task',";
}

	


		
		if (isset($_REQUEST['task_sn'])) {
    $redirect_url = 'edit_checklist_task.php?task_id=' . $_REQUEST['task_sn'];
}

		
		else if(isset($_REQUEST['sub_task'])){
		$redirect_url='checklist-task1';	
		}

        else if (
            isset($_REQUEST["redirect_url"]) &&
            $_REQUEST["redirect_url"] != ""
        ) {
            $redirect_url = $_REQUEST["redirect_url"];
        } else {
            $redirect_url = "all_task";
        }
		
		

        if ($check !== false) {
            $uploadOk = 1;
            if ($_FILES["task_file"]["size"] > 500000) {
                echo "<script>alert('Sorry, your file is too large.');</script>";
                $uploadOk = 0;
            } else {
                if (
                    move_uploaded_file(
                        $_FILES["task_file"]["tmp_name"],
                        $upload_file
                    )
                ) 
				
				{
                    $er .= "task_file='" . $task_file . "',";
                    $ddadr =
                        "add_by='" .
                        $_SESSION["user_sno"] .
                        "',add_date='" .
                        date("Y-m-d H:i:s") .
                        "',cust_id = '" .
                        $_REQUEST["Customer"] .
                        "', $er" .
                        "company_id='" .
                        $_SESSION["company_id"] .
                        "'";
                    $query1 = "INSERT INTO `task_content` SET $ddadr ";
                    ($rstrans = mysqli_query($db,$query1)) or
                        die(mysqli_error($db));
						
						
						
                    //                -------------------
                    $qry_maxid = "select max(sno) as maxid from task_content";
                    ($rs_maxid = mysqli_query($db,$qry_maxid)) or
                        die(mysqli_error($db));
                    $row_maxid = mysqli_fetch_array($rs_maxid);
                    $last_id = $row_maxid["maxid"];
                    $er2 .= "task_comment='" . $task_log_c . "',";
                    $ddadr =
                        "task_id='" .
                        $last_id .
                        "', assignee_id='" .
                        $assignee_id .
                        "', $er2" .
                        "company_id='" .
                        $_SESSION["company_id"] .
                        "'";

                    $custom = $_REQUEST["custom"];
                    $date = $_REQUEST["date"];
                    $time = $_REQUEST["time"];
                    $custom = json_encode($custom, true);
                    $date = json_encode($date, true);
                    $time = json_encode($time, true); 

                    $ddadr1 =
                        "task_id='" .
                        $last_id .
                        "', text='" .
                        $custom .
                        "',date='" .
                        $date .
                        "',time='" .
                        $time .
                        "'";

                    $log_query = "INSERT INTO `sub_task` SET $ddadr1 ";

                    ($r_log = mysqli_query($db,$log_query)) or
                        die(mysqli_error($db));

                    $log_query = "INSERT INTO `task_log` SET $ddadr ";
                    ($r_log = mysqli_query($db,$log_query)) or
                        die(mysqli_error($db));
						
						
						
						

                    /**** email *****/
                    /**** email *****/
                    if ($setting_row["email_alert_sup"] == 1) {
                        if ($setting_row["email_alert_user"] == 1) {
                            /*$setting_query="select * from user_task where company='".$_SESSION['company']."'";
                            $setting_record = mysqli_query($db,$setting_query) or die (mysqli_error($db));
                            $setting_row = mysqli_fetch_assoc($setting_record);*/

                            /*if($setting_row['receive_email_alert'] == 'Activate')
                             {*/
                            $from_name = $setting_row["sender_email_name"];
                            $from_email = $setting_row["sender_email"];

                            $subject =
                                "Task Id-" . $last_id . " # " . $_POST["task"];
                            $message = 'Hey <b>#ASSIGNEE_NAME</b>,<br/>
                                            <b>#CREATOR_NAME</b> has assigned a new task to you, 
                                            Please look in to the same & update accordingly in time.<br/> <br/> 
                                            
                                            <b>Task Details :</b> #TASKDETAILS<br/><br/>
                                            <b>Task Headline :</b> #TASKHEALINE<br/>
                                            <b>Current Status : </b> #TASKSTATUS <br/>
                                            <b> Deadline : </b> #TASKDEADLINE <br/>
                                            <b> Task Id : </b> #TASKID <br/><br/><br/> <br/><br/>
                                            Regards <br/>
                                            Task Admin';

                            $message = str_replace(
                                "#mail_data",
                                $message,
                                $a_temp_message
                            );
                            $message = str_replace(
                                "#CREATOR_NAME",
                                $_SESSION["user_name"],
                                $message
                            );
                            $message = str_replace(
                                "#TASKHEALINE",
                                $task_headline,
                                $message
                            );
                            $message = str_replace(
                                "#TASKDETAILS",
                                $task_details_email,
                                $message
                            );
                            $message = str_replace(
                                "#TASKSTATUS",
                                "New Open",
                                $message
                            );
                            $message = str_replace(
                                "#TASKDEADLINE",
                                $deadline,
                                $message
                            );
                            $message = str_replace(
                                "#TASKID",
                                $last_id,
                                $message
                            );

                            foreach ($_REQUEST["Assignee"] as $key => $value) {
                                $to = array_search($value, $assignee_arr);
                                $assignee_name = array_search(
                                    $value,
                                    $emp_array
                                );
                                $message = str_replace(
                                    "#ASSIGNEE_NAME",
                                    $assignee_name,
                                    $message
                                );
                                //send_mail($message, $subject, $to, $from_email, $from_name);
                                $headers =
                                    "From:" .
                                    $from_name .
                                    " <" .
                                    $from_email .
                                    ">";
                                leadofy_mail_api(
                                    "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                                    $subject,
                                    $to,
                                    "1",
                                    $message,
                                    "#",
                                    $from_name,
                                    $from_email
                                );
								
								//whatsapp template
								
								
                            }
                            /*}*/
                        }
                    }
					
					
                    /**** end email *****/

                    $_SESSION["success"] = "Task is added successfully";
                    if (
                        isset($_REQUEST["ticket_id"]) &&
                        $_REQUEST["ticket_id"] != "" &&
                        isset($_REQUEST["ticket_subject"]) &&
                        $_REQUEST["ticket_subject"] != ""
                    ) {
                        header(
                            "Location:" .
                                SITE_URL .
                                "admin/support/ticket_add.php?id=" .
                                $_REQUEST["ticket_id"]
                        );
                        exit();
                    } elseif (
                        isset($_REQUEST["ticket_user_id"]) &&
                        $_REQUEST["ticket_user_id"] != "" &&
                        isset($_REQUEST["ticket_subject"]) &&
                        $_REQUEST["ticket_subject"] != ""
                    ) {
                        header(
                            "Location:" .
                                SITE_URL .
                                "user/support/ticket_add.php?id=" .
                                $_REQUEST["ticket_user_id"]
                        );
                        exit();
                    }
                    header(
                        "Location:" .
                            SITE_URL .
                            "task/" .
                            $redirect_url .
                            ".php?p=1"
                    );
                    exit();
                    // -------------------
                    echo "<script>alert('Task is added successfully');" .
                        "window.location='index.php?p=1';" .
                        "</script>";
                } else {
                    echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
                }
            }
        } else {
            // print_r($_REQUEST);
            // die;
$timer_query  = "Select * from customer where name =  '".$_REQUEST["Customer"]."' ";
                                    
                               $timer_re = mysqli_query($db,$timer_query) or die(mysqli_error($db));
                               $value = mysqli_fetch_assoc($timer_re);
            $ddadr =
                "add_by='" .
                $_SESSION["user_sno"] .
                "',cust_id = '" .
                $_REQUEST["Customer"] .
                "',billing_price_per_hour = '" .
                $value['billing_price_per_hour'] .
                "', add_date='" .
                date("Y-m-d H:i:s") .
                "', $er" .
                "company_id='" .
                $_SESSION["company_id"] .
                "'";
            $query1 = "INSERT INTO `task_content` SET $ddadr ";

         
            ($rstrans = mysqli_query($db,$query1)) or die(mysqli_error($db));
			
			
			
              
            //                -------------------
            $qry_maxid = "select max(sno) as maxid from task_content";
            ($rs_maxid = mysqli_query($db,$qry_maxid)) or die(mysqli_error($db));
            $row_maxid = mysqli_fetch_array($rs_maxid);
            $last_id = $row_maxid["maxid"];
			
            $er2 .= "task_comment='" . $task_log_c . "',";
            $ddadr =
                "task_id='" .
                $last_id .
                "', assignee_id='" .
                $assignee_id .
                "', $er2" .
                "company_id='" .
                $_SESSION["company_id"] .
                "'";

            $custom = $_REQUEST["custom"] ?? '';
            $date = $_REQUEST["date"] ?? '';
            $time = $_REQUEST["time"] ?? '';
            $custom = json_encode($custom, true);
            $date = json_encode($date, true);
            $time = json_encode($time, true);

            $ddadr1 =
                "task_id='" .
                $last_id .
                "', text='" .
                $custom .
                "',date='" .
                $date .
                "',time='" .
                $time .
                "'";

            $log_query = "INSERT INTO `sub_task` SET $ddadr1 ";

            ($r_log = mysqli_query($db,$log_query)) or die(mysqli_error($db));

            $log_query = "INSERT INTO `task_log` SET $ddadr ";
            ($r_log = mysqli_query($db,$log_query)) or die(mysqli_error($db));
			
			
			  $qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
    $rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
    $row_info = mysqli_fetch_assoc($rs_info);
			
			$ta_h= trim(strip_tags($task_headline)); 
			$created_by= $_SESSION['user_id'];
			$deadline_Date= $deadline;
          $emp_code = $_REQUEST["Assignee"];  
		  
$emp_code_str = implode("','", $emp_code);  
 $qry12 = "SELECT mobile, name,email FROM user WHERE sno IN ('$emp_code_str')";
$get_em_detai = mysqli_query($db, $qry12);
$employees = []; 
while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
    $employees[] = [
        'mobile' => $print_deta['mobile'],
        'name' => $print_deta['name'],
        'email' => $print_deta['email']
    ];
	if($row_info['task_wttsup'] == 'Yes') 
            {
				$qry_uname= "select name from user where userid='$created_by'";
				$rownameget= mysqli_query($db,$qry_uname);
				$getnameu= mysqli_fetch_assoc($rownameget);
	 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'add_task' AND company_id = '".$_SESSION['company_id']."'";
						$rs_chk = mysqli_query($db,$qry_chk) or die (mysqli_error($db));
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						$messages = trim($row_chk['content']);
						$template_name = $row_chk['template_name'];
						
						
						
						
if (isset($print_deta['name']) && $print_deta['name'] != '') {
    $messages = str_replace('#assignee_name', $print_deta['name'], $messages);
} else {
    $messages = str_replace('#assignee_name', '', $messages);
}

if (isset($getnameu['name']) && $getnameu['name'] != '') {
    $messages = str_replace('#creator_name', $getnameu['name'], $messages);
} else {
    $messages = str_replace('#creator_name', '', $messages);
}

$messages = str_replace('#create_date', date('Y-m-d'), $messages);

if (isset($last_id) && $last_id != '') {
    $messages = str_replace('#task_id', $last_id, $messages);
} else {
    $messages = str_replace('#task_id', '', $messages);
}

if (isset($ta_h) && $ta_h != '') {
    $messages = str_replace('#task_headline', $ta_h, $messages);
} else {
    $messages = str_replace('#task_headline', '', $messages);
}

if (isset($getnameu['name']) && $getnameu['name'] != '') {
    $messages = str_replace('#update_by', $getnameu['name'], $messages);
} else {
    $messages = str_replace('#update_by', '', $messages);
}

$messages = str_replace('#status', 'New Open', $messages);

if (isset($deadline_Date) && $deadline_Date != '') {
    $messages = str_replace('#deadline', $deadline_Date, $messages);
} else {
    $messages = str_replace('#deadline', '', $messages);
}

$messages = str_replace('#message', '-', $messages);


						
						// $mobile = 8273626984; 
						$mobile = $print_deta['mobile']; 
						//$mobile = substr($mobile, -10);   
						

						
							// $token = "cm7bkj7p1kn2pl1jwju9zpmoi"; 
						// $phone = "91" . $mobile;     
						// $message = urlencode($messages); 
// $url = "https://wasmsapi.com/api/sendText?token=$token&phone=$phone&message=$message";
// $response = file_get_contents($url);


						send_whatsapp_msg($mobile,$template_name,$type,$messages); 
}


//email code starts now 
						
						if ($setting_row["email_alert_sup"] == 1) {
                if ($setting_row["email_alert_user"] == 1) {
                    
                    $from_name = $setting_row["sender_email_name"];
                    $from_email = $setting_row["sender_email"];
					
					$qry_uname= "select name from user where userid='$created_by'";
				$rownameget= mysqli_query($db,$qry_uname);
				$getnameu= mysqli_fetch_assoc($rownameget);
		
		

						$qry_email_temp = "
    SELECT * 
    FROM email_template 
    WHERE (company_id = '".$_SESSION['company_id']."' OR company_id = 0) 
      AND type = 'Task Add' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						 $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message);
						 $email_messages = str_replace('#assignee_name',$print_deta['name'],$email_messages);
					 $email_messages = str_replace('#creator_name',$getnameu['name'],$email_messages);
						 $email_messages = str_replace('#task_id',$last_id,$email_messages);
						 $email_messages = str_replace('#task_headline',$ta_h,$email_messages);
						 $email_messages = str_replace('#deadline ',$deadline_Date,$email_messages);
						 
						 // echo $row_mail_format['temp_format'];
						 // echo $email_messages; die;

						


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
	
//email integration ends now	
						
						
}



 
 //insert checklist task

if (isset($_REQUEST['sub_task'])) {
	//echo "string"; die;
	 $task_id_subject = $last_id . "-" . $ta_h;
	 
	 if(isset($_REQUEST['task_sn'])){
		 $edit_task="Yes";
	 }else{
		 $edit_task="No";
	 }
	 
    $sql = "INSERT INTO checklist_tasks (task_id_subject, company_id,user_id,edit_task) VALUES ('$task_id_subject', '".$_SESSION['company_id']."','".$_SESSION['user_sno']."','$edit_task')";
	mysqli_query($db,$sql);
	//echo "<script>window.location.href='checklist-task1.php';</script>"; 
} 	
			
			
			
						
            if (!empty($emp_code)) {
                foreach ($emp_code as $key => $value) {
                    $qrytrans111111 =
                        "Select access_token,refresh_token from `google_token` where userid = '" .
                        $value .
                        "'  ";
                    ($rstr11111111 = mysqli_query($db,$qrytrans111111)) or
                        die(mysqli_error($db));
                    $rowtrans11111 = mysqli_fetch_assoc($rstr11111111);

                    if ($rowtrans11111) {
                        $title = $_REQUEST["task"];
                        $content = mysqli_real_escape_string($db,$_REQUEST["content"]);
                        if ($_REQUEST["com_data"]) {
                            # code...
                            $d = $_REQUEST["com_data"];
                        } else {
                            $d = date("Y-m-d");
                        }
                        $d = date("Y-m-d", strtotime($d));

                        $url = "http://wasms2.leadofy.com/google/index.php";
                        $postData = [
                            "id" => $value,
                            "title" => $title,
                            "content" => $content,
                            "datet" => $d,
                        ];

                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                        $response = curl_exec($ch);
                        if (curl_errno($ch)) {
                            echo "cURL error: " . curl_error($ch);
                        }
                        curl_close($ch);
                        $data = json_decode($response);

                        $tasklistId = $data->tasklistId;
                        $googel_task_id = $data->task_id;

                        if($tasklistId){
                            $query =
                            "Insert into tbl_googel_task_id SET google_task_list_id='" .
                            $tasklistId .
                            "',googel_task_id='" .
                            $googel_task_id .
                            "', task_id='" .
                            $last_id .
                            "',user_id='" .
                            $value.
                            "',status=0";
                            ($r_log = mysqli_query($db,$query)) or
                            die(mysqli_error($db));

                        }

                       
                    }
                }
            }

            /**** email *****/
            // if ($setting_row["email_alert_sup"] == 1) {
                // if ($setting_row["email_alert_user"] == 1) {
                    
                    // $from_name = $setting_row["sender_email_name"];
                    // $from_email = $setting_row["sender_email"];

                    // $subject = "Task Id-" . $last_id . " # " . $_POST["task"];
                    // $message = 'Hey <b>#ASSIGNEE_NAME</b>,<br/>
                                    // <b>#CREATOR_NAME</b> has assigned a new task to you, 
                                    // Please look in to the same & update accordingly in time.<br/> <br/> 
                                    
                                    // <b>Task Details :</b> #TASKDETAILS<br/><br/>
                                    // <b>Task Headline :</b> #TASKHEALINE<br/>
                                    // <b>Current Status : </b> #TASKSTATUS <br/>
                                    // <b> Deadline : </b> #TASKDEADLINE <br/>
                                    // <b> Task Id : </b> #TASKID <br/><br/><br/> <br/><br/>
                                    // Regards <br/>
                                    // Task Admin';

                    // $message = str_replace( 
                        // "#mail_data",
                        // $message,
                        // $a_temp_message
                    // );
                    // $message = str_replace(
                        // "#CREATOR_NAME",
                        // $_SESSION["user_name"],
                        // $message
                    // );
                    // $message = str_replace(
                        // "#TASKHEALINE",
                        // $task_headline,
                        // $message
                    // );
                    // $message = str_replace(
                        // "#TASKDETAILS",
                        // $task_details_email,
                        // $message
                    // );
                    // $message = str_replace("#TASKSTATUS", "New Open", $message);
                    // $message = str_replace(
                        // "#TASKDEADLINE",
                        // $deadline,
                        // $message
                    // );
                    // $message = str_replace("#TASKID", $last_id, $message);

                    // foreach ($_REQUEST["Assignee"] as $key => $value) {
                        // $to = array_search($value, $assignee_arr);
                        // $assignee_name = array_search($value, $emp_array);
                        // $message = str_replace(
                            // "#ASSIGNEE_NAME",
                            // $assignee_name,
                            // $message
                        // );
                        
                        // $headers =
                            // "From:" . $from_name . " <" . $from_email . ">";
                        // leadofy_mail_api(
                            // "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                            // $subject,
                            // $to,
                            // "1",
                            // $message,
                            // "#",
                            // $from_name,
                            // $from_email
                        // );
                    // }

                    // leadofy_mail_api(
                        // "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                        // $subject,
                        // $assign_email,
                        // "1",
                        // $message,
                        // "#",
                        // $from_name,
                        // $from_email
                    // );
                    // /*}*/
                // }
            // }
            /**** end email *****/

            $_SESSION["success"] = "Task is added successfully";
            if (
                isset($_REQUEST["ticket_id"]) &&
                $_REQUEST["ticket_id"] != "" &&
                isset($_REQUEST["ticket_subject"]) &&
                $_REQUEST["ticket_subject"] != ""
            ) {
                /*$ticket_id = mysqli_real_escape_string($_REQUEST['ticket_id']);
                $insert_ticket_query = "INSERT INTO  `service_tasks` (ticket_id, task_id, created_at) VALUES ('".$ticket_id."', '".$last_id."', NOW())"; 
                $data = mysqli_query($db,$insert_ticket_query) or die (mysqli_error($db));*/
                header(
                    "Location:" .
                        SITE_URL .
                        "admin/support/ticket_add.php?id=" .
                        $_REQUEST["ticket_id"]
                );
                exit();
            } elseif (
                isset($_REQUEST["ticket_user_id"]) &&
                $_REQUEST["ticket_user_id"] != "" &&
                isset($_REQUEST["ticket_subject"]) &&
                $_REQUEST["ticket_subject"] != ""
            ) {
                header(
                    "Location:" .
                        SITE_URL .
                        "user/support/ticket_add.php?id=" .
                        $_REQUEST["ticket_user_id"]
                );
                exit();
            }
            header(
                "Location:" . SITE_URL . "task/" . $redirect_url . ".php?p=1"
            );
            exit();
            //-------------------
            echo "<script>alert('Task is added successfully');" .
                "window.location='index.php?p=1';" .
                "</script>";
        }
    }
}

// Here we are add static api key. if you want add this api somewhere else you have to keep in mind this....
function task_mail_api(
    $api_key,
    $subject,
    $emails,
    $type,
    $template,
    $url,
    $sender_name,
    $sender_email
) {
    /*echo "@@".$api_key; echo " ";
    echo "@@".$subject; echo " ";
    echo "@@".$emails; echo " ";
    echo "@@".$type; echo " ";
    echo "@@".$template; echo " ";
    echo "@@".$url; echo " ";
    echo "@@".$sender_name; echo " ";
    echo "@@".$sender_email; echo " ";die;*/   

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://bulkmail.smsby2.in/api.html");  
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $payload = [
        "api_key" => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
        "subject" => $subject,
        "sender_name" => $sender_name,
        "sender_email" => $sender_email,
        "emails" => $emails,
        "type" => $type,
        "template" => $template,
        "url" => $url,
    ];
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
    return true;
}




