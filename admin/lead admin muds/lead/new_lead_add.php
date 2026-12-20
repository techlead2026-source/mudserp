<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
        include_once('../menu/check_free_ac.php');
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Add New Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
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
          $source_list.="<option value='".$row_source['name']."'>";
        }
        /*********************
        *stop lead source list
        **********************/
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
            $aa=file_get_contents($url);
            }
           
             if (isset($_POST['submit']))
             {
                 if($_POST['state']){
                      $qrystate="select * from states where sno='".$_POST['state']."'";
                  $rsstate = mysql_query($qrystate) or die (mysql_error($db));
                  $rowstate = mysql_fetch_assoc($rsstate);
                 }
                 $rowtypep =$rowtypes=0;
                 if($_POST['product']) {
                    $qrytypep="select * from products where product='".$_POST['product']."' and company='".$_SESSION['company']."'";
                  $rstypep = mysql_query($qrytypep) or die (mysql_error($db));
                  $rowtypep = mysql_num_rows($rstypep);
                 }
                 if($_POST['product']) {
                $qrytypes="select * from services where service='".$_POST['product']."' and company='".$_SESSION['company']."'";
                  $rstypes = mysql_query($qrytypes) or die (mysql_error($db));
                  $rowtypes = mysql_num_rows($rstypes);
                 }
                      if($rowtypep != 0)
                      {
                        $type='Product';
                      }
                      elseif($rowtypes != 0)
                      {
                        $type='Service';
                      }
                    $comp_name = $_REQUEST['lead_company'];
                    $mobile = $_REQUEST['contact'];
                    $email = $_REQUEST['email'];
                    if($mobile){
                        $qrytrans="select * from lead_info where contact='".$mobile."' and company='".$_SESSION['company']."'";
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
            //                          -------------------------
                                    if($comp_name){
                                          $qrytrans="select * from lead_info where lead_company='".$comp_name."' and company='".$_SESSION['company']."'";
                                         $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
                                         $num=  mysql_num_rows($rstrans);
                                         if ($num==0)
                                         {
            //                                 ----------------
                                             if($_POST['source']){
                                                    $source_chk = "SELECT * FROM lead_source WHERE name='".$_POST['source']."' and (company_id=0 or company_id='".$_SESSION['company_id']."')";
                                                    $rs_source_chk = mysql_query($source_chk);
                                                    $source_num = mysql_num_rows($rs_source_chk);
                                                    if($source_num == 0)
                                                    {
                                                      $source_insert = "INSERT INTO lead_source(name,company_id) values('".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company_id']."')";
                                                      $rs_source_insert = mysql_query($source_insert);
                                                    }
                                             }

                      $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
                  $rsuser = mysql_query($qryuser) or die (mysql_error($db));
                  $rowuser = mysql_fetch_assoc($rsuser);
            // start lead data insert in lead_info	
            $p_date = date('Y-m-d',strtotime($_POST['p_date']));
            $s_date = date('Y-m-d',strtotime($_POST['s_date']));
            $last_update= date('Y-m-d H:i:s');
            
            $er='';  
        if($_POST['lead_company']){
           $er.="lead_company='".mysql_real_escape_string($_POST['lead_company'])."',";
          }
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
        if($_POST['emai']){
           $er.="email='".mysql_real_escape_string($_POST['emai'])."',";
          }
        if($p_date){
           $er.="date='".mysql_real_escape_string($p_date)."',";
          }
        if($_POST['product']){
           $er.="product='".mysql_real_escape_string($_POST['product'])."',";
          }
        if($_POST['product_s']){
           $er.="product_s='".mysql_real_escape_string($_POST['product_s'])."',";
          }
        if($type){
           $er.="product_ss='".mysql_real_escape_string($type)."',";
          }
        if($_POST['source']){
           $er.="source='".mysql_real_escape_string($_POST['source'])."',";
          }
        if($_POST['status']){
           $er.="status='".mysql_real_escape_string($_POST['status'])."',";
          }
        if($s_date){
           $er.="next_call='".mysql_real_escape_string($s_date)."',";
          }
        if($rowstate['name']){
           $er.="state='".mysql_real_escape_string($rowstate['name'])."',";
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
          }
        if($_POST['col_2']){
           $er.="extra_col2='".mysql_real_escape_string($_POST['col_2'])."',";
          }
        if($_POST['col_3']){
           $er.="extra_col3='".mysql_real_escape_string($_POST['col_3'])."',";
          }
        if($_POST['col_4']){
           $er.="extra_col4='".mysql_real_escape_string($_POST['col_4'])."',";
          }
        if($_POST['col_5']){
           $er.="extra_col5='".mysql_real_escape_string($_POST['col_5'])."',";
          }
        if($_POST['col_6']){
           $er.="extra_col6='".mysql_real_escape_string($_POST['col_6'])."',";
          }
        if($_POST['col_7']){
           $er.="extra_col7='".mysql_real_escape_string($_POST['col_7'])."',";
          }
        if($_POST['col_8']){
           $er.="extra_col8='".mysql_real_escape_string($_POST['col_8'])."',";
          }
        if($_POST['col_9']){
           $er.="extra_col9='".mysql_real_escape_string($_POST['col_9'])."',";
          }
        if($_POST['col_10']){
           $er.="extra_col10='".mysql_real_escape_string($_POST['col_10'])."',";
          }
        
            $ddadr="last_update='$last_update', $er" 
                    . "company='".$_SESSION['company']."'";
            $query1 = "INSERT INTO `lead_info` SET $ddadr "; 
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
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
            $query1="insert into customer (name,userid,contact,email,address,source,company,company_id) 
                    values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."',
                            '".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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


                            //$headers .= "Content-type: text/html\r\n";
            //                -------------------old code-------------------
            //		mail($to,$subject,$message,$headers);
            //                 -------------------New Mail Function with api------------------- ;
                            $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
                            $message3 = str_replace("#Company_name", $from_name, $message2);   
                      send_mail($message3,$subject,$to,$from_mail,$from_name); 

            }                       
            //                                 ----------------
                                         }
                                         else{
                                               print'<script>alert ("Company Name is Already Taken");</script>';  
                     print'<script>window.location="lead_add.php"</script>';
                                             //$json =array('company'=>'FALSE','comp_msg'=>'Company Name is Already Taken');
                                         } 
                                     }
            //                          -------------------------
                                }
                                else{
                                    print'<script>alert ("Email ID is Already Registered");</script>';  
                     print'<script>window.location="lead_add.php"</script>';
            //                        $json =array('email'=>'FALSE','email_msg'=>'Email ID is Already Registered');
                                }
                            }else{
                                 $source_chk = "SELECT * FROM lead_source WHERE name='".$_POST['source']."' and (company_id=0 or company_id='".$_SESSION['company_id']."')";
                      $rs_source_chk = mysql_query($source_chk);
                      $source_num = mysql_num_rows($rs_source_chk);
                      if($source_num == 0)
                      {
                        $source_insert = "INSERT INTO lead_source(name,company_id) values('".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company_id']."')";
                        $rs_source_insert = mysql_query($source_insert);
                      }

                      $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
                  $rsuser = mysql_query($qryuser) or die (mysql_error($db));
                  $rowuser = mysql_fetch_assoc($rsuser);
            // start lead data insert in lead_info	
            $p_date = date('Y-m-d',strtotime($_POST['p_date']));
            $s_date = date('Y-m-d',strtotime($_POST['s_date']));
            $last_update= date('Y-m-d H:i:s');
              $er='';  
        if($_POST['lead_company']){
           $er.="lead_company='".mysql_real_escape_string($_POST['lead_company'])."',";
          }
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
        if($_POST['emai']){
           $er.="email='".mysql_real_escape_string($_POST['emai'])."',";
          }
        if($p_date){
           $er.="date='".mysql_real_escape_string($p_date)."',";
          }
        if($_POST['product']){
           $er.="product='".mysql_real_escape_string($_POST['product'])."',";
          }
        if($_POST['product_s']){
           $er.="product_s='".mysql_real_escape_string($_POST['product_s'])."',";
          }
        if($type){
           $er.="product_ss='".mysql_real_escape_string($type)."',";
          }
        if($_POST['source']){
           $er.="source='".mysql_real_escape_string($_POST['source'])."',";
          }
        if($_POST['status']){
           $er.="status='".mysql_real_escape_string($_POST['status'])."',";
          }
        if($s_date){
           $er.="next_call='".mysql_real_escape_string($s_date)."',";
          }
        if($rowstate['name']){
           $er.="state='".mysql_real_escape_string($rowstate['name'])."',";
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
          }
        if($_POST['col_2']){
           $er.="extra_col2='".mysql_real_escape_string($_POST['col_2'])."',";
          }
        if($_POST['col_3']){
           $er.="extra_col3='".mysql_real_escape_string($_POST['col_3'])."',";
          }
        if($_POST['col_4']){
           $er.="extra_col4='".mysql_real_escape_string($_POST['col_4'])."',";
          }
        if($_POST['col_5']){
           $er.="extra_col5='".mysql_real_escape_string($_POST['col_5'])."',";
          }
        if($_POST['col_6']){
           $er.="extra_col6='".mysql_real_escape_string($_POST['col_6'])."',";
          }
        if($_POST['col_7']){
           $er.="extra_col7='".mysql_real_escape_string($_POST['col_7'])."',";
          }
        if($_POST['col_8']){
           $er.="extra_col8='".mysql_real_escape_string($_POST['col_8'])."',";
          }
        if($_POST['col_9']){
           $er.="extra_col9='".mysql_real_escape_string($_POST['col_9'])."',";
          }
        if($_POST['col_10']){
           $er.="extra_col10='".mysql_real_escape_string($_POST['col_10'])."',";
          }
        
            $ddadr="last_update='$last_update', $er" 
                    . "company='".$_SESSION['company']."'";
            $query1 = "INSERT INTO `lead_info` SET $ddadr "; 
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                                  print'<script>alert ("Lead successfully added");</script>';  
                                   print'<script>window.location="lead.php?p=1"</script>';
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

            $check = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and level='admin' limit 0,1")or die(mysql_error());
            $info = mysql_fetch_array($check);

            $check12 = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and userid='".mysql_real_escape_string($_SESSION['user_id'])."' limit 0,1")or die(mysql_error());
            $info12 = mysql_fetch_array($check12);

            if($_POST['alert'] == 'Yes')
            {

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
            //echo $sms_api;
            /****************************************
            *End selecting business partner SMS API
            *****************************************/

            sendsms($mobile,$message);
            }
            }

            if($info['lead_email_alert'] == 'Yes')
            {
                    if($info['lead_email'] == 'Activate')
            {
                    $qry_email = "select * from user_lead where company='".$_SESSION['company']."'";
                    $rs_email = mysql_query($qry_email);
                    $row_email = mysql_fetch_array($rs_email);
                    $from_name = $row_email['company'];
                    if($row_email['sender_name'])
                    {
                     $from_name =   $row_email['sender_name']; 
                    } 
                      $from_mail = $row_email['lead_add_email_id'];
                      $header = "From: ".$from_name." <".$from_mail.">\r\n";
                      $subject = $row_email['lead_add_email_sub'];
                     $message1 = $row_email['lead_add_email']; 

            //$header .= "Content-type: text/html\r\n";

            //                -------------------old code-------------------
            //		mail($_POST['email'],$subject,$message1,$header);
            //                 -------------------New Mail Function with api------------------- 
              $message = str_replace("#mail_data", $message1, $a_temp_message1); 
                $message1 = str_replace("#Company_name", $from_name, $message); 
                $user_mail = $_POST['email']; 
                  send_mail($message1,$subject,$user_mail,$from_mail,$from_name); 
            //    print'<script>alert ("KKTest Lead successfully added"+'.$user_mail.'/subject'.$subject.'/user email'.$user_mail.'/from mail'.$from_mail.'/name'.$from_name.');</script>';
            //    $email = $_POST['email'];
            //    send_mail($email,$subject,$message1);
            }
            }

            }

            visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Lead Management/Add Lead/Lead Added Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

                print'<script>alert ("Lead successfully added");</script>';  
                     print'<script>window.location="lead.php?p=1"</script>';

            }

          

 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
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
            <li class="active">Add New Lead</li> <?php
}else{
    ?><li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Add New Lead</li><?php
}
                
                ?>   
              
            
          </ol>
        </section>
        <section class="content-header">
          <h1>Add New Lead</h1>
        </section>
        <section class="tab-info">
             <?php 
           $cr_dat =date('Y-m');
            $qrytransv1="select * from lead_info where date(add_date) like '%".$cr_dat."%' and  company='".$_SESSION['company']."'";
            $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
             $rowre1 = mysql_num_rows($rstransv1);
           if(($ac_type =='free') && ($rowre1 >=$lead_lim)){
                echo $ms;		  
           }else{
            $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
            $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
            $rowre = mysql_fetch_assoc($rstransv); 
            if($rowre){
            }
               
            ?>
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add New Lead
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="new_lead_add.php?p=1" class="horizontal-form">
                          <div class="form-body">
                          
                            <!--/row-->
                            <!--<div class="row">-->
                              
                            <div class="box-header">
                                <h3 class="box-title">Basic Information </h3>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(billing purpose)</label>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company"   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                             <?php //if($rowre['greeting'] =='Yes'){ ?> 
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Greeting Alert</label>
                                  <select class="form-control no-border-radius" name="alert">
                                    <option value="">Greeting Alert</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                  </select>
                                </div>
                              </div>
                              <?php //} ?>
                            <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input class="form-control no-border-radius" onkeyup="check_mobile();" required="" placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999" name="contact" id="contact">
                                  <span id="pho_msg"></span>
                                </div>
                              </div>  
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" onkeyup="check_email();"  class="form-control no-border-radius" placeholder="Enter email ID">
                                  <span id="ema_msg"></span>
                                </div>
                            </div>
                            
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date</label>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" autocomplete="off" placeholder="Next Follow Date">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Deal Size</label>
                                  <input class="form-control no-border-radius" type="number" name="dealsize"  autocomplete="off" placeholder="Deal Size">
                                </div>
                              </div>
                            
                            <div class="clearfix"></div>
                           <?php if($rowre['product'] =='Yes'){ ?> 
                            <div class="box-header">
                                <h3 class="box-title">Product / Service Info </h3>
                            </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product" id="product" >
                                    <option value="">Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                              </div>
                            
                           <?php } ?>
                            <!--<div class="clearfix"></div>-->
                             <?php if($rowre['lead'] =='Yes'){ ?> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select Lead Status</label>
                                  <select class="form-control no-border-radius" name="status" id="status" >
                                    <option value="">Select Status</option>
                                    <option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Visited</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>
				  </select>
                                </div>
                              </div>
                             <?php } ?>
                                  <?php if($rowre['lead_status'] =='Yes'){ ?> 
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <input list="source" class="form-control no-border-radius" name="source">
								  <datalist name="source" id="source" >
                                    <?php echo $source_list; ?>
                                  </datalist>
                                </div>
                              </div>
                             <?php } ?>
                              
                             <div class="clearfix"></div>
                            <?php if($rowre['address'] =='Yes'){ ?> 
                            <div class="box-header">
                                <h3 class="box-title">Address Information</h3>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select state</label>
                                <select class="form-control no-border-radius" name="state" id="state" onchange="showCity(this.value)">
                                  <option value="">Select state</option>
                                  <?php echo $state; ?>
                                </select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select City</label>
                                <select class="form-control no-border-radius" name="city" id="city" >
                                  <option value="">Select city</option>
                                  <?php echo $cty; ?>
                                </select>
                              </div>
                            </div>
                            
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" class="form-control no-border-radius" placeholder="Address"></textarea>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark"></textarea>
                            </div>
                            <?php } ?>
                            <div class="clearfix"></div>
                            <?php if($rowre['other_info'] =='Yes'){ 
                                $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                { $ipi++;
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" name="col_<?php echo $row_cat['col_order'];?>"  >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    echo "<option value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="radio" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    }elseif($row_cat['type'] == 'checkbox'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="checkbox" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'textarea'){
                                          ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <textarea class="form-control no-border-radius"  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $row_cat['value'];?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%3==0){
                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                ?> 
                            
                              <?php } ?>
                            <div class="clearfix"></div>
                            <div class="form-actions right" style="text-align:right;">
							<button type="submit" name="submit" class="btn blue no-border-radius"> Add Lead</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                            </div>
							
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	“Add new Lead” tab displays a form to fill lead details to generate auto analytical reports for analysis &amp; follow-up by sales person.
		<br>2.	Goodpickborg requests you to provide accurate lead details so that analytical reports can be useful &amp; must be correct report card of sales/ Marketing Team.
		<br>3.	Make sure that Company/Person Name, contact no &amp; Reporting Date must be entered correctly as it would not be editable once form is submitted.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
           <?php } ?>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  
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
</script>

<?php
} //end of check login if condition
?>