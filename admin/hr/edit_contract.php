<!DOCTYPE html>
<?php
include_once('chklogin.php');
include_once('employee_sync_function.php');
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
	    visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Edit Contract Employee', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
	  
		// ===== HR Setting For Flat/Percentage ---
        $hr_sett_info="select hra_type, edu_all_type from hr_setting where company_id='".$_SESSION['company_id']."' limit 1";
        $hr_info = mysql_query($hr_sett_info, $db) or die (mysql_error($db));
        $row_hr_info = mysql_fetch_assoc($hr_info);
        $row_hr_num = mysql_num_rows($hr_info);
        if($row_hr_num > 0){
            $hra_type = $row_hr_info['hra_type'];
            $edu_all_type = $row_hr_info['edu_all_type'];
        } else {
            $hra_type = '0';
            $edu_all_type = '0';
        }
        // ===== HR Setting For Flat/Percentage #END ---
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
		$aaa="company='".$_SESSION['company']."'";
    $qrytrans="select * from public_settings where ".$aaa;  //	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){
            $btn_type='Update Now';
            $esi=$rowtrans['esi'];
            $esi_per=$rowtrans['esi_per'];
            $pf_per=$rowtrans['pf_per'];
            $annual_de=$rowtrans['annual_de'];
            $max_c=$rowtrans['max_c'];
            $max_d=$rowtrans['max_d'];
            $max_d1=$rowtrans['max_d1'];
            $cl1=$rowtrans['cl1'];
            $pl1=$rowtrans['pl1'];
            $sl1=$rowtrans['sl1'];
            $lwp1=$rowtrans['lwp1'];
            $pal1=$rowtrans['pal1'];
            $mal1=$rowtrans['mal1'];
            $atten_by_bio = $rowtrans['atten_by_bio'];
        }
        
			$eee = $_POST['q']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and sno ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$name 		 = $row_data['name'];
                $status 	 = $row_data['status'];
                $p_type 	 = $row_data['p_type'];
                $sal_by 	 = $row_data['sal_by'];
                $bankname    = $row_data['bank_name'];
                $accno       = $row_data['acc_no'];
                $ifsccode    = $row_data['ifsc_code'];
                $name 		 = $row_data['name'];
				$dob 		 = $row_data['dob'];
				$reporting   = $row_data['report_to'];
				$gender_v 	 = $row_data['gender'];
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
                $emp_bio_id  = $row_data['emp_bio_id'];
				$dprt 		 = $row_data['department'];
				$grade		 = $row_data['grade'];
				$designation = $row_data['designation'];
				$cl          = $row_data['cl'];
				$pl          = $row_data['pl'];
				$sl          = $row_data['sl'];
				$lwp         = $row_data['lwp'];
				$pal         = $row_data['pal'];
				$mal         = $row_data['mal'];
				$location 	 = $row_data['location'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
                $emp_tVehicle_maintenance  = $row_data['emp_tVehicle_maintenance'];
				$emp_tCompensatory = $row_data['emp_tCompensatory'];
				$emp_tBouns  = $row_data['emp_tBouns'];
                                                                        
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$picname	 = $row_data['profile_pic'];
				$tds	 = $row_data['tds'];
				$tds_percentage	 = $row_data['tds_percentage'];
				$emp_code_sno     =     $row_data['sno'];
			}
			
			 //--------------  Department ======================
		$qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";	 
        $rs_department=  mysql_query($qry_department,$db);
        $department="";
        while ($row_department = mysql_fetch_array($rs_department)) {
            if($dprt == $row_department['name']) { $sel_d ='selected'; } else{ $sel_d =''; }
            $department .= "<option $sel_d value='".$row_department['name']."'>".$row_department['name']."</option>";
        }	
		if(isset($_POST['submit'])){
			
			
			
			// check employee id exist or not =========
			$chk1 ="select eid from employee where company='".$_SESSION['company']."' and eid ='".$_POST['emp_code']."' and sno != '".$_POST['emp_code_sno']."' ";
			$rslt = mysql_query($chk1, $db) or die (mysql_error($db));
			$rowcount=mysql_num_rows($rslt);
			if( $rowcount > 0){
				echo "<script>alert('Error:- Employee Id already in Use. Please try again !!!');window.location='emp_list.php?p=1';</script>";
				die();
			}
			// ================
			// === Update Attandance table for emp code 
			$updFEmpCode ="select eid from employee where sno = '".$_POST['emp_code_sno']."' ";
			$updFEmpCodeRun = mysql_query($updFEmpCode, $db) or die (mysql_error($db));
			while ($empRow = mysql_fetch_array($updFEmpCodeRun)) {
				$empCodeVal = $empRow['eid'];
			}
			$updAttandance="UPDATE attendance SET empid='".$_POST['emp_code']."' where company_id='".$_SESSION['company_id']."' and empid ='".$empCodeVal."' ";
			$updAttandanceRun = $conn->query($updAttandance);
			
			
			// ===================================
		
                    $emp_doj1 = date('Y-m-d',strtotime($_POST['emp_doj']));
                $cont_end1 = date('Y-m-d',strtotime($_POST['cont_end']));
                $emp_dob1 = date('Y-m-d',strtotime($_POST['emp_dob']));
			//========================data capturing=======================================
			$name 		 = isset($_POST['emp_name'])?$_POST['emp_name']:""; 
			$dob 		 = isset($_POST['emp_dob'])?$emp_dob1:"";
            $status 	 = isset($_POST['inlineRadioOptions'])?$_POST['inlineRadioOptions']:""; 
			$reporting   = isset($_POST['reporting_to'])?$_POST['reporting_to']:""; 
			$gender 	 = isset($_POST['emp_sex'])?$_POST['emp_sex']:"";
			$ced 	     = isset($_POST['cont_end'])?$cont_end1:""; 
			$doj 	     = isset($_POST['emp_doj'])?$emp_doj1:""; 
			$cpY	     = isset($_POST['emp_cpY'])?$_POST['emp_cpY']:"";
			$cpM         = isset($_POST['emp_cpM'])?$_POST['emp_cpM']:"";
			$contact     = isset($_POST['emp_contact'])?$_POST['emp_contact']:"";
			$email       = isset($_POST['emp_email'])?$_POST['emp_email']:"";
			$emrName     = isset($_POST['emp_emrName'])?$_POST['emp_emrName']:"";
			$emrContact  = isset($_POST['emp_emrContact'])?$_POST['emp_emrContact']:"";
			$fatherName  = isset($_POST['emp_fatherName'])?$_POST['emp_fatherName']:"";
			$spouseName  = isset($_POST['emp_spouseName'])?$_POST['emp_spouseName']:"";
            $bankname    = isset($_POST['emp_bankName'])?$_POST['emp_bankName']:"";
            $sal_by      = isset($_POST['sal_by'])?$_POST['sal_by']:"";
            $accno       = isset($_POST['emp_accno'])?$_POST['emp_accno']:"";
            $ifsccode    = isset($_POST['emp_ifsccode'])?$_POST['emp_ifsccode']:"";
			//~~~//$("#emp_dprt").select2("val","<?php echo $dprt; 
			//~~~//$("#emp_grade").select2("val","<?php echo $grade;
			$cl          =isset($_POST['cl'])?$_POST['cl']:"";
            $pl          =isset($_POST['pl'])?$_POST['pl']:""; 			
			$sl          =isset($_POST['sl'])?$_POST['sl']:""; 			
			$lwp          =isset($_POST['lwp'])?$_POST['lwp']:""; 			
			$pal          =isset($_POST['pal'])?$_POST['pal']:""; 			
			$mal          =isset($_POST['mal'])?$_POST['mal']:""; 
			$fullName 	 = isset($_POST['emp_fullName'])?$_POST['emp_fullName']:"";
			$empCode 	 = isset($_POST['emp_code'])?$_POST['emp_code']:"";
            $emp_bio_id  = isset($_POST['emp_bio_id'])?$_POST['emp_bio_id']:"";
			$dprt 		 = isset($_POST['emp_dprt'])?$_POST['emp_dprt']:"";  $depart = $dprt;
			$grade		 = isset($_POST['emp_grade'])?$_POST['emp_grade']:""; $ggrade = $grade;
			$designation = isset($_POST['emp_designation'])?$_POST['emp_designation']:"";
			$location 	 = isset($_POST['emp_location'])?$_POST['emp_location']:"";
			//~~~
			$basicSalary = isset($_POST['emp_basicSalary'])?$_POST['emp_basicSalary']:"";
			$hra		 = isset($_POST['emp_hra'])?$_POST['emp_hra']:"";
			$eAllowance  = isset($_POST['emp_eAllowance'])?$_POST['emp_eAllowance']:"";
			$tAllowance  = isset($_POST['emp_tAllowance'])?$_POST['emp_tAllowance']:"";
	$emp_tBouns  = isset($_POST['emp_tBouns'])?$_POST['emp_tBouns']:"";
			$emp_tVehicle_maintenance = isset($_POST['emp_tVehicle_maintenance'])?$_POST['emp_tVehicle_maintenance']:"";
			$emp_tCompensatory  = isset($_POST['emp_tCompensatory'])?$_POST['emp_tCompensatory']:"";
			$total_sal  = isset($_POST['total_sal'])?$_POST['total_sal']:"";
			
			$tds_p  = isset($_POST['tds'])?$_POST['tds']:"";
			$tds_percentage_p  = isset($_POST['tds_percentage'])?$_POST['tds_percentage']:"";
			
			
                        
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
									
									$qrytrans="UPDATE employee SET p_type='".$_POST['p_type']."',total_sal='".$total_sal."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."',name='".$fullName."',dob='".$dob."',gender='".$gender."',profile_pic='".$profile_pic."',report_to='".$reporting."',join_date='".$doj."',cont_end='".$ced."',tpY='".$cpY."',tpM='".$cpM."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',full_name='".$fullName."',eid='".$empCode."', emp_bio_id = '".$emp_bio_id."', designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."' ,cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' , r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."', tds='".$tds_p."', tds_percentage='".$tds_percentage_p."', sal_by = '".$sal_by."', bank_name='".$bankname."' ,acc_no='".$accno."',ifsc_code='".$ifsccode."' WHERE sno ='".$eee."' ";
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
				
					$qrytrans="UPDATE employee SET p_type='".$_POST['p_type']."',total_sal='".$total_sal."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."',name='".$fullName."',dob='".$dob."',gender='".$gender."',report_to='".$reporting."',join_date='".$doj."',cont_end='".$ced."',tpY='".$cpY."',tpM='".$cpM."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',full_name='".$fullName."',eid='".$empCode."', emp_bio_id = '".$emp_bio_id."', designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' , r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."', tds='".$tds_p."', tds_percentage='".$tds_percentage_p."', sal_by = '".$sal_by."', bank_name='".$bankname."' ,acc_no='".$accno."',ifsc_code='".$ifsccode."' WHERE sno ='".$eee."' ";
					$restrans = $conn->query($qrytrans); 
					
					sync_employee_to_ns9($eee);
					if($restrans){						
						echo "<script>alert('Updated is successfully');window.location='contract_detail.php?p=1';</script>";				
					}
				
				//*********************************************************************
			}
			
			 visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource/Updated Contract Employee', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
				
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
                <li class="active">Modify Contract Employee</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Modify Contract Employee</h1>
        </section>
	<!---------------------------------------    Basic Detail    --------------------------------------->
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Personal Detail
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form class="horizontal-form" action="edit_contract.php" method="post"  enctype="multipart/form-data">
								<input type="hidden" name="emp_code_sno" value="<?=$emp_code_sno;?>" />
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
                                                                                        <div class="form-group" style="display: none;">
                                                <div class="col-md-5">
                                                    <label class="control-label">First Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input class="form-control" value="<?php echo $fullName ;?>" name="emp_name" type="text">
													<input type="hidden" name="q" value="<?php echo $_POST['q'];?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth *</label>
                                                </div>
                                                <div class="col-md-7">
													<input id="emp_dob" name="emp_dob" class="form-control" placeholder="Date of Birth" value="<?php echo $dob ;?>" type="text" required>
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender *</label>
                                                </div>
												<div class="col-md-7">
													<select class="form-control" name="emp_sex" id="gender"  required>
															<option value="">Select Gender</option>
															<option value="male" <?php if($gender_v == "male"){ echo "selected"; } ?> >Male</option>
															<option value="female" <?php if($gender_v == "female"){ echo "selected"; } ?> >Female</option>
															<option value="other" <?php if($gender_v == "other"){ echo "selected"; } ?> >Other</option>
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
                                                <div class="col-md-7 shift" style="margin-bottom: 5px;">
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
                                                    <label class="control-label">Start Date *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">End Date *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="cont_end" name="cont_end" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $ced ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Contract Period *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_tpY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $cpY ;?>" required >year
                                                    <input id="emp_tpM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_cpM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $cpM ;?>" required>months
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

                <!----Shree---->
                <div class="col-md-6">
                <div class="portlet box yellow">
                                <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Bank Details
                                    
                                </div>
                            </div>
                            <div class="portlet-body form">
                                   <div class="form-body">
                                        <div class="row">

                                            <!-- Field Start -->
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Salary By</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control" name="sal_by" >
                                                        <option value="Bank">Bank</option>
                                                        <option <?php if($sal_by == 'Cash'){ echo "selected"; } ?> value="Cash">Cash</option>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="form-group sale_by">
                                                <div class="col-md-5">
                                                    <label class="control-label">Bank Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_bankName" name="emp_bankName" class="form-control" placeholder="Bank Name" type="text" value="<?php echo $bankname; ?>">
                                                </div>
                                            </div>

                                            <div class="form-group sale_by">
                                                <div class="col-md-5">
                                                    <label class="control-label">Account Number</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_accno" name="emp_accno" class="form-control" placeholder="Account Number" type="text" value="<?php echo $accno; ?>">
                                                </div>
                                            </div>

                                            <div class="form-group sale_by">
                                                <div class="col-md-5">
                                                    <label class="control-label">IFSC Code</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_ifsccode" name="emp_ifsccode" class="form-control" placeholder="IFSC Code" type="text" value="<?php echo $ifsccode; ?>">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                              </div>
                        </div>
                    </div>

                <!-----Shree --->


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
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text" value="<?php echo $fullName; ?>" required="">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Code<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" id="emp_code" name="emp_code" placeholder="Employee Code" type="text" value="<?php echo $empCode; ?>" onchange="check_emp_code(this.value)" required>
														<div style="color: red;" class="emp_code_error"></div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: <?php if($atten_by_bio == 'Yes'){ echo "block";} else { echo "none";} ?>">
                                                    <label class="col-md-5 control-label">Emp Biometric Id</label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" id="emp_bio_id" name="emp_bio_id" placeholder="Employee Biometric Id" type="text" value="<?php echo $emp_bio_id; ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7"> 
                                                        <input class="form-control" name="emp_designation" type="text" placeholder="Select Designation" list="d1" value="<?php echo $designation; ?>" title="add custom designation if not exists." required="">
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<select class="form-control select2" name="emp_dprt" id="emp_dprt" data-minimum-input-length="0" value="<?php echo $dprt; ?>" data-placeholder="Select Department" required>
															<!--<option value="">Select Department</option>-->
															 <?php 
                                                                                                                        if($dprt != '') {
                                                                                                                            echo "<option selected value='$dprt'>$dprt</option>";
                                                                                                                        }
                                                                                                                        ?>
                                                                                                                            <?php echo department_list($db,$_SESSION['company_id']); ?>
														</select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_grade" type="text" list="d3" value="<?php echo $grade; ?>" required="">
                                                            <datalist id="d3" >
                                                              <?php
                                                              for($rk=1;$rk<19;$rk++){
                                                                  echo "<option value='G$rk'>G$rk</option>";
                                                              }
                                                              ?>
                                                            </datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Location <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_location" type="text" placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists." required="">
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
<i class="fa fa-calendar"></i>   Leaves Credited Per Month
</div>
</div>
 <div class="portlet-body form">
  <div class="form-body">
   <div class="row">
   <div class="form-group">
   <label class="col-md-3 control-label">CL</label>
   <div class="col-md-7">
   <input class="form-control" name="cl" placeholder="CL"  value="<?php if($cl>0){ echo $cl; }else{ echo $cl1; } ?>" type="number" step="0.01" >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL"  value="<?php if($pl>0){ echo $pl; }else{ echo $pl1; } ?>" type="number" step="0.01" >
   </div>
   <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" value="<?php if($sl>0){ echo $sl; }else{ echo $sl1; } ?>" type="number" step="0.01" >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" value="<?php if($lwp>0){ echo $lwp; }else{ echo $lwp1; }  ?>" type="number" step="0.01">
    </div>
	<label class="col-md-3 control-label">PAL</label>
   <div class="col-md-7">
   <input class="form-control" name="pal" placeholder="PAL" value="<?php if($pal>0){ echo $pal; }else{ echo $pal1; }  ?>" type="number" step="0.01" >
    </div>
	<label class="col-md-3 control-label">MAL</label>
   <div class="col-md-7">
   <input class="form-control" name="mal" placeholder="MAL" value="<?php if($mal>0){ echo $mal; }else{ echo $mal1; }  ?>" type="number" step="0.01" >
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
                                    <i class="fa fa-calendar"></i>Gross Salary Calculator
                                </div>
                            </div>
                            <div class="portlet-body form">
                                
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary *</label>
                                                  <input name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0"  value="<?php echo $basicSalary; ?>"  placeholder="Basic Salary" type="number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">HRA <?php if($hra_type == '0'){ echo "%";} ?></label>
                                                  <input step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm"  value="<?php echo $hra; ?>" placeholder="HRA" type="number" >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance <?php if($edu_all_type == '0'){ echo "%";} ?></label>
                                                  <input step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" class="form-control input-sm"  value="<?php echo $eAllowance; ?>"  placeholder="Education Allowance " type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" class="form-control input-sm" value="<?php echo $tAllowance; ?>" placeholder="Transport Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Medical Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tBouns" id="emp_tBouns" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tBouns; ?>" placeholder="Medical Allowance (INR)" type="number">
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
                                                  <label class="control-label">Gross Annual Salary :</label>
                                                  <label class="form-control" id="total_sal12"><?php echo $total_sal*12;?></label> 
                                                </div>
                                            </div>
											
											<!--------------------->
											<div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label"> TDS Applicable</label>
												  <select class="form-control input-sm" name="tds" onchange="tdsSelect(this.value)">
													<option <?php if($tds=='2'){ echo 'selected'; } ?> value="2">No</option>
													<option <?php if($tds=='1'){ echo 'selected'; } ?> value="1">Yes</option>
												  </select>
                                                  
                                                </div>
                                            </div>
											
											<div class="col-md-3 tds_perc" style="<?php if($tds=='2'){ echo 'display: none;'; } ?>">
                                                <div class="form-group">
                                                  <label class="control-label">TDS Percentage(%)</label>
												  <!--<input name="tds_percentage" id="tds_percentage" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $tds_percentage; ?>" placeholder="Tds Percentage(%)" type="number">-->
												  <input name="tds_percentage" id="tds_percentage" class="form-control input-sm" value="<?php echo $tds_percentage; ?>" placeholder="Tds Percentage(%)" type="text">
                                                </div>
                                            </div>
											<!---------------------->
                                           
                                        </div>
                                               <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>

                                            </div>
                                    </div>
                                
                            </div>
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

      <script>
         cal_sal_val();
     function cal_sal_val(){
         var val1 = $("#emp_basicSalary").val() ;
         var val2 = val1 * $("#emp_hra").val()  / 100;
         var val3 = val1 *  $("#emp_allowance").val()  / 100;
         var val4 = $("#emp_tAllowance").val() ;
         var val5 = $("#emp_tBouns").val() ;
         var val6 = $("#emp_tCompensatory").val() ;
         var val7 = $("#emp_tVehicle_maintenance").val();
		 
		 // if - tds calculated--
		 //var my_total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7);
		 //var val8 = ( ($("#tds_percentage").val() / 100)* my_total_val_sal );
         //var total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7) - parseFloat(val8);
		 // else -- tds not calculated--
		 var total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7);
         //alert('test'+val8+'-'+$("#total_sal").val());
		total_val_sal1 =total_val_sal * 12; 
         $("#total_sal").val(total_val_sal.toFixed(2)) ;
         $("#total_sal1").html(total_val_sal.toFixed(2)) ;
         $("#total_sal12").html(total_val_sal1.toFixed(2)) ;
     }
     </script>
 <!--------------------starts : SELET  --------------->
<script src="plugins/ang/select/select2.full.min.js"></script>

 
<script type="text/javascript">
	$(function() {
$('#emp_doj').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#emp_doj').datepick(); 
$('#cont_end').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#cont_end').datepick(); 
$('#emp_dob').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#emp_dob').datepick(); 
});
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

<script type="text/javascript">
	function tdsSelect(id){
		var id = id;
		if(id == 1){
			$('.tds_perc').css('display', 'block');
		} else {
			$('.tds_perc').css('display', 'none');
			$("#tds_percentage").val(0);
			//cal_sal_val();
		}
	}
</script>

<script type="text/javascript">
function check_emp_code(emp_code){
	var emp_code = emp_code;
	var sno = <?=$emp_code_sno;?>;
	
	$.ajax({
		type: "POST",
		url: "ajaxPages/find_emp_code.php", 
		async: false,
		data: {emp_code : emp_code, sno : sno },
		dataType: "text",
		success: function(response){
			console.log(response);
			var str = response;
			var st = str.trim();
			if(st == 'ok'){
				$('#emp_code').val('');
				$('.emp_code_error').text('Employee Code Already in Use !!'); 
			} else {
				$('.emp_code_error').text('');
			} 
		}
	});
	
}

</script>