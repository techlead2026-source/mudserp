<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
        function sendsms_inventory($user_phone,$cu_msg,$user_api)
        {
           $number = urlencode($user_phone);
           $msg = urlencode($cu_msg); 
           $api = str_replace("[@number]",$number,$user_api);
           $api = str_replace("[@msg]",$msg,$api);

           $url2=$api;
           $aa=file_get_contents($url2);
        }
		if (isset($_POST['upload']))
		{
      
      $date1=date('Y-m-d',strtotime($_POST['s_date']));
      $date2=date('Y-m-d',strtotime($_POST['e_date']));
      // leave date develop new
      $month_from = date('m',strtotime($date1));
			$month_to = date('m',strtotime($date2));
			$year_from = date('Y',strtotime($date1));

			if($month_from==$month_to){
				$query1="insert into `request_leave`(`user_id`,`type`,`reason`,`s_date`,`e_date`,`manager`,`company_id`,`leave_shift`)VALUES('".$_POST['empcode']."','".$_POST['emp_lev']."','".$_POST['lev_com']."','".$date1."','".$date2."','".$_POST['manager']."','".$_SESSION['company_id']."','".$_POST['leave_shift']."')";
				$rstrans = $conn->query($query1);
			}else{
				
				$last_day_from= date("Y-m-t", strtotime($date1));
				$f_date_to=$year_from.'-'.$month_to.'-01';

				$query1="insert into `request_leave`(`user_id`,`type`,`reason`,`s_date`,`e_date`,`manager`,`company_id`,`leave_shift`)VALUES('".$_POST['empcode']."','".$_POST['emp_lev']."','".$_POST['lev_com']."','".$date1."','".$last_day_from."','".$_POST['manager']."','".$_SESSION['company_id']."','".$_POST['leave_shift']."')";
				$query2="insert into `request_leave`(`user_id`,`type`,`reason`,`s_date`,`e_date`,`manager`,`company_id`,`leave_shift`)VALUES('".$_POST['empcode']."','".$_POST['emp_lev']."','".$_POST['lev_com']."','".$f_date_to."','".$date2."','".$_POST['manager']."','".$_SESSION['company_id']."','".$_POST['leave_shift']."')";
				// $query1="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				// VALUES('".$_POST['lev_com']."','".$date1."','".$last_day_from."','".$_SESSION['company_id']."')";
				// $query2="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				// VALUES('".$_POST['lev_com']."','".$f_date_to."','".$date2."','".$_SESSION['company_id']."')";
				$rstrans = $conn->query($query1);
				$rstrans = $conn->query($query2);
			}
	
    //  $query1="insert into `request_leave`(`user_id`,`type`,`reason`,`s_date`,`e_date`,`manager`,`company_id`)VALUES('".$_POST['empcode']."','".$_POST['emp_lev']."','".$_POST['lev_com']."','".date('Y-m-d',strtotime($_POST['s_date']))."','".date('Y-m-d',strtotime($_POST['e_date']))."','".$_POST['manager']."','".$_SESSION['company_id']."')";
		// //echo "$query1";
		// $rstrans = $conn->query($query1);

 // leave date develop new end

                $startdate=strtotime(date('Y-m-d',strtotime($_POST['s_date'])));//strtotime($rowtrans['s_date']);
                $enddate=strtotime(date('Y-m-d',strtotime($_POST['e_date'])));//strtotime($rowtrans['e_date']);
                $no_of_days2=($enddate-$startdate)/(60*60*24)+1;
                $qry_maxid="select max(id) as max_lid from request_leave";
                $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                $row_maxid=mysql_fetch_array($rs_maxid);
                $leave_id=$row_maxid['max_lid'];

                $qrytra1="select * from employee where eid='".$_POST['empcode']."' and company='".$_SESSION['company']."'" ;    
                $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
                while($rst1 = mysql_fetch_assoc($rstr1))
                { 
                   $emp_id =$rst1['sno'];
                }  
                if($emp_id) {
                    $company_id = $_SESSION['company_id'];
                    $cl = $pl = $sl = $lwp = $pal = $mal =0;
                    if($_POST['emp_lev'] =='CL'){ $cl =$no_of_days2; } 
                    if($_POST['emp_lev'] =='PL'){ $pl =$no_of_days2; } 
                    if($_POST['emp_lev'] =='SL'){ $sl =$no_of_days2; } 
                    if($_POST['emp_lev'] =='LWP'){ $lwp =$no_of_days2; } 
                    if($_POST['emp_lev'] =='PAL'){ $pal =$no_of_days2; } 
                    if($_POST['emp_lev'] =='MAL'){ $mal =$no_of_days2; } 
                    $leave_months = date('Y-m-d',strtotime($_POST['s_date']));
//                $sq_ins="INSERT INTO `leave_details` (`sno`,`leave_id`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL,'$leave_id', '$emp_id','','$cl', '', '$pl', '', '$sl', '', '$lwp', '', '$pal', '', '$mal','$company_id','$leave_months', CURRENT_TIMESTAMP);";
//                mysql_query($sq_ins, $db) or die (mysql_error($db));
                }
                //---------------------------------Start Send Sms FOR New Order-------------------------------
            $qry_amc_details="select * from hr_setting  where sms_alert_sup = '1' and sms_alert_user='1' and company_id = '".$_SESSION['company_id']."'";
        $rs_amc_details = mysql_query($qry_amc_details, $db) or die (mysql_error($db));
        while($row_amc_details = mysql_fetch_array($rs_amc_details))
        {
            $company_id = $row_amc_details['company_id'];
           $sms_receiver = $row_amc_details['sms_receiver'];     
           $p_userid=$row_amc_details['sms_userid'];
           $p_pswd=$row_amc_details['sms_pswd'];
           $p_senderid=$row_amc_details['sms_senderid'];
           $inventory_msg=$row_amc_details['hr_msg'];


           $qrytrans1="select * from user where level = 'admin' and company_id = '".$company_id."'";
            $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
            while($rowtrans1 = mysql_fetch_array($rstrans1))
            {
            $mobile = $rowtrans1['mobile']; 
            $partner_id = $rowtrans1['r_type'];
             $company_name = $rowtrans1['company'];
            /***************
            *BEGIN Selecting Business Partner sms account details And URL
            ****************/

           $qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
            $rs_partner=mysql_query($qry_partner, $db);
            $row_partner=mysql_fetch_array($rs_partner);    
            $p_sms_api=$row_partner['sms_api']; 

            $api = str_replace("[@username]",$p_userid,$p_sms_api);
            $api = str_replace("[@password]",$p_pswd,$api);
           $user_api = str_replace("[@sender]",$p_senderid,$api); 
        //    $sms_url = "http://smsby2.in/sendsms.php?username=$userid&password=$pswd&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T";
            }    
            sendsms_inventory($sms_receiver,$inventory_msg,$user_api);  
            $emp_name = $_POST['empcode'];
            $qrydist2="select * from employee where eid='".$emp_name."' and company='".$_SESSION['company_id']."';";
            $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
            while($rowdist2 = mysql_fetch_assoc($rsdist2))
              {
               $user_phone=$rowdist2['contact'];
              }
              if($user_phone!='')
              {
        //       echo    $user_api;
                $cu_msg = 'Hi Mr '.$rowdist2['name'].', Your Requested Leave has been approved.Team-HR. '.$company_name; 
                sendsms_inventory($user_phone,$cu_msg,$user_api);  
              }
             

            } 
        //---------------------------------End Send Sms FOR New Order-------------------------------


                
                
		print'<script>alert ("Request successfully added");window.location="request.php?p=1";</script>';  
	    }
			 
	   
			 
        //-- Employees & Emp-Code Name Query 
         $qrytra="select distinct(user_id) from request_leave where company_id='".$_SESSION['company_id']."' ORDER BY user_id ASC" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['user_id'].'">'.$rst['user_id'].'</option>';
             
         }   
         $qrytra1="select distinct(eid),name from employee where company='".$_SESSION['company']."' ORDER BY eid ASC" ;     
         $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
        $ecode1 = '';
         while($rst1 = mysql_fetch_assoc($rstr1))
         { 
             $ecode1.='<option value="'.$rst1['eid'].'">'.$rst1['eid'].'[ '.$rst1['name'].']</option>';
             
         }   
      
        $qrytra_type="select distinct(type) from request_leave where company_id='".$_SESSION['company_id']."'" ;
         $rstr_type = mysql_query($qrytra_type) or die (mysql_error($db));
         while($rst_type = mysql_fetch_assoc($rstr_type))
         {
             $leave_type.='<option value="'.$rst_type['type'].'">'.$rst_type['type'].'</option>'; 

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
            <li class="active">Leave Management</li>
          </ol>
        </section>
          <!-------------------------------Add Leave Request------------------------------------->
          <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Leave Management</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" method="POST"  action="req_edit.php">
                        <div class="form-body">
                          <div class="form-group">
                              <div class="col-md-4  control-lable text-left">Employee Code 1</div>
                              <div class="col-md-8">
                                  <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-user"></i>   </span>
                                    <select class="form-control input-circle-right select2" name="empcode" id="empcode">
                                        <option value="%%">-Employee Code-</option>
                                    <?php echo $ecode1 ?>
							  
                                        </select>
                         <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                              
                                </div>
                                  
                                  
                              </div>
                              </div>
                              <div class="form-group">
                            <label class="col-md-4 control-lable text-left">LEAVE TYPE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>                                
								  </span>
								  <select class="form-control input-circle-right" onchange="getleavetype(this.value)" name="emp_lev">
							  <option value = "">select Leave Type </option>
							  
							  <option>Compoff</option>
							  <option>PL</option>
							  <option>CL</option>
							  <option>SL</option>
							  <option>LWP</option>
							  <option>PAL</option>
							  <option>MAL</option>
							  <option>HD-CL</option>
							  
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
                                <input class="form-control input-circle-right" id="startdate" name="s_date" type="text" required>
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
                                <input class="form-control input-circle-right" id="enddate" name="e_date" id="enddate"  type="text"  required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            
                          </div></div>
                            <div class="form-group">
                           <label class="col-md-4 control-lable text-left">CHECK IT</label>
                           <div class="input-group" style="padding-left:50px;">
                           <input type="checkbox" name="manager" value="manager" ><b> If Manager Not Available</b>

                           </div>
                           </div>
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-11">
                                
                                <input type="submit" name="upload" class="btn btn-circle blue" STYLE="WIDTH:150PX;" value="REQUEST LEAVE"  />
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
          <!-------------------------------Add Leave Request------------------------------------->
        <section class="content-header">
            <h1>Leave Management</h1>
               <ul class="nav navbar-nav navbar-right">
            
               <!-- common search -->
         <li>  <form class="form-inline" method='GET' action='req_edit.php?p=1' >
              <div class="form-group col-md-8">
                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                <input type="hidden" name="p" value="1">
            </div>
            <div class="form-group col-md-4">
                <button class="btn blue" type="submit" name="c_search">Search</button>
            </div>
        </form>
        </li>
        <!-- /common search -->
            
            
            
                <!--Add Customer Modal box-->
                <li class="cus-btn">
                    <a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
				
                </li>

		
    </section>
    
    <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="req_edit.php">
                       
                        <div class="col-md-3 no-padd-rht">
                            <div class="form-group">
								<input type="hidden" name="p" value="1"/>
                                <select class="form-control select2" name="empcode" id="empcode" >
                                    <option value="%%">-Employee Code-</option>
                                    <?php echo $ecode1 ?>
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control select2" name="leave_type" >
                                    <option value="%%">-Leave Type-</option>
                                    <?php echo $leave_type ?>
                                </select>
                            </div>
                        </div> 
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="" placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->
    
           


        </section>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave Management
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-hover"  >
                         <tr>
						 <th>sno</th>
						 <th>Emp.Id</th>
                      <th>Leave Type</th>
                      <th>Leave Shift</th>
					  <th>Reason For Leave</th>
					  <th>From Date</th>
					  <th>To Date</th>
					  <th>Days</th>
					  <th>Status</th>
					  <th>Action</th>
						</tr>
						<?php
					 if(isset($_GET['submit']))  {
                                            $sDate = date('Y-m-d',strtotime($_GET['s_date']));
                                            $eDate = isset($_GET['e_date']) && $_GET['e_date'] != NULL ? date('Y-m-d',strtotime($_GET['e_date'])) : date('Y-m-d');
                                            $aaa = "((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (e_date between '" . $sDate . "' and '" . $eDate . "' ))and (type like '%" . $_GET['leave_type'] . "%' and user_id like '%" . $_GET['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                            $checked = '';
                                        }
                                        elseif (isset($_GET['c_search'])) {
                                            $aaa = "(user_id like '%" . $_GET['keyword'] . "%' or type like '%" . $_GET['keyword'] . "%' or reason like '%" . $_GET['keyword'] . "%' or s_date like '%" . $_GET['keyword'] . "%' or status like '%" . $_GET['keyword'] . "%'  or e_date like '%" . $_GET['keyword'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                        }  
                                        else{
                                            $aaa="company_id='".$_SESSION['company_id']."'";
                                            $checked = '';
                                        }
                                            $qrytrans="select * from `request_leave` where ".$aaa;
										   //echo $qrytrans; 
//						$qrytrans="select * from `request_leave` where company_id='".$_SESSION['company_id']."'";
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
                                                         $qrytrans="select * from `request_leave` where ".$aaa." order by id desc limit $s,15";
//                                                         $qrytrans="select * from `request_leave` where ".$aaa;
//						$qrytrans="select * from `request_leave` where company_id='".$_SESSION['company_id']."' order by id limit $s,15";
					     //echo $qrytrans;
						 $rstrans = $conn->query($qrytrans);
					$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
								
							    $startdate=strtotime($rowtrans['s_date']);
							   $enddate=strtotime($rowtrans['e_date']);
							   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
							   if($rowtrans['type'] == 'HD-CL'){
								 $no_of_days= 0.5;  
							   }
							   
							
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
								
							    echo '<td>'.$rowtrans['user_id'].'</td>';
							    echo '<td>'.$rowtrans['type'].'</td>';
							   ?>
							   <?php 
							   if($rowtrans['type'] =='HD-CL'){
								   ?>
							   <td>
							   <select class="form-control" onchange="updateleave(this.value,<?php echo $rowtrans['id'];?>)">
							   <option value="">Select Leave Shift</option>
								<option value="1" <?php if($rowtrans['leave_shift'] == '1'){echo 'selected';}?>>First Half (Leave)</option>
								<option value="2" <?php if($rowtrans['leave_shift'] == '2'){echo 'selected';}?>>Second Half (Leave)</option>
							   </select>
							   
							   </td>
							   <?php
							   }else{
							   ?>
							   <td>--</td>
							   <?php } ?>
							   <?php
								echo '<td>'.$rowtrans['reason'].'</td>';
						        echo '<td>'.$rowtrans['s_date'].'</td>';
								echo '<td>'.$rowtrans['e_date'].'</td>';
								echo '<td>'.$no_of_days.'</td>';
								echo '<td>'.$rowtrans['status'].'</td>';
								
                             echo '<td>
                             <a title="Approve" href="status.php?id='.$rowtrans["id"].'&action=approved"  class="btn btn-default btn-xs" > <i class="fa fa-thumbs-o-up"></i></a>';
							 echo '<a title="Reject" href="status.php?id='.$rowtrans["id"].'&action=rejected" class="btn btn-default btn-xs"> <i class="fa fa-ban"></i></a>';
							 echo '<a title="Modify" href="status.php?id='.$rowtrans["id"].'&action=review"> <i class="btn btn-default btn-xs fa fa-pencil"></i></a></button></td>';
							  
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
 <!--------------------starts : SELET  --------------->
 <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#enddate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#enddate').datepick();
});
</script>
<script>
  webshims.setOptions('waitReady', false);
  webshims.setOptions('forms-ext', {types: 'date'});
  webshims.polyfill('forms forms-ext');
  
  function getleavetype(leave_type){
	  //alert(leave_type);
	 
	 if(leave_type === 'HD-CL'){
        document.getElementById('leave_shift').style.display = 'block';
    }else{
        document.getElementById('leave_shift').style.display = 'none';
    }
    }
	

function updateleave(leave_shift, sno){

    if(leave_shift == '') return;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "update_leave_shift.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState == 4 && xhr.status == 200){
            console.log(xhr.responseText);
        }
    };

    xhr.send("leave_shift=" + leave_shift + "&sno=" + sno);
}



</script>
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
 