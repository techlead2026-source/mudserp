<?php 



// die;

include_once "../config.php";

// ini_set("display_errors", 1);
// ini_set("display_startup_errors", 1);
// error_reporting(E_ALL);


$current_date = date("Y-m-d");
$current_time = date("H:i");
$current_time_date = date("Y-m-d H:i:s");




$query = "SELECT * FROM mudsborg_email_history.email_reset_pwd_otp 
	WHERE mail_status = 0 ORDER BY sno ASC LIMIT 10";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()){
			
			$api_key 		= 'ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=';
			  $company_id = '527';
			  

			$subject 		= $row['subject'];
			$emails 		= $row['to_email'];
			$type 			= '1';
			$template 		= $row['message'];
			$url 			= '#';
			$sender_name 	= 'Muds Management';
			$sender_email 	= 'rta@mudsmail.in';
			$reply_name 	= 'Muds Management';
			$reply_email 	= 'recovery_shares@muds.co.in';
			

            $response = leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email, $reply_name, $reply_email);
			
			 //echo $response; die;
			 
			// print_r($response); die;
			
            $sno = $row['sno'];
            $update_query = "UPDATE mudsborg_email_history.email_reset_pwd_otp 
                         SET
                             mail_status = 1, 
                             response = '".mysqli_real_escape_string($conn, $response)."', 
                             updated_at = NOW() 
                         WHERE sno = $sno";
            if ($conn->query($update_query) === TRUE) {
                echo "Record updated successfully";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        }
    } else {
        echo "No records found";
    }
	
	
	
	//task update 
	
	$query = "
SELECT *
FROM mudsborg_email_history.task_email_history
WHERE status = 'Pending'
AND mail_status = 0
ORDER BY company_id ASC, sno ASC
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
 mysqli_set_charset($conn, "utf8mb4");
    $companyCount = array();

    while($row = mysqli_fetch_assoc($result)){
		
		 

        $company_id = $row['company_id'];

        if(!isset($companyCount[$company_id])){
            $companyCount[$company_id] = 0;
        }

        // Ek company ke sirf 10 records process honge
        if($companyCount[$company_id] >= 10){
            continue;
        }

        $companyCount[$company_id]++;

        $api_key       = $row['leadofy_api_key'];
        $subject       = $row['subject'];
        $emails        = $row['to_email'];
        $type          = $row['type'];
        $template      = $row['message'];
		$template = html_entity_decode($template, ENT_QUOTES, 'UTF-8');
$template = nl2br($template);
        $url           = $row['url'];
        $sender_name   = $row['sender_name'];
        $sender_email  = $row['sender_email'];
        $reply_name    = $row['reply_name'];
        $reply_email   = $row['reply_email'];

        // SEND MAIL
        $re = leadofy_mail_api(
            $api_key,
            $subject,
            $emails,
            $type,
            $template,
            $url,
            $sender_name,
            $sender_email,
            $reply_name,
            $reply_email
        );

        if($re){
            $response = 1;
            $delivery_status = 'Delivered';
            $mail_status = 1;
        }else{
            $response = 0;
            $delivery_status = 'Failed';
            $mail_status = 0;
        }

        $sno = $row['sno'];

        $update_query = "
        UPDATE mudsborg_email_history.task_email_history
        SET
            status = 'Delivered',
            mail_status = '1',
            leadofy_api_key = '".mysqli_real_escape_string($conn, $api_key)."',
            response = '".mysqli_real_escape_string($conn, $response)."',
            updated_at = NOW()
        WHERE sno = '".$sno."'";

        if(mysqli_query($conn, $update_query)){
            echo "Mail Sent Successfully For Sno : ".$sno."<br>";
        }else{
            echo "Error Updating Sno ".$sno." : ".mysqli_error($conn)."<br>";
        }
    }

}else{
    echo "No Pending Records Found";
}
	
	
	//end update
	
	//task wtstup 
	
	$qry_companies = "SELECT DISTINCT company_id 
                  FROM mudsborg_chat.chat_bot_queue 
                  ";

$rs_companies = mysqli_query($conn, $qry_companies);  

while ($row_company = mysqli_fetch_assoc($rs_companies)) {                     

    $company_id = $row_company['company_id'];

    /* ======================================
       STEP 1: LOCK records (processing = 1)
       ====================================== */
   $update = "
UPDATE mudsborg_chat.chat_bot_queue
SET processing = 1
WHERE company_id = '$company_id'
AND processing = 0
ORDER BY id
LIMIT 10";

mysqli_query($conn, $update) or die(mysqli_error($conn));

    /* ======================================
       STEP 2: FETCH ONLY locked records
       ====================================== */
     $qry_chatbot_queue = "
        SELECT * 
        FROM mudsborg_chat.chat_bot_queue
        WHERE company_id = '$company_id'
          AND processing = 1
        ORDER BY id
        LIMIT 10
    ";   

    $rs_chatbot_queue = mysqli_query($conn, $qry_chatbot_queue);

    while ($rowre_queue = mysqli_fetch_assoc($rs_chatbot_queue)) {
		
		

        $message       = $rowre_queue['message'];
        $type          = mysqli_real_escape_string($conn, $rowre_queue['chat_type']);
        $customer_id   = $rowre_queue['customer_id'];
        $template_name = mysqli_real_escape_string($conn, $rowre_queue['user_name']);
        $company_id    = mysqli_real_escape_string($conn, $rowre_queue['company_id']);
		
		//echo "hello"; die;
		
$message = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $message);
$message = str_replace(["\r\n", "\r", "\n"], "\n", $message);
		
		
		// echo "<pre>";
// print_r($message);
// die;

        // ✅ SEND WHATSAPP
        send_whatsapp_msg_stored(
            $customer_id,
            $template_name,
            $type,
            $message,
            $company_id
        );

        // ✅ DELETE after send
        $queue_id = $rowre_queue['id'];
        mysqli_query(
            $conn,
            "DELETE FROM mudsborg_chat.chat_bot_queue 
             WHERE id = '$queue_id'"
        );
    }
}
	
	//end whatsapp
	
	

$sql_customer = "
UPDATE customer
SET contact_clean = RIGHT(
    REPLACE(
        REPLACE(
            REPLACE(TRIM(contact),' ',''),
        '-',''),
    '+91',''),
10
)
WHERE DATE(datestamp) = CURDATE();
";
mysqli_query($conn,$sql_customer);


 
// $sql_logs = "
// INSERT INTO ivr_last_call (contact_no, last_call_date, company_id)

// SELECT
    // contact_no,
    // MAX(test_date) AS last_call_date,
    // 527 AS company_id

// FROM
// (
    // SELECT
        // RIGHT(TRIM(test),10) AS contact_no,
        // test_date
    // FROM tbl_tata_ivr
    // WHERE test IS NOT NULL
      // AND test <> ''
      // AND test_date >= CURDATE()

    // UNION ALL

    // SELECT
        // RIGHT(TRIM(exective_no),10) AS contact_no,
        // test_date
    // FROM tbl_tata_ivr
    // WHERE exective_no IS NOT NULL
      // AND exective_no <> ''
      // AND test_date >= CURDATE()

// ) x

// GROUP BY contact_no

// ON DUPLICATE KEY UPDATE
// last_call_date = GREATEST(last_call_date, VALUES(last_call_date));
// ";

// mysqli_query($conn, $sql_logs);


/* Last Processed ID */
$res = mysqli_query($conn, "SELECT last_id FROM ivr_cron_log WHERE id='1'");
$row = mysqli_fetch_assoc($res);
$last_id = (int)$row['last_id'];

/* Latest ID Available */
$resMax = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM tbl_tata_ivr");
$rowMax = mysqli_fetch_assoc($resMax);
$max_id = (int)$rowMax['max_id'];

/* Agar naya data hi nahi hai to exit */
if($max_id <= $last_id){
    exit("No New Records");
}

/* Process only new records */
$sql = "
INSERT INTO ivr_last_call (contact_no, last_call_date, company_id)

SELECT
    contact_no,
    MAX(test_date) AS last_call_date,
    527

FROM
(
    SELECT
        RIGHT(TRIM(test),10) AS contact_no,
        test_date
    FROM tbl_tata_ivr
    WHERE id > '$last_id'
      AND test IS NOT NULL
      AND test <> ''
	  AND call_status = 'answered'

    UNION ALL

    SELECT
        RIGHT(TRIM(exective_no),10) AS contact_no,
        test_date
    FROM tbl_tata_ivr
    WHERE id > '$last_id'
      AND exective_no IS NOT NULL
      AND exective_no <> ''
	  AND call_status = 'answered'

) x
 
GROUP BY contact_no

ON DUPLICATE KEY UPDATE
last_call_date = GREATEST(last_call_date, VALUES(last_call_date));
";

mysqli_query($conn, $sql) or die(mysqli_error($conn));

/* Update Last Processed ID */
mysqli_query($conn, "UPDATE ivr_cron_log SET last_id='$max_id' WHERE id='1'"); 



//update ** 

$qry_sm = "SELECT cust_id,id FROM stage_master_status WHERE cust_email LIKE '%*%' and company_id='527'";
$row_sm = mysqli_query($conn,$qry_sm);
while($rowre_sm = mysqli_fetch_assoc($row_sm)){
	$cust_id = $rowre_sm['cust_id'];
	$sno = $rowre_sm['id'];
	$qry_support = "select cust_id from support_tktdetails where tkt_id = '$cust_id'";
	$row_support = mysqli_query($conn,$qry_support);
	$rowre_support = mysqli_fetch_assoc($row_support);
	$cust_email = $rowre_support['cust_id'];
	$qry_update = "update stage_master_status set cust_email ='$cust_email' where id='$sno'";
	mysqli_query($conn,$qry_update);
}



//for everyday task 

$qry_1= "SELECT * FROM task_content 
    WHERE task_type_new = 'Recurring-Task' AND recurring_end >= CURDATE() AND recurring_type='daily'";
	$sql = mysqli_query($conn,$qry_1);
while($row = mysqli_fetch_assoc($sql)) {

      $task_id = $row['sno']; 
    $repeat_type = $row['recurring_type'];
    $recurring_time = $row['recurring_time'];
	
	
	$taskCreatedDate = date('Y-m-d', strtotime($row['add_date']));
$todayDate = date('Y-m-d');

// Agar aaj hi recurring task banaya hai => skip karo
if ($taskCreatedDate == $todayDate) {
    continue;
}


if (empty($recurring_time)) {
    continue;
}
    // Time match
$conn_time = substr(trim($recurring_time), 0, 5);

if($conn_time != $current_time) {
    continue;
}


    $insert = false;

    // DAILY
    if($repeat_type == "daily") {
        $insert = true;
    }

    //echo $task_id;
    if($insert) {
		
        $check = mysqli_query($conn, "
            SELECT sno FROM task_content 
            WHERE parent_task_id = '$task_id'
            AND add_date >= '$current_date 00:00:00'
            AND add_date <= '$current_date 23:59:59'
        ");

        if(mysqli_num_rows($check) == 0) {
			
			$completed_date="";
			
			//echo $task_id; 

				 $inns= "INSERT INTO task_content (
                    cust_id, emp_id, task_type, content,
                    comment, com_date, status,
                    checklist_check, company_id, add_date,
                    category, add_by, task,
                    ticket_id, tid, order_id, task_type_new,
                     task_update_at,
                    billing_price_per_hour, show_to_customer,
                    parent_task_id,com_data
                ) VALUES (
                    '".$row['cust_id']."',
                    '".$row['emp_id']."',
                    '".$row['task_type']."',
                    '".mysqli_real_escape_string($conn,$row['content'])."',
                    '".mysqli_real_escape_string($conn,$row['comment'])."',
                    '".$row['com_date']."',
                    'New Open',  
                    '".$row['checklist_check']."',
                    '".$row['company_id']."',
                    '$current_time_date',
                    '".mysqli_real_escape_string($conn,$row['category'])."',
                    '".$row['add_by']."',
                    '".mysqli_real_escape_string($conn,$row['task'])."',
                   '".(!empty($row['ticket_id']) ? $row['ticket_id'] : 0)."',
                   '".(!empty($row['tid']) ? $row['tid'] : 0)."',
                   '".(!empty($row['order_id']) ? $row['order_id'] : 0)."', 
                    'General-Task',
                    '$current_time_date',  
                    '".$row['billing_price_per_hour']."',
                    '".$row['show_to_customer']."',
                    '".$row['sno']."','".date('Y-m-d 00:00:00')."'
                
            )";

            mysqli_query($conn,$inns);
                
        }
    }
}


//for weekly task

$qry_1= "SELECT * FROM task_content 
    WHERE task_type_new = 'Recurring-Task' AND recurring_end >= CURDATE() AND recurring_type='weekly'";
	$sql = mysqli_query($conn,$qry_1);
while($row = mysqli_fetch_assoc($sql)) {

     $task_id = $row['sno']; 
    $repeat_type = $row['recurring_type'];
    $recurring_time = $row['recurring_time'];
	 $recurring_days = $row['recurring_days'];



$taskCreatedDate = date('Y-m-d', strtotime($row['add_date']));
$todayDate = date('Y-m-d');

// Agar aaj hi recurring task banaya hai => skip karo
if ($taskCreatedDate == $todayDate) {
    continue;
} 


if (empty($recurring_time)) {
    continue;
}
    // Time match
$conn_time = substr(trim($recurring_time), 0, 5);

if($conn_time != $current_time) {
    continue;
}


    $insert = false;

   
   // WEEKLY
    if($repeat_type == "weekly") {
        $today = date("D");
        $daysArray = explode(",", $recurring_days);

        if(in_array($today, $daysArray)) {
            $insert = true;
        }
    }

    
    if($insert) {
        $check = mysqli_query($conn, "
            SELECT sno FROM task_content 
            WHERE parent_task_id = '$task_id'
            AND add_date >= '$current_date 00:00:00'
            AND add_date <= '$current_date 23:59:59'
        ");

        if(mysqli_num_rows($check) == 0) {
			
			$completed_date="";

            mysqli_query($conn, "
                INSERT INTO task_content (
                    cust_id, emp_id, task_type, content,
                    comment, com_date, status,
                    checklist_check, company_id, add_date,
                    category, add_by, task,
                    ticket_id, tid, order_id, task_type_new,
                     task_update_at,
                    billing_price_per_hour, show_to_customer,
                    parent_task_id,com_data
                ) VALUES (
                    '".$row['cust_id']."',
                    '".$row['emp_id']."',
                    '".$row['task_type']."',
                    '".mysqli_real_escape_string($conn, $row['content'])."',
                    '".$row['comment']."',
                    '".$row['com_date']."',
                    'New Open',  
                    '".$row['checklist_check']."',
                    '".$row['company_id']."',
                    '$current_time_date',
                    '".$row['category']."',
                    '".$row['add_by']."',
                    '".mysqli_real_escape_string($conn,$row['task'])."',
                   '".(!empty($row['ticket_id']) ? $row['ticket_id'] : 0)."',
                   '".(!empty($row['tid']) ? $row['tid'] : 0)."',
                   '".(!empty($row['order_id']) ? $row['order_id'] : 0)."', 
                    'General-Task',
                    '$current_time_date',  
                    '".$row['billing_price_per_hour']."',
                    '".$row['show_to_customer']."',
                    '".$row['sno']."','".date('Y-m-d 00:00:00')."'
                )
            ");
        }
    }
}


//for custom type,day and never repeat unit 

$qry_1= "SELECT * FROM task_content 
    WHERE task_type_new = 'Recurring-Task' AND repeat_unit ='day' AND recurring_type='custom' and repeat_end_type='never'";
	$sql = mysqli_query($conn,$qry_1);
while($row = mysqli_fetch_assoc($sql)) {

     $task_id = $row['sno']; 
    $repeat_type = $row['recurring_type'];
    $recurring_time = $row['recurring_time'];
	 $repeat_unit = $row['repeat_unit'];
	 $repeat_interval = $row['repeat_interval'];



if (empty($recurring_time)) {
    continue;
}
    // Time match
$conn_time = substr(trim($recurring_time), 0, 5);
if($conn_time != $current_time) {
    continue;
}


    $insert = false;

   
       // Recurring start date (base date)
    $base_date = date('Y-m-d', strtotime($row['add_date']));  
    $today_date = date('Y-m-d');

    // Calculate day difference
    $diff_days = (strtotime($today_date) - strtotime($base_date)) / (60 * 60 * 24);

    // Agar future task hai → Skip
    if ($diff_days < 0) {
        continue;
    }
	
	
	// Agar task aaj hi create hua hai, to skip karo
	if ($diff_days == 0) {
    continue;
		}

    // Agar interval empty hai → default 1
    if (empty($repeat_interval) || $repeat_interval <= 0) {
        $repeat_interval = 1;
    }

    // Agar aaj repeat ka din nahi hai → Skip
    if ($diff_days % $repeat_interval != 0) {
        continue;
    }

    // ✅ Aaj task banega
    $insert = true;


    
    if($insert) {
		//echo "hello";
        $check = mysqli_query($conn, "
            SELECT sno FROM task_content 
            WHERE parent_task_id = '$task_id'
            AND add_date >= '$current_date 00:00:00'
            AND add_date <= '$current_date 23:59:59'
        ");

        if(mysqli_num_rows($check) == 0) {
			
			

            mysqli_query($conn, "
                INSERT INTO task_content (
                    cust_id, emp_id, task_type, content,
                    comment, com_date, status,
                    checklist_check, company_id, add_date,
                    category, add_by, task,
                    ticket_id, tid, order_id, task_type_new,
                     task_update_at,
                    billing_price_per_hour, show_to_customer,
                    parent_task_id,last_generated_task,com_data
                ) VALUES (
                    '".$row['cust_id']."',
                    '".$row['emp_id']."',
                    '".$row['task_type']."',
                    '".mysqli_real_escape_string($conn,$row['content'])."',
                    '".$row['comment']."',
                    '".$row['com_date']."',
                    'New Open',  
                    '".$row['checklist_check']."',
                    '".$row['company_id']."',
                    '$current_time_date',
                    '".$row['category']."',
                    '".$row['add_by']."',
                    '".mysqli_real_escape_string($conn,$row['task'])."',
                   '".(!empty($row['ticket_id']) ? $row['ticket_id'] : 0)."',
                   '".(!empty($row['tid']) ? $row['tid'] : 0)."',
                   '".(!empty($row['order_id']) ? $row['order_id'] : 0)."', 
                    'General-Task',
                    '$current_time_date',  
                    '".$row['billing_price_per_hour']."',
                    '".$row['show_to_customer']."',
                    '".$row['sno']."','".date('Y-m-d H:i:s')."','".date('Y-m-d 00:00:00')."'
                )
            ");
        }
		
	//update generate count 
	
	 $qry_updte_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
        $rowre_count = mysqli_query($conn, $qry_updte_count);
        $count_row = mysqli_fetch_assoc($rowre_count);

        $tot_count = $count_row['total'];

        $up = "UPDATE task_content SET generated_count='$tot_count' WHERE sno='$task_id'";
        mysqli_query($conn, $up);
	

    }
}




//for custom type,day and on repeat unit 

$qry_1= "SELECT * FROM task_content 
    WHERE task_type_new = 'Recurring-Task' AND repeat_unit ='day' AND recurring_type='custom' and repeat_end_type='on' and Date(repeat_end_on)>='".date('Y-m-d')."'";
	$sql = mysqli_query($conn,$qry_1);
while($row = mysqli_fetch_assoc($sql)) {

     $task_id = $row['sno']; 
    $repeat_type = $row['recurring_type'];
    $recurring_time = $row['recurring_time'];
	 $repeat_unit = $row['repeat_unit'];
	 $repeat_interval = $row['repeat_interval'];



if (empty($recurring_time)) {
    continue;
}
    // Time match
$conn_time = substr(trim($recurring_time), 0, 5);
if($conn_time != $current_time) {
    continue;
}


    $insert = false;

   
       // Recurring start date (base date)
    $base_date = date('Y-m-d', strtotime($row['add_date']));  
    $today_date = date('Y-m-d');

    // Calculate day difference
    $diff_days = (strtotime($today_date) - strtotime($base_date)) / (60 * 60 * 24);

    // Agar future task hai → Skip
    if ($diff_days < 0) {
        continue;
    }
	
	
	// Agar task aaj hi create hua hai, to skip karo
	if ($diff_days == 0) {
    continue;
		}

    // Agar interval empty hai → default 1
    if (empty($repeat_interval) || $repeat_interval <= 0) {
        $repeat_interval = 1;
    }

    // Agar aaj repeat ka din nahi hai → Skip
    if ($diff_days % $repeat_interval != 0) {
        continue;
    }

    // ✅ Aaj task banega
    $insert = true;


    
    if($insert) {
		//echo "hello";
        $check = mysqli_query($conn, "
            SELECT sno FROM task_content 
            WHERE parent_task_id = '$task_id'
            AND add_date >= '$current_date 00:00:00'
            AND add_date <= '$current_date 23:59:59'
        ");

        if(mysqli_num_rows($check) == 0) {
			
			

            mysqli_query($conn, "
                INSERT INTO task_content (
                    cust_id, emp_id, task_type, content,
                    comment, com_date, status,
                    checklist_check, company_id, add_date,
                    category, add_by, task,
                    ticket_id, tid, order_id, task_type_new,
                     task_update_at,
                    billing_price_per_hour, show_to_customer,
                    parent_task_id,last_generated_task,com_data
                ) VALUES (
                    '".$row['cust_id']."',
                    '".$row['emp_id']."',
                    '".$row['task_type']."',
                    '".mysqli_real_escape_string($conn,$row['content'])."',
                    '".$row['comment']."',
                    '".$row['com_date']."',
                    'New Open',  
                    '".$row['checklist_check']."',
                    '".$row['company_id']."',
                    '$current_time_date',
                    '".$row['category']."',
                    '".$row['add_by']."',
                    '".mysqli_real_escape_string($conn,$row['task'])."',
                   '".(!empty($row['ticket_id']) ? $row['ticket_id'] : 0)."',
                   '".(!empty($row['tid']) ? $row['tid'] : 0)."',
                   '".(!empty($row['order_id']) ? $row['order_id'] : 0)."', 
                    'General-Task',
                    '$current_time_date',  
                    '".$row['billing_price_per_hour']."',
                    '".$row['show_to_customer']."',
                    '".$row['sno']."','".date('Y-m-d H:i:s')."','".date('Y-m-d 00:00:00')."'
                )
            ");
        }
		
	//update generate count 
	
	 $qry_updte_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
        $rowre_count = mysqli_query($conn, $qry_updte_count);
        $count_row = mysqli_fetch_assoc($rowre_count);

        $tot_count = $count_row['total'];

        $up = "UPDATE task_content SET generated_count='$tot_count' WHERE sno='$task_id'";
        mysqli_query($conn, $up);
	

    }
}


//for custom type,day and after repeat unit 

$qry_1= "SELECT * FROM task_content 
    WHERE task_type_new = 'Recurring-Task' AND repeat_unit ='day' AND recurring_type='custom' and repeat_end_type='after'";
	$sql = mysqli_query($conn,$qry_1);
while($row = mysqli_fetch_assoc($sql)) {

     $task_id = $row['sno']; 
    $repeat_type = $row['recurring_type'];
    $recurring_time = $row['recurring_time'];
	 $repeat_unit = $row['repeat_unit'];
	 $repeat_interval = $row['repeat_interval'];
	 $repeat_count = $row['repeat_count'];
	 
	 // Check kitni baar task generate hua
$rep_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
$rep_rows = mysqli_query($conn,$rep_count);
$rep_data = mysqli_fetch_assoc($rep_rows);
$rows_count = $rep_data['total'];

// ✅ Agar limit reach ho gayi to stop
if ($rows_count >= $repeat_count) {
    continue;
} 
	 



if (empty($recurring_time)) {
    continue;
}
    // Time match
$conn_time = substr(trim($recurring_time), 0, 5);
if($conn_time != $current_time) {
    continue;
}


    $insert = false;

   
       // Recurring start date (base date)
    $base_date = date('Y-m-d', strtotime($row['add_date']));  
    $today_date = date('Y-m-d');

    // Calculate day difference
    $diff_days = (strtotime($today_date) - strtotime($base_date)) / (60 * 60 * 24);

    // Agar future task hai → Skip
    if ($diff_days < 0) {
        continue;
    }
	
	
	// Agar task aaj hi create hua hai, to skip karo
	if ($diff_days == 0) {
    continue;
		}

    // Agar interval empty hai → default 1
    if (empty($repeat_interval) || $repeat_interval <= 0) {
        $repeat_interval = 1;
    }

    // Agar aaj repeat ka din nahi hai → Skip
    if ($diff_days % $repeat_interval != 0) {
        continue;
    }

    // ✅ Aaj task banega
    $insert = true;


    
    if($insert) {
		//echo "hello";
        $check = mysqli_query($conn, "
            SELECT sno FROM task_content 
            WHERE parent_task_id = '$task_id'
            AND add_date >= '$current_date 00:00:00'
            AND add_date <= '$current_date 23:59:59'
        ");

        if(mysqli_num_rows($check) == 0) {
			
			

            mysqli_query($conn, "
                INSERT INTO task_content (
                    cust_id, emp_id, task_type, content,
                    comment, com_date, status,
                    checklist_check, company_id, add_date,
                    category, add_by, task,
                    ticket_id, tid, order_id, task_type_new,
                     task_update_at,
                    billing_price_per_hour, show_to_customer,
                    parent_task_id,last_generated_task,com_data
                ) VALUES (
                    '".$row['cust_id']."',
                    '".$row['emp_id']."',
                    '".$row['task_type']."',
                    '".mysqli_real_escape_string($conn,$row['content'])."',
                    '".$row['comment']."',
                    '".$row['com_date']."',
                    'New Open',  
                    '".$row['checklist_check']."',
                    '".$row['company_id']."',
                    '$current_time_date',
                    '".$row['category']."',
                    '".$row['add_by']."',
                    '".mysqli_real_escape_string($conn,$row['task'])."',
                   '".(!empty($row['ticket_id']) ? $row['ticket_id'] : 0)."',
                   '".(!empty($row['tid']) ? $row['tid'] : 0)."',
                   '".(!empty($row['order_id']) ? $row['order_id'] : 0)."', 
                    'General-Task',
                    '$current_time_date',  
                    '".$row['billing_price_per_hour']."',
                    '".$row['show_to_customer']."',
                    '".$row['sno']."','".date('Y-m-d H:i:s')."','".date('Y-m-d 00:00:00')."'
                )
            ");
        }
		
	//update generate count 
	
	 $qry_updte_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
        $rowre_count = mysqli_query($conn, $qry_updte_count);
        $count_row = mysqli_fetch_assoc($rowre_count);

        $tot_count = $count_row['total'];

        $up = "UPDATE task_content SET generated_count='$tot_count' WHERE sno='$task_id'";
        mysqli_query($conn, $up);
	

    }
}




//for custom type,week and never repeat unit 

$qry_1= "SELECT * FROM task_content 
WHERE task_type_new='Recurring-Task' 
AND repeat_unit='week' 
AND recurring_type='custom' 
AND repeat_end_type='never'";

$sql = mysqli_query($conn,$qry_1);

while($row = mysqli_fetch_assoc($sql)) {

    $task_id = $row['sno'];
    $recurring_time = $row['recurring_time'];
    $repeat_interval = $row['repeat_interval'];
    $repeat_weekly_days = $row['repeat_weekly_days'];

    if (empty($recurring_time)) continue;

    // ✅ Time match
    $conn_time = substr(trim($recurring_time), 0, 5);
    if($conn_time != $current_time) continue;

    // ✅ Check Aaj ka din selected hai ya nahi
    $today_day = date('D');  
    $weekly_days = explode(",", $repeat_weekly_days);

    if (!in_array($today_day, $weekly_days)) continue;

    // Base date
    $base_date = date('Y-m-d', strtotime($row['add_date']));
    $today_date = date('Y-m-d');

    $diff_days = (strtotime($today_date) - strtotime($base_date)) / 86400;

    if ($diff_days < 0) continue;
    if ($diff_days == 0) continue;

    $diff_weeks = floor($diff_days / 7);

    if (empty($repeat_interval) || $repeat_interval <= 0) $repeat_interval = 1;

    if ($diff_weeks % $repeat_interval != 0) continue;

    // ✅ Aaj task banna chahiye
    
    $check = mysqli_query($conn, "
        SELECT sno FROM task_content 
        WHERE parent_task_id='$task_id'
        AND DATE(add_date)='$today_date'
    ");

    if(mysqli_num_rows($check)==0) {

        mysqli_query($conn, "
        INSERT INTO task_content (
            cust_id, emp_id, task_type, content,
            status, company_id, add_date,
            category, add_by, task,
            ticket_id, tid, order_id, task_type_new,
            task_update_at, parent_task_id, last_generated_task,com_data,com_date
        ) VALUES (
            '".$row['cust_id']."',
            '".$row['emp_id']."',
            '".$row['task_type']."',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open',
            '".$row['company_id']."',
            '$current_time_date',
            '".$row['category']."',
            '".$row['add_by']."',
            '".mysqli_real_escape_string($conn,$row['task'])."',
            '".$row['ticket_id']."',
            '".$row['tid']."',
            '".$row['order_id']."',
            'General-Task',
            '$current_time_date',
            '".$row['sno']."',
            NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
        ");
    }
}



//for custom type,week and on repeat unit 

$qry_1= "SELECT * FROM task_content 
WHERE task_type_new='Recurring-Task' 
AND repeat_unit='week' 
AND recurring_type='custom' 
AND repeat_end_type='on' and Date(repeat_end_on)>='".date('Y-m-d')."'";

$sql = mysqli_query($conn,$qry_1);

while($row = mysqli_fetch_assoc($sql)) {

    $task_id = $row['sno'];
    $recurring_time = $row['recurring_time'];
    $repeat_interval = $row['repeat_interval'];
    $repeat_weekly_days = $row['repeat_weekly_days'];

    if (empty($recurring_time)) continue;

    // ✅ Time match
    $conn_time = substr(trim($recurring_time), 0, 5);
    if($conn_time != $current_time) continue;

    // ✅ Check Aaj ka din selected hai ya nahi
    $today_day = date('D');  
    $weekly_days = explode(",", $repeat_weekly_days);

    if (!in_array($today_day, $weekly_days)) continue;

    // Base date
    $base_date = date('Y-m-d', strtotime($row['add_date']));
    $today_date = date('Y-m-d');

    $diff_days = (strtotime($today_date) - strtotime($base_date)) / 86400;

    if ($diff_days < 0) continue;
    if ($diff_days == 0) continue;

    $diff_weeks = floor($diff_days / 7);

    if (empty($repeat_interval) || $repeat_interval <= 0) $repeat_interval = 1;

    if ($diff_weeks % $repeat_interval != 0) continue;

    // ✅ Aaj task banna chahiye
    
    $check = mysqli_query($conn, "
        SELECT sno FROM task_content 
        WHERE parent_task_id='$task_id'
        AND DATE(add_date)='$today_date'
    ");

    if(mysqli_num_rows($check)==0) {

        mysqli_query($conn, "
        INSERT INTO task_content (
            cust_id, emp_id, task_type, content,
            status, company_id, add_date,
            category, add_by, task,
            ticket_id, tid, order_id, task_type_new,
            task_update_at, parent_task_id, last_generated_task,com_data,com_date
        ) VALUES (
            '".$row['cust_id']."',
            '".$row['emp_id']."',
            '".$row['task_type']."',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open',
            '".$row['company_id']."',
            '$current_time_date',
            '".$row['category']."',
            '".$row['add_by']."',
            '".mysqli_real_escape_string($conn,$row['task'])."',
            '".$row['ticket_id']."',
            '".$row['tid']."',
            '".$row['order_id']."',
            'General-Task',
            '$current_time_date',
            '".$row['sno']."',
            NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
        ");
    }
}




//for custom type,week and after repeat unit 

$qry_1= "SELECT * FROM task_content 
WHERE task_type_new='Recurring-Task' 
AND repeat_unit='week' 
AND recurring_type='custom' 
AND repeat_end_type='after'";

$sql = mysqli_query($conn,$qry_1);

while($row = mysqli_fetch_assoc($sql)) {

    $task_id = $row['sno'];
    $recurring_time = $row['recurring_time'];
    $repeat_interval = $row['repeat_interval'];
    $repeat_weekly_days = $row['repeat_weekly_days'];
	$repeat_count     = $row['repeat_count'];     // total generations limit
	
	
	 $rep_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
    $rep_rows = mysqli_query($conn, $rep_count);
    $rep_data = mysqli_fetch_assoc($rep_rows);
    $rows_count = $rep_data['total'];

    if ($rows_count >= $repeat_count) {
        continue;
    }

    if (empty($recurring_time)) continue;

    // ✅ Time match
    $conn_time = substr(trim($recurring_time), 0, 5);
    if($conn_time != $current_time) continue;

    // ✅ Check Aaj ka din selected hai ya nahi
    $today_day = date('D');  
    $weekly_days = explode(",", $repeat_weekly_days);

    if (!in_array($today_day, $weekly_days)) continue;

    // Base date
    $base_date = date('Y-m-d', strtotime($row['add_date']));
    $today_date = date('Y-m-d');

    $diff_days = (strtotime($today_date) - strtotime($base_date)) / 86400;

    if ($diff_days < 0) continue;
    if ($diff_days == 0) continue;

    $diff_weeks = floor($diff_days / 7);

    if (empty($repeat_interval) || $repeat_interval <= 0) $repeat_interval = 1;

    if ($diff_weeks % $repeat_interval != 0) continue;

    // ✅ Aaj task banna chahiye
    
    $check = mysqli_query($conn, "
        SELECT sno FROM task_content 
        WHERE parent_task_id='$task_id'
        AND DATE(add_date)='$today_date'
    ");

    if(mysqli_num_rows($check)==0) {

        mysqli_query($conn, "
        INSERT INTO task_content (
            cust_id, emp_id, task_type, content,
            status, company_id, add_date,
            category, add_by, task,
            ticket_id, tid, order_id, task_type_new,
            task_update_at, parent_task_id, last_generated_task,com_data,com_date
        ) VALUES (
            '".$row['cust_id']."',
            '".$row['emp_id']."',
            '".$row['task_type']."',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open',
            '".$row['company_id']."',
            '$current_time_date',
            '".$row['category']."',
            '".$row['add_by']."',
            '".mysqli_real_escape_string($conn,$row['task'])."',
            '".$row['ticket_id']."',
            '".$row['tid']."',
            '".$row['order_id']."',
            'General-Task',
            '$current_time_date',
            '".$row['sno']."',
            NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
        ");
		
		$qry_updte_count = "SELECT COUNT(*) as total FROM task_content WHERE parent_task_id='$task_id'";
    $rowre_count = mysqli_query($conn, $qry_updte_count);
    $count_row = mysqli_fetch_assoc($rowre_count);

    $tot_count = $count_row['total'];

    mysqli_query($conn, "UPDATE task_content SET generated_count='$tot_count' WHERE sno='$task_id'");
    }
}




// ==================== FETCH MONTHLY CUSTOM TASKS ====================
$qry = "SELECT * FROM task_content 
        WHERE task_type_new='Recurring-Task'
        AND repeat_unit='month'
        AND recurring_type='custom'
        AND repeat_end_type='never'";

$res = mysqli_query($conn,$qry);

$current_day  = date('j');     // today date 1-31
$current_time = date('H:i');   // cron execution time

while($row = mysqli_fetch_assoc($res)){

    // Required Fields
    $repeat_day      = (int)$row['repeat_month'];       // Only numeric date stored
    $interval        = (int)$row['repeat_interval'];    // every X months
    if($interval <= 0) $interval = 1;

    // time validation
    $task_time = substr(trim($row['recurring_time']),0,5);
    if($task_time != $current_time) continue;

    // Base date from add_date
    $base_date  = date('Y-m-d',strtotime($row['add_date']));
    $base_year  = date('Y',strtotime($base_date));
    $base_month = date('m',strtotime($base_date));

    $today      = date('Y-m-d');

    // ================= Month Gap/Interval Check =================
    $month_diff = ((date('Y')-$base_year)*12) + (date('m')-$base_month);
    if($month_diff % $interval != 0) continue;

    // ================= Date Must Match =================
    if($current_day != $repeat_day) continue;

    // =============== CREATE NEW TASK ==================
    create_task_monthly($conn,$row,$today);
}



// ===================================================================
//   FUNCTION - CREATE TASK IF NOT ALREADY GENERATED TODAY
// ===================================================================

function create_task_monthly($conn,$row,$today){

    $task_id = $row['sno'];

    // Prevent duplicate in same day
    $chk = mysqli_query($conn,"
        SELECT sno FROM task_content 
        WHERE parent_task_id='$task_id' AND DATE(add_date)='$today'
    ");

    if(mysqli_num_rows($chk) > 0) return;


    // Insert new generated task
    mysqli_query($conn,"
        INSERT INTO task_content(
            cust_id,emp_id,task_type,content,
            status,company_id,add_date,
            category,add_by,task,
            ticket_id,tid,order_id,task_type_new,
            task_update_at,parent_task_id,last_generated_task,com_data,com_date
        ) VALUES(
            '".$row['cust_id']."',
            '".$row['emp_id']."',
            '".$row['task_type']."',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open',
            '".$row['company_id']."',
            '$today',
            '".$row['category']."',
            '".$row['add_by']."',
            '".mysqli_real_escape_string($conn,$row['task'])."',
            '".$row['ticket_id']."',
            '".$row['tid']."',
            '".$row['order_id']."',
            'General-Task',
            '$today',
            '".$row['sno']."',
            NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
    ");
}






// ==================== MONTHLY + CUSTOM + END DATE ====================
$qry = "SELECT * FROM task_content 
        WHERE task_type_new='Recurring-Task'
        AND repeat_unit='month'
        AND recurring_type='custom'
        AND repeat_end_type='on'
        AND DATE(repeat_end_on) >= '".date('Y-m-d')."'";

$sql = mysqli_query($conn,$qry);

$current_day  = date('j');     // 1-31
$current_time = date('H:i');   // cron run exact time

while($row = mysqli_fetch_assoc($sql)){

    $repeat_day      = (int)$row['repeat_month'];      // Only day number stored
    $interval        = (int)$row['repeat_interval'];   // every X months
    if($interval <= 0) $interval = 1;

    // time match check
    $task_time = substr(trim($row['recurring_time']),0,5);
    if($task_time != $current_time) continue;

    // start date
    $base_date  = date('Y-m-d',strtotime($row['add_date']));
    $base_year  = date('Y',strtotime($base_date));
    $base_month = date('m',strtotime($base_date));

    $today = date('Y-m-d');

    // Month difference
    $month_diff = ((date('Y') - $base_year) * 12) + (date('m') - $base_month);
    if($month_diff % $interval != 0) continue;

    // date match required
    if($current_day != $repeat_day) continue;

    // final task create
    create_monthly_on($conn,$row,$today);
}



// =======================================================
// FUNCTION: CREATE TASK ONLY IF NOT GENERATED TODAY
// =======================================================
function create_monthly_on($conn,$row,$today){

    $task_id = $row['sno'];

    $check = mysqli_query($conn,"
        SELECT sno FROM task_content
        WHERE parent_task_id='$task_id' AND DATE(add_date)='$today'
    ");

    if(mysqli_num_rows($check)>0) return;  // already created

    mysqli_query($conn,"
        INSERT INTO task_content(
            cust_id,emp_id,task_type,content,
            status,company_id,add_date,
            category,add_by,task,
            ticket_id,tid,order_id,task_type_new,
            task_update_at,parent_task_id,last_generated_task,com_data,com_date
        ) VALUES(
            '".$row['cust_id']."',
            '".$row['emp_id']."',
            '".$row['task_type']."',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open',
            '".$row['company_id']."',
            '$today',
            '".$row['category']."',
            '".$row['add_by']."',
            '".mysqli_real_escape_string($conn,$row['task'])."',
            '".$row['ticket_id']."',
            '".$row['tid']."',
            '".$row['order_id']."',
            'General-Task',
            '$today',
            '".$row['sno']."',
            NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
    ");
}




 /* ======================================================
   Monthly Custom (AFTER type) → only DAY based
====================================================== */

$qry_1= "SELECT * FROM task_content 
WHERE task_type_new='Recurring-Task' 
AND repeat_unit='month' 
AND recurring_type='custom' 
AND repeat_end_type='after'";

$sql = mysqli_query($conn,$qry_1);

while($row = mysqli_fetch_assoc($sql)) {

    $task_id        = $row['sno'];
    $repeat_count   = $row['repeat_count'];  
    $day            = (int)$row['repeat_month'];   // Ab yaha direct day (1-31)
    $interval       = (int)$row['repeat_interval'];
    if($interval<=0) $interval=1;

    // Kitne task already ban gye
    $rep_count = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM task_content WHERE parent_task_id='$task_id'"
    ))['total'];

    // Stop when limit reached
    if($rep_count >= $repeat_count) continue;

    // Time check
    $recurring_time = substr($row['recurring_time'],0,5);
    if($recurring_time != $current_time) continue;

    /* ===============================
       Apply DAY-based Monthly Logic
    ================================*/

    $base_month   = date('m',strtotime($row['add_date']));
    $base_year    = date('Y',strtotime($row['add_date']));
    $currentMonth = date('m');
    $currentYear  = date('Y');

    $month_diff = (($currentYear-$base_year)*12)+($currentMonth-$base_month);

    if($month_diff % $interval != 0) continue;      // Interval follow

    if(date('d') != $day) continue;                // DAY must match

    create_after_task_if_not_exists($conn,$row,date('Y-m-d'));
}


/* ======================================================
   CREATE FUNCTION same as before
====================================================== */
function create_after_task_if_not_exists($conn,$row,$today){

    $task_id = $row['sno'];

    $chk = mysqli_query($conn,
        "SELECT sno FROM task_content 
         WHERE parent_task_id='$task_id' 
         AND DATE(add_date)='$today'"
    );
    if(mysqli_num_rows($chk)>0) return;

    mysqli_query($conn,"
        INSERT INTO task_content (
            cust_id,emp_id,task_type,content,status,company_id,
            add_date,category,add_by,task,ticket_id,tid,order_id,
            task_type_new,parent_task_id,last_generated_task,com_data,com_date
        ) VALUES (
            '{$row['cust_id']}','{$row['emp_id']}','{$row['task_type']}',
            '".mysqli_real_escape_string($conn,$row['content'])."',
            'New Open','{$row['company_id']}','$today','{$row['category']}',
            '{$row['add_by']}','".mysqli_real_escape_string($conn,$row['task'])."',
            '{$row['ticket_id']}','{$row['tid']}','{$row['order_id']}',
            'General-Task','{$row['sno']}',NOW(),'".date('Y-m-d 00:00:00')."','".$row['com_date']."'
        )
    ");
}


?>