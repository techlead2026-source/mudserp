<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		if (isset($_POST['upload']))
		{ 
		
		$applied_by = $_SESSION['user_id'];
		$status='Submitted to HR Manager';
		$query1="insert into `request_leave`(`type`,`reason`,`s_date`,`e_date`,`manager`,`user_id`,`status`,`company_id`,`leave_shift`,`applied_by`)VALUES('".$_POST['emp_lev']."','".$_POST['lev_com']."','".date('Y-m-d',strtotime($_POST['s_date']))."','".date('Y-m-d',strtotime($_POST['e_date']))."','".$_POST['manager']."','".$_SESSION['user_id']."','".$status."','".$_SESSION['company_id']."','".$_POST['leave_shift']."','$applied_by')";
		//echo "$query1";
		$rstrans = $conn->query($query1);
		print'<script>alert ("Request successfully added");window.location="request.php?p=1";</script>';  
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">REQUEST LEAVE</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>View Requested Leave</h1>
            

            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
				<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">REQUEST LEAVE</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="request.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">LEAVE TYPE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>                                
								  </span>
								  <select class="form-control input-circle-right" name="emp_lev" onchange="getleavetype(this.value)">
									  <option value = "">select Leave Type </option>
									  <option value="Compoff">Compoff</option>
									  <option value="PL">PL</option>
									  <option value="CL">CL</option>
									  <option value="SL">SL</option>
									  <option value="LWP">LWP</option>
									  <option value="PAL">PAL</option>
									  <option value="MAL">MAL</option>
									  <option value="HD-CL">HD-CL</option>
									  
								</select>
                         <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                              
							  </div>
                            </div>
                          </div>
						  
						    <div class="form-group" style="display:none;" id="leave_shift"> 
                            <label class="col-md-4 control-lable text-left">Select Leave Shift</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>                                
								  </span>
								  <select class="form-control input-circle-right" name="leave_shift">
								<option value="">Select Leave Shift</option>
								<option value="1">First Half (Leave)</option>
								<option value="2">Second Half (Leave)</option>
							  
							  </select>
							  </div>
                            </div>
                          </div>
						  
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">REASON FOR LEAVE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_userid" name="lev_com" type="text" placeholder="Enter Reason For Leave" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">FROM DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="startdate" name="s_date" type="text" required autocomplete="off">
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">TO DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="enddate" name="e_date" type="text" id="enddate"   required  autocomplete="off">
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            
                          </div></div>
<!--						  <div class="form-group">
						 <label class="col-md-4 control-lable text-left">CHECK IT</label>
						 <div class="input-group" style="padding-left:50px;">
						 <input type="checkbox" name="manager" value="manager" ><b> If Manager Not Available</b>
						 
						 </div>
						 </div>-->
						  
						 
                         <!--<div class="form-group">
                            <label class="col-md-4 control-lable text-left">NO. OF DAYS</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-envelope-o"></i>
                                </span>
                                <input class="form-control input-circle-right" id="noofdays" name="no_day" type="number" placeholder="Enter No Of days">
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                          </div>-->
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-11">
                                
                                <input type="submit" name="upload" class="btn btn-circle blue" STYLE="WIDTH:150PX;" value="REQUEST LEAVE" onclick="formValidJson()" />
								<input type="reset" STYLE="WIDTH:150PX;" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
					   </div>
                  </div>
                </div>
              </div>
                </li>
                <!-- Add Customer Modal box-->
                <!--- bulk Modal box-->
                
                
				 </form>
                <!---/ bulk Modal box-->
              </ul>
                


        </section>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>View Requested Leave
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-bordered "  >
                         <tr>
						 <th>sno</th>
                      <th>LEAVE TYPE</th>
					               <th>Leave Shift</th>
					  <th>REASON FOR LEAVE</th>
					  <th>FROM DATE</th>
					  <th>TO DATE</th>
					  <th>DAYS</th>
					  <th>Applied Date</th>
					  <th>STATUS</th>
					  <th>MODIFY</th>
						</tr>
						<?php
					
						$qrytrans="select * from `request_leave` where user_id = '".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
							$result1 = $conn->query($qrytrans);
							$total_cus=  $result1->num_rows;
							
															 
							$a = $total_cus;
							$max= ceil($a/15);
							if (isset($_GET['p']))
							   { 
								if ($_GET['p']<1)
									{ $p=1; }
									else{
								$p= $_REQUEST['p']; }}
							else
							   { $p=1; }

							if ($p>=$max)
							   { if ($p==1)
									{ $q=$r=1; }
									
								 else
									{ $q= $p-1;
									  $r= $p;
									}
							   }
							elseif ($p=="1") 
								   { $q= $p;
									 $r= $p;
								   } 
							else 
							   { $q= $p-1;
								 $r= $p;
							   }

							$s=($p-1)*15;
							$t=($r*15);
						
						$qrytrans="select * from `request_leave` where user_id = '".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."' order by id limit $s,15";
					     //echo $qrytrans;
						 $rstrans = $conn->query($qrytrans);
					$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
								
							    $startdate=strtotime($rowtrans['s_date']);
							   $enddate=strtotime($rowtrans['e_date']);
							   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
							   
							   if (!empty($rowtrans['leave_shift'])) {

    if ($rowtrans['leave_shift'] == '1') {
        $shift_type = 'First Half';
    } elseif ($rowtrans['leave_shift'] == '2') {
        $shift_type = 'Second Half';
    } else {
        $shift_type = '--';
    }

} else {
    $shift_type = '--';
}
								
								$name = $rowtrans['name'];
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
							    echo '<td>'.$rowtrans['type'].'</td>';
								 echo '<td>'.$shift_type.'</td>';
								echo '<td>'.$rowtrans['reason'].'</td>';
						        echo '<td>'.$rowtrans['s_date'].'</td>';
								echo '<td>'.$rowtrans['e_date'].'</td>';
								echo '<td>'.$no_of_days.'</td>';
								if($rowtrans['created_at'] != '' && $rowtrans['created_at'] != '0000-00-00 00:00:00'){
									echo '<td>'.date('Y-m-d',strtotime($rowtrans['created_at'])).'</td>';
								}else{
									echo '<td>-</td>';
								}
									
								
								echo '<td>'.$rowtrans['status'].'</td>';
								if(($rowtrans['status'] =='approved') || ($rowtrans['status'] =='rejected')) { echo "<td>Not Allowed</td>"; } else{
								 echo '<td><a title="Modify" href="review.php?id='.$rowtrans["id"].'&action=review"> <i class="DTTT_button_small fa fa-pencil"></i></a></td>';
                                                                }

								echo '</tr>';
								$i++;
							}
							?>
						</table>
                    </div>
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                           <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>               
						</div>
                      </div>
                      <div class="col-md-7 col-sm-12">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                             <?php
							$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
							$pag='p='.$_REQUEST['p'];
							$lop=$_REQUEST['p']-1;
							$pop=$_REQUEST['p']+1;
							$amla='p='.$lop;
							$amlp='p='.$pop;
							$frt ='p=1';
							$lst='p='.$max;

							echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
							if ($_REQUEST['p']>1)
							{ 

							echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
							}
							for($i=1; $i<=$max; $i++)
							{ 
								 if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
								  {
								$pag='p='.$_REQUEST['p'];
								  $aml='p='.$i;
								  if($i==$_REQUEST['p'])
								  {
								  $active='active';
								  }
								  else{$active='';}
								 echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
								  echo $i;
								  
								  echo "</a></li>";
								}
							}

							if ($_REQUEST['p']<$max)
							{ 
							echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
							}

							 echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

							?>
                        </div>
                      </div>
					  
                  </div>
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
<?php 
 include_once("footer.php"); 
 ?>
 <script>
$(function() {
 
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#enddate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#enddate').datepick();
});

  function getleavetype(leave_type){
	  //alert(leave_type);
	 
	 if(leave_type === 'HD-CL'){
        document.getElementById('leave_shift').style.display = 'block';
    }else{
        document.getElementById('leave_shift').style.display = 'none';
    }
    }
</script>
 <!--------------------starts : SELET  --------------->
<!--<script src="plugins/ang/select/select2.full.min.js"></script>-->
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
<!-- cdn for modernizr, if you haven't included it already -->
<!--<script src="http://cdn.jsdelivr.net/webshim/1.12.4/extras/modernizr-custom.js"></script>-->
<!-- polyfiller file to detect and load polyfills -->
<!--<script src="http://cdn.jsdelivr.net/webshim/1.12.4/polyfiller.js"></script>-->
<!--<script>
  webshims.setOptions('waitReady', false);
  webshims.setOptions('forms-ext', {types: 'date'});
  webshims.polyfill('forms forms-ext');
</script>-->
<!--
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/themes/smoothness/jquery-ui.css" />
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/jquery-ui.min.js"></script>
 <script>
$(document).ready(function(){
    var $datepicker1 =  $( "#startdate" );
    var $datepicker2 =  $( "#enddate" );
    $datepicker1.datepicker();
    $datepicker2.datepicker({
         onClose: function() {
            var fromDate = $datepicker1.datepicker('getDate');
            var toDate = $datepicker2.datepicker('getDate');
            // date difference in millisec
            var diff = new Date(toDate - fromDate);
            // date difference in days
            var days = diff/1000/60/60/24;
 			 $("#noofdays").val(days);
            //alert(days);
        }
    });
});
</script>
-->
 
<?php 
   //----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
}  ///----------- Main Closing of chklgn
?>
 