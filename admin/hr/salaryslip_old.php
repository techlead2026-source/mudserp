
<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
     if ($val==1)
     {
      function total_weekly_off($month,$year,$day){
        $sundays=0;
        $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
        for($i=1;$i<=$total_days;$i++)
        if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
        $sundays++;
        return $sundays;
      }

      function total_weekly_off1($month,$year,$day,$join_date){
        $sundays=0;
        $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
        for($i=1;$i<=$total_days;$i++){
          if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day){
            if($i <= $join_date){
              $sundays++;
            }
          }
        }
        return $sundays;
      }

      function total_weekly_off2($month,$year,$day){
        $sundays="";
        $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
        for($i=1;$i<=$total_days;$i++)
        if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day){
          $sundays .= $year.'-'.$month.'-'.$i;
          $sundays .= ",";
        }

        return $sundays;
        
      }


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
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids, b.join_date from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){
            
            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $rowtrans['ea'];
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
                        $pf_empVal += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $pf_empVal += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $pf_empVal += $rowtrans['ea'];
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

            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $rowtrans['ea'];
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
                    $esi_empVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $esi_empVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $esi_empVal += $rowtrans['ea'];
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

      function pf_employer_amount($sal_id, $date, $gross_salary, $db){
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

        
        $qrytrans="select pf_empyr_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $pf_empyr_cal = $rowtrans['pf_empyr_cal'];
        }
        $pf_empyr_cal = explode(",", $pf_empyr_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){
        //PF Employer --
          if(!empty($pf_empyr_cal)){
            $pf_emplrVal = "0";
            foreach($pf_empyr_cal as $gCal){
                if($gCal == '1'){
                  $pf_emplrVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                  $pf_emplrVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                  $pf_emplrVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                  $pf_emplrVal += $rowtrans['ea'];
                }
                if($gCal == '5'){
                  $pf_emplrVal += $rowtrans['emp_tBouns'];
                }
                if($gCal == '6'){
                  $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance1'];
                }
                if($gCal == '7'){
                  $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance2'];
                }
                if($gCal == '8'){
                  $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance'];
                }
                if($gCal == '9'){
                  $pf_emplrVal += $rowtrans['emp_tCompensatory'];
                }
                if($gCal == '10'){
                  $pf_emplrVal += $rowtrans['incentive'];
                }
                if($gCal == '11'){
                  $pf_emplrVal += $rowtrans['pss'];
                }
                if($gCal == '12'){
                  $pf_emplrVal += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                  $pf_emplrVal += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                  $pf_emplrVal -= $rowtrans['other'];
                }
                if($gCal == '15'){
                  $pf_emplrVal -= $rowtrans['tds'];
                }
            }
            $tot_pf_employer = ($gross_salary - $pf_emplrVal);
          } else {
            $tot_pf_employer = $gross_salary;
          }
          
          if($tot_pf_employer > $grs_lmt_emplr_pf){
            $pf_employer = $emplr_pf_limit;
          } else {
            $pf_employer = ($tot_pf_employer*$emplr_pf_per)/100;
          }
          if($pf_setting == "Yes"){
            $pf_employer = $pf_employer;
          } else {
            $pf_employer = "0";
          }
        }
        return $pf_employer;
      }

      function esi_employer_amount($sal_id, $date, $gross_salary, $db){
        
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

        
        $qrytrans="select esi_empyr_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $esi_empyr_cal = $rowtrans['esi_empyr_cal'];
        }
        $esi_empyr_cal = explode(",", $esi_empyr_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){

          //ESI Employee
          if(!empty($esi_empyr_cal)){
            $esi_emplrVal = "0";
            foreach($esi_empyr_cal as $gCal){
                if($gCal == '1'){
                  $esi_emplrVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                  $esi_emplrVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                  $esi_emplrVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                  $esi_emplrVal += $rowtrans['ea'];
                }
                if($gCal == '5'){
                  $esi_emplrVal += $rowtrans['emp_tBouns'];
                }
                if($gCal == '6'){
                  $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance1'];
                }
                if($gCal == '7'){
                  $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance2'];
                }
                if($gCal == '8'){
                  $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance'];
                }
                if($gCal == '9'){
                  $esi_emplrVal += $rowtrans['emp_tCompensatory'];
                }
                if($gCal == '10'){
                  $esi_emplrVal += $rowtrans['incentive'];
                }
                if($gCal == '11'){
                  $esi_emplrVal += $rowtrans['pss'];
                }
                if($gCal == '12'){
                  $esi_emplrVal += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                  $esi_emplrVal += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                  $esi_emplrVal -= $rowtrans['other'];
                }
                if($gCal == '15'){
                  $esi_emplrVal -= $rowtrans['tds'];
                }
            }
            $tot_esi_employer = ($gross_salary - $esi_emplrVal);
          } else {
            $tot_esi_employer = $gross_salary;
          }
          if($tot_esi_employer > $grs_lmt_emplr_esi){
            $esi_employer = $emplr_esi_limit;
          } else {
            $esi_employer = ($tot_esi_employer*$emplr_esi_per)/100;
          }
          if($esi_setting == "Yes"){
            $esi_employer = $esi_employer;
          } else {
            $esi_employer = "0";
          }
        }
        return $esi_employer;
      }

      function gross_amount($sal_id, $date, $db){


        $qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){

            
            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $rowtrans['ea'];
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
        }
        return $gross_salary;
      }


      function net_payable($sal_id, $date, $gross_salary, $pf_employee, $esi_employee, $db){

        // == Public Setting -- 
        $emp_welf_amt = "";
        $emplr_welf_amt = "";
        $qrytrans="select emp_welf_amt, emplr_welf_amt from public_settings where company='".$_SESSION['company']."'";  //	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){    
            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

        $qrytrans="select net_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){ 
            $net_sal_cal=$rowtrans['net_sal_cal'];
        }
        $net_sal_cal = explode(",",$net_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1=  mysql_query($qrytrans);
        while ($rowtrans = mysql_fetch_array($result1)){

            if(!empty($net_sal_cal)){
                $net_salVal = "0";
                foreach($net_sal_cal as $gCal){
                   if($gCal == '1'){
                      $net_salVal += $pf_employee;
                   }
                   if($gCal == '2'){
                      $net_salVal += $esi_employee;
                   }
                   if($gCal == '3'){
                      $net_salVal += $emp_welf_amt;
                   }
                   if($gCal == '4'){
                      $net_salVal += $emplr_welf_amt;
                   }
                }
                $net_salary = ($gross_salary - $net_salVal);
            } else {
                $net_salary = $gross_salary;
            }
        }
        return $net_salary;
      }

$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 

$qrytra="select * from salary where sno='".$_REQUEST['sno']."' and company='".$_SESSION['company']."'";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  $rst = mysql_fetch_array($rstr);
$name = $rst['name'];

$qrytra1="select * from employee where name='".$name."' and company='".$_SESSION['company']."'";
$rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
$rst1 = mysql_fetch_array($rstr1);
$employee_join_date = $rst1['join_date'];

$fixed_salary = 0;
$inc_extra = 0;
$inc_late = 0;
$qry4ddc ="select * from employee_sal_setting where company_id='".$_SESSION['company_id']."' and emp_id ='".$rst1['sno']."' ";	
$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
while ($row_data = mysql_fetch_array($rs4ddc)) {
    $fixed_salary = $row_data['fixed_salary'];
    $inc_extra = $row_data['inc_extra'];
    $inc_late = $row_data['inc_late'];
}

$include_pf = "";
$include_esi = "";
$pan_number = "";
$esi_number = "";
$pf_number = "";
$qry4ddc ="select * from employee_pf_esi_pan where company_id='".$_SESSION['company_id']."' and emp_id ='".$rst1['sno']."' ";	
$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
while ($row_data = mysql_fetch_array($rs4ddc)) {
    $include_pf = $row_data['include_pf'];
    $include_esi = $row_data['include_esi'];
    $pan_number = $row_data['pan_number'];
    $esi_number = $row_data['esi_number'];
    $pf_number = $row_data['pf_number'];
}


?>
<!DOCTYPE html>
<html>
  <head>
    <title>Salary Slip - <?=$name;?></title>
  <?php include_once('head.php'); ?>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  </head>
  <body style="margin-left:45px;font-family: LatoRegular;">
    <div style="width:896px; margin:auto; border:0px solid #f5f5f5; padding: 0px;font-family: LatoRegular;border: 2px solid;
background: #ececec08; border-bottom: none;">
      <div>
        <table style="width:893px;position: absolute;
top: 24px;font-family: LatoRegular;">
          <tbody></tbody>
        </table>
      </div>
      <!--<hr style="margin:1px 0px;border-top: 1px solid #615858;">-->
      <div>
        <h4 style="text-align:center;font-family: LatoRegular;">
          <b> M/S <?php echo $_SESSION['company']; ?></b>
        </h4>
      </div>
      <h4 style="text-align:center;font-family: LatoRegular;">
        <b> Pay Slip for the month of <?php echo $rst['month']; ?></b>
      </h4>

      <?php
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
   // Attendance Setting
   $weekly_off = $rowtrans['weekly_off'];
   $atten_set=$rowtrans['atten_set'];
   $basic_in_time = $rowtrans['Punch_in'];
	$basic_out_time = $rowtrans['Punch_out'];
   $basic_late_inc = $rowtrans['Punch_limit'];
   $late_early_count = $rowtrans['late_early_count'];
   $late_early_amt = $rowtrans['late_early_amt'];
   $late_early_amt1 = $rowtrans['late_early_amt1'];
   $overtime_appl = $rowtrans['overtime_appl'];

   $emp_welf_amt = $rowtrans['emp_welf_amt'];
   $emplr_welf_amt = $rowtrans['emplr_welf_amt'];

   // Leave Holidays ---
   $cl_comp=$rowtrans['cl'];
   $pl_comp=$rowtrans['pl'];
   $sl_comp=$rowtrans['sl'];
   $lwp_comp=$rowtrans['lwp'];
   $pal_comp=$rowtrans['pal'];
   $mal_comp=$rowtrans['mal'];
   
   $cl1_comp=$rowtrans['cl1'];
   $pl1_comp=$rowtrans['pl1'];
   $sl1_comp=$rowtrans['sl1'];
   $lwp1_comp=$rowtrans['lwp1'];
   $pal1_comp=$rowtrans['pal1'];
   $mal1_comp=$rowtrans['mal1'];
   
   $cl2_comp=$rowtrans['cl2'];
   $pl2_comp=$rowtrans['pl2'];
   $sl2_comp=$rowtrans['sl2'];
   $lwp2_comp=$rowtrans['lwp2'];
   $pal2_comp=$rowtrans['pal2'];
   $mal2_comp=$rowtrans['mal2'];

}

$to_time1 = strtotime($basic_in_time);
$from_time1 = strtotime($basic_out_time);
$per_day_working = round(abs($to_time1 - $from_time1) / 60,2);

// For Exta Income
$dayStartBefore1 = strtotime("-$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime1 = date('H:i:s', $dayStartBefore1);
$dayEndBefore1 = strtotime("+$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime1 = date('H:i:s', $dayEndBefore1);

// For Late Deduct
$dayStartBefore = strtotime("+$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime = date('H:i:s', $dayStartBefore);
$dayEndBefore = strtotime("-$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime = date('H:i:s', $dayEndBefore);


$month = date('m', strtotime($rst['date']));
$year = date('Y', strtotime($rst['date']));
$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
// Attendance
$attendance = "0";
$paid_days = "0";
$comp_att="select COUNT(id) as workingDayss from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $attendance = $rowEmpAtt['workingDayss'];
}
// Paid Leave ---
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
$comp_att="select cl_dr, pl_dr, sl_dr, lwp_dr, pal_dr, mal_dr FROM `leave_details` where emp_id = '".$rst1['sno']."' AND lwp_cr != '1' AND company_id='".$_SESSION['company_id']."' and (`leave_months` >= '".$firstDayPrevMonth."' AND `leave_months` <= '".$lastDayPrevMonth."') ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $cl_dr +=$row2['cl_dr']; 
   $pl_dr +=$row2['pl_dr']; 
   $sl_dr +=$row2['sl_dr']; 
   $lwp_dr +=$row2['lwp_dr']; 
   $pal_dr +=$row2['pal_dr']; 
   $mal_dr +=$row2['mal_dr'];
}
if($rst1['p_type'] == 'Contract'){
   if($cl1_comp < $cl_dr){
      $cl_avl = $cl1_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl1_comp < $pl_dr){
      $pl_avl = $pl1_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl1_comp < $sl_dr){
      $sl_avl = $sl1_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp1_comp < $lwp_dr){
      $lwp_avl = $lwp1_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal1_comp < $pal_dr){
      $pal_avl = $pal1_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal1_comp < $mal_dr){
      $mal_avl = $mal1_comp;
   } else {
      $mal_avl = $mal_dr;
   }
} else if($rst1['p_type'] == 'Trainee'){
   if($cl2_comp < $cl_dr){
      $cl_avl = $cl2_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl2_comp < $pl_dr){
      $pl_avl = $pl2_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl2_comp < $sl_dr){
      $sl_avl = $sl2_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp2_comp < $lwp_dr){
      $lwp_avl = $lwp2_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal2_comp < $pal_dr){
      $pal_avl = $pal2_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal2_comp < $mal_dr){
      $mal_avl = $mal2_comp;
   } else {
      $mal_avl = $mal_dr;
   }
} else {
   if($cl_comp < $cl_dr){
      $cl_avl = $cl_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl_comp < $pl_dr){
      $pl_avl = $pl_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl_comp < $sl_dr){
      $sl_avl = $sl_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp_comp < $lwp_dr){
      $lwp_avl = $lwp_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal_comp < $pal_dr){
      $pal_avl = $pal_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal_comp < $mal_dr){
      $mal_avl = $mal_comp;
   } else {
      $mal_avl = $mal_dr;
   }
}
$total_paid_leave_in_month = ($cl_avl + $pl_avl + $sl_avl + $lwp_avl + $pal_avl + $mal_avl);
// Paid Days

//Company Holidays --
$no_of_days_leave = 0;
$comp_leave="select id, s_date, e_date from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
$ResCompLeave1 = $conn->query($comp_leave);
while ($rowLeave = $ResCompLeave1->fetch_assoc()){
    $startdate=strtotime($rowLeave['s_date']);
    $enddate=strtotime($rowLeave['e_date']);
    $no_of_days_leave +=($enddate-$startdate)/(60*60*24)+1;
}
$tot_comp_leave = $no_of_days_leave;

// Company Holiday on Weekly Off
$weekly_off1 = explode(",",$weekly_off);
foreach($weekly_off1 as $day){
  $weeklyOff_date .= total_weekly_off2($month,$year,$day);
}
$weeklyOff_date = trim($weeklyOff_date, ",");
$weeklyOff_date = explode(",", $weeklyOff_date);
foreach($weeklyOff_date as $dateW){
  $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$dateW."' AND e_date <= '".$dateW."'";
  $ResC =  mysql_query($sqlWCount);
  $totWCL += mysql_num_rows($ResC);
}
$tot_comp_leave = ($tot_comp_leave - $totWCL);
// Company Holiday on Sat Sunday 1,3,2,4
$month_name =  date('M',strtotime("$year-$month-01"));
$second_sat = date('Y-m-d', strtotime("$month_name $year second saturday"));
$fourth_sat = date('Y-m-d', strtotime("$month_name $year fourth saturday"));                                  
$first_sat = date('Y-m-d', strtotime("$month_name $year first saturday"));
$third_sat = date('Y-m-d', strtotime("$month_name $year third saturday"));

$weekly_off4 = explode(",",$weekly_off);
foreach($weekly_off4 as $day){
   if($day == '8'){
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$second_sat."' AND e_date <= '".$second_sat."'";
      $ResC =  mysql_query($sqlWCount);
      $totWCLS += mysql_num_rows($ResC);
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$fourth_sat."' AND e_date <= '".$fourth_sat."'";
      $ResC =  mysql_query($sqlWCount);
      $totWCLS += mysql_num_rows($ResC);
   }
   if($day == '9'){
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$first_sat."' AND e_date <= '".$first_sat."'";
      $ResC =  mysql_query($sqlWCount);
      $totWCLS += mysql_num_rows($ResC);
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$third_sat."' AND e_date <= '".$third_sat."'";
      $ResC =  mysql_query($sqlWCount);
      $totWCLS += mysql_num_rows($ResC);
   }
   $tot_comp_leave = ($tot_comp_leave - $totWCLS);
}
// Company Holidays on WeekOff #END-------

// Weekly Off
$weekly_off2 = explode(",",$weekly_off);
$num_sundays="0";
foreach($weekly_off2 as $day){
   $num_sundays += total_weekly_off($month,$year,$day);
}

$employee_join_day = date('d', strtotime($employee_join_date));
$employee_join_month = date('m', strtotime($employee_join_date));
if($month == $employee_join_month){
  $num_sundays1="0";
  $weekly_off3 = explode(",",$weekly_off);
  foreach($weekly_off3 as $day){
    $num_sundays1 += total_weekly_off1($month,$year,$day,$employee_join_day);
  }
  $num_sundays = ($num_sundays - $num_sundays1);
}

$month_name =  date('M',strtotime("$year-$month-01"));
$second_sat = date('d', strtotime("$month_name $year second saturday"));
$fourth_sat = date('d', strtotime("$month_name $year fourth saturday"));                                  
$first_sat = date('d', strtotime("$month_name $year first saturday"));
$third_sat = date('d', strtotime("$month_name $year third saturday"));
$sat_off = 0;
$weekly_off4 = explode(",",$weekly_off);
foreach($weekly_off4 as $day){
   if($day == '8'){
      $num_sundays += 2;
      if($employee_join_day >= $second_sat){
          $sat_off += 1;
      }
      if($employee_join_day >= $fourth_sat){
        $sat_off += 1;
      }
   }
   if($day == '9'){
      $num_sundays += 2;
      if($employee_join_day >= $first_sat){
        $sat_off += 1;
      }
      if($employee_join_day >= $third_sat){
        $sat_off += 1;
      }
   }
}

$num_sundays = ($num_sundays - $sat_off);

// Half Day Calculation --
$lateCount="0";
$comp_att="select COUNT(id) as ids from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND Punch_in > '".$dayStartTime."' ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $lateCount = $rowEmpAtt['ids'];
}
if($lateCount > 0){
   $lateDays123 = floor($lateCount/$late_early_count);
} else {
   $lateDays123 = 0;
}
if($lateDays123 > 0){
   $halfDays = ($lateDays123*0.5);
} else {
   $halfDays = 0; 
}



// Extra/Late Calculation ===========
$day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);

// ---------- Extra Working
$extraMin="0";
$lateMin="0";

if($inc_extra == '1'){
  $dayStartTime_for_overtime = date("H:i:s", strtotime("$basic_in_time - $overtime_appl minutes") );
  $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in < '".$dayStartTime_for_overtime."' ORDER BY id ASC LIMIT 0, 1 ";
  $ResEmpAtt=  mysql_query($comp_att);
  while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_in_time");
     $newPunchIn = $rowEmpAtt['Punch_in'];
     $from_time = strtotime("$newPunchIn");
     $extraMin1 = abs($to_time - $from_time) / 60;
     $extraMin += $extraMin1;
  }
  $dayEndTime_for_overtime = date("H:i:s", strtotime("$basic_out_time + $overtime_appl minutes") );
  $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out > '".$dayEndTime_for_overtime."' ORDER BY id DESC LIMIT 0, 1 ";
  $ResEmpAtt=  mysql_query($comp_att);
  while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_out_time");
     $newPunchOut = $rowEmpAtt['Punch_out'];
     $from_time = strtotime("$newPunchOut");
     $extraMin1 = abs($to_time - $from_time) / 60;
     $extraMin += $extraMin1;
  }
}
if($inc_late == "1"){
  $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
  $ResEmpAtt=  mysql_query($comp_att);
  while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_in_time");
     $newPunchIn = $rowEmpAtt['Punch_in'];
     $from_time = strtotime("$newPunchIn");
     $lateMin += abs($to_time - $from_time) / 60;
  }
  // Early Out
  $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
  $ResEmpAtt=  mysql_query($comp_att);
  while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_out_time");
     $newPunchOut = $rowEmpAtt['Punch_out'];
     $from_time = strtotime("$newPunchOut");
     $lateMin += abs($to_time - $from_time) / 60;
  }
}


/*
if($inc_extra == '1'){
  for($i=0; $i <= $day_in_current_month; $i++){
      $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
      // Extra In
      
      $comp_att="select id, Punch_in from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in < '".$dayStartTime1."' ORDER BY id ASC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $to_time = strtotime("$basic_in_time");
        $newPunchIn = $rowEmpAtt['Punch_in'];
        $from_time = strtotime("$newPunchIn");
        $extraMin1 = abs($to_time - $from_time) / 60;
        $extraMin += $extraMin1;
      }
      // Extra Out
      $comp_att="select id, Punch_out from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out > '".$dayEndTime1."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $to_time = strtotime("$basic_out_time");
        $newPunchOut = $rowEmpAtt['Punch_out'];
        $from_time = strtotime("$newPunchOut");
        $extraMin1 = abs($to_time - $from_time) / 60;
        $extraMin += $extraMin1;
      }
  }
}
// ----------
// ---------- Late Working --

if($inc_late == '1'){
  for($i=0; $i < $day_in_current_month; $i++){
      $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
      // Late In
      $comp_att="select id, Punch_in from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $to_time = strtotime("$basic_in_time");
        $newPunchIn = $rowEmpAtt['Punch_in'];
        $from_time = strtotime("$newPunchIn");
        $lateMin += abs($to_time - $from_time) / 60;
      }
      // Early Out
      $comp_att="select id, Punch_out from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $to_time = strtotime("$basic_out_time");
        $newPunchOut = $rowEmpAtt['Punch_out'];
        $from_time = strtotime("$newPunchOut");
        $lateMin += abs($to_time - $from_time) / 60;
      }
  }
}
*/

// Extra/Late Calculation ===========
$extraMin = ($extraMin * $late_early_amt1);
$lateMin = ($lateMin * $late_early_amt);
if($extraMin > 0){
    $extraMinDay = $extraMin/$per_day_working;
} else {
    $extraMinDay = "0";
}
if($lateMin > 0){
    $lateMinDay = $lateMin/$per_day_working;
} else {
    $lateMinDay = "0";
}

//$tot_comp_leave = 0;
// Extra/Late Calculation #END ===========

if($fixed_salary == '1'){
    $paid_days = $day_in_current_month;
    $salary_days = $paid_days;
    $salary_days_extra = 0;
    $salary_days_late = 0;
 } else {
    $paid_days = ($attendance + $total_paid_leave_in_month + $tot_comp_leave + $num_sundays + $extraMinDay) - ( $halfDays + $lateMinDay);
    $salary_days = ($attendance + $total_paid_leave_in_month + $tot_comp_leave + $num_sundays);
    $salary_days_extra = $extraMinDay;
    $salary_days_late = ($halfDays + $lateMinDay);
 }

 

 $gross_amount = gross_amount($rst['sno'], $rst['date'], $db);
 $perdayamount = ($gross_amount / $day_in_current_month);
 $tot_w_amount = ($perdayamount * $paid_days);
 $no_paid_amount_gross = ($gross_amount - $tot_w_amount);
 ?>
      <table style=" width:893px;  border: 2px solid #615858;font-family: LatoRegular; border-left: none; border-right: none;">
        <tbody>
          <tr style="border-top: 2px solid #615858;font-family: LatoRegular;">
            <td colspan="2" style="border-top: 0px solid #615858;width:440px;    padding: 16px 15px;">
              <b>&nbsp;&nbsp;Employee ID:</b> <?php echo $rst1['eid']; ?> <br>
              <b> &nbsp;&nbsp;Employee No:</b> <?php echo $rst1['eid']; ?> <br>
              <b> &nbsp;&nbsp;Employee Name:</b> <?php echo $name; ?> <br>
              <b> &nbsp;&nbsp;Locaton:</b> <?php echo $rst1['location']; $a=0; ?> <br>
              <b> &nbsp;&nbsp;Degination:</b> <?php echo $rst1['designation']; ?> <br>
              <b> &nbsp;&nbsp;Salary Days:</b> <?php echo round($salary_days,2); ?> <br>
              <b> &nbsp;&nbsp;Extra W. Days:</b> <?php echo round($salary_days_extra,2); ?> <br>
              <b> &nbsp;&nbsp;Late D. Days:</b> <?php echo round($salary_days_late,2); ?> <br>
            </td>
            <td colspan="2" style="width:440px; border-top: 0px solid #615858; border-left: 2px solid #615858;font-family: LatoRegular;     padding: 10px 15px;">
              <table>
                <tbody>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; UNA : </strong>
                    </td>
                    <td> <?php echo $rst1['uan']; ?> </td>
                  </tr>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; PF Number : </strong>
                    </td>
                    <td> <?php echo $pf_number; ?></td>
                  </tr>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; ESI Number : </strong>
                    </td>
                    <td> <?php echo $esi_number; ?></td>
                  </tr>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; PAN : </strong>
                    </td>
                    <td> <?php echo $pan_number; ?></td>
                  </tr>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; Department : </strong>
                    </td>
                    <td> <?php echo $rst1['department']; ?></td>
                  </tr>
                  <tr>
                    <td>
                      <strong>&nbsp;&nbsp; Pension : </strong>
                    </td>
                    <td> -</td>
                  </tr>
                </tbody>
              </table>
            </td>
          </tr>
          <tr style="border-top: 2px solid #615858;border-bottom: 0px solid #615858;font-family: LatoRegular;">
            <td style="border-top: 2px solid #615858;width:290px; padding: 10px 15px;font-family: LatoRegular;vertical-align: top;"> &nbsp;&nbsp;
              <b>Other Details </b><br> &nbsp;&nbsp;
              <?php 
                if($rst['basic'] > 0){ 
                  print_r("Basic Salary:"); 
                  ?><br> &nbsp;&nbsp; <?php
                }
              ?> 
              <?php 
                if($rst['hra'] > 0){ 
                  print_r("HRA:"); 
                  ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['ta'] > 0){ 
                print_r("Transport Allowance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['ea'] > 0){ 
                print_r("Education allowance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tBouns'] > 0){ 
                print_r("Medical Allowance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tVehicle_maintenance1'] > 0){ 
                print_r("Advance Bonus"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tVehicle_maintenance2'] > 0){ 
                print_r("Insurance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tVehicle_maintenance'] > 0){ 
                print_r("Other Allowance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['emp_tCompensatory'] > 0){ 
                print_r("Compensatory Allowance"); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['incentive'] > 0){ 
                print_r("Incentive"); 
                ?><br> &nbsp;&nbsp; <?php
              } ?> 
              <?php if($rst['pss'] > 0){ 
                print_r("Performance Sharing Scheme"); 
                ?><br> &nbsp;&nbsp; <?php
              } 
              ?> 
              <?php if($rst['arrears'] > 0){ 
                  print_r("Arrears"); 
                  ?><br> &nbsp;&nbsp; <?php
                } 
              ?>
              <?php if($rst1['mobile_allownce'] > 0){ 
                print_r("Mobile Allownce"); 
                ?><br> <?php
                } 
              ?> 
            </td>


            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding: 11px 15px;vertical-align: top;"> &nbsp;&nbsp; 
              <b>Amount <?=$currency;?> </b><br> &nbsp;&nbsp; 
              <?php if($rst['basic'] > 0){ 
                print_r(number_format($rst['basic'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                }
              ?> 
              <?php if($rst['hra'] > 0){ 
                print_r(number_format($rst['hra'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['ta'] > 0){ 
                print_r(number_format($rst['ta'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst['ea'] > 0){ 
                print_r(number_format($rst['ea'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tBouns'] > 0){ 
                print_r(number_format($rst1['emp_tBouns'],2)); 
                ?><br> &nbsp;&nbsp; <?php
              } ?> 
              <?php if($rst1['emp_tVehicle_maintenance1'] > 0){ 
                print_r(number_format($rst1['emp_tVehicle_maintenance1'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tVehicle_maintenance2'] > 0){
                 print_r(number_format($rst1['emp_tVehicle_maintenance2'],2));
                 ?><br> &nbsp;&nbsp; <?php
                } 
              ?> 
              <?php if($rst1['emp_tVehicle_maintenance'] > 0){
                 print_r(number_format($rst1['emp_tVehicle_maintenance'],2));
                 ?><br> &nbsp;&nbsp; <?php 
                 }
              ?> 
              <?php if($rst['emp_tCompensatory'] > 0){ 
                print_r(number_format($rst['emp_tCompensatory'],2)); 
                ?><br> &nbsp;&nbsp; <?php
              } ?>
              <?php if($rst['incentive'] > 0){ 
                print_r(number_format($rst['incentive'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
                ?> 
              <?php if($rst['pss'] > 0){ 
                print_r(number_format($rst['pss'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } 
                ?> 
              <?php if($rst['arrears'] > 0){ 
                print_r(number_format($rst['arrears'],2));
                ?><br> &nbsp;&nbsp; <?php
                 } 
                 ?> 
              <?php if($rst1['mobile_allownce'] > 0){ 
                print_r(number_format($rst1['mobile_allownce'],2)); 
                ?><br> &nbsp;&nbsp; <?php
                } ?>
            </td>





             <td style="border-top: 2px solid #615858;width:290px;padding: 10px 15px;vertical-align: top; border-left: 2px solid #615858;
                    font-family: LatoRegular;">&nbsp;&nbsp;
                      <b>Deduction :</b><br> &nbsp;&nbsp;
                       PF :<br> &nbsp;&nbsp;
                       ESI :<br>&nbsp;&nbsp;
                       TDS/Tax :<br> &nbsp;&nbsp;
                       Other Deduction :<br> &nbsp;&nbsp;
                       No Paid Leaves :<br> &nbsp;&nbsp;

            </td>

            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding:11px 15px;vertical-align: top;"> &nbsp;&nbsp; 
            <b> Amount <?=$currency;?></b><br> &nbsp;&nbsp; 
             <?php 
              if($include_pf == '1'){
                $pf_employee_amt = pf_employee_amount($rst['sno'], $rst['date'], $db);
                echo number_format($pf_employee_amt,2);
              } else {
                echo $pf_employee_amt =  "0.00";
              } ?><br> &nbsp;&nbsp;
            <?php 
            if($include_esi == '1'){
              $esi_employee_amt = esi_employee_amount($rst['sno'], $rst['date'], $db); 
              echo number_format($esi_employee_amt,2);
            } else {
              echo $esi_employee_amt = "0.00";
            }
            ?> <br>&nbsp;&nbsp;
            <?php print_r(number_format($rst['tds'],2)); ?><br> &nbsp;&nbsp;
            <?php print_r(number_format($rst['other'],2)); ?> <br>&nbsp;&nbsp;
            <?php echo number_format($no_paid_amount_gross,2); ?><br> &nbsp;&nbsp;
            </td>
            
          </tr>
          <tr style="border-top: 2px solid #615858;border-bottom: 2px solid #615858;font-family: LatoRegular;">
            <td style="border-top: 2px solid #615858;width:40px;padding: 11px 15px;font-family: LatoRegular;vertical-align: top;">&nbsp;&nbsp;
            <b>Other Details </b><br> &nbsp;&nbsp;
            Bank Name: <br> &nbsp;&nbsp;
            Bank Account: <br> &nbsp;&nbsp;
            Ifsc Code <br>
            </td>
            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding: 11px 15px;"> &nbsp;&nbsp; 
            <b> </b><br> &nbsp;&nbsp; 
            <?php print_r($rst1['bank_name']); ?> <br> &nbsp;&nbsp;
            <?php print_r($rst1['acc_no']); ?> <br> &nbsp;&nbsp;
            <?php print_r($rst1['ifsc_code']); ?> <br>
            </td>

             <td style="border-top: 2px solid #615858;width:290px;padding: 10px 15px;     border-left: 2px solid #615858;
                font-family: LatoRegular;">&nbsp;&nbsp;
                <b></b><br> &nbsp;&nbsp;
                Gross Salary : <br>&nbsp;&nbsp;
                Gross Salary After Deduction:<br> &nbsp;&nbsp;
                Net Payable :<br>&nbsp;&nbsp;
                       

            </td>
            <?php  $net_payable_amt = net_payable($rst['sno'], $rst['date'], $gross_amount, $pf_employee_amt, $esi_employee_amt, $db); ?>

            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding: 11px 15px;"> &nbsp;&nbsp; 
            <b> Amount <?=$currency;?></b><br> &nbsp;&nbsp; 
             <?php echo $currency." "; ?><?php echo number_format($gross_amount,2); ?><br> &nbsp;&nbsp;
            <?php echo $currency." "; ?><?php echo number_format($tot_w_amount,2); ?><br>&nbsp;&nbsp;
          <?php echo $currency." "; ?> <?php  $final_net_pay = ($net_payable_amt - $no_paid_amount_gross); echo number_format($final_net_pay,2); ?><br> &nbsp;&nbsp;
           
            </td>










          </tr>

           <tr style="border-bottom: 2px solid #615858;">
            <td colspan="4" style="border-top: 2px solid #615858;padding: 20px 20px;font-family: LatoRegular; text-align: center;vertical-align: top;">&nbsp; 
            <b>Net Pay:-</b>
            <?php
              $number = $final_net_pay;
              $no = floor($number);
              $point = round($number - $no, 2) * 100;
              $hundred = null;
              $digits_1 = strlen($no);
              $i = 0;
              $str = array();
              $words = array('0' => '', '1' => 'One', '2' => 'Two',
              '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
              '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
              '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
              '13' => 'Thirteen', '14' => 'Fourteen',
              '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
              '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
              '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
              '60' => 'Sixty', '70' => 'Seventy',
              '80' => 'Eighty', '90' => 'Ninety');
              $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
              while ($i < $digits_1) {
                $divider = ($i == 2) ? 10 : 100;
                $number = floor($no % $divider);
                $no = floor($no / $divider);
                $i += ($divider == 10) ? 1 : 2;
                if ($number) {
                  $plural = (($counter = php8_count($str)) && $number > 9) ? 's' : null;
                  $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                  $str [] = ($number < 21) ? $words[$number] .
                      " " . $digits[$counter] . $plural . " " . $hundred
                      :
                      $words[floor($number / 10) * 10]
                      . " " . $words[$number % 10] . " "
                      . $digits[$counter] . $plural . " " . $hundred;
                } else $str[] = null;
              }
              $str = array_reverse($str);
              $result = implode('', $str);
              $points = ($point) ?
                "." . $words[$point / 10] . " " . 
                      $words[$point = $point % 10] : '';
              echo $result . "Rupees  " . $points . " Paise";
            ?>
            
            </td>
          </tr>


          
          <tr style="border-top: 2px solid #615858;border-bottom: 2px solid #615858;font-family: LatoRegular;">
            <td style="border-top: 2px solid #615858;width:40px;padding: 11px 15px;font-family: LatoRegular;vertical-align: top;">&nbsp;&nbsp;
            <b> </b><br> &nbsp;&nbsp;
            PF Employer: <br> &nbsp;&nbsp;
            ESI Employer: <br>
            </td>
            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding: 11px 15px;"> &nbsp;&nbsp; 
            <b> Amount <?=$currency;?></b><br> &nbsp;&nbsp; 
            <?php 
            if($include_pf == '1'){
              $pf_employer_amt = pf_employer_amount($rst['sno'], $rst['date'], $gross_amount, $db); 
              echo number_format($pf_employer_amt,2);
            } else {
              echo "0.00";
            }
            ?> <br> &nbsp;&nbsp;
            <?php 
            if($include_esi == '1'){
              echo number_format(esi_employer_amount($rst['sno'], $rst['date'], $gross_amount, $db),2); 
            } else {
              echo "0.00";
            }
            ?> <br>
            </td>

            
            
            <td style="border-top: 2px solid #615858;width:290px;padding: 10px 15px;     border-left: 2px solid #615858;
                font-family: LatoRegular;">&nbsp;&nbsp;
                <b></b><br> &nbsp;&nbsp;
                Employee State Labour Welfare Fund: <br>&nbsp;&nbsp;
                Employer State Labour Welfare Fund :<br> &nbsp;&nbsp;
                
                       

            </td>

            <td style="border-top: 2px solid #615858;width:40px;font-family: LatoRegular;padding: 11px 15px;vertical-align: top;"> &nbsp;&nbsp; 
            <b> Amount  </b><br> &nbsp;&nbsp; 
             <?php echo $currency." "; ?><?php echo number_format($emp_welf_amt,2); ?><br> &nbsp;&nbsp;
            <?php echo $currency." "; ?><?php echo number_format($emp_welf_amt,2); ?><br>&nbsp;&nbsp;
           
           
            </td>


          </tr>
         
        </tbody>
      </table>
    </div>
    <br><br><br>

    <?php 
$s_id = base64_encode($rst['sno']);
$company = base64_encode($_SESSION['company']);
$company_id = base64_encode($_SESSION['company_id']);

?>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="900px" class="width print_act">
              <tr>
                <td class="style2" style="width:100%; text-align:center;">
                  <a href="salary_email.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>">Send Email</a> &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp; 
                  <a class="style2 exclude" href="#" onclick="btn_show();">Print This Document</a>
                </td>
                <!--
		 <td class="style2" style="width:38%"><a href="salary_email.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>">Send Email</a></td>
                	  
                <td class="style2" style="width="38%"><div align="center" class="style2"> <a href="salary_email.php?sno=<?php echo $rst['sno'] ?>">Send Email</a></div></td>
               
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></div></td>
                <td class="style2" style="width:50%"><div align="right" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print This Document</a></div></td>
				
				<td class="style2" style="width:50%"><div align="center">
                  <a href="salary_pdf.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>" download="Salary Slip">Save as PDF</a> 
                  </div></td>
                  -->
                
                </tr>
            </table>
			<br /><br /><br /><br /><br />
    

<script>
function btn_show()
{
    $('.print_act').hide();
    $('div.wrapper').removeClass('slide-nav-toggle');
    window.print();
    $('.print_act').show();
    $('div.wrapper').addClass('slide-nav-toggle'); 
}

</script>
  </body>
</html>

<?php } ?>