<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

/*********************************
 * BEGIN Company wise leadId
 *********************************/
 
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
	  function pf_employee_amount($sal_id, $date, $db){

        // == Public Setting -- 
        $qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){    
            //PF Setting
            $pf_setting=$rowtrans['pf_setting'];
            $PF_val=$rowtrans['PF_val'];
            $pf_amount_limit = $rowtrans['pf_amount_limit'];
            $esi_amount_limit = $rowtrans['esi_amount_limit'];
            $pf_per = $rowtrans['pf_per'];
            $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
            $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
            $emplr_pf_per = $rowtrans['emplr_pf_per'];
            // ESI Setting
            $esi_setting = $rowtrans['esi_setting'];
            $esi = $rowtrans['esi'];
            $esi_per = $rowtrans['esi_per'];
            $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
            $emplr_esi_per = $rowtrans['emplr_esi_per'];

            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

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

    
        $qrytrans="select pf_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $pf_emp_cal = $rowtrans['pf_emp_cal'];
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
        $pf_emp_cal = explode(",", $pf_emp_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){

            if($edu_all_type == '0'){
                $eAllowance = $rowtrans['basic']*$rowtrans['ea']/100;
            } else {
                $eAllowance = $rowtrans['ea'];
            }
    
            if($hra_type == '0'){
                $hra = $rowtrans['basic']*$rowtrans['hra']/100; 
            } else {
                $hra = $rowtrans['hra']; 
            }


            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $hra;
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $eAllowance;
                }
                if($gCal == '5'){
                    $gross_salary += $rowtrans['emp_tBouns'];
                }
                if($gCal == '6'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
                }
                if($gCal == '7'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
                }
                if($gCal == '8'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
                }
                if($gCal == '9'){
                    $gross_salary += $rowtrans['emp_tCompensatory'];
                }
                if($gCal == '10'){
                    $gross_salary += $rowtrans['incentive'];
                }
                if($gCal == '11'){
                    $gross_salary += $rowtrans['pss'];
                }
                if($gCal == '12'){
                    $gross_salary += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                    $gross_salary += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                    $gross_salary -= $rowtrans['other'];
                }
                if($gCal == '15'){
                    $gross_salary -= $rowtrans['tds'];
                }
            }
            

            //PF Employee --
            if(!empty($pf_emp_cal)){
                $pf_empVal = "0";
                foreach($pf_emp_cal as $gCal){
                    if($gCal == '1'){
                        $pf_empVal += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $pf_empVal += $hra;
                    }
                    if($gCal == '3'){
                        $pf_empVal += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $pf_empVal += $eAllowance;
                    }
                    if($gCal == '5'){
                        $pf_empVal += $rowtrans['emp_tBouns'];
                    }
                    if($gCal == '6'){
                        $pf_empVal += $rowtrans['emp_tVehicle_maintenance1'];
                    }
                    if($gCal == '7'){
                        $pf_empVal += $rowtrans['emp_tVehicle_maintenance2'];
                    }
                    if($gCal == '8'){
                        $pf_empVal += $rowtrans['emp_tVehicle_maintenance'];
                    }
                    if($gCal == '9'){
                        $pf_empVal += $rowtrans['emp_tCompensatory'];
                    }
                    if($gCal == '10'){
                        $pf_empVal += $rowtrans['incentive'];
                    }
                    if($gCal == '11'){
                        $pf_empVal += $rowtrans['pss'];
                    }
                    if($gCal == '12'){
                        $pf_empVal += $rowtrans['arrears'];
                    }
                    if($gCal == '13'){
                        $pf_empVal += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '14'){
                        $pf_empVal -= $rowtrans['other'];
                    }
                    if($gCal == '15'){
                        $pf_empVal -= $rowtrans['tds'];
                    }
                }
                $tot_pf_employee = ($gross_salary - $pf_empVal);
            } else {
                $tot_pf_employee = $gross_salary;
            }
            if($tot_pf_employee > $PF_val){
                $pf_employee = $pf_amount_limit;
            } else {
                $pf_employee = ($tot_pf_employee*$pf_per)/100;
            }
            if($pf_setting == "Yes"){
                $pf_employee = $pf_employee;
            } else {
                $pf_employee = "0";
            }

        }
        return $pf_employee;
      }


      function esi_employee_amount($sal_id, $date, $db){

        // == Public Setting -- 
        $qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){    
            //PF Setting
            $pf_setting=$rowtrans['pf_setting'];
            $PF_val=$rowtrans['PF_val'];
            $pf_amount_limit = $rowtrans['pf_amount_limit'];
            $esi_amount_limit = $rowtrans['esi_amount_limit'];
            $pf_per = $rowtrans['pf_per'];
            $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
            $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
            $emplr_pf_per = $rowtrans['emplr_pf_per'];
            // ESI Setting
            $esi_setting = $rowtrans['esi_setting'];
            $esi = $rowtrans['esi'];
            $esi_per = $rowtrans['esi_per'];
            $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
            $emplr_esi_per = $rowtrans['emplr_esi_per'];

            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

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

    
        $qrytrans="select esi_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $esi_emp_cal = $rowtrans['esi_emp_cal'];
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
        $esi_emp_cal = explode(",", $esi_emp_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){

            if($edu_all_type == '0'){
                $eAllowance = $rowtrans['basic']*$rowtrans['ea']/100;
            } else {
                $eAllowance = $rowtrans['ea'];
            }
    
            if($hra_type == '0'){
                $hra = $rowtrans['basic']*$rowtrans['hra']/100; 
            } else {
                $hra = $rowtrans['hra']; 
            }


            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $hra;
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $eAllowance;
                }
                if($gCal == '5'){
                    $gross_salary += $rowtrans['emp_tBouns'];
                }
                if($gCal == '6'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
                }
                if($gCal == '7'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
                }
                if($gCal == '8'){
                    $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
                }
                if($gCal == '9'){
                    $gross_salary += $rowtrans['emp_tCompensatory'];
                }
                if($gCal == '10'){
                    $gross_salary += $rowtrans['incentive'];
                }
                if($gCal == '11'){
                    $gross_salary += $rowtrans['pss'];
                }
                if($gCal == '12'){
                    $gross_salary += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                    $gross_salary += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                    $gross_salary -= $rowtrans['other'];
                }
                if($gCal == '15'){
                    $gross_salary -= $rowtrans['tds'];
                }
            }
            

            //ESI Employee
            if(!empty($esi_emp_cal)){
                $esi_empVal = "0";
                foreach($esi_emp_cal as $gCal){
                if($gCal == '1'){
                    $esi_empVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $esi_empVal += $hra;
                }
                if($gCal == '3'){
                    $esi_empVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $esi_empVal += $eAllowance;
                }
                if($gCal == '5'){
                    $esi_empVal += $rowtrans['emp_tBouns'];
                }
                if($gCal == '6'){
                    $esi_empVal += $rowtrans['emp_tVehicle_maintenance1'];
                }
                if($gCal == '7'){
                    $esi_empVal += $rowtrans['emp_tVehicle_maintenance2'];
                }
                if($gCal == '8'){
                    $esi_empVal += $rowtrans['emp_tVehicle_maintenance'];
                }
                if($gCal == '9'){
                    $esi_empVal += $rowtrans['emp_tCompensatory'];
                }
                if($gCal == '10'){
                    $esi_empVal += $rowtrans['incentive'];
                }
                if($gCal == '11'){
                    $esi_empVal += $rowtrans['pss'];
                }
                if($gCal == '12'){
                    $esi_empVal += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                    $esi_empVal += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                    $esi_empVal -= $rowtrans['other'];
                }
                if($gCal == '15'){
                    $esi_empVal -= $rowtrans['tds'];
                }
                }
                $tot_esi_employee = ($gross_salary - $esi_empVal);
            } else {
                $tot_esi_employee = $gross_salary;
            }
            if($tot_esi_employee > $esi){
                $esi_employee = $esi_amount_limit;
            } else {
                $esi_employee = ($tot_esi_employee*$esi_per)/100;
            }
            if($esi_setting == "Yes"){
                $esi_employee = $esi_employee;
            } else {
                $esi_employee = "0";
            }

        }
        return $esi_employee;
      }
 

	 ?>
<!--<div id="popupclose">-->
<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Prepared Salaries <?php echo $aaa = $_REQUEST['id']; ?> </h4>
                    </div>
                    <div class="modal-body">
                        <div class="table-scrollable">
                             <table border="1" class="table table-hover">
                     
                     
                            <tbody>
                                <?php
                        
                        $qrytrans="select * from salary where sno =$aaa";
                        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

                      
                        $o=0;
                              while ($rowtrans = mysql_fetch_array($rstrans))
                        {
                            $qry_exp="select sno from employee where name='".$rowtrans['name']."' and company='".$_SESSION['company']."'";
                                $rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
                                $row_exp=mysql_fetch_array($rs_exp);

                            echo"<tr>"; 
//
                                echo"<td>Edu. Allw.</td><td>".$rowtrans['ea']."</td><td>Transp.Allw.</td><td>".$rowtrans['ta']."</td></tr><tr>";
//
                                echo "<td>Incent.</td><td>".$rowtrans['incentive']."</td><td>Bonus</td><td>".$rowtrans['bonus']."</td></tr><tr>";
                                echo "<td>PSS</td><td>".$rowtrans['pss']."</td>"; ?>
                                <td>PF Deduct</td>
                                <td>
                                    <?php echo pf_employee_amount($rowtrans['sno'], $rowtrans['date'], $db); ?>
                                </td>
                                </tr>
                                <tr>
                                    <td>ESI</td>
                                    <td>
                                        <?php echo esi_employee_amount($rowtrans['sno'], $rowtrans['date'], $db); ?>
                                    </td>
                                        
                                <?php echo "<td>TDS/Tax Deduct.</td><td>".$rowtrans['tds']."</td></tr><tr><td>Other Deduct.</td><td>".$rowtrans['other']."</td>";
                                echo"<td>NPL Deduct.</td><td>".$rowtrans['npl']."</td></tr>"
                                . "<tr><td>Remark</td><td colspan='3'>".mb_substr($rowtrans['remark'],0,30)."</td>"; 
                                echo"</tr>";

                            
                        }
                        ?>
                            </tbody>
				    
                    </table>
                        </div>
                
				  

 

	</div>
<!--</div>-->
<!--<script>
  function cross()
    {
        var fewSeconds = 1;
        document.getElementById("popupclose").style.display = "none"; 
        setTimeout(function(){
          document.getElementById("popupclose").style.display = ""; 
       }, fewSeconds*10);
       
    }
</script>-->
<?php
}

	 ?>