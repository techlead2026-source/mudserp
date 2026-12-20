<!DOCTYPE html>
<?php

include_once('chklogin.php');

// print_r($_SESSION);
// die;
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

  //                  =================
  function sms_len($message)
  {
    $sms_cou = (int) strlen($message); //mb_strlen($message); 
    $sms_count = $sms_cou / 160;
    if ($sms_cou <= 160) {
      $sms_count1 = 1;
    }
    if ($sms_cou > 160 && $sms_cou <= 50000) {
      $sms_count1 = ceil($sms_cou / 153);
    }
    return $sms_count1;
  }
  //                  =================
  $customer_list = '';
  $qrytransv = "select * from customer where converter ='".$_SESSION['user']."' and company_id='" . $_SESSION['company_id'] . "'";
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

    // print_r($_POST);
    // die;

    if ($_POST['customer'] != '') {
      $total_len = 0;
      $qrytransv = "select * from customer where contact like '" . $_POST['customer'] . "' and contact !='' and company_id='" . $_SESSION['company_id'] . "'";

      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      while ($rowre = mysql_fetch_assoc($rstransv)) {

        if ($_REQUEST['temp_id'] == "") {
          header("Location: select_whatsaap_template.php");
        }
        if(!empty($_FILES)){
                            $filename = $_FILES["choosefile"]["name"];
                           $tempname = $_FILES["choosefile"]['tmp_name'];
                           $folder = "image/".$filename;
                           if (move_uploaded_file($tempname, $folder)) {
                                  echo "<h3>  Image uploaded successfully!</h3>";
                            } else {
                                  echo "<h3>  Failed to upload image!</h3>";
                              }
                          }
                          else{
                            $filename = "";
                          }
        $get_image = 'https://mudserp.co.in/user/image/'.$filename;

        $data = array(
          'name' => $_REQUEST['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            // "http://mudserp.co.in//admin/profile_logo/Final%20Muds%20Logo.jpg"
            $get_image
          ],
          'bodyValues' => [
            $_POST['editor1']
          ]
        );
        $data = array(
          'countryCode' => '+91',
          // 'phoneNumber' => '8708114568',
          'phoneNumber' => $rowre['contact'],

          'callbackData' => 'Saurav',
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
          // 'Content-Type: application/x-www-form-urlencoded',
          'Authorization: Basic Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo='
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        $json = json_decode($response, TRUE);
        if ($json['result'] == "") {
          echo '<script>alert("Please Valid Template ")</script>';
        }
      }
    } else {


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
                                            

      $qrytransv = "select * from lead_info where status = '" . $_POST['status'] . "' and product = '" . $_POST['product'] . "' and assign_to = '" . $_POST['assign_to'] . "'  and company='" . $_SESSION['company'] . "' limit $s,  100 ";


      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));


        // print_r(mysql_fetch_assoc($rstransv));

        // die;

      while ($rowre = mysql_fetch_assoc($rstransv)) {



      $date = date('Y-m-d h-i-sa');
  
         $qryupdate = "insert into tbl_whatsaap_bulk_msg_send_check (company_id, lead_info_id, cruent_date,temp_id,status,message,user_id,name,contact) values('".mysql_real_escape_string($rowre['company'])."','".mysql_real_escape_string($rowre['sno'])."', '".$date."', '".mysql_real_escape_string($_REQUEST['temp_id'])."','0', '".mysql_real_escape_string($_REQUEST['editor1'])."','".$_SESSION['user_id']."','".$rowre['person_name']."','".$rowre['contact']."')";
      $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
      }
        // print_r($result);


    }

    // wget "https://mudserp.co.in/whatsapp_bulk_data_send.php"

// $turl = '';
// $mailss='wget https://mudserp.co.in/whatsapp_bulk_data_send.php -O';
// exec( $mailss );

/*
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://mudserp.co.in/admin/whatsapp_bulk_data_send.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
curl_setopt($ch, CURLOPT_USERPWD, "user:pass");
$result = curl_exec($ch);
curl_close($ch);
*/

/*
$mailss='wget https://mudserp.co.in/admin/whatsapp_bulk_data_send.php > /dev/null &';
exec( $mailss );
*/
/*
$turl = "https://mudserp.co.in";
$po=1;

$mailss='wget '.$turl.'/admin/whatsapp_bulk_data_send.php?id='.$po.' > /dev/null &';
exec( $mailss );
*/


// echo file_get_contents("https://mudserp.co.in/admin/whatsapp_bulk_data_send.php");



    visited($_SERVER['REMOTE_ADDR'], 'Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  //header("Location: send_whatsapp_sms_redirect.php");

  }

  $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
            $rscat = mysql_query($qrycat) or die (mysql_error($db));
            $cat='';
            while($rowcat = mysql_fetch_assoc($rscat))
                    {
              $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
            }



            $qrytra="select distinct assign_to from lead_info where assign_to = '".$_SESSION['user']."'  and  company='".$_SESSION['company']."' $sqlQlfed order by assign_to";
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
                    <i class="fa fa-gift"></i>Whatsapp Messages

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
                  <form action="send_whatsapp_sms.php" enctype="multipart/form-data" class="horizontal-form" method="post">
                    <input type="hidden" name="temp_id" value="<?php echo $_REQUEST['temp_id'] ?>">
                    <div class="form-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label">Select Messaging List Type</label>
                            <select id="send_type" onchange="change_type();" class="form-control no-border-radius">
                              <option value="">Select Messaging List Type</option>
                              <option value="lead">Lead List Only</option>
                              <option value="customer">Customer List Only</option>
                            </select>
                          </div>
                        </div>

                      </div>
                      <div class="row">
                        <div class="col-md-4" id="list_customer">
                          <div class="form-group">
                            <label class="control-label">Select Customer</label>
                            <select name="customer" id="customer" class="form-control no-border-radius">
                              <option value="">Select Customer</option>
                              <option value="%">To Entire Customer List</option>
                              <?php echo $customer_list; ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4" id="lead_customer">
                          <div class="form-group">
                            <label class="control-label">Select Lead Status</label>
                            <select name="status" id="status" class="form-control no-border-radius">
                             <!--  <option value="">Select Lead Customer</option>
                              <option value="%">To Entire Leads List</option>
                              <option>New Lead</option>
                              <option>Not contacted</option>
                              <option>Not interested</option>
                              <option>Contacted</option>
                              <option>Confirm</option>
                              <option>Possible</option>
                              <option>Attempted to contact</option>
                              <option>To be Contacted later</option>
                              <option>Quotation Sent</option>
                              <option>Junk Lead</option>
                              <option>Lost Lead</option> -->


                              <option value="%%">Status</option>
                
                                  <?php
                                        function k_lead_setting_status($db, $company_id)
                                        {
                                            $data = "";
                                            $lea_box = 'Yes';
                                            $qrytransv = "select * from sales_setup where company_id='" . $company_id . "'";
                                            $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
                                            $rowre = mysql_fetch_assoc($rstransv);
                                            $data_additional_information = '';
                                            if ($rowre['sales_setup_custom'] == 'Activate') {
                                                if ($rowre['lead_status'] == '3') {
                                                    $lea_c = 'Required';
                                                } else if ($rowre['lead_status'] == '5') {
                                                    $lea_c = 'Required';
                                                } else if ($rowre['lead_status'] == '4') {
                                                    $lea_edi = 'readonly';
                                                } else if ($rowre['lead_status'] == 'No') {
                                                    $lea_box = 'No';
                                                }
                                                $data = $lea_box;
                                            } else {
                                                $data = 'No';
                                            }
                                            return $data;
                                        }
                                        function k_lead_status_custom($db, $company_id)
                                        {
                                            $qrycat1 = "select * from custom_lead_status where company_id='" . $company_id . "'";
                                            $rscat1 = mysql_query($qrycat1) or die(mysql_error($db));
                        /*$lead_st = '<option value="New Lead">New Lead</option> 
                            <option value="Converted">Converted</option> 
                            <option value="Visited">Visited</option>';*/
                            $lead_st ="";
                        $lead_field = '';
                                            while ($row_cat1 = mysql_fetch_assoc($rscat1)) {
                                                $lead_field = $row_cat1['field_name'];
                                                $df =  json_decode($row_cat1['status_data']);
                                                foreach ($df as $re) {
                                                    $lead_st .= "<option value='$re'>$re</option>";
                                                }
                                            }
                                            return $lead_st;
                                        }
                                        $company_id = $_SESSION['company_id'];
                                        $cs_lead = k_lead_setting_status($db, $company_id);
                                        var_dump($cs_lead);
                                        if ($cs_lead == 'Yes') {
                                            echo k_lead_status_custom($db, $company_id);
                                        } else {
                                            ?>
                                    <option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>
                                    <?php }  ?>

                            </select>
                          </div>
                        </div>
                          <div class="col-md-4" id="product_s">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" <?php echo $pro_c;?> onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                          </div>
                          <div class="col-md-4">
                                <div class="form-group" id="produc">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product"  id="product" >
                                    <option value="">Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                          </div>
                           <div class="col-md-4">
                                <div class="form-group" style="padding: 0 4px 0 0"> <label class="control-label">Select Assign To</label>
                                    <select name="assign_to" id="assign_to" class="form-control" placeholder="Assigned To">
                                      <option value="%%">Assigned To</option><?php echo $assign_to ?></select>
                                </div>
                            </div>

                         <div class="col-md-4" id="lead_customer">
                          <div class="form-group">
                            <label class="control-label">Select Data Range</label>
                            <select name="count" id="count" class="form-control no-border-radius" required>
                              <option value="">Select Data Range</option>
                              <option value="1">0 - 100</option>
                              <option value="2">100 - 200</option>
                              <option value="3">200 - 300</option>
                              <option value="4">300 - 400</option>
                              <option value="5">400 - 500</option>
                              <option value="6">50- - 600</option>
                              <option value="7">600 - 700</option>
                              <option value="8">700 - 800 </option>
                              <option value="9">800 - 900</option>
                              <option value="10">900 -1000</option>
                           <!--    <option>Quotation Sent</option>
                              <option>Junk Lead</option>
                              <option>Lost Lead</option> -->

                            </select>
                          </div>
                        </div>





                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Sender ID</label>
                            <input type="email" name="f_email" readonly="" value="<?php echo $sender; ?>" class="form-control no-border-radius" placeholder="Sender ID" required>
                          </div>
                        </div>
                      </div>




                      <div class="row">
                        <div class="col-md-12">
                          <div class="form-group">
                            <label class="control-label">Compose Text Message </label>
                            <textarea required class="form-control" rows="7" id="temp_data" name="editor1"><?php echo $temp_data; ?></textarea>
                          </div>
                          <div class="btn-group btn-group-xs text-left" id="cnt1">
                            <button type="button" id="char_count1" class="btn btn-default"><i class="fa fa-font"></i> 0</button>
                            <button type="button" id="sms_count1" class="btn btn-default"><i class="fa fa-envelope"></i> 1</button>
                          </div>

                        </div>

                      </div>
                      <!--/row-->
 <input  type="file" name="choosefile"  />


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