<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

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


// BEGIN select list code of reports
  $qry_report="select report_name,page_name from hr_report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Report TDS Exemption Monthly', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	// BEGIN select list code of reports
	  $qry_report="select report_name,page_name from hr_report_select";
      $rs_report = mysql_query($qry_report) or die (mysql_error($db));
      $select_report='<option value="">Select Report Type</option>';
	   while($row_report = mysql_fetch_assoc($rs_report))
       {
	     $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
	   }
	// END select list code of reports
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
            $max_ee=$rowtrans['max_ee'];
            $tds_set=$rowtrans['tds_set'];
            $PF_val=$rowtrans['PF_val'];
            $pf_condition=$rowtrans['pf_condition'];
            $pf_setting=$rowtrans['pf_setting'];
            $education_css=$rowtrans['education_css'];
            $max_87A_limit=$rowtrans['max_87A_limit'];
            $max_87A_amt=$rowtrans['max_87A_amt'];
        }
 
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Human Resource</a></li>
                <li><a href="report_TDS_exemption.php"></i>Analytical Reports</a></li>
                <li class="active"><a href="report_TDS_exemption.php?p=1">TDS Exemption Report</a></li>
            </ol>
        </section>
       <?php 
	if(isset($_POST['submit']))
	 {
	 $s_date = date('Y-m-d',strtotime($_POST['s_date']));
	 $e_date = date('Y-m-d',strtotime($_POST['e_date']));
	$aaa = "date between '".$s_date."' and '".$e_date."'";
	 }
	 else
	 {
	 $aaa = "date like '%%'";
	 }
	 
	   
		
        ?>  

 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>         
        <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">TDS Exemption Report </h1>
		 </div>
		 <div class="col-md-7 col-sm-7 col-xs-7">
			<form class="mart15" method="post" action="hr_report_select.php" style="float:right;">
					<div class="col-md-9">
						<div class="form-group">
							<select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
							<?php echo $select_report; ?>
							</select>
						</div>
					</div>
		</form>
		</div>
		</div>
        </section>

		
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                 <div class="row"> 
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>TDS Exemption Report
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;width: 100%">
<!--                                <div class="col-md-12">
                                    <?php  
                                    if(isset($_POST['submit']))  {
                                               $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                                $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');

                                             }else{
                                    $sDate = date('Y-m');
                                    $sDate = $sDate."-01";
                                      $eDate = date('Y-m-d'); 
                                             }
                                        ?>
                                     <form class="mart15" method="post" action="report_TDS_exemption.php?p=1">
                                        <div class="col-md-2 no-padding">
                                            <div class="form-group">
                                                <input type="hidden" name="p" value="1">
                                                <input type="text" name="s_date" id="s_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($sDate)); ?>" placeholder="Select From Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="text" name="e_date" id="e_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($eDate));  ; ?>" placeholder="Select To Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="submit" name="submit" value="Search" class="btn blue">
                                            </div>
                                        </div>

                                    </form> 
                                </div>-->
                                <div class="col-md-12">
                                    <div class="table-scrollable" style="overflow-x:scroll;">
                                        <table id="table1" class="table table-hover">
                                            <thead>
                                              <tr>
                                                  <th>EMP ID</th>
                                                  <th>Name</th>
                                                  <th>HRA</th>
                                                  <th>80C</th>
                                                  <th>80D Self</th>
                                                  <th>80D Parents</th>
                                                  <th>Standard Deduction</th>
                                                  <th>80EE</th> 
                                                  <th>Total Exemption</th> 
                                                  <th>Taxable Salary</th> 
                                              </tr>
                                            </thead>
                                           <tbody> 
                                               	<?php
					   
                                             $start = strtotime($sDate);
                                                $end = strtotime($eDate);

                                                 $days_between = ceil(abs($end - $start) / 86400);
                                                $days_between = $days_between+1;
             //                                distinct(empid)
                                             $aaa = "(date between '" . $sDate . "' and '" . $eDate . "')  and company='" . $_SESSION['company'] . "'";
                                               $qrytrans="select * from `employee` where company='" . $_SESSION['company']. "'";
                                             $rstrans = $conn->query($qrytrans); 
                                             while ($rowsal = $rstrans->fetch_assoc())
                                                 {
                                                 $annual_de_1=$annual_de; 
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rowsal['eid'];  ?></td> 
                                                        <td><?php echo $rowsal['name'];  ?></td> 
                                                       
                                                       <?php 
                                                        $e_tds_set =$rowsal['e_tds_set'];
                                                        $emp_id =$rowsal['sno'];//$_POST['empname'];
                                                $basicSalary_1 =$rowsal['b_salary'];
                                                $basicSalary =$rowsal['b_salary']*12;
//                                                $basicSalary =$rowsal['b_salary'];//$_POST['empname'];
                                               //$_POST['empname'];
                                                $hra =$rowsal['hra'];//$_POST['empname'];
                                                $ta =$rowsal['ta'];
                                                if($edu_all_type == '0'){
                                                    $ea =$basicSalary_1*$rowsal['ea']/100;
                                                } else {
                                                    $ea = $rowsal['ea'];
                                                }
                                                $ea =sprintf ("%.2f", $ea);
                                         $actual_rent_paid=$total_80c=$total_80d=$total_80d1=0;
                                        $qry5ddc ="select sum(val_name) as tol_val_name from individual_setting where ser_type='rent' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                            $actual_rent_paid = $row_data['tol_val_name'];
                                        }
                                          
                                        $qry5ddc ="select sum(val_name) as tol_val_c  from individual_setting where ser_type='80c' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                             $total_80c=$row_data['tol_val_c'];
                                        }
                                        $qry5ddc ="select sum(val_name) as tol_val_d from individual_setting where ser_type='80d' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                             $total_80d=$row_data['tol_val_d'];
                                        }
                                        $qry5ddc ="select sum(val_name) as tol_val_d1 from individual_setting where ser_type='80d1' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                            $total_80d1=$row_data['tol_val_d1'];
                                        }
                                        $total_80ee=0;
                                        $qry5ddc ="select sum(val_name) as tol_val_d2 from individual_setting where ser_type='80ee' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                            $total_80ee=$row_data['tol_val_d2'];
                                        }
                                        ?>
                                             
                                            <?php 
//                                            echo "KKR".$actual_rent_paid."KKR2";
                                    $co_3=50;
                                   if($hra_type == '0'){
                                    $con_d_q1 = $basicSalary_1*$hra/100; 
                                    $con_d1 = $basicSalary*$hra/100;
                                  } else {
                                    $con_d_q1 = $hra; 
                                    $con_d1 = $hra;
                                  } 
                                     $con_d2 = $actual_rent_paid-$basicSalary*10/100; 
//                                    $con_d2;
                                    $con_d3 = $basicSalary*$co_3/100; 
                                    if($e_tds_set=='Yes') {
                                         $hr_val=  min(array($con_d1,$con_d2,$con_d3));    
                                        $hr_80c=  min(array($total_80c,$max_c));    
                                        $hr_80d=  min(array($total_80d,$max_d));    
                                        $hr_80d1=  min(array($total_80d1,$max_d1));    
                                        $hr_80ee=  min(array($total_80ee,$max_ee));    
                                      
                                    }else{
                                        $hr_80c=$hr_80d=$hr_80d1=$hr_80ee=$hr_val=$annual_de_1=0;
                                    }
                                            $hr_val =sprintf ("%.2f", $hr_val);
                                            $hr_80c =sprintf ("%.2f", $hr_80c);
                                            $hr_80d =sprintf ("%.2f", $hr_80d);
                                            $hr_80d1 =sprintf ("%.2f", $hr_80d1);   
                                            $hr_80ee =sprintf ("%.2f", $hr_80ee);   
                                            $annual_de_1 =sprintf ("%.2f", $annual_de_1);   
                                            $to_val_e= $hr_80c+$hr_80d+$hr_80d1+$hr_val+$hr_80ee+$annual_de_1;
                                            
                                              $sal_pf =sprintf ("%.2f", $sal_pf);
                                                $tBouns =sprintf ("%.2f", $rowsal['emp_tBouns']);
                                                $tVehicle_maintenance =sprintf ("%.2f", $rowsal['emp_tVehicle_maintenance']);
                                                $tCompensatory =sprintf ("%.2f", $rowsal['emp_tCompensatory']);
                                                
                                                 $hr_val_12 =sprintf ("%.2f", $hr_val/12 ); 
//                                             $total_sal =$rowsal['total_sal'];
//                                                 echo "<pre>".$basicSalary_1."+".$hr_val_12."+".$tBouns."+".$tVehicle_maintenance."+".$tCompensatory."+".$ea."+".$ta."</pre>";
                                             $total_sal =$basicSalary_1+$con_d_q1+$tBouns+$tVehicle_maintenance+$tCompensatory+$ea+$ta;
                                            $total_gross =  $total_sal*12;                                   
                                           
                                            
                                            
                                            $total_g_Va = $total_gross-$to_val_e;
                                             $total_g_Va =sprintf ("%.2f", $total_g_Va);
                                             $total_sal =sprintf ("%.2f", $total_sal);
                                             $to_val_e =sprintf ("%.2f", $to_val_e);
                                           //$hr_val/12;
                                             $sal_pf=0;
                                                if($rowsal['b_salary']>0){
                                                $pfCond =  $rowsal['pf_condition'];
                                                if($pfCond == 'pfCond1') {
                                                    $sal_pf =  $rowsal['b_salary']*$pf_per/100;
                                                    if($sal_pf>1800){
                                                       $sal_pf = 1800; 
                                                    }
                                                }else{
                                                   $sal_pf =  $rowsal['b_salary']*$pf_per/100; 
                                                }
                                                }
                                              
                                        $tds_net_val=$education_css_val=$tds_87a_rebate=0;
                                            if($e_tds_set == 'Yes') {
                                                //echo $max_87A_limit.">".$total_gross."<br>";
                                                if($max_87A_limit >= $total_gross){
                                                   // echo $max_87A_limit.">".$total_gross;
                                                    $tds_87a_rebate =$max_87A_amt;
                                                }
                                            if($tds_set == 'Yes') {
                                                $tds_max_val=$total_g_Va-250000;
                                                if($tds_max_val>0) { 
                                                    if($rowsal['total_sal']>0){                                       
                                                    if($tds_max_val>750000){
                                                        $tds_net_val = $tds_max_val*30/100;
                                                    }elseif($tds_max_val>250000){
                                                         $tds_net_val = $tds_max_val*20/100;
                                                    }else{
                                                        $tds_net_val = $tds_max_val*5/100; 
                                                    } 
        //                                            $tds_net_val = sprintf ("%.2f", $tds_net_val/12 );
                                                  
                                                    }
                                                }
                                        }
                                        $tds_net_val =$tds_net_val-$tds_87a_rebate;
                                        if($tds_net_val<0){
                                            $tds_net_val=0;
                                        }
                                         $education_css_val =$tds_net_val*$education_css/100;
                                       
                                    }
                                      $tds_net_val = sprintf ("%.2f", $tds_net_val );
                                        $education_css_val = sprintf ("%.2f", $education_css_val );
                                        $net_tds_net = $tds_net_val+$education_css_val;
                                        $net_tds_net = sprintf ("%.2f", $net_tds_net );
                                        $pf_net_val=0;
//                                        echo $pf_condition;
//                                        echo "KKR1".$pf_setting;
//                                        echo "KKR1 PF Limit".$PF_val;
                                            if($pf_setting == 'Yes') {
                                            if($pf_condition=='condition1'){                                       
                                               $pf_net_val = $basicSalary_1*12/100;
                                            }elseif($pf_condition=='condition2'){
                                                 $total_sal1 =$basicSalary_1;
                                                if($total_sal >= $PF_val){
                                                    $total_sal1 = $PF_val;
                                                }
                                                $pf_net_val = $total_sal1*12/100;
                                            }else{
                                                $total_sal1 =$basicSalary_1;
                                                if($total_sal>$PF_val){
                                                    $total_sal1 = 0;
                                                }
                                                $pf_net_val = $total_sal1*12/100;
                                            }
                                            $pf_net_val = sprintf ("%.2f", $pf_net_val );
                                            
                                        }
                                       $total_gross = sprintf ("%.2f", $total_gross);
                                       $con_d_q1 = sprintf ("%.2f", $con_d_q1);
                                       $total_80ee = sprintf ("%.2f", $total_80ee);
                                       echo "<td>".$hr_val."</td>"
                                        . "<td>".$hr_80c."</td>"
                                        . "<td>".$hr_80d."</td>"
                                        . "<td>".$hr_80d1."</td>"
                                        . "<td>".$annual_de_1."</td>"
                                        . "<td>".$total_80ee."</td><td>".$to_val_e."</td><td>".$total_g_Va."</td>";
                                                        ?>
                                                         
                                                       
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
                    </div>
                    
                         
                     </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
     

    <?php
} //end of check login if condition
?>