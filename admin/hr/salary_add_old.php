<!DOCTYPE html>
<?php
include_once('chklogin.php');


     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll/Prepare Salary Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
     //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    /* ------------- */ include_once("sal_cal.php");  /* ---------- */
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

   	 $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }

      //========================
      $employee_per="";
      $qrytra="select sno, name, eid, p_type from employee where p_type !='contract' AND p_type != 'Trainee' AND p_type != 'DailyWages' AND status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee_per.='<option value=""> <b>----- Permanent Employee -----</b></option>';
      while($rst = mysql_fetch_assoc($rstr)){
          $employee_per.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      $employee_contract="";
      $qrytra="select sno, name, eid, p_type from employee where p_type ='contract' AND status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee_contract.='<option value=""> ----- Contarct Employee -----</option>';
      while($rst = mysql_fetch_assoc($rstr)){
          $employee_contract.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }

      $employee_trainee="";
      $qrytra="select sno, name, eid, p_type from employee where p_type = 'Trainee' AND status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee_trainee.='<option value=""> ----- Trainee Employee -----</option>';
      while($rst = mysql_fetch_assoc($rstr)){
          $employee_trainee.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      $employee_daily="";
      $qrytra="select sno, name, eid, p_type from employee where p_type = 'DailyWages' AND status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee_daily.='<option value=""> ----- Daily Wages Employee -----</option>';
      while($rst = mysql_fetch_assoc($rstr)){
          $employee_daily.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      //========================
      
      /*
	  $qrytra="select * from employee where status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].' - '.$rst['p_type'].')'.'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
      */
	  function get_live($emp_id,$sDate,$eDate,$db){
              $to_no=0;
              $aaaaaa="((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (s_date between '" . $sDate . "' and '" . $eDate . "' ))";
               $qrytrans="select * from `request_leave` where user_id='".$emp_id."' and type='LWP' and  ".$aaaaaa." order by id desc";              
              $rstr = mysql_query($qrytrans) or die (mysql_error($db));
              while($rowtrans = mysql_fetch_assoc($rstr))
                {
                    $startdate=strtotime($rowtrans['s_date']);
                    $enddate=strtotime($rowtrans['e_date']);
                    $no_of_days=($enddate-$startdate)/(60*60*24)+1;
                    $to_no +=$no_of_days;
                }
                return $to_no;
          }
	 
        $date_c = date('Y-m');
        $date_c2 = date('Y-m-d');
	  if (isset($_POST['submit_user']))
         {
               $month_n= $_POST['months']; 
            $monthNames = date('F', mktime(0, 0, 0, $month_n, 10));
              $yearss= $_POST['years'];
        $start_date = $yearss."-".$month_n."-01";
        $eDateq= date("Y-m-t", strtotime($start_date));
     
			 $qrysal="select * from employee where sno='".$_POST['empname']."' and  company='".$_SESSION['company']."'";
//			 $qrysal="select * from employee where name='".$_POST['empname']."' and  company='".$_SESSION['company']."'";
      $rssal = mysql_query($qrysal, $db) or die (mysql_error($db));
      $rowsal = mysql_fetch_assoc($rssal);
            
      if($edu_all_type == '0'){
        $eAllowance = $rowsal['b_salary']*$rowsal['ea']/100;
      } else {
        $eAllowance = $rowsal['ea'];
      }
             
        $abbe =  get_live( $rowsal['eid'],$start_date,$eDateq,$db);
        
        $date_c = $_POST['years']."-".$_POST['months']; //date('Y-m');
        $a_date = $_POST['years']."-".$_POST['months']."-".date('d');
        $date_c2 =date("Y-m-t", strtotime($a_date));
        $total_holiday_cnt=$working_day =0;
        $total_hr =  get_working_hr( $rowsal['eid'],$a_date,$db);
        
//        echo "<br>";
         $total_holi =  get_holiday( $_SESSION['company_id'],$date_c,$db);
         
//        echo "<br>";
        $total_sun =  find_sun($a_date, $db);
//       echo $abbe;
        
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
//         echo "VVV";
        $total_wk_hr =$total_wk_day*$work_hour;
        $total_wk_min =$total_wk_day*$work_min;
        //echo "BBBB";
         $total_wk_min1 = $total_wk_min / 60;
         $total_wk_min1 =(int)$total_wk_min1;
//       ====================
//         echo "RRKKRRR";
           $month_work_hour =$total_wk_hr+$total_wk_min1;// echo "KKRRR===>>==";
//           echo $working_day = $total_hr/$work_hour;
         //$working_hr_diff = $month_work_hour-$total_hr;//echo ">>==KKRRR==";
//         $working_diff_hr_day = $working_hr_diff*60/$work_min1;
//            echo "==KKRRR";
//        -------------
		 }
	 
	 if (isset($_POST['submit']))
         {
		 
$pf = $_POST['pf'];
//$pf = $_POST['basic'] * $_POST['pf'] /100;
//$tds = $_POST['basic'] * $_POST['tds'] /100;
$tds = $_POST['tds'];

//   $month2 =$_POST['months']." ".$_POST['years'];// salary	
$month2 =$_POST['monthNames']; 
//   echo $_POST['p_date']."dfdf";
//   echo date('Y-m-d',strtotime($_POST['p_date']));
$query1="insert into salary (name,emp_tCompensatory,code,job_type,bank,date,month,basic,hra,ea,ta,incentive,bonus,pss,vm,vm1,vm2,arrears,nsbd,nnpl,npl,pf,tds,esi,other,total_d,nsc,remark,company) 
	values ('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['emp_tCompensatory'])."','".mysql_real_escape_string($_POST['ecode'])."',
		'".mysql_real_escape_string($_POST['job'])."' ,'".mysql_real_escape_string($_POST['bank'])."' ,'".date('Y-m-d',strtotime($_POST['p_date']))."','".$month2."','".mysql_real_escape_string($_POST['basic'])."','".mysql_real_escape_string($_POST['hra'])."' ,'".mysql_real_escape_string($_POST['e_all'])."','".mysql_real_escape_string($_POST['t_all'])."','".mysql_real_escape_string($_POST['incentive'])."',
		'".mysql_real_escape_string($_POST['bonus'])."' ,'".mysql_real_escape_string($_POST['pss'])."','".mysql_real_escape_string($_POST['vehicle'])."','".mysql_real_escape_string($_POST['vehicle1'])."','".mysql_real_escape_string($_POST['vehicle2'])."','".mysql_real_escape_string($_POST['arrears'])."', '".mysql_real_escape_string($_POST['nsbd'])."' ,'".mysql_real_escape_string($_POST['nnpl'])."','".mysql_real_escape_string($_POST['npl'])."','".$pf."',
		'".$tds."' ,'".mysql_real_escape_string($_POST['esi'])."','".mysql_real_escape_string($_POST['other'])."','".mysql_real_escape_string($_POST['total_d'])."','".mysql_real_escape_string($_POST['nsc'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$qrytrans3p="select max(sno) as sid from salary where company='".$_SESSION['company']."'";
$result3p=  mysql_query($qrytrans3p);	
while($row3p = mysql_fetch_array($result3p))
{
$sid = $row3p['sid'];
}

$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
      $rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
      $row5p = mysql_fetch_assoc($rs5p);
	  
		if($row5p['name']=='Bank')
	  {
	  $pro_type = 'debit';
	  }
	  else{
	  $pro_type = 'amount';
	  }	

			$myqry = "INSERT INTO profit_loss(salary_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".mysql_real_escape_string($_POST['nsc']+$_POST['pte'])."','".date('Y-m-d',strtotime($_POST['p_date']))."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
			$result = mysql_query($myqry);
			
$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
      $rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
      $row5t = mysql_fetch_assoc($rs5t);
			
			if($row5t['name']=='Bank')
	  {
	  $pro_type = 'debit';
	  }
	  else{
	  $pro_type = 'amount';
	  }
			
			$myqry2 = "INSERT INTO profit_loss(salary_id,amount,date,acc_type,acc_name,company) "
                                . "VALUES('".$sid."','".mysql_real_escape_string($_POST['pte'])."','".date('Y-m-d',strtotime($_POST['p_date']))."','".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
			$result2 = mysql_query($myqry2);


if($rstrans)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Payroll/Salary Prepared', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


    print'<script>alert ("This Salary prepared successfully");</script>'; 
		print'<script>window.location="salary.php?p=1";</script>';
 
}
else
{
    print'<script>
        alert ("Please try again");
</script>';   
}}
	 
	 ?>
<html lang="en">
  <head>
  <style>
.form-group { text-align:left; }
</style>

	 <script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


<script>
function showTax(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_nt").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
	
	<script>
            <?php
            $mon_days = date('t');
            if($_POST['months']) {
            $r_months =$_POST['months'];
            $r_years = $_POST['years'];
            $mon_days = cal_days_in_month(CAL_GREGORIAN, $r_months, $r_years);
            }
            
            
            ?>
                multiply();
function multiply() {
            var txtFirstNumberValue = document.getElementById('nnpl').value;
            var txtSecondNumberValue = document.getElementById('nsbd').value;
            var txttotal_d = document.getElementById('total_d').value;
            var n_vall = (txtSecondNumberValue - txttotal_d);
            var n_vall = parseFloat(n_vall);
//            var result = txtFirstNumberValue * n_vall/31;
            var dayss = <?php echo $mon_days?>;
            //var result = txtFirstNumberValue * n_vall/dayss;

            /* My Calculation ===*/
            var perdaySal = (txtSecondNumberValue/dayss);
            var totlDed = (perdaySal*txtFirstNumberValue);
            /* My Calculation ===*/

            var result = parseFloat(totlDed);
            
            if (!isNaN(result)) {
                 var nqq = result.toFixed(2);
                document.getElementById('npl').value = nqq;
            }  
        }
</script>

	<script>
function divide() {
            var basic = document.getElementById('basic').value;
            var hra = document.getElementById('hra').value;
			var ea = document.getElementById('e_all').value;
            var ta = document.getElementById('t_all').value;
			var incentive = document.getElementById('incentive').value;
            var bonus = document.getElementById('bonus').value;
			var pss = document.getElementById('pss').value;
            var vm = document.getElementById('vehicle').value;
            var vm1 = document.getElementById('vehicle1').value;
            var vm2 = document.getElementById('vehicle2').value;
			var arr = document.getElementById('arrears').value;
			var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;

            var result = parseFloat(basic) + parseFloat(emp_tCompensatory) + parseFloat(hra) + parseFloat(ea) + parseFloat(ta) + parseFloat(incentive) + parseFloat(bonus) + parseFloat(pss) + parseFloat(vm) + parseFloat(vm1) + parseFloat(vm2) + parseFloat(arr);
//        alert(result);   

     
        if (!isNaN(result)) {
            var nqq1 = result.toFixed(2);
                document.getElementById('nsbd').value = nqq1;
            }
        }

      
        
</script>

<script>
function sum() {
			var basic = document.getElementById('basic').value;
			
			var txtFirstNumberValue = document.getElementById('npl').value;
            var txtSecondNumberValue = document.getElementById('pf').value;
//            var txtSecondNumberValue = document.getElementById('pf').value * basic / 100;
			var txtThirdNumberValue = document.getElementById('tds').value;// * basic / 100;
			var txtFifthNumberValue = document.getElementById('esi').value;
            var txtFourthNumberValue = document.getElementById('other').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) +   parseFloat(txtThirdNumberValue) + parseFloat(txtFourthNumberValue) + parseFloat(txtFifthNumberValue);
      
        if (!isNaN(result)) {
             var nqq2 = result.toFixed(2);  
                document.getElementById('total_d').value = nqq2; 
            }
        }
</script>
<?php if($rowsal['p_type'] == 'Contract'){ ?>
<script>

function subtract() {
            var first = document.getElementById('nsbd').value;  
            var second = document.getElementById('total_d').value;
			var npl = document.getElementById('npl').value;
            var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;
//            var result =emp_tCompensatory + first - second;
            var result =first - second;
			
			var result1 = first - npl;
			
            if (!isNaN(result)) {
                var nqq3 = result.toFixed(2);
				
				var tds1 = result1.toFixed(2);
			
						
				var tds_deduction_per = (<?=$rowsal['tds_percentage'];?>/100);
				var tds_final = (tds_deduction_per * tds1).toFixed(2); 
				document.getElementById('tds').value = tds_final;
			
                document.getElementById('nsc').value = nqq3; 
                
            }
            add();
            sum()
            
        }

</script>
<?php } else { ?>
<script>
function subtract() {
            var first = document.getElementById('nsbd').value;  
            var second = document.getElementById('total_d').value;
            var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;
//            var result =emp_tCompensatory + first - second;
            var result =first - second;
			
            if (!isNaN(result)) {
                var nqq3 = result.toFixed(2);
				        document.getElementById('nsc').value = nqq3;                
            }
            add();

        }

</script>
<?php  } ?>
<script>

function add() {
            var first = document.getElementById('pf').value;
            var second = document.getElementById('tds').value;
			var basic = document.getElementById('basic').value;
			var pf = first;
//			var pf = first * basic / 100;
			var tds = second; //second * basic / 100;
			var esi = document.getElementById('esi').value * 1;
            var result = parseFloat(pf) + parseFloat(tds) + parseFloat(esi);
//            alert(result);
            if (!isNaN(result)) {
                 var nqq4 = result.toFixed(2); 
                document.getElementById('pte').value = nqq4;
            }
        }

</script>


  </head>
  <body>
	 
  
  <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Human Resource</a></li>
            <li class="active">Prepare Salary</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Prepare Salary</h1>
        </section>
  
      
      
 	<!---
  <div id="main">
   
   	
	<div id="page-content-wrapper">
	
        <div class="container">
        <div class="container" style="padding-left:0px;">
	<!-	<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="salary.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>List Salaries</b></span></a>&nbsp;&nbsp   
<a href="salary_add.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;  border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Prepare Salary</b></span></a>
</div>

<!       
        <div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">
<a href="../ledger/employee.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;"><span style="font-family:verdana; "> &nbsp;Add New Employee</span></a>
</div>


</div>
<  
        <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; padding-top:0px; margin-top:0px; min-height:60px;">
		</div>   
		--->
      
   
      <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" onmouseover="subtract();" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Prepare Salary
                        </div>
                      </div>


                      <div class="portlet-body form">
            
                      <!-- BEGIN FORM-->
                      
                    
                      <div class="form-body">
                            <div class="row">   <form method="post" action="salary_add.php?p=1" class="horizontal-form">
                              <div class="col-md-4">
                                <div class="form-group">
                                    <select name="empname" id="empname" class="form-control no-border-radius" required><option value="">-- Select Employee Name --</option>
                                        <?php echo $employee_per; ?>
                                        <?php echo $employee_contract; ?>
                                        <?php echo $employee_trainee; ?>
                                        <?php //echo $employee_daily; ?>
                                    </select>
                                
                                </div>
                              </div>
                                 <div class="col-md-4">
                                <div class="form-group">
                                    <!--<label class="col-md-12">Select Salary Month</label>-->
                                    <div class="col-md-6">
                  <select class="form-control" name="months"  required="">
                    <option value="%%">-Months Name-</option>
                                            <?php 
                                             
                      for($i=1;$i<=12;$i++) {
                      $monthName = date('F', mktime(0, 0, 0, $i, 10));
                      if($i == date('m')-1) { $a='selected';} else { $a=''; }
                      $m_val =sprintf("%02d", $i);
                    echo "<option $a value='$m_val'>$monthName</option>";
                        } ?>
                  </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select class="form-control" name="years" required="">
                                            <option value="%%">-Years-</option>
                                            <?php 
                                            $cr_yr = date('Y'); 
                                            $pr_yr = $cr_yr-7;
                                            for($ii=$pr_yr;$ii<=$cr_yr;$ii++) { 
                                                if($ii == date('Y')) { $a1='selected';} else { $a1=''; }
                                                echo "<option $a1 value='$ii'>$ii</option>";
                                            } ?>
                                        </select>
                                    </div>
			    				<!--<input type="text" name="myDate" id="myDate" class="form-control no-border-radius monthYearPicker" placeholder="Select Salary Month" autocomplete="off" required>-->
 
                                    </div>
                            </div> 
                              <!--/span-->
         
                        <!-----Submit Botton-->                      
									
									<div class="form-group col-md-4">
			    						<input type="submit" name="submit_user" value="Submit" class="btn btn-primary btn-block">
			    					</div>
			
<!------Second Form----->						
                            
						</form>
                                <div class="clearfix"></div>
                      <?php $e_tds_set =$rowsal['e_tds_set'];
                      $actual_rent_paid_date =$rowsal['actual_rent_paid_date'];
                      if($actual_rent_paid_date>4){
                         // $tds_time = $actual_rent_paid_date-4;
                          $tds_time = 16-$actual_rent_paid_date;
                        }else{
                        //   $tds_time = 16-$actual_rent_paid_date;
                           $tds_time = 4-$actual_rent_paid_date;
                        }
                        $incentive =$arrears=$pss=$other_deduction=0;
                        $emp_id =$rowsal['sno'];
                         $aaa="sal_month like '%" . $date_c . "%'";
                     $qrytrans="select * from `salary_extra_val` where emp_sno='".$emp_id."' and $aaa";              
                    $rstr = mysql_query($qrytrans) or die (mysql_error($db));
                    while($rowtrans = mysql_fetch_assoc($rstr))
                      {
                        $incentive = $rowtrans['incentive']; 
                        $arrears = $rowtrans['arrears']; 
                        $pss = $rowtrans['pss']; 
                        $other_deduction = $rowtrans['other_deduction']; 

                      }
                        ?><style>.la_sty {    font-weight: 400;
    padding-right: 10px;}</style>
                                <form method="post" action="salary_add.php?p=1" class="horizontal-form" style="padding-top: 18px;">
			       <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                               
                                    <label class="la_sty">Name : </label><?php echo $rowsal['name']; ?>
                      <input type="hidden" name="userid" id="userid" class="form-control no-border-radius" readonly="true" placeholder="Employee Name" value="<?php echo $rowsal['name']; ?>" required>
			    					</div>                              
                            </div>
                             <!--/span---->                        
                        
                              <div class="col-md-3">
                                <div class="form-group">
								<label class="la_sty">Employee Code: </label><?php echo $rowsal['eid']; ?>
                                                                                               
                    <input type="hidden" name="ecode" id="ecode" class="form-control no-border-radius" readonly="true" placeholder="Employee Code" value="<?php echo $rowsal['eid']; ?>" required>
			    					</div>                              
                            </div>  <!--/span-->							
                     <div class="col-md-3">
                                <div class="form-group">
										<label class="la_sty">Select Job Type: </label>
                            <?php echo $rowsal['p_type']; ?>
                                                                        
                  <input type="hidden" name="job" id="job" class="form-control no-border-radius" readonly="true" placeholder="Job Type" value="<?php echo $rowsal['p_type']; ?>" required>
<!--			    						<select name="job" id="job" class="form-control no-border-radius" required><option value="">-- Select Job Type --</option>
						<option value="Part Time">Part Time</option>
						<option value="Parmanent">Parmanent</option>
						<option value="Trainee">Trainee</option>
						<option value="Channel Partner">Channel Partner</option>
						</select>-->
			    					</div>
                              
                            </div>    <!--/span-->
                             	
                            
                            <!-----Span-->
<!--- Calculate date from joining ------>
<?php
$jDate = $rowsal['join_date'];
$JoingDate=strtotime($rowsal['join_date']);
$JoingDateName=date("d",$JoingDate);
$JoingMonthName=date("F",$JoingDate);
$day_before = date( 'Y-m-d', strtotime( $jDate . ' -1 day' ) );
$day_first = date( 'Y-m-01', strtotime( $jDate ) );


if($JoingMonthName == $monthNames){
    $jDay = ($JoingDateName-1);
    if($JoingDateName > 1){
        $total_holi1 =  get_holiday_before_join( $_SESSION['company_id'],$day_first,$db,$day_before);
        $total_sun1 =  find_sun_before_join($_POST['months'],$_POST['years'],$jDay);
        $dayWithoutPay = $total_holi1+$total_sun1;
    } else {
        $dayWithoutPay = 0;
    }
} else {
    $dayWithoutPay = 0;
}
?> 

<!-----Calculate date from joining #END ------>
                            
                            
                              <div class="col-md-3">
                                  <div class="form-group" style="    margin-bottom: 20PX;">
                                    <label class="la_sty">Month:</label> <?php echo $monthNames; ?>,<?php echo $yearss; ?>
                                    <!--<div class="col-md-6">-->
                                        <input type="hidden" class="form-control" name="monthNames" value="<?php echo $monthNames; ?>,<?php echo $yearss; ?>" readonly=""/>
 
                                    <!--</div>-->
                                    <!--<div class="col-md-6">-->
                                        <input type="hidden" class="form-control" value="<?php echo $yearss; ?>" readonly=""/>
 
                                    <!--</div>-->
			    				<!--<input type="text" name="myDate" id="myDate" class="form-control no-border-radius monthYearPicker" placeholder="Select Salary Month" autocomplete="off" required>-->
 
                                    </div>
                            </div> 
                              <div class="col-md-3">
                                <div class="form-group">
                                 <label class="la_sty">Basic Salary: </label><?php echo $rowsal['b_salary']; ?>
                                 <input type="hidden" name="basic" id="basic" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" readonly="true" title="Basic Salary" placeholder="Basic Salary" value="<?php echo $rowsal['b_salary']; ?>" required>
			    					</div>                              
                            </div>  <!--/span-->
                              
                             
                            
                        <div class="col-md-3">
                                <div class="form-group">
                                    <label class="la_sty">HRA : </label><?php 
                                    $con_d_q1=0;
                                    $emp_id = $rowsal['sno']; 
                                    $hra = $rowsal['hra'];
                                    $b_salary_12 =$rowsal['b_salary']*12;
                                    $basicSalary_1 =$rowsal['b_salary'];
                                    if($hra_type == '0'){
                                        $con_d1 = $b_salary_12*$rowsal['hra']/100; 
                                    } else {
                                        $con_d1 = $rowsal['hra']; 
                                    }
                                     
                                       $actual_rent_paid=$total_80c=$total_80d=$total_80d1=$hr_80ee=0;
                                    if($e_tds_set =='Yes') {                                       
                                        $qry5ddc ="select * from individual_setting where ser_type='rent' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                                        $rs5ddc = mysql_query($qry5ddc, $db) or die (mysql_error($db));
                                        while ($row_data = mysql_fetch_array($rs5ddc)) {
                                            $actual_rent_paid = $row_data['val_name'];
                                        } 
                                    $co_3=50;                             
                                    //$con_d_q1 = $basicSalary_1*$hra/100;  //echo "RRR";
                                    if($hra_type == '0'){
                                        $con_d_q1 = $basicSalary_1*$hra/100;
                                    } else {
                                        $con_d_q1 = $hra; 
                                    }
                                     $con_d2 = $actual_rent_paid-($b_salary_12*10/100); 
                                     $con_d3 = $b_salary_12*$co_3/100; 
//                                    echo $hr_val = 
                                            $hr_val=  min(array($con_d1,$con_d2,$con_d3));
//                                           $hr_val=  $hr_val/$e_tds_set;
//                                            $con_d_q1 =$hr_val/12;
                                    }else{
                                      $hr_val = $con_d1; 
//                                      $con_d_q1 =$basicSalary_1*$rowsal['hra']/100;
                                    }
                                    
                                   // echo $basicSalary_1."KKR";
                                   if($hra_type == '0'){
                                    echo   $hr_val1 =sprintf ("%.2f", $hr_val/12 );
                                   } else {
                                       echo $hr_val1 = $hr_val;
                                   }
//                                    $con_d_q1 =$hr_val1;
                                    //$rowsal['b_salary']*$rowsal['hra']/100;  
//                                    echo sprintf ("%.2f", $con_d_q1 ); //$rowsal['b_salary']*$rowsal['hra']/100; ?>
                                    <input type="hidden" name="hra" id="hra" class="form-control no-border-radius" readonly="true" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" title="HRA (House Rent Allowance)" value="<?php echo $hr_val1; ?>" required>
			    					</div>
                               </div>
							 <!--/span-->
                                    
                            
						
                      
                              
                              
								
                              <div class="col-md-3">
                                <div class="form-group">
				<label class="la_sty">Transport Allowance :</label><?php echo $rowsal['ta']; ?>
            <input type="hidden" name="t_all" id="t_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Transport Allowance" value="<?php echo $rowsal['ta']; ?>" re     quired>
				</div>
                               </div>  <!-----Span-->
                   
                              <div class="col-md-3">
                                <div class="form-group">
                <label class="la_sty">Education allowance :</label><?php echo $eall=$eAllowance; ?>
                <input type="hidden" name="e_all" id="e_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Education allowance" value="<?php echo $eAllowance; ?>" required>
			    					</div>
								 </div>  <!-----Span-->	
									
							 
                            <!-----Span-->
                            <!--<div class="clearfix" ></div>-->
                            <div class="col-md-3">
                                <div class="form-group">
                                                    <label class="la_sty">Medical Allowance :</label><?php echo $rowsal['emp_tBouns']; ?>
                                                    <input type="hidden" step="0.01" name="bonus"  value="<?php echo $rowsal['emp_tBouns']; ?>" readonly="" id="bonus" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Medical Allowance" autocomplete="off" required>
                                        </div>
                               </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="la_sty">Advance Bonus:</label><?php echo $rowsal['emp_tVehicle_maintenance1']; ?>
                                    <input type="hidden" step="0.01" name="vehicle1"  value="<?php echo $rowsal['emp_tVehicle_maintenance1']; ?>" readonly="" id="vehicle1" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="la_sty">Insurance:</label><?php echo $rowsal['emp_tVehicle_maintenance2']; ?>
                                    <input type="hidden" step="0.01" name="vehicle2"  value="<?php echo $rowsal['emp_tVehicle_maintenance2']; ?>" readonly="" id="vehicle2" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="la_sty">Other Allowance:</label><?php echo $rowsal['emp_tVehicle_maintenance']; ?>
                                    <input type="hidden" step="0.01" name="vehicle"  value="<?php echo $rowsal['emp_tVehicle_maintenance']; ?>" readonly="" id="vehicle" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
                                </div>
                            </div>
                             <div class="col-md-3">
                                    <div class="form-group">
                                            <label class="la_sty">Compensatory Allowance:</label><?php echo $rowsal['emp_tCompensatory']; ?>
                                            <input type="hidden" step="0.01" name="emp_tCompensatory"  value="<?php echo $rowsal['emp_tCompensatory']; ?>" readonly="" id="emp_tCompensatory" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Compensatory" >
                                    </div>
                            </div>
                             <div class="col-md-3">
                                <div class="form-group">
								<label  class="la_sty">No Paid Leaves :</label>
                                <?php
                                  $total_sal =$rowsal['b_salary']+$hr_val1+$rowsal['ta']+$eall+ $rowsal['emp_tBouns']+$rowsal['emp_tVehicle_maintenance']+$rowsal['emp_tVehicle_maintenance1']+$rowsal['emp_tVehicle_maintenance2']+$rowsal['emp_tCompensatory'];
                                       $basicSalary_1 =$rowsal['b_salary'];          
                         $sal_pf=$pf_net_val=0;
                        $re_days=0; 
        //$emp_id = $rowtrans['sno'];
        $cl = $pl = $sl = $lwp = $pal = $mal =0;
        $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr =0;
                                                                
        $qrytran_2="select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
			 //echo $qrytran_2; 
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
																	
																	
//                                                                   echo "RR<pre>".$month_work_hour."-".$total_hr."-".$total_leave_hr."*".$work_hour."</pre>RR";
//                                                                    echo "<br><br>";
			
       $working_hr_diff = $month_work_hour-$total_hr-$total_leave_hr*$work_hour;
        $wk_diff_day = $working_hr_diff*60/$work_min1;
        
        if($wk_diff_day<0){
            $wk_diff_day=0;
        }
        if($atten_set =='No'){
             $wk_diff_day=0;
             $total_lv=0;
        }
        $tot_val =-1*$total_lv+$wk_diff_day;
        $tot_val = ($tot_val+$dayWithoutPay);
        //$tot_val = $tot_val;
		echo round($tot_val,1);
?> 
<input type="hidden" step="0.01" max="31" name="nnpl" id="nnpl" class="form-control no-border-radius" placeholder="Number of No Paid Leaves" onkeyup="divide();multiply();sum();subtract();" value="<?php echo $tot_val; //$abbe; ?>" autocomplete="off" required>
			    					</div>
                          </div>
                           <?php if($atten_set =='Yes'){?>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label  class="la_sty">Total Company Hrs. :</label> 
                                    <?php echo $month_work_hour;?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label  class="la_sty">Total Employee Hrs. :</label> 
                                    <?php echo $total_hr;?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label  class="la_sty">Non Working Days :</label> 
                                    <?php echo round(($wk_diff_day+$dayWithoutPay),1);?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label  class="la_sty">Paid Days :</label> 
                                    <?php echo round(($total_sun),1);?>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                           <?php } ?>
                            <!--<div class="col-md-3">
                                <div class="form-group">
										<label>Select Date</label>-->
                                        <?php
                                            if(isset($_POST['months'])){
                                                $sel_date = date($_POST['years'].'-'.$_POST['months'].'-d', strtotime('last day of last month'));
                                            } else {
                                                $sel_date = date('Y-m-d');
                                            }
                                        ?>


			    						<input type="hidden" name="p_date" id="s_date_id" class="form-control no-border-radius" value="<?=$sel_date; ?>" placeholder="Select Date" autocomplete="off" required >
			    					<!--</div>
                                 </div>-->
                             
                    
                              <div class="col-md-3">
                                <div class="form-group">
										<label>Incentive</label>
                                        <input type="number" step="0.01" name="incentive" value="<?php if($incentive>0){ echo $incentive; } ?>" id="incentive" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Incentive" autocomplete="off" required>
			    					</div>
                              </div>  <!-----Span-->
                             
								
                       
                    
                                <!-----Span-->
                              
									
                          
                            
                                   <!-----Span-->   
                            
                            
                    
                              <div class="col-md-3">
                                <div class="form-group">
										<label>Performance Sharing Scheme</label>
			    						<input type="number" step="0.01" name="pss"  value="<?php echo $pss;?>" id="pss" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Performance Sharing Scheme" autocomplete="off" required>
			    					</div>
                               </div>  <!-----Span-->
									
							                 <div class="col-md-3">
                                <div class="form-group">
										<label>Arrears</label>
			    						<input type="number" step="0.01"  value="<?php echo $arrears;?>" name="arrears" id="arrears" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Arrears" autocomplete="off" required>
			    					</div>
                                </div>  <!-----Span-->  
                   
                                  
                                <!-----Span-->
                              
                               <!--<div class="col-md-3">
                                <div class="form-group">-->
                                    <?php
                                    /*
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
                                                }}
//                                                if($rowsal['b_salary']>0){
//                                                $pfCond =  $rowsal['pf_condition'];
//                                                if($pfCond == 'pfCond1') {
//                                                    $sal_pf =  $rowsal['b_salary']*$pf_per/100;
//                                                    if($sal_pf>1800){
//                                                       $sal_pf = 1800; 
//                                                    }
//                                                }else{
//                                                   $sal_pf =  $rowsal['b_salary']*$pf_per/100; 
//                                                }
//                                                }
//                                                                                 $rowsal['b_salary'];
*/

$pf_net_val = "0";
                                                ?>
                                                <!--<label>PF Deduction</label> -->
                                                
                                                <input type="hidden" step="0.01" max="100"  value="<?php echo $pf_net_val;?>" name="pf" id="pf" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="PF Deduction %" autocomplete="off" readonly="">
			    					<!--</div>
                              </div>-->
						 <!--<div class="col-md-3">
                                <div class="form-group">
										<label>ESI Deduction</label>-->
                                                        <?php
                                                       
                  $e_esi_setting =$rowsal['e_esi_setting'];
//                                                         echo "<pre>".$basicSalary_1."+".$hr_val_12."+".$tBouns."+".$tVehicle_maintenance."+".$tCompensatory."+".$ea."+".$ta."</pre>";
                                                        
                    $esi_net_val=0;
//                                                        echo $esi_condition;
//                                                        echo "KKR ".$esi_per;
//                                                        echo "KKR ".$total_sal;
                                                        
                                                      
//                                                        echo "LLR ".$basicSalary_1;
        if($e_esi_setting == 'Yes')  {
       if($esi_setting == 'Yes') {
//                                                                    $esi_max_d = $esi/12;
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
//                                                        if($rowsal['total_sal']>0){
//                                                        $esi_max_d = $esi/12;
//                                                        $esi_val =$rowsal['total_sal']*$esi_per/100;
//                                                            if($esi_max_d>$esi_val){
//                                                                $esi_net_val =$esi_val;
//                                                            }else{
//                                                                $esi_net_val =$esi_max_d;
//                                                            }
//                                                        }
                                                ?>
      <input type="hidden" step="0.01" name="esi"  value="<?php echo $esi_net_val; ?>" id="esi" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" autocomplete="off" placeholder="ESI Deduction" readonly="">
  					<!---</div>
                                           </div> -->  <!-----Span-->
                   
              
                            
                            
                            	 <div class="col-md-3">
                                <div class="form-group">
                                     <?php 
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
//                                                         echo $total_gross = $rowsal['total_sal']*12; //echo"KKR :";
                            $tBouns =sprintf ("%.2f", $rowsal['emp_tBouns']);
                    $tVehicle_maintenance =sprintf ("%.2f", $rowsal['emp_tVehicle_maintenance']);
                    $tVehicle_maintenance1 =sprintf ("%.2f", $rowsal['emp_tVehicle_maintenance1']);
                    $tVehicle_maintenance2 =sprintf ("%.2f", $rowsal['emp_tVehicle_maintenance2']);
                    $tCompensatory =sprintf ("%.2f", $rowsal['emp_tCompensatory']);
                    $hra =$rowsal['hra'];//$_POST['empname'];
                    $ta =$rowsal['ta'];
                    if($edu_all_type == '0'){
                        $ea =$basicSalary_1*$rowsal['ea']/100;
                      } else {
                        $ea = $rowsal['ea'];
                      }
                    
                    $ea =sprintf ("%.2f", $ea);
//                                                        echo "<pre>$basicSalary_1 KKR1 $con_d_q1 KKR2 $tBouns KKR3 $tVehicle_maintenance KKR4 $tCompensatory KKR5 $ea KKR6 $ta KKR</pre>";
               $total_sal =$basicSalary_1+$con_d_q1+$tBouns+$tVehicle_maintenance+$tVehicle_maintenance1+$tVehicle_maintenance2+$tCompensatory+$ea+$ta;
              $total_gross =  $total_sal*12;  
            $hr_80c=  min(array($total_80c,$max_c));    
            $hr_80d=  min(array($total_80d,$max_d));    
            $hr_80d1=  min(array($total_80d1,$max_d1)); 
             $hr_80ee=  min(array($total_80ee,$max_ee));   
//           echo "<pre>$hr_80c KKR1 $hr_80d KKR2 $hr_80d1 KKR3 $hr_val </pre>";
             $to_val_e= $hr_80c+$hr_80d+$hr_80d1+$hr_80ee+$hr_val+$annual_de;
//           echo "RRW";
             $total_g_Va = $total_gross-$to_val_e;                                           
//           $tds_max_val=$total_g_Va-250000;                                                          
                                                      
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
//                                            echo $tds_net_val; echo "KKR";
//                                           echo  $education_css_val ;//=$tds_net_val*$education_css/100; 
//                                            $education_css_val = sprintf ("%.2f", $education_css_val );
                                            $net_tds_net = $tds_net_val+$education_css_val;
//                                            echo $tds_time;
                                           $net_tds_net = $net_tds_net/$tds_time;
                                            $net_tds_net = sprintf ("%.2f", $net_tds_net );
                                          }
                                        ?>
										<label>TDS / Tax Deduction  </label>

                    
										<?php if($rowsal['p_type'] == 'Contract'){ ?>
											<!--
                      <input type="number" step="0.01" max="100"  value="<?php echo ($rowsal['tds_percentage']/100)*$rowsal['total_sal']; ?>" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                      -->
                      
											<input type="number" step="0.01" max="100"  value="0" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                    
										<?php } else { ?>
                      
											<input type="number" step="0.01" max="100"  value="<?php echo $net_tds_net; ?>" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                      
										<?php } ?>
			    					</div>
                                       </div>  <!-----Span-->
                                     
									 <div class="col-md-3">
                                <div class="form-group">
										<label>Other Deduction <?php // echo sprintf ("%.2f", $annual_de/12);?></label>
                                        <input type="number" step="0.01" name="other"  value="<?php echo $other_deduction; ?>" id="other" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Other Deduction" autocomplete="off" >
			    					</div>
                           </div>  <!-----Span-->
                  
                            
                                 <!-----Span-->
                            
                                  <div class="col-md-3">
                                <div class="form-group">
										<label>No Paid Leaves Deduction</label>
			    						<input type="text" name="npl" id="npl" class="form-control no-border-radius" readonly="true" autocomplete="off" placeholder="No Paid Leaves Deduction" required>
			    					</div>
                              </div>  <!-----Span-->   
                            
                            
                              <div class="col-md-3">
                                <div class="form-group">
										<label>Net Salary Before Deductions</label>
			    						<input type="text" name="nsbd" id="nsbd" class="form-control no-border-radius" readonly="true" placeholder="Net Salary Before Deductions" required>
			    					</div>
					 </div>  <!-----Span-->		
                             
                                         
                            <!--<div class="col-md-3">
                                <div class="form-group">
										<label>Total Deduction</label>-->
			    						<input type="hidden" name="total_d" id="total_d" class="form-control no-border-radius" readonly="true" placeholder="Total deduction" required>
                                <!---</div>
								      </div> --> <!-----Span-->
                  
									<!---<div class="col-md-3">
                                <div class="form-group">
										<label>Net Payable Salary</label>-->
			    						<input type="hidden" name="nsc" id="nsc" class="form-control no-border-radius" readonly="true" placeholder="Net Payable Salary" required>
			    					<!---</div>
								      </div> -->  <!-----Span-->
                     <!----Row--->  	
									
<!--									<div class="row">
									<div class="col-md-6">
                                <div class="form-group">
									<label>Select Account Type</label>
									<select name="acc_t" id="acc_t" class="form-control no-border-radius" placeholder="Select Account Type" onchange="showUser(this.value)" required><option value="">-- Select Account Type --</option><option value="14">Expenses</option><option value="15">Other Expenses</option><?php echo $acc_t ?></select>
			    					</div>
			    				  </div>  ---Span
			    				
									<div class="col-md-6">
                                <div class="form-group">
									<label>Select Account Name</label>
			    						<select name="acc_n" id="acc_n" class="form-control no-border-radius" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
									</div>
									</div>  ---Span
                         </div>  --Row-  -->
                   
									
<!--									<hr style="margin:0px auto 15px;">
									<div class="row">-->
<div class="col-md-3" style="display:none;">
                                                                                            <input type="hidden" name="acc_t" value="14" />
                                                        <input type="hidden" name="acc_n" value="Salaries and Wages" />
                                <div class="form-group">
										<label>PF, TDS/TAX, ESI Total amount</label>
			    						<input type="text" name="pte" id="pte" class="form-control no-border-radius" readonly="true" placeholder="PF, TDS/TAX, ESI Total amount" required>
			    							</div>
                               		</div>  <!-----Span-->
                        
<!--							<div class="col-md-6">
                                <div class="form-group">
										<label class="control-label"> Account Type for PF, TDS/TAX, ESI</label>
										
			                <select name="acc_tt" id="acc_tt" class="form-control no-border-radius" placeholder="Select Account Type" onchange="showTax(this.value)" required><option value="">-- Select Account Type --</option><option value="8">Current Liabilities</option><option value="9">Non Current Liabilities</option><option value="1">Not Applicable</option><?php echo $acc_t ?></select>
			    					</div>
                               		</div>  ---Span
                                          
									
						<div class="col-md-6">
                                <div class="form-group">
										<label class="control-label"> Account Name for PF, TDS/TAX, ESI</label>
										
			                <select name="acc_nt" id="acc_nt" class="form-control no-border-radius" placeholder="Select Account Name" required><option value="">-- Select Account Name--</option><?php echo $acc_n ?></select>
			    					</div>
									</div>    ---Span-->
                                        <!--</div>  --Row--->  
                      
									<!--<hr style="margin:0px auto 15px;">-->
									<!--<div class="row">-->  
                                                <div class="col-md-3" style="display:none;">
                                                        <input type="hidden" name="acc_tt" value="8" />
                                                        <input type="hidden" name="acc_nt" value="Payroll liabilities" />
                                <div class="form-group">
										<label>Remark</label>
			    						<input type="text" name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark">
			    					</div>
			    				</div>  <!-----Span-->
                         </div>  <!----Row---> 
                   
                         <?php if($rowsal['name']) {?>
                            <div class="form-actions right" style="text-align:right;">
							<input type="submit" name="submit" value="Prepare Salary" class="btn blue no-border-radius">                       
                            <input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
                            </div>
                         <?php } ?>
						<!---			
							<div class="form-group col-xs-2 col-sm-2 col-md-2  col-md-offset-4">		    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
							<div class="form-group col-xs-2 col-sm-2 col-md-2">		    			
			    			<input type="submit" name="submit" value="Prepare Salary" class="btn btn-primary btn-block">
							</div>
								-->	
								
			    		
			    	</div></form>
	    		</div>
    		</div>
			
    	</div>

    </div>
           
                </section>
	</div>
            <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#e_date_id').datepick();
});
</script>
      <?php include_once("footer.php"); ?>   
                    
<!-- <script>
$(function() {
$('.monthYearPicker').datepicker( {
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    onClose: function(dateText, inst) { 
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1));
    }
});
});
</script> -->
<!--   <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#s_date_id').datepick(); 
});
</script> -->
  </body>
</html>
<?php
}
	 ?>


