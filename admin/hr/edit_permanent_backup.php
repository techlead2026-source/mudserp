<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

ini_set('display_errors', '1');
	ini_set('display_startup_errors', '1');
	error_reporting(E_ALL); 
	
include_once('chklogin.php');
include_once('employee_sync_function.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource / Employee On roll Edit Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
        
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
            $cl1=$rowtrans['cl'];
            $pl1=$rowtrans['pl'];
            $sl1=$rowtrans['sl'];
            $lwp1=$rowtrans['lwp'];
            $pal1=$rowtrans['pal'];
            $mal1=$rowtrans['mal'];
            $atten_by_bio = $rowtrans['atten_by_bio'];
        }
		//--------------  CAPTURING DATA FROM query =================
		
			$eee = $_GET['id']; // Employee ID 
			$qry4ddc ="select * from employee where company='".$_SESSION['company']."' and sno ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$name 		 = $row_data['name'];
                $p_type 		 = $row_data['p_type'];
				
				
                $biometric_employee_code = $row_data['biometric_employee_code'];
                $serial_no_in 		 = $row_data['serial_no_in'];
                $serial_no_out 		 = $row_data['serial_no_out'];
                $prp_code 		 = $row_data['prp_code'];
				
				
                $sal_by 		 = $row_data['sal_by'];
				$dob 		 = $row_data['dob'];
				$reporting   = $row_data['report_to'];
				$gender 	 = $row_data['gender'];
				$status 	 = $row_data['status'];
                
				$doj 	     = $row_data['join_date'];
				$reg_date 	     = $row_data['reg_date'];
				$cnfmDate 	     = $row_data['confirmation_date'];
				$ppY	     = $row_data['tpY'];
				$ppM         = $row_data['tpM'];
				$contact     = $row_data['contact'];
				$email       = $row_data['email'];
				$emrName     = $row_data['e_name'];
				$emrContact  = $row_data['e_contact'];
				$fatherName  = $row_data['f_name'];
				$spouseName  = $row_data['spouse_name'];
                $bankname    = $row_data['bank_name'];
                $accno       = $row_data['acc_no'];
                $ifsccode    = $row_data['ifsc_code'];
				$fullName 	 = $row_data['full_name'];
				
				$mannual_attendance 	 = $row_data['mannual_attendance'];
				$hlw 	 = $row_data['hlw'];
				$short_hrs 	 = $row_data['short_hrs'];
				$late_punching 	 = $row_data['late_punching'];
				
				$empCode 	 = $row_data['eid'];
                $emp_bio_id  = $row_data['emp_bio_id'];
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
				$pfCond 	 = $row_data['pf_condition'];
				$basicSalary = $row_data['b_salary'];
				$hra		 = $row_data['hra'];
				$eAllowance  = $row_data['ea'];
				$tAllowance  = $row_data['ta'];
				$emp_tVehicle_maintenance  = $row_data['emp_tVehicle_maintenance'];
                $emp_tVehicle_maintenance1  = $row_data['emp_tVehicle_maintenance1'];
                $emp_tVehicle_maintenance2  = $row_data['emp_tVehicle_maintenance2'];
                $mobile_allownce = $row_data['mobile_allownce'];
				$emp_tCompensatory = $row_data['emp_tCompensatory'];
				$emp_tBouns  = $row_data['emp_tBouns'];
				$picname	 = $row_data['profile_pic'];
				$total_sal	 = $row_data['total_sal'];
                                $e_esi_setting	 = $row_data['e_esi_setting'];
				$e_pf_setting	 = $row_data['e_pf_setting'];
				$e_tds_set	 = $row_data['e_tds_set']; 
                                 $degree1 	 = $row_data['degree'];
                                $university1     = $row_data['university'];
                                $from1     =       $row_data['from_year'];
                                $to1       =       $row_data['to_year'];
                                $percentage1     = $row_data['percentage'];
                                $stream1     =    $row_data['stream'];
                                $snoemp1     =      $row_data['snoemp'];
                                $organisation1 =    $row_data['organisation'];
                                $designation_emp1 = $row_data['designation_emp'];
                                $fromemp1 =         $row_data['from_emp'];
                                $toemp1 =            $row_data['to_emp'];
                                $annualctc1 =         $row_data['annual_ctc'];
                                $snofam1 =           $row_data['snofam'];
                                $familyname1 =      $row_data['family_name'];
                                $familyrel1 =         $row_data['family_relation'];
                                $familyoccuption1 =  $row_data['family_occuption'];
                                $familydob1   =       $row_data['family_dob'];
                                $refname     =        $row_data['reference_name'];
                          $reforganisation     = $row_data['reference_org'];
                          $refdesignation     = $row_data['reference_desig'];
                          $refnumber     =     $row_data['reference_no'];
                          $refname1     =        $row_data['reference_name1'];
                          $reforganisation1     = $row_data['reference_org1'];
                          $refdesignation1     = $row_data['reference_desig1'];
                          $refnumber1     =     $row_data['reference_no1'];
						  $emp_code_sno     =     $row_data['sno'];
			}

            $qry4ddc ="select * from employee_sal_setting where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$fixed_salary = $row_data['fixed_salary'];
                $inc_extra = $row_data['inc_extra'];
                $inc_late = $row_data['inc_late'];
			}

            $qry4ddc ="select * from employee_pf_esi_pan where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$include_pf = $row_data['include_pf'];
                $include_esi = $row_data['include_esi'];
                $pan_number = $row_data['pan_number'];
                $esi_number = $row_data['esi_number'];
                $pf_number = $row_data['pf_number'];
                $esi_setting = $row_data['esi_setting'];
                $pf_setting = $row_data['pf_setting'];
                $tds_setting = $row_data['tds_setting'];
			}

            
		//--------------  CAPTURING DATA FROM BACKPAGE =================
		
		
		if(isset($_POST['submit'])){
			
			//echo $eee ; die;
			$date_of_joining = $_POST['emp_doj'];
			$date_of_joining = date('Y-m-d', strtotime($date_of_joining));
			$joining_day = date('d', strtotime($date_of_joining));
			$first_date_of_month = date('Y-m-01', strtotime($date_of_joining));
			
			if($joining_day >= 1 && $joining_day <= 7){
										$cl_cr = 2;
									}
									elseif($joining_day >= 8 && $joining_day <= 15){
										$cl_cr = 1;
									}
									elseif($joining_day >= 16 && $joining_day <= 22){
										$cl_cr = 0.5;
									}
									else{
										$cl_cr = 0;
									}
									
								$qry = "
					SELECT cl_cr
					FROM leave_details
					WHERE emp_id='$eee'
					AND leave_months='$first_date_of_month'
					LIMIT 1
					";

					$rs = mysqli_query($conn, $qry);

					$add_cl = true;

					if(mysqli_num_rows($rs) > 0)
					{
						$row = mysqli_fetch_assoc($rs);

						if($row['cl_cr'] > 0)
						{
							$add_cl = false;
						}
					}

			if($add_cl)
			{
			   $qry_ins_leave = "INSERT INTO leave_details SET
												emp_id = '$eee',
												company_id = '".$_SESSION['company_id']."',
												leave_id = '0',
												cl_cr = '$cl_cr',
												cl_dr = '0',
												pl_cr = '0',
												pl_dr = '0',
												sl_cr = '0',
												sl_dr = '0',
												lwp_cr = '0',
												lwp_dr = '0',
												pal_cr = '0',
												pal_dr = '0',
												mal_cr = '0',
												mal_dr = '0',
												leave_months = '$first_date_of_month'";
											mysqli_query($conn, $qry_ins_leave); 
			}
			else
			{
				
			}
			
			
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
			
			
			$updAttandance="UPDATE request_leave SET user_id='".$_POST['emp_code']."' where company_id='".$_SESSION['company_id']."' and user_id ='".$empCodeVal."' ";
			$updAttandanceRun = $conn->query($updAttandance);
			
			
			// ===================================
			
		//========================data capturing=======================================
            $emp_doj1 = date('Y-m-d',strtotime($_POST['emp_doj']));
			if($_POST['reg_date'] != '' && $_POST['reg_date'] != '0000-00-00'){
				$reg_date = date('Y-m-d',strtotime($_POST['reg_date']));
			}else{
				$reg_date = '';
			}
            $dob1 = date('Y-m-d',strtotime($_POST['emp_dob']));
            $emp_gen =$_POST['emp_gen'];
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
            $bankname    = isset($_POST['emp_bankName'])?$_POST['emp_bankName']:"";
            $sal_by      = isset($_POST['sal_by'])?$_POST['sal_by']:"";
            $fixed_salary      = isset($_POST['fixed_salary'])?$_POST['fixed_salary']:"";
            $accno       = isset($_POST['emp_accno'])?$_POST['emp_accno']:"";
            $ifsccode    = isset($_POST['emp_ifsccode'])?$_POST['emp_ifsccode']:"";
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
            $emp_bio_id  = isset($_POST['emp_bio_id'])?$_POST['emp_bio_id']:"";
			$dprt 		 = isset($_POST['emp_dprt'])?$_POST['emp_dprt']:"";  $depart = $dprt;
			$grade		 = isset($_POST['emp_grade'])?$_POST['emp_grade']:""; $ggrade = $grade;
			$designation = isset($_POST['emp_designation'])?$_POST['emp_designation']:"";
			$location 	 = isset($_POST['emp_location'])?$_POST['emp_location']:"";
			
			$emp_pan 	 = isset($_POST['emp_pan'])?$_POST['emp_pan']:"";
			$emp_pf 	 = isset($_POST['emp_pf'])?$_POST['emp_pf']:""; 
			$pfCond 	 = isset($_POST['inlineRadioOptionspf'])?$_POST['inlineRadioOptionspf']:"";
			$emp_esi 	 = isset($_POST['emp_esi'])?$_POST['emp_esi']:"";
			//~~~ 
			$basicSalary = isset($_POST['emp_basicSalary'])?$_POST['emp_basicSalary']:"";
			$hra		 = isset($_POST['emp_hra'])?$_POST['emp_hra']:"";
			$eAllowance  = isset($_POST['emp_eAllowance'])?$_POST['emp_eAllowance']:"";
			$tAllowance  = isset($_POST['emp_tAllowance'])?$_POST['emp_tAllowance']:"";
			$emp_tBouns  = isset($_POST['emp_tBouns'])?$_POST['emp_tBouns']:"";
			$emp_tVehicle_maintenance = isset($_POST['emp_tVehicle_maintenance'])?$_POST['emp_tVehicle_maintenance']:"";
            $emp_tVehicle_maintenance1 = isset($_POST['emp_tVehicle_maintenance1'])?$_POST['emp_tVehicle_maintenance1']:"";
            $emp_tVehicle_maintenance2 = isset($_POST['emp_tVehicle_maintenance2'])?$_POST['emp_tVehicle_maintenance2']:"";
            $mobile_allownce = isset($_POST['mobile_allownce'])?$_POST['mobile_allownce']:"";
			$emp_tCompensatory  = isset($_POST['emp_tCompensatory'])?$_POST['emp_tCompensatory']:"";
			$total_sal  = isset($_POST['total_sal'])?$_POST['total_sal']:"";
			$e_esi_setting  = isset($_POST['e_esi_setting'])?$_POST['e_esi_setting']:"";
			$e_pf_setting  = isset($_POST['e_pf_setting'])?$_POST['e_pf_setting']:"";
			$e_tds_set  = isset($_POST['e_tds_set'])?$_POST['e_tds_set']:"";
//                        ---------------
                         $er='';
    if($_POST['blood_group']){
        $er.="blood_group='".mysql_real_escape_string($_POST['blood_group'])."',";
    }
    if($_POST['medical_fit']){
        $er.="medical_fit='".mysql_real_escape_string($_POST['medical_fit'])."',";
    }
    if($_POST['p_address']){
        $er.="p_address='".mysql_real_escape_string($_POST['p_address'])."',";
    }
    if($_POST['cr_address']){
        $er.="cr_address='".mysql_real_escape_string($_POST['cr_address'])."',";
    }
     
    if($_POST['degree']){
        $cod_in14 = $_POST['degree'];
         $cod_data14  = json_encode($cod_in14);
        $er.="degree='".$cod_data14."',";
    }
    if($_POST['university']){
//        print_r($_POST['university']);
        $cod_in13 = $_POST['university'];
        $cod_data13  = json_encode($cod_in13);
        $er.="university='".$cod_data13."',";
    }
    if($_POST['from_year']){
        $cod_in12 = $_POST['from_year'];
          $cod_data12  = json_encode($cod_in12);
        $er.="from_year='".$cod_data12."',";
    }
    if($_POST['to_year']){
        $cod_in11 = $_POST['to_year'];
        $cod_data11  = json_encode($cod_in11);
        $er.="to_year='".$cod_data11."',";
    }
    if($_POST['percentage']){
        $cod_in10 = $_POST['percentage'];
        $cod_data10  = json_encode($cod_in10);
        $er.="percentage='".$cod_data10."',";
    }
    if($_POST['stream']){
        $cod_in9 = $_POST['stream'];
        $cod_data9  = json_encode($cod_in9);
        $er.="stream='".$cod_data9."',";
    }
     
    if($_POST['organisation']){
        $cod_in8 = $_POST['organisation'];
        $cod_data8  = json_encode($cod_in8);
        $er.="organisation='".$cod_data8."',";
    }
    if($_POST['designation_emp']){
        $cod_in7 = $_POST['designation_emp'];
        $cod_data7  = json_encode($cod_in7);
        $er.="designation_emp='".$cod_data7."',";
    }
    if($_POST['from_emp']){
        $cod_in6 = $_POST['from_emp'];
        $cod_data6  = json_encode($cod_in6);
        $er.="from_emp='".$cod_data6."',";
    }
    if($_POST['to_emp']){
        $cod_in5 = $_POST['to_emp'];
        $cod_data5  = json_encode($cod_in5);
        $er.="to_emp='".$cod_data5."',";
    }
    if($_POST['annual_ctc']){
        $cod_in4 = $_POST['annual_ctc'];
        $cod_data4  = json_encode($cod_in4);
        $er.="annual_ctc='".$cod_data4."',";
    }
     
    if($_POST['family_name']){
        $cod_in3 = $_POST['family_name'];
        $cod_data3  = json_encode($cod_in3);
        $er.="family_name='".$cod_data3."',";
    }
    if($_POST['family_relation']){
        $cod_in2 = $_POST['family_relation'];
        $cod_data2  = json_encode($cod_in2);
        $er.="family_relation='".$cod_data2."',";
    }
    if($_POST['family_occuption']){
        $cod_in1 = $_POST['family_occuption'];
        $cod_data1  = json_encode($cod_in1);
        $er.="family_occuption='".$cod_data1."',";
    }
    if($_POST['family_dob']){
        $cod_in = $_POST['family_dob'];
        $cod_data  = json_encode($cod_in);
        $er.="family_dob='".$cod_data."',";
    }
    if($_POST['reference_name']){
        $er.="reference_name='".mysql_real_escape_string($_POST['reference_name'])."',";
    }
    if($_POST['reference_org']){
        $er.="reference_org='".mysql_real_escape_string($_POST['reference_org'])."',";
    }
    if($_POST['reference_desig']){
        $er.="reference_desig='".mysql_real_escape_string($_POST['reference_desig'])."',";
    }
    if($_POST['reference_no']){
        $er.="reference_no='".mysql_real_escape_string($_POST['reference_no'])."',";
    }
    if($_POST['reference_name1']){
        $er.="reference_name1='".mysql_real_escape_string($_POST['reference_name1'])."',";
    }
    if($_POST['reference_org1']){
        $er.="reference_org1='".mysql_real_escape_string($_POST['reference_org1'])."',";
    }
    if($_POST['reference_desig1']){
        $er.="reference_desig1='".mysql_real_escape_string($_POST['reference_desig1'])."',";
    }
    if($_POST['reference_no1']){
        $er.="reference_no1='".mysql_real_escape_string($_POST['reference_no1'])."',";
    }
//                        ---------------
		
		 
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
//                                                             $qrytrans="UPDATE employee SET e_tds_set='".$e_tds_set."',e_pf_setting='".$e_pf_setting."',e_esi_setting='".$e_esi_setting."',p_type='Permanent', total_sal='".$total_sal."', name='".$fullName."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."', dob='".$dob1."',reg_date= '$reg_date',gender='".$emp_gen."',profile_pic='".$profile_pic."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',blood_group='".$bloodgroup."',medical_fit='".$medicalfit."',p_address='".$paddress."',cr_address='".$caddress."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."',snoemp='".$snoemp."',organisation='".$organisation."',designation_emp='".$designation_emp."',from_emp='".$fromemp."',to_emp='".$toemp."',annual_ctc='".$annualctc."',snofam='".$snofam."',family_name='".$familyname."',family_relation='".$familyrel."',family_occuption='".$familyoccuption."',family_dob='".$familydob."',reference_name='".$refname."',reference_org='".$reforganisation."',reference_desig='".$refdesignation ."',reference_no='".$refnumber."',reference_name1='".$refname1."',reference_org1='".$reforganisation1."',reference_desig1='".$refdesignation1."',reference_no1='".$refnumber1."',company='".$_SESSION['company']."' WHERE sno ='".$eee."' ";
										
								    $qrytrans="UPDATE employee SET e_tds_set='".$e_tds_set."',e_pf_setting='".$e_pf_setting."',e_esi_setting='".$e_esi_setting."',p_type='".$_POST['p_type']."', total_sal='".$total_sal."', name='".$fullName."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."', emp_tVehicle_maintenance1='".$emp_tVehicle_maintenance1."',emp_tVehicle_maintenance2='".$emp_tVehicle_maintenance2."', mobile_allownce = '".$mobile_allownce."', dob='".$dob1."',reg_date= '$reg_date' ,gender='".$emp_gen."',profile_pic='".$profile_pic."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',full_name='".$fullName."',eid='".$empCode."', emp_bio_id = '".$emp_bio_id."', designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."', $er company='".$_SESSION['company']."', sal_by = '".$sal_by."', fixed_salary = '".$fixed_salary."', bank_name='".$bankname."' ,acc_no='".$accno."',ifsc_code='".$ifsccode."' WHERE sno ='".$eee."' ";
									$restrans = $conn->query($qrytrans); 
									
																	

                                    // Update Emplyoee employee_pf_esi_pan
                                    $chk1 ="select id from employee_pf_esi_pan where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";
                                    $rslt = mysql_query($chk1, $db) or die (mysql_error($db));
                                    $rowcount=mysql_num_rows($rslt);
                                    if( $rowcount > 0){
                                        $qrytransPEP="UPDATE employee_pf_esi_pan SET include_pf='".$_POST['include_pf']."',include_esi='".$_POST['include_esi']."',pan_number='".$_POST['emp_pan']."',esi_number='".$_POST['emp_esi']."', pf_number='".$_POST['emp_pf']."', esi_setting='".$_POST['e_esi_setting']."',pf_setting='".$_POST['e_pf_setting']."', tds_setting='".$_POST['e_tds_set']."' WHERE emp_id ='".$eee."' ";
                                    } else {
                                        $qrytransPEP="INSERT INTO `employee_pf_esi_pan`(`emp_id`, `include_pf`, `include_esi`, `pan_number`, `esi_number`, `pf_number`, `esi_setting`, `pf_setting`, `tds_setting`, `company_id`) 
                                        VALUES ('".$eee."', '".$_POST['include_pf']."', '".$_POST['include_esi']."', '".$_POST['emp_pan']."', '".$_POST['emp_esi']."', '".$_POST['emp_pf']."', '".$_POST['e_esi_setting']."', '".$_POST['e_pf_setting']."', '".$_POST['e_tds_set']."', '".$_SESSION['company_id']."')";
                                    }
									$restranPEP = $conn->query($qrytransPEP);
                                    // Update Emplyoee employee_sal_setting
                                    $chk1 ="select id from employee_sal_setting where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";
                                    $rslt = mysql_query($chk1, $db) or die (mysql_error($db));
                                    $rowcount=mysql_num_rows($rslt);
                                    if( $rowcount > 0){
                                        $qrytransPEP="UPDATE employee_sal_setting SET fixed_salary='".$_POST['fixed_salary']."',inc_extra='".$_POST['inc_extra']."',inc_late='".$_POST['inc_late']."' WHERE emp_id ='".$eee."' ";
                                    } else {
                                        $qrytransPEP = "INSERT INTO `employee_sal_setting`(`emp_id`, `fixed_salary`, `inc_extra`, `inc_late`, `company_id`) 
                                        VALUES ('".$eee."', '".$_POST['fixed_salary']."', '".$_POST['inc_extra']."', '".$_POST['inc_late']."', '".$_SESSION['company_id']."')";
                                    }
									$restranPEP = $conn->query($qrytransPEP);
                                    
									if($restrans){
										if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
											visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource / Employee On roll ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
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
//                            $qrytrans="UPDATE employee SET e_tds_set='".$e_tds_set."',e_pf_setting='".$e_pf_setting."',e_esi_setting='".$e_esi_setting."', p_type='Permanent',total_sal='".$total_sal."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."',name='".$fullName."',dob='".$dob1."',gender='".$emp_gen."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',blood_group='".$bloodgroup."',medical_fit='".$medicalfit."',p_address='".$paddress."',cr_address='".$caddress."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',full_name='".$fullName."',eid='".$empCode."',designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."',snoemp='".$snoemp."',organisation='".$organisation."',designation_emp='".$designation_emp."',from_emp='".$fromemp."',to_emp='".$toemp."',annual_ctc='".$annualctc."',snofam='".$snofam."',family_name='".$familyname."',family_relation='".$familyrel."',family_occuption='".$familyoccuption."',family_dob='".$familydob."',reference_name='".$refname."',reference_org='".$reforganisation."',reference_desig='".$refdesignation ."',reference_no='".$refnumber."',reference_name1='".$refname1."',reference_org1='".$reforganisation1."',reference_desig1='".$refdesignation1."',reference_no1='".$refnumber1."',company='".$_SESSION['company']."' WHERE sno ='".$eee."' ";
				  $qrytrans="UPDATE employee SET e_tds_set='".$e_tds_set."',e_pf_setting='".$e_pf_setting."',e_esi_setting='".$e_esi_setting."', p_type='".$_POST['p_type']."',total_sal='".$total_sal."',emp_tBouns='".$emp_tBouns."', emp_tCompensatory='".$emp_tCompensatory."', emp_tVehicle_maintenance='".$emp_tVehicle_maintenance."', emp_tVehicle_maintenance1='".$emp_tVehicle_maintenance1."', emp_tVehicle_maintenance2='".$emp_tVehicle_maintenance2."', mobile_allownce = '".$mobile_allownce."', name='".$fullName."',dob='".$dob1."',reg_date= '$reg_date',gender='".$emp_gen."',report_to='".$reporting."',join_date='".$doj."',tpY='".$ppY."',tpM='".$ppM."',confirmation_date='".$cnfmDate."',email='".$email."',status='".$status."',contact='".$contact."',e_name='".$emrName."',e_contact='".$emrContact."',f_name='".$fatherName."',spouse_name='".$spouseName."',pan='".$emp_pan."',pf='".$emp_pf."',esi='".$emp_esi."',pf_condition='".$pfCond."',full_name='".$fullName."',eid='".$empCode."', emp_bio_id='".$emp_bio_id."', designation='".$designation."',department='".$dprt."',grade='".$grade."',location='".$location."',b_salary='".$basicSalary."',hra='".$hra."',ea='".$eAllowance."',ta='".$tAllowance."',cl='".$cl."',pl='".$pl."',sl='".$sl."',lwp='".$lwp."',pal='".$pal."',mal='".$mal."' ,r_cl='".$cl."',r_pl='".$pl."',r_sl='".$sl."',r_lwp='".$lwp."',r_pal='".$pal."',r_mal='".$mal."', $er  company='".$_SESSION['company']."', sal_by = '".$sal_by."', fixed_salary = '".$fixed_salary."', bank_name='".$bankname."' ,acc_no='".$accno."',ifsc_code='".$ifsccode."',biometric_employee_code = '".$_POST['biometric_employee_code']."',serial_no_in = '".$_POST['serial_no_in']."',serial_no_out = '".$_POST['serial_no_out']."',prp_code = '".$_POST['prp_code']."',mannual_attendance='".$_POST['mannual_attendance']."',hlw = '".$_POST['hlw']."',short_hrs='".$_POST['short_hrs']."',late_punching='".$_POST['late_punching']."' WHERE sno ='".$eee."' ";
				$restrans = $conn->query($qrytrans); 

                // Update Emplyoee employee_pf_esi_pan
                $chk1 ="select id from employee_pf_esi_pan where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";
                $rslt = mysql_query($chk1, $db) or die (mysql_error($db));
                $rowcount=mysql_num_rows($rslt);
                if( $rowcount > 0){
                    $qrytransPEP="UPDATE employee_pf_esi_pan SET include_pf='".$_POST['include_pf']."',include_esi='".$_POST['include_esi']."',pan_number='".$_POST['emp_pan']."',esi_number='".$_POST['emp_esi']."', pf_number='".$_POST['emp_pf']."', esi_setting='".$_POST['e_esi_setting']."',pf_setting='".$_POST['e_pf_setting']."', tds_setting='".$_POST['e_tds_set']."' WHERE emp_id ='".$eee."' ";
                } else {
                    $qrytransPEP="INSERT INTO `employee_pf_esi_pan`(`emp_id`, `include_pf`, `include_esi`, `pan_number`, `esi_number`, `pf_number`, `esi_setting`, `pf_setting`, `tds_setting`, `company_id`) 
                    VALUES ('".$eee."', '".$_POST['include_pf']."', '".$_POST['include_esi']."', '".$_POST['emp_pan']."', '".$_POST['emp_esi']."', '".$_POST['emp_pf']."', '".$_POST['e_esi_setting']."', '".$_POST['e_pf_setting']."', '".$_POST['e_tds_set']."', '".$_SESSION['company_id']."')";
                }
                $restranPEP = $conn->query($qrytransPEP);
                

            
                // Update Emplyoee employee_sal_setting
                $chk1 ="select id from employee_sal_setting where company_id='".$_SESSION['company_id']."' and emp_id ='".$eee."' ";
                $rslt = mysql_query($chk1, $db) or die (mysql_error($db));
                $rowcount=mysql_num_rows($rslt);
                if( $rowcount > 0){
                    $qrytransPEP="UPDATE employee_sal_setting SET fixed_salary='".$_POST['fixed_salary']."',inc_extra='".$_POST['inc_extra']."',inc_late='".$_POST['inc_late']."' WHERE emp_id ='".$eee."' ";
                } else {
                    $qrytransPEP = "INSERT INTO `employee_sal_setting`(`emp_id`, `fixed_salary`, `inc_extra`, `inc_late`, `company_id`) 
                    VALUES ('".$eee."', '".$_POST['fixed_salary']."', '".$_POST['inc_extra']."', '".$_POST['inc_late']."', '".$_SESSION['company_id']."')";
                }
                $restranPEP = $conn->query($qrytransPEP);


				if($restrans){
					
					//update into ns9 also 
																		
																		sync_employee_to_ns9($eee);
																		
																		//update end into ns9 also 
					
					visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource /Updated Employee On roll ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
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
                <li class="active">Modify Employee Details</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Modify Employee Details</h1>
        </section>
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                     <form class="horizontal-form" action="edit_permanent.php" method="post"  enctype="multipart/form-data">
					 
					 <input type="hidden" name="emp_code_sno" value="<?=$emp_code_sno;?>" />
                                
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Personal Details
                                </div>
                            </div>
                            <div class="portlet-body form">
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
                                                    <input class="form-control" value="<?php echo $fullName ;?>" readonly name="emp_name" type="text">
													<input type="hidden" name="q" value="<?php echo $_GET['id'];?>"  />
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
												<!--<input id="emp_gen" name="emp_gen" class="form-control" value=" <?php // echo $gender ;?>" readonly>-->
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
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio7" value="Contract" <?php if($status == "DailyWages"){ echo "checked='true'"; } ?> >Daily Wages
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
                                                    <label class="control-label">Date Of Resigned</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="reg_date" name="reg_date" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $reg_date ;?>" >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Probation Period </label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_ppY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $ppY ;?>">year
                                                    <input id="emp_ppM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $ppM ;?>">months
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Confirmation Date </label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="confimationDate" name="cnfmDate" class="form-control" placeholder="DD-MM-YYYY" type="text" value="<?php echo $cnfmDate ;?>">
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
                                                    <input id="emp_contact" name="emp_contact" class="form-control" placeholder="xxxxxxxxxx" type="text" value="<?php echo $contact; ?>" >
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
                                                    <input id="emp_fatherName" name="emp_fatherName" class="form-control" placeholder="Father's Name" type="text" value="<?php echo $fatherName; ?>">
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
                                                        <input class="form-control" id="emp_code" name="emp_code" placeholder="Employee Code" type="text" value="<?php echo $empCode; ?>" required onchange="check_emp_code(this.value)">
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
														<input class="form-control" name="emp_designation" type="text" placeholder="Select Designation" list="d1" value="<?php echo $designation; ?>" title="add custom designation if not exists." required>
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<select class="form-control select2" name="emp_dprt" id="emp_dprt" data-minimum-input-length="0"  data-placeholder="Select Department" required>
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
                                                       
                                                        <input class="form-control" name="emp_grade" type="text" list="d3" value="<?php echo $grade; ?>">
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
                                                        <input class="form-control" name="emp_location" type="text" placeholder="Select Location" list="d2" value="<?php echo $location; ?>" title="add custom designation if not exists.">
														<datalist id="d2" >
														  <?php echo $cities; ?>
														</datalist>
                                                    </div>
                                                </div>
												
												  <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Biometric Employee Code</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="biometric_employee_code" class="form-control" placeholder="Biometric Employee Code" type="text" value="<?php echo $biometric_employee_code; ?>">
                                                </div>
                                            </div>
											
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Serial No. In</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="serial_no_in" class="form-control" placeholder="Serial No. In" type="text" value="<?php echo $serial_no_in; ?>">
                                                </div>
                                            </div>
											
												<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Serial No. Out</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="serial_no_out" class="form-control" placeholder="Serial No. Out" type="text" value="<?php echo $serial_no_out; ?>">
                                                </div>
                                            </div>
											
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Employee PRP Code</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="prp_code" class="form-control" placeholder="Employee PRP Code" type="text" value="<?php echo $prp_code; ?>">
                                                </div>
                                            </div>
											
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Can Mark Manual Attendance?</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <select class="form-control" name="mannual_attendance">
												   <option value="Yes" <?php if($mannual_attendance == 'Yes'){echo 'selected';} ?>>Yes</option>
												   <option value="No" <?php if($mannual_attendance == 'No'){echo 'selected';} ?>>No</option>
												   </select>
                                                </div>
                                            </div>
											
												<!--<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Enable Short Hours Deduction?</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <select class="form-control" name="short_hrs">
												   <option value="Yes" <?php if($short_hrs == 'Yes'){echo 'selected';} ?>>Yes</option>
												   <option value="No" <?php if($short_hrs == 'No'){echo 'selected';} ?>>No</option>
												   </select>
                                                </div>
                                            </div>-->
											
												<!--<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Enable Late Punch Deduction?</label>
                                                </div>
                                                <div class="col-md-7">
                                                   <select class="form-control" name="late_punching">
												   <option value="Yes" <?php if($late_punching == 'Yes'){echo 'selected';} ?>>Yes</option>
												   <option value="No" <?php if($late_punching == 'No'){echo 'selected';} ?>>No</option>
												   </select>
                                                </div>
                                            </div>-->
											
                                            </div>
                                        </div>
                                   
                                </div>
                            </div>
							
							<!---------------------------------------  Leave Details      --------------------------------------->		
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
   <input class="form-control" name="cl" placeholder="CL"  value="<?php if($cl>0){ echo $cl; }else{ echo $cl1; } ?>" type="number" step="0.01"  >
   </div>
   <label class="col-md-3 control-label">PL</label>
   <div class="col-md-7">
   <input class="form-control" name="pl" placeholder="PL"  value="<?php if($pl>0){ echo $pl; }else{ echo $pl1; } ?>" type="number" step="0.01"  >
   </div>
   <label class="col-md-3 control-label">SL</label>
   <div class="col-md-7">
   <input class="form-control" name="sl" placeholder="SL" value="<?php if($sl>0){ echo $sl; }else{ echo $sl1; } ?>" type="number" step="0.01" >
    </div>
	<label class="col-md-3 control-label">LWP</label>
   <div class="col-md-7">
   <input class="form-control" name="lwp" placeholder="LWP" value="<?php if($lwp>0){ echo $lwp; }else{ echo $lwp1; }  ?>" type="number" step="0.01" >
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
					<!-------------END---->	
		
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i>PAN, PF & ESI Details
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                        <div class="form-body">
                                            <div class="row">
                                                
                                                <div class="form-group inline_collection">
												
												 <div class="col-md-6 no-padding">
                                                        <label class="col-md-6 control-label">HLW</label>
                                                        <div class="col-md-6">
                                                            <input id="hlw" class="" type="radio" name="hlw" <?php if($hlw == 'Yes'){ echo "checked";} ?> value="Yes"> Yes &nbsp;&nbsp;&nbsp;
                                                            <input id="hlw" class="" type="radio" name="hlw" <?php if($hlw == 'No'){ echo "checked";} ?> value="No"> No
                                                        </div>
                                                    </div>
												
                                                    <div class="col-md-6 no-padding">
                                                        <label class="col-md-6 control-label">Include PF</label>
                                                        <div class="col-md-6">
                                                            <input id="pf" class="" type="radio" name="include_pf" <?php if($include_pf == '1'){ echo "checked";} ?> value="1"> Yes &nbsp;&nbsp;&nbsp;
                                                            <input id="pf" class="" type="radio" name="include_pf" <?php if($include_pf != '1'){ echo "checked";} ?> value="0"> No
                                                        </div>
                                                    </div>
													
													
                                                    <div class="col-md-6">
                                                        <label class="col-md-6 control-label">Include ESI</label>
                                                        <div class="col-md-6">
                                                            <input name="include_esi" id="esi" class="" type="radio" <?php if($include_esi == '1'){ echo "checked";} ?> value="1"> Yes &nbsp;&nbsp;&nbsp;
                                                            <input name="include_esi" id="esi" class="" type="radio" <?php if($include_esi != '1'){ echo "checked";} ?> value="0"> No
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Pan Number</label>
                                                    <div class="col-md-7">
														<input class="form-control" name="emp_pan" placeholder="Pan Number" type="text" value="<?php echo $pan_number; ?>" >
                                                    </div>
                                                </div>

                                                <div id="show-pf" class="dsnone" style="display: <?php if($include_pf == '1'){ echo "block";}else{ echo "none"; } ?>;">
                                                    <div class="form-group">
                                                        <label class="col-md-5 control-label"> PF Number</label>
                                                        <div class="col-md-7">
															<input class="form-control" name="emp_pf" placeholder="PF Number" type="text" value="<?php echo $pf_number; ?>" >
                                                          
                                                        </div>
                                                    </div> 
                                                   
                                                </div>
                                                <div id="show-esi" class="dsnone" style="display: <?php if($include_esi == '1'){ echo "block";}else{ echo "none"; } ?>;">
                                                    <div class="form-group">
                                                    <label class="col-md-5 control-label">ESI Number</label>
                                                    <div class="col-md-7">
														 <input class="form-control" name="emp_esi" placeholder="ESI Number" value="<?php echo $esi_number; ?>" type="text" >
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="col-md-4">
                                                <div class="form-group">
                                                  <label class="control-label">ESI Setting</label>
                                                  <select name='e_esi_setting' class="form-control">
                                                      <option value="1" <?php if($esi_setting =='1') { echo "selected"; } ?>> Yes</option>
                                                      <option value="0" <?php if($esi_setting =='0') { echo "selected"; } ?>> No</option>
                                                  </select>
                                                </div>
                                            </div>
                                                <div class="col-md-4">
                                                <div class="form-group">
                                                  <label class="control-label">PF Setting</label>
                                                  <select name='e_pf_setting' class="form-control">
                                                      <option value="1" <?php if($pf_setting =='1') { echo "selected"; } ?>> Yes</option>
                                                      <option value="0" <?php if($pf_setting =='0') { echo "selected"; } ?>> No</option>
                                                  </select>
                                                </div>
                                            </div>
                                                  <div class="col-md-4">
                                                <div class="form-group">
                                                  <label class="control-label">TDS</label>
                                                  <select name='e_tds_set' class="form-control">
                                                      <option value="1" <?php if($tds_setting =='1') { echo "selected"; } ?>> Yes</option>
                                                      <option value="0" <?php if($tds_setting =='0') { echo "selected"; } ?>> No</option>
                                                  </select>
                                                </div>
                                            </div>
                                            <!---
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
                                                    -->
                                            </div>
                                            
                                        </div>
                                </div>
                            </div>


                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i> Salary Settings
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <div class="col-md-12">
                                                        <label class="control-label">Fixed Salary</label>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input type="radio" name="fixed_salary" <?php if($fixed_salary == '1'){ echo "checked";} ?> value="1"> Yes &nbsp;&nbsp;
                                                        <input type="radio" name="fixed_salary" <?php if($fixed_salary != '1'){ echo "checked";} ?> value="0"> No 
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <div class="col-md-12">
                                                        <label class="control-label">Include Extra Working Hour</label>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input type="radio" name="inc_extra" <?php if($inc_extra == '1'){ echo "checked";} ?> value="1"> Yes &nbsp;&nbsp;
                                                        <input type="radio" name="inc_extra" <?php if($inc_extra == '0'){ echo "checked";} ?> value="0"> No 
                                                    </div>
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <div class="col-md-12">
                                                        <label class="control-label"> Include Late Coming <small class="text-muted d-block">
    Note: If <b>Yes</b>, late coming will be waived and salary will not be deducted. 
    If <b>No</b>, late coming deduction rules will be applicable.
</small></label>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input type="radio" name="inc_late" <?php if($inc_late == '1'){ echo "checked";} ?> value="1"> Yes &nbsp;&nbsp;
                                                        <input type="radio" name="inc_late" <?php if($inc_late == '0'){ echo "checked";} ?> value="0"> No 
                                                    </div>
                                                </div>
												
												 <div class="form-group col-md-6">
                                                    <div class="col-md-12">
                                                        <label class="control-label">Short Hours Deduction <small class="text-muted d-block">
            Note: If <b>Yes</b>, salary will be deducted for short working hours. 
            If <b>No</b>, short hours will be waived and no salary deduction will be applied.
        </small></label>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input type="radio" name="short_hrs" <?php if($short_hrs == 'Yes'){ echo "checked";} ?> value="Yes"> Yes &nbsp;&nbsp;
                                                        <input type="radio" name="short_hrs" <?php if($short_hrs == 'No'){ echo "checked";} ?> value="No"> No 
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
                                    <i class="fa fa-calendar"></i>Gross Salary Calculator
                                </div>
                            </div>
                            <div class="portlet-body form">
                                
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary *</label>
                                                  <input readonly name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0" onkeyup="cal_sal_val()" value="<?php echo $basicSalary; ?>"  placeholder="Basic Salary" type="number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">HRA  <?php if($hra_type == '0'){ echo "%";} ?></label>
                                                  <input readonly step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm" onkeyup="cal_sal_val()"  value="<?php echo $hra; ?>" placeholder="HRA " type="number" >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance <?php if($edu_all_type == '0'){ echo "%";} ?></label>
                                                  <input readonly step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" onkeyup="cal_sal_val()" class="form-control input-sm"  value="<?php echo $eAllowance; ?>"  placeholder="Education Allowance " type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input readonly step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $tAllowance; ?>" placeholder="Transport Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Medical Allowance</label>
                                                  <input readonly step="1" min="0" name="emp_tBouns" id="emp_tBouns" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tBouns; ?>" placeholder="Medical Allowance" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Statutory Bonus(INR)</label>
                                                  <input readonly step="1" min="0" name="emp_tCompensatory" id="emp_tCompensatory" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tCompensatory; ?>" placeholder="Compensatory Allowance <?php echo emp_tCompensatory; ?>(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Advance Bonus (INR)</label>
                                                  <input readonly step="1" min="0" name="emp_tVehicle_maintenance1" id="emp_tVehicle_maintenance1" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tVehicle_maintenance1; ?>" placeholder="Advance Bonus(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Insurance (INR)</label>
                                                  <input readonly step="1" min="0" name="emp_tVehicle_maintenance2" id="emp_tVehicle_maintenance2" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tVehicle_maintenance2; ?>" placeholder="Insurance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Other Allowance (INR)</label>
                                                  <input readonly step="1" min="0" name="emp_tVehicle_maintenance" id="emp_tVehicle_maintenance" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $emp_tVehicle_maintenance; ?>" placeholder="Other Allowance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Mobile Allowance (INR)</label>
                                                  <input readonly step="1" min="0" name="mobile_allownce" id="mobile_allownce" onkeyup="cal_sal_val()" class="form-control input-sm" value="<?php echo $mobile_allownce; ?>" placeholder="Mobile Allowance(INR)" type="number">
                                                </div> 
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Gross Monthly salary : </label>
                                                  <label class="form-control" id="total_sal1"><?php echo $total_sal;?></label>
                                                  <input readonly name="total_sal" id="total_sal" value="<?php echo $total_sal;?>"  type="hidden">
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
                       
</div>

             <!---------------------------------------    Salary Detail    --------------------------------------->
				
				
<?php

/*
|--------------------------------------------------------------------------
| Salary Approval Status
|--------------------------------------------------------------------------
*/

$salary_emp_sno = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;
// $salary_emp_sno = isset($_POST["q"])
    // ? (int) $_POST["q"]
    // : 0;

$salary_company_id = isset($_SESSION["company_id"])
    ? (int) $_SESSION["company_id"]
    : 0;

$salary_company = isset($_SESSION["company"])
    ? $_SESSION["company"]
    : '';

$salary_approval_query = "
    SELECT salary_approval_status
    FROM employee
    WHERE sno = '$salary_emp_sno'
      AND company = '$salary_company'
    LIMIT 1
";

$salary_approval_result = mysqli_query(
    $conn,
    $salary_approval_query
) or die(mysqli_error($conn));

$salary_approval_data = mysqli_fetch_assoc(
    $salary_approval_result
);

$salary_approval_status = isset(
    $salary_approval_data["salary_approval_status"]
)
    ? strtolower(
        trim(
            (string) $salary_approval_data[
                "salary_approval_status"
            ]
        )
    )
    : "approved";

$salary_is_draft = (
    $salary_approval_status === "draft"
);



$salary_history = [];

$salary_history_query = "
    SELECT *
    FROM employee_salary_history
    WHERE emp_sno = '$salary_emp_sno'
      AND company = '$salary_company'
    ORDER BY effective_from DESC, sno DESC
";

$salary_history_result = mysqli_query(
    $conn,
    $salary_history_query
) or die(mysqli_error($conn));

while ($salary_history_row = mysqli_fetch_assoc(
    $salary_history_result
)) {
    $salary_history[] = $salary_history_row;
}

$current_salary_history = !empty($salary_history)
    ? $salary_history[0]
    : null;
	
	
	/*
|--------------------------------------------------------------------------
| Draft salary display: preserve actual HRA / Education amount
|--------------------------------------------------------------------------
| Active salary-history ka actual amount use hoga.
| HR setting Percentage ho to sirf display percentage mein convert hoga.
*/

$current_active_salary = array();

$current_active_salary_query = "
    SELECT *
    FROM employee_salary_history
    WHERE company = '$salary_company'
      AND emp_sno = '$salary_emp_sno'
      AND status = 1
      AND approval_status = 'approved'
    ORDER BY effective_from DESC, sno DESC
    LIMIT 1
";

$current_active_salary_result = mysqli_query(
    $conn,
    $current_active_salary_query
) or die(mysqli_error($conn));

if (
    $current_active_salary_result
    && mysqli_num_rows($current_active_salary_result) > 0
) {
    $current_active_salary = mysqli_fetch_assoc(
        $current_active_salary_result
    );
}

if (!empty($current_active_salary)) {
	
	//echo "string"; die;
    $basicSalary = isset(
        $current_active_salary['basic_salary']
    )
        ? (float) $current_active_salary['basic_salary']
        : (float) $basicSalary;

    $vda = isset($current_active_salary['vda'])
        ? (float) $current_active_salary['vda']
        : (float) $vda;

    $actualHraAmount = isset(
        $current_active_salary['hra_amount']
    )
        ? (float) $current_active_salary['hra_amount']
        : (float) $hra;

    $actualEducationAmount = isset(
        $current_active_salary[
            'education_allowance_amount'
        ]
    )
        ? (float) $current_active_salary[
            'education_allowance_amount'
        ]
        : (float) $eAllowance;

    /*
    | Percentage mode: actual amount ko percentage mein show karo.
    | 6 decimals rakhenge, isliye ₹200 ka amount change nahi hoga.
    */
	
	//echo "string"; die;
    $hra = (string) $hra_type === '0'
        ? (
            $basicSalary > 0
                ? round(
                    ($actualHraAmount * 100) / $basicSalary,
                    6
                )
                : 0
        )
        : $actualHraAmount;

    $eAllowance = (string) $edu_all_type === '0'
        ? (
            $basicSalary > 0
                ? round(
                    ($actualEducationAmount * 100) / $basicSalary,
                    6
                )
                : 0
        )
        : $actualEducationAmount;
}

//yhn tk paste kia hai 


function salaryDisplayAmount($amount)
{
    return number_format((float) $amount, 2);
}

function salaryDisplayDate($date)
{
    if (empty($date) || $date === "0000-00-00") {
        return "-";
    }

    return date("d M Y", strtotime($date));
}

?>

<style>

.salary-approval-alert {
    margin-bottom: 20px;
}

.salary-component-status {
    display: inline-block;
    padding: 7px 12px;
    font-size: 12px;
}

.salary-action-buttons {
    margin-top: 20px;
    text-align: right;
}

.salary-action-buttons .btn {
    margin-left: 5px;
}

.salary-gross-field {
    font-weight: bold;
    color: #333333;
}

</style>

 
<div class="col-md-12 col-sm-12">

    <div class="portlet box yellow">

        <div class="portlet-title">

            <div class="caption">
                <i class="fa fa-money"></i>
                Current Salary Structure
            </div>

            <div
                class="actions"
                style="float:right; margin-top:5px;"
            >

                <?php if ($salary_is_draft) { ?>

                    <span
                        class="
                            label
                            label-warning
                            salary-component-status
                        "
                    >
                        <i class="fa fa-clock-o"></i>
                        Salary Structure Draft – Approval Pending
                    </span>

                <?php } else { ?>

                   <a href="salary_revision.php?id=<?php echo $salary_emp_sno; ?>&t=<?php echo time(); ?>"
    class="btn btn-sm btn-primary"
    style="
        color:#ffffff;
        background:#337ab7;
        border-color:#2e6da4;
    "
	
>
    <i class="fa fa-plus"></i>
    Revise Salary Structure / Add Increment
</a>

                <?php } ?>

            </div>

        </div>

        <div class="portlet-body form">

            <div class="form-body">

                <?php if ($salary_is_draft) { ?>

                    <div
                        class="
                            alert
                            alert-warning
                            salary-approval-alert
                        "
                    >
                        <strong>Salary Structure Approval Pending.</strong>

                        You can correct the salary structure details before
                        approval. Once approved, the salary structure cannot
                        be edited directly.
                    </div>

                <?php } else { ?>

                    <div
                        class="
                            alert
                            alert-success
                            salary-approval-alert
                        "
                    >
                        <strong>Salary structure approved.</strong>

                        To change the approved salary structure, use the
                        Revise Salary Structure / Add Increment option.
                    </div>

                <?php } ?>

                <div class="row">
				
				
				<?php if ($is_auto_gross_structure) { ?>

	<div class="row">



		<div class="col-md-3">

			<div class="form-group">

				<label class="control-label">
					Gross Monthly Salary *
				</label>

				<div class="input-group">

					<span class="input-group-addon">
						₹
					</span>

					<input
						type="number"
						step="0.01"
						min="0"
						id="auto_gross_salary"
						onkeyup="calculateAutoGrossSalaryBreakup()"
						onchange="calculateAutoGrossSalaryBreakup()"
						name="auto_gross_salary"
						class="form-control input-sm"
						value="<?php echo (float)$total_sal; ?>"
						<?php if (!$salary_is_draft) { ?>
							readonly
						<?php } ?>
						required
					>

				</div>

				<div id="auto_salary_structure_message"></div>

			</div>

		</div>

	</div>

<?php } ?>

                    <!-- Basic Salary -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Basic Salary *
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_basicSalary"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float) $basicSalary;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_basicSalary"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>

                                    required
                                >

                            </div>

                        </div>

                    </div>
					
					
					
					<!-- VDA -->

<div class="col-md-3">

    <div class="form-group">

        <label class="control-label">
            VDA
        </label>

        <div class="input-group">

            <span class="input-group-addon">
                ₹
            </span>

            <input
                type="number"
                step="0.01"
                min="0"
                id="emp_vda"
                class="
                    form-control
                    input-sm
                    salary-draft-component
                "
                value="<?php echo (float) $vda; ?>"

                <?php if ($salary_is_draft) { ?>

                    name="emp_vda"
                    onkeyup="calculateDraftSalary()"
                    onchange="calculateDraftSalary()"

                <?php } else { ?>

                    readonly

                <?php } ?>
            >
        </div>
		</div>
		</div>

                    <!-- HRA -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">

                                HRA

                                <?php if (
                                    (string) $hra_type === "0"
                                ) { ?>

                                    <span class="label label-info">
                                        % of Basic
                                    </span>

                                <?php } else { ?>

                                    <span class="label label-default">
                                        Fixed
                                    </span>

                                <?php } ?>

                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    <?php
                                    echo (string) $hra_type === "0"
                                        ? "%"
                                        : "₹";
                                    ?>
                                </span>

                                <input
                                    type="number"
                                    step="<?php echo (string) $hra_type === '0' ? '0.000001' : '0.01'; ?>"
                                    min="0"
                                    id="emp_hra"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float) $hra;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_hra"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                        <?php if (
                                            (string) $hra_type === "0"
                                        ) { ?>
                                            max="100"
                                        <?php } ?>

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                            <?php if (
                                (string) $hra_type === "0"
                            ) { ?>

                                <span class="help-block">
                                    Calculated HRA:
                                    ₹<span id="calculatedDraftHra">
                                        <?php
                                        echo number_format(
                                            (
                                                (float) $basicSalary
                                                * (float) $hra
                                            ) / 100,
                                            2,
                                            ".",
                                            ""
                                        );
                                        ?>
                                    </span>
                                </span>

                            <?php } ?>

                        </div>

                    </div>

                    <!-- Education Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">

                                Education Allowance

                                <?php if (
                                    (string) $edu_all_type === "0"
                                ) { ?>

                                    <span class="label label-info">
                                        % of Basic
                                    </span>

                                <?php } else { ?>

                                    <span class="label label-default">
                                        Fixed
                                    </span>

                                <?php } ?>

                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    <?php
                                    echo (
                                        (string) $edu_all_type
                                        === "0"
                                    )
                                        ? "%"
                                        : "₹";
                                    ?>
                                </span>

                                <input
                                    type="number"
                                    step="<?php echo (string) $edu_all_type === '0' ? '0.000001' : '0.01'; ?>"
                                    min="0"
                                    id="emp_allowance"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float) $eAllowance;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_eAllowance"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                        <?php if (
                                            (string) $edu_all_type
                                            === "0"
                                        ) { ?>
                                            max="100"
                                        <?php } ?>

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                            <?php if (
                                (string) $edu_all_type === "0"
                            ) { ?>

                                <span class="help-block">
                                    Calculated Amount:
                                    ₹<span
                                        id="calculatedDraftEducation"
                                    >
                                        <?php
                                        echo number_format(
                                            (
                                                (float) $basicSalary
                                                * (float) $eAllowance
                                            ) / 100,
                                            2,
                                            ".",
                                            ""
                                        );
                                        ?>
                                    </span>
                                </span>

                            <?php } ?>

                        </div>

                    </div>

             

                </div>

                <div class="row">
				
				
				       <!-- Transport Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Transport Allowance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tAllowance"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float) $tAllowance;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tAllowance"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Medical Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Medical Allowance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tBouns"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float) $emp_tBouns;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tBouns"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Compensatory Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Compensatory Allowance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tCompensatory"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float)
                                            $emp_tCompensatory;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tCompensatory"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Advance Bonus -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Advance Bonus
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tVehicle_maintenance1"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float)
                                            $emp_tVehicle_maintenance1;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tVehicle_maintenance1"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

          

                </div>

                <div class="row">
				
				
				          <!-- Insurance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Insurance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tVehicle_maintenance2"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float)
                                            $emp_tVehicle_maintenance2;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tVehicle_maintenance2"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Other Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Other Allowance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="emp_tVehicle_maintenance"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float)
                                            $emp_tVehicle_maintenance;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="emp_tVehicle_maintenance"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Mobile Allowance -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Mobile Allowance
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="mobile_allownce"
                                    class="
                                        form-control
                                        input-sm
                                        salary-draft-component
                                    "
                                    value="<?php
                                        echo (float)
                                            $mobile_allownce;
                                    ?>"

                                    <?php if (
                                        $salary_is_draft
                                    ) { ?>

                                        name="mobile_allownce"
                                        onkeyup="
                                            calculateDraftSalary()
                                        "
                                        onchange="
                                            calculateDraftSalary()
                                        "

                                    <?php } else { ?>

                                        readonly

                                    <?php } ?>
                                >

                            </div>

                        </div>

                    </div>

                    <!-- Gross Monthly -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Gross Monthly Salary
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="text"
                                    id="draft_total_sal_display"
                                    class="
                                        form-control
                                        input-sm
                                        salary-gross-field
                                    "
                                    value="<?php
                                        echo number_format(
                                            (float) $total_sal,
                                            2,
                                            ".",
                                            ""
                                        );
                                    ?>"
                                    readonly
                                >

                                <?php if (
                                    $salary_is_draft
                                ) { ?>

                                    <input
                                        type="hidden"
                                        name="draft_total_sal"
                                        id="draft_total_sal"
                                        value="<?php
                                            echo (float)
                                                $total_sal;
                                        ?>"
                                    >

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                    <!-- Gross Annual -->

                    <div class="col-md-3">

                        <div class="form-group">

                            <label class="control-label">
                                Gross Annual Salary
                            </label>

                            <div class="input-group">

                                <span class="input-group-addon">
                                    ₹
                                </span>

                                <input
                                    type="text"
                                    id="draft_annual_salary_display"
                                    class="
                                        form-control
                                        input-sm
                                        salary-gross-field
                                    "
                                    value="<?php
                                        echo number_format(
                                            (
                                                (float) $total_sal
                                                * 12
                                            ),
                                            2,
                                            ".",
                                            ""
                                        );
                                    ?>"
                                    readonly
                                >

                            </div>

                        </div>

                    </div>

                </div>

                <?php if ($salary_is_draft) { ?>

                    <div class="row">

                        <div class="col-md-12">

                            <div
                                class="alert alert-warning"
                                style="margin-top:15px;"
                            >
                                Please verify the complete salary
                                structure before approval. Once
                                approved, it cannot be edited
                                directly.
                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div
                            class="
                                col-md-12
                                
                            "
                        >

                   <?php if ($salary_is_draft) { ?>

    <div class="row">

        <div class="col-md-4">

            <div class="form-group">

                <label class="control-label" style="text-align:left;">
                    Salary Structure Approval Status
                </label>

                <select
                    name="salary_approval_status"
                    id="salary_approval_status"
                    class="form-control"
                >

                    <option value="draft" selected>
                        Draft – Keep Editable
                    </option>

                    <option value="approved">
                        Approved – Save and Lock
                    </option>

                </select>

                <span class="help-block">

                    Keep Draft selected if the salary structure may still
                    require correction. Once Approved is selected
                    and the employee is updated, the salary structure will
                    be locked.

                </span>

            </div>

        </div>

    </div>

<?php } else { ?>

    <div class="row">

        <div class="col-md-4">

            <div class="alert alert-success">

                <i class="fa fa-check-circle"></i>

                <strong>
                    Salary Status: Approved
                </strong>

                <br>

                This salary is locked. Use Salary Revision
                for future changes.

            </div>

        </div>

    </div>

<?php } ?>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div> 
<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        var approvalDropdown =
            document.getElementById(
                "salary_approval_status"
            );

        if (!approvalDropdown) {
            return;
        }

        var employeeForm =
            approvalDropdown.closest("form");

        if (!employeeForm) {
            return;
        }

        employeeForm.addEventListener(
            "submit",
            function (event) {

                if (
                    approvalDropdown.value
                    === "approved"
                ) {

                    var confirmed = confirm(
                        "Are you sure you want to approve "
                        + "and lock this salary structure? "
                        + "After approval, direct editing "
                        + "will not be allowed."
                    );

                    if (!confirmed) {
                        event.preventDefault();
                        return false;
                    }
                }
            }
        );
    }
);

</script>
<script>


function openSalaryRevision(event, url)
{
    event.preventDefault();

    var width = Math.floor(
        screen.availWidth * 0.75
    );

    var height = screen.availHeight;

    window.open(
        url,
        "salaryRevisionWindow",
        "width=" + width
        + ",height=" + height
        + ",left=0"
        + ",top=0"
        + ",resizable=yes"
        + ",scrollbars=yes"
    );
}

function draftSalaryNumber(id)
{
    var element = document.getElementById(id);

    if (!element) {
        return 0;
    }

    var value = parseFloat(element.value);

    return isNaN(value) ? 0 : value;
}

function calculateDraftSalary()
{
    <?php if (!$salary_is_draft) { ?>
        return;
    <?php } ?>

    var hraType = <?php echo (int) $hra_type; ?>;

    var educationType = <?php
        echo (int) $edu_all_type;
    ?>;

    var basic = draftSalaryNumber(
        "emp_basicSalary"
    );
	
	var vda = draftSalaryNumber(
    "emp_vda"
);

    var hraValue = draftSalaryNumber(
        "emp_hra"
    );

    var educationValue = draftSalaryNumber(
        "emp_allowance"
    );

    var transport = draftSalaryNumber(
        "emp_tAllowance"
    );

    var medical = draftSalaryNumber(
        "emp_tBouns"
    );

    var compensatory = draftSalaryNumber(
        "emp_tCompensatory"
    );

    var advanceBonus = draftSalaryNumber(
        "emp_tVehicle_maintenance1"
    );

    var insurance = draftSalaryNumber(
        "emp_tVehicle_maintenance2"
    );

    var otherAllowance = draftSalaryNumber(
        "emp_tVehicle_maintenance"
    );

    var mobileAllowance = draftSalaryNumber(
        "mobile_allownce"
    );

    var hraAmount = hraType === 0
        ? basic * hraValue / 100
        : hraValue;

    var educationAmount =
        educationType === 0
            ? basic * educationValue / 100
            : educationValue;

    var monthlyGross =
        basic
		+ vda
        + hraAmount
        + educationAmount
        + transport
        + medical
        + compensatory
        + advanceBonus
        + insurance
        + otherAllowance
        + mobileAllowance;

    var annualGross =
        monthlyGross * 12;

    var monthlyField = document.getElementById(
        "draft_total_sal_display"
    );

    var hiddenMonthlyField =
        document.getElementById(
            "draft_total_sal"
        );

    var annualField = document.getElementById(
        "draft_annual_salary_display"
    );

    var hraCalculatedField =
        document.getElementById(
            "calculatedDraftHra"
        );

    var educationCalculatedField =
        document.getElementById(
            "calculatedDraftEducation"
        );

    if (monthlyField) {
        monthlyField.value =
            monthlyGross.toFixed(2);
    }

    if (hiddenMonthlyField) {
        hiddenMonthlyField.value =
            monthlyGross.toFixed(2);
    }

    if (annualField) {
        annualField.value =
            annualGross.toFixed(2);
    }

    if (hraCalculatedField) {
        hraCalculatedField.innerHTML =
            hraAmount.toFixed(2);
    }

    if (educationCalculatedField) {
        educationCalculatedField.innerHTML =
            educationAmount.toFixed(2);
    }
}

<?php if ($salary_is_draft) { ?>

document.addEventListener(
    "DOMContentLoaded",
    function () {
        calculateDraftSalary();
    }
);

<?php } ?>

</script>


<div class="col-md-12 col-sm-12">

    <div class="portlet box" style="background:#C49F47">

        <div class="portlet-title">

            <div class="caption">
                <i class="fa fa-history"></i>
                Salary Structure Revision History
            </div>

        </div>

        <div class="portlet-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-striped table-hover"
                >

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Effective Period</th>
                            <th>Revision</th>
                            <th>Basic</th>
                            <th>HRA</th>
                            <th>Education</th>
                            <th>Other Components</th>
                            <th>Monthly Gross</th>
                            <th>Annual Gross</th>
                            <th>Status</th>
                            <th>Reason</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($salary_history)) { ?>

                            <?php
                            $salary_serial = 1;

                            foreach (
                                $salary_history as $salary_row
                            ) {
								
								$salary_status = isset($salary_row["status"])
    ? (int) trim((string) $salary_row["status"])
    : 0;
	
                                $other_components =
                                    (float) $salary_row[
                                        "transport_allowance"
                                    ]
                                    + (float) $salary_row[
                                        "medical_allowance"
                                    ]
                                    + (float) $salary_row[
                                        "compensatory_allowance"
                                    ]
                                    + (float) $salary_row[
                                        "advance_bonus"
                                    ]
                                    + (float) $salary_row[
                                        "insurance"
                                    ]
                                    + (float) $salary_row[
                                        "other_allowance"
                                    ]
                                    + (float) $salary_row[
                                        "mobile_allowance"
                                    ];
                            ?>

                                <tr>

                                    <td>
                                        <?php
                                        echo $salary_serial++;
                                        ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php
                                            echo salaryDisplayDate(
                                                $salary_row[
                                                    "effective_from"
                                                ]
                                            );
                                            ?>
                                        </strong>

                                        <br>

                                        <small>
    To:

    <?php

    if ($salary_status === 2) {

        echo "Not Active Yet";

    } elseif (
        $salary_status === 1
        && empty($salary_row["effective_to"])
    ) {

        echo "Current";

    } elseif (
        !empty($salary_row["effective_to"])
    ) {

        echo salaryDisplayDate(
            $salary_row["effective_to"]
        );

    } else {

        echo "-";
    }

    ?>

</small>
                                    </td>

                                    <td>
                                        <?php
                                        echo ucwords(
                                            str_replace(
                                                "_",
                                                " ",
                                                $salary_row[
                                                    "revision_type"
                                                ]
                                            )
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo salaryDisplayAmount(
                                            $salary_row[
                                                "basic_salary"
                                            ]
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo salaryDisplayAmount(
                                            $salary_row[
                                                "hra_amount"
                                            ]
                                        );
                                        ?>

                                        <br>

                                        <small>
                                            <?php
                                            if (
                                                (string) $salary_row[
                                                    "hra_type"
                                                ] === "0"
                                            ) {
                                                echo salaryDisplayAmount(
                                                    $salary_row[
                                                        "hra_value"
                                                    ]
                                                ) . "%";
                                            } else {
                                                echo "Fixed";
                                            }
                                            ?>
                                        </small>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo salaryDisplayAmount(
                                            $salary_row[
                                                "education_allowance_amount"
                                            ]
                                        );
                                        ?>

                                        <br>

                                        <small>
                                            <?php
                                            if (
                                                (string) $salary_row[
                                                    "education_allowance_type"
                                                ] === "0"
                                            ) {
                                                echo salaryDisplayAmount(
                                                    $salary_row[
                                                        "education_allowance_value"
                                                    ]
                                                ) . "%";
                                            } else {
                                                echo "Fixed";
                                            }
                                            ?>
                                        </small>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo salaryDisplayAmount(
                                            $other_components
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <strong>
                                            ₹<?php
                                            echo salaryDisplayAmount(
                                                $salary_row[
                                                    "gross_monthly_salary"
                                                ]
                                            );
                                            ?>
                                        </strong>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo salaryDisplayAmount(
                                            $salary_row[
                                                "gross_annual_salary"
                                            ]
                                        );
                                        ?>
                                    </td>

                                    <td>

    <?php if ($salary_status === 1) { ?>

        <span class="label label-success">
            Current
        </span>

    <?php } elseif ($salary_status === 2) { ?>

        <span
            class="label label-warning"
            style="
                background-color: #f0ad4e;
                color: #ffffff;
            "
        >
            Scheduled
        </span>

    <?php } elseif ($salary_status === 0) { ?>

        <span class="label label-default">
            Previous
        </span>

    <?php } else { ?>

        <span class="label label-danger">
            Unknown
        </span>

    <?php } ?>

</td>

                                    <td>
                                        <?php
                                        echo !empty(
                                            $salary_row[
                                                "revision_reason"
                                            ]
                                        )
                                            ? htmlspecialchars(
                                                $salary_row[
                                                    "revision_reason"
                                                ],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            )
                                            : "-";
                                        ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td
                                    colspan="11"
                                    class="text-center"
                                >
                                    No salary history found.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


                      <!------- Education details--------> 
                                   
                                 <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <h4 class="form-section">
                                   Education  Details 
                                   <span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span>
                                </h4>
                            </div>
                            
                  <!------- table form------------->          
                                 
                                 <div class="portlet-body form">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
          <th>Degree</th>
          <th>University/ Institute</th>
          <th>Form</th>
          <th>To</th>
          <th>Percentage/Grade</th>
          <th>Specialization</th>
      
      <th></th>
             </tr>
              </thead>
               <tbody> 
                   <?php
                    $degree =  json_decode($degree1);   
                    $university =  json_decode($university1);   
                    $from =  json_decode($from1);   
                    $to =  json_decode($to1);   
                    $percentage =  json_decode($percentage1);   
                    $stream =  json_decode($stream1);   
//                    print_r($degree);
                  //  echo "KKR INDIA";
              //      print_r($from);
                  //  echo "KKR INDIA";
                  //  print_r($to); 
                   // echo "KKR INDIA";
                    for($kr=0;$kr<php8_count($degree);$kr++){
                        ?>
                        <tr class="jqte-test">
          <td>
             <input type="text"  name="degree[]" class="form-control" placeholder="Degree"  style="width:150px; height:30px" value="<?php echo $degree[$kr]; ?>"></td>
           <td>  <input type="text"  name="university[]" class="form-control" placeholder="University" style="width:170px; height:30px" value="<?php echo $university[$kr] ?>"></td>
            <td>  <input type="text"  name="from_year[]" class="form-control" placeholder="From" style="width:80px; height:30px" value="<?php echo $from[$kr]; ?>"></td>
             <td>  <input type="text"  name="to_year[]" class="form-control" placeholder="To" style="width:80px; height:30px" value="<?php echo $to[$kr]; ?>"></td>
              <td>  <input type="text"  name="percentage[]" class="form-control" placeholder="Percentage" style="width:100px; height:30px" value="<?php echo $percentage[$kr]; ?>"></td>
               <td>  <input type="text"  name="stream[]" class="form-control" placeholder="stream" style="width:170px; height:30px" value="<?php echo $stream[$kr]; ?>"></td>
      </tr>    
                        <?php
//                       echo $degree[$kr]; 
                    }
                   ?>
               
    </tbody>
  </table>
                  </div>        
                 </div>
                </div>
                 </div> 
                         <!--------  EMPLOYMENT DETAILS (LAST ORGANISATIONS)-----> 
                            <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <h4 class="form-section">
                                    Employment Details (Last Organisation)
                                    <span id="addrowemp" class="btn btn-primary btn-sm pull-right">Add More</span>
                                </h4>
                            </div>
                            
                            <!---- add  format----->
                         
                                   <div class="portlet-body form">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addRowEmp" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
          <th>S.No</th>
          <th>Organisation</th>
          <th>Designation</th>
          <th colspan="2">Period of Service</th>
                                  
             <th>Annual CTC</th>
             <th></th>
             </tr>
            
             <tr>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td><strong>From</strong></td>
                 <td><strong>To</strong></td>
             </tr>
            
              </thead>
               <tbody> 
                   <?php
                   $snoemp =  json_decode($snoemp1);
                   $organisation = json_decode($organisation1); 
                   $designation_emp = json_decode($designation_emp1);
                   $fromemp = json_decode($fromemp1);
                   
                   $toemp = json_decode($toemp1);
                   $annualctc = json_decode($annualctc1);
                   // print_r($snoemp);   
                    //print_r($organisation);
                   //echo "org";
                  // print_r($fromemp);
                   for($i=0;$i<php8_count($organisation);$i++)
                   
                  
                   {
                   ?>
               <tr class="jqte-test">
                   <td><input type="text"  name="snoemp[]" class="form-control" placeholder="sno" style="width:30px; height:30px"  value="<?php echo $snoemp[$i]; ?>"></td>
          <td><input type="text"  name="organisation[]" class="form-control" placeholder="Organisation" style="width:200px; height:30px" value="<?php echo $organisation[$i]; ?>"></td>
           <td>  <input type="text"  name="designation_emp[]" class="form-control" placeholder="Designation" style="width:180px; height:30px" value="<?php echo $designation_emp[$i]; ?>"></td>
            <td>  <input type="text"  name="from_emp[]" class="form-control" placeholder="From" style="width:80px; height:30px" value="<?php echo $fromemp[$i]; ?>"></td>
             <td>  <input type="text"  name="to_emp[]" class="form-control" placeholder="To" style="width:80px; height:30px" value="<?php echo $toemp[$i]; ?>"></td>
              <td>  <input type="text"  name="annual_ctc[]" class="form-control" placeholder="Annual CTC" style="width:130px; height:30px" value="<?php echo $annualctc[$i]; ?>"></td>
               
      </tr>
          <?php
 //                  echo $annualctc[$i]; 
                    }
                   ?>
    </tbody>
  </table>
                        
                 </div>
                </div>
                 </div>          
                </div>
                           <!-------- FAMILY DETAILS -----> 
                            <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <h4 class="form-section">
                                    Family Details
                                    <span id="addrowfam" class="btn btn-primary btn-sm pull-right">Add More</span>
                                </h4>
                            </div>
                            
                            <!---- add  format----->
                         
                                   <div class="portlet-body form">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addRowFam" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
          <th>S.No</th>
          <th>Name</th>
          <th>Relation</th>
          <th>Occupation</th>                    
             <th>Date of Birth</th>
              </tr>
              </thead>
                  <?php
                  $snofam = json_decode($snofam1);
                  $familyname = json_decode($familyname1);
                  $familyrel = json_decode($familyrel1);
                  $familyoccuption = json_decode($familyoccuption1);
                  $familydob   =   json_decode($familydob1);
     //               
                    //print_r($familydob);
                    for($j=0;$j<php8_count($familyname);$j++)
                    {
              ?>
               <tbody> 
               <tr class="jqte-test">
                   <td> <input class="form-control" type="text"  style="width:30px; height:30px" name="snofam[]" value="<?php echo $snofam[$j]; ?>"></td>
          <td>
             <input type="text"  name="family_name[]" class="form-control" placeholder="Name" style="width:180px; height:30px" value="<?php echo $familyname[$j] ?>"></td>
           <td>  <input type="text"  name="family_relation[]" class="form-control" placeholder="Relation" style="width:190px; height:30px" value="<?php echo $familyrel[$j] ?>"></td>
            <td>  <input type="text"  name="family_occuption[]" class="form-control" placeholder="Occupation" style="width:120px; height:30px" value="<?php echo $familyoccuption[$j]; ?>"></td>
             <td>  <input type="text"  name="family_dob[]" class="form-control" placeholder="Date of Birth" style="width:120px; height:30px" value="<?php echo $familydob[$j]; ?>"></td>
               
               
      </tr>
      <?php
                    }
      ?>
      
    </tbody>
  </table>
                        
                 </div>
                </div>
                 </div>
                </div>     
                        <!-------reference details --------> 
                       
                          <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <h4 class="form-section">
                                   Professional References
                                </h4>
                            </div>
                            <br><br>
                            <!----   reference details----->
                            <div class="portlet-body form">
                                <div class="row">
                                     <div class="col-md-6">
                            <div class="portlet-body form">
                                    
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Name:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_name" placeholder="Name" type="text" value="<?php echo $refname; ?>">
                                                    </div>
                                                </div>
		                                    <div class="form-group">
                                                    <label class="col-md-4 control-label">Organisation:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_org" placeholder="Organisation" type="text" value="<?php echo $reforganisation; ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Designation:</label>
                                                    <div class="col-md-6"> 
							<input class="form-control" name="reference_desig" type="text"  placeholder="Designation" list="d1" value="<?php echo $refdesignation; ?>" title="add custom designation if not exists.">
							<datalist id="d1" >
							<?php echo $refdesignation_list; ?>
							</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Contact No:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_no" placeholder="Contact No" type="tele" value="<?php echo $refnumber; ?>">							
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                           
                                </div>
                            </div>
                              <!----second column---->
                              <div class="col-md-6">
                            <div class="portlet-body form">
                                    
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Name:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_name1" placeholder="Name" type="text" value="<?php echo $refname1; ?>">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-4 control-label">Organisation:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_org1" placeholder="Organisation" type="text" value="<?php echo $reforganisation1; ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Designation:</label>
                                                    <div class="col-md-6"> 
							<input class="form-control" name="reference_desig1" type="text"  placeholder="Designation" list="d1" value="<?php echo $refdesignation1; ?>" title="add custom designation if not exists.">
								<datalist id="d1" >
								 <?php echo $refdesignation1_list; ?>
								</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Contact No:</label>
                                                    <div class="col-md-6">
							<input class="form-control" name="reference_no1" placeholder="Contact No" type="tele" value="<?php echo $refnumber1; ?>" >							
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                           
                                </div>
                            </div>
                              
                                </div>
                                <div class="clearfix"></div>
                        
                       
                                         <div class="col-md-12">
                                                 <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>

                                            </div>
                                            </div>
                                  <div class="clearfix"></div>
              </div>       
</div>                </div>     
                    </form>
                    <?php
//                    echo $_POST['80c_col'];
//                    echo $_POST['submit1'];
                    if(isset($_POST['submit1'])) {
                    if($_POST['actual_rent_paid']){
                           $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('rent','actual_rent_paid','".$_POST['actual_rent_paid']."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    }
                    if($_POST['80c_col']){
                           $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80c','".$_POST['80c_col']."','".$_POST['80c_val']."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    }
                    if($_POST['80d_col']){
                           $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80d','".$_POST['80d_col']."','".$_POST['80d_val']."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    }
                    if($_POST['80d1_col']){
                           $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80d1','".$_POST['80d1_col']."','".$_POST['80d1_val']."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    }
                    for($pi=1;$pi<10;$pi++){
                          $inv_col = "80c_col"."$pi" ;
                          $inv_val = "80c_val"."$pi" ;
                          if($_POST[$inv_col]) {
                                  $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80c','".$_POST[$inv_col]."','".$_POST[$inv_val]."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                                $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                            }
                            $ind_col = "80d_col"."$pi" ;
                            $invd_val = "80d_val"."$pi" ;
                            if($_POST[$ind_col]) {
                                    $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80d','".$_POST[$ind_col]."','".$_POST[$invd_val]."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                                  $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                              }
                            $ind1_col = "80d1_col"."$pi" ;
                            $invd1_val = "80d1_val"."$pi" ;
                            if($_POST[$ind1_col]) {
                                    $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80d1','".$_POST[$ind1_col]."','".$_POST[$invd1_val]."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                                  $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                              }
                    }
                    
                        
                       visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource / Employee On roll ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
                        echo "<script>alert('Updated successfully');window.location='emp_list.php?p=1';</script>";
                    } 
                    ?>
                    
        </section>
          
</div>
<!-- End : Your page Content -->
<?php 
 include_once("footer.php"); 
 ?>
 <!--------------------starts : SELET  --------------->
<script src="plugins/ang/select/select2.full.min.js"></script>



 <script> 
         cal_sal_val();
     function cal_sal_val(){
         var val1 = $("#emp_basicSalary").val() ;
         <?php if($hra_type == '0'){ ?>
            var val2 = val1 * $("#emp_hra").val()  / 100;
        <?php } else { ?>
            var val2 = $("#emp_hra").val();
        <?php } ?>

        <?php if($edu_all_type == '0'){ ?>
            var val3 = val1 *  $("#emp_allowance").val()  / 100;
        <?php } else { ?>
            var val3 = $("#emp_allowance").val();
        <?php } ?>
        
         
         var val4 = $("#emp_tAllowance").val() ;
         var val5 = $("#emp_tBouns").val() ;
         var val6 = $("#emp_tCompensatory").val() ;
         var val7 = $("#emp_tVehicle_maintenance").val() ;
         var val8 = $("#emp_tVehicle_maintenance1").val() ;
         var val9 = $("#emp_tVehicle_maintenance2").val() ;
         var val10 = $("#mobile_allownce").val();
         var total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7) + parseFloat(val8) + parseFloat(val9) + parseFloat(val10);
        // alert('test'+total_val_sal);
            total_val_sal1 =total_val_sal * 12;
         $("#total_sal").val(total_val_sal.toFixed(2)) ;
         $("#total_sal1").html(total_val_sal.toFixed(2)) ;
         $("#total_sal12").html(total_val_sal1.toFixed(2)) ;
     }
     </script>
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
	// if($dprt != ""){
		// echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	// } 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
?>


<!-------------------- ends : SELECT --------------->
<script type="text/javascript">
    $(function() {
$('#emp_doj').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#emp_doj').datepick(); 
$('#reg_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#reg_date').datepick(); 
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
			eid = <?php echo $_GET['id']; ?>;
		    $.ajax({
		    type: "POST",
		    url: "ajaxPages/emp_edit.php",
		    async: false,
		    data: {datafor:'rmvimg',eid : eid, },                     
		    dataType: "text",
		    success: function(cndata){   
				alert("Profile photo "+cndata);
				var img = "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image";
				$('.image').attr('src', img); 
			}
			}); 		 
			 
		});	
		
	});
	  
     $(document).ready(function () {
  
   $("#addrow").on("click", function () { 
 // var newRow = $("<tr>");
    var cols = "";
        cols+= '<tr>';
        cols+= '<td> <input type="text"  name="degree[]" class="form-control" placeholder="Degree" style="width:150px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="university[]" class="form-control" placeholder="University" style="width:170px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="from_year[]" class="form-control" placeholder="From" style="width:80px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="to_year[]" class="form-control" placeholder="To" style="width:80px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="percentage[]" class="form-control" placeholder="Percentage" style="width:100px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="stream[]" class="form-control" placeholder="stream" style="width:170px; height:30px"></td>';
         cols+= '<td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
         cols+='</tr>';
    $('#addedRows').append(cols);                   
    
    });
     
     $(document).on('click', '#ibtnDel', function(){
        $(this).closest('tr').remove();
         
     });
     
    });
     
    //-------------add field in employment details--------

     $(document).ready(function () {
  
   $("#addrowemp").on("click", function () { 
 // var newRow = $("<tr>");
    var cols = "";
        cols+= '<tr>';
        cols+= '<td> <input class="form-control" type="text" style="width:30px; height:30px" name="snoemp[]"></td>';
        cols+= '<td> <input type="text"  name="organisation[]" class="form-control" placeholder="Organisation" style="width:200px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="designation_emp[]" class="form-control" placeholder="Desination" style="width:180px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="from_emp[]" class="form-control" placeholder="From" style="width:80px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="to_emp[]" class="form-control" placeholder="To" style="width:80px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="annual_ctc[]" class="form-control" placeholder="Annual CTC" style="width:130px; height:30px"></td>';
         cols+= '<td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="btnDel" ></a></b></td>';
         cols+='</tr>';
    $('#addRowEmp').append(cols);                   
    
    });
     
     $(document).on('click', '#btnDel', function(){
        $(this).closest('tr').remove();
         
     });
     
    });
    
    //-------------add field in family details--------

     $(document).ready(function () {
  
   $("#addrowfam").on("click", function () { 
 // var newRow = $("<tr>");
    var cols = "";
        cols+= '<tr>';
        cols+= '<td> <input class="form-control" type="text" style="width:30px; height:30px" name="snofam[]"></td>';
        cols+= '<td> <input type="text"  name="family_name[]" class="form-control" placeholder="Name" style="width:180px; height:30px"></td>';
        cols+= '<td> <input type="text"  name="family_relation[]" class="form-control" placeholder="Relation" style="width:190px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="family_occuption[]" class="form-control" placeholder="Occupation" style="width:120px; height:30px"></td>';
        cols+= '<td>  <input type="text"  name="family_dob[]" class="form-control" placeholder="Date of Birth" style="width:120px; height:30px"></td>';
         cols+= '<td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="btnDelt" ></a></b></td>';
         cols+='</tr>';
    $('#addRowFam').append(cols);                   
    
    });
     
     $(document).on('click', '#btnDelt', function(){
        $(this).closest('tr').remove();
         
     });
     
    });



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






<?php 	
}
?>
 
 