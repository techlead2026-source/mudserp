<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
//$USER = 'birkhera';
//$PASS = 'Kp_G00d@210502';
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('mudsborg', $db) or die (mysql_error($db));

$servername = "localhost";
//$username = 'birkhera';
//$password = 'Kp_G00d@210502';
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
// $page_url_live = $c_base_url_live . "admin";
define("SITE_URL", siteURL_live());

/***************************************
 * BEGIN function for user activity logs
 ***************************************/
function visited($ip, $action, $page, $redirect)

{
global $db;
        $query = "INSERT INTO mudsborg_activities.`user_activity`(`ip_address`,`user_id`,`company_id`,`action_performed`,`page_visited`,`redirect_from`) VALUES ('".$ip."', '".$_SESSION['user_id']."', '".$_SESSION['company_id']."', '".$action."', '".$page."', '".$redirect."')";
//echo $query;
        mysql_query($query, $db) or die (mysql_error($db));

}

/***************************************
 * BEGIN function for user activity logs
 ***************************************/
/***************************************
 * BEGIN function for user Email API for  Send Mail 
 ***************************************/

function send_mail($message,$subject,$e_mail,$comp_mails)
{
    if($comp_mails=='') { $comp_mails = "noreply@goodpickborg.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
//    echo "<script>alert('testt);</script>";
}
function send_mail22($message,$subject,$e_mail,$comp_mails,$attachment)
{
    if($comp_mails=='') { $comp_mails = "noreply@goodpickborg.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index_1.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'attachment' => $attachment,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
//    echo "<script>alert('testt);</script>";
}

function leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email, $reply_name="", $reply_email){
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
  curl_setopt($ch, CURLOPT_HEADER, FALSE);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
  curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
  $payload = array(
          'api_key' => $api_key,
          'subject' => $subject,
          'sender_name' => $sender_name,
          'sender_email' => $sender_email,
          'reply_name' => $reply_name,
          'reply_email' => $reply_email,
          'emails' => $emails,
          'type' => $type,
          'template' => $template,
          'url' => $url
  );
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
  $response = curl_exec($ch);
  curl_close($ch);
}


/************Get user data by key **************/
function logged_userdata($key){ 
	 global $conn;
	// return true;
	$querys = "SELECT $key FROM user WHERE sno = '" . $_SESSION['user_sno'] . "'";
	$rs_selects = mysqli_query($conn,$querys) or die(mysqli_error($conn));;

	$row = mysqli_fetch_assoc($rs_selects);
	
	return $row[$key];
}
/************Get user data by key **************/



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

	return $source;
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



function send_mail5($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    if($comp_mails=='') { $comp_mails = "no-reply@borgsoftware.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://borgcrm.in/api/mail.php');
//    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_name' => $comp_name,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
//    echo "<script>alert('testt);</script>";
}

/***************************************
 * BEGIN function for user activity logs
 ***************************************/
/***************************************
 *  Global Mailer Templates
 ***************************************/
global $a_temp_message,$a_temp_message1,$a_temp_message2;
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
                                <td width="60">&nbsp;</td>
                                <td width="600" align="right" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#414042;line-height:20px;padding-top:10px;padding-bottom:10px"><img src="http://goodpickborg.com/wp-content/uploads/2017/10/Borg222.png" alt="" width="186" style="display:block"><span><b>Easing Business...</b></span></td>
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
                                               Visit Borg Knowledge Base  &nbsp;&nbsp;&nbsp;<a href="http://support.borgsoftware.com/" target="_blank">Click here</a> <br><a href="mailto:admin@goodpickmart.com" style="color:#fff; text-decoration: none;" target="_blank"><strong>Mail to Support</strong></a></td>
                                            <td valign="top" align="right">
                                            	<table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                	<tbody><tr>
                                                    	<td valign="top" align="right" height="60"><a href="http://goodpickborg.com/" style="line-height:20px;padding-top:0px;color:#fff" target="_blank" data-saferedirecturl="http://goodpickborg.com/"><br><strong>Visit our website</strong></a></td>
                                                    </tr>
                                                    <tr>
                                                    	<td valign="bottom" align="right"><a href="https://app.goodpickborg.com/support/" style="line-height:20px;padding-top:0px;color:#ffffff;background:#0095d6;padding-left:10px;padding-right:10px;padding-top:7px;padding-bottom:7px;border-radius:10px;text-decoration:none!important" target="_blank"><strong>Open Support Ticket</strong></a></td>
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
      Support Email Id:	admin@goodpickmart.com<br>
Helpline:	        +91-11-43009707<br>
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
      <td><p style="    text-align: center;
    margin-top: 22px;
    font-size: 18px;
    margin-bottom: 27px;
    font-family: monospace;">Efficienncy & Effectiveness  |  Keep Connected <br>  Notification & Alerts | Analytical Report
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
  </tbody>
</table>
</div>
';
//================Brog Customer's customer notification==============
$a_temp_message2 = '<div style="margin:0;padding:0;background:#e6e7e8">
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
      <td><p style="    text-align: center;
    margin-top: 22px;
    font-size: 18px;
    margin-bottom: 27px;
    font-family: monospace;">Efficienncy & Effectiveness  |  Keep Connected <br>  Notification & Alerts | Analytical Report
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
  </tbody>
</table>
</div>
';
?>