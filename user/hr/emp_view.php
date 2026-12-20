<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
	  
	  
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//
		$eee = $_GET['eid']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and eid ='".$eee."' ";	
			//echo $qry4ddc;
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc))
				{
				$job         =$row_data['p_type'];
				$name 		 = $row_data['name'];
				$dob 		 = $row_data['dob'];
				$reporting   = $row_data['report_to'];
				$gender 	 = $row_data['gender'];
				$status 	 = $row_data['status'];
				$doj 	     = $row_data['join_date'];
				$ppY	     = $row_data['tpY'];
				$ppM         = $row_data['tpM'];
				$contact     = $row_data['contact'];
				$email       = $row_data['email'];
				$emrName     = $row_data['e_name'];
				$emrContact  = $row_data['e_contact'];
				$fatherName  = $row_data['f_name'];
				$spouseName  = $row_data['spouse_name'];
				$fullName 	 = $row_data['full_name'];
				$empCode 	 = $row_data['eid'];
				$dprt 		 = $row_data['department'];
				$grade		 = $row_data['grade'];
				$designation = $row_data['designation'];
				$location 	 = $row_data['location'];
				$emp_pan 	 = $row_data['pan'];
				$cl          = $row_data['cl'];
				$pl          = $row_data['pl'];
				$sl          = $row_data['sl'];
				$lwp         = $row_data['lwp'];
				$pal         = $row_data['pal'];
				$mal         = $row_data['mal'];
				$emp_pf 	 = $row_data['pf'];
				$emp_esi 	 = $row_data['esi'];
				$emp_uan  	 = $row_data['uan'];
				$pfCond 	 = $row_data['pf_condition'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$picname	 = $row_data['profile_pic'];
				$dep         =$row_data['department'];
				$grade         =$row_data['grade'];
                $emp_tBouns  = $row_data['emp_tBouns'];
                $emp_tCompensatory = $row_data['emp_tCompensatory'];
                $emp_tVehicle_maintenance  = $row_data['emp_tVehicle_maintenance'];
                $total_sal   = $row_data['total_sal'];
			}
  ?>
<div style="min-height: 903px;" class="content-wrapper">
	 <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <!--<li><a href="emp_list.php?p=1">Employee List</a></li>-->
                <li class="active"> Personal Details</li>
            </ol>
        </section>	
		 <section class="content-header">
          <h1>Personal Details:</h1>
        </section>
		
		        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Basic Detail
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form class="horizontal-form" action="Emp_view.php" method="post"  enctype="multipart/form-data">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                    <label class="control-label">Photo</label>
                                                    <div class="col-md-12 col-sm-12 no-padding">
                                                        <div class="col-md-6 col-sm-12 no-padding">
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                                                  <img class="image" style="width:100%;height:100%;" src="<?php if($picname !== ''){echo "../../emp_pics/".$picname;}else{ echo "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image";} ?>" alt="Your Profile Photo">
                                                                </div>
                                                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-12">
                                                        
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
											<!-- // $name $dob $reporting -->
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">First Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input class="form-control" value="<?php echo $name ;?>" name="emp_name" type="text" readonly>
													<input type="hidden" name="q" value="<?php echo $_POST['q'];?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
													<input id="emp_dob" name="emp_dob" class="form-control"  value="<?php echo $dob ;?>" type="date" readonly>
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender</label>
                                                </div>
												<div class="col-md-7">
													
											<input id="gender" class="form-control" value="<?php echo $gender ;?>" type= "text" readonly>												
											</div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reporting Manager</label>
                                                </div>
                                                <div class="col-md-7">
													<input class="form-control"  name="reporting_to" value="<?php echo $reporting ;?>" type= "text" readonly />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Job Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <input class="form-control" type= "text" readonly value ="<?php echo $job ;?>" />
												  
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <!--<div class="col-md-5">
                                                    <label class="control-label">Status</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio1" value="Probation" <?php if($status == "Probation"){ echo "checked='true'"; } ?> >Probation
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio2" value="Confirmed" <?php if($status == "Confirmed"){ echo "checked='true'"; } ?> >Confirmed
                                                    </label>
                                                </div>-->
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date Of Joining</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="12/13/2016"  value="<?php echo $doj ;?>" type="date" readonly >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Probation Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_ppY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppY" class="form-control" placeholder="year" type="text" readonly pattern="[0-9]" value="<?php echo $ppY ;?>"  >year
                                                    <input id="emp_ppM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppM" class="form-control" placeholder="month" type="text" readonly pattern="[0-9]" value="<?php echo $ppM ;?>" required>months
                                                </div>
                                            </div>
                                            <!--<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Confirmation Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="confimationDate" name="cnfmDate" class="form-control" placeholder="12/13/2016" type="date" value="<?php echo $cnfmDate ;?>" >
                                                </div>
                                            </div>-->
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Email</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_email" name="emp_email" class="form-control" placeholder="Email"  value="<?php echo $email ;?>" type="email" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Mobile Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_contact" name="emp_contact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text"  readonly value="<?php echo $contact; ?>"  required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Person</label>
                                                </div>   
                                                <div class="col-md-7">
                                                    <input id="emp_emrName" name="emp_emrName" class="form-control" placeholder="Emergency Contact Name" type="text"  readonly value="<?php echo $emrName; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_emrContact" name="emp_emrContact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text"  readonly value="<?php echo $emrContact; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Father's name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_fatherName" name="emp_fatherName" class="form-control" placeholder="Father's Name" type="text"  readonly value="<?php echo $fatherName; ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Spouse Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_spouseName" name="emp_spouseName" class="form-control" placeholder="Spouse's Name" type="text"  readonly value="<?php echo $spouseName; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                              </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i>Employment details
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                    
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Fullname<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text"  readonly value="<?php echo $fullName; ?>">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Code<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_code" placeholder="Employee Code" type="text"  readonly value="<?php echo $empCode; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7"> 
														<input class="form-control" name="emp_designation" type="text"  readonly   value="<?php echo $designation; ?>" title="add custom designation if not exists.">
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<input class="form-control"  type="text"  readonly value="<?php echo $dep; ?>">
															<?php echo $department; ?>
														</select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control"  type="text"  readonly value="<?php echo $grade; ?>">
                                                         
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Location <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_location" type="text"  readonly placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists.">
														<datalist id="d2" >
														  <?php echo $cities; ?>
														</datalist>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                   
                                </div>
                            </div>
							<!---------------------------------------  Leave Details      --------------------------------------->		
     <div class="portlet box yellow">
         <div class ="portlet-title">
        <div class="caption">
        <i class="fa fa-calendar"></i>   Leave Details
       </div>
          </div>
      <div class="portlet-body form">
  <div class="form-body">
   <div class="row">
   <div class="form-group">
   <label class="col-md-3 control-label">CL</label>
   <div class="col-md-7">
   <input class="form-control" name="cl" placeholder="CL" readonly value="<?php echo $cl; ?>" type=""  >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL" readonly value="<?php echo $pl; ?>" type=""  >
   </div>
   <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" readonly value="<?php echo $sl; ?>" type=""  >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" readonly value="<?php echo $lwp; ?>" type="">
    </div>
	<label class="col-md-3 control-label">PAL</label>
   <div class="col-md-7">
   <input class="form-control" name="pal" placeholder="PAL" readonly value="<?php echo $pal; ?>" type=""  >
    </div>
	<label class="col-md-3 control-label">MAL</label>
   <div class="col-md-7">
   <input class="form-control" name="mal" placeholder="MAL" readonly value="<?php echo $mal; ?>" type=""  >
    </div>
   </div>
   </div>
  </div>
 </div>
</div>							
					<!-------------END---->	
		
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i>PF & ESI Details
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Pan Number</label>
                                                    <div class="col-md-7">
														<input class="form-control" name="emp_pan" placeholder="Pan Number" type="text"  readonly value="<?php echo $emp_pan; ?>" >
                                                    </div>
                                                </div>
                                                <div class="form-group inline_collection">
                                                    <div class="col-md-6 no-padding">
                                                        <label class="col-md-6 control-label">Include PF</label>
                                                        <div class="col-md-6">
                                                            <input id="pf" class="" type="checkbox">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="col-md-6 control-label">Include ESI</label>
                                                        <div class="col-md-6">
                                                            <input id="esi" class="" type="checkbox">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="show-pf" class="dsnone">
                                                    <div class="form-group">
                                                        <label class="col-md-5 control-label"> PF Number</label>
                                                        <div class="col-md-7">
															<input class="form-control" name="emp_pf" placeholder="PF Number" type="text" value="<?php echo $emp_pf; ?>" >
                                                            <div class="text-muted">Format : (Region Code/Office Code/Est Code/Extn No/Member Acc No) Example HR/FBD/0003256/000/0000125.</div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-5 control-label">UAN Number</label>
                                                        <div class="col-md-7">
                                                            <input class="form-control" name="emp_uan" placeholder="UAN Name" value="<?php echo $emp_uan; ?>" type="text" >
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-5 control-label">PF Excess Contribution</label>
                                                        <div class="col-md-7">
                                                            <label class="radio-inline">
                                                              <input type="radio" name="inlineRadioOptionspf" id="inlineRadio1" value="pfCond1" <?php if($pfCond == 'pfCond1'){ echo "selected";} ?> >Employee & Employer contribution - 12% with in wage ceiling (Max Rs.1800) 
                                                            </label>
                                                        </div>
                                                        <div class="col-md-offset-5 col-md-7">
                                                            <label class="radio-inline">
                                                              <input type="radio" name="inlineRadioOptionspf" id="inlineRadio2" value="pfCond2" <?php if($pfCond == 'pfCond2'){ echo "selected";} ?> >Employee contribution - 12% over and above wage ceiling (In excess to Rs.1800)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="show-esi" class="dsnone">
                                                    <div class="form-group">
                                                    <label class="col-md-5 control-label">ESI Number</label>
                                                    <div class="col-md-7">
														 <input class="form-control" name="emp_esi" placeholder="ESI Number" value="<?php echo $emp_esi; ?>" type="text" >
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                    </div>
                    <!---------------------------------------    Salary Detail    --------------------------------------->
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Salary Detail
                                </div>
                            </div>
                            <div class="portlet-body form">
                                
                                    
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary *</label>
                                                  <input name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0" onkeyup="cal_sal_val()" value="<?php echo $basicSalary; ?>"  placeholder="Basic Salary" type="number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">HRA %</label>
                                                  <input step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm" onkeyup="cal_sal_val()"  value="<?php echo $hra; ?>" placeholder="HRA %" type="number" >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance %</label>
                                                  <input step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" onkeyup="cal_sal_val()" class="form-control input-sm"  value="<?php echo $eAllowance; ?>"  placeholder="Education Allowance %" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $tAllowance; ?>" placeholder="Transport Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Medical Allowance</label>
                                                  <input step="1" min="0" name="emp_tBouns" id="emp_tBouns" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tBouns; ?>" placeholder="Medical Allowance" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Compensatory Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tCompensatory" id="emp_tCompensatory" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tCompensatory; ?>" placeholder="Compensatory Allowance <?php echo emp_tCompensatory; ?>(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Special Allowance (INR)</label>
                                                  <input step="1" min="0" name="emp_tVehicle_maintenance" id="emp_tVehicle_maintenance" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tVehicle_maintenance; ?>" placeholder="Special Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Gross Monthly salary : </label>
                                                  <label class="form-control" id="total_sal1"><?php echo $total_sal;?></label>
                                                  <input name="total_sal" id="total_sal" value="<?php echo $total_sal;?>"  type="hidden">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                            <div class="form-group">
                                                  <label class="control-label">Gross Annual Salary:</label>
                                                  <label class="form-control" id="total_sal12"><?php echo $total_sal*12;?></label> 
                                                </div>
                                            </div>
                                           <!--<div class="row">-->
<!--                                                 <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>

                                            </div>-->
                                            <!--</div>-->
                                           
                                        </div> 
                                        
                                    </div>
                                
                            </div>
                    </div>
                    
				</form>
                </div>
            </div>
        </section>
		</div>
		<?php 
 include_once("footer.php"); 
 ?>
	 <?php }
	  
	  ?>
 

 <script src="plugins/ang/select/select2.full.min.js"></script>

 <script> 
         cal_sal_val();
     function cal_sal_val(){
         var val1 = $("#emp_basicSalary").val() ;
         var val2 = val1 * $("#emp_hra").val()  / 100;
         var val3 = val1 *  $("#emp_allowance").val()  / 100;
         var val4 = $("#emp_tAllowance").val() ;
         var val5 = $("#emp_tBouns").val() ;
         var val6 = $("#emp_tCompensatory").val() ;
         var val7 = $("#emp_tVehicle_maintenance").val() ;
         var total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7);
//         alert('test'+total_val_sal);
total_val_sal1 =total_val_sal * 12;
         $("#total_sal").val(total_val_sal.toFixed(2)) ;
         $("#total_sal1").html(total_val_sal.toFixed(2)) ;
         $("#total_sal12").html(total_val_sal1.toFixed(2)) ;
     }
     </script>
 
 
 