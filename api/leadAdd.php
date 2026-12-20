<?php 

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL); 

/********************************
* Start function for sending sms
********************************/
function sendsms_api($number,$msg){
    global $sms_api;
    $api=$sms_api;//set your api here
    //echo $api."<br>";
    //$domain="smsby2.in";//set your domain here
    global $userid;
    $username=$userid;//set your username here
    //echo $username."<br>";
    global $pswd;
    $password=$pswd;//set your password here
    //echo $password."<br>";
    //$route="T";//set your route here
    global $senderid;
    $sender=$senderid;//set your sender id here
    //echo $sender."<br>";

    $number = urlencode($number);
    //echo $number."<br>";
    $msg = urlencode($msg);
    //echo $msg."<br>";

    $api = str_replace("[@username]",$username,$api);
    //echo $api."<br>";
    $api = str_replace("[@password]",$password,$api);
    //echo $api."<br>";
    $api = str_replace("[@sender]",$sender,$api);
    //echo $api."<br>";
    $api = str_replace("[@number]",$number,$api);
    //echo $api."<br>";
    $api = str_replace("[@msg]",$msg,$api);
    $url=$api;
    $aa=file_get_contents($url);
}
/********************************
* Stop function for sending sms
********************************/

require_once('../config.php');
 // Connects to your Database 
 
$userid=$_REQUEST['userid'];
$apikey=$_REQUEST['apikey'];
$mobile=$_REQUEST['mobile'];
$mobile1=$_REQUEST['mobile'];

$countryCode = '';

// preg_match('/^\+(\d+)/', $mobile, $matches);

// if (isset($matches[1])) {
	// $countryCode = '+'.$matches[1];
// } else {
	// $countryCode = '';
// }


$mobile_10 = substr($mobile, -10);
$lead_source=(isset($_REQUEST['lead_source']))?$_REQUEST['lead_source']:"";

$date = date('Y-m-d');
$dateTime = date('Y-m-d h:i:s');
$utm_source=(isset($_REQUEST['utm_source']))?$_REQUEST['utm_source']:"";
$utm_medium=(isset($_REQUEST['utm_medium']))?$_REQUEST['utm_medium']:"";
$utm_campaign=(isset($_REQUEST['utm_campaign']))?$_REQUEST['utm_campaign']:"";

$campaign_id=(isset($_REQUEST['campaign_id']))?$_REQUEST['campaign_id']:"";
$campaign_name=(isset($_REQUEST['campaign_name']))?$_REQUEST['campaign_name']:"";
$facebook_lead_id=(isset($_REQUEST['facebook_lead_id']))?$_REQUEST['facebook_lead_id']:"";

$form_name=(isset($_REQUEST['form_name']))?$_REQUEST['form_name']:"";
$form_id=(isset($_REQUEST['form_id']))?$_REQUEST['form_id']:"";
$adset_name=(isset($_REQUEST['adset_name']))?$_REQUEST['adset_name']:"";

$ad_id=(isset($_REQUEST['ad_id']))?$_REQUEST['ad_id']:"";
$adgroup_id=(isset($_REQUEST['adgroup_id']))?$_REQUEST['adgroup_id']:"";
$page_id=(isset($_REQUEST['page_id']))?$_REQUEST['page_id']:"";

$status = (isset($_REQUEST['lead_status'])) ? $_REQUEST['lead_status'] : "New Lead";
 // $status = 'New Lead';


	   
	   // $facebook_field_mapping = "select * from facebook_field_mapping where company='".$_REQUEST['company_name']."'";
	   // $row_fb = mysqli_query($db,$facebook_field_mapping);
	   // while($rowre_fb = mysqli_fetch_assoc($row_fb)){
		  // $fb_field_name =  $rowre_fb['fb_field_name'];
		  // $custom_field_name =  $rowre_fb['custom_field_name'];
	   // }
	   
	  








// ==== INSERT LEAD With Product & Services --======
$product=$_REQUEST['product'];
$product_s=$_REQUEST['product_s'];
$product_s_final = "";
$product_final = "";


$check_lead_pre = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
//Gives error if user dosen't exist
$check2_lead_pre = mysql_num_rows($check_lead_pre);
if ($check2_lead_pre == 0) {
    echo "Invalid Authentication!!";
} else{

  $info_lead_pre = mysql_fetch_assoc( $check_lead_pre );
  


//======================Insert All lead data into lead_info_pre table====================//
$fields = array(
    'country_code',
    'lead_company',
    'person_name',
    'lead_adder',
    'assign_to',
    'contact',
    'email',
    'date',
    'last_update',
    'source',
    'status',
    'state',
    'city',
    'address',
    'remark',
    'company',
    'product_s',
    'product',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'campaign_id',
    'campaign_name',
    'facebook_lead_id'
);

$valuesArr = array(
    "'$countryCode'",
    "'" . mysql_real_escape_string($_REQUEST['company_name']) . "'",
    "'" . mysql_real_escape_string($_REQUEST['person_name']) . "'",
    "'".$info_lead_pre['name']."'",
    "''",
    "'" . mysql_real_escape_string($mobile) . "'",
    "'" . mysql_real_escape_string($_REQUEST['email']) . "'",
    "'" . mysql_real_escape_string($date) . "'",
    "'" . mysql_real_escape_string($dateTime) . "'",
    "'" . mysql_real_escape_string($lead_source) . "'",
    "'" . mysql_real_escape_string($status) . "'",
    "'" . mysql_real_escape_string($_REQUEST['state']) . "'",
    "'" . mysql_real_escape_string($city) . "'",
    "'" . mysql_real_escape_string($_REQUEST['address']) . "'",
    "'" . mysql_real_escape_string($_REQUEST['remark']) . "'",
    "'" . mysql_real_escape_string($_REQUEST['company_name']) . "'",
    "'" . mysql_real_escape_string($product_s) . "'",
    "'" . mysql_real_escape_string($product) . "'",
    "'" . mysql_real_escape_string($utm_source) . "'",
    "'" . mysql_real_escape_string($utm_medium) . "'",
    "'" . mysql_real_escape_string($utm_campaign) . "'",
    "'" . mysql_real_escape_string($campaign_id) . "'",
    "'" . mysql_real_escape_string($campaign_name) . "'",
    "'" . mysql_real_escape_string($facebook_lead_id) . "'"
);

 $query_lead_info_pre = "INSERT INTO lead_info_pre (" . implode(',', $fields) . "$columns)
           VALUES (" . implode(',', $valuesArr) . "$values)";
$result_pre = mysql_query($query_lead_info_pre, $db) or die(mysql_error($db));
//======================Insert All lead data into lead_info_pre table====================//

}

if(!empty($product_s)){
    $sql2 = "select * from pr_category where company='".$_REQUEST['company_name']."' AND name = '".mysql_real_escape_string($product_s)."'";
    $checkProductS = mysql_query($sql2)or die(mysql_error());
    //Gives error if user dosen't exist
    $checkProductS1 = mysql_num_rows($checkProductS);
    if ($checkProductS1 == 0) {
        print'<script>alert ("Invalid Category Name!!");</script>';  
		print'<script>window.location="'.$_REQUEST['succ_url'].'"</script>';
        die();
    } else {
        $product_s_final = $product_s;
    }
}

if(!empty($product)){
    $sql5 = "select * from services WHERE category = '".$product_s_final."' AND company='".$_REQUEST['company_name']."' AND service = '".mysql_real_escape_string($product)."'";
    $checkProduct = mysql_query($sql5)or die(mysql_error());
    $checkProduct1 = mysql_num_rows($checkProduct);

    
    $sql6 = "select * from products WHERE category = '".$product_s_final."' AND company='".$_REQUEST['company_name']."' AND product = '".mysql_real_escape_string($product)."'";
    $checkProduct3 = mysql_query($sql6)or die(mysql_error());
    $checkProduct31 = mysql_num_rows($checkProduct3);

    if ($checkProduct1 == 0 && $checkProduct31 == 0) {
        print'<script>alert ("Invalid Product Name!!");</script>';  
		print'<script>window.location="'.$_REQUEST['succ_url'].'"</script>';
        die();
    } else {
        $product_final = $product;
    }
}
// ==== INSERT LEAD With Product & Services #END --======

$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
//Gives error if user dosen't exist
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo "Invalid Authentication!!";
} else{



   while($info = mysql_fetch_array( $check )){
	   
	   
	   
	   
	     $facebook_field_mapping = "
    SELECT * 
    FROM facebook_field_mapping 
    WHERE company_id='".$info['company_id']."'
";

$row_fb = mysqli_query($conn, $facebook_field_mapping);

$insert_data = array();

while($rowre_fb = mysqli_fetch_assoc($row_fb))
{
	//print_r($rowre_fb); 
    $fb_field_name     = $rowre_fb['fb_field_name'];
    $custom_field_name = $rowre_fb['custom_field_name'];

    if(isset($_REQUEST[$fb_field_name]))
    {
        $insert_data[$custom_field_name] = mysqli_real_escape_string(
            $conn,
            $_REQUEST[$fb_field_name]
        );
    }
}

$columns = "";
$values  = "";

if(!empty($insert_data))
{
    $columns = "," . implode(",", array_keys($insert_data));
    $values  = ",'" . implode("','", array_values($insert_data)) . "'";
}
	   
	  
        $assign_name='';
        $source = $_REQUEST['lead_source']; 
		$today = date('Y-m-d');

        // $qry_maxid = "
						// SELECT 
							// a.Balance,
							// a.id,
							// a.emp_name,
							// att.id AS attendance_id,
							// att.date AS attendance_date
						// FROM assign_lead_autoo a
						// INNER JOIN attendance att 
							// ON att.empid = a.emp_name
							// AND att.date = '$today'
							// AND att.company_id = '527'
						// WHERE 
							// a.product = '$product'
							// AND a.Source = '$source'
							// AND a.company_id = '".$info['company_id']."'
							// AND a.Balance != 0
						// ORDER BY a.last_assigned ASC
						// LIMIT 1
					// "; 
			
			// $assign_name = '';
			$emp_sno = 0;
			$lead_bal = 0;
			$rem_bal = 0;
			$current_time = date('H:i');

			if ($current_time >= '10:30' && $current_time <= '18:30') {
				
				$qry_maxid = "
						SELECT 
							a.Balance,
							a.id,
							a.emp_name
						FROM assign_lead_autoo a
						WHERE 
							a.product = '".mysql_real_escape_string($product)."'
							AND a.Source = '".mysql_real_escape_string($source)."'
							AND a.company_id = '".$info['company_id']."'
							AND a.Balance != 0
							AND EXISTS (
								SELECT 1
								FROM attendance att
								WHERE att.empid = a.emp_userid
								  AND att.date = '$today'
								  AND att.company_id = '".$info['company_id']."'
							)
						ORDER BY a.last_assigned ASC
						LIMIT 1
					";
				
				$rs_maxid = mysql_query($qry_maxid, $db) or die(mysql_error($db));
				$num_2 =  mysql_num_rows($rs_maxid);
				
				if ($num_2 > 0) {
					$row_maxid=mysql_fetch_array($rs_maxid);
					$assign_name = $row_maxid['emp_name'];
					$lead_bal = $row_maxid['Balance'];
					$emp_sno = $row_maxid['id'];
					$rem_bal = $lead_bal-1;
				} 
			}

		  
				   //new code for set by default assign name on 26 dec 2024
			if(empty($assign_name) or $assign_name=='0'){
				$assign_name='MUDSEX003';
			}

			
        // Check Duplicate Values --
        $qrytransv="select * from sales_setup where company_id='".$info['company_id']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv); 

        $phone_no_duplicate = $rowre['phone_no_duplicate'];
        $company_duplicate = $rowre['company_duplicate'];
        $email_duplicate = $rowre['email_duplicate'];
		
		// 🔒 Lock the lead_info table
		mysql_query("LOCK TABLES lead_info WRITE", $db);
		
		
        if($email_duplicate == '2'){
            $numEmail=0;
        } else {
            $qrytrans="select sno from lead_info where email='".$_REQUEST['email']."' and company='".$info['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $numEmail=  mysql_num_rows($rstrans);
        }

		if($mobile_10 != ''){
			if($phone_no_duplicate == '2'){
				$numPhone=0;
			} else {
				$qrytrans="select sno from lead_info where contact LIKE '%".$mobile_10."%' and company='".$info['company']."'";
				$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
				$numPhone=  mysql_num_rows($rstrans);
			}
		}else{
			$numPhone=0;
		}

        if($company_duplicate == '2'){
            $numCompany=0;
        } else {
            $qrytrans="select sno from lead_info where lead_company='".$_REQUEST['company_name']."' and company='".$info['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
            $numCompany=  mysql_num_rows($rstrans);
        }


            
        if ($numCompany==0 && $numPhone == 0 && $numEmail == 0){
        // if (1==1){

 // echo "ss";
 //        die;
			$city = (isset($_REQUEST['city']) ? $_REQUEST['city'] : '');
            $query1="insert into lead_info (country_code,lead_company,person_name,lead_adder,assign_to,contact,email,date,last_update,source,status,state,city,address,remark,company,product_s,product, utm_source, utm_medium, utm_campaign,campaign_id,campaign_name,facebook_lead_id,ad_id,adgroup_id,page_id,form_name,form_id,adset_name,assign_date $columns) 
                values ('$countryCode','".mysql_real_escape_string($_REQUEST['company_name'])."','".mysql_real_escape_string($_REQUEST['person_name'])."','".mysql_real_escape_string($info['name'])."','".$assign_name."','".mysql_real_escape_string($mobile)."' ,'".mysql_real_escape_string($_REQUEST['email'])."','".mysql_real_escape_string($date)."','".mysql_real_escape_string($dateTime)."','".mysql_real_escape_string($lead_source)."','$status','".mysql_real_escape_string($_REQUEST['state'])."','".mysql_real_escape_string($city)."','".mysql_real_escape_string($_REQUEST['address'])."','".mysql_real_escape_string($_REQUEST['remark'])."','".$info['company']."', '".$product_s_final."', '".$product_final."', '".mysql_real_escape_string($utm_source)."', '".mysql_real_escape_string($utm_medium)."', '".mysql_real_escape_string($utm_campaign)."','".mysql_real_escape_string($campaign_id)."','".mysql_real_escape_string($campaign_name)."','".mysql_real_escape_string($facebook_lead_id)."','".mysql_real_escape_string($ad_id)."','".mysql_real_escape_string($adgroup_id)."','".mysql_real_escape_string($page_id)."','".mysql_real_escape_string($form_name)."','".mysql_real_escape_string($form_id)."','".mysql_real_escape_string($adset_name)."',NOW() $values)";
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			$lead_inserted = $rstrans;
            
			
			
			//push alert one time campaign										
			$qry_sel_email = "select * from mudsborg_ps_alert.`email_key_ps` where company = 'Muds Management Private Limited' limit 1";
				 $rs_email_key = mysqli_query($conn,$qry_sel_email);
				 $rowre_email_key = mysqli_fetch_assoc($rs_email_key);
				 
				 //email campaigns
				 
				
				 $company_id = '527';
				 
				 $category = mysqli_real_escape_string($conn,$product_s_final);
				 $product = mysqli_real_escape_string($conn,$product_final);

 $qry_sel_campaigns_email = "SELECT * FROM tbl_email_campaigns WHERE company_id='$company_id' AND lead_status='$status' AND category='$category' AND FIND_IN_SET('$product', product) and campaign_type='One Time'";
$rs_campaigns_email = mysqli_query($conn, $qry_sel_campaigns_email);

if(mysqli_num_rows($rs_campaigns_email) > 0){
    $row_cam = mysqli_fetch_assoc($rs_campaigns_email);

    $qry_fetc_temp_email = "SELECT * FROM alerts_email_template WHERE sno='" . mysqli_real_escape_string($conn, $row_cam['temp_id']) . "'";
    $rs_temp_email = mysqli_query($conn, $qry_fetc_temp_email);
    $row_temp_email = mysqli_fetch_assoc($rs_temp_email);

    $check_1 = mysqli_query($conn, "SELECT push_email FROM user WHERE company = 'Muds Management Private Limited' AND level='admin' LIMIT 1") or die(mysqli_error($conn));
    $info_1 = mysqli_fetch_array($check_1);

    if ($info_1['push_email'] == 'Yes') {
		
        $message = $row_temp_email['text'];
        $message = str_replace('#lead_name', $_POST['person_name'], $message);
        $message = str_replace('#product_category', $_POST['product_s'], $message);
        $message = str_replace('#product_service', $_POST['product'], $message);
        $message = str_replace('#lead_source', $_POST['source'], $message);
        $message = str_replace('#lead_status', $_POST['status'], $message);
		
		 $final_message= $message; 



      


 leadofy_bulk_mail_api_camp(
   $rowre_email_key['email_key'], 
  $row_temp_email['subject'], 
	$_REQUEST['email'],   
	'1', 
    nl2br($final_message),       
    '#', 
    'Muds', 
    'customercare@muds.co.in',
	'',
	'',
$company_id,
$row_cam['id']
);


		
		
		
    }
}



            //--- Start code for sending SMS 
            if($info['lead_sms_alert'] == 'Yes'){
                if($info['lead_sms'] == 'Activate'){
                    $qry_sms = "select * from user_lead where company='".$info['company']."'";
                    $rs_sms = mysql_query($qry_sms);
                    $row_sms = mysql_fetch_array($rs_sms);
                    $sms_customer = $row_sms['lead_sms_data'];
                    //$sms_company = $row_sms['sms_company'];
                    $mobile = $_REQUEST['mobile'];	
                    $sms_api = $row_sms['lead_sms_api'];
                    $mobile_company = $row_sms['lead_sms_mobile'];
                    $senderid = $row_sms['lead_sms_sender_id'];
                    $userid = $row_sms['lead_sms_user_id'];
                    $pswd = $row_sms['lead_sms_password']; 
                    
                    if($row_sms['api_sms_alert']=='1'){
                        if(($sms_api!='') && ($senderid!='') && ($pswd!='') && ($userid!='')){
                            if($mobile){
                                sendsms_api($mobile,$sms_customer);
                            }
                            if($mobile_company){
                                $sms_company="API lead Reported- Name:".$_REQUEST['person_name'].", Mobile:".$mobile." Plz do follow up";
                                sendsms_api($mobile_company,$sms_company);  
                            }
                        }
                    }
                    if($row_sms['api_email_alert']=='1'){
                        $e_mail=$_REQUEST['email'];
                        
                        $comp_mails = $row_sms['lead_add_email_id']; 
                        $subject = $row_sms['lead_add_email_sub'];
                        $message1 = $row_sms['lead_add_email']; 
                        $from_name=$row_sms['company']; 
                        $message = str_replace("#mail_data", $message1, $a_temp_message1); 
                        $message = str_replace("#Company_name", $from_name, $message); 
                        leadofy_mail_api("YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=", $subject, $e_mail, "1", $message, "#", $from_name, $comp_mails);
                    }
        

                }
            } 
        }else{
			
			// if($lead_source == 'Facebook') {
				$email = mysql_real_escape_string($_REQUEST['email'], $db);
				$qrytrans = "SELECT sno, status FROM lead_info WHERE (contact LIKE '%".$mobile_10."%' OR email='".$email."') AND company='".$info['company']."'";
				$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
				$lead = mysql_fetch_assoc($rstrans);
				
				if ($lead) {
					$status = $lead['status'];
					if ($status != 'Converted' && $status != 'Agreement Prepared' && $status != 'Payment Received' && $status != 'New Lead' && $status != 'In Discussion' && $status != 'Follow Up' && $status != 'Repeat New Lead' && $status != 'Potential' && $status != 'Process Started' && $status != 'Duplicate Lead') {
						$qry_lead_update = "UPDATE lead_info SET status = 'Repeat New Lead', last_update='".date('Y-m-d H:i:s')."', date = '".date('Y-m-d')."' WHERE sno ='".$lead['sno']."'";
						$rstrans = mysql_query($qry_lead_update, $db) or die(mysql_error($db));
					}
				}
			// }

			
		}
        //--- Stop code for sending SMS
		
		// 🔓 Unlock the table
		mysql_query("UNLOCK TABLES", $db);
		
		if($emp_sno && $lead_inserted){
		   $query_6 = "
				UPDATE assign_lead_autoo 
				SET 
					Balance = '".$rem_bal."',
					last_assigned = NOW()
				WHERE id = '".$emp_sno."'
			";
			$rstrans6 = mysql_query($query_6, $db) or die (mysql_error($db));  
		}

        if(!empty($_REQUEST['succ_url'])){
        ?>
            <script type="text/javascript">
                window.location.assign("<?=$_REQUEST['succ_url'];?>");
            </script>
        <?php
        }
 
 }
  }


 ?>