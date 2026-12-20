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

            $eee = $_GET['id']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and sno ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				
				$job         =$row_data['p_type'];
				$name 		 = $row_data['name'];
				$dob 		 = $row_data['dob'];
				$reporting   = $row_data['report_to'];
				$gender 	 = $row_data['gender'];
				$ced         =$row_data['cont_end'];
				$doj 	     = $row_data['join_date'];
				$cpY	     = $row_data['tpY'];
				$cpM         = $row_data['tpM'];
				$contact     = $row_data['contact'];
				$email       = $row_data['email'];
				$emrName     = $row_data['e_name'];
				$emrContact  = $row_data['e_contact'];
				$fatherName  = $row_data['f_name'];
				$spouseName  = $row_data['spouse_name'];
				$fullName 	 = $row_data['full_name'];
				$empCode 	 = $row_data['eid'];
				$cl          = $row_data['cl'];
				$pl          = $row_data['pl'];
				$sl          = $row_data['sl'];
				$lwp         = $row_data['lwp'];
				$pal         = $row_data['pal'];
				$mal         = $row_data['mal'];
				$dprt 		 = $row_data['department'];
				$grade		 = $row_data['grade'];
				$designation = $row_data['designation'];
				$location 	 = $row_data['location'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$picname	 = $row_data['profile_pic'];
				$dep         =$row_data['department'];
				$grade         =$row_data['grade'];
				
			}

?>



<div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="contract_detail.php?p=1">Contact Employee List</a></li>
               
            </ol>
        </section>
        <section class="content-header">
          <h1>Contact Employee</h1>
        </section>
	<!---------------------------------------    Basic Detail    --------------------------------------->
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
                                <form class="horizontal-form" action="edit_contract.php" method="post"  enctype="multipart/form-data">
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
                                                                <div class="fileinput-preview fileinput-exists thumbnail " style="max-width: 200px; max-height: 150px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-12">
                                                      <!-- <div>
                                                            <span class="btn default btn-file">
																<span class="fileinput-new">  Select image </span>
																<span class="fileinput-exists">  Change </span>
																<input name="profileImage" id="profileImage" type="file" />  
															</span>
                                                            <button type="button" class="btn red fileinput-exists mart10" id="ImageRemover" data-dismiss="fileinput">  Remove </button>
                                                        </div>
                                                        <div class="clearfix mart10">
                                                             <span class="label label-info"> NOTE! <br>&nbsp;Image Size must be (872px by 724px)</span>  
                                                        </div>-->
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
													<input id="emp_dob" name="emp_dob" class="form-control" value="<?php echo $dob ;?>" type="date" readonly >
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
													<input class="form-control" type="text" readonly name="reporting_to" value="<?php echo $reporting ;?>" />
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
                                                <div class="col-md-5">
                                                    <label class="control-label">Start Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="12/13/2016" type="date" readonly value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">End Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="cont_end" class="form-control" placeholder="12/13/2016" type="date" readonly value="<?php echo $ced ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Contract Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_cpY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpY" class="form-control" placeholder="year" type="text" readonly pattern="[0-9]" value="<?php echo $cpY ;?>" required >year
                                                    <input id="emp_cpM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpM" class="form-control" placeholder="month" type="text" readonly pattern="[0-9]" value="<?php echo $cpM ;?>" required>months
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Email</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_email" name="emp_email" class="form-control" placeholder="Email" type="email" readonly value="<?php echo $email ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Mobile Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_contact" name="emp_contact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text" readonly value="<?php echo $contact; ?>"  required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Person</label>
                                                </div>   
                                                <div class="col-md-7">
                                                    <input id="emp_emrName" name="emp_emrName" class="form-control" placeholder="Emergency Contact Name" type="text" readonly value="<?php echo $emrName; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_emrContact" name="emp_emrContact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text" readonly value="<?php echo $emrContact; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Father's name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_fatherName" name="emp_fatherName" class="form-control" placeholder="Father's Name" type="text" readonly value="<?php echo $fatherName; ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Spouse Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_spouseName" name="emp_spouseName" class="form-control" placeholder="Spouse's Name" type="text" readonly value="<?php echo $spouseName; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                               
                            </div>
                        </div>
                    </div>
	<!---------------------------------------    Employment details    --------------------------------------->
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
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text" readonly value="<?php echo $fullName; ?>">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Code<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_code" placeholder="Employee Code" type="text" readonly value="<?php echo $empCode; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7"> 
														<input class="form-control" name="emp_designation" type="text" readonly placeholder="Select Designation" list="d1" value="<?php echo $designation; ?>" title="add custom designation if not exists.">
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<input class="form-control"  type="text"  readonly value="<?php echo $dep; ?>">
															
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
                                                        <input class="form-control" name="emp_location" type="text" readonly placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists.">
														<datalist id="d2" >
														  <?php echo $cities; ?>
														</datalist>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                   
                                </div>
                        </div>
                    </div>
					
					<!---------------------------------------  Leave Details      --------------------------------------->		
 <div class="col-md-6 col-sm-12">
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
   <input class="form-control" name="cl" placeholder="CL" readonly value="<?php echo $cl; ?>" type="number"  >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL" readonly value="<?php echo $pl; ?>" type="number"  >
   </div>
    <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" readonly value="<?php echo $sl; ?>" type="number"  >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" readonly value="<?php echo $lwp; ?>" type="number"  >
    </div>
	<label class="col-md-3 control-label">PAL</label>
   <div class="col-md-7">
   <input class="form-control" name="pal" placeholder="PAL" readonly value="<?php echo $pal; ?>" type="number"  >
    </div>
	<label class="col-md-3 control-label">MAL</label>
   <div class="col-md-7">
   <input class="form-control" name="mal" placeholder="MAL" readonly value="<?php echo $mal; ?>" type="number"  >
    </div>
   </div>
   </div>
  </div>
 </div>
</div>					 
</div>
                          <!-------------END---->	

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
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary</label>
                                                  <input name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0"  value="<?php echo $basicSalary; ?>"  placeholder="Basic Salary" type="number" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">HRA %</label>
                                                  <input step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm"  value="<?php echo $hra; ?>" placeholder="HRA %" type="number" readonly >
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance %</label>
                                                  <input step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" class="form-control input-sm"  value="<?php echo $eAllowance; ?>"  placeholder="Education Allowance %" type="number" readonly >
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" class="form-control input-sm" value="<?php echo $tAllowance; ?>" placeholder="Transport Allowance(INR)" type="number" readonly  >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                    </div>
                    <!--<div class="col-md-12 col-sm-12 no-padding">
                        <button type="submit" name="submit" class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i> Update </button>
                    </div>-->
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







