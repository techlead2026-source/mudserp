<?php 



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


// $mobile = substr($mobile, -10);
$lead_source=(isset($_REQUEST['lead_source']))?$_REQUEST['lead_source']:"";

$date = date('Y-m-d');
$dateTime = date('Y-m-d h:i:s');
$utm_source=(isset($_REQUEST['utm_source']))?$_REQUEST['utm_source']:"";
$utm_medium=(isset($_REQUEST['utm_medium']))?$_REQUEST['utm_medium']:"";
$utm_campaign=(isset($_REQUEST['utm_campaign']))?$_REQUEST['utm_campaign']:"";


// ==== INSERT LEAD With Product & Services --======
$product=$_REQUEST['product'];
$product_s=$_REQUEST['product_s'];
$product_s_final = "";
$product_final = "";
if(!empty($product_s)){
    $sql2 = "select * from pr_category where company='".$_REQUEST['company_name']."' AND name = '".mysql_real_escape_string($product_s)."'";
    $checkProductS = mysql_query($sql2)or die(mysql_error());
    //Gives error if user dosen't exist
    $checkProductS1 = mysql_num_rows($checkProductS);
    if ($checkProductS1 == 0) {
        print'<script>alert ("Invalid Category Name!!");</script>';  
		print'<script>window.location="'.$_GET['succ_url'].'"</script>';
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
		print'<script>window.location="'.$_GET['succ_url'].'"</script>';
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
        $assign_name='';
        $source =$_REQUEST['lead_source'];

        $qry_maxid="select Balance, id,emp_name from assign_lead_autoo  where product = '".$product."' AND Source='".$_REQUEST['lead_source']."'  and source='".$_REQUEST['lead_source']."' and company_id= '".$info['company_id']."' and asign_status = '0' and Balance != 0  order by id desc limit 1";
        $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
        $num_2=  mysql_num_rows($rs_maxid);
        if ($num_2==0) {
             $query_6="update assign_lead_autoo set asign_status='0' where product = '".$product."' AND source='".$_REQUEST['lead_source']."' ";
                $rstrans = mysql_query($query_6, $db) or die (mysql_error($db));
                $qry_maxid="select Balance, id,emp_name from assign_lead_autoo where Balance=(SELECT max(Balance) FROM assign_lead_autoo where product = '".$product."' AND Source='".$_REQUEST['lead_source']."' ) and product = '".$product."' AND source='".$_REQUEST['lead_source']."' and company_id= '".$info['company_id']."' and asign_status = '0' order by id desc limit 1";
        $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
        $num_2=  mysql_num_rows($rs_maxid);
         } 

        if($num_2){
            $row_maxid=mysql_fetch_array($rs_maxid);
            $assign_name=(isset($_REQUEST['auto_assign_distributor']) && $_REQUEST['auto_assign_distributor']==true && $_REQUEST['auto_assign_distributor']=="true")?$row_maxid['name']:mysql_real_escape_string($row_maxid['emp_name']);
            $lead_bal=$row_maxid['Balance'];
            $emp_sno=$row_maxid['id'];
            $rem_bal =$lead_bal-1;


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

        if($email_duplicate == '2'){
            $numEmail=0;
        } else {
            $qrytrans="select sno from lead_info where email='".$_REQUEST['email']."' and company='".$info['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $numEmail=  mysql_num_rows($rstrans);
        }

        if($phone_no_duplicate == '2'){
            $numPhone=0;
        } else {
            echo $qrytrans="select sno from lead_info where contact='".$mobile."' and company='".$info['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $numPhone=  mysql_num_rows($rstrans);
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
            $query1="insert into lead_info (country_code,lead_company,person_name,lead_adder,assign_to,contact,email,date,last_update,source,status,state,city,address,remark,company,product_s,product, utm_source, utm_medium, utm_campaign) 
                values ('$countryCode','".mysql_real_escape_string($_REQUEST['company_name'])."','".mysql_real_escape_string($_REQUEST['person_name'])."','".mysql_real_escape_string($info['name'])."','".$assign_name."','".mysql_real_escape_string($mobile)."' ,'".mysql_real_escape_string($_REQUEST['email'])."','".mysql_real_escape_string($date)."','".mysql_real_escape_string($dateTime)."','".mysql_real_escape_string($lead_source)."','New Lead','".mysql_real_escape_string($_REQUEST['state'])."','".mysql_real_escape_string($_REQUEST['city'])."','".mysql_real_escape_string($_REQUEST['address'])."','".mysql_real_escape_string($_REQUEST['remark'])."','".$info['company']."', '".$product_s_final."', '".$product_final."', '".mysql_real_escape_string($utm_source)."', '".mysql_real_escape_string($utm_medium)."', '".mysql_real_escape_string($utm_campaign)."')";
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            if($emp_sno){
               $query_6="update assign_lead_autoo set Balance='".$rem_bal."',asign_status=1 where id='".$emp_sno."' ";
                $rstrans = mysql_query($query_6, $db) or die (mysql_error($db));  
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
			// if($lead_source == 'Facebook'){
			 $qrytrans = "select sno from lead_info where (contact='".$mobile."' or email='".$_REQUEST['email']."') and company='".$info['company']."'"; 
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $lead =  mysql_fetch_assoc($rstrans);
			if($lead){
				 $qry_lead_update ="update lead_info set status = 'Repeat New Lead', last_update='".date('Y-m-d H:i:s')."' where sno ='".$lead['sno']."' ";
                $rstrans = mysql_query($qry_lead_update, $db) or die (mysql_error($db));
			}
			// } 
			
		}
        //--- Stop code for sending SMS


        if(!empty($_GET['succ_url'])){
        ?>
            <script type="text/javascript">
                window.location.assign("<?=$_GET['succ_url'];?>");
            </script>
        <?php
        }
 
 }
  }


 ?>