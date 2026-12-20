<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */include_once('chklogin.php');


     if ($val==1)
     {
//visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll/Applicable Exemptions Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
      /* ------------- */ include_once("sal_cal.php");  /* ---------- */
    //==============================================================//
      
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
            $atten_set=$rowtrans['atten_set'];
            
            $PF_val=$rowtrans['PF_val'];
            $pf_condition=$rowtrans['pf_condition'];
            $pf_setting=$rowtrans['pf_setting'];
            $esi_condition=$rowtrans['esi_condition'];
            $esi_setting=$rowtrans['esi_setting'];
            $education_css=$rowtrans['education_css'];
            $Punch_in=$rowtrans['Punch_in'];
            $Punch_out=$rowtrans['Punch_out'];
        }
if (isset($_POST['submit']))
         {
//     echo "<br>===================<br><pre>";
     $monthNames =$_POST['monthNames'];
     $month2 =$_POST['monthNames']; 
     $p_date =$_POST['p_date'];
     $acc_t =$_POST['acc_t'];
     $acc_n =$_POST['acc_n'];
     $acc_tt =$_POST['acc_tt'];
     $acc_nt =$_POST['acc_nt'];
     $userid =$_POST['userid'];
     $emp_snod =$_POST['check_list'];
//     print_r($emp_snod);
     
    $qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
    $rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
    $row5p = mysql_fetch_assoc($rs5p);
    $row5p_name =$row5p['name'];
         
    $qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
    $rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
    $row5t = mysql_fetch_assoc($rs5t);
    $row5t_name =$row5t['name'];
     
//     $ecode =$_POST['ecode'];
//     $job =$_POST['job'];
//     $basic =$_POST['basic'];
//     $hra =$_POST['hra'];
//     $t_all =$_POST['t_all'];
//     $e_all =$_POST['e_all'];
//     $bonus =$_POST['bonus'];
//     $vehicle =$_POST['vehicle'];
//     $emp_tCompensatory =$_POST['emp_tCompensatory'];
//     $nnpl =$_POST['nnpl'];
//     $incentive =$_POST['incentive'];
//     $pss =$_POST['pss'];
//     $arrears =$_POST['arrears'];
//     $other =$_POST['other'];
//     $pf =$_POST['pf'];
//     $esi =$_POST['esi'];
//     $tds =$_POST['tds'];
//     $npl =$_POST['npl'];
//     $nsbd =$_POST['nsbd'];
//     $total_d =$_POST['total_d'];
//     $nsc =$_POST['nsc'];
//     $pte =$_POST['pte'];
//     echo "</pre><br>===================<br>";
//     echo "<br>===================<br>";
//      print_r($_POST);
//     echo "<br>===================<br>";
//    print_r($_POST['check_list']);
//    $total_row = count($_POST['check_list']);
    $total_row = php8_count($emp_snod);
    for($ii=0;$ii<$total_row;$ii++){
//        echo "<br>===================<br>";
      $emp_sno=  $emp_snod[$ii];
//        echo $userid[$ii];
//        echo "<br>===================<br>";
//        ===============
      $qrytra="select * from employee where company='".$_SESSION['company']."' and sno='".$emp_sno."'";
                    $rstr = mysql_query($qrytra) or die (mysql_error($db));
                    $employee='';
                        $ecode='';
                    while($rowsal = mysql_fetch_assoc($rstr))
                    {
                        $e_tds_set =$rowsal['e_tds_set'];
                        $actual_rent_paid_date =$rowsal['actual_rent_paid_date'];
                        if($actual_rent_paid_date>4){
                            $tds_time = 16-$actual_rent_paid_date;
                          }else{
                             $tds_time = 4-$actual_rent_paid_date;
                        }
                        $emp_name =$rowsal['name'];
                    $cno=$rowtrans['sno'];
//                    =========HRA=============
                     $con_d_q1=0;
                   $emp_id = $rowsal['sno']; 
                    $hra = $rowsal['hra'];
                    $b_salary_12 =$rowsal['b_salary']*12;
                    $basicSalary_1 =$rowsal['b_salary'];
                     $con_d1 = $b_salary_12*$rowsal['hra']/100; 
                       $actual_rent_paid=$total_80c=$total_80d=$total_80d1=$hr_80ee=0;
                    if($e_tds_set =='Yes') {                                       
                        $qry5ddc ="select * from individual_setting where ser_type='rent' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                            $actual_rent_paid = $row_data['val_name'];
                        } 
                    $co_3=50;                                  
                    $con_d_q1 = $basicSalary_1*$hra/100;  //echo "RRR";
                    $con_d2 = $actual_rent_paid-($b_salary_12*10/100); 
                    $con_d3 = $b_salary_12*$co_3/100; 
                    $hr_val=  min(array($con_d1,$con_d2,$con_d3));
                    }else{
                      $hr_val = $con_d1; 
                    }
                    $hr_val1 =sprintf ("%.2f", $hr_val/12 );
//                    =========HRA=============
//                    -------------------Education Allowance=============
                    $edu_allow =$rowsal['b_salary']*$rowsal['ea']/100;
//                    -------------------Education Allowance=============
//                    -------------------Working Hrs =============
                    $date_c = $_REQUEST['years']."-".$_REQUEST['months']; 
                    $a_date = $_REQUEST['years']."-".$_REQUEST['months']."-".date('d');
                    $date_c2 =date("Y-m-t", strtotime($a_date));
                    $total_holiday_cnt=$working_day =0;
                    $total_hr =  get_working_hr( $rowsal['eid'],$date_c,$db);
                    $total_holi =  get_holiday( $_SESSION['company_id'],$date_c,$db);
                    $total_sun =  find_sun($_REQUEST['months'],$_REQUEST['years']);
                    $total_holiday_cnt =$total_holi+$total_sun;
                    $total_day = date("t", strtotime($a_date));
                    $total_wk_day = $total_day-$total_holiday_cnt;
            //        -------------Working HR
                    $to_time = strtotime($Punch_in);
                    $from_time = strtotime($Punch_out);
                    $work_min1 = round(abs($to_time - $from_time) / 60,2);
                    $work_hour = $work_min1 / 60;
                    $work_min = $work_min1 % 60;
                    $work_hour = (int)$work_hour;
                    $work_min = (int)$work_min;
                    $work_hour = $work_hour.'.'.$work_min;
                    $total_wk_hr =$total_wk_day*$work_hour;
                    $total_wk_min =$total_wk_day*$work_min;
                    $total_wk_min1 = $total_wk_min / 60;
                    $total_wk_min1 =(int)$total_wk_min1;
                    $month_work_hour =$total_wk_hr+$total_wk_min1;
//                    -------------------No Paid Leaves =============
                     $incentive =$arrears=$pss=$other_deduction=0;
                         $aaa33="sal_month like '%" . $date_c . "%'";
                    $qrytrans_2="select * from `salary_extra_val` where emp_sno='".$emp_id."' and $aaa33";              
                    $rstr_kk = mysql_query($qrytrans_2) or die (mysql_error($db)); 
                    while($row2 = mysql_fetch_array($rstr_kk))
                      {
                        $incentive = $row2['incentive']; 
                        $arrears = $row2['arrears']; 
                        $pss = $row2['pss']; 
                        $other_deduction = $row2['other_deduction']; 

                      }
//                    --------;-----------No Paid Leaves =============
                    $total_sal =$rowsal['b_salary']+$hr_val1+$rowsal['ta']+$eall+ $rowsal['emp_tBouns']+$rowsal['emp_tVehicle_maintenance']+$rowsal['emp_tCompensatory'];
                    $basicSalary_1 =$rowsal['b_salary'];          
                    $sal_pf=$pf_net_val=0;
                    $re_days=0; 
                    $cl = $pl = $sl = $lwp = $pal = $mal =0;
                    $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr =0;

                    $qrytran_2="select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
                    $rstran_s2 = $conn->query($qrytran_2);
                    while ($row2 = $rstran_s2->fetch_assoc()) { 
                         $cl +=$row2['cl_cr']; 
                         $pl +=$row2['pl_cr']; 
                         $sl +=$row2['sl_cr']; 
                         $lwp +=$row2['lwp_cr']; 
                         $pal +=$row2['pal_cr']; 
                         $mal +=$row2['mal_cr']; 
                        } 
                    $qrytran_1="select * from `leave_details` where emp_id ='$emp_id' and leave_months like '%$date_c%'";
                    $rstran_s1 = $conn->query($qrytran_1);
                    while ($row1 = $rstran_s1->fetch_assoc()) { 
                         $cl_dr +=$row1['cl_dr']; 
                         $pl_dr +=$row1['pl_dr']; 
                         $sl_dr +=$row1['sl_dr']; 
                         $lwp_dr +=$row1['lwp_dr']; 
                         $pal_dr +=$row1['pal_dr']; 
                         $mal_dr +=$row1['mal_dr']; 
                        } 
                        $total_leave_hr = $cl_dr+$pl_dr+$sl_dr+$lwp_dr+$pal_dr+$mal_dr;
                        $cl_p =$cl-$cl_dr;
                        $pl_p=$pl-$pl_dr;
                        $sl_p= $sl-$sl_dr;
                        $lwp_p= $lwp-$lwp_dr;
                        $pal_p= $pal-$pal_dr;
                         $mal_p=  $mal-$mal_dr ; 
                        $total_lv=0;
                        if($cl_p<0){ $total_lv+=$cl_p;  }
                        if($pl_p<0){ $total_lv+=$pl_p;  }
                        if($sl_p<0){ $total_lv+=$sl_p;  }
                        if($lwp_p<0){ $total_lv+=$lwp_p;  }
                        if($pal_p<0){ $total_lv+=$pal_p;  }
                        if($mal_p<0){ $total_lv+=$mal_p;  } 
                       $working_hr_diff = $month_work_hour-$total_hr-$total_leave_hr*$work_hour;
                        $wk_diff_day = $working_hr_diff*60/$work_min1;
                        if($atten_set =='No'){
                             $wk_diff_day=0;
                        }
                        if($wk_diff_day<0){
                            $wk_diff_day=0;
                        }
                        $tot_val=0;
//                        echo "<pre>  $tot_val //===//  $total_lv //+  // $wk_diff_day</pre>";
                        $tot_val =-1*$total_lv+$wk_diff_day;
//                    -------------------No Paid Leaves =============
//                    -------------------PF Value =============
                    $e_pf_setting =$rowsal['e_pf_setting'];
                    if($e_pf_setting == 'Yes') {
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
                    }
//                    -------------------PF Value =============
//                    -------------------ESI Value =============
                     $e_esi_setting =$rowsal['e_esi_setting'];
                    $esi_net_val=0;
                    if($e_esi_setting == 'Yes')  {
                        if($esi_setting == 'Yes') {
                             $esi_max_d = $esi;
                            if($esi_condition=='condition2'){
                                  $total_sal1 =$basicSalary_1; 
                                 $esi_net_val = $total_sal1*$esi_per/100;
                             }else{
                                 $total_sal1 =$basicSalary_1;
                                 if($total_sal>$esi_max_d){
                                     $total_sal1 = 0;
                                 }
                                 $esi_net_val = $total_sal1*$esi_per/100;
                             }
                              $esi_net_val = sprintf ("%.2f", $esi_net_val );
                         }
                    }
//                    -------------------ESI Value =============
//                    -------------------TDS Value =============
                    $tds_net_val=$net_tds_net=0; 
                    if($e_tds_set =='Yes') {                                              
                        $qry5ddc ="select * from individual_setting where ser_type='80c' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                             $total_80c+=$row_data['val_name'];
                        }
                        $qry5ddc ="select * from individual_setting where ser_type='80d' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                             $total_80d+=$row_data['val_name'];
                        }
                        $qry5ddc ="select * from individual_setting where ser_type='80d1' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                            $total_80d1+=$row_data['val_name'];  
                            } 
                        $qry5ddc ="select sum(val_name) as tol_val_d2 from individual_setting where ser_type='80ee' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                            $total_80ee=$row_data['tol_val_d2'];
                        }

                        if($tds_set == 'Yes') {
                            if($rowsal['total_sal']>0){   
                                $tBouns =sprintf ("%.2f", $rowsal['emp_tBouns']);
                                $tVehicle_maintenance =sprintf ("%.2f", $rowsal['emp_tVehicle_maintenance']);
                                $tCompensatory =sprintf ("%.2f", $rowsal['emp_tCompensatory']);
                                $hra =$rowsal['hra'];//$_POST['empname'];
                                $ta =$rowsal['ta'];
                                $ea =$basicSalary_1*$rowsal['ea']/100;
                                $ea =sprintf ("%.2f", $ea);
                                $total_sal =$basicSalary_1+$con_d_q1+$tBouns+$tVehicle_maintenance+$tCompensatory+$ea+$ta;
                                $total_gross =  $total_sal*12;  
                                $hr_80c=  min(array($total_80c,$max_c));    
                                $hr_80d=  min(array($total_80d,$max_d));    
                                $hr_80d1=  min(array($total_80d1,$max_d1)); 
                                $hr_80ee=  min(array($total_80ee,$max_ee));   
                                $to_val_e= $hr_80c+$hr_80d+$hr_80d1+$hr_80ee+$hr_val+$annual_de;
                                $total_g_Va = $total_gross-$to_val_e;                                           
                          }
                      }
                       if($e_tds_set == 'Yes') {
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
                                      }
                                  }
                              }
                          $education_css_val =$tds_net_val*$education_css/100;                                       
                          }
                      $net_tds_net = $tds_net_val+$education_css_val;
                     $net_tds_net = $net_tds_net/$tds_time;
                      $net_tds_net = sprintf ("%.2f", $net_tds_net );
                    }
//                    -------------------TDS Value =============
//                       -------------------Net Salary Before Deductions =============
                    $nsbd = $rowsal['b_salary']+$rowsal['emp_tCompensatory'] + $hr_val1 + $edu_allow + $rowsal['ta'] + $incentive+$rowsal['emp_tBouns'] + $pss + $rowsal['emp_tVehicle_maintenance'] + $arrears;
//                    -------------------Net Salary Before Deductions =============
//                    -------------------No Paid Leaves Deduction ============= 
//                     $npl = $tot_val - ($nsbd-$total_d)/$mon_days;
                    //echo "<pre> $tot_val = $nsbd  == $new_ded === $mon_days";
                   // echo "</pre>";
                    $new_ded =$pf_net_val+$esi_net_val+$net_tds_net+$other_deduction;
                     $npl = $tot_val*($nsbd)/$mon_days; 
//                     $npl = $tot_val*($nsbd- $new_ded)/$mon_days; 
//                    -------------------nsc ============= 
//                      -------------------Net Salary Before Deductions =============
                    $total_d = $npl + $new_ded ; //$pf_net_val+$esi_net_val+$net_tds_net+0;
//                    -------------------Net Salary Before Deductions =============

                    $nsc =$nsbd - $total_d;
//                
//        echo"<tr>";
        $ecode=$rowsal['eid'];
        $job=$rowsal['p_type'];
        $basic=$rowsal['b_salary'];
        $hra=$hr_val1;
        $t_all=$rowsal['ta'];
        $e_all=$edu_allow;
        $bonus=$rowsal['emp_tBouns'];
        $vehicle=$rowsal['emp_tVehicle_maintenance'];
        $emp_tCompensatory=$rowsal['emp_tCompensatory'];
   
            
           $nnpl=$tot_val; 
           $incentive=$incentive ;
           $pss=$pss ;
           $arrears=$arrears ;
           $other=$other_deduction ;
           $pf=$pf_net_val ;
           $esi=$esi_net_val ;
           $tds=$net_tds_net ;
           $npl=$npl ;
           $nsbd=$nsbd ;
           $total_d=$total_d ;
           $nsc=$nsc  ;
           $pte=$new_ded  ; 
        
            }
//        ===============
        $p_date =date('Y-m-d',strtotime($p_date));
        $query1="insert into salary (sal_gen,name,emp_tCompensatory,code,job_type,bank,date,month,basic,hra,ea,ta,incentive,bonus,pss,vm,arrears,nsbd,nnpl,npl,pf,tds,esi,other,total_d,nsc,remark,company) 
	values ('bulk','".$emp_name."','".$emp_tCompensatory."','".$ecode."','".$job."' ,'' ,'".$p_date."','".$month2."','".$basic."','".$hra."' ,'".$e_all."','".$t_all."','".$incentive."',
		'".$bonus."' ,'".$pss."','".$vehicle."','".$arrears."', '".$nsbd."' ,'".$nnpl."','".$npl."','".$pf."','".$tds."' ,'".$esi."','".$other."','".$total_d."','".$nsc."','".$remark."','".$_SESSION['company']."')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//          echo "</pre>";
        $qrytrans3p="select max(sno) as sid from salary where company='".$_SESSION['company']."'";
        $result3p=  mysql_query($qrytrans3p);	
        while($row3p = mysql_fetch_array($result3p))
        {
        $sid = $row3p['sid'];
        }
        
//        ----------------
        
      	

        $myqry = "INSERT INTO profit_loss(sal_gen,salary_id,amount,date,acc_type,acc_name,company) "
                . "VALUES('bulk','".$sid."','".mysql_real_escape_string($nsc+$pte)."','".date('Y-m-d',strtotime($_POST['p_date']))."','".mysql_real_escape_string($row5p_name)."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
        $result = mysql_query($myqry);
        

        $myqry2 = "INSERT INTO profit_loss(sal_gen,salary_id,amount,date,acc_type,acc_name,company) "
                    . "VALUES('bulk','".$sid."','".mysql_real_escape_string($pte)."','".date('Y-m-d',strtotime($_POST['p_date']))."','".mysql_real_escape_string($row5t_name)."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
            $result2 = mysql_query($myqry2);
//        ----------------
    }
//    print_r($_POST);
    
//    ==========================
    if($rstrans)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Bulk Payroll/Salary Prepared', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


        print'<script>alert ("This Salary prepared successfully");</script>'; 
        print'<script>window.location="salary.php?p=1";</script>';

    }
    else
    {
        print'<script>
            alert ("Please try again");
    </script>';  
        print'<script>window.location="salary.php?p=1";</script>';
    }
//    ==========================
}

     }
?>
