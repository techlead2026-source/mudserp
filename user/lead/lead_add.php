<!DOCTYPE html>
<?php
include_once('chklogin.php');

$mailstatus = false;
$smsstatus = false;

if ($val==1)
{
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Add New Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


	function sendsms($number,$msg)
	{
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
		//echo $url.'<br>';
		$aa=file_get_contents($url);
	}

			 
		 
			
	if (isset($_POST['submit']))
	{

		$qrystate="select * from states where sno='".$_POST['state']."'";
		$rsstate = mysql_query($qrystate) or die (mysql_error($db));
		$rowstate = mysql_fetch_assoc($rsstate);



		$qrytypep='select * from products where product="'.$_POST['product'].'" and company="'.$_SESSION['company'].'"';
		//	   $qrytypep="select * from products where product='".$_POST['product']."' and company='".$_SESSION['company']."'";
		$rstypep = mysql_query($qrytypep) or die (mysql_error($db));
		$rowtypep = mysql_num_rows($rstypep);
		$qrytypes='select * from services where service="'.$_POST['product'].'" and company="'.$_SESSION['company'].'"';
		//	  $qrytypes="select * from services where service='".$_POST['product']."' and company='".$_SESSION['company']."'";
		$rstypes = mysql_query($qrytypes) or die (mysql_error($db));
		$rowtypes = mysql_num_rows($rstypes);

		if($rowtypep != 0)
		{
			$type='Product';
		}
		elseif($rowtypes != 0)
		{
			$type='Service';
		}

		$qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
		$rsuser = mysql_query($qryuser) or die (mysql_error($db));
		$rowuser = mysql_fetch_assoc($rsuser);

		// start lead data insert in lead_info	
		//$p_date = date('Y-m-d',strtotime($_POST['p_date']));
		//$s_date = date('Y-m-d',strtotime($_POST['s_date']));
		//	===============
		$p_date = date('Y-m-d',strtotime($_POST['p_date']));
		$s_date = date('Y-m-d',strtotime($_POST['s_date']));
		$closing_date = date('Y-m-d',strtotime($_POST['closing_date']));
		$last_update= date('Y-m-d H:i:s');
		$er='';  $er1='';  

		if($_POST['person_name']){
			$er.="person_name='".mysql_real_escape_string($_POST['person_name'])."',";
		}
		if($rowuser['name']){
			$er.="lead_adder='".mysql_real_escape_string($rowuser['name'])."',";
		}
		if($rowuser['name']){
			$er.="assign_to='".$rowuser['name']."',";
		}
		if($_POST['alert']){
			$er.="greeting_alert='".mysql_real_escape_string($_POST['alert'])."',";
		}
		if($_POST['contact']){
			$er.="contact='".mysql_real_escape_string($_POST['contact'])."',";
		}
		if($_POST['designation']){
			$er.="designation='".mysql_real_escape_string($_POST['designation'])."',";
		}

		if($p_date){
			$er.="date='".mysql_real_escape_string($p_date)."',";
		}
		if($closing_date){
			$er.="closing_date='".mysql_real_escape_string($closing_date)."',";
		}
		if($_POST['product']){
			$er.="product='".mysql_real_escape_string($_POST['product'])."',";
			$er1.="lead_product='".mysql_real_escape_string($_POST['product'])."',";
		}
		if($_POST['product_s']){
			$er.="product_s='".mysql_real_escape_string($_POST['product_s'])."',";
			$er1.="lead_service='".mysql_real_escape_string($_POST['product_s'])."',";
		}
		if($type){
			$er.="product_ss='".mysql_real_escape_string($type)."',";
		}
		if($_POST['source']){
			$er.="source='".mysql_real_escape_string($_POST['source'])."',";
			$er1.="lead_source='".mysql_real_escape_string($_POST['source'])."',";
		}
		if($_POST['status']){
			if($_POST['status']=='Converted'){
				$er.="converted_date='".date('Y-m-d')."',"; 
			}
			$er.="status='".mysql_real_escape_string($_POST['status'])."',";
		}
		if($s_date){
			$er.="next_call='".mysql_real_escape_string($s_date)."',";
		}
		if($rowstate['name']){
			$er.="state='".mysql_real_escape_string($rowstate['name'])."',";
		}
		if($_POST['state_code']){
           $er.="state_code='".mysql_real_escape_string($_POST['state_code'])."',";
          }
		if($_POST['city']){
			$er.="city='".mysql_real_escape_string($_POST['city'])."',";
		}
		if($_POST['address']){
			$er.="address='".mysql_real_escape_string($_POST['address'])."',";
		}
		if($_POST['remark']){
			$er.="remark='".mysql_real_escape_string($_POST['remark'])."',";
		}
		if($_POST['dealsize']){
			$er.="dealsize='".mysql_real_escape_string($_POST['dealsize'])."',";
		}
		if($_POST['col_1']){
			$er.="extra_col1='".mysql_real_escape_string($_POST['col_1'])."',";
			$er1.="lead_col1='".mysql_real_escape_string($_POST['col_1'])."',";
		}
		if($_POST['col_2']){
			$er.="extra_col2='".mysql_real_escape_string($_POST['col_2'])."',";
			$er1.="lead_col2='".mysql_real_escape_string($_POST['col_2'])."',";
		}
		if($_POST['col_3']){
			$er.="extra_col3='".mysql_real_escape_string($_POST['col_3'])."',";
			$er1.="lead_col3='".mysql_real_escape_string($_POST['col_3'])."',";
		}
		if($_POST['col_4']){
			$er.="extra_col4='".mysql_real_escape_string($_POST['col_4'])."',";
			$er1.="lead_col4='".mysql_real_escape_string($_POST['col_4'])."',";
		}
		if($_POST['col_5']){
			$er.="extra_col5='".mysql_real_escape_string($_POST['col_5'])."',";
			$er1.="lead_col5='".mysql_real_escape_string($_POST['col_5'])."',";
		}
		if($_POST['col_6']){
			$er.="extra_col6='".mysql_real_escape_string($_POST['col_6'])."',";
			$er1.="lead_col6='".mysql_real_escape_string($_POST['col_6'])."',";
		}
		if($_POST['col_7']){
			$er.="extra_col7='".mysql_real_escape_string($_POST['col_7'])."',";
			$er1.="lead_col7='".mysql_real_escape_string($_POST['col_7'])."',";
		}
		if($_POST['col_8']){
			$er.="extra_col8='".mysql_real_escape_string($_POST['col_8'])."',";
			$er1.="lead_col8='".mysql_real_escape_string($_POST['col_8'])."',";
		}
		if($_POST['col_9']){
			$er.="extra_col9='".mysql_real_escape_string($_POST['col_9'])."',";
			$er1.="lead_col9='".mysql_real_escape_string($_POST['col_9'])."',";
		}
		if($_POST['col_10']){
			$er.="extra_col10='".mysql_real_escape_string($_POST['col_10'])."',";
			$er1.="lead_col10='".mysql_real_escape_string($_POST['col_10'])."',";
		}
		
		$comp_name = $_REQUEST['lead_company'];
		$mobile = $_REQUEST['contact'];
		$email = $_REQUEST['email'];
		if($mobile){
			 
						   $lasttendigitsmobile = substr(preg_replace('/\D/', '', $mobile), -10);
			$qrytrans="select * from lead_info where contact='".$lasttendigitsmobile."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
			$num=  mysql_num_rows($rstrans);
			if ($num==0)
			{
				//               ==============
				if($email){
					$qrytrans="select * from lead_info where email='".$email."' and company='".$_SESSION['company']."'";
					$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
					$num=  mysql_num_rows($rstrans);
					if ($num==0)
					{
						if($_POST['email']){
							$er.="email='".mysql_real_escape_string($_POST['email'])."',";
						}
					//-------------------------
						if($comp_name){
							$qrytrans="select * from lead_info where lead_company='".$comp_name."' and company='".$_SESSION['company']."'";
							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
							$num=  mysql_num_rows($rstrans);
							if ($num==0)
							{
								
								//push alert one time campaign										
			$qry_sel_email = "select * from mudsborg_ps_alert.`email_key_ps` where company = '".$_SESSION['company']."' limit 1";
				 $rs_email_key = mysqli_query($conn,$qry_sel_email);
				 $rowre_email_key = mysqli_fetch_assoc($rs_email_key);
				 
				 //email campaigns
				 
				 $status = mysqli_real_escape_string($conn,$_POST['status']);
				 $category = mysqli_real_escape_string($conn,$_POST['product_s']);
				 $product = mysqli_real_escape_string($conn,$_POST['product']);
				 $company_id = $_SESSION['company_id'];

 $qry_sel_campaigns_email = "SELECT * FROM tbl_email_campaigns WHERE company_id='$company_id' AND lead_status='$status' AND category='$category' AND FIND_IN_SET('$product', product) and campaign_type='One Time'";
$rs_campaigns_email = mysqli_query($conn, $qry_sel_campaigns_email);

if(mysqli_num_rows($rs_campaigns_email) > 0){
    $row_cam = mysqli_fetch_assoc($rs_campaigns_email);

    $qry_fetc_temp_email = "SELECT * FROM alerts_email_template WHERE sno='" . mysqli_real_escape_string($conn, $row_cam['temp_id']) . "'";
    $rs_temp_email = mysqli_query($conn, $qry_fetc_temp_email);
    $row_temp_email = mysqli_fetch_assoc($rs_temp_email);

    $check_1 = mysqli_query($conn, "SELECT push_email FROM user WHERE company = '".mysqli_real_escape_string($conn,$_SESSION['company'])."' AND level='admin' LIMIT 1") or die(mysqli_error($conn));
    $info_1 = mysqli_fetch_array($check_1);

    if ($info_1['push_email'] == 'Yes') {
		
						$subject = $row_temp_email['subject'];

$subject = str_replace('#lead_name', $_POST['person_name'], $subject);
$subject = str_replace('#product_category', $_POST['product_s'], $subject);
$subject = str_replace('#product_service', $_POST['product'], $subject);
$subject = str_replace('#lead_source', $_POST['source'], $subject);
$subject = str_replace('#lead_status', $_POST['status'], $subject);

        $message = $row_temp_email['text'];
        $message = str_replace('#lead_name', $_POST['person_name'], $message);
        $message = str_replace('#product_category', $_POST['product_s'], $message);
        $message = str_replace('#product_service', $_POST['product'], $message);
        $message = str_replace('#lead_source', $_POST['source'], $message);
        $message = str_replace('#lead_status', $_POST['status'], $message);
		
		 $final_message= $message; 

      
//print_r($final_message); die;

 leadofy_bulk_mail_api_camp(
   $rowre_email_key['email_key'], 
  $subject, 
	$_POST['email'],   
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


//push alert one time end	
								
								
								if($_POST['lead_company']){
									$er.="lead_company='".mysql_real_escape_string($_POST['lead_company'])."',";
								}

								$ddadr="last_update='$last_update', $er" 
								. "company='".$_SESSION['company']."'";
								$query1 = "INSERT INTO `lead_info` SET $ddadr "; 
								$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
								
								if($_POST['status'] == 'New Lead') {
									$mailstatus =   true;
									$smsstatus = true;	
								}
								// start lead data insert in lead_info	

								if($_POST['status']=='Converted')
								{
									$queryck="select * from customer where name= '".mysql_real_escape_string($_POST['lead_company'])."' and company='".$_SESSION['company']."'";
									$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
									$num=  mysql_num_rows($rstrans);
									if ($num==0 && $_POST['lead_company']!='' && $_POST['lead_company']!=' ')
									{	

										$qry_email="select * from customer where email='".$_POST['email']."'";
										$rs_email=mysql_query($qry_email, $db);
										$num_email=mysql_num_rows($rs_email);
										if($num_email==0)
										{
											$ddadr="name='".mysql_real_escape_string($_POST['lead_company'])."',tin='".mysql_real_escape_string($_POST['state_code'])."', $er1" 
											. "userid='".mysql_real_escape_string($_POST['person_name'])."',"
											. "contact='".mysql_real_escape_string($_POST['contact'])."',"
											. "email='".mysql_real_escape_string($_POST['email'])."',"
											. "address='".mysql_real_escape_string($_POST['address'])."',"
											. "source='".mysql_real_escape_string($_POST['source'])."',"
											. "company_id='".$_SESSION['company_id']."',"
											. "company='".$_SESSION['company']."'";
											$query1 = "INSERT INTO `customer` SET $ddadr "; 
											//                                            $query1="insert into customer (name,userid,contact,email,address,source,company,company_id) 
											//                                                    values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."',
											//                                                            '".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
											$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
										}

									}

									$qrytra2="select * from user_lead where company='".$_SESSION['company']."'";
									$rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
									$rst2 = mysql_fetch_array($rstr2);
									$from_name = $_SESSION['company']; 
									if($rst2['welcome_sender_name'])
									{
										$from_name =   $rst2['welcome_sender_name']; 
									} 
									$from_mail = $rst2['wlcm_note_email'];
									//$headers = "From: ".$from_name." <".$from_mail.">\r\n";
									$subject = $rst2['wlcm_note_sub'];
									$message = $rst2['wlcm_note']; 

									$to = $_POST['email'];
									$message2 = str_replace("#mail_data", $message, $a_temp_message1); 
									$message3 = str_replace("#Company_name", $from_name, $message2);   
									send_mail($message3,$subject,$to,$from_mail,$from_name); 
									
									$mailstatus = false;
									$smsstatus = false;

								}                       
								//                                 ----------------
							}
							else{
								print'<script>alert ("Company Name is Already Taken");</script>';  
								print'<script>window.location="lead_add.php"</script>';
								//$json =array('company'=>'FALSE','comp_msg'=>'Company Name is Already Taken');
							} 
						}
						else{
							$ddadr="last_update='$last_update', $er" 
							. "company='".$_SESSION['company']."'";
							$query1 = "INSERT INTO `lead_info` SET $ddadr "; 
							$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
							if($rstrans){
								$mailstatus = true;
								$smsstatus = true;
							}
						}
						//-------------------------
					}
					else{
						print'<script>alert ("Email ID is Already Registered");</script>';  
						print'<script>window.location="lead_add.php"</script>';
						//                        $json =array('email'=>'FALSE','email_msg'=>'Email ID is Already Registered');
						$mailstatus = false;
						$smsstatus = false;
					}
				}else{

					$ddadr="last_update='$last_update', $er" 
					. "company='".$_SESSION['company']."'";
					$query1 = "INSERT INTO `lead_info` SET $ddadr "; 
					$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
					print'<script>alert ("Lead successfully added");</script>';  
					print'<script>window.location="lead.php?p=1"</script>';
					
					if($_POST['status'] == 'New Lead') {
						$mailstatus =   true;
						$smsstatus = true;	
					}
				}
				//               ==============
			}
			else{
				print'<script>alert ("Mobile Number is Already Registered");</script>';  
				print'<script>window.location="lead_add.php"</script>';
				//                $json =array('mob'=>'FALSE','mob_msg'=>'Mobile Number is Already Registered');
			}
		}else{

		print'<script>alert ("Mobile Number is Blank");</script>';  
		print'<script>window.location="lead_add.php"</script>';
		}	
		//	=============== 
		// $query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,greeting_alert,contact,email,date,product,product_s,product_ss,source,status,next_call,state,city,address,remark,dealsize,company) 
		//	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."','".$rowuser['name']."','".$rowuser['name']."','".$_POST['alert']."',
		//		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['product_s'])."','".mysql_real_escape_string($type)."',
		//		'".mysql_real_escape_string($_POST['source'])."' ,'".mysql_real_escape_string($_POST['status'])."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($rowstate['name'])."','".mysql_real_escape_string($_POST['city'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['dealsize'])."','".$_SESSION['company']."')";
		//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
		// end lead data insert in lead_info	

		if($_POST['status']=='Converted')
		{
			$queryck="select * from customer where name= '".mysql_real_escape_string($_POST['lead_company'])."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
			$num=  mysql_num_rows($rstrans);
			//echo $_POST['lead_company']."pks1";
			//echo $_POST['lead_company']."pks";
			if ($num==0 && $_POST['lead_company']!='' && $_POST['lead_company']!=' ')
			{	 

			$qry_email="select * from customer where email='".$_POST['email']."'";
			$rs_email=mysql_query($qry_email, $db);
			$num_email=mysql_num_rows($rs_email);
			if($num_email==0)
			{   
			$ddadr="name='".mysql_real_escape_string($_POST['lead_company'])."', $er1" 
			. "userid='".mysql_real_escape_string($_POST['person_name'])."',"
			. "contact='".mysql_real_escape_string($_POST['contact'])."',"
			. "email='".mysql_real_escape_string($_POST['email'])."',"
			. "address='".mysql_real_escape_string($_POST['address'])."',"
			. "source='".mysql_real_escape_string($_POST['source'])."',"
			. "company_id='".$_SESSION['company_id']."',"
			. "company='".$_SESSION['company']."'";
			$query1 = "INSERT INTO `customer` SET $ddadr "; 
			//    $query1="insert into customer (name,userid,adder,converter,contact,email,address,source,company,company_id) 
			//	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."','".$_SESSION['user_id']."','".$_SESSION['user_id']."',
			//		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
			$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			}
			}
			$qrytra2="select * from user_lead where company='".$_SESSION['company']."'";
			$rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
			$rst2 = mysql_fetch_array($rstr2);
			$from_name = $_SESSION['company'];
			$from_mail = $rst2['wlcm_note_email'];
			// $headers = "From: ".$from_name." <".$from_mail.">\r\n";
			$subject = $rst2['wlcm_note_sub'];
			$message = $rst2['wlcm_note']; 

			$to = $_POST['email'];

			$message2 = str_replace("#mail_data", $message, $a_temp_message1); 
			$message3 = str_replace("#Company_name", $from_name, $message2);   
			send_mail($message3,$subject,$to,$from_mail,$from_name); 

			//$headers .= "Content-type: text/html\r\n";
			//mail($to,$subject,$message,$headers);



		}
		$check = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and level='admin' limit 0,1")or die(mysql_error());
		$info = mysql_fetch_array($check);

		$check12 = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and userid='".mysql_real_escape_string($_SESSION['user_id'])."' limit 0,1")or die(mysql_error());
		$info12 = mysql_fetch_array($check12);

		if($_POST['alert'] == 'Yes')
		{
		$info['lead_sms_alert'];
		if($info['lead_sms_alert'] == 'Yes')
		{
			if($info['lead_sms'] == 'Activate')
			{

				$qry_sms = "select * from user_lead where company='".$_SESSION['company']."'";
				$rs_sms = mysql_query($qry_sms);
				$row_sms = mysql_fetch_array($rs_sms);

				$sms = $row_sms['lead_add_sms'];

				$mobile_s = $info['mobile'];
				$message = $sms."-";
				$message .= $info12['mobile'];
				$mobile = $_POST['contact'];
				$senderid = $info['ivr_sndr'];
				$userid = $info['ivr_uid'];
				$pswd = $info['ivr_pswd'];
				//echo $mobile."<br>";
				//echo $message."<br>";
				//echo $senderid."<br>";




				/****************************************
				*Begin selecting business partner SMS API
				*****************************************/

				$qry_api="SELECT partners.sms_api as api FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
				//echo $qry_api;
				$rs_api=$conn->query($qry_api);
				$row_api=$rs_api->fetch_assoc();
				$sms_api=$row_api['api'];

				/****************************************
				*End selecting business partner SMS API
				*****************************************/
				if($smsstatus){
					sendsms($mobile,$message);
				}
			}
		}
		$info['lead_email_alert'];
		if($info['lead_email_alert'] == 'Yes')
		{
		if($info['lead_email'] == 'Activate')
		{
		$qry_email = "select * from user_lead where company='".$_SESSION['company']."'";
		$rs_email = mysql_query($qry_email);
		$row_email = mysql_fetch_array($rs_email);

		$from_name = $row_email['company'];
		$from_mail = $row_email['lead_add_email_id'];
		$header = "From: ".$from_name." <".$from_mail.">\r\n";
		$subject = $row_email['lead_add_email_sub'];
		$message1 = $row_email['lead_add_email']; 

		$header .= "Content-type: text/html\r\n";
		$message = str_replace("#mail_data", $message1, $a_temp_message1); 
		$message1 = str_replace("#Company_name", $from_name, $message); 
		$user_mail = $_POST['email']; 
		if($mailstatus){
			//var_dump($message1,$subject,$user_mail,$from_mail,$from_name); die;
			send_mail($message1,$subject,$user_mail,$from_mail,$from_name);
		}		
		//mail($_POST['email'],$subject,$message1,$header);
		} 
		}

		}
		visited($_SERVER['REMOTE_ADDR'], 'New Lead Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
		print'<script>alert ("Lead successfully added");</script>';  
		print'<script>window.location="lead.php?p=1"</script>';

	}

	$qrycat="select * from pr_category where company='".$_SESSION['company']."'";
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$cat='';
	while($rowcat = mysql_fetch_assoc($rscat))
	{
	$cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	}

	$qrystate="select * from states;";
	$rsstate = mysql_query($qrystate) or die (mysql_error($db));
	$state='';
	while($rowstate = mysql_fetch_assoc($rsstate))
	{
		$state.='<option value="'.$rowstate['sno'].'">'.$rowstate['name'].'</option>';
	}

/*********************
*start lead source list
**********************/
$qry_source="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$_SESSION['company_id']."';";
$rs_source = mysql_query($qry_source) or die (mysql_error($db));
$source_list='';
while($row_source = mysql_fetch_assoc($rs_source))
{
$source_list.="<option>".$row_source['name']."</option>";
}
/*********************
*stop lead source list
**********************/
?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#closing_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#closing_date').datepick();
$('#p_date').datepick();
});
</script>
<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
<section class="content-bar">
<ol class="breadcrumb">
<?php
if($_SESSION['product_type']=='ERP'){
?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
<li><a href="index.php">Marketing & Sales</a></li>
<li><a href="lead_add.php?p=1">Add New Lead</a></li>
<li><a href="lead.php?p=1">Manage All Leads</a></li>
<li><a href="track_followup.php?p=1">Pending Followup</a></li>
<li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
<li><a href="lead_assign.php">Lead Distribution</a></li>

<?php
}else{
?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
<li><a href="lead_add.php?p=1">Add New Lead</a></li>
<li><a href="lead.php?p=1">Manage All Leads</a></li>
<li><a href="track_followup.php?p=1">Pending Followup</a></li>
<li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
<li><a href="quotation_list.php?p=1">Manage Quotation</a></li>


<?php
}
?>
</ol>
</section>
<section class="content-header">
<h1>Add New Lead</h1>
</section>
<!-- BEGIN TAB SECTION-->
<!----      <section class="tab-sec">
<div class="container-fluid">
<div class="row">
<div class="col-md-12 col-sm-12 col-xs-12">
<ul class="nav nav-tabs">
<li class="">
<a href="lead.php?p=1">View All Lead</a>
</li>
<li class="">
<a href="lead_mis.php?p=1">View Miss Call Lead</a>
</li>
<li class="active">
<a href="lead_add.php">Add New Lead</a>
</li>
<li class="">
<a href="lead_assign.php?p=1">Assign Lead</a>
</li>
<li class="">
<a href="quotation_list.php?p=1">View Quotation</a>
</li>
</ul>
</div>
</div>
</div>
</section>  --->
<!--END TAB SECTION-->
<!-- BEGIN TAB INFO-->
<section class="tab-info">
<?php

//---------------Currency Query for deal size---------

$qrycur="select * from company_info where company_id='".$_SESSION['company_id']."'";
$qrycurres=  mysql_query($qrycur);
$curre = mysql_fetch_assoc($qrycurres); 
$cur= $curre['currency'];
//----------------------------Query end--------------

$qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
$rowre = mysql_fetch_assoc($rstransv); 
if($rowre){
}
$data_additional_information='';
if($rowre['sales_setup_custom'] =='Activate'){ 
$data_additional_information='Additional Information'; 
include '../../admin/lead/custom_lead_form.php'; 
}  else{
include '../../admin/lead/lead_form.php';
}
?>
</section>
<!--END TAB INFO-->
</div>
<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
	<script src="jquery.datetimepicker.full.min.js"></script>
	<script src="tinyscrollbar.js"></script>
	<script type="text/javascript">
		jQuery('#datetimepicker').datetimepicker();
		jQuery('#datetimepicker2').datetimepicker();

	</script>
	<script>
		function check_email(){
		var email =$('#email').val();
		var dt="email="+email;
		$.ajax({
		url: 'check_lead_du.php',
		type: 'GET',
		cache: false,
		contentType: false,
		processData: false,
		data: dt, 
		success: function(result){ 
		if(result.email=='FALSE'){
		$('#ema_msg').html(result.email_msg);
		}else{
		$('#ema_msg').html(result.email_msg);
		}
		},
		error: function (e){
		alert(JSON.stringify(e));
		}
		});
		}
		function check_mobile(){
		var mobile =$('#contact').val();
		var dt="mobile="+mobile;
		$.ajax({
		url: 'check_lead_du.php',
		type: 'GET',
		cache: false,
		contentType: false,
		processData: false,
		data: dt, 
		success: function(result){ 
		if(result.mob=='FALSE'){
		$('#pho_msg').html(result.mob_msg);
		}else{
		$('#pho_msg').html(result.mob_msg);
		}
		},
		error: function (e){
		alert(JSON.stringify(e));
		}
		});
		}
		function check_company(){
		var lead_company =$('#lead_company').val();
		var dt="comp_name="+lead_company;
		$.ajax({
		url: 'check_lead_du.php',
		type: 'GET',
		cache: false,
		contentType: false,
		processData: false,
		data: dt, 
		success: function(result){ 
		if(result.company=='FALSE'){
		$('#comp_msg').html(result.comp_msg);
		}else{
		$('#comp_msg').html(result.comp_msg);
		}
		},
		error: function (e){
		alert(JSON.stringify(e));
		}
		});
		}
		function showUser(str) {
		if (str == "") {
		document.getElementById("txtHint").innerHTML = "";
		return;
		} else { 
		if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
		} else {
		// code for IE6, IE5
		xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
		}
		xmlhttp.onreadystatechange = function() {
		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
		document.getElementById("product").innerHTML = xmlhttp.responseText;
		}
		}
		xmlhttp.open("GET","getservices.php?q="+str,true);
		xmlhttp.send();
		}
		}
		</script>

		<script>
		function showCity(str) {
		if (str == "") {
		document.getElementById("txtHint").innerHTML = "";
		return;
		} else { 
				if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
				} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
				}
				xmlhttp.onreadystatechange = function() {
					if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("city").innerHTML = xmlhttp.responseText;
					}
				}
				xmlhttp.open("GET","getcity.php?q="+str,true);
				xmlhttp.send();
			}
		}
		
		function getStateCode(stateId) {
    if (stateId === "") {
        document.getElementById("state_code").value = "";
        return;
    }

    var xhr = (window.XMLHttpRequest)
        ? new XMLHttpRequest()
        : new ActiveXObject("Microsoft.XMLHTTP");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("state_code").value = xhr.responseText;
        }
    };

    xhr.open("GET", "getstatecode.php?state_id=" + stateId, true);
    xhr.send();
}
	</script>
	<script type="text/javascript">
		window.onload = function()
		{
			// The plain javascript api is very similar to the jquery version with some exceptions.
			// There is no chaining like in the jquery api. So when you create a instance it
			// will return all methods and properties.
			//
			var $scrollbar = document.getElementById("scrollbar1")
			,   scrollbar  = tinyscrollbar($scrollbar)
			;

			// You can now call methods liks scrollbar.update() or scrollbar.contentPosition

			// Here is a example how you can bind the move event to the scrollbar container.
			//
			$scrollbar.addEventListener("move", function()
			{
			console.log(scrollbar.contentPosition);
			}, false);
		}
	</script>

<?php
} //end of check login if condition
?>