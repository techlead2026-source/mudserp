<!DOCTYPE html>
<?php

include_once('chklogin.php');
ignore_user_abort(true);
set_time_limit(0);

if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  $temp_list = '';
  $temp_data = '';
  if ($_REQUEST['temp_id'] != '') {
    $temp_sno = $_REQUEST['temp_id'];
    $comp_list = array('0', $_SESSION['company_id']);
    $comp_li = implode("','", $comp_list);
    // die;

    // $qrytransv="select * from sms_templates where  sno =$temp_sno and comp_id in ('".$comp_li."')"; 
    //  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    //  while($rowre = mysql_fetch_assoc($rstransv))
    //    {
    //    $temp_data= $rowre['content']; 
    //    } 
  }

  $customer_list = '';
  $qrytransv = "select * from customer where contact!='' and company_id='" . $_SESSION['company_id'] . "'";
  //        $qrytransv="select  person_name,email from lead_info where company='".$_SESSION['company']."' group by email";
  $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
  while ($rowre = mysql_fetch_assoc($rstransv)) {
    $customer_list .= '<option value="' . $rowre['contact'] . '">' . $rowre['name'] . '</option> ';
  }
  $qry_comp = "select * from company_config_setting where comp_id='" . $_SESSION['company_id'] . "'";
  $rs_comp = mysql_query($qry_comp, $db) or die(mysql_error($db));
  while ($rowr = mysql_fetch_assoc($rs_comp)) {
    $sender = $rowr['sender_id'];
    $password = $rowr['password'];
    $username = $rowr['user_id'];
    $api = $rowr['api_url'];
  }
  if (isset($_POST['submit'])) {
    $from_name = $_SESSION['company'];
    $from_mail = $_POST['f_email'];
    $subject = $_POST['subject'];
    $message = $_POST['editor1'];  

                                if (isset($_POST['count'])) {
                                            if ($_POST['count'] < 1) {
                                                    $p = 1;
                                                } else {
                                                    $p = $_POST['count'];
                                                }
                                            } else {
                                                $p = 1;
                                            }


                                            if ($p >= $max) {
                                                if ($p == 1) {
                                                    $q = $r = 1;
                                                } else {
                                                    $q = $p - 1;
                                                    $r = $p;
                                                }
                                            } elseif ($p == "1") {
                                                $q = $p;
                                                $r = $p;
                                            } else {
                                                $q = $p - 1;
                                                $r = $p;
                                            }

                                            $s = ($p - 1) * 100;
                                            $t = ($r * 100);
      $stage = "stage".$_POST['stage'];

      if ($_POST['stage'] == "1") {
        $Pending = "Documents_Pending_Stage1";
      }else{
      $Pending = "stage_".$_POST['stage']."_pending";
      }


$qrytransv ="select * from stage_master_status where ".$stage." = '" . $_POST['status'] . "'   and company_id='" . $_SESSION['company_id'] . "'  limit 1";                 
		
      // $qrytransv = "SELECT cust_id, cust_email 
              // FROM stage_master_status 
              // WHERE company_id = '" . $_SESSION['company_id'] . "' 
              // GROUP BY cust_email";   
      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      // print_r($qrytransv);
      // die;
	  $count = 0;
      while ($rowre = mysql_fetch_assoc($rstransv)) {
      $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2); 

       $qrytransv = "select * from stage_email_template where template_name = '" . $_POST['temp_id'] . "'  ";
      $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
      $get_template = mysql_fetch_assoc($rstransv1);

       if(strlen($get_script_name['sub_ticket'] > 3)){
            $ticket = $get_script_name['sub_ticket'];
      }else{
        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
      }


// $date = date('Y-m-d');
 $vars = array(
  '{$ticket_id}'       => $ticket,
  '{$company_name}'        => $get_script_name['name_of_script'],
  '{$stage_status}'        => $_POST['stage'],
  '{$name}'        => $get_script_name['subject'],
  '{$stage_status_1}'        => $rowre['stage1'],
  '{$stage_status_2}'        => $rowre['stage2'],
  '{$stage_status_3}'        => $rowre['stage3'],
  '{$stage_status_4}'        => $rowre['stage4'],
  '{$stage_status_5}'        => $rowre['stage5'],
  '{$stage_status_6}'        => $rowre['stage6'],
  '{$stage_status_7}'        => $rowre['stage7'],
  '{$srn_number}'        => $rowre['srn_number'],
  '{$POD}'        => $rowre['POD'],
  '{$Date}'        => $rowre['delivered'],
  '{$document_pending}'        => $rowre[$Pending],
);

    $message =  strtr($get_template['text'],$vars);

     // $to_email = $rowre['cust_email'];
    // $to_email = 'sanyokta@borgerp.com';
     $to_email = 'techsupport1@muds.co.in';
    // $to_email = 'devanshuagrawal0@gmail.com';  
    $from_email = 'customercare@muds.co.in';
    $company1 = $_SESSION['company_id'];
    $subject = $get_template['subject'];

     
 
                $created_date = date('Y-m-d');
				
                $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".mysql_real_escape_string($rowre['cust_id']) ."' , user_id = '".mysql_real_escape_string($_SESSION['user_id'])."' ,date = '".$created_date."', type = '" . mysql_real_escape_string($_POST['temp_id']). "' , status = 'Pending' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' ,subject='".mysql_real_escape_string($subject)."', message = '".mysql_real_escape_string($message)."' , mail_status = 0 ";
                // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db)); 

				  

	leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
	$count++;
     }
		 

    visited($_SERVER['REMOTE_ADDR'], 'Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	print'<script>alert ("'.$count.' Emails Queued successfully");</script>'; 
    echo "<script language=javascript>window.location = 'send_email_sms_new.php'</script>";
  
  }   
  $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
            $rscat = mysql_query($qrycat) or die (mysql_error($db));
            $cat='';
            while($rowcat = mysql_fetch_assoc($rscat))
                    {
              $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
            }

            $qrytra="select distinct assign_to from lead_info where company='".$_SESSION['company']."' $sqlQlfed order by assign_to";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
      $assign_to='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
      $assign_to.='<option value="'.$rst['assign_to'].'">'.$rst['assign_to'].'</option>';
      }
    




  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->
  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
        <li class="active">Compose Messages</li>
      </ol>
    </section>
    <section class="content-header">
      <h1>Compose Messages</h1>
    </section>

    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Email Messages

                  </div>
                  <!--  <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px;"><strong>Available SMS Balance : <?php echo $sms_bal; ?></strong></p></div> -->
                  <script>
                    function change_type() {
                      var cus_type = document.getElementById("send_type").value;
                      if (cus_type == 'lead') {
                        $('#lead_customer').show();
                         $('#product_s').show();
                        $('#product').show();
                        $('#assign_to').show();
                        $('#count').show();
                        $('#list_customer').hide();
                      } else if (cus_type == 'customer') {
                        $('#list_customer').show();
                        $('#lead_customer').hide();
                        $('#product_s').hide();
                        $('#produc').hide();
                        $('#assign_to').hide();
                        $('#count').hide();
                      } else {
                        $('#list_customer').show();
                        $('#lead_customer').show();
                      }
                    }
                  </script>
                  <!--                          <div class="pull-right">
                              
                          </div>-->
                </div>
                <div class="portlet-body form">
                  <!-- BEGIN FORM-->
                  <form enctype="multipart/form-data"  action="send_email_sms_new.php" class="horizontal-form" method="post">
                    <input type="text" name="temp_id" value="ROS Weekly Update">
                    <div class="form-body">
                      <div class="row">

                      </div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/css/bootstrap-select.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/js/bootstrap-select.js"></script>
                      <div class="row">
                       
                                                  

                         <div class="col-md-4" id="lead_customer">
                          <div class="form-group">
                            <label class="control-label">Select Data Range</label>
                            <select name="count" id="count" class="form-control no-border-radius" >
								  <option value="">Select Data Range</option>
								  <option value="1">0 - 100</option>
								  <option value="2">100 - 200</option>
								  <option value="3">200 - 300</option>
								  <option value="4">300 - 400</option>
								  <option value="5">400 - 500</option>
								  <option value="6">500 - 600</option>
								  <option value="7">600 - 700</option>
								  <option value="8">700 - 800 </option>
								  <option value="9">800 - 900</option>
								  <option value="10">900 -1000</option>
								  <option value="11">1000 -1100</option>
								<option value="12">1100 -1200</option>
								<option value="13">1200 -1300</option>
								<option value="14">1300 -1400</option>
								<option value="15">1400 -1500</option>
								<option value="16">1500 -1600</option>
								<option value="17">1600 -1700</option>
								<option value="18">1700 -1800</option>
								<option value="19">1800 -1900</option>
								<option value="20">1900 -2000</option>
								<option value="21">2000 -2100</option>
								<option value="22">2100 -2200</option>
								<option value="23">2200 -2300</option>
								<option value="24">2300 -2400</option>
								<option value="25">2400 -2500</option>
								<option value="26">2500 -2600</option>
								<option value="27">2600 -2700</option>
								<option value="28">2700 -2800</option>
								<option value="29">2800 -2900</option>
								<option value="30">2900 -3000</option>
                           <!--    <option>Quotation Sent</option>
                              <option>Junk Lead</option>
                              <option>Lost Lead</option> -->

                            </select>
                          </div>
                        </div>


                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Status</label>
                            <select name="status" id="status" class="form-control no-border-radius" >
                        <option value="">Select status</option>
                        <option value="CUSTOMER PENDING">Customer Pending</option>
                        <option value="">------</option>
                            </select>
                          </div>
                        </div>

                         <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Stage</label>
                            <select name="stage" id="stage" class="form-control no-border-radius" >
							  <option value="">Select stage</option>
							  <option value="1">Stage 1</option>
							  <option value="2">Stage 2</option>
							  <option value="3">Stage 3</option>
							  <option value="4">Stage 4</option>
							  <option value="5">Stage 5</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="form-actions right" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue no-border-radius"> Send SMS</button>
                          <button type="reset" class="btn default no-border-radius">Reset</button>
                        </div>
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
              <div class="box-body">
                1. This option plays great role to retain or maintain customers &amp; remain connected with old prospects who were not got converted.
                2. Enterprise can share new product info/festival wishes etc to listed prospects.
              </div>
            </div>
          </div>
        </div>
        <!-- /Important Note about page -->
      </div>
    </section>
  </div>
  <script>
    sms_cnt();
    $(document).ready(function() {
      $('#temp_data').keyup(function() {
        var msg = '';
        var sms1 = 0;
        sms_cnt();

      });
    });

    function sms_cnt() {
      var str = document.getElementById("temp_data").value;
      $.post('text_sms_count.php', {
        smstext: str
      }, function(result) {
        msg = result.sms_len;
        sms1 = result.msg_count;
        if (msg > 0) {
          $('#char_count1').html('<i class="fa fa-font"></i> ' + msg);
          $('#sms_count1').html('<i class="fa fa-envelope"></i> ' + sms1);
        } else {
          $('#char_count1').html('<i class="fa fa-font"></i> 0');
          $('#sms_count1').html('<i class="fa fa-envelope"></i> 1');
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
  <!--    <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>-->
  <!----------------------- End : Your page Content ----------------------->
  <?php include_once("footer.php"); ?>
<?php
}

?>