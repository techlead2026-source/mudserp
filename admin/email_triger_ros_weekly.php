<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
   
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 


              if (isset($_POST['submit'])) {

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

                                            $s = ($p - 1) * 500;
                                            $t = ($r * 500);




          // $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET'  limit $s,  500 ";
          $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET'  limit 5 ";
                     $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));

      while ($rowre = mysql_fetch_assoc($rstransv)) {

          $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2); 
              if($get_script_name['sub_ticket'] == " A"){
                $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
            
      }else{
        $ticket = $get_script_name['sub_ticket'];
      }

 
               $qrytransv = "select * from stage_email_template where template_name = 'ROS weekly Update'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    $get_template = mysql_fetch_assoc($rstransv1);
              // $date = date('Y-m-d');
               $vars = array(
                '{$ticket_id}'       => $ticket,
                '{$company_name}'        => $get_script_name['name_of_script'],
                '{$stage_status}'        => $rowre['stage'],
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
              );

                  $message =  strtr($get_template['text'],$vars);
                  
                  $subject =  strtr($get_template['subject'],$vars);
                // $to_email = $rowre['cust_email'];
                   // $to_email = 'saurabdahiya870@gmail.com';
                  $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];
                    leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
        }


      
                
                
     }




    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard

              <?php if (!empty($_SESSION['message'])) {
                
     echo '<script>alert("Please Valid Template ")</script>';
    unset($_SESSION['message']);
}
?>

            </a></li>
    <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
      <li class="active">Email Messages</li>
                        
          </ol>
        </section>
        <section class="content-header">
          <h1>Email Messages</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Compose Messages
                          </div>
                         
                        </div>
                          
                     
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="email_triger_ros_weekly.php" class="horizontal-form" method="POST">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Limit</label>
                                    <select name="count" class="form-control no-border-radius">
                                         <option value="">Select Data Range</option>
                  <option value="1">0-500</option>
                      <option value="2">500-1000</option>
                      <option value="3">1000-1500</option>
                      <option value="4">1500-2000</option>
                      <option value="5">2000-2500</option>
                      <option value="6">2500-3000</option>
                      <option value="7">3000-3500</option>
                      <option value="8">3500-4000</option>
                      <option value="9">4000-4500</option>
                      <option value="10">4500-5000</option>
                      <option value="11">5000-5500</option>
                      <option value="12">5500-6000</option>
                      <option value="13">6000-6500</option>
                      <option value="14">6500-7000</option>
                      <option value="15">7000-7500</option>
                      <option value="12">7500-8000</option>
                                       
                                    </select>
                                   <!--  <input type="text" name="temp_id" class="form-control no-border-radius"> -->
                                </div>
                              </div>
                               
                              </div>
                            
         
                            
                           
                            <div class="row">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Next</button>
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
    <div class="box-body" >
    1.  This option plays great role to retain or maintain customers &amp; remain connected with old prospects who were not got converted.
    <br>2.  Enterprise can share new product info/festival wishes etc to listed prospects.
    </div>
    </div>
    </div>
    </div>
    <!-- /Important Note about page --> 
      </div>
        </section>
      </div>
 <?php include_once("footer.php"); ?>
 <?php
}

   ?>