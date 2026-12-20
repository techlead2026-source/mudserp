<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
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
		$rs4dgt = mysql_query($qry4city, $db) or die (mysql_error($db));
		$cities="";
		while ($row_city = mysql_fetch_array($rs4dgt)) {
            $cities .= "<option style='padding:5px !important;'>".$row_city['name']."</option>";
        }
		
		//--------------  CAPTURING DATA FROM query =================
		
			$eee = $_POST['q']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and sno ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$name 		 = $row_data['name'];
                $p_type 		 = $row_data['p_type'];
				$dob 		 = $row_data['dob'];
				$reporting   = $row_data['report_to'];
				$gender 	 = $row_data['gender'];
				$status 	 = $row_data['status'];
				$doj 	     = $row_data['join_date'];
				$cnfmDate 	     = $row_data['confirmation_date'];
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
				$emp_pf 	 = $row_data['pf'];
				$emp_esi 	 = $row_data['esi'];
				$cl          = $row_data['cl'];
				$pl          = $row_data['pl'];
				$sl          = $row_data['sl'];
				$lwp         = $row_data['lwp'];
				$pal         = $row_data['pal'];
				$mal         = $row_data['mal'];
				$emp_uan  	 = $row_data['uan'];
				$pfCond 	 = $row_data['pf_condition'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$picname	 = $row_data['profile_pic'];
			}
		//--------------  CAPTURING DATA FROM BACKPAGE =================
		
		
		if(isset($_POST['submit'])){
			
		//========================data capturing=======================================
                     $emp_doj1 = date('Y-m-d',strtotime($_POST['emp_doj']));
                     $dob1 = date('Y-m-d',strtotime($_POST['emp_dob']));
                     $gender =$_POST['emp_gen'];
                     $reporting =$_POST['reporting_to'];
                $cnfmDate1 = date('Y-m-d',strtotime($_POST['cnfmDate']));
			$status 	 = isset($_POST['inlineRadioOptions'])?$_POST['inlineRadioOptions']:""; 
			$doj 	     = isset($_POST['emp_doj'])?$emp_doj1:""; 
			$cnfmDate    = isset($_POST['cnfmDate'])?$cnfmDate1:""; 
			$ppY	     = isset($_POST['emp_ppY'])?$_POST['emp_ppY']:"";
			$ppM         = isset($_POST['emp_ppM'])?$_POST['emp_ppM']:"";
			$contact     = isset($_POST['emp_contact'])?$_POST['emp_contact']:"";
			$email       = isset($_POST['emp_email'])?$_POST['emp_email']:"";
			$emrName     = isset($_POST['emp_emrName'])?$_POST['emp_emrName']:"";
			$emrContact  = isset($_POST['emp_emrContact'])?$_POST['emp_emrContact']:"";
			$fatherName  = isset($_POST['emp_fatherName'])?$_POST['emp_fatherName']:"";
			$spouseName  = isset($_POST['emp_spouseName'])?$_POST['emp_spouseName']:"";
			//~~~//$("#emp_dprt").select2("val","<?php echo $dprt; 
				//$("#emp_grade").select2("val","<?php echo $grade;
			$cl          =isset($_POST['cl'])?$_POST['cl']:"";
            $pl          =isset($_POST['pl'])?$_POST['pl']:""; 			
			$sl          =isset($_POST['sl'])?$_POST['sl']:""; 			
			$lwp          =isset($_POST['lwp'])?$_POST['lwp']:""; 			
			$pal          =isset($_POST['pal'])?$_POST['pal']:""; 			
			$mal          =isset($_POST['mal'])?$_POST['mal']:""; 			
			$fullName 	 = isset($_POST['emp_fullName'])?$_POST['emp_fullName']:"";
			$empCode 	 = isset($_POST['emp_code'])?$_POST['emp_code']:"";
			$dprt 		 = isset($_POST['emp_dprt'])?$_POST['emp_dprt']:"";  $depart = $dprt;
			$grade		 = isset($_POST['emp_grade'])?$_POST['emp_grade']:""; $ggrade = $grade;
			$designation = isset($_POST['emp_designation'])?$_POST['emp_designation']:"";
			$location 	 = isset($_POST['emp_location'])?$_POST['emp_location']:"";
			//~~~ $emp_pan $emp_pf $emp_uan  $pfCond $emp_esi 
			$emp_pan 	 = isset($_POST['emp_pan'])?$_POST['emp_pan']:"";
			$emp_pf 	 = isset($_POST['emp_pf'])?$_POST['emp_pf']:"";
			$emp_uan 	 = isset($_POST['emp_uan'])?$_POST['emp_uan']:"";
			$pfCond 	 = isset($_POST['inlineRadioOptionspf'])?$_POST['inlineRadioOptionspf']:"";
			$emp_esi 	 = isset($_POST['emp_esi'])?$_POST['emp_esi']:"";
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
					if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif" || $imageFileType == "JPG" || $imageFileType == "JPEG") {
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
										
									$qrytrans="UPDATE employee SET p_type='".$_POST['p_type']."',name='".$name."',dob='".$dob."',gender='".$gender."',profile_pic='".$profile_pic."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',uan='".$emp_uan."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."',company='".$_SESSION['company']."' WHERE sno ='".$eee."' ";
									$restrans = $conn->query($qrytrans); 
									if($restrans){
										if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
											echo "<script>alert('Updated successfully');window.location='emp_list.php?p=1';</script>";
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
			// IF IMAGE FILE IS NOT SELECTED 
				$qrytrans="UPDATE employee SET p_type='".$_POST['p_type']."',name='".$name."',dob='".$dob."',gender='".$gender."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',uan='".$emp_uan."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."', company='".$_SESSION['company']."' WHERE sno ='".$eee."' ";
				$restrans = $conn->query($qrytrans); 
				if($restrans){
					echo "<script>alert('Updated successfully');window.location='emp_list.php?p=1';</script>";
				}
				else{
					echo "<script>alert('Email id (".$email.") already exists');</script>";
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
                <li><a href="emp_list.php?p=1">Employee List</a></li>
                <li class="active">Add Employee</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Add Employee</h1>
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
                                <form class="horizontal-form" action="edit_permanent.php" method="post"  enctype="multipart/form-data">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                    <label class="control-label">Photo</label>
                                                    <div class="col-md-12 col-sm-12 no-padding">
                                                        <div class="col-md-6 col-sm-12 no-padding">
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                                                  <img class="image" style="width:100%;height:100%;" src="<?php if($picname !== ''){echo "../../emp_pics/".$picname;}else{ echo "http://goodpickborg.com/admin/hr/ajaxPages/AAAAAA%26amp.png";} ?>" alt="Your Profile Photo">
                                                                </div>
                                                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;">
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
                                                    <input class="form-control" value="<?php echo $name ;?>" readonly name="emp_name" type="text">
													<input type="hidden" name="q" value="<?php echo $_POST['q'];?>"  />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
                                    <input id="emp_dob" name="emp_dob" class="form-control" placeholder="Date of Birth" value="<?php echo date('d-m-Y',strtotime($dob)) ;?>"  type="text">
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control" name="emp_gen" id="gender" >
                                                        <option value="">Select Gender</option> 
                                                        <option value="male" <?php if($gender == "male"){ echo "selected"; } ?> readonly>Male</option>
                                                        <option value="female" <?php if($gender == "female"){ echo "selected"; } ?> readonly>Female</option>
                                                        <option value="other" <?php if($gender == "other"){ echo "selected"; } ?> readonly>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reporting Manager</label>
                                                </div>
                                                <div class="col-md-7">
                                                        <input class="form-control" type="text" name="reporting_to" value="<?php echo $reporting ;?>"  />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Job Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control" name="p_type" >
                                                        <option value="">Select Job Type</option> 
                                                        <option value="Contract" <?php if($p_type == "Contract"){ echo "selected"; } ?> readonly>Contract</option>
                                                        <option value="Permanent" <?php if($p_type == "Permanent"){ echo "selected"; } ?> readonly>Permanent</option>
                                                        <option value="Trainee" <?php if($p_type == "Trainee"){ echo "selected"; } ?> readonly>Trainee</option>
                                                        <option value="DailyWages" <?php if($p_type == "DailyWages"){ echo "selected"; } ?> readonly>Daily Wages</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Status</label>
                                                </div>
                                                <div class="col-md-7" style="margin-bottom: 5px;">
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio1" value="Probation" <?php if($status == "Probation"){ echo "checked='true'"; } ?> >Probation
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio2" value="Confirmed" <?php if($status == "Confirmed"){ echo "checked='true'"; } ?> >Confirmed
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio3" value="Trainee" <?php if($status == "Trainee"){ echo "checked='true'"; } ?> >Trainee
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio6" value="Contract" <?php if($status == "Contract"){ echo "checked='true'"; } ?> >Contract
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio7" value="DailyWages" <?php if($status == "DailyWages"){ echo "checked='true'"; } ?> >Daily Wages
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio4" value="Terminated" <?php if($status == "Terminated"){ echo "checked='true'"; } ?> >Terminated
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio5" value="Resigned" <?php if($status == "Resigned"){ echo "checked='true'"; } ?> >Resigned
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date Of Joining *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Probation Period *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_ppY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $ppY ;?>" required >year
                                                    <input id="emp_ppM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $ppM ;?>" required>months
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Confirmation Date *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="confimationDate" name="cnfmDate" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $cnfmDate ;?>" required="">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Email *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_email" name="emp_email" class="form-control" placeholder="Email" type="email" value="<?php echo $email ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Mobile Number *</label>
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
                                                    <label class="control-label">Father's name *</label>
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
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text" value="<?php echo $fullName; ?>" required>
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
														<input class="form-control" name="emp_designation" type="text" placeholder="Select Designation" list="d1" value="<?php echo $designation; ?>" title="add custom designation if not exists." required>
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<select class="form-control select2" name="emp_dprt" id="emp_dprt" data-minimum-input-length="0" data-placeholder="Select Department" required>
															<option value="">Select Department</option>
                                                                                                                        <?php 
                                                                                                                        if($dprt != '') {
                                                                                                                            echo "<option selected value='$dprt'>$dprt</option>";
                                                                                                                        }
                                                                                                                        ?>
															<?php echo $department; ?>
														</select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <select class="form-control select2" name="emp_grade" id="emp_grade"  data-minimum-input-length="0" data-placeholder="Select Department" required>
                                                         <option value="">Select Grade</option>
                                                           <?php 
                                                        if($grade != '') {
                                                            echo "<option selected value='$grade'>$grade</option>";
                                                        }
                                                        ?> 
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
                                                        <input class="form-control" name="emp_location" type="text" placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists." required>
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
   <input class="form-control" name="cl" placeholder="CL"  value="<?php echo $cl; ?>" type="number" step="0.01" >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL"  value="<?php echo $pl; ?>" type="number" step="0.01" >
   </div>
   <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" value="<?php echo $sl; ?>" type="number" step="0.01" >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" value="<?php echo $lwp; ?>" type="number" step="0.01">
    </div>
	<label class="col-md-3 control-label">PAL</label>
   <div class="col-md-7">
   <input class="form-control" name="pal" placeholder="PAL" value="<?php echo $pal; ?>" type="number" step="0.01" >
    </div>
	<label class="col-md-3 control-label">MAL</label>
   <div class="col-md-7">
   <input class="form-control" name="mal" placeholder="MAL" value="<?php echo $mal; ?>" type="number" step="0.01" >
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
														<input class="form-control" name="emp_pan" placeholder="Pan Number" type="text" value="<?php echo $emp_pan; ?>" >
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
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary *</label>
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
                                         <!--<div class="row">-->
                                                 <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>

                                            </div>
                                            <!--</div>-->
                                    </div>
                                
                            </div>
                    </div>
                       
<!--                    <div class="col-md-12 col-sm-12 no-padding">
                        <button type="submit" name="submit" class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i> Submit </button>
                    </div>-->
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
?>


<!-------------------- ends : SELECT --------------->
<script type="text/javascript">
    $(function() {
$('#emp_doj').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#emp_doj').datepick(); 
$('#confimationDate').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#confimationDate').datepick(); 
$('#emp_dob').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#emp_dob').datepick(); 
});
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
			eid = <?php echo $_POST['q']; ?>;
		    $.ajax({
		    type: "POST",
		    url: "ajaxPages/emp_edit.php",
		    async: false,
		    data: {datafor:'rmvimg',eid : eid, },                     
		    dataType: "text",
		    success: function(cndata){   
				alert("Profile photo "+cndata);
				var img = "http://goodpickborg.com/admin/hr/ajaxPages/AAAAAA%26amp.png";
				$('.image').attr('src', img); 
			}
			}); 		 
			 
		});	
		
	});
	

</script>   






 

<?php 	
}
?>
 
 