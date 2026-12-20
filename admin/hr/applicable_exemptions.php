<!DOCTYPE html>
<?php
include_once('chklogin.php');


     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Payroll Management/Applicable Exemptions', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
     //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================//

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


       $qrytra="select * from employee where company='".$_SESSION['company']."'";
	   //$qrytra="select * from employee where p_type='Permanent' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['eid'].' - '.$rst['name'].' ('.$rst['p_type'].')'.'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
      $annual_de_1=0;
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

   	 
	$annual_de_1=$annual_de; //sprintf ("%.2f", $annual_de/12)
	 
	 
	 ?>
<html lang="en">
  <head>
   
  </head>
  <body>
	 
  
  <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Human Resource</a></li>
            <li class="active">Applicable TDS Exemptions</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Applicable TDS Exemptions</h1>
        </section>
  
       
      
   
      <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Applicable TDS Exemptions
                        </div>
                      </div>


                      <div class="portlet-body form">
            
                       <?php
                         if (isset($_POST['submit_user']))
         {
                
     
			 $qrysal="select * from employee where name='".$_POST['empname']."' and  company='".$_SESSION['company']."'";
      $rssal = mysql_query($qrysal, $db) or die (mysql_error($db));
      $rowsal = mysql_fetch_assoc($rssal); 
//      print_r($rowsal);
//       echo $abbe;
		 }
//                    echo $_POST['80c_col'];
//                    echo $_POST['submit1'];
                 $actual_rent_paid=0;
                    if(isset($_POST['submit1'])) {
//                        print_r($_POST);
                          $r_individual_setting="delete from individual_setting where emp_id='".$_POST['emp_id']."' and company_id='".$_SESSION['company_id']."'";
                        mysql_query($r_individual_setting, $db) or die (mysql_error($db));
                    if($_POST['actual_rent_paid']){
                           $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('rent','actual_rent_paid','".$_POST['actual_rent_paid']."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    }
                    
                    for($pi=1;$pi<11;$pi++){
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
                            $ind2_col = "80ee_col"."$pi" ;
                            $invd2_val = "80ee_val"."$pi" ;
                            if($_POST[$ind2_col]) {
                                    $qry_sales_pre="insert into individual_setting(ser_type,col_name,val_name,emp_id,company_id)values('80ee','".$_POST[$ind2_col]."','".$_POST[$invd2_val]."','".$_POST['emp_id']."','".$_SESSION['company_id']."')";
                                  $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                              }
                    }
                    
                    $qrytrans="UPDATE employee SET e_tds_set='".$_POST['e_tds_set']."',actual_rent_paid_date='".$_POST['actual_rent_paid_date']."' WHERE company='".$_SESSION['company']."' and sno ='".$_POST['emp_id']."' ";
                    $restrans = $conn->query($qrytrans);
					
                       visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource/Updated Applicable Exemptions', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
                        echo "<script>alert('Updated successfully');window.location='applicable_exemptions.php?p=1';</script>";
                    } 
                    ?>
                     <?php  $e_tds_set =$rowsal['e_tds_set'];?>
                      
                       <form method="post" action="applicable_exemptions.php?p=1" class="horizontal-form">
                      <div class="form-body">
                            <div class="row">
                              <div class="col-md-4">
                                <div class="form-group">
                                <select name="empname" id="empname" class="form-control no-border-radius" required><option value="">-- Select Employee Name --</option><?php echo $employee ?></select>
                                
                                </div>
                              </div>
                                 
         
									
									<div class="form-group col-md-4">
			    						<input type="submit" name="submit_user" value="Submit" class="btn btn-primary btn-block">
			    					</div>
			</div>
    		</div>
                            
						</form>
                      	
	    		
			
    	</div>

    </div>
              <form  action="applicable_exemptions.php" method="post">
                        <div class="col-md-12 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>TDS Exemptions Settings (<?php echo $rowsal['name']; ?>)
                                </div>
                            </div>
                            <div class="portlet-body form">
                                
                                    <div class="form-body">
                                        
                                        <div class="col-md-12">
                                        <div class="row">
                                             <?php // echo "KKR".$rowsal['sno']."KKR";
                                                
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
                                        echo "<table class='table table-responsive'>"
                                                . "<tr><td colspan='4'><strong>Salary Breakups</strong></td></tr>" 
                                        . "<tr><td>Basic Salary</td><td>".$basicSalary_1."</td><td> HRA</td><td>".$con_d_q1."</td></tr>" 
                                        . "<tr><td>Transport Allowance</td><td>".$ta."</td><td> Education allowance</td><td>".$ea."</td></tr>" 
                                        . "<tr><td>Medical Allowance</td><td>".$tBouns."</td><td> Special Allowance</td><td>".$tVehicle_maintenance."</td></tr>" 
                                        . "<tr><td>Compensatory Allowance</td><td>".$tCompensatory."</td><td> </td><td></td></tr>" 
                                        . "<tr><td>Monthly Gross Salary</td><td>".$total_sal."</td><td> Annual Gross Salary</td><td>".$total_gross."</td></tr>" 
                                        . "<tr><td colspan='4'><strong>Applicable Exemptions</strong></td></tr>" 
                                        . "<tr><td>Applicable HRA</td><td>".$hr_val."</td><td> TDS Before CESS</td><td>".$tds_net_val."</td></tr>"
                                        . "<tr><td>Applicable 80C</td><td>".$hr_80c."</td><td> 87A Tax Rebate Amount</td><td>".$tds_87a_rebate."</td></tr>"
                                        . "<tr><td> Applicable 80D Self</td><td>".$hr_80d."</td><td> Education CESS</td><td>".$education_css_val."</td></tr>"
                                        . "<tr><td> Applicable 80D Parents</td><td>".$hr_80d1."</td><td> Annual TDS</td><td>".$net_tds_net."</td></tr>"
                                        . "<tr><td>Standard Deduction</td><td>".$annual_de_1."</td><td>Total Exemption</td><td>".$to_val_e."</td></tr>"
                                        . "<tr><td>Applicable 80EE</td><td>".$total_80ee."</td><td>Total Taxable Salary</td><td>".$total_g_Va."</td></tr>"
                                                . "</table>";
                                            
                                            ?>
                                             </div>
                                             </div>
                                        <div class="row">
                                            <div class="col-md-12"><label class="control-label ">Enable Declaration & Input Values</label></div>
                                            <div class="col-md-12">
                                                
                                               
                                                <div class="form-group col-md-3"> 
                                                        <div class="form-group">
                                                          <label class="control-label">Declaration Applicable (Y/N)</label>
                                                          <?php $a_se=''; $b_se='selected'; if($e_tds_set =='Yes') { $a_se="selected"; $b_se=''; } ?>
                                                          <select name='e_tds_set' class="form-control">
                                                            
                                                              <option value="Yes" <?php echo $a_se;?> > Yes</option>
                                                              <option value="No" <?php echo $b_se; ?>> No</option>
                                                          </select>
                                                        </div>
                                                </div> 
                                                <div class="form-group col-md-3">  
                                                    <label class="control-label">Declaration Month*</label>
                                                     <select class="form-control" name="actual_rent_paid_date" >
                                                            <?php
                                                            if($rowsal['actual_rent_paid_date']){
                                                             $cr_m = $rowsal['actual_rent_paid_date'];
                                                            }else{  $cr_m = date('m'); }                                    
                                                            for($io=1;$io<13;$io++){
                                                                $mon_name = date('F', mktime(0, 0, 0, $io, 10));                                        
                                                                $sl_se=''; if($io ==$cr_m) { $sl_se='selected'; }
                                                                $m_val =sprintf("%02d", $io);
                                                                echo "<option $sl_se value='$m_val'>$mon_name</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                </div> 
                                                 <div class="form-group col-md-3">  
                                                    <label class="control-label">Actual Rent paid in a Year*</label>
                                                  <input name="actual_rent_paid" id="actual_rent_paid" class="form-control input-sm" min="0" value="<?php echo $actual_rent_paid; ?>"  placeholder="Actual Rent paid in a Year" type="number">
                                                  <input name="emp_id"  value="<?php echo $emp_id;?>" type="hidden">
                                                </div> 
                                            </div>
                                             <div class="col-md-12"><label class="control-label ">&nbsp</label></div>
                                               <div class="clearfix"></div>
                                               
                                            <div class="col-md-3">
                                                <label class="control-label">80C Deduction (Limit - <?php echo $max_c;?>) </label>
                                                 <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>Particulars</th>
                                          <th>Value </th>  
                                            <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                          <?php
                                          $qry5ddc ="select * from individual_setting where ser_type='80c' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        $ir=0;
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                           $ir++;
                                            ?><tr>
                                        <td><input name="80c_col<?php echo $ir;?>" id='80c_col<?php echo $ir;?>' class="order_list no-border-radius1" value="<?php echo $row_data['col_name'];?>" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80c_val<?php echo $ir;?>" id='80c_val<?php echo $ir;?>' class="order_list no-border-radius" value="<?php echo $row_data['val_name'];?>" type="number" > </td>
                                        </tr><?php
                                        }
                                        $a_to=$ir+1; 
                                        $t_col =11;
                                        for($iu=$a_to;$iu<$t_col;$iu++){
                                            ?>
                                           <tr>
                                        <td><input name="80c_col<?php echo $iu;?>" id='80c_col<?php echo $iu;?>' class="order_list no-border-radius1" value="" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80c_val<?php echo $iu;?>" id='80c_val<?php echo $iu;?>' class="order_list no-border-radius" value="0" type="number" > </td>
                                        </tr>
                                            <?php
                                        }
                                        ?>
                                       
                                      </tbody>
                                    </table> 
                                                <div class="col-md-12"> Total :
                                                    <span id="80c_val_grandtotal"><?php echo $total_80c;?></span>
                                                </div>
                                               
                                    </div> 
                                            <div class="col-md-3">
                                                <label class="control-label">80D Deduction for Self (Limit - <?php echo $max_d;?>) </label>
                                                 <table id="addedRows1" class="table order-list1">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>Particulars</th>
                                          <th>Value </th>   
                                        </tr>
                                      </thead>
                                      <tbody>
                                          <?php
                                        $qry5ddc ="select * from individual_setting where ser_type='80d' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        $ir=0;
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                           $ir++;
                                            ?><tr>
                                        <td><input name="80d_col<?php echo $ir;?>" id='80d_col<?php echo $ir;?>' class="order_list no-border-radius1" value="<?php echo $row_data['col_name'];?>" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80d_val<?php echo $ir;?>" id='80d_val<?php echo $ir;?>' class="order_list no-border-radius" value="<?php echo $row_data['val_name'];?>" type="number" > </td>
                                        </tr><?php
                                        }
                                        $a_to=$ir+1; 
                                         $t_col =11;
                                        for($iu=$a_to;$iu<$t_col;$iu++){
                                            ?>
                                           <tr>
                                        <td><input name="80d_col<?php echo $iu;?>" id='80d_col<?php echo $iu;?>' class="order_list no-border-radius1" value="" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80d_val<?php echo $iu;?>" id='80d_val<?php echo $iu;?>' class="order_list no-border-radius" value="0" type="number" > </td>
                                        </tr>
                                            <?php
                                        }
                                        ?>
                                      </tbody>
                                    </table>  
                                                 <div class="col-md-12"> Total :
                                                    <span id="80d_col_grandtotal"><?php echo $total_80d;?></span>
                                                </div>
                                    </div> 
                                            <div class="col-md-3">
                                                <label class="control-label">80D Deduction for Parents (Limit - <?php echo $max_d1;?>) </label>
                                                 <table id="addedRows2" class="table order-list2">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>Particulars</th>
                                          <th>Value </th>   
                                        </tr>
                                      </thead>
                                      <tbody>
                                          <?php
                                        $qry5ddc ="select * from individual_setting where ser_type='80d1' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        $ir=0;
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                           $ir++;
                                            ?><tr>
                                        <td><input name="80d1_col<?php echo $ir;?>" id='80d1_col<?php echo $ir;?>' class="order_list no-border-radius1" value="<?php echo $row_data['col_name'];?>" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80d1_val<?php echo $ir;?>" id='80d1_val<?php echo $ir;?>' class="order_list no-border-radius" value="<?php echo $row_data['val_name'];?>" type="number" > </td>
                                        </tr><?php
                                        }
                                        $a_to=$ir+1; 
                                         $t_col =11;
                                        for($iu=$a_to;$iu<$t_col;$iu++){
                                            ?>
                                           <tr>
                                        <td><input name="80d1_col<?php echo $iu;?>" id='80d1_col<?php echo $iu;?>' class="order_list no-border-radius1" value="" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80d1_val<?php echo $iu;?>" id='80d1_val<?php echo $iu;?>' class="order_list no-border-radius" value="0" type="number" > </td>
                                        </tr>
                                            <?php
                                        }
                                        ?>
                                        
                                      </tbody> 
                                    </table>   
                                                 <div class="col-md-12"> Total :
                                                    <span id="80d1_col_grandtotal"><?php echo $total_80d1;?></span>
                                                </div>
                                    </div> 
                                            <div class="col-md-3">
                                                <label class="control-label">80EE Deduction (Limit - <?php echo $max_ee;?>) </label>
                                                 <table id="addedRows3" class="table order-list2">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>Particulars</th>
                                          <th>Value </th>   
                                        </tr>
                                      </thead>
                                      <tbody>
                                          <?php
                                        $qry5ddc ="select * from individual_setting where ser_type='80ee' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        $ir=0;
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                           $ir++;
                                            ?><tr>
                                        <td><input name="80ee_col<?php echo $ir;?>" id='80ee_col<?php echo $ir;?>' class="order_list no-border-radius1" value="<?php echo $row_data['col_name'];?>" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80ee_val<?php echo $ir;?>" id='80ee_val<?php echo $ir;?>' class="order_list no-border-radius" value="<?php echo $row_data['val_name'];?>" type="number" > </td>
                                        </tr><?php
                                        }
                                        $a_to=$ir+1; 
                                         $t_col =11;
                                        for($iu=$a_to;$iu<$t_col;$iu++){
                                            ?>
                                           <tr>
                                        <td><input name="80ee_col<?php echo $iu;?>" id='80ee_col<?php echo $iu;?>' class="order_list no-border-radius1" value="" type="text" ></td>
                                        <td> <input step="0.01" min="0.00" name="80ee_val<?php echo $iu;?>" id='80ee_val<?php echo $iu;?>' class="order_list no-border-radius" value="0" type="number" > </td>
                                        </tr>
                                            <?php
                                        }
                                        ?>
                                        
                                      </tbody> 
                                    </table>   
                                                 <div class="col-md-12"> Total :
                                                    <span id="80ee_col_grandtotal"><?php echo $total_80ee;?></span>
                                                </div>
                                    </div> 
                                                </div>
                                       
                                            <div class="clearfix"></div>
                                            <?php if($rowsal['name']) {?>
                                         <div class="row">
                                                 <div class="form-actions right" style="text-align:right;">
                                                     <input type="submit" name="submit1" class="btn blue no-border-radius" value="Submit" />

                                            </div>
                                            </div> <?php } ?>
                                   
                                
                            </div>
                    </div>
                       
                    </div>
				
                
            </div>
                    </form>
			    
                </section>
	</div>     
                    <style>
              .order_list{
                  width: 90px;
              }
              .no-border-radius1{
                  width: 165px;
              }
          </style>
           <script>
          $(document).ready(function () {  
$('#actual_rent_paid_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#actual_rent_paid_date').datepick(); 

});  </script>
     <script>
        function calculateGrandTotal() {
            var grandTotal = 0;
            $("table.order-list").find('input[name^="80c_val"]').each(function () {
                grandTotal += +$(this).val();
            });
            $("#80c_val_grandtotal").text(grandTotal.toFixed(2));
        } 
        function calculateGrandTotal1() {
            var grandTotal1 = 0;
            $("table.order-list1").find('input[name^="80d_val"]').each(function () {
                grandTotal1 += +$(this).val();
            });
            $("#80d_col_grandtotal").text(grandTotal1.toFixed(2)); 
        } 
        function calculateGrandTotal2() {
            var grandTotal2 = 0;
            $("table.order-list2").find('input[name^="80d1_val"]').each(function () {
                grandTotal2 += +$(this).val();
            });
            $("#80d1_col_grandtotal").text(grandTotal2.toFixed(2));
        } 
   var counter = 1;
   $("#addrow").on("click", function () { 
    var counter = $('#addedRows tr').length - 2;
  sNo = counter+1 ;
  var newRow = $("<tr>");
    var cols = ""; 
  cols +='<td ><b><input class="order_list no-border-radius1" id="80c_col'+ sNo +'" type="text"  value=""  name="80c_col' + sNo + '" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="80c_val'+ sNo +'" type="number"   value="0" min="0"  step=".001"  name="80c_val' + sNo + '" /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols);                    //--- adding new product row
    if (counter == 12) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
  counter++;
  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
   $("table.order-list").on("change", 'input[name^="80c_val"]', function (event) {   
    calculateGrandTotal();  
  });
  $("#addedRows").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove(); 
  calculateGrandTotal();
  });
   $("#addrow1").on("click", function () { 
    var counter = $('#addedRows1 tr').length - 2;
  sNo = counter+1 ;
  var newRow = $("<tr>");
    var cols = ""; 
  cols +='<td ><b><input class="order_list no-border-radius1" id="80d_col'+ sNo +'" type="text"  value=""  name="80d_col' + sNo + '" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="80d_val'+ sNo +'" type="number"   value="0" min="0"  step=".001"  name="80d_val' + sNo + '" /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols);                    //--- adding new product row
    if (counter == 12) $('#addrow1').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list1").append(newRow);
  counter++;
  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
   $("table.order-list1").on("change", 'input[name^="80d_val"]', function (event) {   
    calculateGrandTotal1();  
  }); 
  $("#addedRows1").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove(); 
  calculateGrandTotal1();  
  });
   $("#addrow2").on("click", function () { 
    var counter = $('#addedRows2 tr').length - 2;
  sNo = counter+1 ;
  var newRow = $("<tr>");
    var cols = ""; 
  cols +='<td ><b><in
  sNo = counter+1 ;
  var newRow = $("<tr>");
    var cols = ""; 
  cols +='<td ><b><input class="order_list no-border-radius1" id="80d1_col'+ sNo +'" type="text"  value=""  name="80d1_col' + sNo + '" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="80d1_val'+ sNo +'" type="number"   value="0" min="0"  step=".001"  name="80d1_val' + sNo + '" /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols);                    //--- adding new product row
    if (counter == 12) $('#addrow2').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list2").append(newRow);
  counter++;
  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
    $("table.order-list2").on("change", 'input[name^="80d1_val"]', function (event) {   
    calculateGrandTotal2();   
  }); 
  $("#addedRows2").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove(); 
    calculateGrandTotal2();  
  });
//         --------------------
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
      <?php include_once("footer.php"); ?>   
   
  </body>
</html>
<?php
}
	 ?>


