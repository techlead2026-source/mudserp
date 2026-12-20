<!DOCTYPE html>
<?php
include_once('chklogin.php');
include_once('employee_sync_function.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Add Permanent Employee', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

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
		
		//--------------  CAPTURING DATA FROM BACKPAGE =================
		if(isset($_POST['emp_name'])){
			$name = $_POST['emp_name']; 
                          $dob = date('Y-m-d',strtotime($_POST['emp_dob']));
			$reporting = $_POST['reporting_to'];
			$gender = $_POST['emp_sex'];
			//~~~
				
		}
		
		//========================data capturing=======================================
                 $emp_doj1 = date('Y-m-d',strtotime($_POST['emp_doj']));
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
			$fullName 	 = isset($_POST['emp_fullName'])?$_POST['emp_fullName']:"";
			$empCode 	 = isset($_POST['emp_code'])?$_POST['emp_code']:"";
			$dprt 		 = isset($_POST['emp_dprt'])?$_POST['emp_dprt']:"";  $depart = $dprt;
			$grade		 = isset($_POST['emp_grade'])?$_POST['emp_grade']:""; $ggrade = $grade;
			$designation = isset($_POST['emp_designation'])?$_POST['emp_designation']:"";
			$location 	 = isset($_POST['emp_location'])?$_POST['emp_location']:"";
			//~~~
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
			$emp_tCompensatory  = isset($_POST['emp_tCompensatory'])?$_POST['emp_tCompensatory']:"";
			$total_sal  = isset($_POST['total_sal'])?$_POST['total_sal']:"";
                        
		     $cl         = isset($_POST['cl'])?$_POST['cl']:"";
			 $pl         = isset($_POST['pl'])?$_POST['pl']:"";
			 $sl         = isset($_POST['sl'])?$_POST['sl']:"";
			 $lwp   = isset($_POST['lwp'])?$_POST['lwp']:"";
			 $pal   = isset($_POST['pal'])?$_POST['pal']:"";
			 $mal   = isset($_POST['mal'])?$_POST['mal']:"";

		if(isset($_POST['submit'])){
                    //                         --------------------- New Code START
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
//                         --------------------- New Code END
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
//                                                                    echo "LLR INDIA";
//                                                                     $qrytrans="INSERT INTO employee (p_type,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance,total_sal,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,blood_group,medical_fit,p_address,cr_address,pan,pf,esi,pf_condition,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,r_cl,r_pl,r_sl,r_lwp,r_pal,r_mal,company,degree,university,from_year,to_year,percentage,stream,snoemp,organisation,designation_emp,from_emp,to_emp,annual_ctc,snofam,family_name,family_relation,family_occuption,family_dob,reference_name,reference_org,reference_desig,reference_no,reference_name1,reference_org1,reference_desig1,reference_no1) VALUES ('Permanent','".$emp_tBouns."','".$emp_tCompensatory."','".$emp_tVehicle_maintenance."','".$total_sal."','".$name."','".$dob."','".$gender."','".$profile_pic."','".$reporting."','".$doj."','".$ppY."','".$ppM."','".$email."','".$status."','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$bloodgroup."','".$medicalfit."','".$paddress."','".$caddress."','".$emp_pan."','".$emp_pf."','".$emp_esi."','".$pfCond."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."','".$degree."','".$university."','".$from."','".$to."','".$percentage."','".$stream."','".$snoemp."','".$organisation."','".$designation_emp."','".$fromemp."','".$toemp."','".$annualctc."','".$snofam."','".$familyname."','".$familyrel."','".$familyoccuption."','".$familydob."','".$refname."','".$reforganisation."','".$refdesignation."','".$refnumber."','".$refname1."','".$reforganisation1."','".$refdesignation1."','".$refnumber1."')";
									 $qrytrans="INSERT INTO employee (p_type,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance,emp_tVehicle_maintenance1,emp_tVehicle_maintenance2,total_sal,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,pan,pf,esi,pf_condition,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,r_cl,r_pl,r_sl,r_lwp,r_pal,r_mal,company,biometric_employee_code,serial_no_in,serial_no_out) VALUES ('Permanent','".$emp_tBouns."','".$emp_tCompensatory."','".$emp_tVehicle_maintenance."','".$emp_tVehicle_maintenance1."','".$emp_tVehicle_maintenance2."','".$total_sal."','".$name."','".$dob."','".$gender."','".$profile_pic."','".$reporting."','".$doj."','".$ppY."','".$ppM."','".$email."','".$status."','".$contact."','".$emrName."','".$emrContact."','".$fatherName."',	'".$spouseName."','".$emp_pan."','".$emp_pf."','".$emp_esi."','".$pfCond."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."','".$_POST['biometric_employee_code']."','".$_POST['serial_no_in']."','".$_POST['serial_no_out']."') ";
									$restrans = $conn->query($qrytrans); 
									if($restrans){
                                                                        $qry_maxid="select max(sno) as emp_id from employee";
                                                                        $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                                                                        $row_maxid=mysql_fetch_array($rs_maxid);
                                                                        $last_emp_sno=$row_maxid['emp_id'];
																		
																		
																		
                                                                        
                                                                         $ddadr="p_type='Permanent', $er" 
                                                                            . "company='".$_SESSION['company']."'";
                                                                      $query1 = "update `employee` SET $ddadr where sno='".$last_emp_sno."' and p_type='Permanent' and company='".$_SESSION['company']."' "; 
                                                                    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                                                                    
                                                                        if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $upload_file)) {  // IF IMAGE UPLOADED
                                                                                echo "<script>alert('employee (".$name.") is added successfully');"
                                                                                        . "window.location='emp_list.php?p=1';"
                                                                                        . "</script>";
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
			else{  
			// IF IMAGE FILE IS NOT SELECTED 
				//###################  INSERT QUERY FOR EPLOYEE #####################
				$queryck="select * from employee where email= '".$_POST['emp_email']."' and company='".$_SESSION['company']."'";
				$rstrans = $conn->query($queryck);
				$num=  $rstrans->num_rows;
				if($num == 0){	
//                                        $qrytrans="INSERT INTO employee (p_type,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance,total_sal,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,blood_group,medical_fit,p_address,cr_address,pan,pf,esi,pf_condition,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,r_cl,r_pl,r_sl,r_lwp,r_pal,r_mal,company,degree,university,from_year,to_year,percentage,stream,snoemp,organisation,designation_emp,from_emp,to_emp,annual_ctc,snofam,family_name,family_relation,family_occuption,family_dob,reference_name,reference_org,reference_desig,reference_no,reference_name1,reference_org1,reference_desig1,reference_no1) VALUES ('Permanent','".$emp_tBouns."','".$emp_tCompensatory."','".$emp_tVehicle_maintenance."','".$total_sal."','".$name."','".$dob."','".$gender."','','".$reporting."','".$doj."','".$ppY."','".$ppM."','".$email."','".$status."','".$contact."','".$emrName."','".$emrContact."','".$fatherName."','".$spouseName."','".$bloodgroup."','".$medicalfit."','".$paddress."','".$caddress."','".$emp_pan."','".$emp_pf."','".$emp_esi."','".$pfCond."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."','".$degree."','".$university."','".$from."','".$to."','".$percentage."','".$stream."','".$snoemp."','".$organisation."','".$designation_emp."','".$fromemp."','".$toemp."','".$annualctc."','".$snofam."','".$familyname."','".$familyrel."','".$familyoccuption."','".$familydob."','".$refname."','".$reforganisation."','".$refdesignation."','".$refnumber."','".$refname1."','".$reforganisation1."','".$refdesignation1."','".$refnumber1."')";
					  $qrytrans="INSERT INTO employee (p_type,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance,emp_tVehicle_maintenance1,emp_tVehicle_maintenance2,total_sal,name,dob,gender,profile_pic,report_to,join_date,tpY,tpM,email,status,contact,e_name,e_contact,f_name,spouse_name,pan,pf,esi,pf_condition,full_name,eid,designation,department,grade,location,b_salary,hra,ea,ta,cl,pl,sl,lwp,pal,mal,r_cl,r_pl,r_sl,r_lwp,r_pal,r_mal,company) VALUES ('Permanent','".$emp_tBouns."','".$emp_tCompensatory."','".$emp_tVehicle_maintenance."','".$emp_tVehicle_maintenance1."','".$emp_tVehicle_maintenance2."','".$total_sal."','".$name."','".$dob."','".$gender."','','".$reporting."','".$doj."','".$ppY."','".$ppM."','".$email."','".$status."','".$contact."','".$emrName."','".$emrContact."','".$fatherName."','".$spouseName."','".$emp_pan."','".$emp_pf."','".$emp_esi."','".$pfCond."','".$fullName."','".$empCode."','".$designation."','".$dprt."','".$grade."','".$location."','".$basicSalary."','".$hra."','".$eAllowance."','".$tAllowance."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$_SESSION['company']."') ";
					$restrans = $conn->query($qrytrans); 
					if($restrans){
                                              $qry_maxid="select max(sno) as emp_id from employee";
                                            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                                            $row_maxid=mysql_fetch_array($rs_maxid);
                                            $last_emp_sno=$row_maxid['emp_id'];
// echo "LLR INDIA2";
                                             $ddadr="p_type='Permanent', $er" 
                                                . "company='".$_SESSION['company']."'";
                                          $query1 = "update `employee` SET $ddadr where sno='".$last_emp_sno."' and p_type='Permanent' and company='".$_SESSION['company']."' "; 
                                        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
										
										
										//leave details 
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
									
									//start of leave details added
								$qry_ins_leave = "INSERT INTO leave_details SET
									emp_id = '$last_emp_sno',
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
								
										
										//end of leave details added
										
										
										//insret into ns9 also 
																		
										sync_employee_to_ns9($last_emp_sno);
																		
										//insret end into ns9 also 

						echo "<script>alert('employee (".$name.") is added successfully');"
                                                        . "window.location='emp_list.php?p=1';"
                                                        . "</script>";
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
                <li><a href="emp_list.php">Employee List</a></li>
                <li class="active">Add Employee</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Add Employee</h1>
        </section>
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                      <form class="horizontal-form" action="permanent_emp.php" method="post"  enctype="multipart/form-data">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Basic Detail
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
                                                   <label class="form-control label_light">Permanent</label>
												   <input type="hidden" name="emp_type" value="Permanent" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Status *</label>
                                                </div>
                                                <div class="col-md-7"  style="margin-bottom: 5px;">
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio1" value="Probation" <?php if($status == "Probation"){ echo "selected"; } ?> required>Probation
                                                    </label>
                                                    <label class="radio-inline">
                                                      <input type="radio" name="inlineRadioOptions" id="inlineRadio2" value="Confirmed" <?php if($status == "Confirmed"){ echo "selected"; } ?> required>Confirmed
                                                    </label>
                                                </div>
                                            </div>
                                             <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date Of Joining *</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_doj" name="emp_doj" class="form-control" placeholder="DD-MM-YYY" type="text" value="<?php echo $doj ;?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Probation Period</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="emp_ppY" min="0" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppY" class="form-control" placeholder="year" type="text" pattern="[0-9]" value="<?php echo $ppY ;?>">year
                                                    <input id="emp_ppM" min="0" max="12" style="width:30%;display:inline-block;margin-right:5px;" name="emp_ppM" class="form-control" placeholder="month" type="text" pattern="[0-9]" value="<?php echo $ppM ;?>">months
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Confirmation Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="confimationDate" name="cnfmDate" class="form-control" placeholder="DD-MM-YYY" type="text" value="<?php echo $cnfmDate ;?>" >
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
                                                    <input id="emp_contact" name="emp_contact" class="form-control" placeholder="Mobile No." pattern='[789][0-9]{9}' type="number" value="<?php echo $contact; ?>"  required>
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
                                                    <input id="emp_emrContact" name="emp_emrContact" class="form-control" placeholder="Mobile No." pattern='[789][0-9]{9}' type="number" value="<?php echo $emrContact; ?>">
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
                                                                                         <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Blood Group</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="blood_group" name="blood_group" class="form-control" placeholder="Blood Group" type="text" value="<?php echo $bloodgroup; ?>" >
                                                </div>
                                            </div>
                                                     
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Medical Fitness</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="medical_fit" name="medical_fit" class="form-control" placeholder="Medical_Fitness" type="text" value="<?php echo $medicalfit; ?>" >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Permanent Address</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <textarea class="form-control" rows="3"  name="p_address" id="p_address" value="<?php echo $paddress; ?>"></textarea>
                                                </div>
                                            </div>
                                                                                        
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Correspondence Address</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <textarea class="form-control" rows="3" name="cr_address" id="c_address" value="<?php echo $caddress; ?>"></textarea>
                                                </div>
                                            </div>                                   
                                                 
                                        </div>
                                    </div>
                              </div>
                        </div>
                    </div>
                    
                    <!---------employee details   ------>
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
                                                        <input class="form-control" name="emp_fullName" placeholder="Employee Fullname" type="text" value="" required>
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-5 control-label">Employee Code<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="emp_code" placeholder="Employee Code" type="text" value="" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7"> 
														<input class="form-control" name="emp_designation" type="text" required placeholder="Select Designation" list="d1" value="" title="add custom designation if not exists.">
														<datalist id="d1" >
														  <?php echo $designation_list; ?>
														</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department <span class="required">* </span></label>
                                                    <div class="col-md-7">
														<select class="form-control select2" name="emp_dprt" id="emp_dprt" data-minimum-input-length="0" value="" data-placeholder="Select Department" required>
															<!--<option value="">Select Department</option>-->
															<?php echo department_list($db,$_SESSION['company_id']); ?>
														</select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                       <input class="form-control" name="emp_grade" type="text" list="d3" value="" required="">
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
                                                        <input class="form-control" name="emp_location" type="text" placeholder="Select Location" list="d2" required="" value="" title="add custom designation if not exists.">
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
                                                    <input id="" name="biometric_employee_code" class="form-control" placeholder="Biometric Employee Code" type="text">
                                                </div>
                                            </div>
											
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Serial No. In</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="serial_no_in" class="form-control" placeholder="Serial No. In" type="text">
                                                </div>
                                            </div>
											
												<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Serial No. Out</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="" name="serial_no_out" class="form-control" placeholder="Serial No. Out" type="text">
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
                                                <div id="show-pf" class="dsnone" style="display: none;">
                                                    <div class="form-group">
                                                        <label class="col-md-5 control-label"> PF Number</label>
                                                        <div class="col-md-7">
															<input class="form-control" name="emp_pf" placeholder="PF Number" type="text" value="<?php echo $emp_pf; ?>" >
                                                            <div class="text-muted">Format : (Region Code/Office Code/Est Code/Extn No/Member Acc No) Example HR/FBD/0003256/000/0000125.</div>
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
                                                <div id="show-esi" class="dsnone" style="display: none;">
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
                                    <i class="fa fa-calendar"></i>Gross Salary Calculator
                                </div>
                            </div>
                            <div class="portlet-body form">
                                
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Basic Salary *</label>
                                                  <input name="emp_basicSalary" id="emp_basicSalary" class="form-control input-sm" min="0"  value="0"  placeholder="Basic Salary" type="number" required onkeyup="cal_sal_val()">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">HRA <?php if($hra_type == '0'){ echo "%";} ?></label>
                                                  <input step="0.01" min="0.00" name="emp_hra" id="emp_hra" class="form-control input-sm"  value="0" placeholder="HRA " type="number" onkeyup="cal_sal_val()">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Education Allowance <?php if($edu_all_type == '0'){ echo "%";} ?></label>
                                                  <input step="0.01" min="0.00" name="emp_eAllowance" id="emp_allowance" class="form-control input-sm"  value="0"  placeholder="Education Allowance" type="number" onkeyup="cal_sal_val()">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Transport Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tAllowance" id="emp_tAllowance" class="form-control input-sm" value="0" placeholder="Transport Allowance(INR)" type="number" onkeyup="cal_sal_val()">
                                                </div>
                                            </div>
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Medical Allowance</label>
                                                  <input step="1" min="0" name="emp_tBouns" id="emp_tBouns" onkeyup="cal_sal_val()" class="form-control input-sm" value="0" placeholder="Medical Allowance" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Compensatory Allowance(INR)</label>
                                                  <input step="1" min="0" name="emp_tCompensatory" id="emp_tCompensatory" onkeyup="cal_sal_val()" class="form-control input-sm" value="0" placeholder="Compensatory Allowance (INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Advance Bonus (INR)</label>
                                                  <input step="1" min="0" name="emp_tVehicle_maintenance1" id="emp_tVehicle_maintenance1" onkeyup="cal_sal_val()" class="form-control input-sm" value="0" placeholder="Advance Bonus(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Insurance (INR)</label>
                                                  <input step="1" min="0" name="emp_tVehicle_maintenance2" id="emp_tVehicle_maintenance2" onkeyup="cal_sal_val()" class="form-control input-sm" value="0" placeholder="Insurance(INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Other Allowance (INR)</label>
                                                  <input step="1" min="0" name="emp_tVehicle_maintenance" id="emp_tVehicle_maintenance" onkeyup="cal_sal_val()" class="form-control input-sm" value="0" placeholder="Other Allowance (INR)" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Gross Monthly salary : </label>
                                                  <label class="form-control" id="total_sal1">0</label>
                                                  <input name="total_sal" id="total_sal" value="0"  type="hidden">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Gross Annual Salary :</label>
                                                  <label class="form-control" id="total_sal12">0</label> 
                                                </div>
                                            </div>
<!--                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <button type="submit" name="submit" class="no-border-radius demo-loading-btn btn green">
                                                Submit </button>
                                                   </div>
                                            </div>-->
                                        </div>   
                                        
                                        
                                    </div>
                                
                            </div>
                    </div>
                    
			
                </div>
                    
                    <!---------->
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
               <tr class="jqte-test">
          <td>
             <input type="text"  name="degree[]" class="form-control" placeholder="Degree"  style="width:150px; height:30px" value=""></td>
           <td>  <input type="text"  name="university[]" class="form-control" placeholder="University" style="width:170px; height:30px" value=""></td>
            <td>  <input type="text"  name="from_year[]" class="form-control" placeholder="From" style="width:80px; height:30px" value=""></td>
             <td>  <input type="text"  name="to_year[]" class="form-control" placeholder="To" style="width:80px; height:30px" value=""></td>
              <td>  <input type="text"  name="percentage[]" class="form-control" placeholder="Percentage" style="width:100px; height:30px" value=""></td>
               <td>  <input type="text"  name="stream[]" class="form-control" placeholder="stream" style="width:170px; height:30px" value=""></td>
      </tr>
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
               <tr class="jqte-test">
                   <td> <input class="form-control" type="text"  style="width:30px; height:30px" name="snoemp[]" value=""></td>
          <td>
             <input type="text"  name="organisation[]" class="form-control" placeholder="Organisation" style="width:200px; height:30px" value=""></td>
           <td>  <input type="text"  name="designation_emp[]" class="form-control" placeholder="Designation" style="width:180px; height:30px" value=""></td>
            <td>  <input type="text"  name="from_emp[]" class="form-control" placeholder="From" style="width:80px; height:30px" value=""></td>
             <td>  <input type="text"  name="to_emp[]" class="form-control" placeholder="To" style="width:80px; height:30px" value=""></td>
              <td>  <input type="text"  name="annual_ctc[]" class="form-control" placeholder="Annual CTC" style="width:130px; height:30px" value=""></td>
               
      </tr>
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
               <tbody> 
               <tr class="jqte-test">
                   <td> <input class="form-control" type="text" style="width:30px; height:30px" name="snofam[]" value=""></td>
          <td>
             <input type="text"  name="family_name[]" class="form-control" placeholder="Name" style="width:180px; height:30px" value=""></td>
           <td>  <input type="text"  name="family_relation[]" class="form-control" placeholder="Relation" style="width:190px; height:30px" value=""></td>
            <td>  <input type="text"  name="family_occuption[]" class="form-control" placeholder="Occupation" style="width:120px; height:30px" value=""></td>
             <td>  <input type="text"  name="family_dob[]" class="form-control" placeholder="Date of Birth" style="width:120px; height:30px" value=""></td>
               
               
      </tr>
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
                                   professional References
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
                                                        <input class="form-control" name="reference_name" placeholder="Name" type="text" value="">
                                                    </div>
                                                </div>
		                                    <div class="form-group">
                                                    <label class="col-md-4 control-label">Organisation:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_org" placeholder="Organisation" type="text" value="">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Designation:</label>
                                                    <div class="col-md-6"> 
							<input class="form-control" name="reference_desig" type="text" required placeholder="Designation" list="d1" value="" title="add custom designation if not exists.">
							<datalist id="d1" >
							<?php echo $refdesignation_list; ?>
							</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Contact No:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_no" placeholder="Contact No" type="tele" value="">							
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
                                                        <input class="form-control" name="reference_name1" placeholder="Name" type="text" value="">
                                                    </div>
                                                </div>
												<div class="form-group">
                                                    <label class="col-md-4 control-label">Organisation:</label>
                                                    <div class="col-md-6">
                                                        <input class="form-control" name="reference_org1" placeholder="Organisation" type="text" value="">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Designation:</label>
                                                    <div class="col-md-6"> 
							<input class="form-control" name="reference_desig1" type="text" required placeholder="Designation" list="d1" value="" title="add custom designation if not exists.">
								<datalist id="d1" >
								 <?php echo $refdesignation1_list; ?>
								</datalist>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Contact No:<span class="required">* </span></label>
                                                    <div class="col-md-6">
							<input class="form-control" name="reference_no1" placeholder="Contact No" type="tele" value="" required>							
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                           
                                </div>
                            </div>
                                </div>
                              
                       <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>

                            </div> 
                    
			
                </div>
                            </div> 	                
                 </div>
                    <!---------->
                    	</form>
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
         var val8 = $("#emp_tVehicle_maintenance1").val() ;
         var val9 = $("#emp_tVehicle_maintenance2").val() ;
         var total_val_sal = parseFloat(val1) + parseFloat(val2) + parseFloat(val3) + parseFloat(val4) + parseFloat(val5) + parseFloat(val6) + parseFloat(val7) + parseFloat(val8) + parseFloat(val9);
//         alert('test'+total_val_sal);
total_val_sal1 =total_val_sal * 12;
         $("#total_sal").val(total_val_sal.toFixed(2)) ;
         $("#total_sal1").html(total_val_sal.toFixed(2)) ;
         $("#total_sal12").html(total_val_sal1.toFixed(2)) ;
     }
     </script>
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
			 var img = "//www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image";
			 $('.image').attr('src', img); 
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