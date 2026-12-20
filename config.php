<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set("Asia/Calcutta");
// error_reporting(E_ALL);
error_reporting(0);
session_start();
ob_start(); 
ignore_user_abort(true);
$ht = $_SERVER["HTTP_HOST"];
$iplp = gethostbyname($ht);
$HOST = "localhost";
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

($db = mysql_connect($HOST, $USER, $PASS)) or die(mysql_error($db));
mysql_select_db("mudsborg", $db) or die(mysql_error($db));

$servername = "localhost";

//$username = "birkhera";
//$password = "Kp_G00d@210502";
$username = "gsumer";
$password = "Kp_Sumer@09876";
$dbname = "mudsborg";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function siteURL_live()
{
    $protocol =
        (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ||
        $_SERVER["SERVER_PORT"] == 443
            ? "https://"
            : "http://";
    $domainName = $_SERVER["HTTP_HOST"] . "/";
    return $protocol . $domainName;
}

siteURL_live();

define("SITE_URL_live", siteURL_live());
$config["base_url_live"] = SITE_URL_live;
$c_base_url_live = SITE_URL_live;
$page_url_live = $c_base_url_live . "admin";
define("SITE_URL", siteURL_live());
define("ADMIN_URL", SITE_URL . "admin");

/***************************************
 * BEGIN function for user activity logs
 ***************************************/
 /*
function visited($ip, $action, $page, $redirect)
{
    global $db;
    $query =
        "INSERT INTO mudsborg_activities.`user_activity`(`ip_address`,`user_id`,`company_id`,`action_performed`,`page_visited`,`redirect_from`) VALUES ('" .
        $ip .
        "', '" .
        $_SESSION["user_id"] .
        "', '" .
        $_SESSION["company_id"] .
        "', '" .
        $action .
        "', '" .
        $page .
        "', '" .
        $redirect .
        "')";
    //echo $query;
    mysql_query($query, $db) or die(mysql_error($db));
}*/

function visited($ip, $action, $page, $redirect)
{
	 global $conn;
    $stmt = $conn->prepare("INSERT INTO mudsborg_activities.user_activity 
        (ip_address, user_id, company_id, action_performed, page_visited, redirect_from) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $ip, $_SESSION["user_id"], $_SESSION["company_id"], $action, $page, $redirect);
    $stmt->execute();
    $stmt->close();
}

/************Get user data by key **************/

/**********************HRMS DYNAMIC COMPANY******************************/

		function fetchCompanyDropdown($selectedCompany = '')
		{ 
			global $db;
			$query = "
				SELECT company_code, company_name
				FROM company_master
				WHERE is_active = 1
				ORDER BY sort_order ASC, company_name ASC
			";

			$result = mysql_query($query, $db) or die(mysql_error($db));

			$html = '<option value="" disabled'
				  . ($selectedCompany == '' ? ' selected' : '')
				  . '>--Select Company--</option>';

			while ($row = mysql_fetch_assoc($result)) {
				$code = htmlspecialchars($row['company_code'], ENT_QUOTES, 'UTF-8');
				$name = htmlspecialchars($row['company_name'], ENT_QUOTES, 'UTF-8');
				$selected = ($selectedCompany == $row['company_code']) ? ' selected' : '';

				$html .= '<option value="' . $code . '"' . $selected . '>'
					  . $code
					  . '</option>';
			}

			return $html;
		}
/**********************HRMS DYNAMIC COMPANY******************************/


function logged_userdata($key){ 
	 global $conn;
	// return true;
	$querys = "SELECT $key FROM user WHERE sno = '" . $_SESSION['user_sno'] . "'";
	$rs_selects = mysqli_query($conn,$querys) or die(mysqli_error($conn));;

	$row = mysqli_fetch_assoc($rs_selects);
	
	return $row[$key];
}
/************Get user data by key **************/


function sms_api($mob, $msg21)
{
    $user_id = "";
    $user_password = "";
    $send_id = "";
    $msg1 = urlencode($msg21);
    $url =
        "http://smsby2.in/sendsms.php?username=$user_id&password=$user_password&sender=$send_id&mobile=" .
        $mob .
        "&message=" .
        $msg .
        "&route=T";
    $aa = file_get_contents($url);
    echo $aa;
}
function sms_apiq($mob, $msg21)
{
    $user_id = "mdlusm";
    $user_password = "1234";
    $send_id = "BORGBA";
    $msg = $msg21; //urlencode($msg21);
    $url =
        "http://smsby2.in/sendsms.php?username=$user_id&password=$user_password&sender=$send_id&mobile=" .
        $mob .
        "&message=" .
        $msg .
        "&route=T";
    $aa = file_get_contents($url);
    // echo $aa;
}
 
function display_lead_source($source) {
	global $conn; // use global DB connection
	$company_id = $_SESSION['company_id'];
	
	$qry = "SELECT display_status_data FROM custom_lead_source WHERE company_id = '$company_id' LIMIT 1";
	$result = mysqli_query($conn, $qry);

	if ($result && mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		$display_status_data = json_decode($row['display_status_data'], true); // associative array

		if (json_last_error() === JSON_ERROR_NONE && isset($display_status_data[$source])) {
			return $display_status_data[$source];
		}
	}

	return null;
}


function task_leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email, $reply_name="", $reply_email=""){
	$from_email = '';
	$conn = $GLOBALS['conn'];
	$user_id = $_SESSION['user_id'];
	$user_sno = $_SESSION['user_sno'];
	$company_id = $_SESSION['company_id'];
	$query = "INSERT INTO mudsborg_email_history.`task_email_history`(`leadofy_api_key`,`user_id`,`user_sno`,`status`,`date`,`from_email`,`to_email`,`subject`,`message`,`company_id`,`type`,`url`,`sender_name`,`sender_email`,`reply_name`,`reply_email`) VALUES ('".$api_key."','".$user_id."','".$user_sno."','Pending','".date('Y-m-d')."','".$from_email."','".$emails."', '".mysqli_real_escape_string($conn,$subject)."', '".mysqli_real_escape_string($conn,$template)."', '".$company_id."', '".$type."','".$url."','".$sender_name."','".$sender_email."','".$reply_name."','".$reply_email."')";
    mysqli_query($conn,$query) or die (mysqli_error($conn)); 

}


function send_whatsapp_msg_queqe($number, $template_id, $type, $message) {  
    $conn = $GLOBALS['conn'];
    $company_id = $_SESSION['company_id'];
	if(empty($_SESSION['company_id'])){
		$company_id = '527';
	}  
$contact_array = splitPhoneNumbersss($number);
$number = $contact_array['phone_number'];
$country_code = $contact_array['country_code'];
if($type!=''){
	$chat_type= $type;
}
else{
	$chat_type= 'chat';  
}	
    $qry = "SELECT intract_key, scan_whatsapp, status,bearer_token,channel_id,leadofy_whatsapp FROM whatsapp_key WHERE company_id = ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param('s', $company_id);
    $stmt->execute();
    $stmt->bind_result($intract_key, $scan_whatsapp, $status,$bearer_token,$channel_id,$leadofy_whatsapp);
    $stmt->fetch();
    $stmt->close();
    if ($status == 'interakt') {
        if ($intract_key) {
            $my_date = date("Y-m-d H:i:s");
            $source_insert = "INSERT INTO mudsborg_chat.chat_bot_queue (message, type, status, create_message, customer_id, chat_type, company_id,	whatsapp_type,user_name) 
                              VALUES ('" . mysqli_real_escape_string($conn, $message) . "', '2', 1, '".$my_date."', '".$number."', '$chat_type', '$company_id','interakt','$template_id')";
            $rs_source_insert = mysqli_query($conn, $source_insert);
           
        } 
    } 

}


function send_whatsapp_msg_stored($number, $template_id, $type, $message,$company_id) {  
    $conn = $GLOBALS['conn'];
  

$contact_array = splitPhoneNumbersss($number);
$number = $contact_array['phone_number'];
$country_code = $contact_array['country_code'];

if($type!=''){
	$chat_type= $type;
}
else{
	$chat_type= 'chat';  
}	
    
    // Fetch WhatsApp key and status
    $qry = "SELECT intract_key, scan_whatsapp, status,bearer_token,channel_id,leadofy_whatsapp FROM whatsapp_key WHERE company_id = ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param('s', $company_id);
    $stmt->execute();
    $stmt->bind_result($intract_key, $scan_whatsapp, $status,$bearer_token,$channel_id,$leadofy_whatsapp);
    $stmt->fetch();
    $stmt->close();
	
	//echo $status; die;  
    
    if ($status == 'interakt') {
		
        if ($intract_key) {
            $my_date = date("Y-m-d H:i:s");
            
            // Insert chat record 
            $source_insert = "INSERT INTO mudsborg_chat.chat_bot (message, type, status, create_message, customer_id, chat_type, company_id,	whatsapp_type) 
                              VALUES ('" . mysqli_real_escape_string($conn, $message) . "', '2', 1, '".$my_date."', '".$number."', '$chat_type', '$company_id','interakt')";
            $rs_source_insert = mysqli_query($conn, $source_insert);
            $last_id = mysqli_insert_id($conn);

            // Create payload for Interakt API
            $data = array(
                'countryCode' => $country_code,
                'phoneNumber' => $number,
                'callbackData' => '',
                'type' => 'Template',
                'template' => array(
                    'name' => $template_id,
                    'languageCode' => 'en',
                    'bodyValues' => [
				$message
			  ] 
                )
            );

            $payload = json_encode($data);

            // Send request to Interakt API
            $ch = curl_init('https://api.interakt.ai/v1/public/message/');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Accept: application/json',
                'Authorization: Basic ' . $intract_key
            ));
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                echo "cURL Error #:" . $err;
            }

            // Update response in DB
            $update_query = "UPDATE mudsborg_chat.chat_bot 
                             SET response = '" . mysqli_real_escape_string($conn, $response) . "' 
                             WHERE id = $last_id"; 
            mysqli_query($conn, $update_query);
        } 
    } 	

}



function splitPhoneNumbersss($input_number, $default_country_code = '+91') {
		$known_country_codes = [ '+1', '+7', '+20', '+27', '+30', '+31', '+32', '+33', '+34', '+36',
			'+39', '+40', '+41', '+43', '+44', '+45', '+46', '+47', '+48', '+49', '+51', '+52', '+53',
			'+54', '+55', '+56', '+57', '+58', '+60', '+61', '+62', '+63', '+64', '+65', '+66', '+81',
			'+82', '+84', '+86', '+90', '+91', '+92', '+93', '+94', '+95', '+98', '+211', '+212',
			'+213', '+216', '+218', '+220', '+221', '+222', '+223', '+224', '+225', '+226', '+227',
			'+228', '+229', '+230', '+231', '+232', '+233', '+234', '+235', '+236', '+237', '+238',
			'+239', '+240', '+241', '+242', '+243', '+244', '+245', '+246', '+247', '+248', '+249',
			'+250', '+251', '+252', '+253', '+254', '+255', '+256', '+257', '+258', '+260', '+261',
			'+262', '+263', '+264', '+265', '+266', '+267', '+268', '+269', '+290', '+291', '+297',
			'+298', '+299', '+350', '+351', '+352', '+353', '+354', '+355', '+356', '+357', '+358',
			'+359', '+370', '+371', '+372', '+373', '+374', '+375', '+376', '+377', '+378', '+379',
			'+380', '+381', '+382', '+383', '+385', '+386', '+387', '+389', '+420', '+421', '+423',
			'+500', '+501', '+502', '+503', '+504', '+505', '+506', '+507', '+508', '+509', '+590',
			'+591', '+592', '+593', '+594', '+595', '+596', '+597', '+598', '+599', '+670', '+672',
			'+673', '+674', '+675', '+676', '+677', '+678', '+679', '+680', '+681', '+682', '+683',
			'+685', '+686', '+687', '+688', '+689', '+690', '+691', '+692', '+850', '+851', '+852',
			'+853', '+855', '+856', '+870', '+871', '+872', '+873', '+874', '+878', '+880', '+881',
			'+882', '+883', '+886', '+888', '+960', '+961', '+962', '+963', '+964', '+965', '+966',
			'+967', '+968', '+970', '+971', '+972', '+973', '+974', '+975', '+976', '+977', '+979',
			'+992', '+993', '+994', '+995', '+996', '+998'
		];

		$number = preg_replace('/\s+/', '', $input_number); // remove spaces
		$number = ltrim($number, '+');
		
		// ✅ Remove leading zero for local numbers like 09876543210
		if (substr($number, 0, 1) === '0') {
			$number = substr($number, 1);
		}
		
		// ✅ Step 1: If exactly 10 digits, assume it's a local number (like India)
		if (preg_match('/^\d{10}$/', $number)) {
			return ['country_code' => $default_country_code, 'phone_number' => $number];
		}

		// ✅ Step 2: Try to detect valid country code from list
		usort($known_country_codes, function($a, $b) {
			return strlen($b) - strlen($a); // longest first
		});

		foreach ($known_country_codes as $code) {
			$clean_code = ltrim($code, '+');
			if (strpos($number, $clean_code) === 0) {
				$local_number = substr($number, strlen($clean_code));
				return ['country_code' => '+' . $clean_code, 'phone_number' => $local_number];
			}
		}

		// Step 3: fallback
		return ['country_code' => $default_country_code, 'phone_number' => $number];
	}

function leadofy_mail_api(
    $api_key,
    $subject,
    $emails,
    $type,
    $template,
    $url,
    $sender_name,
    $sender_email,
    $reply_name = "",
    $reply_email = "",
    $cc_email = ""
) {   
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://bulkmail.smsby2.in/api.html");
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout set to 10 seconds
    $payload = [
        "api_key" => $api_key,
        "subject" => $subject,
        "sender_name" => $sender_name,
        "sender_email" => $sender_email,
        "reply_name" => $reply_name,
        "reply_email" => $reply_email,
        "cc_email" => $cc_email,
        "emails" => $emails,
        "type" => $type,
        "template" => $template,
        "url" => $url,
    ];
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    print_r($response);
    curl_close($ch);
}

function send_mail($message, $subject, $e_mail, $comp_mails, $comp_name)
{
    if ($comp_mails == "") {
        $comp_mails = "no-reply@borgsoftware.com";
    }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://borgcrm.in/api/mail.php");
    //    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $payload = [
        "message" => $message,
        "subject" => $subject,
        "email" => $e_mail,
        "comp_name" => $comp_name,
        "comp_mails" => $comp_mails,
    ];
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
    //    echo "<script>alert('testt);</script>";
}

function leadofy_bulk_mail_api_camp($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email, $reply_name="", $reply_email="",$company_id="",$camp_id=""){
	$from_email = '';
	// ================store data in email history table ================
	$conn = $GLOBALS['conn'];
	 $user_id  = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
    $user_sno = isset($_SESSION['user_sno']) ? $_SESSION['user_sno'] : 0;
	//$company_id = $_SESSION['company_id'] ?? 0;
	if(isset($_SESSION['company_id'])){
		$final_comp_id=$_SESSION['company_id']; 
	}
	else{
		$final_comp_id=$company_id;
	}
	
	$query = "INSERT INTO mudsborg_ps_alert.`email_history_bulk_camp`(`leadofy_api_key`,`user_id`,`user_sno`,`status`,`date`,`from_email`,`to_email`,`subject`,`message`,`company_id`,`type`,`url`,`sender_name`,`sender_email`,`reply_name`,`reply_email`,`camp_id`) VALUES ('".$api_key."','".$user_id."','".$user_sno."','Pending','".date('Y-m-d')."','".$from_email."','".$emails."', '".mysqli_real_escape_string($conn,$subject)."', '".mysqli_real_escape_string($conn,$template)."', '".$final_comp_id."', '".$type."','".$url."','".$sender_name."','".$sender_email."','".$reply_name."','".$reply_email."','".$camp_id."')";
    mysqli_query($conn,$query) or die (mysqli_error($conn)); 
	
} 





function display_usernamebyuserid($userid) {
    global $conn;

    static $cache = []; // Cache enabled
    $company_id = $_SESSION['company_id'];

    // If already fetched, return from cache (FAST!)
    if (isset($cache[$userid])) {
        return $cache[$userid];
    }

    $query = "SELECT display_username 
              FROM user 
              WHERE company_id = ? 
              AND (userid = ? OR name = ?) 
              LIMIT 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $company_id, $userid, $userid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $cache[$userid] = $row['display_username'];
        return $row['display_username'];
    }

    $cache[$userid] = $userid;
    return $userid;
}



		function maskEmail($email)
{
    $allowed_users = array(
        'Manish Gupta',
        'MMPL'
        // future me aur users yaha add kar dena
    );

    if(in_array($_SESSION['user_id'], $allowed_users))
    {
        return $email;
    }

    $parts = explode('@', $email);

    if(php8_count($parts) != 2){
        return $email;
    }

    return substr($parts[0], 0, 2)
           . str_repeat('*', max(strlen($parts[0]) - 2, 0))
           . '@'
           . $parts[1];
}

function maskPhone($phone)
{
    $allowed_users = array(
        'Manish Gupta',
        'MMPL'
    );

    if (in_array($_SESSION['user_id'], $allowed_users)) {
        return $phone;
    }

    if (strlen($phone) <= 4) {
        return $phone;
    }

    return substr($phone, 0, 4)
           . str_repeat('X', strlen($phone) - 4);
}


//getdisplayusername 
	
function display_usernamebyname($name) {
    global $conn; 
    $company_id = $_SESSION['company_id'];
    
    $query = "SELECT display_username FROM user WHERE name = ? AND company_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $name, $company_id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['display_username'];
    } 
    else {
        $query = "SELECT display_username FROM user WHERE userid = ? AND company_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $name, $company_id);
        $stmt->execute();
    
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $row['display_username'];
        }
    }
   
    return $name; 
} 

function getMilestones(){
	global $conn;

	$milestones = array();

	$query = "SELECT * 
			  FROM milestones
			  WHERE company_id = '".$_SESSION['company_id']."'
			  ORDER BY milestone_name ASC";

	$result = mysqli_query($conn, $query);

	while ($row = mysqli_fetch_assoc($result)) {
		$milestones[] = $row;
	}

	return $milestones;
}

function get_display_username_by_id($user_sno) {
    global $conn; 
    
    $query = "SELECT display_username FROM user WHERE sno = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_sno);
    $stmt->execute();
    
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['display_username'];
    }
    return $user_sno; 
}  



 
	//=================GENERAL FUNCTION FOR SELECT SINGLE DATA START============================//
	function selectSingleData($table, $where = []) {
		global $conn;

		// Start building the SQL query
		$sql = "SELECT * FROM $table";

		// Add WHERE conditions if provided
		if (!empty($where)) {
			$conditions = [];
			foreach ($where as $key => $value) {
				$conditions[] = "$key = ?";
			}
			$sql .= " WHERE " . implode(" AND ", $conditions);
		}

		$sql .= " LIMIT 1"; // Ensure only one row is fetched

		$stmt = $conn->prepare($sql);
		if (!$stmt) {
			die("SQL Error: " . $conn->error);
		}

		// Bind parameters if WHERE conditions exist
		if (!empty($where)) {
			$types = str_repeat('s', php8_count($where));
			$params = array_merge(array($types), array_values($where));

			// bind_param requires references in PHP 5.4
			$tmp = array();
			foreach ($params as $key => $value) {
				$tmp[$key] = &$params[$key];
			}

			call_user_func_array(array($stmt, 'bind_param'), $tmp);
		}

		// Execute the query
		$stmt->execute();
		$result = $stmt->get_result();

		// Fetch a single row as an associative array
		$data = $result->fetch_assoc();

		// Close the statement
		$stmt->close();

		return $data;
	}


	//=================GENERAL FUNCTION FOR SELECT SINGLE DATA END============================//
	
	//=================GENERAL FUNCTION FOR INSERT DATA START============================//
		

function insertData($table, $data) {
    global $conn;

    // Convert empty strings to NULL
    foreach ($data as $key => $value) {
        if ($value === '' || $value === null) {
            $data[$key] = null;
        }
    }

    // Build query
    $columns = implode(", ", array_keys($data));
    $placeholders = implode(", ", array_fill(0, php8_count($data), "?"));
    $values = array_values($data);

    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    // Bind parameters (PHP 5.4 compatible)
    $types = str_repeat("s", php8_count($values)); 
    $params = array_merge(array($types), $values);

    // mysqli bind_param needs references in PHP 5.4
    $tmp = array();
    foreach ($params as $key => $value) {
        $tmp[$key] = &$params[$key];
    }

    call_user_func_array(array($stmt, "bind_param"), $tmp);

    // Execute
    if ($stmt->execute()) {
        $insertId = $stmt->insert_id;
        $stmt->close();
        return $insertId;
    } else {
        die("Execution failed: " . $stmt->error);
    }
}
	//=================GENERAL FUNCTION FOR INSERT DATA END============================//



function formatDateByCompany($date)
{
    global $conn;

    if (empty($date) || $date == '0000-00-00') {
        return NULL;
    }

    if (!isset($_SESSION['company_id'])) {
        return $date;
    }

    static $cachedFormat = null; // Cache

    // Fetch date format ONLY once per page load
    if ($cachedFormat === null) {
        $company_id = $_SESSION['company_id'];
        $query = "SELECT date_format FROM company_info WHERE company_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $stmt->bind_result($date_format);
        $stmt->fetch();
        $stmt->close();

        $cachedFormat = $date_format ?: false; // Store even if empty
    }

    // If format exists, apply it
    if ($cachedFormat) {
        return date($cachedFormat, strtotime($date));
    }

    return $date;
}


/***************************************
 * BEGIN function for user activity logs
 ***************************************/
/***************************************
 *  Global Mailer Templates
 ***************************************/
global $a_temp_message, $a_temp_message1;
//============== Brog Direct Company Notification================
$a_temp_message = '<style> .tr td {  border-top: 1px solid #ddd; }</style><div style="margin:0;padding:0;background:#e6e7e8">
<table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#e6e7e8">
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="720" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:720px!important" bgcolor="#e6e7e8">
        <tbody>
            <tr>
              <td align="center">
                  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                     <tbody>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-top-left-radius:10px;border-top-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                
                                <td width="60" align="left" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#414042;line-height:20px;padding-top:10px;padding-bottom:10px; padding-left: 20px"><img src="https://borgerp.com/assets/admin/uploads/BORG-removebg-preview.png" alt="" width="186" style="display:block"><span><b>Easing Business...</b></span></td>
                                <td width="60">&nbsp;</td>
                                <td width="60">&nbsp;</td>
                              </tr>
                              <tr>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                                <td width="600" bgcolor="#217ba5" align="left" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:22px;color:#ffffff;line-height:24px;padding-top:15px;padding-bottom:15px"><strong>  Borg Suite Notifications </strong></td>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="left" valign="top" style="color:#333333;font-size: 16px;line-height:20px;padding-top:0px;padding-bottom:25px;padding-top:15px">
                                     #mail_data 
        </td>
                                <td width="60">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-bottom-left-radius:10px;background: #21988d;border-bottom-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="left" valign="top" style="color:#444140;line-height:20px;padding-top:0px;padding-bottom:15px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
          <tbody><tr>
                                            <td valign="top" style="color:#fff; line-height:20px;padding-top:0px">
                                                <br>
                                            <strong style="line-height:24px">Borg Software Suite</strong><br>
                                               Visit Borg Knowledge Base  &nbsp;&nbsp;&nbsp;<a href="http://kb.borgerp.com/" target="_blank">Click here</a> <br><a href="mailto:servicedesk@borgerp.com" style="color:#fff; text-decoration: none;" target="_blank"><strong>Mail to Support</strong></a></td>
                                            <td valign="top" align="right">
                                              <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                  <tbody><tr>
                                                      <td valign="top" align="right" height="60"><a href="https://borgerp.com/" style="line-height:20px;padding-top:0px;color:#fff" target="_blank" data-saferedirecturl="https://borgerp.com/"><br><strong>Visit our website</strong></a></td>
                                                    </tr>
                                                    <tr>
                                                      <td valign="bottom" align="right"><a href="https://borgerp.com/support.html" style="line-height:20px;padding-top:0px;color:#ffffff;background:#0095d6;padding-left:10px;padding-right:10px;padding-top:7px;padding-bottom:7px;border-radius:10px;text-decoration:none!important" target="_blank"><strong>Open Support Ticket</strong></a></td>
                                                    </tr>
                                                </tbody></table>
                                            </td>
                                        
                                        </tr>
                                    </tbody></table>
                                </td>
                                <td width="60">&nbsp;</td>
                              </tr>
                              </tbody>
                          </table></td>
                      </tr>
                    </tbody>
                  </table>
                </td>
            </tr>
          </tbody>
        </table></td>
    </tr>
    <tr>
      <td><p style="    text-align: center;
    margin-top: 22px;
    font-size: 18px;
    margin-bottom: 27px;
    font-family: monospace;">
      Support Email Id: servicedesk@borgerp.com<br>
Helpline:         +91 850 600 9898<br>
Borg Suite -   Enterprise Integrated Business Application For SMEs<br>
      </p></td>
    </tr>
    <tr>
    <td>
    <table width="720" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:720px!important" bgcolor="#e6e7e8">
     <tr>
      <td><p style="text-align: justify; 
    font-size: 12px;
    margin-bottom: 27px;
    color: #807f7f; ">
      DISCLAIMER:<br>
This e-mail message may contain confidential, proprietary or legally privileged information. 
It should not be used by anyone who is not the original intended recipient.
If you have erroneously received this message, please delete it immediately and notify the sender. 
The recipient acknowledges that "Borg Software Suite"
is unable to exercise control or ensure or guarantee the integrity of/over the contents of the information contained in e-mail transmissions and further acknowledges that any views expressed in this message are those of the individual sender and no binding nature of the message shall be implied or assumed unless the sender does so expressly with due authority of "Borg Software Suite." Before opening any attachments please check them for viruses and defects. Please be aware that the entire content of this e-mail and replies to it may be monitored by the sender company for quality assurance, policy compliance and/or security purposes.<br>
      </p></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    </table>
    </td>
    </tr>
    
    
  </tbody>
</table>
</div>
';
//================Brog Customer's customer notification==============
$a_temp_message1 = '<div style="margin:0;padding:0;background:#e6e7e8">
<table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#e6e7e8">
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="720" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:720px!important" bgcolor="#e6e7e8">
        <tbody>
            <tr>
              <td align="center">
                  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                     <tbody>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-top-left-radius:10px;border-top-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="right" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#414042;line-height:20px;padding-top:10px;padding-bottom:10px"><span><b>#Company_name</b></span></td>
                                <td width="60">&nbsp;</td>
                              </tr>
                              <tr>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                                <td width="600" bgcolor="#217ba5" align="left" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:22px;color:#ffffff;line-height:24px;padding-top:15px;padding-bottom:15px"><strong> #Company_name Notifications </strong></td>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="left" valign="top" style="color:#333333;font-size: 16px;line-height:20px;padding-top:0px;padding-bottom:25px;padding-top:15px">
                                     #mail_data 
        </td>
                                <td width="60">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-bottom-left-radius:10px;background: #21988d;border-bottom-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td  colspan="3">&nbsp;</td> 
                              </tr>
                              </tbody>
                          </table></td>
                      </tr>
                    </tbody>
                  </table>
                </td>
            </tr>
          </tbody>
        </table></td>
    </tr>

    <tr>
    <td>
    <table width="720" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:720px!important" bgcolor="#e6e7e8">
     <tr>
      <td><p style="text-align: justify; 
    font-size: 12px;
    margin-bottom: 27px;
    color: #807f7f; ">
    <br><br>
               Disclaimer -This e-mail message may contain confidential, proprietary or legally privileged information. 
It should not be used by anyone who is not the original intended recipient. <br>
If you have erroneously received this message, please delete it immediately and notify the sender. 
The recipient acknowledges that Muds Management Private Ltd.<br>
is unable to exercise control or ensure or guarantee the integrity of/over the contents of the information contained in e-mail transmissions and further acknowledges that any views expressed in this message are those of the individual sender and no binding nature of the message shall be implied or assumed unless the sender does so expressly with due authority of "Muds Management Private Ltd." Before opening any attachments please check them for viruses and defects. Please be aware that the entire content of this e-mail and replies to it may be monitored by the sender company for quality assurance, policy compliance and/or security purposes
      </p></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
</div>
';
 
?>
