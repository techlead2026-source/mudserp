<!DOCTYPE html>
<?php
include_once('chklogin.php');
/*
$numbers = range("a", "z");
shuffle($numbers);
foreach ($numbers as $number) {
    echo "$number"."<br />";
}
$st_time= microtime();
$img_name = md5($numbers.$st_time);

echo "<script>alert('".$img_name."');</script>";
*/
	if ($val==1){
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
	   //--------------  Department ======================
		$qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";	 
        $rs_department=  mysql_query($qry_department,$db);
        $department="";
        while ($row_department = mysql_fetch_array($rs_department)) {
            $department .= "<option value='".$row_department['name']."'>".$row_department['name']."</option>";
        }
		
		//--------------  Designation ======================
		$qry4dgt ="select distinct designation from employee where company='".$_SESSION['company']."' ";	
		$rs4dgt = mysql_query($qry4dgt, $db) or die (mysql_error($db));
		$designation_list="";
		while ($row_designation = mysql_fetch_array($rs4dgt)) {
            $designation_list .= "<option style='padding:5px !important;'>".$row_designation['designation']."</option>";
        }
		
		//--------------  Cities ======================
		$qry4city ="select distinct name from cities ";	
		$rs4dgx = mysql_query($qry4city, $db) or die (mysql_error($db));
		$cities="";
		while ($row_city = mysql_fetch_array($rs4dgx)) {
            $cities .= "<option style='padding:5px !important;'>".$row_city['name']."</option>";
        }
		
        //--------------  CAPTURING DATA FROM query =================
		
			$eee = $_POST['q']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and sno ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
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
				$dprt 		 = $row_data['department'];
				$grade		 = $row_data['grade'];
				$designation = $row_data['designation'];
				$location 	 = $row_data['location'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$picname	 = $row_data['profile_pic'];
			}
			
				
		if(isset($_POST['submit'])){
		
			//========================data capturing=======================================
			$name 		 = isset($_POST['emp_name'])?$_POST['emp_name']:""; 
			$dob 		 = isset($_POST['emp_dob'])?$_POST['emp_dob']:"";
			$reporting   = isset($_POST['reporting_to'])?$_POST['reporting_to']:""; 
			$gender 	 = isset($_POST['emp_sex'])?$_POST['emp_sex']:"";
			$ced 	     = isset($_POST['cont_end'])?$_POST['cont_end']:""; 
			$doj 	     = isset($_POST['emp_doj'])?$_POST['emp_doj']:""; 
			$cpY	     = isset($_POST['emp_cpY'])?$_POST['emp_cpY']:"";
			$cpM         = isset($_POST['emp_cpM'])?$_POST['emp_cpM']:"";
			$contact     = isset($_POST['emp_contact'])?$_POST['emp_contact']:"";
			$email       = isset($_POST['emp_email'])?$_POST['emp_email']:"";
			$emrName     = isset($_POST['emp_emrName'])?$_POST['emp_emrName']:"";
			$emrContact  = isset($_POST['emp_emrContact'])?$_POST['emp_emrContact']:"";
			$fatherName  = isset($_POST['emp_fatherName'])?$_POST['emp_fatherName']:"";
			$spouseName  = isset($_POST['emp_spouseName'])?$_POST['emp_spouseName']:"";
			//~~~//$("#emp_dprt").select2("val","<?php echo $dprt; 
			//~~~//$("#emp_grade").select2("val","<?php echo $grade;
			$fullName 	 = isset($_POST['emp_fullName'])?$_POST['emp_fullName']:"";
			$empCode 	 = isset($_POST['emp_code'])?$_POST['emp_code']:"";
			$dprt 		 = isset($_POST['emp_dprt'])?$_POST['emp_dprt']:"";  $depart = $dprt;
			$grade		 = isset($_POST['emp_grade'])?$_POST['emp_grade']:""; $ggrade = $grade;
			$designation = isset($_POST['emp_designation'])?$_POST['emp_designation']:"";
			$location 	 = isset($_POST['emp_location'])?$_POST['emp_location']:"";
			//~~~
			$basicSalary = isset($_POST['emp_basicSalary'])?$_POST['emp_basicSalary']:"";
			$hra		 = isset($_POST['emp_hra'])?$_POST['emp_hra']:"";
			$eAllowance  = isset($_POST['emp_eAllowance'])?$_POST['emp_eAllowance']:"";
			$tAllowance  = isset($_POST['emp_tAllowance'])?$_POST['emp_tAllowance']:"";
			
			$check = "";
			if(!empty($_FILES["profileImage"]["name"])){
				$check = getimagesize($_FILES["profileImage"]["tmp_name"]); //
			}	

			if(!empty($check)){
				//###################  IMAGE UPLOAD FOR EPLOYEE #####################
					//- random name =====
					$st_time= microtime();
					$img_name = md5($st_time);				
				
				$target_dir = $_SERVER['DOCUMENT_ROOT']."/emp_pics/";
				$target_file = $target_dir . basename($_FILES["profileImage"]["name"]);	
				$uploadOk = 1;
				$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
				$upload_file = $target_dir . $img_name . "." . $imageFileType;	
				$profile_pic = $img_name . "." . $imageFileType;	
				

				// Check if image file is a actual image or fake image
				if(!empty($check)) {
					//echo "<script>alert('File is an image - ".$check["mime"]."');</script>";
					$uploadOk = 1;
					if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif" ) {
						if ($_FILES["profileImage"]["size"] > 500000) {
							echo "<script>alert('Sorry, your file is too large.');</script>";
							$uploadOk = 0;
						}
						else{
							if($uploadOk == 0) {
								echo "<script>alert('Sorry, your file was not uploaded.');</script>";
							} else {
							   // IF IMAGE UPLOADING
								//###################  INSERT QUERY FOR EPLOYEE #####################
										
									$qrytrans="UPDATE employee SET p_type='Contract',name='".$name."',dob='".$dob."',gender='".$gender."',profile_pic='".$profile_pic."',report_to='".$reporting."',join_date='".$doj."',cont_end='".$ced."',tpY='".$cpY."',tpM='".$cpM."',email='".$email."',status='Contract',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."' WHERE sno ='".$eee."' ";
									$restrans = $conn->query($qrytrans); 
									if($restrans){
										if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
											echo "<script>alert('Updated successfully');window.location='contract_detail.php?p=1';</script>";
										}else {
											echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
										}							
										
									}
								
								//*********************************************************************
								
							}
						}
					}
					else{
						echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
						$uploadOk = 0;
					}			
				}else {
					echo "<script>alert('Please upload a profile photo.(jpg/gif)');</script>";
					$uploadOk = 0;
				}
			}
			else{  
			
				// IF IMAGE UPLOADED echo "<script>alert('This is for without Image.')</script>";
				//###################  INSERT QUERY FOR EPLOYEE #####################
				
					$qrytrans="UPDATE employee SET p_type='Contract',name='".$name."',dob='".$dob."',gender='".$gender."',report_to='".$reporting."',join_date='".$doj."',cont_end='".$ced."',tpY='".$cpY."',tpM='".$cpM."',email='".$email."',status='Contract',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."' WHERE sno ='".$eee."' ";
					$restrans = $conn->query($qrytrans); 
					if($restrans){						
						echo "<script>alert('Updated is successfully');window.location='contract_detail.php?p=1';</script>";				
					}
				
				//*********************************************************************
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
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="contract_detail.php?p=1">Contact Employee List</a></li>
                <li class="active">Add Employee</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Add Employee</h1>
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
                                                        <div>
                                                            <span class="btn default btn-file">
																<span class="fileinput-new">  Select image </span>
																<span class="fileinput-exists">  Change </span>
																<input name="profileImage" id="profileImage" type="file" />  
															</span>
                                                            <button type="button" class="btn red fileinput-exists mart10" id="ImageRemover" data-dismiss="fileinput">  Remove </button>
                                                        </div>
                                                        <div class="clearfix mart10">
                                                             <span class="label label-info"> NOTE! <br>&nbsp;Image Size must be (872px by 724px)</span>  
                                                        </div>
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
                                                    <input class="form-control" value="<?php echo $name ;?>" name="emp_name" type="text">
													<input type="hidden" name="q" value="<?php echo $_POST['q'];?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
													<input id="emp_dob" name="emp_dob" class="form-control" placeholder="Date of Birth" value="<?php echo $dob ;?>" type="date" required>
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender</label>
                                                </div>
												<div class="col-md-7">
													<select class="form-control" name="emp_sex" id="gender"  required>
															<option value="">Select Gender</option>
															<option value="male" <?php if($gender == "male"){ echo "selected"; } ?> >Male</option>
															<option value="female" <?php if($gender == "female"){ echo "selected"; } ?> >Female</option>
															<option value="other" <?php if($gender == "other"){ echo "selected"; } ?> >Other</option>
													</select>
												</div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reporting Manager</label>
                                                </div>
                                                <div class="col-md-7">
													<input class="form-control" type="text" name="reporting_to" value="<?php echo $reporting ;?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Job Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <label class="form-control label_light">Contract</label>
												   <input type="hidden" name="emp_type" value="Contract" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Start Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="12/13/2016" type="date" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">End Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="cont_end" class="form-control" placeholder="12/13/2016" type="date" value="<?php echo $ced ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Contract Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_tpY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $cpY ;?>" required >year
                                                    <input id="emp_tpM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $cpM ;?>" required>months
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Email</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_email" name="emp_email" class="form-control" placeholder="Email" type="email" value="<?php echo $email ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Mobile Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_contact" name="emp_contact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text" value="<?php echo $contact; ?>"  required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Person</label>
                                                </div>   
                                                <div class="col-md-7">
                                                    <input id="emp_emrName" name="emp_emrName" class="form-control" placeholder="Emergency Contact Name" type="text" value="<?php echo $emrName; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Emgcy Contact Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_emrContact" name="emp_emrContact" class="form-control" placeholder="xxxxxxxxxx" pattern='[789][0-9]{9}' type="text" value="<?php echo $emrContact; ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Father's name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_fatherName" name="emp_fatherName" class="form-control" placeholder="Father's Name" type="text" value="<?php echo $fatherName; ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Spouse Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_spouseName" name="emp_spouseName" class="form-control" placeholder="Spouse's Name" type="text" value="<?php echo $spouseName; ?>">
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
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text" value="<?php echo $fullName; ?>">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Code<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_code" placeholder="Employee Code" type="text" value="<?php echo $empCode; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7"> 
														<input class="form-control" name="emp_designation" type="text" placeholder="Select Designation" list="d1" value="<?php echo $designation; ?>" title="add custom designation if not exists.">
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<select class="form-control select2" name="emp_dprt" id="emp_dprt" data-minimum-input-length="0" value="<?php echo $dprt; ?>" data-placeholder="Select Department" required>
															<option value="">Select Department</option>
															<?php echo $department; ?>
														</select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <select class="form-control select2" name="emp_grade" id="emp_grade"  data-minimum-input-length="0" data-placeholder="Select Department" required>
                                                         <option value="">Select Grade</option>
                                                          <option>G1</option>
                                                          <option>G2</option>
                                                          <option>G3</option>
                                                          <option>G4</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Location <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_location" type="text" placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists.">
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
                                                  <input name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0"  value="<?php echo $basicSalary; ?>"  placeholder="Basic Salary" type="number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">HRA %</label>
                                                  <input step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm"  value="<?php echo $hra; ?>" placeholder="HRA %" type="number" >
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance %</label>
                                                  <input step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" class="form-control input-sm"  value="<?php echo $eAllowance; ?>"  placeholder="Education Allowance %" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" class="form-control input-sm" value="<?php echo $tAllowance; ?>" placeholder="Transport Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                    </div>
                    <div class="col-md-12 col-sm-12 no-padding">
                        <button type="submit" name="submit" class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i> Update </button>
                    </div>
				</form>
                </div>
            </div>
        </section>
     
</div>

<!-- End : Your page Content -->
<?php 
 include_once("footer.php"); 
 ?>
 <!--------------------starts : SELET  --------------->
<script src="plugins/ang/select/select2.full.min.js"></script>

 
<script type="text/javascript">
	
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
	
});
</script>
<?php 
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	
}
?>
 
 <!-------------------- ends : SELECT --------------->
<script type="text/javascript">
    $("#pf").click(function () {
       if (this.checked){
        $("#show-pf").show();
    }
        else{
            $("#show-pf").hide();
        }
   });
    $("#esi").click(function () {
       if (this.checked){
        $("#show-esi").show();
    }
        else{
            $("#show-esi").hide();
        }
   });
   
   //-----------Profile Image changer ==============
	  
	$(function(){
		$('#profileImage').change( function(e) {
			var img = URL.createObjectURL(e.target.files[0]);
			$('.image').attr('src', img);
		});
	});
	$(function(){
		$('#ImageRemover').click( function(e) {
			 var img = "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image";
			 $('.image').attr('src', img); 
		});
	});
	
	
</script>   