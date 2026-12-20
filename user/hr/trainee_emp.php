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
		$rs4dgt = mysql_query($qry4city, $db) or die (mysql_error($db));
		$cities="";
		while ($row_city = mysql_fetch_array($rs4dgt)) {
            $cities .= "<option style='padding:5px !important;'>".$row_city['name']."</option>";
        }
		
        //--------------  CAPTURING DATA FROM BACKPAGE =================
		if(isset($_POST['emp_name'])){
			$name = $_POST['emp_name'];
			$dob = $_POST['emp_dob'];
			$reporting = $_POST['reporting_to'];
			$gender = $_POST['emp_sex'];
			//~~~
				
		}
		//else{
		//	echo "<script>alert('Something went wrong , Sorry !!');</script>";
		//	header("Location:add_emp.php?p=1");
		//}	
			
		
			//========================data capturing=======================================
			$doj 	     = isset($_POST['emp_doj'])?$_POST['emp_doj']:""; 
			$tpY	     = isset($_POST['emp_tpY'])?$_POST['emp_tpY']:"";
			$tpM         = isset($_POST['emp_tpM'])?$_POST['emp_tpM']:"";
			$contact     = isset($_POST['emp_contact'])?$_POST['emp_contact']:"";
			$email       = isset($_POST['emp_email'])?$_POST['emp_email']:"";
			$emrName     = isset($_POST['emp_emrName'])?$_POST['emp_emrName']:"";
			$emrContact  = isset($_POST['emp_emrContact'])?$_POST['emp_emrContact']:"";
			$fatherName  = isset($_POST['emp_fatherName'])?$_POST['emp_fatherName']:"";
			$spouseName  = isset($_POST['emp_spouseName'])?$_POST['emp_spouseName']:"";
			//~~~//$("#emp_dprt").select2("val","<?php echo $dprt; 
				//$("#emp_grade").select2("val","<?php echo $grade;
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
		    $cl          = isset($_POST['cl'])?$_POST['cl']:"";
			 $pl         = isset($_POST['pl'])?$_POST['pl']:"";
			 $rh         = isset($_POST['rh'])?$_POST['rh']:"";
			 $comp_off   = isset($_POST['comp_off'])?$_POST['comp_off']:"";
		if(isset($_POST['submit'])){
			if(isset($_FILES["profileImage"]["tmp_name"])){
				$check = getimagesize($_FILES["profileImage"]["tmp_name"]);
			}
			
			if($check != ""){// IF IMAGE FILE IS  SELECTED 
				//echo "<script>alert('".$num."');</script>";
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
				if(isset($_FILES["profileImage"]["tmp_name"])){
					$check = getimagesize($_FILES["profileImage"]["tmp_name"]);
				}
				if($check !== false) {
					//echo "<script>alert('File is an image - ".$check["mime"]."');</script>";
					$uploadOk = 1;
					if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif" ) {
						if ($_FILES["profileImage"]["size"] > 500000) {
							echo "<script>alert('Sorry, your file is too large.');</script>";
							$uploadOk = 0;
						}
						else{
							if ($uploadOk == 0) {
								echo "<script>alert('Sorry, your file was not uploaded.');</script>";
							} else {
							   // IF IMAGE UPLOADED
								$queryck="select * from employee where email= '".$_POST['emp_email']."' and company='".$_SESSION['company']."'";
								$rstrans = $conn->query($queryck);
								$num=  $rstrans->num_rows;
								//echo "<script>alert('".$num."');</script>";
								//###################  INSERT QUERY FOR EPLOYEE #####################
								if($num == 0){			
									$qrytrans="INSERT INTO employee (p_type,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,rh,comp_off,company) VALUES ('Trainee','".$name."','".$dob."','".$gender."','".$profile_pic."','".$reporting."','".$doj."','".$tpY."','".$tpM."','".$email."','Trainee','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$rh."','".$comp_off."','".$_SESSION['company']."') ";
									$restrans = $conn->query($qrytrans); 
									if($restrans){
										if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
											echo "<script>alert('employee (".$name.") is added successfully as a Trainee');window.location='emp_list.php?p=1';</script>";
										}else {
											echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
										}							
										
									}
								}
								else{
									echo "<script>alert('Email id (".$email.") already exists');</script>";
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
			else{  // IF IMAGE FILE IS NOT SELECTED 
				//###################  INSERT QUERY FOR EPLOYEE #####################
				$queryck="select * from employee where email= '".$_POST['emp_email']."' and company='".$_SESSION['company']."'";
				$rstrans = $conn->query($queryck);
				$num=  $rstrans->num_rows;
				//echo "<script>alert('".$num."');</script>";
				if($num == 0){			
					$qrytrans="INSERT INTO employee (p_type,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,rh,comp_off,company) VALUES ('Trainee','".$name."','".$dob."','".$gender."','".$reporting."','".$doj."','".$tpY."','".$tpM."','".$email."','Trainee','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$rh."','".$comp_off."','".$_SESSION['company']."') ";
					$restrans = $conn->query($qrytrans); 
					if($restrans){
						echo "<script>alert('employee (".$name.") is added successfully as a Trainee');window.location='emp_list.php?p=1';</script>";
					}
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
                                <form class="horizontal-form" action="trainee_emp.php" method="post"  enctype="multipart/form-data">
                                    <div class="form-body">
                                        <div class="row">
                                           <div class="form-group">
                                                <div class="col-md-12">
                                                    <label class="control-label">Photo</label>
                                                    <div class="col-md-12 col-sm-12 no-padding">
                                                        <div class="col-md-6 col-sm-12 no-padding">
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                                                  <img class="image" src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image" alt="Your Profile Photo">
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
													<label class="form-control label_light"><?php echo $name ;?></label>
                                                    <input value="<?php echo $name ;?>" name="emp_name" type="hidden">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control label_light"><?php echo $dob ;?></label>
													<input type="hidden" name="emp_dob" value="<?php echo $dob ;?>" />
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender</label>
                                                </div>
												<div class="col-md-7">
													<label class="form-control label_light"><?php echo $gender ;?></label>
													<input type="hidden" name="emp_sex" value="<?php echo $gender ;?>" />
												</div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reporting Manager</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control label_light"><?php echo $reporting ;?></label>
													<input type="hidden" name="reporting_to" value="<?php echo $reporting ;?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Job Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <label class="form-control label_light">Trainee</label>
												   <input type="hidden" name="emp_type" value="Trainee" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date Of Joining</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="12/13/2016" type="date" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Trainee Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_tpY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_tpY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $tpY ;?>" required >year
                                                    <input id="emp_tpM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_tpM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $tpM ;?>" required>months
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
   <input class="form-control" name="cl" placeholder="CL" type="number"  >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL" type="number"  >
   </div>
   <label class="col-md-3 control-label">RH</label>
   <div class="col-md-7">
   <input class="form-control" name="rh" placeholder="RH" type="number"  >
    </div>
	<label class="col-md-3 control-label">Comp-off</label>
   <div class="col-md-7">
   <input class="form-control" name="comp_off" placeholder="Comp-off" type="number"  ><!DOCTYPE html>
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
		$rs4dgt = mysql_query($qry4city, $db) or die (mysql_error($db));
		$cities="";
		while ($row_city = mysql_fetch_array($rs4dgt)) {
            $cities .= "<option style='padding:5px !important;'>".$row_city['name']."</option>";
        }
		
        //--------------  CAPTURING DATA FROM BACKPAGE =================
		if(isset($_POST['emp_name'])){
			$name = $_POST['emp_name'];
			$dob = $_POST['emp_dob'];
			$reporting = $_POST['reporting_to'];
			$gender = $_POST['emp_sex'];
			//~~~
				
		}
		//else{
		//	echo "<script>alert('Something went wrong , Sorry !!');</script>";
		//	header("Location:add_emp.php?p=1");
		//}	
			
		
			//========================data capturing=======================================
			$doj 	     = isset($_POST['emp_doj'])?$_POST['emp_doj']:""; 
			$tpY	     = isset($_POST['emp_tpY'])?$_POST['emp_tpY']:"";
			$tpM         = isset($_POST['emp_tpM'])?$_POST['emp_tpM']:"";
			$contact     = isset($_POST['emp_contact'])?$_POST['emp_contact']:"";
			$email       = isset($_POST['emp_email'])?$_POST['emp_email']:"";
			$emrName     = isset($_POST['emp_emrName'])?$_POST['emp_emrName']:"";
			$emrContact  = isset($_POST['emp_emrContact'])?$_POST['emp_emrContact']:"";
			$fatherName  = isset($_POST['emp_fatherName'])?$_POST['emp_fatherName']:"";
			$spouseName  = isset($_POST['emp_spouseName'])?$_POST['emp_spouseName']:"";
			//~~~//$("#emp_dprt").select2("val","<?php echo $dprt; 
				//$("#emp_grade").select2("val","<?php echo $grade;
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
		     $cl         = isset($_POST['cl'])?$_POST['cl']:"";
			 $pl         = isset($_POST['pl'])?$_POST['pl']:"";
			  $sl         = isset($_POST['sl'])?$_POST['sl']:"";
			 $lwp   = isset($_POST['lwp'])?$_POST['lwp']:"";
			 $pal   = isset($_POST['pal'])?$_POST['pal']:"";
			 $mal   = isset($_POST['mal'])?$_POST['mal']:"";
		if(isset($_POST['submit'])){
			if(isset($_FILES["profileImage"]["tmp_name"])){
				$check = getimagesize($_FILES["profileImage"]["tmp_name"]);
			}
			
			if($check != ""){// IF IMAGE FILE IS  SELECTED 
				//echo "<script>alert('".$num."');</script>";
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
				if(isset($_FILES["profileImage"]["tmp_name"])){
					$check = getimagesize($_FILES["profileImage"]["tmp_name"]);
				}
				if($check !== false) {
					//echo "<script>alert('File is an image - ".$check["mime"]."');</script>";
					$uploadOk = 1;
					if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif" ) {
						if ($_FILES["profileImage"]["size"] > 500000) {
							echo "<script>alert('Sorry, your file is too large.');</script>";
							$uploadOk = 0;
						}
						else{
							if ($uploadOk == 0) {
								echo "<script>alert('Sorry, your file was not uploaded.');</script>";
							} else {
							   // IF IMAGE UPLOADED
								$queryck="select * from employee where email= '".$_POST['emp_email']."' and company='".$_SESSION['company']."'";
								$rstrans = $conn->query($queryck);
								$num=  $rstrans->num_rows;
								//echo "<script>alert('".$num."');</script>";
								//###################  INSERT QUERY FOR EPLOYEE #####################
								if($num == 0){			
									$qrytrans="INSERT INTO employee (p_type,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,company) VALUES ('Trainee','".$name."','".$dob."','".$gender."','".$profile_pic."','".$reporting."','".$doj."','".$tpY."','".$tpM."','".$email."','Trainee','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."') ";
									$restrans = $conn->query($qrytrans); 
									if($restrans){
										if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
											echo "<script>alert('employee (".$name.") is added successfully as a Trainee');window.location='emp_list.php?p=1';</script>";
										}else {
											echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
										}							
										
									}
								}
								else{
									echo "<script>alert('Email id (".$email.") already exists');</script>";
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
			else{  // IF IMAGE FILE IS NOT SELECTED 
				//###################  INSERT QUERY FOR EPLOYEE #####################
				$queryck="select * from employee where email= '".$_POST['emp_email']."' and company='".$_SESSION['company']."'";
				$rstrans = $conn->query($queryck);
				$num=  $rstrans->num_rows;
				//echo "<script>alert('".$num."');</script>";
				if($num == 0){			
					$qrytrans="INSERT INTO employee (p_type,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,company) VALUES ('Trainee','".$name."','".$dob."','".$gender."','".$reporting."','".$doj."','".$tpY."','".$tpM."','".$email."','Trainee','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."') ";
					$restrans = $conn->query($qrytrans); 
					if($restrans){
						echo "<script>alert('employee (".$name.") is added successfully as a Trainee');window.location='emp_list.php?p=1';</script>";
					}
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
                                <form class="horizontal-form" action="trainee_emp.php" method="post"  enctype="multipart/form-data">
                                    <div class="form-body">
                                        <div class="row">
                                           <div class="form-group">
                                                <div class="col-md-12">
                                                    <label class="control-label">Photo</label>
                                                    <div class="col-md-12 col-sm-12 no-padding">
                                                        <div class="col-md-6 col-sm-12 no-padding">
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                                                  <img class="image" src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image" alt="Your Profile Photo">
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
													<label class="form-control label_light"><?php echo $name ;?></label>
                                                    <input value="<?php echo $name ;?>" name="emp_name" type="hidden">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">Date Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control label_light"><?php echo $dob ;?></label>
													<input type="hidden" name="emp_dob" value="<?php echo $dob ;?>" />
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Gender</label>
                                                </div>
												<div class="col-md-7">
													<label class="form-control label_light"><?php echo $gender ;?></label>
													<input type="hidden" name="emp_sex" value="<?php echo $gender ;?>" />
												</div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reporting Manager</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control label_light"><?php echo $reporting ;?></label>
													<input type="hidden" name="reporting_to" value="<?php echo $reporting ;?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Job Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <label class="form-control label_light">Trainee</label>
												   <input type="hidden" name="emp_type" value="Trainee" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date Of Joining</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="12/13/2016" type="date" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Trainee Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_tpY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_tpY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $tpY ;?>" required >year
                                                    <input id="emp_tpM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_tpM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $tpM ;?>" required>months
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
   <input class="form-control" name="cl" placeholder="CL" type="number"  >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL" type="number"  >
   </div>
    <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" type="number"  >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" type="number"  >
    </div>
	<label class="col-md-3 control-label">PAL</label>
   <div class="col-md-7">
   <input class="form-control" name="pal" placeholder="PAL" type="number"  >
    </div>
	<label class="col-md-3 control-label">MAL</label>
   <div class="col-md-7">
   <input class="form-control" name="mal" placeholder="MAL" type="number"  >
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
                        <i class="fa fa-plus"></i> Submit </button>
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
   
   //----------- select ==============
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
                        <i class="fa fa-plus"></i> Submit </button>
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
   
   //----------- select ==============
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