<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$qrytra="select * from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
$rstr = mysql_query($qrytra) or die (mysql_error($db));
$assign_email = $rst['email'];
$assign='';
while($rst = mysql_fetch_assoc($rstr))
{
    $assign.='<option value="'.$rst['sno'].'">'.$rst['name'].'</option>';
}

/*$single_query="select * from user where sno='".$_SESSION['user_sno']."' order by name";
$single_record = mysql_query($single_query) or die (mysql_error($db));
$login_row = mysql_fetch_assoc($single_record);*/

$setting_query="select * from user_task where company_id='".$_SESSION['company_id']."'";
$setting_record = mysql_query($setting_query) or die (mysql_error($db));
$setting_row = mysql_fetch_assoc($setting_record);
//print_r($row);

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
    
    $errors = array();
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
    
    if(isset($_POST['comment']) && $_POST['comment']==''){
        $errors[] = "Please enter comment";
    }
    
    if(php8_count($errors)>0){
        $_SESSION['errors'] = $errors;
        header("Location:".$_SERVER['PHP_SELF']);
        exit; 
    }else{
        /*echo "<pre>";
        print_r($_POST);die;*/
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
        $task_headline='';
        if($_REQUEST['task']){
            $er.="task='".mysql_real_escape_string($_REQUEST['task'])."',";
            $task_log_c.="<strong>Add New Task</strong><br> <strong> Task Headline: </strong>".$_REQUEST['task'];
            $er.="status='New Open',";
            $current_date = date("Y-m-d H:i:s");
            $er.="task_update_at='".$current_date."',";
            $task_headline = $_REQUEST['task'];
        } 
        if($_REQUEST['task_type']){
            $er.="task_type='".mysql_real_escape_string($_REQUEST['task_type'])."',";        
        } 
        $task_details_email = '';
        if($_REQUEST['content']){
            $t_data =$_REQUEST['content'];
            if($_REQUEST['task_type'] =='Yes'){
                $da=$_REQUEST['content'];
                $custom_data =json_encode($da); 
                $df = json_decode($_REQUEST['content']);
                $t_data='';
                $mail_content = '<ul>';
                foreach($_REQUEST['content'] as $re)
                {
                    $t_data.=$re."<br>";
                    $mail_content .='<li>'.$re.'</li>';
                }
                $mail_content .= '</ul>';
                $er.="content='".mysql_real_escape_string($custom_data)."',";
                $task_log_c.="<strong> Task Details: </strong>".implode(",",$da);
                $task_details_email = $mail_content; //implode(",",$da);
            }else{
                $er.="content='".mysql_real_escape_string($_REQUEST['content'])."',";
                $task_log_c.="<strong> Task Details: </strong>".substr($_REQUEST['content'], 0,70);
                $task_details_email = $_REQUEST['content'];
            }
        } 
        //
        /*echo "<pre>";
        echo "@@@";
        print_r($task_details_email);die;*/  
          
        if($_REQUEST['com_date']){
            $er.="com_date='".mysql_real_escape_string($_REQUEST['com_date'])."',";
            $task_log_c.="<strong> Deadline: </strong>".$_REQUEST['com_date'];
        } 
        $deadline = '';
        if($_REQUEST['com_data']){
            $er.="com_data='".mysql_real_escape_string(date('Y-m-d H:i:s', strtotime($_REQUEST['com_data'])))."',";
            if($_REQUEST['com_date']=='Custom Date'){
                $task_log_c.="<strong> Date: </strong>".date('Y-m-d H:i:s', strtotime($_REQUEST['com_data']));
                $deadline = date('Y-m-d H:i:s', strtotime($_REQUEST['com_data']));
            }
        } else{
            if($_REQUEST['com_date']=='Custom Date' || $_REQUEST['com_date']=='Today' || $_REQUEST['com_date']=='ASAP'){
                $task_log_c.="<br> Date: ".date('Y-m-d H:i:s');
            }
            if($_REQUEST['com_date']=='Today') {
                $er.="com_data='".date('Y-m-d 19:00:00')."',";
                $deadline = date('Y-m-d 19:00:00');
            }
            if($_REQUEST['com_date']=='ASAP'){
                $new_time = date("Y-m-d H:i:s", strtotime('+3 hours'));
                $er.="com_data='".$new_time."',";
                $deadline = $new_time;
            }
        }
        if($_REQUEST['category']){
            $er.="category='".mysql_real_escape_string($_REQUEST['category'])."',";
            $task_log_c.="<strong> Category: </strong>".$_REQUEST['category'];
        } 
        $assignee_id='';
        if($_REQUEST['Assignee']){
            $assignee_id = implode(",",$_REQUEST['Assignee']);
            $er.="emp_id='".mysql_real_escape_string($assignee_id)."',";
            $task_log_c.="<strong> Add By ID: </strong>".$_SESSION['user_sno'];
            $task_log_c.="<strong> Add By Name: </strong>".$_SESSION['user_name'];

            $user_list="";
            if(is_array($_REQUEST['Assignee'])){
                foreach ($_REQUEST['Assignee'] as $value) {
                    $emp_name  = array_search($value, $emp_array);
                    $user_list .= "$emp_name".",";
                }
                $user_list = rtrim($user_list,",");
            }
            $task_log_c.="<strong> Assignee ID: </strong>".$assignee_id;
            $task_log_c.="<strong> Assignee Name: </strong>".$user_list;
        }

        if(isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!=''){
            $ticket_id = mysql_real_escape_string($_REQUEST['ticket_id']);
            $er.="ticket_id='".$ticket_id."',";
            $task_log_c.="<strong> Ticket ID: </strong>".$ticket_id;
        }
        if(isset($_REQUEST['ticket_user_id']) && $_REQUEST['ticket_user_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!=''){
            $ticket_id = mysql_real_escape_string($_REQUEST['ticket_user_id']);
            $er.="ticket_id='".$ticket_id."',";
            $task_log_c.="<strong> Ticket ID: </strong>".$ticket_id;
        }
        
        if(isset($_REQUEST['redirect_url']) && $_REQUEST['redirect_url']!=''){
            $redirect_url = $_REQUEST['redirect_url'];
        }else{
            $redirect_url = "all_task";
        }

        if($check !== false) {
            $uploadOk = 1;
            if ($_FILES["task_file"]["size"] > 500000) {
                echo "<script>alert('Sorry, your file is too large.');</script>";
                $uploadOk = 0;
            }else{
                if (move_uploaded_file($_FILES["task_file"]["tmp_name"], $upload_file)) {  
                    $er.="task_file='".$task_file."',";
                    $ddadr="add_by='".$_SESSION['user_sno']."',add_date='".date('Y-m-d H:i:s')."', $er" 
                            . "company_id='".$_SESSION['company_id']."'";
                    $query1 = "INSERT INTO `task_content` SET $ddadr "; 
                    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                    //                -------------------
                    $qry_maxid="select max(sno) as maxid from task_content";
                    $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                    $row_maxid=mysql_fetch_array($rs_maxid);
                    $last_id=$row_maxid['maxid'];
                    $er2.="task_comment='".$task_log_c."',";
                    $ddadr="task_id='".$last_id."', assignee_id='".$assignee_id."', $er2" 
                    . "company_id='".$_SESSION['company_id']."'";
                    $log_query = "INSERT INTO `task_log` SET $ddadr "; 
                    $r_log= mysql_query($log_query, $db) or die (mysql_error($db));

                    /**** email *****/
                    /**** email *****/
                    if($setting_row['email_alert_sup'] == 1)
                    {
                        if($setting_row['email_alert_user'] == 1)
                        {
                            /*$setting_query="select * from user_task where company='".$_SESSION['company']."'";
                            $setting_record = mysql_query($setting_query) or die (mysql_error($db));
                            $setting_row = mysql_fetch_assoc($setting_record);*/
                            
                            /*if($setting_row['receive_email_alert'] == 'Activate')
                            {*/
                                $from_name = $setting_row['sender_email_name']; 
                                $from_email = $setting_row['sender_email']; 

                                $subject = 'Task Id-'.$last_id.' # '. $_POST['task'];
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

                                $message = str_replace("#mail_data", $message, $a_temp_message);
                                $message = str_replace("#CREATOR_NAME", $_SESSION['user_name'] , $message);
                                $message = str_replace("#TASKHEALINE", $task_headline, $message); 
                                $message = str_replace("#TASKDETAILS", $task_details_email, $message); 
                                $message = str_replace("#TASKSTATUS", 'New Open', $message);
                                $message = str_replace("#TASKDEADLINE", $deadline, $message);
                                $message = str_replace("#TASKID", $last_id, $message);
                                

                                foreach ($_REQUEST['Assignee'] as $key => $value) {
                                    $to  = array_search($value, $assignee_arr);
                                    $assignee_name  = array_search($value, $emp_array);
                                    $message = str_replace("#ASSIGNEE_NAME", $assignee_name, $message);
                                    //send_mail($message, $subject, $to, $from_email, $from_name);
                                    $headers  = "From:" . $from_name . " <" . $from_email . ">"; 
                                    task_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
                                }
                            /*}*/
                        }
                    }
                    /**** end email *****/

                    $_SESSION['success'] = "Task is added successfully";
                    if(isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!=''){
                        header("Location:".SITE_URL.'user/support/ticket_add.php?id='.$_REQUEST['ticket_id']);
                        exit;
                    }elseif (isset($_REQUEST['ticket_user_id']) && $_REQUEST['ticket_user_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!='') {
                        header("Location:".SITE_URL.'user/support/ticket_add.php?id='.$_REQUEST['ticket_user_id']);
                        exit;
                    }
                    header("Location:".SITE_URL.'task/'.$redirect_url.'.php?p=1');
                    exit;
                    // -------------------
                    echo "<script>alert('Task is added successfully');"
                        . "window.location='index.php?p=1';"
                        . "</script>";
                }else {
                    echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
                } 
            }   
        }else {
            $ddadr="add_by='".$_SESSION['user_sno']."', add_date='".date('Y-m-d H:i:s')."', $er" 
                        . "company_id='".$_SESSION['company_id']."'";
            $query1 = "INSERT INTO `task_content` SET $ddadr "; 
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            //                -------------------
            $qry_maxid="select max(sno) as maxid from task_content";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $last_id=$row_maxid['maxid'];
            $er2.="task_comment='".$task_log_c."',";
            $ddadr="task_id='".$last_id."', assignee_id='".$assignee_id."', $er2" 
            . "company_id='".$_SESSION['company_id']."'";
            $log_query = "INSERT INTO `task_log` SET $ddadr "; 
            $r_log= mysql_query($log_query, $db) or die (mysql_error($db));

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

                        $subject = 'Task Id-'.$last_id.' # '. $_POST['task'];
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

                        $message = str_replace("#mail_data", $message, $a_temp_message);
                        $message = str_replace("#CREATOR_NAME", $_SESSION['user_name'] , $message);
                        $message = str_replace("#TASKHEALINE", $task_headline, $message); 
                        $message = str_replace("#TASKDETAILS", $task_details_email, $message); 
                        $message = str_replace("#TASKSTATUS", 'New Open', $message);
                        $message = str_replace("#TASKDEADLINE", $deadline, $message);
                        $message = str_replace("#TASKID", $last_id, $message);
                        

                        foreach ($_REQUEST['Assignee'] as $key => $value) {
                            $to  = array_search($value, $assignee_arr);
                            $assignee_name  = array_search($value, $emp_array);
                            $message = str_replace("#ASSIGNEE_NAME", $assignee_name, $message);
                            //send_mail($message, $subject, $to, $from_email, $from_name);
                            $headers  = "From:" . $from_name . " <" . $from_email . ">"; 
                            task_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to, '1', $message, '#', $from_name, $from_email);
                        }

                        task_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $assign_email, '1', $message, '#', $from_name, $from_email);
                    /*}*/
                }
            }
            /**** end email *****/

            $_SESSION['success'] = "Task is added successfully";
            if(isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!=''){
                /*$ticket_id = mysql_real_escape_string($_REQUEST['ticket_id']);
                $insert_ticket_query = "INSERT INTO  `service_tasks` (ticket_id, task_id, created_at) VALUES ('".$ticket_id."', '".$last_id."', NOW())"; 
                $data = mysql_query($insert_ticket_query, $db) or die (mysql_error($db));*/
                header("Location:".SITE_URL.'user/support/ticket_add.php?id='.$_REQUEST['ticket_id']);
                exit;
            }elseif (isset($_REQUEST['ticket_user_id']) && $_REQUEST['ticket_user_id']!='' && isset($_REQUEST['ticket_subject']) && $_REQUEST['ticket_subject']!='') {
                header("Location:".SITE_URL.'user/support/ticket_add.php?id='.$_REQUEST['ticket_user_id']);
                exit;
            }
            header("Location:".SITE_URL.'task/'.$redirect_url.".php?p=1");
            exit;   
            //-------------------
            echo "<script>alert('Task is added successfully');"
            . "window.location='index.php?p=1';"
            . "</script>";
        }
    }

}

// Here we are add static api key. if you want add this api somewhere else you have to keep in mind this....
function task_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
    /*echo "@@".$api_key; echo " ";
    echo "@@".$subject; echo " ";
    echo "@@".$emails; echo " ";
    echo "@@".$type; echo " ";
    echo "@@".$template; echo " ";
    echo "@@".$url; echo " ";
    echo "@@".$sender_name; echo " ";
    echo "@@".$sender_email; echo " ";die;*/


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