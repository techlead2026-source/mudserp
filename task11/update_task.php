<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

/*$single_query="select * from user where sno='".$_SESSION['user_sno']."' order by name";
$single_record = mysql_query($single_query) or die (mysql_error($db));
$login_row = mysql_fetch_assoc($single_record);*/

$setting_query="select * from user_task where company_id='".$_SESSION['company_id']."'";
$setting_record = mysql_query($setting_query) or die (mysql_error($db));
$setting_row = mysql_fetch_assoc($setting_record);

$emp_array='';$assignee_arr = [];
$qrytra="select * from user where company='".$_SESSION['company']."' order by name";
$rstr = mysql_query($qrytra) or die (mysql_error($db));
$assign='';
while($rst = mysql_fetch_assoc($rstr))
{
    $rst1 =$rst['name'];
    $rst2 =$rst['sno'];
    $rst3 =$rst['email'];
    $emp_array[$rst1]=$rst2;
    $assignee_arr[$rst3] = $rst2;
}
   
if (isset($_POST['submit']))
{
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
    if(isset($_POST['comment']) && $_POST['comment']==''){
        $errors[] = "Please enter comment";
    }

    if(php8_count($errors)>0){
        $_SESSION['errors'] = $errors;
        header("Location:".$_SERVER['PHP_SELF'].'?sno='.base64_encode($_REQUEST['sno']));
        exit;
    }else{
        
        $sno = $_REQUEST['sno'];
        $target_dir = $_SERVER['DOCUMENT_ROOT']."/task_manage/";
        $target_file = $target_dir . basename($_FILES["task_file"]["name"]);    
        $uploadOk = 1;
        $img_name = date('Y-md:h:s');
        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
        $upload_file = $target_dir . $img_name . "." . $imageFileType;  
        $task_file = $img_name . "." . $imageFileType;  
        // Check if image file is a actual image or fake image

        $task_log_c='';
        if(isset($_FILES["task_file"]["tmp_name"])){
            $check = getimagesize($_FILES["task_file"]["tmp_name"]);
        }
        if($_REQUEST['task']){
            $er.="task='".mysql_real_escape_string($_REQUEST['task'])."',";
            if($_REQUEST['old_task'] != $_REQUEST['task']){
                $task_log_c.=" <strong> Task Headline: </strong>".$_REQUEST['task'];
            }
            $task_headline=$_REQUEST['task'];
        } 
        if($_REQUEST['task_type']){
            $er.="task_type='".mysql_real_escape_string($_REQUEST['task_type'])."',";
        } 

        $task_comments = '';
        if($_REQUEST['comment']){
            $er.="comment='".mysql_real_escape_string($_REQUEST['comment'])."',";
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
                $er.="content='".mysql_real_escape_string($_REQUEST['content'])."',"; 
                if($_REQUEST['content']!=$_REQUEST['old_content']){
                    $task_log_c.="<strong> Task Details: </strong>"."task details has been changed";
                }
                $task_details_email = $_REQUEST['content'];
            }
        } 
        if($_REQUEST['status']){
            $er.="status='".mysql_real_escape_string($_REQUEST['status'])."',";
            $current_date = date("Y-m-d H:i:s");
            $er.="task_update_at='".$current_date."',";
            if($_REQUEST['status']!=$_REQUEST['old_status']) {
                $task_log_c.="<strong> status change : </strong>".$_REQUEST['old_status']." To ".$_REQUEST['status'];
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
            $er.="category='".mysql_real_escape_string($_REQUEST['category'])."',";
            if($_REQUEST['old_category'] != $_REQUEST['category']){
                $task_log_c.="<strong> Category: </strong>".$_REQUEST['category'];
            }
        } 
        if($_REQUEST['Assignee']){
            $assignee_id = implode(",",$_REQUEST['Assignee']);
            $er.="emp_id='".mysql_real_escape_string($assignee_id)."',";

            

            $user_list="";
            if(is_array($_REQUEST['Assignee'])){
                foreach ($_REQUEST['Assignee'] as $value) {
                    $emp_name  = array_search($value, $emp_array);
                    $user_list .= "$emp_name".",";
                }
                $user_list = rtrim($user_list,",");
            }
            
            if($assignee_id!=$_REQUEST['old_assignee']) {
                $task_log_c.="<strong> Assignee ID change : </strong>".$_REQUEST['old_assignee']." To ".$assignee_id;
                $task_log_c.="<strong> New Assignee Name: </strong>".$user_list;
            }else{
                ##$task_log_c.="<strong> Assignee ID: </strong>".$assignee_id;
                ##$task_log_c.="<strong> Assignee Name: </strong>".$user_list;
            }

        } 
        $deadline = '';
        if($_REQUEST['com_date']){
            $er.="com_date='".mysql_real_escape_string($_REQUEST['com_date'])."',";
            //$task_log_c.="<strong> Deadline: </strong>".$_REQUEST['com_date'];

            if($_REQUEST['com_date']!=$_REQUEST['old_com_date']) {
                $task_log_c.="<strong> Deadline change : </strong>".$_REQUEST['old_com_date']." To ".$_REQUEST['com_date'];
            }else{
                ##$task_log_c.="<strong> Deadline : </strong>".$_REQUEST['com_date'];
            }
        } 

        if($_REQUEST['com_data']!=''){
            $er.="com_data='".mysql_real_escape_string(date('Y-m-d H:i:s', strtotime($_REQUEST['com_data'])))."',";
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
        //echo "@@".$deadline;die;
        $ticket_id='';
        if(isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!=''){
            $ticket_id = mysql_real_escape_string($_REQUEST['ticket_id']);
            $task_log_c.="<strong> Ticket ID: </strong>".$ticket_id;
        }

        if(isset($_REQUEST['redirect_url']) && $_REQUEST['redirect_url']!=''){
            $redirect_url = $_REQUEST['redirect_url'];
        }else{
            $redirect_url = "all_task";
        }

        if(!empty($task_log_c)){
            $task_log_c.="<strong> Updated By ID: </strong>".$_SESSION['user_sno'];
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
                    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

                    $insert_comment = "INSERT INTO task_comment_details 
                        (task_id, comment_user_id, comments, created_at)
                        VALUES
                        ('".$sno."', '".$_SESSION['user_sno']."', '".$_REQUEST['comment']."', NOW());";
                    $results = mysql_query($insert_comment, $db) or die (mysql_error($db));
                    if(!empty($task_log_c1)){
                        $er2.="task_comment='".$task_log_c1."',";
                    }
                    $ddadr="task_id='".$sno."', assignee_id='".$assignee_id."', update_by = '".$_SESSION['user_sno']."', $er2" 
                    . "company_id='".$_SESSION['company_id']."'";
                     
                    if(!empty($task_log_c1)){
                        $log_query = "INSERT INTO `task_log` SET $ddadr ";
                        $r_log= mysql_query($log_query, $db) or die (mysql_error($db));
                    }


                    /**** email *****/
                    if($setting_row['email_alert_sup'] == 1)
                    {
                        if($setting_row['email_alert_user'] == 1)
                        {
                            /*$setting_query="select * from user_task where company='".$_SESSION['company']."'";
                            $setting_record = mysql_query($setting_query) or die (mysql_error($db));
                            $setting_row = mysql_fetch_assoc($setting_record);

                            if($setting_row['receive_email_alert'] == 'Activate')
                            {*/
                                $from_name = $setting_row['sender_email_name']; 
                                $from_email = $setting_row['sender_email']; 

                                $subject = 'Task Id-'.$sno.' # '. $task_headline;
                                $message = 'Hey <b>#ASSIGNEE_NAME</b>,<br/>
                                            You have received task update from <b>#CHANGENAME</b>. Pls look in to the same & update accordingly in time.<br/> <br/> 
                                            
                                            <b>Task Comment :</b> #TASKDETAILS<br/>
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
                                        task_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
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
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

            $insert_comment = "INSERT INTO task_comment_details (task_id, comment_user_id, comments, created_at) VALUES ('".$sno."', '".$_SESSION['user_sno']."', '".$_REQUEST['comment']."', NOW());";
            $results = mysql_query($insert_comment, $db) or die (mysql_error($db));

            $er2.="task_comment='".$task_log_c1."',";
            $ddadr="task_id='".$sno."', assignee_id='".$assignee_id."', update_by = '".$_SESSION['user_sno']."', $er2" 
            . "company_id='".$_SESSION['company_id']."'";
            if(!empty($task_log_c1)){
                $log_query = "INSERT INTO `task_log` SET $ddadr "; 
                $r_log= mysql_query($log_query, $db) or die (mysql_error($db));
            }

            /**** email *****/
            if($setting_row['email_alert_sup'] == 1)
            {
                if($setting_row['email_alert_user'] == 1)
                {
                    /*$setting_query="select * from user_task where company='".$_SESSION['company']."'";
                    $setting_record = mysql_query($setting_query) or die (mysql_error($db));
                    $setting_row = mysql_fetch_assoc($setting_record);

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
                                task_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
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