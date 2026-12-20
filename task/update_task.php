<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

/*$single_query="select * from user where sno='".$_SESSION['user_sno']."' order by name";
$single_record = mysqli_query($db,$single_query) or die (mysqli_error($db));
$login_row = mysqli_fetch_assoc($single_record);*/

$setting_query="select * from user_task where company_id='".$_SESSION['company_id']."'";
$setting_record = mysqli_query($db,$setting_query) or die (mysqli_error($db));
$setting_row = mysqli_fetch_assoc($setting_record);

$emp_array=[];$assignee_arr = [];
$qrytra="select * from user where company='".$_SESSION['company']."' order by name";
$rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
$assign='';
while($rst = mysqli_fetch_assoc($rstr))
{
    $rst1 =$rst['name'];
    $rst2 =$rst['sno'];
    $rst3 =$rst['email'];
    $emp_array[$rst1]=$rst2;
    $assignee_arr[$rst3] = $rst2;
}



   
if (isset($_POST['submit']))
{
	
	 // echo $_POST['comment']; die;
	


    $errors = [];
    if(isset($_POST['task']) && $_POST['task']==''){
        $errors[] = "Please enter task headline";
    }
    if(isset($_POST['task_type']) && $_POST['task_type']=='Yes'){
        if(isset($_POST['content']) && empty($_POST['content'][0])){
            $errors[] = "Please enter task details";
        }
    }else{
        if(isset($_POST['content']) && empty($_POST['content']) ){
            $errors[] = "Please enter task details";
        }
    }

    if(!isset($_POST['Assignee'])){
        $errors[] = "Please select atlease one assignee";
    }
    if(isset($_POST['Assignee']) && empty($_POST['Assignee'])){
        $errors[] = "Please select atlease one assignee";
    }
    
    if(isset($_POST['com_date']) && $_POST['com_date']==''){
        $errors[] = "Please enter task deadline date";
    }
    /*if(isset($_POST['Assignee']) && $_POST['Assignee']==''){
        $errors[] = "Please select atlease one assignee";
    }*/
    if(isset($_POST['status']) && $_POST['status']==''){
        $errors[] = "Please select one status";
    }
   if (trim(strip_tags($_POST['comment'])) === '') {  
    $errors[] = "Please enter comment"; 
}

    if(php8_count($errors)>0){
        $_SESSION['errors'] = $errors;
        header("Location:".$_SERVER['PHP_SELF'].'?sno='.base64_encode($_REQUEST['sno']));
        exit;
    }else{
		
        
        $sno = $_REQUEST['sno'];
		
		$qry_sel= "select * from task_content where sno='$sno'";
		$res_fetch= mysqli_query($db,$qry_sel);
		$rowre_get_data= mysqli_fetch_assoc($res_fetch);
		
        $target_dir = $_SERVER['DOCUMENT_ROOT']."/task_manage/";
        $target_file = $target_dir . basename($_FILES["task_file"]["name"]);    
        $uploadOk = 1;
        $img_name = date('Y-md:h:s');
        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
        $upload_file = $target_dir . $img_name . "." . $imageFileType;  
        $task_file = $img_name . "." . $imageFileType;  
        // Check if image file is a actual image or fake image

        $task_log_c='';
		$check = false;
		
        if(isset($_FILES["task_file"]) && !empty($_FILES["task_file"]["tmp_name"])){
            $check = getimagesize($_FILES["task_file"]["tmp_name"]);
        }
		 
        if($_REQUEST['task']){
            $er.="task='".mysqli_real_escape_string($db,$_REQUEST['task'])."',";
            if($_REQUEST['old_task'] != $_REQUEST['task']){
                $task_log_c.=" <strong> Task Headline: </strong>".$_REQUEST['task'];
            }
            $task_headline=$_REQUEST['task'];
        } 
        if($_REQUEST['task_type']){
            $er.="task_type='".mysqli_real_escape_string($db,$_REQUEST['task_type'])."',";
        } 

        $task_comments = '';
        if($_REQUEST['comment']){
            $er.="comment='".mysqli_real_escape_string($db,$_REQUEST['comment'])."',";
            $task_comments = $_REQUEST['comment'];
        } 
        $task_details_email = '';
        if($_REQUEST['content']){
            if($_REQUEST['task_type'] =='Yes'){
                $da=$_REQUEST['content'];
                // print_r($da);
                $st=$_REQUEST['st'];
                // $mode = implode(" / ", $_POST['st']);   
                //$mode = $_POST['st'];   
                //echo $mode;
                // $array = explode('/', $mode);
                // print_r($array);
                // array_merge_recursive($a1,$a2);
                $custom_data1 =json_encode($st); 
                $custom_data =json_encode($da); 
                $er.="check_list_s='".$custom_data1."',";
                $er.="content='".$custom_data."',";
                if(isset($_SESSION['old_content']) && isset($_POST['content'])){
                    $is_diff = array_diff($_POST['content'],$_SESSION['old_content']);
                    if($is_diff){
                        $task_log_c.="<strong> Task Details: </strong>"."task details has been changed";
                        //$task_log_c.="<strong> Task Details: </strong>".implode(",",$da);
                    }
                    unset($_SESSION['old_content']);
                }
                $task_details_email = implode(",",$da);
            }else{
                $er.="content='".mysqli_real_escape_string($db,$_REQUEST['content'])."',"; 
                if($_REQUEST['content']!=$_REQUEST['old_content']){
                    $task_log_c.="<strong> Task Details: </strong>"."task details has been changed";
                }
                $task_details_email = $_REQUEST['content'];
            }
        } 
        if($_REQUEST['status']){
            $er.="status='".mysqli_real_escape_string($db,$_REQUEST['status'])."',";
            $current_date = date("Y-m-d H:i:s");
            $er.="task_update_at='".$current_date."',";
            if($_REQUEST['status']!=$_REQUEST['old_status']) {
                $task_log_c.="<strong> status change : </strong>".$_REQUEST['old_status']." To ".$_REQUEST['status']."<br>";
                if($_REQUEST['status']=='Completed'){
                    $current_dates = date("Y-m-d H:i:s");
                    $er.="completed_date='".$current_dates."',";
                }
            }else{
                ##$task_log_c.="<strong> status : </strong>".$_REQUEST['status'];
            }
            $task_status=$_REQUEST['status'];
        } 
        if($_REQUEST['category']){
            $er.="category='".mysqli_real_escape_string($db,$_REQUEST['category'])."',";
            if($_REQUEST['old_category'] != $_REQUEST['category']){
				 $task_log_c.="<strong> Category : </strong>".$_REQUEST['old_category']." <b>To</b> ".$_REQUEST['category']."<br>";
                // $task_log_c.="<strong> Category: </strong>".$_REQUEST['category'];
            }
        } 
		 if($_REQUEST['Customer']){
            $er.="cust_id='".mysqli_real_escape_string($db,$_REQUEST['Customer'])."',";
            
            
        } 
        if($_REQUEST['Assignee']){
            $assignee_id = implode(",",$_REQUEST['Assignee']);
            $er.="emp_id='".mysqli_real_escape_string($db,$assignee_id)."',";

            

            $user_list="";
            if(is_array($_REQUEST['Assignee'])){
                foreach ($_REQUEST['Assignee'] as $value) {
                    $emp_name  = array_search($value, $emp_array);
                    $user_list .= "$emp_name".",";
                }
                $user_list = rtrim($user_list,",");
            }
			
			
            
if ($assignee_id != $_REQUEST['old_assignee']) {
    $old_emp_code = $_REQUEST["old_assignee"]; // Get the input

  
    if (!is_array($old_emp_code)) {
        $old_emp_code = explode(',', $old_emp_code); 
    }

    $old_emp_code_str = implode("','", $old_emp_code); 
    $qry12_old = "SELECT mobile, name FROM user WHERE sno IN ('$old_emp_code_str')"; 
    $old_get_em_detai = mysqli_query($db, $qry12_old);

    $old_employee_names = []; 
    while ($print_deta_old = mysqli_fetch_assoc($old_get_em_detai)) {
        $old_employee_names[] = $print_deta_old['name'];
    }

    $old_employee_names_str = implode(", ", $old_employee_names);
    // print_r($old_employee_names_str); die; 


				
                //$task_log_c.="<strong> Assignee ID change : </strong>".$_REQUEST['old_assignee']." To ".$assignee_id."<br>";
                $task_log_c.="<strong> Assignee Name change : </strong>".$old_employee_names_str." <b>To</b> ".$user_list."<br>";
                $task_log_c.="<strong> New Assignee Name: </strong>".$user_list."<br>";
            }
		
			else{
                ##$task_log_c.="<strong> Assignee ID: </strong>".$assignee_id;
                ##$task_log_c.="<strong> Assignee Name: </strong>".$user_list;
            }

        } 
        $deadline = '';
        if($_REQUEST['com_date']){
            $er.="com_date='".mysqli_real_escape_string($db,$_REQUEST['com_date'])."',";
            //$task_log_c.="<strong> Deadline: </strong>".$_REQUEST['com_date'];

            if($_REQUEST['com_date']!=$_REQUEST['old_com_date']) {
                $task_log_c.="<strong> Deadline change : </strong>".$_REQUEST['old_com_date']." To ".$_REQUEST['com_date'];
            }else{
                ##$task_log_c.="<strong> Deadline : </strong>".$_REQUEST['com_date'];
            }
        } 

        if($_REQUEST['com_data']!=''){
            $er.="com_data='".mysqli_real_escape_string($db,date('Y-m-d H:i:s', strtotime($_REQUEST['com_data'])))."',";
            if($_REQUEST['com_date']=='Custom Date'){
                $task_log_c.="<strong> Date: </strong>".$_REQUEST['com_data'];
            }
            $deadline = date('Y-m-d H:i:s', strtotime($_REQUEST['com_data']));
        } else{
            if($_REQUEST['com_date']=='Custom Date' || $_REQUEST['com_date']=='Today'){
                ####$task_log_c.="<br> Date: ".date('Y-m-d');
            }
            $deadline = $_REQUEST['old_com_date'];
            /*if($_REQUEST['com_date']=='Today') {
                $er.="com_data='".date('Y-m-d 19:00:00')."',";
            }*/
        }
		
		 $qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
    $rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
    $row_info = mysqli_fetch_assoc($rs_info);
		
		$ta_h= trim(strip_tags($task_headline));  
			$created_by= $_SESSION['user_id'];
			$deadline_Date= $deadline;
			 $task_status=$_REQUEST['status'];
						               
			
					  $emp_code = $_REQUEST["Assignee"];  

 $emp_code_str = implode("','", $emp_code);  
  $qry12 = "SELECT mobile, name,email FROM user WHERE sno IN ('$emp_code_str')"; 
$get_em_detai = mysqli_query($db, $qry12);
$employees = []; 
while ($print_deta = mysqli_fetch_assoc($get_em_detai)) {
    $employees[] = [
        'mobile' => $print_deta['mobile'],
        'name' => $print_deta['name']
    ];
	if($row_info['task_wttsup'] == 'Yes') {
		$qry_uname= "select name from user where userid='$created_by'";
				$rownameget= mysqli_query($db,$qry_uname);
				$getnameu= mysqli_fetch_assoc($rownameget);
				
	 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'update_task' AND company_id = '".$_SESSION['company_id']."'";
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

if (isset($getnameu['name']) && $getnameu['name'] != '') {
    $messages = str_replace('#update_by', $getnameu['name'], $messages);
} else {
    $messages = str_replace('#update_by', '', $messages);
}

if (isset($task_status) && $task_status != '') {
    $messages = str_replace('#status', $task_status, $messages);
} else {
    $messages = str_replace('#status', '', $messages);
}

if (isset($deadline_Date) && $deadline_Date != '') {
    $messages = str_replace('#deadline', $deadline_Date, $messages);
} else {
    $messages = str_replace('#deadline', '', $messages);
}

if (isset($_REQUEST['comment']) && $_REQUEST['comment'] != '') {
    $messages = str_replace('#message', trim(strip_tags($_REQUEST['comment'])), $messages);
} else {
    $messages = str_replace('#message', '-', $messages);
}



						$mobile = $print_deta['mobile']; 
						//$mobile = substr($mobile, -10); 
						
						// $token = "cm7bkj7p1kn2pl1jwju9zpmoi"; 
						// $phone = "91" . $mobile;     
						// $message = urlencode($messages); 
// $url = "https://wasmsapi.com/api/sendText?token=$token&phone=$phone&message=$message";
// $response = file_get_contents($url);

						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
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
      AND type = 'Update task' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						  $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message);
						$email_messages = str_replace('#assignee_name',$print_deta['name'],$email_messages);
					 $email_messages = str_replace('#update_by',$getnameu['name'],$email_messages);
						 $email_messages = str_replace('#task_id',$sno,$email_messages);
						 $email_messages = str_replace('#task_headline',$ta_h,$email_messages);
						 $email_messages = str_replace('#deadline',$deadline_Date,$email_messages);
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
	
//email integration ends now
	}
								
								
        //echo "@@".$deadline;die;
        $ticket_id='';
        if(isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!=''){
            $ticket_id = mysqli_real_escape_string($db,$_REQUEST['ticket_id']);
            $task_log_c.="<strong> Ticket ID: </strong>".$ticket_id;
        }

        if(isset($_REQUEST['redirect_url']) && $_REQUEST['redirect_url']!=''){
            $redirect_url = $_REQUEST['redirect_url'];
        }else{
            $redirect_url = "all_task";
        }

        if(!empty($task_log_c)){
            // $task_log_c.="<strong> Updated By ID: </strong>".$_SESSION['user_sno']; 
            $task_log_c.="<strong> Updated By Name: </strong>".$_SESSION['user_name'];
            $task_log_c1 .= "<strong>Update Task</strong><br>".$task_log_c;
        }

        if($check !== false) {
            $uploadOk = 1;
            if ($_FILES["task_file"]["size"] > 500000) {
                echo "<script>alert('Sorry, your file is too large.');</script>";
                $uploadOk = 0;
            }else{
                if (move_uploaded_file($_FILES["task_file"]["tmp_name"], $upload_file)) {  
                    $er.="task_file='".$task_file."',";
                    //$ddadr="add_by='".$_SESSION['user_sno']."', $er" . "company_id='".$_SESSION['company_id']."'";
                    $ddadr="$er" . "company_id='".$_SESSION['company_id']."'";
                    // $query1 = "INSERT INTO `task_content` SET $ddadr "; 
                    $query1 = "update `task_content` SET $ddadr  where company_id='".$_SESSION['company_id']."' and sno='".$sno."'"; 
                    $rstrans = mysqli_query($db,$query1) or die (mysqli_error($db));

                    $insert_comment = "INSERT INTO task_comment_details 
                        (task_id, comment_user_id, comments, created_at)
                        VALUES
                        ('".$sno."', '".$_SESSION['user_sno']."', '".mysqli_real_escape_string($db,$_REQUEST['comment'])."', NOW());";
                    $results = mysqli_query($db,$insert_comment) or die (mysqli_error($db));
                    if(!empty($task_log_c1)){
                        $er2.="task_comment='".$task_log_c1."',";
                    }
                    $ddadr="task_id='".$sno."', assignee_id='".$assignee_id."', update_by = '".$_SESSION['user_sno']."', $er2" 
                    . "company_id='".$_SESSION['company_id']."'";
                     
                    if(!empty($task_log_c1)){
                        $log_query = "INSERT INTO `task_log` SET $ddadr ";
                        $r_log= mysqli_query($db,$log_query) or die (mysqli_error($db));
                    }
					
					
					
					


                    /**** email *****/
                    // if($setting_row['email_alert_sup'] == 1)
                    // {
                        // if($setting_row['email_alert_user'] == 1)
                        // {
                            
                                // $from_name = $setting_row['sender_email_name']; 
                                // $from_email = $setting_row['sender_email']; 

                                // $subject = 'Task Id-'.$sno.' # '. $task_headline;
                                // $message = 'Hey <b>#ASSIGNEE_NAME</b>,<br/>
                                            // You have received task update from <b>#CHANGENAME</b>. Pls look in to the same & update accordingly in time.<br/> <br/> 
                                            
                                            // <b>Task Comment :</b> #TASKDETAILS<br/>
                                            // <b>Task Headline :</b> #TASKHEALINE<br/>
                                            // <b>Current Status : </b> #TASKSTATUS <br/>
                                            // <b> Deadline : </b> #TASKDEADLINE <br/>
                                            // <b> Task Id : </b> #TASKID <br/><br/><br/>
                                            // Regards <br/>
                                            // Task Admin'; 

                                // $message = str_replace("#mail_data", $message, $a_temp_message);
                                // $message = str_replace("#CREATOR_NAME", $_SESSION['user_name'] , $message);
                                // $message = str_replace("#TASKDETAILS", $task_comments, $message); 
                                
                                // $message = str_replace("#TASKHEALINE", $task_headline, $message); 
                                // $message = str_replace("#TASKSTATUS", $task_status, $message);
                                // $message = str_replace("#TASKDEADLINE", $deadline, $message);
                                // $message = str_replace("#TASKID", $sno, $message);
                                // $message = str_replace("#CHANGENAME", $_SESSION['user_name'], $message);
                                

                                // foreach ($_REQUEST['Assignee'] as $key => $value) {
                                    // if($value!=$_SESSION['user_sno']){
                                        // $to  = array_search($value, $assignee_arr);
                                        // $assignee_name  = array_search($value, $emp_array);
                                        // $message = str_replace("#ASSIGNEE_NAME", $assignee_name, $message);

                                        // $headers  = "From:" . $from_name . " <" . $from_email . ">"; 
                                        // leadofy_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
                                    // }
                                // }
                           
                        // }
                    // }
                    /**** end email *****/
					
					
					
					



                    $_SESSION['success'] = "Task is Updated successfully";
                    if(isset($_REQUEST['s_id']) && $_REQUEST['s_id']!=''){
                        header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1&s_id='.$_REQUEST['s_id']);
                        exit;
                    }else if(isset($_REQUEST['u_s_id']) && $_REQUEST['u_s_id']!=''){
                        header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1&s_id='.$_REQUEST['u_s_id']);
                        exit;
                    }
                    header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1');
                    exit;

                    echo "<script>alert('Task is Updated successfully');"
                        . "window.location='index.php?p=1';"
                        . "</script>";
                }else {
                    echo "<script>alert('Sorry, there was an error uploading your file.');window.location='task_list.php?p=1';</script>";
                }
            }   
        }else {
            //$query="update customer_setup set setup_custom='".$_REQUEST['setup_custom']."' where company_id='".$_SESSION['company_id']."'";    
            //print_r($mode);
            //$ddadr="add_by='".$_SESSION['user_sno']."', $er" . "company_id='".$_SESSION['company_id']."'";
            $ddadr="$er" . "company_id='".$_SESSION['company_id']."'";
            $query1 = "update `task_content` SET $ddadr  where company_id='".$_SESSION['company_id']."' and sno='".$sno."'"; 
            $rstrans = mysqli_query($db,$query1) or die (mysqli_error($db));

            $insert_comment = "INSERT INTO task_comment_details (task_id, comment_user_id, comments, created_at) VALUES ('".$sno."', '".$_SESSION['user_sno']."', '".mysqli_real_escape_string($db,$_REQUEST['comment'])."', NOW());";
            $results = mysqli_query($db,$insert_comment) or die (mysqli_error($db));

            $er2.="task_comment='".$task_log_c1."',";
            $ddadr="task_id='".$sno."', assignee_id='".$assignee_id."', update_by = '".$_SESSION['user_sno']."', $er2" 
            . "company_id='".$_SESSION['company_id']."'";
            if(!empty($task_log_c1)){
                $log_query = "INSERT INTO `task_log` SET $ddadr "; 
                $r_log= mysqli_query($db,$log_query) or die (mysqli_error($db));
            }

            $emp_code = $_REQUEST["Assignee"];
            foreach($emp_code as $key => $value){
                        $title = $_REQUEST["task"];
                        $content = $_REQUEST["content"];
                        if ($_REQUEST["com_data"]) {
                            $d = $_REQUEST["com_data"];
                        } else {
                            $d = date("Y-m-d");
                        }
                        $d = date("Y-m-d", strtotime($d));

                    $qrytrans =
                        "Select * from `tbl_googel_task_id` where user_id = '" .
                        $value .
                        "'  ";
                    ($rstr = mysqli_query($db,$qrytrans)) or
                        die(mysqli_error($db));
                        $rst = mysqli_fetch_assoc($rstr);
                        if($rst){

                                    $url = "http://wasms2.leadofy.com/google/update_googel_task.php";
                                    $postData = [
                                        "id" => $value,
                                        "title" => $title,
                                        "content" => $content,
                                        "datet" => $d,
                                        "googel_task_id" => $rst['googel_task_id'],
                                        "google_task_list_id" => $rst['google_task_list_id']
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
                        }else{

                        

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
                            $sno .
                            "',user_id='" .
                            $value.
                            "',status=0";
                            ($r_log = mysqli_query($db,$query)) or
                            die(mysqli_error($db));

                        }

                        }
    }






            /**** email *****/

            if($setting_row['email_alert_sup'] == 1)
            {
                if($setting_row['email_alert_user'] == 1)
                {
                    /*$setting_query="select * from user_task where company='".$_SESSION['company']."'";
                    $setting_record = mysqli_query($db,$setting_query) or die (mysqli_error($db));
                    $setting_row = mysqli_fetch_assoc($setting_record);

                    if($setting_row['receive_email_alert'] == 'Activate')
                    {*/
                        $from_name = $setting_row['sender_email_name']; 
                        $from_email = $setting_row['sender_email'];  

                        $subject = 'Task Id-'.$sno.' # '. $task_headline;
                        $message = 'Hey <b>#ASSIGNEE_NAME</b>,<br/>
                                    You have received task update from <b>#CHANGENAME</b>. Pls look in to the same & update accordingly in time.<br/> <br/> 
                                    
                                    <b>Task Comment :</b> #TASKDETAILS<br/><br/>
                                    <b>Task Headline :</b> #TASKHEALINE<br/>
                                    <b>Current Status : </b> #TASKSTATUS <br/>
                                    <b> Deadline : </b> #TASKDEADLINE <br/>
                                    <b> Task Id : </b> #TASKID <br/><br/><br/>
                                    Regards <br/>
                                    Task Admin'; 

                        $message = str_replace("#mail_data", $message, $a_temp_message);
                        $message = str_replace("#CREATOR_NAME", $_SESSION['user_name'] , $message);
                        $message = str_replace("#TASKDETAILS", $task_comments, $message); 
                        //$message = str_replace("#TASKDETAILS", $task_details_email, $message); 
                        $message = str_replace("#TASKHEALINE", $task_headline, $message); 
                        $message = str_replace("#TASKSTATUS", $task_status, $message);
                        $message = str_replace("#TASKDEADLINE", $deadline, $message);
                        $message = str_replace("#TASKID", $sno, $message);
                        $message = str_replace("#CHANGENAME", $_SESSION['user_name'], $message);

                        foreach ($_REQUEST['Assignee'] as $key => $value) {
                            if($value!=$_SESSION['user_sno']){
                                $to  = array_search($value, $assignee_arr);
                                $assignee_name  = array_search($value, $emp_array);
                                $message = str_replace("#ASSIGNEE_NAME", $assignee_name, $message);

                                $headers  = "From:" . $from_name . " <" . $from_email . ">"; 
                                leadofy_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
                            }
                        }
                    /*}*/
                }
            }
            /**** end email *****/

            $_SESSION['success'] = "Task is Updated successfully";
            if(isset($_REQUEST['s_id']) && $_REQUEST['s_id']!=''){
                header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1&s_id='.$_REQUEST['s_id']);
                exit;
            }else if(isset($_REQUEST['u_s_id']) && $_REQUEST['u_s_id']!=''){
                header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1&s_id='.$_REQUEST['u_s_id']);
                exit;
            }
            header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1');
            exit;

            echo "<script>alert('Task is Updated successfully');"
            . "window.location='index.php?p=1';"
            . "</script>";
        }
    }

    
}

// Here we are add static api key. if you want add this api somewhere else you have to keep in mind this....
function task_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    $payload = array(
        'api_key' => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
        'subject' => $subject,
        'sender_name' => $sender_name,
        'sender_email' => $sender_email,
        'emails' => $emails,
        'type' => $type,
        'template' => $template,
        'url' => $url
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
    return true;
}