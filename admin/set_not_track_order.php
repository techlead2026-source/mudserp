<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send Mail/Compose Welcome Note Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


if(!empty($_GET['del'])){
  $qrytransv="DELETE FROM `user_lead_track_order` WHERE company='".$_SESSION['company']."' AND id = '".$_GET['del']."' AND type='Email'";
  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
  print'<script>alert ("Track Order Status Delete successfully");</script>';
}
	  
if (isset($_POST['submit'])){
		$qrytransv="select id from user_lead_track_order where company='".$_SESSION['company']."' AND status = '".$_POST['status']."' AND type='Email'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0){
	    print'<script>alert ("Status Already saved successfully");</script>'; 
	  } else {
	    $qryupdate = "insert into user_lead_track_order (status, message, type, company) values('".mysql_real_escape_string($_POST['status'])."','".mysql_real_escape_string($_POST['message'])."', 'Email', '".mysql_real_escape_string($_SESSION['company'])."')";
	    $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  
	  if(isset($result)){
      print'<script>alert ("Track Order Email Note saved successfully");</script>';  
	  } else {
		  print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}

 
	
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			    <li><a href="#">Set Notification Email</a></li>
          <li class="active">Track Order Email</li> 
          </ol>
        </section>
        <section class="content-header">
          <h1>Track Order Email</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  
                  <li class="">
                    <a href="set_notification_email.php">Greeting Email(New Lead)</a>
                  </li>
                  <li class="">
                    <a href="welcome_note.php">Compose Welcome Note</a>
                  </li>
                  <li class="active">
                    <a href="set_not_track_order.php">Track Order Email</a>
                  </li>
                  
                </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Track Order Email
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="set_not_track_order.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                                 
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Status </label>
                                    <select class="form-control select2" name="status">
                                      <?php 
                                      $qrycat1="select * from custom_track_order_status where company_id='".$_SESSION['company_id']."'";
                                      $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                                      $lead_st='';
                                      $lead_field='';
                                      while($row_cat1 = mysql_fetch_assoc($rscat1)){  
                                        $lead_field = $row_cat1['field_name'];
                                        $df =  json_decode($row_cat1['status_data']);
                                        foreach($df as $re){
                                          echo "<option value='$re'>$re</option>";
                                        }
                                      }
                                      ?>
                                    </select>
                                  </div>
                                </div>

                                
                            </div><!--/row-->
							  
							  
							  
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Message</label>
								                  <textarea class="ckeditor" name="message" cols="4" rows="2" placeholder="Message"></textarea>
                                </div>
                              </div>
                              
							</div><!--/row-->
                            
                           
                            <div class="row">
                              <div class="col-md-12">
                            <!--<div class="form-actions right" style="text-align:right;">-->
                              <button type="submit" name="submit" class="btn blue no-border-radius">Save Track Order Email</button>
                            <!--<button type="reset" class="btn default no-border-radius">Reset</button>-->
                              <!--</div>-->
                          </div>
                          </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>

                  <!-------=========------>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Track Order Email List
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        
                          <div class="form-body">
                            <div class="table-scrollable">
                              <table class="table table-hover">
                                  <tbody>
                                    <tr> 
                                      <th>Status</th>
                                      <th>Message</th>
                                      <th width="1">Action</th>
                                  </tr>
<?php
$qrytransv="select * from user_lead_track_order where company='".$_SESSION['company']."' AND type='Email'";
$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
while($rowtransv1 = mysql_fetch_assoc($rstransv)){  
?>
                                  <tr>
                                    <td><?=$rowtransv1['status'];?></td>
                                    <td><?=$rowtransv1['message'];?></td>
                                    <td><a onclick="return confirm('Are you sure you want to delete this item?');" href="set_not_track_order.php?del=<?=$rowtransv1['id'];?>" class="btn btn-default btn-xs" title="Delete"><i class="fa fa-trash"></i></a></td>
                                  </tr>  
<?php } ?>                    
                                </tbody>
                              </table>
                            </div>
                          </div>
                      </div>
                    </div>
                  </div>
                  <!--------===========---------->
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
    <span class="text-danger">1.	<b>order_id</b> and <b>status_name</b> are the reserved keyword to fetch dynamic data. Please use these keyword to get dynamic Data.</span>
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
        </section>
      </div>
	  <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>

