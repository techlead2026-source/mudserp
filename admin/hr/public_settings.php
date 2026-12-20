<?php
include_once('chklogin.php');
     if ($val==1)
     {	$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
   //-- Payroll Settingss & Emp-Code Name Query 
//    $qrytra="select * from employee where company='".$_SESSION['company']."'  and p_type='Permanent' or  p_type='Trainee' or  p_type='Contract'  GROUP BY name ORDER BY name ASC" ;
   $qrytra2="select distinct(status) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;    
    $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
    $status = '';
    while($rst2 = mysql_fetch_assoc($rstr2))
    { 
        $status.='<option value="'.$rst2['status'].'">'.$rst2['status'].'</option>';
        
    }   
   $qrytra="select distinct(eid) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;    
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $employee = $ecode = '';
    while($rst = mysql_fetch_assoc($rstr))
    { 
        $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
        
    }   
    $qrytra_name="select distinct(name) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;
    $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
    while($rst_name = mysql_fetch_assoc($rstr_name))
    {
        $employee.='<option value="'.$rst_name['name'].'">'.$rst_name['name'].'</option>'; 
        
    }
      
   //--- Date Updation
    $s_date = date('Y-m-d',strtotime($_POST['s_date']));
    if(isset($_POST['e_date'])) {
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }else {
        $e_date = date('Y-m-d');
    }    
      
      
	/*     * ********************************
     * BEGIN Data form excel 
	 form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

    if (isset($_GET['s_date'])) {
        $excel_s_date = $_GET['s_date'];
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $_GET['e_date'];
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
	
	
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Manage Payroll Settings</li>
          </ol>        
        
        
        </section>
      
          <style>.form-control{height: 30px; }</style>
      
        <section class="content-header">        
       
          <h1>Manage Payroll Settings</h1> 
        
        </section>
      
             <?php
             $type_setting='';
             $btn_type='Submit';
             $esi='21000';
                $esi_per='1.75';
                $pf_per='12';
                $PF_val='12000';
                $annual_de='40000';
                $max_c='150000';
                $max_d='25000';
                $max_d1='25000';
                $max_ee='0';
                $tds_set='No';
                $cl=$cl1=$cl2='0';
                $pl=$pl1=$pl2='0';
                $sl=$sl1=$sl2='0';
                $lwp=$lwp1=$lwp2='0';
                $pal=$pal1=$pal2='0';
                $mal=$mal1=$mal2='0';
                $pf_condition='';
                $pf_setting='';
                $esi_condition='';
                $esi_setting='';
                $after_11_punch_in='';
                $education_css='';
                $max_87A_limit='';
                $max_87A_amt='';
                $esi_amount_limitVal="0";
                $aaa="company='".$_SESSION['company']."'";
                $qrytrans="select * from public_settings where ".$aaa;  //	
                  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                  while ($rowtrans = mysql_fetch_array($rstrans)){
                      $type_setting ='update';
                      $btn_type='Update Now';
                      $esi=$rowtrans['esi'];
                      $esi_per=$rowtrans['esi_per'];
                      $admin_charges=$rowtrans['admin_charges'];
                      $pf_per=$rowtrans['pf_per'];
                      $pf_amount_limit = $rowtrans['pf_amount_limit'];
                      $esi_amount_limitVal = $rowtrans['esi_amount_limit'];
                      $annual_de=$rowtrans['annual_de'];
                      $max_c=$rowtrans['max_c'];
                      $max_d=$rowtrans['max_d'];
                      $max_d1=$rowtrans['max_d1'];
                      $tds_set=$rowtrans['tds_set'];
                      $PF_val=$rowtrans['PF_val'];
                      $education_css=$rowtrans['education_css'];
                      $max_ee=$rowtrans['max_ee'];
                      
                      $cl=$rowtrans['cl'];
                        $pl=$rowtrans['pl'];
                        $sl=$rowtrans['sl'];
                        $lwp=$rowtrans['lwp'];
                        $pal=$rowtrans['pal'];
                        $mal=$rowtrans['mal'];
                        
                      $cl1=$rowtrans['cl1'];
                        $pl1=$rowtrans['pl1'];
                        $sl1=$rowtrans['sl1'];
                        $lwp1=$rowtrans['lwp1'];
                        $pal1=$rowtrans['pal1'];
                        $mal1=$rowtrans['mal1'];
                        
                      $cl2=$rowtrans['cl2'];
                        $pl2=$rowtrans['pl2'];
                        $sl2=$rowtrans['sl2'];
                        $lwp2=$rowtrans['lwp2'];
                        $pal2=$rowtrans['pal2'];
                        $mal2=$rowtrans['mal2'];
                         $pf_condition=$rowtrans['pf_condition'];
                        $pf_setting=$rowtrans['pf_setting'];
                         $esi_condition=$rowtrans['esi_condition'];
                        $esi_setting=$rowtrans['esi_setting'];
                        $cl_limit=$rowtrans['cl_limit'];
                         $Punch_in=$rowtrans['Punch_in'];
                        $Punch_out=$rowtrans['Punch_out'];
                        $Punch_limit=$rowtrans['Punch_limit'];
                        $overtime_appl = $rowtrans['overtime_appl'];
                        $max_87A_limit=$rowtrans['max_87A_limit'];
                        $max_87A_amt=$rowtrans['max_87A_amt'];
                        $atten_set=$rowtrans['atten_set'];
                        $sandwich_policy=$rowtrans['sandwich_policy'];
                        $late_early_deduction=$rowtrans['late_early_deduction'];
                        $attendance_mode=$rowtrans['attendance_mode'];
                        $atten_by_bio = $rowtrans['atten_by_bio'];

                        $weekly_off=$rowtrans['weekly_off'];
                        $attance_setting = $rowtrans['attance_setting'];

                        $grs_lmt_emplr_pf=$rowtrans['grs_lmt_emplr_pf'];
                        $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
                        $emplr_pf_per=$rowtrans['emplr_pf_per'];
                        $emplr_esi_per = $rowtrans['emplr_esi_per'];
                        $emplr_esi_limit = $rowtrans['emplr_esi_limit'];
                        $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
                        $late_early_count = $rowtrans['late_early_count'];
						
                        $salary_threshold = $rowtrans['salary_threshold'];
                        $employee_percentage = $rowtrans['employee_percentage'];
						
                        $late_early_amt = $rowtrans['late_early_amt'];
                        $late_early_amt1 = $rowtrans['late_early_amt1'];

                        $emp_welf_amt = $rowtrans['emp_welf_amt'];
                        $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
                        $leave_app = $rowtrans['leave_app'];
                        $after_11_punch_in = $rowtrans['after_11_punch_in'];
                  }
                 
                   if(isset($_POST['submit']))  {
                        $type_setting=$_POST['type_setting'];
                        $esi=$_POST['esi'];
                        $esi_per=$_POST['esi_per'];
                        $admin_charges=$_POST['admin_charges'];
                        $pf_per=$_POST['pf_per'];
                        $pf_amount_limit = $_POST['pf_amount_limit'];
                        $esi_amount_limit = $_POST['esi_amount_limit'];
                        $PF_val=$_POST['PF_val'];
                        $annual_de=$_POST['annual_de'];
                        $max_c=$_POST['max_c'];
                        $max_d=$_POST['max_d'];
                        $max_d1=$_POST['max_d1'];
                        $max_ee=$_POST['max_ee'];
                        $tds_set =$_POST['tds_set'];
                        $cl=$_POST['cl'];
                        $pl=$_POST['pl'];
                        $sl=$_POST['sl'];
                        $lwp=$_POST['lwp'];
                        $pal=$_POST['pal'];
                        $mal=$_POST['mal'];
                        
                        $cl1=$_POST['cl1'];
                        $pl1=$_POST['pl1'];
                        $sl1=$_POST['sl1'];
                        $lwp1=$_POST['lwp1'];
                        $pal1=$_POST['pal1'];
                        $mal1=$_POST['mal1'];
                        
                        $cl2=$_POST['cl2'];
                        $pl2=$_POST['pl2'];
                        $sl2=$_POST['sl2'];
                        $lwp2=$_POST['lwp2'];
                        $pal2=$_POST['pal2'];
                        $mal2=$_POST['mal2'];
                        $cl_limit=$_POST['cl_limit'];
                        $pf_condition=$_POST['pf_condition'];
                        $pf_setting=$_POST['pf_setting'];
                        $esi_condition=$_POST['esi_condition'];
                        $esi_setting=$_POST['esi_setting'];
                        $education_css=$_POST['education_css'];
                        $Punch_in=$_POST['Punch_in'];
                        $Punch_out=$_POST['Punch_out'];
                        $Punch_limit=$_POST['Punch_limit'];
                        $overtime_appl = $_POST['overtime_appl'];
                        $max_87A_limit=$_POST['max_87A_limit'];
                        $max_87A_amt=$_POST['max_87A_amt'];
                        $atten_set=$_POST['atten_set'];
                        $sandwich_policy=$_POST['sandwich_policy'];
                        $late_early_deduction=$_POST['late_early_deduction'];
                        $attendance_mode=$_POST['attendance_mode'];
                        $atten_by_bio = $_POST['atten_by_bio'];
                        $late_early_count = $_POST['late_early_count'];
                        $late_early_amt = $_POST['late_early_amt'];
                        $late_early_amt1 = $_POST['late_early_amt1'];

                        $emp_welf_amt = $_POST['emp_welf_amt'];
                        $emplr_welf_amt = $_POST['emplr_welf_amt'];
                        $leave_app = $_POST['leave_app'];
                        $after_11_punch_in = $_POST['after_11_punch_in'];

                        $weekly_off_day = "";
                        if(isset($_POST['weekly_off'])){
                            $weekly_off = $_POST['weekly_off'];
                            foreach($weekly_off as $day){
                                $weekly_off_day .= $day;
                                $weekly_off_day .= ",";
                            }
                        }
                        $weekly_off_day = rtrim($weekly_off_day, ',');

                        $attance_setting_day = "";
                        if(isset($_POST['attance_setting'])){
                            $attance_setting = $_POST['attance_setting'];
                            foreach($attance_setting as $day){
                                $attance_setting_day .= $day;
                                $attance_setting_day .= ",";
                            }
                        }
                        $attance_setting_day = rtrim($attance_setting_day, ',');

                        $grs_lmt_emplr_pf=$_POST['grs_lmt_emplr_pf'];
                        $grs_lmt_emplr_esi=$_POST['grs_lmt_emplr_esi'];
                        $emplr_pf_per=$_POST['emplr_pf_per'];
                        $emplr_pf_limit = $_POST['emplr_pf_limit'];
                        $emplr_esi_per = $_POST['emplr_esi_per'];
                        $emplr_esi_limit = $_POST['emplr_esi_limit'];

                         
                        if($type_setting == 'update') {
                            $qrytrans="UPDATE public_settings SET atten_set='".$atten_set."',sandwich_policy='".$sandwich_policy."',late_early_deduction='".$late_early_deduction."',attendance_mode='".$attendance_mode."', atten_by_bio = '".$atten_by_bio."', max_87A_limit='".$max_87A_limit."',max_87A_amt='".$max_87A_amt."',max_ee='".$max_ee."',Punch_in='".$Punch_in."',Punch_out='".$Punch_out."',Punch_limit='".$Punch_limit."', overtime_appl = '".$overtime_appl."', cl_limit='".$cl_limit."', education_css ='".$education_css."',esi_condition='".$esi_condition."',esi_setting='".$esi_setting."', pf_condition='".$pf_condition."',pf_setting='".$pf_setting."', PF_val='".$PF_val."', cl='".$cl."', pl='".$pl."', sl='".$sl."', lwp='".$lwp."', pal='".$pal."', mal='".$mal."', cl1='".$cl1."', pl1='".$pl1."', sl1='".$sl1."', lwp1='".$lwp1."', pal1='".$pal1."', mal1='".$mal1."', cl2='".$cl2."', pl2='".$pl2."', sl2='".$sl2."', lwp2='".$lwp2."', pal2='".$pal2."', mal2='".$mal2."', esi='".$esi."',tds_set='".$tds_set."',esi_per='".$esi_per."',pf_per='".$pf_per."', pf_amount_limit = '".$pf_amount_limit."', esi_amount_limit = '".$esi_amount_limit."', annual_de='".$annual_de."',max_c='".$max_c."',max_d='".$max_d."',max_d1='".$max_d1."', weekly_off = '".$weekly_off_day."', attance_setting = '".$attance_setting_day."', `grs_lmt_emplr_pf` = '".$grs_lmt_emplr_pf."', `grs_lmt_emplr_esi` = '".$grs_lmt_emplr_esi."', `emplr_pf_per` = '".$emplr_pf_per."', `emplr_pf_limit` = '".$emplr_pf_limit."', `emplr_esi_per` = '".$emplr_esi_per."', `emplr_esi_limit` = '".$emplr_esi_limit."', `late_early_count` = '".$late_early_count."', `late_early_amt` = '".$late_early_amt."', `late_early_amt1` = '".$late_early_amt1."', emp_welf_amt = '".$emp_welf_amt."', emplr_welf_amt = '".$emplr_welf_amt."', leave_app = '".$leave_app."', admin_charges = '".$admin_charges."',after_11_punch_in = '$after_11_punch_in',salary_threshold ='".$_POST['salary_threshold']."',employee_percentage = '".$_POST['employee_percentage']."' where  company='".$_SESSION['company']."'  ";
                            $restrans = $conn->query($qrytrans); 
                        }
                        else{
                            $qrytrans="INSERT INTO public_settings (`sno`,`atten_set`,`sandwich_policy`,`late_early_deduction`,`attendance_mode`,`atten_by_bio`,`max_87A_limit`,`max_87A_amt`,`max_ee`,`Punch_in`,`Punch_out`,`Punch_limit`, `overtime_appl`, `cl_limit`,`education_css`,`esi_setting`,`esi_condition`,`pf_setting`,`pf_condition`,`PF_val`,`cl`,`pl`,`sl`,`lwp`,`pal`,`mal`, `cl1`,`pl1`,`sl1`,`lwp1`,`pal1`,`mal1`,`cl2`,`pl2`,`sl2`,`lwp2`,`pal2`,`mal2`,`esi`, `esi_per`, `pf_per`, `pf_amount_limit`, `esi_amount_limit`, `annual_de`, `max_c`, `max_d`, `max_d1`,`tds_set`, `company`, `weekly_off`, `attance_setting`, `grs_lmt_emplr_pf`, `grs_lmt_emplr_esi`, `emplr_pf_per`, `emplr_pf_limit`, `emplr_esi_per`, `emplr_esi_limit`, `late_early_count`, `late_early_amt`, `late_early_amt1`, `emp_welf_amt`, `emplr_welf_amt`,`leave_app`,`admin_charges`,`salary_threshold`,`employee_percentage`) VALUES (NULL,'".$atten_set."','".$sandwich_policy."','".$late_early_deduction."','".$attendance_mode."', '".$atten_by_bio."', '".$max_87A_limit."','".$max_87A_amt."','".$max_ee."','".$Punch_in."','".$Punch_out."','".$Punch_limit."', '".$overtime_appl."', '".$cl_limit."','".$education_css."','".$esi_setting."','".$esi_condition."','".$pf_setting."','".$pf_condition."', '".$PF_val."','".$cl."','".$pl."','".$sl."','".$lwp."','".$pal."','".$mal."','".$cl1."','".$pl1."','".$sl1."','".$lwp1."','".$pal1."','".$mal1."','".$cl2."','".$pl2."','".$sl2."','".$lwp2."','".$pal2."','".$mal2."','".$esi."','".$esi_per."','".$pf_per."', '".$pf_amount_limit."', '".$esi_amount_limit."', '".$annual_de."', '".$max_c."', '".$max_d."', '".$max_d1."','".$tds_set."', '".$_SESSION['company']."', '".$weekly_off_day."', '".$attance_setting_day."', '".$grs_lmt_emplr_pf."', '".$grs_lmt_emplr_esi."', '".$emplr_pf_per."', '".$emplr_pf_limit."', '".$emplr_esi_per."', '".$emplr_esi_limit."', '".$late_early_count."', '".$late_early_amt."', '".$late_early_amt1."', '".$emp_welf_amt."', '".$emplr_welf_amt."', '".$leave_app."', '".$admin_charges."','".$_POST['salary_threshold']."','".$_POST['employee_percentage']."');";
                            $restrans = $conn->query($qrytrans); 
                        }
                        echo "<script>alert('Added/Update successfully ');window.location='public_settings.php?p=1';</script>";
                   }
             ?>
    <!--Search Section Ends Here-->
      
      
      
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Payroll Settings
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    
                      <form action="public_settings.php" method="post">
                        <input type="hidden" name="type_setting" value="<?=$type_setting;?>">
                            <div class="row hr_setiing">
                                
                                <h4 class="col-md-12">Deductions Settings :----</h4>
                                    
                                            
                                              
                                                                                  
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Standard Annual Deduction</label>
                                            <input step="0.01" min="0.00" name="annual_de"  class="form-control input-sm" value="<?php echo $annual_de; ?>" placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Education CESS</label>
                                            <input step="0.01" min="0.00" name="education_css"  class="form-control input-sm" value="<?php echo $education_css; ?>" placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Max PL For Next Calender Year</label>
                                            <input step="0.01" min="0.00" name="cl_limit"  class="form-control input-sm" value="<?php echo $cl_limit; ?>" placeholder="" type="number">
                                        </div>
                                    </div>

                                    <h4 class="col-md-12">Employee ESI/PF Settings :----</h4>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable ( Select Yes / No)</label>
                                            <select name='pf_setting' class="form-control">
                                                <option value="Yes" <?php if($pf_setting =='Yes') { echo "selected"; } ?>> Yes</option>
                                                <option value="No" <?php if($pf_setting =='No') { echo "selected"; } ?>> No</option>
                                            </select>
                                        </div>
                                    </div>                                           
                                               
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Set Method for PF Deduction </label>
                                            <select name='pf_condition' class="form-control">
                                                <option value="condition1" <?php if($pf_condition =='condition1') { echo "selected"; } ?>> Voluntary PF Deduction</option>
                                                <option value="condition2" <?php if($pf_condition =='condition2') { echo "selected"; } ?>> PF with Wage Ceiling Limit</option>
                                                <option value="condition3" <?php if($pf_condition =='condition3') { echo "selected"; } ?>> Mandatory PF Deduction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for PF </label>
                                            <input step="0.01" min="0.00" name="PF_val"  class="form-control input-sm"  value="<?php echo $PF_val; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Applicable</label>
                                                    <input step="0.01" min="0.00" name="pf_amount_limit"  class="form-control input-sm"  value="<?php echo $pf_amount_limit; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Applicable( %)</label>
                                                    <input step="0.01" min="0.00" name="pf_per"  class="form-control input-sm"  value="<?php echo $pf_per; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                
                                
                                
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable (Select Yes / No)</label>
                                            <select name='esi_setting' class="form-control">
                                                <option value="Yes" <?php if($esi_setting =='Yes') { echo "selected"; } ?>> Yes</option>
                                                <option value="No" <?php if($esi_setting =='No') { echo "selected"; } ?>> No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Set Method for ESI Deduction</label>
                                            <select name='esi_condition' class="form-control">
                                                <option value="condition1" <?php if($esi_condition =='condition1') { echo "selected"; } ?>> Mandatory ESI Deduction</option>
                                                <option value="condition2" <?php if($esi_condition =='condition2') { echo "selected"; } ?>> Voluntary ESI Deduction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for ESI</label>
                                            <input name="esi" id="esi" class="form-control input-sm" min="0"  value="<?php echo $esi; ?>"  placeholder="" type="number" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">ESI Applicable</label>
                                                    <input step="0.01" min="0.00" name="esi_amount_limit"  class="form-control input-sm"  value="<?php echo $esi_amount_limitVal; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">ESI Applicable(%)</label>
                                                    <input step="0.01" min="0.00" name="esi_per" class="form-control input-sm"  value="<?php echo $esi_per; ?>" placeholder="" type="number" >
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
									  <div class="col-md-4">
									<div class="row">
									  <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Administrative Charges(%)</label>
                                                    <input  name="admin_charges" class="form-control input-sm"  value="<?php echo $admin_charges; ?>" placeholder="" type="number" >
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        

                                    <h4 class="col-md-12">Employer ESI/PF Settings :----</h4>
                                    
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for PF </label>
                                            <input step="0.01" min="0.00" name="grs_lmt_emplr_pf"  class="form-control input-sm"  value="<?php echo $grs_lmt_emplr_pf; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable Amount</label>
                                            <input step="0.01" min="0.00" name="emplr_pf_limit"  class="form-control input-sm"  value="<?php echo $emplr_pf_limit; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable Percentage ( %)</label>
                                            <input step="0.01" min="0.00" name="emplr_pf_per"  class="form-control input-sm"  value="<?php echo $emplr_pf_per; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>

                                    <div class="col-md-12"></div>
                                
                                
                                    
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for ESI</label>
                                            <input name="grs_lmt_emplr_esi" id="grs_lmt_emplr_esi" class="form-control input-sm" min="0"  value="<?php echo $grs_lmt_emplr_esi; ?>"  placeholder="" type="number" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable Amount</label>
                                            <input step="0.01" min="0.00" name="emplr_esi_limit" class="form-control input-sm"  value="<?php echo $emplr_esi_limit; ?>" placeholder="" type="number" >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable Percentage (%)</label>
                                            <input step="0.01" min="0.00" name="emplr_esi_per" class="form-control input-sm"  value="<?php echo $emplr_esi_per; ?>" placeholder="" type="number" >
                                        </div>
                                    </div>



 
                                    <h4 class="col-md-12">State Labour Welfare Fund :----</h4>
                                   
								   
								    <div class="col-md-3">
        <div class="form-group">
            <label>
                Employee Amount
                <small class="text-muted">(Salary &gt; ₹17,500)</small>
            </label>
          <input step="0.01" min="0.00" name="emp_welf_amt" class="form-control input-sm"  value="<?php echo $emp_welf_amt; ?>" placeholder="" type="number" >
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label>
                Employer Amount
                <small class="text-muted">(Salary &gt; ₹17,500)</small>
            </label>
        <input step="0.01" min="0.00" name="emplr_welf_amt" class="form-control input-sm"  value="<?php echo $emplr_welf_amt; ?>" placeholder="" type="number" >
        </div>
    </div>

    <!-- New Fields -->
    <div class="col-md-3">
        <div class="form-group">
            <label>
                Monthly Prorated Gross Salary
                <small class="text-muted">(Below this salary)</small>
            </label>
            <input type="number" class="form-control" name="salary_threshold" value="<?php echo $salary_threshold;?>">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
           <label>
    Employee Contribution (%)
    <small class="text-muted">
        (Applicable on Prorated Gross Salary ≤ ₹<?php echo $salary_threshold;?>. Employer contribution will be calculated automatically as 2× the Employee contribution.)
    </small>
</label>

<input type="number"
       step="0.01"
       class="form-control"
       name="employee_percentage"
       placeholder="0.50" value="<?php echo $employee_percentage;?>">
        </div>
    </div>
								   
                                    <h4 class="col-md-12">TDS Exemptions Settings :----</h4>
                                              
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">TDS Applicable (Select Yes / No)</label>
                                                  <select name='tds_set' class="form-control">
                                                      <option value="Yes" <?php if($tds_set =='Yes') { echo "selected"; } ?>> Yes</option>
                                                      <option value="No" <?php if($tds_set =='No') { echo "selected"; } ?>> No</option>
                                                  </select>
                                                </div>
                                            </div>
                                 
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Max 80 C Deduction Limit</label>
                                                  <input step="0.01" min="0.00" name="max_c"   class="form-control input-sm" value="<?php echo $max_c;?>" placeholder="" type="number">
                                                </div>
                                            </div>
                                
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label"> 80 D Deduction Limit for Self</label>
                                                  <input step="0.01" min="0.00" name="max_d"   class="form-control input-sm" value="<?php echo $max_d;?>" placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">80 D Deduction Limit for Parents</label>
                                                  <input step="0.01" min="0.00" name="max_d1"   class="form-control input-sm" value="<?php echo $max_d1;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Max 80 EE Deduction Limit</label>
                                                  <input step="0.01" min="0.00" name="max_ee"   class="form-control input-sm" value="<?php echo $max_ee;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">87A Tax Rebate Gross Salary Limit</label>
                                                  <input step="0.01" min="0.00" name="max_87A_limit"   class="form-control input-sm" value="<?php echo $max_87A_limit;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">87A Tax Rebate Amount</label>
                                                  <input step="0.01" min="0.00" name="max_87A_amt"   class="form-control input-sm" value="<?php echo $max_87A_amt;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            
                                              
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Employee on Roll :---- </h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl" value="<?php echo $cl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl" value="<?php echo $pl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl" value="<?php echo $sl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp" value="<?php echo $lwp;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal" value="<?php echo $pal;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal" value="<?php echo $mal;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Contract Employee :----</h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl1" value="<?php echo $cl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl1" value="<?php echo $pl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl1" value="<?php echo $sl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp1" value="<?php echo $lwp1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal1" value="<?php echo $pal1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal1" value="<?php echo $mal1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Trainees :----</h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl2" value="<?php echo $cl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl2" value="<?php echo $pl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl2" value="<?php echo $sl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp2" value="<?php echo $lwp2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal2" value="<?php echo $pal2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal2" value="<?php echo $mal2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                             
                                <h4 class="col-md-12">Attendance  Settings :----</h4>
                                <?php
                                $to_time = strtotime($Punch_in);
                                $from_time = strtotime($Punch_out);
                                //echo round(abs($to_time - $from_time) / 60,2). " minute";
                                $work_min = round(abs($to_time - $from_time) / 60,2);
                                $work_hour = $work_min / 60;
                                $work_min = $work_min % 60;
                                $work_hour = (int)$work_hour;
                                $work_min = (int)$work_min;
                                $work_hour = $work_hour.':'.$work_min;
                                ?>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Punch In ( 24 Hrs Clock) </label>
                                      <input step="0.01" min="0.00" name="Punch_in"  class="form-control input-sm"  value="<?php echo $Punch_in; ?>"  placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Punch Out ( 24 Hrs Clock)</label>
                                      <input step="0.01" min="0.00" name="Punch_out"  class="form-control input-sm"  value="<?php echo $Punch_out; ?>"  placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Working Hrs </label>
                                      <label class="form-control"><?php echo $work_hour;?></label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Late/Early Relaxation Time <small>(in Minutes)</small></label>
                                      <input step="0.01" min="0.00" name="Punch_limit"  class="form-control input-sm"  value="<?php echo $Punch_limit; ?>"  placeholder="" type="number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Short/Less Working Hours Multiplier</label>
                                      <input step="0.01" min="0.00" name="late_early_amt"  class="form-control input-sm"  value="<?php echo $late_early_amt; ?>"  placeholder="1.1" type="number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Over Time Multiplier(Extra Time)</label>
                                      <input step="0.01" min="0.00" name="late_early_amt1"  class="form-control input-sm"  value="<?php echo $late_early_amt1; ?>"  placeholder="1.1" type="number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Attendance By Biometric</label>
                                        <select name='atten_by_bio' class="form-control">
                                            <option value="No" <?php if($atten_by_bio =='No') { echo "selected"; } ?>> No</option>
                                            <option value="Yes" <?php if($atten_by_bio =='Yes') { echo "selected"; } ?>> Yes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Late/Early for Half Day</label>
                                        <select name='late_early_count' class="form-control">
                                            <option value=""> Late/Early For Half Day</option>
                                            <option value="1" <?php if($late_early_count =='1') { echo "selected"; } ?>> 1 Late/Early</option>
                                            <option value="2" <?php if($late_early_count =='2') { echo "selected"; } ?>> 2 Late/Early</option>
                                            <option value="3" <?php if($late_early_count =='3') { echo "selected"; } ?>> 3 Late/Early</option>
                                            <option value="4" <?php if($late_early_count =='4') { echo "selected"; } ?>> 4 Late/Early</option>
                                            <option value="5" <?php if($late_early_count =='5') { echo "selected"; } ?>> 5 Late/Early</option>
                                            <option value="6" <?php if($late_early_count =='6') { echo "selected"; } ?>> 6 Late/Early</option>
                                            <option value="7" <?php if($late_early_count =='7') { echo "selected"; } ?>> 7 Late/Early</option>
                                            <option value="8" <?php if($late_early_count =='8') { echo "selected"; } ?>> 8 Late/Early</option>
                                            <option value="9" <?php if($late_early_count =='9') { echo "selected"; } ?>> 9 Late/Early</option>
                                            <option value="10" <?php if($late_early_count =='10') { echo "selected"; } ?>> 10 Late/Early</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Overtime Applicable After <small>(in Minutes)</small></label>
                                      <input step="0.01" min="0.00" name="overtime_appl"  class="form-control input-sm"  value="<?php echo $overtime_appl; ?>"  placeholder="" type="number">
                                    </div>
                                </div>
								
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Sandwitch Policy</label>
                                        <select name='sandwich_policy' class="form-control">
                                            <option value="" <?php if($sandwich_policy =='') { echo "selected"; } ?>> Select</option>
                                            <option value="Yes" <?php if($sandwich_policy =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($sandwich_policy =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div>
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Late/Early Deduction</label>
                                        <select name='late_early_deduction' class="form-control">
                                            <option value="" <?php if($late_early_deduction =='') { echo "selected"; } ?>> Select</option>
                                            <option value="Yes" <?php if($late_early_deduction =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($late_early_deduction =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div> 
								<div class="col-md-3">
								    <div class="form-group">
                                        <label class="control-label">Apply Half Day after 11 AM Punch-in</label>
                                        <select name='after_11_punch_in' class="form-control">
                                            
                                            <option value="Yes" <?php if($after_11_punch_in =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($after_11_punch_in =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div> 
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Attendance Mode</label>
                                        <select name='attendance_mode' class="form-control">
                                            <option value="" <?php if($attendance_mode =='') { echo "selected"; } ?>> Select</option>
                                            <option value="working_hours" <?php if($attendance_mode =='working_hours') { echo "selected"; } ?>> Working hours</option>
                                            <option value="punch_time" <?php if($attendance_mode =='punch_time') { echo "selected"; } ?>> Punch Time</option>
											 <option value="monthly_hours" <?php if($attendance_mode =='monthly_hours') { echo "selected"; } ?>> Monthly Hours</option>
                                        </select>
                                    </div>
                                </div>
								
								
								<div class="clearfix"></div>
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Salary with Att,Leave,Holiday Calendar </label>
                                        <select name='atten_set' class="form-control">
                                            <option value="Yes" <?php if($atten_set =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($atten_set =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div>


                                <h4 class="col-md-12">Weekly Off Settings :----</h4>
<!--------------------------------->
<?php
$weekly_off = explode(",",$weekly_off);
$attance_setting = explode(",",$attance_setting);

?>
<div class="col-md-12">
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Sunday" value="7" name="weekly_off[]" <?php if( in_array('7', $weekly_off)){  echo "checked"; } ?>>
        <label for="Sunday">
        Sunday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Monday" value="1" name="weekly_off[]" <?php if( in_array('1', $weekly_off)){  echo "checked"; } ?>>
        <label for="Monday">
        Monday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Tuesday" value="2" name="weekly_off[]" <?php if( in_array('2', $weekly_off)){  echo "checked"; } ?>>
        <label for="Tuesday">
        Tuesday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Wednesday" value="3" name="weekly_off[]" <?php if( in_array('3', $weekly_off)){  echo "checked"; } ?>>
        <label for="Wednesday">
        Wednesday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Thursday" value="4" name="weekly_off[]" <?php if( in_array('4', $weekly_off)){  echo "checked"; } ?>>
        <label for="Thursday">
        Thursday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Friday" value="5" name="weekly_off[]" <?php if( in_array('5', $weekly_off)){  echo "checked"; } ?>>
        <label for="Friday">
        Friday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Saturday" value="6" name="weekly_off[]" <?php if( in_array('6', $weekly_off)){  echo "checked"; } ?>>
        <label for="Saturday">
        Saturday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Saturday1" value="8" name="weekly_off[]" <?php if( in_array('8', $weekly_off)){  echo "checked"; } ?>>
        <label for="Saturday1">
        2&4 Saturday
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-2">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="Saturday2" value="9" name="weekly_off[]" <?php if( in_array('9', $weekly_off)){  echo "checked"; } ?>>
        <label for="Saturday2">
        1&3 Saturday
        </label>
        </div>
    </div>
    </div>
</div>


<h4 class="col-md-12">Attendance Settings</h4>
<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="holidays" value="1" name="attance_setting[]" <?php if( in_array('1', $attance_setting)){  echo "checked"; } ?>>
        <label for="holidays">
            Include Company Holidays
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="holidays1" value="2" name="attance_setting[]" <?php if( in_array('2', $attance_setting)){  echo "checked"; } ?>>
        <label for="holidays1">
            Include Weekly Off
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="holidays2" value="3" name="attance_setting[]" <?php if( in_array('3', $attance_setting)){  echo "checked"; } ?>>
        <label for="holidays2">
            Compensation Leave
        </label>
        </div>
    </div>
    </div>
    
</div>


<h4 class="col-md-12">Leave Applicable</h4>
<div class="col-md-12">
	<div class="col-md-2">
		<div class="form-group">
			<label class="control-label">Applicable</label>
			<select class="form-control" name="leave_app">
				<option value="0">Applicable Credit Limit</option>
				<option <?php if($leave_app == '1'){ echo "selected";} ?> value="1">Applicable Opening Balance</option>
			</select>
		</div>
	</div>
</div>
<!--------------------------------->

                            </div>
                                               <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> <?php echo $btn_type; ?></button>

                                            </div>
                      </form>  
       
                  </div>
              
              </div>
		 </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
        
        
		</section>
        
    
    
    <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	PF, ESI & TDS Applicable - It Means Enterprise has to set "YES" if They are following any of them or all compliance for PF, ESI & TDS otherwise "No" to be set.
		<br>2.	Leaves -  CL- Casual Leave, PL- Privilege Leave, EL- Earned Leave, SL- Sick Leave, PAL- Paternity Leave, MAL- Maternity Leave & LWP- Leave without Pay.
                <br>3.	<strong>Voluntary PF Deduction :</strong> If Voluntantary PF Yes, Deduct Set Percentage (12%) regradless of set Limit.
		<br>4.	<strong>PF with Wage Ceiling Limit :</strong> If PF on Wage ceiling Limit(Say 15000) Yes, Example -  Only 15000 x 12 %  =  1800 (Max PF to be deducted). 
		<br>5.	<strong>Mandatory PF Deduction :</strong> (i)- If Gross Monthly salary Less than Set Limit (15000), Set percentage (12%) to be deducted (ii) If Gross Monthly salary is more than 15000 (Set Limit), PF Must not be deducted (0)
        <br> 6. <strong class="text-warning">If check Compensation Leave then Holiday Leave Count will not be Applied</strong>
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
    
    
    <!--END TAB INFO-->
        
        
   
          </div>
        </section>
    
    
    
    
    
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>


<?php
}

	 ?>