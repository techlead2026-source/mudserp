<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

		function formatInternationalNumber($input_number, $default_country_code = '+91') {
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

			if (substr($number, 0, 1) === '0') {
				$number = substr($number, 1);
			}

			// If 10 digits, assume local
			if (preg_match('/^\d{10}$/', $number)) {
				return $default_country_code . $number;
			}

			// Try to detect country code
			usort($known_country_codes, function($a, $b) {
				return strlen($b) - strlen($a);
			});

			foreach ($known_country_codes as $code) {
				$clean_code = ltrim($code, '+');
				if (strpos($number, $clean_code) === 0) {
					$local_number = substr($number, strlen($clean_code));
					return '+' . $clean_code . $local_number;
				}
			}

			// Fallback
			return $default_country_code . $number;
		}

// IVR Accounts
$acc_activate="0";
$deskphone="";
$authcode = "";
$qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
$dataExist = mysql_query($qry_exist);
while($info = mysql_fetch_assoc( $dataExist )){
    $acc_activate = $info['acc_activate'];
    $deskphone = $info['deskphone'];
    $authcode = $info['authcode'];
}


	  $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $userid .= ','."'".$rowuser['name']."'";
	 
	  }

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead=$r_status='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
    $r_status =$row_clead_id['status'];
    $r_next_call =$row_clead_id['next_call'];
//    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
	  
if(isset($_POST['submit'])){
	$qrytra="select * from lead_info where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $row_log = mysql_fetch_assoc($rstr);
	 
	$qry_user="select name,display_username from user where userid='".$_SESSION['user_id']."'";
	$rs_user=mysql_query($qry_user);
	$row_user=mysql_fetch_assoc($rs_user);
	
	if(!empty($row_user['display_username'])){
		$user_name=$row_user['display_username'];
	}
	else{
		$user_name=$row_user['name'];
	} 

    $n_log = mysql_real_escape_string($row_log['logs']."<b>Lead ID: ".$_POST['id'].", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$_POST['n_logs']."<br>");
	if(!empty($_POST['n_logs'])){ 
	    $qryupdt="update lead_info set last_update='".date('Y-m-d h:i:s')."', logs='".mysql_real_escape_string($n_log)."', unattended = '1' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
	  
        $qryupdt1="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['n_logs'])."','".$_SESSION['company']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }
	  
    //visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Insert Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    // Update Lead Source Also -----
    if(isset($_POST['budget'])){
        $budget = "2";
        $budgetN = "Budget";
    } else {
        $budget = "0";
        $budgetN = "";
    }

    if(isset($_POST['authority'])){
        $authority = "2";
        $authName = "Authority";
    } else {
        $authority = "0";
        $authName = "";
    }

    if(isset($_POST['need'])){
        $need = "1";
        $needName = "Need";
    } else {
        $need = "0";
        $needName = "";
    }

    if(isset($_POST['time_frame'])){
        $time_frame = "1";
        $timeFrameN = "Time Frame";
    } else {
        $time_frame = "0";
        $timeFrameN = "";
    }


    if(isset($_POST['lead_name'])){
        $leadNameN = "Lead Name";
        $leadName = "1";
    } else {
        $leadNameN = "";
        $leadName = "0";
    }

    if(isset($_POST['lead_email'])){
        $leadEmailN = "Lead Email";
        $leadEmail = "1";
    } else {
        $leadEmailN = "";
        $leadEmail = "0";
    }

    if(isset($_POST['lead_contact'])){
        $leadContactN = "Lead Contact";
        $leadContact = "2";
    } else {
        $leadContactN = "";
        $leadContact = "0";
    }

    $newSum = ($leadName + $leadEmail + $leadContact);
    $total_score = ($budget + $authority + $need + $time_frame); 

    $total_scoreOld = "0";
    $qrytransS = "select total_score from lead_info_score where lead_id = '".$_POST['id']."'";
    $rstransS = mysql_query($qrytransS, $db);
    while ($rowtransS = mysql_fetch_array($rstransS)) {
        $total_scoreOld = $rowtransS['total_score'];
    }

    
    if($total_scoreOld != $total_score){
        $abc123 = "";
        if(!empty($leadNameN)){
            $abc123 .= $leadNameN;
        }
        if(!empty($leadContactN)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $leadContactN;
        }
        if(!empty($leadEmailN)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $leadEmailN;
        }
        if(!empty($budgetN)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $budgetN;
        }
        if(!empty($authName)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $authName;
        }
        if(!empty($needName)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $needName;
        }
        if(!empty($timeFrameN)){
            if(!empty($abc123)){
                $abc123 .= ",";
            }
            $abc123 .= $timeFrameN;
        }
        //$abc123 = $budgetN .",". $authName .",". $needName .",". $timeFrameN;
        $total_scoreOld1 = ($total_scoreOld + $newSum);
        $total_score1 = ($total_score + $newSum);

        $messs = "Lead Score has Updated From $total_scoreOld1 to $total_score1 ($abc123)";
        $n_log = mysql_real_escape_string($row_log['logs']."<b>Lead ID: ".$_POST['id'].", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$messs."<br>");
    
        $qryupdt1="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".mysql_real_escape_string($messs)."','".$_SESSION['company']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    

    $qry_exist = "select id from lead_info_score where lead_id = '".$_POST['lead_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update lead_info_score set budget = '".$budget."', authority = '".$authority."', need = '".$need."', time_frame = '".$time_frame."', total_score = '".$total_score."' where lead_id='".$_POST['lead_id']."' ";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into lead_info_score (lead_id,budget,authority,need,time_frame,total_score) values ('".$_POST['lead_id']."','".$budget."','".$authority."','".$need."','".$time_frame."','".$total_score."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }
    // Update Lead Source Also #END -----

	 header('Location: lead_chat.php?id='.$_POST['id']);      
}
	  
	//$qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      //$rstr = mysql_query($qrytra) or die (mysql_error($db));
     //$row_log = mysql_fetch_assoc($rstr);

//          =====================
          $aaa_c='';
          if($_REQUEST['keyword']){
//              $key_d =$_REQUEST['keyword'];
//            $aaa_c = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
            $aaa_c=" and (a.user_id like '%" . $_GET['keyword'] . "%' or b.person_name like '%" . $_GET['keyword'] . "%' or b.product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or u.name like '" . mysql_real_escape_string($_GET['keyword']) . "%' or a.date like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or a.comment like '%" . mysql_real_escape_string($_GET['keyword']) . "%')";
//              $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."'  order by a.sno desc";
          } 
        $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company, a.recording_url from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' $aaa_c order by a.sno desc";
         
        $rslead = mysql_query($qrylead) or die (mysql_error($db));
        $chat_logs2='';
        while($info = mysql_fetch_assoc( $rslead )) 	
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs2 .="<b>Lead ID: ".$info['lead_id'].", Tracking ID: ".$info['sno'].", Sales Person: ".$info['name'].", "
                        . "Customer: ".$info['person_name'].", For: ".$info['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$info['comment'];
                
                if(!empty($info['recording_url'])){
                    $chat_logs2 .="<audio controls style='height: 10px;'>
                            <source src=". $info['recording_url'] ." type='audio/ogg'>
                            <source src=". $row['recording_url'] ." type='audio/mpeg'>
                            <source src=". $row['recording_url'] ." type='audio/wav'>
                            Your browser does not support the audio element.
                        </audio>";
                }  
                $chat_logs2 .="<br><br>";    
                
            
	
            } 
           if (isset($_POST['submit1']))
            {
               $s_date = date('Y-m-d',strtotime($_POST['s_date']));
              $qrylead_k="select * from lead_info where  sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
$rowlead_k = mysql_fetch_assoc($rslead_k);
if($_REQUEST['status']){
    if($_REQUEST['status'] != $rowlead_k['status']){
		
	$qry_status_logs= "INSERT INTO status_lead_logs set l_status='".$rowlead_k['status']."',n_status='".$_REQUEST['status']."',lead_id='".$_POST['id']."',company_id='".$_SESSION['company_id']."',
	category = '".mysqli_real_escape_string($conn,$rowlead_k['product_s'])."',product = '".mysqli_real_escape_string($conn,$rowlead_k['product'])."'
	";
	mysqli_query($conn,$qry_status_logs);  
	
	
	//push alert one time campaign										
			$qry_sel_email = "select * from mudsborg_ps_alert.`email_key_ps` where company = '".$_SESSION['company']."' limit 1";
				 $rs_email_key = mysqli_query($conn,$qry_sel_email);
				 $rowre_email_key = mysqli_fetch_assoc($rs_email_key);
				 
				 //email campaigns
				 
				 $status = mysqli_real_escape_string($conn,$_POST['status']);
				 $category = mysqli_real_escape_string($conn,$rowlead_k['product_s']);
				 $product = mysqli_real_escape_string($conn,$rowlead_k['product']);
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

$subject = str_replace('#lead_name', $rowlead_k['person_name'], $subject);
$subject = str_replace('#product_category', $rowlead_k['product_s'], $subject);
$subject = str_replace('#product_service', $rowlead_k['product'], $subject);
$subject = str_replace('#lead_source', $rowlead_k['source'], $subject);
$subject = str_replace('#lead_status', $rowlead_k['status'], $subject);
		
        $message = $row_temp_email['text'];
        $message = str_replace('#lead_name', $rowlead_k['person_name'], $message);
        $message = str_replace('#product_category', $rowlead_k['product_s'], $message);
        $message = str_replace('#product_service', $rowlead_k['product'], $message);
        $message = str_replace('#lead_source', $rowlead_k['source'], $message);
        $message = str_replace('#lead_status', $rowlead_k['status'], $message);
		
		 $final_message= $message; 

      


 leadofy_bulk_mail_api_camp(
   $rowre_email_key['email_key'], 
  $subject, 
	$rowlead_k['email'],   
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



$qry_sel_campaigns_wa = "SELECT * FROM tbl_wttsup_campaigns WHERE company_id='$company_id' AND lead_status='$status' AND category='$category' AND FIND_IN_SET('$product', product) and campaign_type='One Time'";
$rs_campaigns_wa = mysqli_query($conn, $qry_sel_campaigns_wa);

if(mysqli_num_rows($rs_campaigns_wa) > 0){
	
	    $row_cam = mysqli_fetch_assoc($rs_campaigns_wa);

    $qry_fetc_temp_wa = "SELECT * FROM tbl_wttsup_automation_template WHERE id='" . mysqli_real_escape_string($conn, $row_cam['temp_id']) . "'";
    $rs_temp_wa = mysqli_query($conn, $qry_fetc_temp_wa);
    $row_temp_wa = mysqli_fetch_assoc($rs_temp_wa);

    $check_1 = mysqli_query($conn, "SELECT push_wttsup FROM user WHERE company = '".mysqli_real_escape_string($conn,$_SESSION['company'])."' AND level='admin' LIMIT 1") or die(mysqli_error($conn));
    $info_1 = mysqli_fetch_array($check_1);

    if ($info_1['push_wttsup'] == 'Yes') {
		
		$template_name =  $row_temp_wa['name'];
		
		$template_vars = array(
    'lead_name'         => isset($rowlead_k['person_name']) ? $rowlead_k['person_name'] : '',
    'product_category' => isset($rowlead_k['product_s']) ? $rowlead_k['product_s'] : '',
    'product_service'  => isset($rowlead_k['product']) ? $rowlead_k['product'] : '',
    'lead_source'      => isset($rowlead_k['source']) ? $rowlead_k['source'] : '',
    'lead_status'      => isset($rowlead_k['status']) ? $rowlead_k['status'] : ''
);

// JSON encode (PHP 5 supported)
$template_vars_json = json_encode($template_vars);

		 
		 
		
	    $source_insert = "
        INSERT INTO mudsborg_ps_alert.chat_bot_queue
        (
            message,
            type,
            status,
            create_message,
            customer_id,
            chat_type,
            company_id,
            whatsapp_type,
            user_name
        )
        VALUES
        (
            '".mysqli_real_escape_string($conn, $template_vars_json)."',
            '2',
            1,
            '".date("Y-m-d H:i:s")."',
            '".$rowlead_k['contact']."',
            '".$row_cam['id']."',
            '".$company_id."',
            'interakt_whatsapp',
            '".$template_name."'
        )
    ";

    mysqli_query($conn, $source_insert);
		
    }
	
}


//push alert one time end	
	
	
        $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
         $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log."','".$_SESSION['company']."')";
          $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
//          --------------
          $query1="update lead_info set last_update='".date('Y-m-d h:i:s')."', status='".mysql_real_escape_string($_POST['status'])."', unattended = '1' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//          --------------
          
          
    }
}
//if($_REQUEST['s_date'] != date('d-m-Y',strtotime($rowlead_k['next_call']))){
if($_POST['s_date']){
    if($s_date != $rowlead_k['next_call']){
        $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
         $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log1."','".$_SESSION['company']."')";
        $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
        //          --------------
          $query1="update lead_info set last_update='".date('Y-m-d h:i:s')."', next_call='".mysql_real_escape_string($s_date)."', unattended = '1' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//          --------------
        
    }
}


 

visited($_SERVER['REMOTE_ADDR'], 'Updated Lead/ Lead ID '.$_REQUEST['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
    print'<script>alert ("Lead successfully updated");</script>';  
	print'<script>window.location="lead_chat.php?p=1&id='.$_REQUEST['id'].'"</script>';
  
           }
//          =====================
//	$qrytra="select * from lead_logs_trans where lead_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno DESC";
//      $rstr = mysql_query($qrytra) or die (mysql_error($db));
//	   $chat_logs = '';
//	  while($row_log = mysql_fetch_assoc($rstr))
//	  {
//			$qry_user="select name from user where userid='".$row_log['user_id']."'";
//			$rs_user=mysql_query($qry_user);
//			$row_user=mysql_fetch_assoc($rs_user);
//			$user_name=$row_user['name'];
//                        
//    $qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
//    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
//    $row_lead = mysql_fetch_assoc($rs_lead);
//		  
//		  $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
//		  $sno=$row_log['lead_id'];
//		  $cno=$clead_id[$sno];
//		  $chat_logs .="<b>Lead ID: ".$cno.", Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$row_log['comment']."<br><br>";
//	  }
	   //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

	 ?>
<script>
$(document).ready(function(){
$('#p_log').scrollTop($('#p_log')[0].scrollHeight);
});
		</script>
<div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
           <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                                <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
                <li class="active">Lead Tracking Logs</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                <li class="active">Lead Tracking Logs</li>
                 <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>   
                    
                    
                    <?php
                
}
            ?> 
          </ol>
        </section>
             <section class="content-header" >
		<div class="row" >
		<div class="col-md-6 col-sm-6">
          <h1>Lead Tracking Logs </h1> 
		  
		 
		</div>  
		<div class="col-md-6 col-sm-6 ">
		  <ul class="nav navbar-nav navbar-right">
				<li>
					<form method="get" action="export_chat.php" class="">
						<input type="hidden" name="export_chat" value="<?php echo $_REQUEST['id'] ?>" >
					<button type="submit" name="export" class="btn blue float-right export-btn" style="margin-right: 28px; ">Export All Logs</button>     
					</form>
					
				</li>
			</ul>
			
		</div>	
		</div>	
          </section>
    
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
						<form class="form-inline" method='get' action='lead_chat.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                                <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                        <!-- /common search -->
                    <?php
                    $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    $rowre = mysql_fetch_assoc($rstransv); 
                    $r_status1='';
                    $data_additional_information='';
                      if($rowre['sales_setup_custom'] =='Activate'){ 
                             if($rowre['lead_status'] =='Yes'){
                                $qrycat1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
                                  $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                                  $lead_st='<option value="New Lead">New Lead</option>';
                                  $lead_st.='<option value="Visited">Visited</option>';
                                  $lead_field='';
                                  while($row_cat1 = mysql_fetch_assoc($rscat1))
                                  {  
                                      $lead_field = $row_cat1['field_name'];
                                  $df =  json_decode($row_cat1['status_data']);
                                      foreach($df as $re)
                                      {
                                          $df='';
                                          if($r_status1 ==$re){ $df="selected";}
                                          $lead_st .="<option $df value='$re'>$re</option>";
                                      }
                                  }
                             }
                      }  else{
                          $lead_st ="<option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>";
                      } 
                                                ?>
						<form class="form-inline" method='post' action='lead_chat.php'>
                            <div class="form-group">
                                 <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                                 <select name="status" id="status" class="form-control" placeholder="Product/service">
                                     <?php $r_status1='';?>
                                    <option value="">Update Status</option>
                                    <?php echo $lead_st;?>
                                    
                                    <!--<option>Converted</option>-->
                                    </select>
                                 
                            </div>
                                                    <div class="form-group">
                                                        <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" value="" autocomplete="off" placeholder="Update Followup Date">
                                
                                                    </div>
                            <div class="form-group">
                            <?php $qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
                                $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                $row = mysql_fetch_assoc($rstr); if(empty($row['dealsize']) || $row['dealsize'] <= 0){ ?>
                                <button class="btn blue" id="updatenodeal" onclick="alert('Please fill deal size first')">Submit</button>
                                <?php }else{?>
                                    <button class="btn blue" type="submit" name="submit1">Submit</button>
                                <?php }?>
                                <!--<button class="btn blue" type="submit" name="submit1">Submit</button>-->
                            </div>
                                                </form>

                    </div>

            <div id="home" class="tab-pane fade in active">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>Previous Tracking Logs
                            </div>
                             <?php
                         $aaa = "lead_id='".$_REQUEST['id']."' and company='" . $_SESSION['company'] . "'";
                        $qry_total = "select * from lead_logs_trans where visits<>'' AND $aaa order by sno DESC";
                        $data = mysqli_query($conn, $qry_total);
                        $total_visits = mysqli_num_rows($data);
//                        print'<script>alert ("Total records= '. $total_records .'")</script>';

                    ?>                                
                            <?php
$total_score = 0;
$qrytransS = "select total_score from lead_info_score where lead_id = '".$_REQUEST['id']."'";
$rstransS = mysql_query($qrytransS, $db);
while ($rowtransS = mysql_fetch_array($rstransS)) {
    $total_score = $rowtransS['total_score'];
}
// Lead Score NCE --
$emailNCE="";
$person_nameNCE="";
$contactNCE="";
$qrytransNCE = "select email, person_name, contact from lead_info where sno = '".$_GET['id']."' ";
$rstransNCE = mysql_query($qrytransNCE, $db) or die(mysql_error($db));
while ($rowtransNCE = mysql_fetch_array($rstransNCE)) {
    $emailNCE = $rowtransNCE['email'];
    $person_nameNCE = $rowtransNCE['person_name'];
    $contactNCE = $rowtransNCE['contact'];
}
if(!empty($emailNCE)){
    $total_score = ($total_score+1);
}
if(!empty($person_nameNCE)){
    $total_score = ($total_score+1);
}
if(!empty($contactNCE)){
    $total_score = ($total_score+2);
}
// Lead Score NCE #END --
?>
                            <div class="caption pull-right">
                            Current Status:-<?php echo $r_status;?>&nbsp;&nbsp;|
                            Lead Score:-<?php echo $total_score;?>&nbsp;&nbsp;|
                            &nbsp;&nbsp;Next Follow:- <?php echo $r_next_call; ?>
                            <!--Total Visits: <?php echo $total_visits; ?>-->
                            </div>
                        </div>
                        <div class="portlet-body form">
                             <div class="modal-body ">
                <div class="row centered-form" >
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
                    
		<div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php echo $chat_logs2; ?></pre></div>
		</div>

<!--------->
<?php
    // Get Data===
    $budgetChk = 0;
    $authorityChk = 0;
    $needChk = 0;
    $time_frameChk = 0;
    $qrytrans = "select * from lead_info_score where lead_id = '".$_GET['id']."'";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $budgetChk = $rowtrans['budget'];
        $authorityChk = $rowtrans['authority'];
        $needChk = $rowtrans['need'];
        $time_frameChk = $rowtrans['time_frame'];
    }
    // Get Data #END -====

    
?>



		<form role="form" method="post" action="lead_chat.php?p=1">
            <div class="row">
                <label class="col-md-1">LeadScore:-</label>
                <div class="col-md-11">
                    <input type="hidden" name="lead_id" value="<?=$_GET['id'];?>">
                    <label><input type="checkbox" onclick="return false;" onkeydown="return false;" name="lead_name" value="2" <?php if(!empty($person_nameNCE)){ echo "checked"; } ?> > Lead Name (1) </label> &nbsp;&nbsp;
                    <label><input type="checkbox" onclick="return false;" onkeydown="return false;" name="lead_contact" value="2" <?php if(!empty($contactNCE)){ echo "checked"; } ?> > Lead Contact (2) </label> &nbsp;&nbsp;
                    <label><input type="checkbox" onclick="return false;" onkeydown="return false;" name="lead_email" value="2" <?php if(!empty($emailNCE)){ echo "checked"; } ?> > Lead Email (1) </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="budget" value="2" <?php if($budgetChk == '2'){ echo "checked"; } ?> > Budget (2)</label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="authority" value="2" <?php if($authorityChk == '2'){ echo "checked"; } ?> > Authority (2) </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="need" value="2" <?php if($needChk == '1'){ echo "checked"; } ?> > Need (1) </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="time_frame" value="2" <?php if($time_frameChk == '1'){ echo "checked"; } ?> > Time Frame (1) </label>
                </div>
            </div>
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
		<label>Enter New Tracking Logs</label>
		<textarea name="n_logs" class="form-control input-sm" placeholder="Enter New Log"></textarea>
		<input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                <input type="hidden" name="p" value="<?php echo $_REQUEST['p']; ?>">
		</div>
		
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
        <?php $qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
             $rstr = mysql_query($qrytra) or die (mysql_error($db));
             $row = mysql_fetch_assoc($rstr); if(empty($row['dealsize']) || $row['dealsize'] <= 0){ ?>
               <!--  <input type="checkbox" onclick="alert('Please fill deal size first')" > -->
            <button class="btn btn-primary btn-block"  id="dealsizenodeal" onclick="alert('Please fill deal size first')">Submit</button>
		<!-- <input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block"> -->

        <?php } else { ?>

            <button class="btn btn-primary btn-block" type="submit" name="submit" value="Submit">Submit</button>
        
		<?php }?>
		<!--<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">-->
		</div>
		
		</form>

		</div>
 

	</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="portlet box yellow">
<div class="portlet-body form">

                <!--====================-->
                <?php
        
	  
	$qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row = mysql_fetch_assoc($rstr);
	 $cno = $row['sno']; 

// === Assignee No ====
$caller_no="";
$qrytrans_11 = "select mobile from user where name='".$row['assign_to']."' AND company_id = '".$_SESSION['company_id']."' limit 1";
$rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
while ($user_data1 = mysql_fetch_array($rstrans_11)) {
    $caller_no = $user_data1['mobile'];
}
// === Assignee No. #END ===


$custom_field_1=$custom_field_2=$custom_field_3=$custom_field_4=$custom_field_5=$custom_field_6=$custom_field_7=$custom_field_8=$custom_field_9=$custom_field_10='';
$custom_field_val_1=$custom_field_val_2=$custom_field_val_3=$custom_field_val_4=$custom_field_val_5=$custom_field_val_6=$custom_field_val_7=$custom_field_val_8=$custom_field_val_9=$custom_field_val_10='';
        
        $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat = mysql_query($qrycat) or die (mysql_error($db));
           $cat='';
           $ipi=0;
           while($row_cat = mysql_fetch_assoc($rscat))
           { 
               $r_c =$row_cat['col_order'];
               if($r_c==1){ $custom_field_1=$row_cat['field_name']; $custom_field_val_1=$row['extra_col'.$r_c];} 
               if($r_c==2){ $custom_field_2=$row_cat['field_name']; $custom_field_val_2=$row['extra_col'.$r_c];} 
               if($r_c==3){ $custom_field_3=$row_cat['field_name']; $custom_field_val_3=$row['extra_col'.$r_c];} 
               if($r_c==4){ $custom_field_4=$row_cat['field_name']; $custom_field_val_4=$row['extra_col'.$r_c];} 
               if($r_c==5){ $custom_field_5=$row_cat['field_name']; $custom_field_val_5=$row['extra_col'.$r_c];} 
               if($r_c==6){ $custom_field_6=$row_cat['field_name']; $custom_field_val_6=$row['extra_col'.$r_c];} 
               if($r_c==7){ $custom_field_7=$row_cat['field_name']; $custom_field_val_7=$row['extra_col'.$r_c];} 
               if($r_c==8){ $custom_field_8=$row_cat['field_name']; $custom_field_val_8=$row['extra_col'.$r_c];} 
               if($r_c==9){ $custom_field_9=$row_cat['field_name']; $custom_field_val_9=$row['extra_col'.$r_c];} 
               if($r_c==10){ $custom_field_10=$row_cat['field_name']; $custom_field_val_10=$row['extra_col'.$r_c];} 
               if($r_c==11){ $custom_field_11=$row_cat['field_name']; $custom_field_val_11=$row['extra_col'.$r_c];} 
               if($r_c==12){ $custom_field_12=$row_cat['field_name']; $custom_field_val_12=$row['extra_col'.$r_c];} 
               if($r_c==13){ $custom_field_13=$row_cat['field_name']; $custom_field_val_13=$row['extra_col'.$r_c];} 
               if($r_c==14){ $custom_field_14=$row_cat['field_name']; $custom_field_val_14=$row['extra_col'.$r_c];} 
               if($r_c==15){ $custom_field_15=$row_cat['field_name']; $custom_field_val_15=$row['extra_col'.$r_c];} 
               
               
           }

	 ?>

<div class="modal-header buk-bg">
                      <h4 class="modal-title" id="myModalLabel">Lead Details </h4>
                    </div>
                    <div class="modal-body">
                    <table border="1" class="table table-bordered">
					<tr>
                    <td style="width: 16%"><b>Tracking ID</b></td>
                        <td style="width: 17%"><?php echo $cno; ?></td>
                        <td style="width: 16%"><b>Lead Status</b></td>
                        <td style="width: 17%"><?php echo $row['status']; ?></td>
                        <td style="width: 16%"><b><?php echo $custom_field_1; ?></b></td>
                        <td style="width: 17%"><?php echo $custom_field_val_1; ?></td>           
                    </tr>
					
					<tr>
                        <td><b>Added By</b></td>
                        <td><?php echo display_usernamebyuserid($row['lead_adder']); ?></td>
                        <td><b>Assigned To</b></td>
                        <td><?php echo display_usernamebyuserid($row['assign_to']); ?></td>
                        <td><b><?php echo $custom_field_9; ?></b></td>
                        <td><?php echo $custom_field_val_9; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Contact Person</b></td>
                        <td><?php echo $row['person_name']; ?></td>
                        <td><b>Designation </b></td>
                        <td><?php echo $row['designation']; ?></td>
                        <td><b><?php echo $custom_field_2; ?></b></td>
                        <td><?php echo $custom_field_val_2; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Contact No.</td>
                        <td>
                        <?php if($_SESSION['company_id'] == '527'){ ?>
                        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?=formatInternationalNumber($row['contact']);?>&id=<?=$_GET['id']?>&p=<?=$_GET['p']?>&urls=lead_chat" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?=$row['contact'];?></a>
                        <?php } else { ?>
                        <?php if($acc_activate == '1'){ ?>
                        <a onclick="click_to_call('<?=$caller_no;?>', '<?=substr($row['contact'], -10)?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?=$row['contact'];?></a>
                        <?php } else { ?>
                            <?=$row['contact'];?>
                        <?php } ?>
                        <?php } ?>    
                        
                        
                        <?php ####echo $row['contact']; ?>
                        </td>
                        <td><b>Email</b></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><b><?php echo $custom_field_3; ?></b></td>
                        <td><?php echo $custom_field_val_3; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Reporting Date</b></td>
                        <td><?php echo date('d-m-Y',strtotime($row['date'])); ?></td>
                        <td><b>Next Follow Date</b></td>
                        <td><?php echo date('d-m-Y',strtotime($row['next_call'])); ?></td>
                        <td><b><?php echo $custom_field_4; ?></b></td>
                        <td><?php echo $custom_field_val_4; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Category</b></td>
                        <td><?php echo $row['product_s']; ?></td>
                        <td><b>Product/Service</b></td>
                        <td><?php echo $row['product']; ?></td>
                        <td><b><?php echo $custom_field_5; ?></b></td>
                        <td><?php echo $custom_field_val_5; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Lead Source</b></td>
						<?php if(logged_userdata('level') == 'admin'){?>
                        <td><?php echo $row['source']; ?></td>
						<?php }else{?>
						<td><?php echo display_lead_source($row['source']); ?></td>
						<?php }?>
                        <td><b><?php echo $custom_field_6; ?></b></td>
                        <td><?php echo $custom_field_val_6; ?></td>
                        <td><b> <?php if($row['dealsize'] <= 0){ ?> <span class='text-warning'> Deal Size</span> <?php } else { echo "Deal Size"; } ?></b></td>
                        <td><?php echo $row['dealsize']; ?></td>
                    </tr>
					<tr>
                        <td><b>Company Name</b></td>
                        <td><?php echo $row['lead_company']; ?></td>
                        <td><b><?php echo $custom_field_7; ?></b></td>
                        <td><?php echo $custom_field_val_7; ?></td>
                        <td><b><?php echo $custom_field_8; ?></b></td>
                        <td><?php echo $custom_field_val_8; ?></td>
                    </tr>
					
					<tr>
                        <td><b>State</b></td>
                        <td><?php echo $row['state']; ?></td>
                        <td><b>City</b></td>
                        <td><?php echo $row['city']; ?></td>
                        <td><b>Address</b></td>
                        <td colspan="3"><?php echo $row['address']; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Remark</b></td>
                        <td colspan="5"><?php echo $row['remark']; ?></td>
                    </tr>
					<tr>
                        <td><b><?php echo $custom_field_9; ?></b></td>
                        <td><?php echo $custom_field_val_9; ?></td>
                        <td><b><?php echo $custom_field_10; ?></b></td>
                        <td><?php echo $custom_field_val_10; ?></td>
                        <td><b><?php echo $custom_field_11; ?></b></td>
                        <td><?php echo $custom_field_val_11; ?></td>
                    </tr>
                    <tr>
                        <td><b><?php echo $custom_field_12; ?></b></td>
                        <td><?php echo $custom_field_val_12; ?></td>
                        <td><b><?php echo $custom_field_13; ?></b></td>
                        <td><?php echo $custom_field_val_13; ?></td>
                        <td><b><?php echo $custom_field_14; ?></b></td>
                        <td><?php echo $custom_field_val_14; ?></td>
                    </tr>
                    <tr>
                        <td><b><?php echo $custom_field_15; ?></b></td>
                        <td><?php echo $custom_field_val_15; ?></td>
                        <td><b>Telephony Call Recording</b></td>
                        <td colspan="3">
                            <audio controls>
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/ogg">
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/mpeg">
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/wav">
                                Your browser does not support the audio element.
                            </audio>
                        </td> 
                    </tr>
                   
				</table>
				  
                        
 

	</div>

                
                
                <!--====================-->
            </div>
            </div>
            </div>







        </div>
    </div>
</section>
    </div>
    <!--============-->
      <?php include_once("footer.php"); ?>
  
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
	$('#s_date').datepick();
	$('#p_date').datepick();
});
</script>
<?php
 visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

	 ?>


<?php
        $group_name = 'Sales Team';
    ?>
<script type="text/javascript">

    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1&group_name=<?=$group_name;?>",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>


<script type="text/javascript">
document.getElementById("updatenodeal").addEventListener("click", function(event){
  event.preventDefault()
});

document.getElementById("dealsizenodeal").addEventListener("click", function(event){
  event.preventDefault()
});
</script>