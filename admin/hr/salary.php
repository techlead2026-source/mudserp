<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Payroll Management/Salary List', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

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


	 $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	 
//	 $qrytra="select * from employee where company='".$_SESSION['company']."'";
	    $qrytra="select * from salary where company='".$_SESSION['company']."'  GROUP BY name ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
	    $ecode='';
      while($rst = mysql_fetch_assoc($rstr)){
		    $ecode.='<option value="'.$rst['code'].'">'.$rst['code'].'</option>';
      }

      $qrytra="select eid, name from employee where status != 'Resigned' AND status != 'Terminated' AND status != '' AND  company='".$_SESSION['company']."'  GROUP BY name ORDER BY name ASC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
      while($rst = mysql_fetch_assoc($rstr)){
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
	  
	    $qry_emp = "select sno from employee where status='Resigned' and company= '".$_SESSION['company']."'";
$rs_emp = mysqli_query($conn,$qry_emp);
while($row_emp = mysqli_fetch_assoc($rs_emp)){
	$emp_sno = $row_emp['sno'];
$qry_update = "update salary set is_resigned ='1' where emp_sno = '$emp_sno'";
mysqli_query($conn,$qry_update);
}

	 
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		if(isset($_GET['e_date'])){
		  $e_date = date('Y-m-d',strtotime($_GET['e_date']));
    } else {
		  $e_date = date('Y-m-d');
		}
// if(isset($_GET['search']))
//   {
// 	  $aaa="where date between '".$s_date."' and '".$e_date."' and name like '%".$_GET['userid']."%' and sno like '%".$_GET['sid']."%' and company='".$_SESSION['company']."' and b_id=0";
	  
//   }
//   else {
// 	  $aaa="where company='".$_SESSION['company']."' and b_id=0";
	
//   }
if (isset($_GET['search']))
{
    if (!empty($_GET['month'])) {
        $data['month_get'] = $_GET['month'];
        $month = $_GET['month'];
    } else {
        $data['month_get'] = date('m', strtotime("-1 month"));
        $month = date('m', strtotime("-1 month"));
    }

    if (!empty($_GET['year'])) {
        $data['year_get'] = $_GET['year'];
        $year = $_GET['year'];
    } else {
        $data['year_get'] = date('Y');
        $year = date('Y');
    }

    $emp_snos = array();

    if (isset($_GET['company_name']) && $_GET['company_name'] != '') {
        $query4 = "SELECT sno FROM employee
                   WHERE company_name = '" . $_GET['company_name'] . "'
                   AND company = '" . $_SESSION['company'] . "'";

        $result4 = mysqli_query($conn, $query4);

        while ($row4 = mysqli_fetch_assoc($result4)) {
            $emp_snos[] = $row4['sno'];
        }
    }

    $aaa = "WHERE MONTH(`date`) = '".$month."'
            AND YEAR(`date`) = '".$year."'
            AND name LIKE '%".$_GET['userid']."%'
            AND sno LIKE '%".$_GET['sid']."%'
            AND company = '".$_SESSION['company']."'
            AND b_id = 0";

    if (!empty($emp_snos)) {
        $aaa .= " AND emp_sno IN (" . implode(',', array_map('intval', $emp_snos)) . ")";
    }
}
else
{
    $month = date('m', strtotime("-1 month"));

    if ($month == '12') {
        $year = date("Y", strtotime("-1 year"));
    } else {
        $year = date('Y');
    }

    $aaa = "WHERE company = '".$_SESSION['company']."'
            AND b_id = 0
            AND MONTH(`date`) = '".$month."'
            AND YEAR(`date`) = '".$year."'";
}

  

 ?>

<style>
  .nav_salary li a:hover{
    background-color: #337ab7 !important;
    color: #fff !important;
  }
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
			<li class="active">View and Print Salary Slip</li>
          </ol>
        </section>
		
        <section class="content-header">
          <h1>View and Print Salary Slip</h1>
            <ul class="nav navbar-nav navbar-right nav_salary">    
                <li class="">
                    <a href="salary_add.php?p=1" class="dow-btn" data-toggle="tooltip" data-placement="bottom" title="Prepair Slary"><i class="fa fa-plus"></i></a>
                </li>

                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="export_salary_daily.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="sid" value="<?php echo $_GET['sid']; ?>">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="month" value="<?php echo $_GET['month']; ?>">
                        <input type="hidden" name="year" value="<?php echo $_GET['year']; ?>">
                        <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR" data-toggle="tooltip" data-placement="bottom" title="Download Daily Wages Salary"><i class="fa fa-download"></i></button>
                    </form>
                </li>

                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="POST" action="export_salary_new.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="aaa" value="<?php echo $aaa?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"  data-toggle="tooltip" data-placement="top" title="Download Salary"><i class="fa fa-download"></i></button>
                    </form>
                </li>
				
				<li class="">
                    <form role="form" method="POST" action="export_salary_data.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="aaa" value="<?php echo $aaa?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"  data-toggle="tooltip" data-placement="top" title="Salary Bank Detail"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
            </ul>
        </section>
        <!--
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                      <a href="salary.php?p=1">Prepared Salaries</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
		-->
          <div class="container-fluid">
            <div class="row">

            <?php
                

                

            ?>

                <!--puc logs-->
                <div id="pur-logs">
                  
                  <div class="col-md-12 col-sm-12">
                    <div class="bill-form extpad">
                      <form class="form-body" method="get" action="salary.php?p=1">
                        <div class="col-md-2 no-padding">
                          <div class="form-group mar-zero">
                            <input type="hidden" name="p" value="1">
								<!--  <select name="sid" id="sid" class="form-control">
									<option value="%%">Select Employee Name</option><?php // echo $employee ?>
								</select>-->
							<input type="text" name="sid" id="sid" class="form-control" placeholder="Enter Salary ID">
                          </div>
                        </div> 
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="hidden" name="p" value="1">
                            <select name="userid" id="userid" class="form-control select2"><option value="%%">Select Employee Name</option><?php echo $employee ?></select>
			  </div>
                        </div>
						
						<div class="col-md-2  no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="company_name">
									<?php echo fetchCompanyDropdown(); ?>
								</select>
                            </div>
                        </div>
						
                       <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                          <select class="form-control form-control-sm select2" name="month">
                                <option value="">--Select Month--</option>
                                <option <?php if($_GET['month'] == '01'){ echo "selected"; } ?> value="01">January</option>
                                <option <?php if($_GET['month'] == '02'){ echo "selected"; } ?> value="02">February</option>
                                <option <?php if($_GET['month'] == '03'){ echo "selected"; } ?> value="03">March</option>
                                <option <?php if($_GET['month'] == '04'){ echo "selected"; } ?> value="04">April</option>
                                <option <?php if($_GET['month'] == '05'){ echo "selected"; } ?> value="05">May</option>
                                <option <?php if($_GET['month'] == '06'){ echo "selected"; } ?> value="06">June</option>
                                <option <?php if($_GET['month'] == '07'){ echo "selected"; } ?> value="07">July</option>
                                <option <?php if($_GET['month'] == '08'){ echo "selected"; } ?> value="08">August</option>
                                <option <?php if($_GET['month'] == '09'){ echo "selected"; } ?> value="09">September</option>
                                <option <?php if($_GET['month'] == '10'){ echo "selected"; } ?> value="10">October</option>
                                <option <?php if($_GET['month'] == '11'){ echo "selected"; } ?> value="11">November</option>
                                <option <?php if($_GET['month'] == '12'){ echo "selected"; } ?> value="12">December</option>
                              </select>
                            <!-- <input type="text" name="s_date" id="s_date_id" class="form-control" placeholder="Select Start Date"> -->
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <select class="form-control form-control-sm select2" name="year">
                              <option value="">--Select Year--</option>
                              <?php
                                $year = date('Y');
                                for ($x = $year; $x > ($year-10); $x--) { ?>
                                  <option <?php if($_GET['year'] == $x){ echo "selected"; } ?> value="<?=$x;?>"><?=$x;?></option>
                                <?php }
                              ?>
                            </select>
                            <!-- <input type="text" name="e_date" id="e_date_id" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date"> -->
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <button type="submit" name="search" class="btn btn-primary btn-block no-border-radius" value="Search">Search</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                 
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          View and Print Salary Slip
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                            <thead>
                              <tr>
                                <th>Salary ID</th>
                                <th>Employee Name</th>
                                <th>Employee Company</th>
                                <th>Designation</th>
                                <th>Date</th>
                                <th>Basic Sal</th> 
                                <th>HRA</th>
                                <th>Edu. Allw.</th>
                                <th>Transp.Allw.</th>
                                <th>Salary Slip</th>
                                <th>Type</th>
                                <th>Created Date</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                            
<?php

$qrytrans="select * from salary $aaa  order by date DESC";
$result1=  mysql_query($qrytrans);          
$a = mysql_num_rows($result1);
$max= ceil($a/15);
if (isset($_GET['p']))
   { 
    if ($_GET['p']<1)
        { $p=1; }
        else{
    $p= $_REQUEST['p']; }}
else
   { $p=1; }

if ($p>=$max)
   { if ($p==1)
        { $q=$r=1; }
        
     else
        { $q= $p-1;
          $r= $p;
		}
   }
elseif ($p=="1") 
       { $q= $p;
         $r= $p;
       } 
else 
   { $q= $p-1;
     $r= $p;
   }

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select * from salary $aaa  order by sno DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{

  


    $qry_exp="select sno, p_type,designation,company_name from employee where name='".$rowtrans['name']."' and company='".$_SESSION['company']."'";
	$rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
	$row_exp=mysql_fetch_array($rs_exp);
	
	
    $qry_expenses = "select salary_id from emp_expenses where salary_id ='".$rowtrans['sno']."' and company='".$_SESSION['company']."'";
	$rs_expenses = mysql_query($qry_expenses) or die(mysql_error($db));
	$num_expenses = mysql_num_rows($rs_expenses);
	
		
    echo"<tr><td>".$rowtrans['sno']."</td>
	<td><a data-toggle='modal' href='sal_details.php?id=".$row_exp['sno']."' data-target='#myModalSal' data-backdrop='static' data-keyboard='false'>".$rowtrans['name']."</a></td>
	<td>".$row_exp['company_name']."</td>
	<td>".$row_exp['designation']."</td>
	<td>".date('d-m-Y',strtotime($rowtrans['date']))."</td>";
    ?>
    <td>
      <?php 
        echo $rowtrans['basic'];
        if($row_exp['p_type'] == 'DailyWages'){
          echo "/Hour";
        }
      ?>
    </td>
    <?php

    echo "<td>".$rowtrans['hra']."</td>";
    echo "<td>".$rowtrans['ea']."</td>";
    echo "<td>".$rowtrans['ta']."</td>";
    //echo "<td>".$rowtrans['pf']."</td>";
    //echo "<td>".$rowtrans['esi']."</td>";
    if($row_exp['p_type'] == 'DailyWages'){
      echo "<td><a href=salaryslipdaily.php?sno=".$rowtrans['sno']." target='_blank'>Print Slip</a></td>";
    } else {
      echo "<td><a href=salaryslip.php?sno=".$rowtrans['sno']." target='_blank'>Print Slip</a></td>";
    } 
//	echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
	echo"<td>".$rowtrans['sal_gen']."</td>";
	echo"<td>".date('d-m-Y',strtotime($rowtrans['created_at']))."</td>";
        echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='view_salary.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
        echo" <a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' href='dlt_salary.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='Delete'><i class='fa fa-remove'></i></a>";
		
		if($num_expenses == 0){
			echo '<a style="margin-right:5px;"
				class="btn btn-default btn-xs pushExpense"
				href="javascript:void(0)"
				data-id="'.$rowtrans['sno'].'"
				title="Push to Expense">
				<i class="fa fa-upload"></i>
			  </a>';
		}
        echo"</td>";
		echo "</tr>";
    
    $i++;
}


?>
                            </tbody>
                          </table>
                        
                        </div>
<!-- Modal for salary details-->
     <div class="modal fade" id="myModalSal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm" style="position:fixed; top:0; right:20px;">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->
                          <!-- Pagination code starts-->
                                                          <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                          <!-- Pagination code ends -->
                      </div>
                        
                    </div>
                  
                  </div>
                </div>
              </div>
          </div>
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
<script>
$(document).on('click', '.pushExpense', function () {

    var id = $(this).data('id');

    $.ajax({
        url: 'push_to_expense.php',
        type: 'GET',
        data: {
            id: id,
            p: '<?php echo isset($_REQUEST["p"]) ? $_REQUEST["p"] : ""; ?>'
        },
        success: function(response) {

            // Optional: show success message
            alert('Successfully pushed to expense');

            // Reload same page with current filters
            location.reload();
        },
        error: function() {
            alert('Something went wrong');
        }
    });

});
</script>

 <?php include_once("footer.php"); ?> 
 <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
<div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
    <?php
} //end of check login if condition
?>
