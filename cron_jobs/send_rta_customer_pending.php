<?php 
//note: ye file hi hit hoti h 1:15 subah chlti h  
error_reporting(E_ALL);
ini_set('display_errors', 1); 

echo "string"; die;
die;
$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);   
echo "string"; die;
die;    

$company_id = '527';

$cru_date = date("Y-m-d");
$tbl_cp_history = "SELECT * from tbl_cp_history where page_type='rta_customer_pending' and send_date='$cru_date'";  
$cp_count_today= mysqli_query($conn,$tbl_cp_history); 
if(mysqli_num_rows($cp_count_today)>0){
	echo "<script>alert('Already updated today pls try again later');window.location.href='https://mudserp.co.in'</script>";
	exit;
} 
	
	
	$current_day = date('l');       

$stages_to_query = []; 
if ($current_day === 'Friday') {
    $stages_to_query = ['stage2'];
}


if (empty($stages_to_query)) {
    echo "No stages to process today.";
    exit;
}

$stages_conditions = array_map(function ($stage) {
    return "stage_master_status.$stage = 'RTA CUSTOMER PENDING'";
}, $stages_to_query);
$where_clause = implode(' OR ', $stages_conditions);  

      
 $select_stage= implode(',',$stages_to_query);

   

 $qrytrans = "
    SELECT 
        $select_stage,
        stage_master_status.rta_customer_pending_document ,stage_master_status.cust_id AS stage_customer_id,
        support_tktdetails.*,support_tktdetails.cust_id AS ticket_customer_id
    FROM 
        stage_master_status
    INNER JOIN 
        support_tktdetails 
    ON 
        support_tktdetails.tkt_id = stage_master_status.cust_id
    WHERE 
        $where_clause and stage_master_status.company_id='527' AND stage_master_status.rta_customer_pending_document != '' order by stage_master_status.id desc";  			 			 

$rstrans = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));  
 mysqli_num_rows($rstrans);             
if ($rstrans && mysqli_num_rows($rstrans) > 0) {
	
	 // $count=1;
    while ($rowtrans = mysqli_fetch_assoc($rstrans)) {
		
		
        $cus = "WHERE tkt_id='" . $rowtrans['stage_customer_id'] . "' AND company_id = '" . $company_id . "'";
         $qry_name = "SELECT * FROM support_tktdetails $cus"; 
	
        $rs_name = mysqli_query($conn, $qry_name);
        $row_name = mysqli_fetch_assoc($rs_name);

        // Dynamically determine ticket ID based on sub_ticket
        if ($row_name['sub_ticket']) {
            if ($row_name['sub_ticket'] == ' A') {
                $tkt_id = $row_name['tkt_id'] . $row_name['sub_ticket'];
            } else {
                $tkt_id = $row_name['sub_ticket'];
            }
        } else {
            $tkt_id = $row_name['tkt_id'];
        }

        // Fetching customer details
       $cus1 = "WHERE email='" . $row_name['cust_id'] . "' AND company_id = '" . $company_id . "' order by sno desc limit 1";
        $qry_name1 = "SELECT * FROM customer $cus1";
        $rs_name1 = mysqli_query($conn, $qry_name1);
        $row_name1 = mysqli_fetch_assoc($rs_name1);
        $customer_name = $row_name1['name'];
        $email = $row_name1['email'];
        echo $contact = substr($row_name1['contact'],-10);

		 

        // Check for each stage and send WhatsApp message accordingly
        $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'ros_rta_customer_pending_cs' AND company_id = '$company_id'";
        $rs_chk = mysqli_query($conn, $qry_chk) or die(mysqli_error($conn));
        $row_chk = mysqli_fetch_assoc($rs_chk);
        $type = $row_chk['type']; 
        $messages = trim($row_chk['content']);
        $template_name = 'ros_rta_customer_pending_cs';

		 $mobile = $contact;    
		// $mobile = 9896788759;     
		// $mobile = '9179382686';                          
		//$mobile = 7080524368;                          
		// $mobile = trim($contact);                             
		 // $mobile = '8273626984';                              

      if(isset($rowtrans['stage2'])){
        if ($rowtrans['stage2']=='RTA CUSTOMER PENDING' && $rowtrans['rta_customer_pending_document'] != '') {
			
			echo "stage2<br>";
            $messages = [$customer_name,$tkt_id,$rowtrans['rta_customer_pending_document']];
            send_whatsapp_msg($mobile, $template_name, $type, $messages);
			
        }   
	  }
	  
	
    }
	
	 $insert_history = "INSERT INTO tbl_cp_history (page_type, send_date) VALUES ('rta_customer_pending', '$cru_date')";
        mysqli_query($conn, $insert_history); 
		
} else {
    echo "No records found!";  
}


function send_whatsapp_msg($number,$template_id,$type,$message) {
		$conn = $GLOBALS['conn'];
		$interakt_key = 'Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo=';	
		if($interakt_key){
			$my_date = date("Y-m-d H:i:s");
			
				
				$msz = "Dear  $message[0] ,
						Ticket ID  $message[1] ,

						This is a request to kindly provide the following pending documents:

						Documents List :  $message[2] 

						To avoid any delay in processing, please forward the complete set of these documents to our registered office : MUDS Management Pvt. Ltd. 3rd Floor, Flat No. 306, TDI Palm Court, Gurgaon, Haryana – 122001 Thank you for your cooperation. We look forward to receiving the documents soon.
						Sincerely,
						Team MUDS Management Pvt. Ltd."; 

			$source_insert = "INSERT INTO mudsborg.chat_bot(message,type,status,create_message,customer_id,chat_type) VALUES('" . mysqli_real_escape_string($conn, $msz) . "','2','','".$my_date."','".$number."','RTA CUSTOMER PENDING')";
			
			$rs_source_insert = mysqli_query($conn, $source_insert);
			echo $last_id = mysqli_insert_id($conn); 
			 
			$data = array(
			  'name' => $template_id,
			  'languageCode' => 'en',
			  "headerValues" => [
				"https://muds.co.in/wp-content/uploads/2022/02/logo.png"
			  ],
			  'bodyValues' => 
				$message
			);
			$data = array(
			  'countryCode' => '+91',
			  'phoneNumber' => $number,
			  'callbackData' => '',
			  'type' => 'Template', 
			  'template' => $data
			);
			$payload = json_encode($data);

			$ch = curl_init('https://api.interakt.ai/v1/public/message/');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLINFO_HEADER_OUT, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			$header_data = array(
			  'Accept: application/json',
			  'Authorization: Basic '.$interakt_key
			);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
			$response = curl_exec($ch);
			// print_r($response); die;  
			$err = curl_error($ch);
			if ($err) {
			  echo "cURL Error #:" . $err;
			  return;
			} else {
			   $response_message = $response;
			}

			$d = array(
			  "name" => 'test',
			  "email" => ""
			);
			$dat = array(
			  "phoneNumber" => $number,
			  "countryCode" => "+91",
			  "traits" => $d,
			  "tags" => ["Muds"]
			);

			$payload = json_encode($dat);

			$ch = curl_init('https://api.interakt.ai/v1/public/track/users/');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLINFO_HEADER_OUT, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			$header_data = array(
			  'Accept: application/json',
			  'Authorization: Basic '.$interakt_key
			);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
			$response = curl_exec($ch);
			$err = curl_error($ch);
			if ($err) {
			  echo "cURL Error #:" . $err;
			} else {
			   $response;
			}
			print_r($response);
			$update_query = "UPDATE mudsborg.chat_bot 
							 SET response = '" . mysqli_real_escape_string($conn, $response_message) . "'
							 WHERE id = $last_id";

			$rs_update = mysqli_query($conn, $update_query);

		}
	}   
	
	
	
?>


	
	
 
	
	