<!DOCTYPE html>
<?php
include_once "chklogin.php";
if ($val == 1) {


// print_r($_SESSION);
// die;
       visited($_SERVER['REMOTE_ADDR'], 'Visited:MIS Report Management/Monthly Traffic Light Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	
	$company_id = $_SESSION['company_id'];

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include_once "head.php"; /*----------*/
    /*-------------*/ include_once "header.php"; /*----------*/
    /*-------------*/ include_once "sidebar.php"; /*----------*/
    //==============================================================//

function getDynamicMarks($kpi_id, $percentage, $company_id) {
    global $conn;
	$percentage = (int)$percentage;

    // 1️⃣ First try with company_id of the user
     $sql = "SELECT * FROM kpi_employee_score 
            WHERE kpi_id='$kpi_id' 
            AND company_id='$company_id'";
    $res = mysqli_query($conn, $sql);

    // If found rows, use them
    if (mysqli_num_rows($res) == 0) {
        // 2️⃣ Fallback: Try with company_id = 0
        $sql = "SELECT * FROM kpi_employee_score 
                WHERE kpi_id='$kpi_id' 
                AND company_id='0'";
        $res = mysqli_query($conn, $sql);
    }

    $marks = 0;

    while ($row = mysqli_fetch_assoc($res)) {

        $from = floatval($row['from_per']);
        $to   = floatval($row['to_per']);

        // blank or null = open ended range
        if ($row['to_per'] === "" || $row['to_per'] === null) {
            if ($percentage >= $from) {
                $marks = $row['marks'];
            }
        } else {
            if ($percentage >= $from && $percentage <= $to) {
                $marks = $row['marks'];
            }
        }
    }

    return $marks;
}




    ?>
	
<style>
.tooltip-custom {
  position: relative;
  display: inline-block;
  cursor: pointer;
  z-index: 1000;
}

.tooltip-custom .tooltip-text {
  visibility: hidden;
  width: 260px;
  background-color: #343a40;
  color: #fff;
  text-align: left;
  padding: 8px 10px;
  border-radius: 6px;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  opacity: 0;
  transition: opacity 0.3s;
  font-size: 14px;
  line-height: 1.4;
  white-space: nowrap;
}

/* Default: tooltip appears above */
.tooltip-custom .tooltip-text {
  bottom: 100%;
  margin-bottom: 8px;
}

/* First row special: tooltip appears below */
tr:first-child .tooltip-custom .tooltip-text {
  top: 100%;
  bottom: auto;
  margin-top: 8px;
}

.tooltip-custom:hover .tooltip-text {
  visibility: visible;
  opacity: 1;
}

.tooltip-custom .tooltip-text::after {
  content: '';
  position: absolute;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
}

/* Arrow above default (for rows except first) */
.tooltip-custom .tooltip-text::after {
  top: 100%;
  border-color: #343a40 transparent transparent transparent;
}

/* Arrow below for first row */
tr:first-child .tooltip-custom .tooltip-text::after {
  top: auto;
  bottom: 100%;
  border-color: transparent transparent #343a40 transparent;
}
</style>
<style>
.m_dev{
		float:right; 
		width:270px
	}
@media only screen and (max-width: 768px) {
	.search_icon {
		right: 85px;
	}
	.md_dvice{
	margin-top:50px;
	}
	.m_dev{
		float:right; 
		width:100%
	}
}
</style>
<?php 
 // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);
if(isset($_GET['search'])){
	       visited($_SERVER['REMOTE_ADDR'], 'Searched:MIS Report Management/Searched Monthly Traffic Light ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    $month = $_GET['select_month'];
    $select_year = $_GET['select_year'];
    $currentMonthStarts = "$select_year-$month-01";
		$currentMonthStarts1 = "$select_year-$month-01";
    $date = new DateTime("$select_year-$month-01");
    $date->modify('last day of this month');
    $currentMonthEnds = $date->format('Y-m-d');
} else {
    $currentMonthStarts = date('Y-m-01');
    $currentMonthStarts1 = date('1970-01-01');
    $date = new DateTime(date('Y-m-01'));
    $date->modify('last day of this month');
    $currentMonthEnds = $date->format('Y-m-d');
}

function generateYearOptions($startYear = 2015, $selectedYear = null) {
    $currentYear = date('Y');
    
    // If no selected year is passed, default to current year
    if ($selectedYear === null) {
        $selectedYear = $currentYear;
    }

    $options = "<option value=''>Please Select Years</option>\n";
    for ($year = $currentYear; $year >= $startYear; $year--) {
        $selected = ($year == $selectedYear) ? "selected" : "";
        $options .= "<option value='$year' $selected>$year</option>\n";
    }
    return $options;
}
?>
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"></li>
        </ol>
    </section>

	
	
        <section class="content-header md_dvice">
		<div class="row">
         	<div class="col-md-5 col-sm-12 col-xs-12">
            <h1 style="float:left;">Monthly Traffic Light</h1>
			
		 </div>
		 

		
		

		</div>
        </section>

		
		
		
		
		    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12"id="hideshow">
                    
                    <form class="mart15" method="get" action="traffic_light.php">
                        <input type="hidden" name="p" value="<?= $_GET["p"] ?>">
                        
  
  
         <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select class="form-control no-border-radius select2" name="select_emp" required>
    <option value="">--Search By Employee--</option>

    <?php 
    $selected_emp = isset($_GET['select_emp']) ? $_GET['select_emp'] : '';

    $qry_user_sel  = "SELECT * FROM user 
                      WHERE company_id = '".$_SESSION['company_id']."' 
                      AND user_status='Active' 
                      ORDER BY display_username";
    
    $rs_user_sel = mysqli_query($conn, $qry_user_sel);

    while($row_user = mysqli_fetch_assoc($rs_user_sel)){
    ?>
        <option value="<?php echo $row_user['sno']; ?>" 
            <?php if($selected_emp == $row_user['sno']) echo 'selected'; ?>>
            <?php echo $row_user['display_username']; ?>
        </option>
    <?php
    }
    ?>								 
</select>
                            </div>
                        </div>
						
						
                     <div class="col-md-2 no-padding-left">
    <div class="form-group">
        <select class="form-control no-border-radius" name="select_month" required>
            <option value=""> - Select Month - </option>

            <?php $selected_month = isset($_GET['select_month']) ? $_GET['select_month'] : ''; ?>

            <option value="01" <?php if($selected_month == '01') echo 'selected'; ?>>January</option>
            <option value="02" <?php if($selected_month == '02') echo 'selected'; ?>>February</option>
            <option value="03" <?php if($selected_month == '03') echo 'selected'; ?>>March</option>
            <option value="04" <?php if($selected_month == '04') echo 'selected'; ?>>April</option>
            <option value="05" <?php if($selected_month == '05') echo 'selected'; ?>>May</option>
            <option value="06" <?php if($selected_month == '06') echo 'selected'; ?>>June</option>
            <option value="07" <?php if($selected_month == '07') echo 'selected'; ?>>July</option>
            <option value="08" <?php if($selected_month == '08') echo 'selected'; ?>>August</option>
            <option value="09" <?php if($selected_month == '09') echo 'selected'; ?>>September</option>
            <option value="10" <?php if($selected_month == '10') echo 'selected'; ?>>October</option>
            <option value="11" <?php if($selected_month == '11') echo 'selected'; ?>>November</option>
            <option value="12" <?php if($selected_month == '12') echo 'selected'; ?>>December</option>
        </select>
    </div>
</div>



					<div class="col-md-2 no-padding-left">
						<div class="form-group">
							<select name="select_year" class="form-control" style="" required>
							
							 	<?php
$selected = isset($_GET['select_year']) ? $_GET['select_year'] : null;
?>
							 <?php echo generateYearOptions(2015, $selected); ?>
							</select>
						</div>
					</div>
                       
                        
                        
						
						
                        
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="search">Search</button>
                            
                
                       
     
        </div>
        </div>
		</form>
		
		<?php 
		if($_SESSION['level']=='admin' || $_SESSION['level']=='admin_right'){
		?>
		<!-- <form role="form" method="get" action="traffic_light_pdf.php" style="float:right; margin-right:0px;" target="_blank">
		 <input type="hidden" value="<?php echo $_GET['select_year']?>" name="select_year">
		 <input type="hidden" value="<?php echo $_GET['select_month']?>" name="select_month">  
                        <button type="submit" name="submit" class="dow-btn"  value="Export CDR"><i class="fa fa-file-pdf-o" style="font-size:32px;color:white"></i></button>
                    </form>-->
		<?php } ?>
                </div>
				
            </div>
        </div>
    </section>

    
   
    




  


		<style>
						/* Default behavior for larger devices */
.box-body.table-scrollable {
    white-space: normal;
}

/* Apply white-space: nowrap on small devices */
@media (max-width: 768px) {
    .box-body.table-scrollable {
        white-space: nowrap;
    }
}

						</style>
						
					


						
    <div class="clearfix"></div>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-top: 25px;">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>

                            <h3 class="box-title">Monthly Traffic Light of <?php echo $month = date('F', strtotime($currentMonthStarts)); ?></h3>
                            
                        </div>
						
                        <!-- /.box-header -->
						
						
                        <div class="box-body table-scrollable " style="overflow-x:scroll;">
						
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Users</th>
                                        <th>Task(25)</th>
                                        <th>Attendace(25)</th>
                                        <th>Service(25)</th>
                                        <th>Sales CRM(25)</th>
										<th style="width:200px">CSAT Score(25)</th>
										<th>Total Marks</th>
										<th>Total(%)</th>
                                        
                                        
                                       
                                        

                                    </tr>
                                </thead>

<tbody class="bg-same">
<?php
$currentMonthStart = $currentMonthStarts;
$currentMonthEnd   = $currentMonthEnds;


$curent_year = date('Y', strtotime($currentMonthStart));
$curent_month = (int)date('m', strtotime($currentMonthStart)); 

$company_id = $_SESSION['company_id'];
$company    = $_SESSION['company'];

$qry_leaves = "
    SELECT COUNT(DISTINCT s_date) AS total_leaves
    FROM `leave`
    WHERE company_id='$company_id'
      AND s_date BETWEEN '$currentMonthStart' AND '$currentMonthEnd'
";
$res_leaves = mysqli_query($conn, $qry_leaves);
$row_leaves = mysqli_fetch_assoc($res_leaves);
$total_leaves = isset($row_leaves['total_leaves']) ? $row_leaves['total_leaves'] : 0;



//total leave till today date 

$qry_leavestilldate = "
    SELECT COUNT(DISTINCT s_date) AS total_leaves
    FROM `leave`
    WHERE company_id='$company_id'
      AND s_date BETWEEN '$currentMonthStart' AND '".date('Y-m-d')."'
";
$res_leavestilldate = mysqli_query($conn, $qry_leavestilldate);
$row_leavestilldate = mysqli_fetch_assoc($res_leavestilldate);
$total_leavestilldate = isset($row_leavestilldate['total_leaves']) ? $row_leavestilldate['total_leaves'] : 0;



$qry_off = "SELECT weekly_off FROM public_settings WHERE company = '$company' LIMIT 1";
$res_off = mysqli_query($conn, $qry_off);
$row_off = mysqli_fetch_assoc($res_off);
$weekly_off_codes = isset($row_off['weekly_off']) ? $row_off['weekly_off'] : '';


function calculateWeeklyOffs($monthStart, $monthEnd, $offCodes) {
    if (empty($offCodes)) return 0;

    $offCodesArr = explode(',', $offCodes);
    $totalOffDays = 0;
    $start = strtotime($monthStart);
    $end = strtotime($monthEnd);

    for ($date = $start; $date <= $end; $date += 86400) {
        $dayOfWeek = date('N', $date); // 1=Mon...7=Sun
        $dayOfMonth = date('j', $date);
        $weekOfMonth = ceil($dayOfMonth / 7);

        // direct weekly offs (like 7 for Sunday, 6 for Saturday)
        if (in_array($dayOfWeek, $offCodesArr)) {
            $totalOffDays++;
        }

        // special conditions for 2nd/4th or 1st/3rd Saturday
        if ($dayOfWeek == 6) {
            if (in_array(8, $offCodesArr) && ($weekOfMonth == 2 || $weekOfMonth == 4)) {
                $totalOffDays++;
            }
            if (in_array(9, $offCodesArr) && ($weekOfMonth == 1 || $weekOfMonth == 3)) {
                $totalOffDays++;
            }
        }
    }
    return $totalOffDays;
}

function calculateWeeklyOffstilldate($monthStart, $monthEnd, $offCodes) {
    if (empty($offCodes)) return 0;

    $offCodesArr = explode(',', $offCodes);
    $totalOffDays = 0;
    $start = strtotime($monthStart);
    $end = strtotime($monthEnd);

    for ($date = $start; $date <= $end; $date += 86400) {
        $dayOfWeek = date('N', $date); // 1=Mon...7=Sun
        $dayOfMonth = date('j', $date);
        $weekOfMonth = ceil($dayOfMonth / 7);

        // ✅ Sunday or other direct weekly off (BUT SKIP SATURDAY HERE!)
        if ($dayOfWeek != 6 && in_array($dayOfWeek, $offCodesArr)) {
            $totalOffDays++;
        }

        // ✅ Special Saturday handling
        if ($dayOfWeek == 6) {
            if (in_array(10, $offCodesArr) && ($weekOfMonth == 1)) $totalOffDays++; // 1st Saturday
            if (in_array(11, $offCodesArr) && ($weekOfMonth == 2)) $totalOffDays++; // 2nd Saturday
            if (in_array(12, $offCodesArr) && ($weekOfMonth == 3)) $totalOffDays++; // 3rd Saturday
            if (in_array(13, $offCodesArr) && ($weekOfMonth == 4)) $totalOffDays++; // 4th Saturday
            if (in_array(14, $offCodesArr) && ($weekOfMonth == 5)) $totalOffDays++; // 5th Saturday
        }
    }
    return $totalOffDays;
}

//total working days of full month 

function calculateWeeklyOfffullmonth($monthStart, $monthEnd, $offCodes) {
    if (empty($offCodes)) return 0;

    $offCodesArr = explode(',', $offCodes);
    $totalOffDays = 0;
    $start = strtotime($monthStart);
    $end = strtotime($monthEnd);

    for ($date = $start; $date <= $end; $date += 86400) {
        $dayOfWeek = date('N', $date); // 1=Mon...7=Sun
        $dayOfMonth = date('j', $date);
        $weekOfMonth = ceil($dayOfMonth / 7);

        // ✅ Sunday or other direct weekly off (BUT SKIP SATURDAY HERE!)
        if ($dayOfWeek != 6 && in_array($dayOfWeek, $offCodesArr)) {
            $totalOffDays++;
        }

        // ✅ Special Saturday handling
        if ($dayOfWeek == 6) {
            if (in_array(10, $offCodesArr) && ($weekOfMonth == 1)) $totalOffDays++; // 1st Saturday
            if (in_array(11, $offCodesArr) && ($weekOfMonth == 2)) $totalOffDays++; // 2nd Saturday
            if (in_array(12, $offCodesArr) && ($weekOfMonth == 3)) $totalOffDays++; // 3rd Saturday
            if (in_array(13, $offCodesArr) && ($weekOfMonth == 4)) $totalOffDays++; // 4th Saturday
            if (in_array(14, $offCodesArr) && ($weekOfMonth == 5)) $totalOffDays++; // 5th Saturday
        }
    }
    return $totalOffDays;
}



 
 
 
 
 //get traffic light conditions 
 
$task_per = 0;
$ticket_per = 0;
$attendance_per = 0;
$conversion_per = 0;

$qry_traf_light_setting = "SELECT * FROM traffic_light_setting WHERE company_id='" . $_SESSION['company_id'] . "'";
$rs_setting = mysqli_query($conn, $qry_traf_light_setting);
$res_setting = mysqli_fetch_assoc($rs_setting);

if ($res_setting) {
    $task_per = isset($res_setting['task_per']) && $res_setting['task_per'] != '' ? $res_setting['task_per'] : 0;
    $ticket_per = isset($res_setting['ticket_per']) && $res_setting['ticket_per'] != '' ? $res_setting['ticket_per'] : 0;
    $attendance_per = isset($res_setting['attendance_per']) && $res_setting['attendance_per'] != '' ? $res_setting['attendance_per'] : 0;
    $conversion_per = isset($res_setting['conversion_per']) && $res_setting['conversion_per'] != '' ? $res_setting['conversion_per'] : 0;
}


//total task of current month jo poori company me bne 

 $qryusertaskmonth = "SELECT * FROM task_content WHERE date(add_date) BETWEEN '$currentMonthStarts' AND '$currentMonthEnd' AND company_id='".$_SESSION['company_id']."'";
    $qrytranstaskmonth = mysqli_query($conn, $qryusertaskmonth);
    $total_taskmonth = mysqli_num_rows($qrytranstaskmonth);
	
	
	//total ticket of current month jo poori company me bne 
	
$qryuserservicemonth = "SELECT * FROM support_tktdetails WHERE company_id = '" . $_SESSION['company_id'] . "' AND `date` BETWEEN '$currentMonthStart' AND '$currentMonthEnd'";
    $qrytransticketmonth = mysqli_query($conn, $qryuserservicemonth);
    $total_ticketmonth = mysqli_num_rows($qrytransticketmonth);
	
	
	//gettoalcustomerof current month 
	
	
	 $qrycustomermonth ="SELECT * FROM customer WHERE company_id = '" . $_SESSION['company_id'] . "' AND date(datestamp) BETWEEN '$currentMonthStart' AND '$currentMonthEnd'";
    $qryrescustomermonth = mysqli_query($conn, $qrycustomermonth);
    $total_customermonth =mysqli_num_rows($qryrescustomermonth);

					
if(empty($_GET['select_emp'])){
$qryuser = "SELECT * FROM user WHERE company_id='" . $_SESSION['company_id'] . "' AND user_status='Active' order by name asc";
}
else{
$qryuser = "SELECT * FROM user WHERE company_id='" . $_SESSION['company_id'] . "' AND user_status='Active' and sno ='".$_GET['select_emp']."'";	
}
$qrytrans = mysqli_query($conn, $qryuser);
$i = 1;


while ($getuser = mysqli_fetch_array($qrytrans)) {
    $user_sno = $getuser['sno'];
    $getuid   = $getuser['userid'];
	
	//get employee sno 
	
	$qry_emp= "select sno from employee where eid='$getuid' and company='" . $_SESSION['company'] . "'";
	$result_emp= mysqli_query($conn,$qry_emp);
	$rowre_emp= mysqli_fetch_assoc($result_emp);
	$emp_sno = $rowre_emp['sno'];
	
	//get employee salary setting
	
	$qry_emp_setting="select * from employee_sal_setting where emp_id='$emp_sno' and company_id='" . $_SESSION['company_id'] . "'";
	$result_emp_setting= mysqli_query($conn,$qry_emp_setting);
	$rowre_emp_setting= mysqli_fetch_assoc($result_emp_setting);
	$ind_weekly_off = $rowre_emp_setting['ind_weekly_off'];
	
	if(!empty($ind_weekly_off)){
	 $total_weekly_offs_tilldate = calculateWeeklyOffstilldate($currentMonthStart, date('Y-m-d'), $ind_weekly_off);
	 $total_off_daystilldate= $total_leavestilldate+$total_weekly_offs_tilldate;
	}
	else{
		 $total_weekly_offs_tilldate = calculateWeeklyOffs($currentMonthStart, date('Y-m-d'), $weekly_off_codes);
       $total_off_daystilldate= $total_leavestilldate+$total_weekly_offs_tilldate;
	}
	
	 $totalDaystilldate = date('d');
    $totalworkingdaystilldate = $totalDaystilldate - $total_off_daystilldate;
	
	
	
	if (!empty($ind_weekly_off)) {
        $total_weekly_offs_fullmonth = calculateWeeklyOfffullmonth($currentMonthStart, $currentMonthEnd, $ind_weekly_off);
        $total_off_days = $total_leaves + $total_weekly_offs_fullmonth;
    } 
    else {
        $total_weekly_offs = calculateWeeklyOffs($currentMonthStart, $currentMonthEnd, $weekly_off_codes);
        $total_off_days = $total_leaves + $total_weekly_offs;
    }

    $totalDays = date('t', strtotime($currentMonthStart));
    $totalworkingdays = $totalDays - $total_off_days;
	
	//total task assign of user month wise
	$qryusertaskmonthwise = "SELECT * FROM task_content WHERE date(add_date) BETWEEN '$currentMonthStarts' AND '$currentMonthEnd' AND FIND_IN_SET('$user_sno', emp_id) > 0";
    $qrytranstaskmonthwise = mysqli_query($conn, $qryusertaskmonthwise);
    $total_taskmonthwise = mysqli_num_rows($qrytranstaskmonthwise);
	
	
	   $qryusertask = "SELECT * FROM task_content WHERE date(add_date) BETWEEN '$currentMonthStarts1' AND '$currentMonthEnd' AND FIND_IN_SET('$user_sno', emp_id) > 0";
    $qrytranstask = mysqli_query($conn, $qryusertask);
    $total_task = mysqli_num_rows($qrytranstask);
    $qrytranstask = mysqli_query($conn, $qryusertask);

    $total_task_completed = 0;
    $total_task_completed_total = 0;


    while ($getdata = mysqli_fetch_assoc($qrytranstask)) {
        $deadline_date  = !empty($getdata['com_data']) ? date('Y-m-d', strtotime($getdata['com_data'])) : null;
        $completed_date = !empty($getdata['completed_date']) ? date('Y-m-d', strtotime($getdata['completed_date'])) : null;
        $status         = $getdata['status'];

        if ($status == 'Completed' && $deadline_date && $completed_date) {
            if ($completed_date <= $deadline_date) {
                $total_task_completed++;
            }

        }
		 if ($status == 'Completed') {
                $total_task_completed_total++;
            }
    }
	
	
	if ($total_task > 0) {
        $percentage       = round(($total_task_completed / $total_task) * 100);
    } else {
        $percentage       = 0;
       
    }

		if($total_taskmonth!=0){
		$getpercentallocationoftask=  ($total_taskmonthwise/$total_taskmonth)*100;
		}
		else{
			$getpercentallocationoftask=0;
		}
		
		if($getpercentallocationoftask>=$task_per){
			
			$kpi_id = 1;       // Task KPI
			$marks = getDynamicMarks($kpi_id, $percentage, $company_id);
 
			// echo $marks;
			
			
			// if ($percentage>=95) {
				// $marks = 25;
			// } elseif ($percentage >= 85 && $percentage < 95) {
				// $marks = 15;
			// } elseif ($percentage >= 75 && $percentage < 85) {
				// $marks = 5;
			// } else {
				// $marks = 0;
			// }
		}
		else{
			$marks=0;
		}

 



//ticket calculation starts now
      $qry_service_assigned = "
        SELECT 
            COUNT(*) AS total_assigned,
            SUM(CASE WHEN status='Closed' THEN 1 ELSE 0 END) AS total_closed
        FROM support_tktdetails
        WHERE assign_to = '$getuid' 
          AND company_id = '" . $_SESSION['company_id'] . "' 
          AND `date` BETWEEN '$currentMonthStarts1' AND '$currentMonthEnd'
    ";
    $res_assigned = mysqli_query($conn, $qry_service_assigned);
    $data = mysqli_fetch_assoc($res_assigned);

   $total_assigned = isset($data['total_assigned']) ? $data['total_assigned'] : 0;
$total_closed   = isset($data['total_closed']) ? $data['total_closed'] : 0;

$ticket_closed_per = ($total_assigned > 0) ? round(($total_closed / $total_assigned) * 100, 2) : 0;
	
	
	
	$qryuserservicemonthwise = "SELECT * FROM support_tktdetails WHERE company_id = '" . $_SESSION['company_id'] . "' AND `date` BETWEEN '$currentMonthStart' AND '$currentMonthEnd' and assign_to = '$getuid'";
	$qrytransticketmonthwise = mysqli_query($conn, $qryuserservicemonthwise);
    $total_ticketmonthwise = mysqli_num_rows($qrytransticketmonthwise);
	
	if($total_ticketmonth!=0){
		$getpercentallocationofticket=  ($total_ticketmonthwise/$total_ticketmonth)*100;
		}
		else{
			$getpercentallocationofticket=0;
		}
		
		
		if($getpercentallocationofticket>=$ticket_per){

    // if ($ticket_closed_per >= 99) {
        // $ticket_marks = 25;
    // } elseif ($ticket_closed_per >= 95 && $ticket_closed_per < 99) {
        // $ticket_marks = 15;
    // } elseif ($ticket_closed_per >= 90 && $ticket_closed_per < 95) {
        // $ticket_marks = 5;
    // } else {
        // $ticket_marks = 0;
    // }
		
		$kpi_id = 3;       // Task KPI
		$ticket_marks = getDynamicMarks($kpi_id, $ticket_closed_per, $company_id);
		
		}else{
			$ticket_marks = 0;
		}
	
	//ticket calcuation ends now 
	
	
	//sales crm target amt 
if($currentMonthStarts1=='1970-01-01'){
    $qry_target = "
    SELECT SUM(target_amt) AS total_target_amt
    FROM emp_target
    WHERE company_id='" . $_SESSION['company_id'] . "'
      AND emp_id='$user_sno'
      AND (
            (year < '$curent_year')
            OR (year = '$curent_year' AND month <= '$curent_month')
          )
";

}
else{

list($yearFromDate, $monthFromDate, $dayFromDate) = explode('-', $currentMonthStarts1);

// Convert month to integer
$monthFromDate = (int)$monthFromDate;

$qry_target = "
SELECT SUM(target_amt) AS total_target_amt
FROM emp_target
WHERE company_id='" . $_SESSION['company_id'] . "'
  AND emp_id='$user_sno' 
  AND year='$yearFromDate' 
  AND month=$monthFromDate
";
}


    $res_target = mysqli_query($conn, $qry_target);
    $target_row = mysqli_fetch_assoc($res_target);
  $target_given = isset($target_row['total_target_amt']) ? $target_row['total_target_amt'] : 0;


     
	
	
	//ne dev 
	
	  $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$user_sno."'
    AND company_id ='".$_SESSION['company_id']."'";
	$rs_tickets = mysqli_query($conn,$qry_tickets);
	
	while($row_tickets = mysqli_fetch_assoc($rs_tickets)){

   
    if ($row_tickets['sub_ticket']) {
        if ($row_tickets['sub_ticket'] == ' A') {
            $tkt_id = trim($row_tickets['tkt_id'].$row_tickets['sub_ticket']);
        } else {
            $tkt_id = trim($row_tickets['sub_ticket']);
        }
    } else {
        $tkt_id = trim($row_tickets['tkt_id']);
    }
	
	    $qry_sale_pre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$tkt_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession','Final Payment')";

    $rs_sale_pre = mysqli_query($conn,$qry_sale_pre);

    while($row_sale_pre = mysqli_fetch_assoc($rs_sale_pre)){

        $maxid = $row_sale_pre['maxid'];
		// echo "<br>";
		// print_r($maxid);
        $rate  = $row_sale_pre['rate'];
		 $stageName = trim($rowMilestone['milestone_stage']);

    
        
		
		 $qry_sales = "SELECT p_date FROM sales 
        WHERE maxid = '$maxid' 
    AND p_date between '$currentMonthStarts1' and '$currentMonthEnd'
        AND company = '".$_SESSION['company']."'";
		
        $rs_sales = mysqli_query($conn,$qry_sales);
        while($row_sales = mysqli_fetch_assoc($rs_sales)){
            $month = date('m', strtotime($row_sales['p_date']));
             $total_amount += $rate;
        }
	}
	
	
	}
	//echo $total_amount;
	
	
	
$qry_emp_exp = "
SELECT SUM(pp.amt) AS total
FROM purchase_pre pp

INNER JOIN purchase p
ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
ON pp.ticket_id = CASE
    WHEN s.sub_ticket = ' A'
        THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL
         OR s.sub_ticket = ''
        THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.add_by = '".$user_sno."'
AND pp.acc_n = 'Commissions and fees'
AND p.p_date BETWEEN '$currentMonthStarts1' AND '$currentMonthEnd'
";

$result_emp_exp = mysqli_query($conn, $qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);

$total_expense = $row_emp_exp['total'];

$total_achieved = $total_amount - $total_expense;
// echo "tot".$total_expense; 
  
    if ($target_given > 0) {
        $target_percent = ($total_achieved >= $target_given) ? 100 : round(($total_achieved / $target_given) * 100,2);
    } else {
        $target_percent = 0;
    }



$qrycustomermonthconverter ="SELECT * FROM customer WHERE company_id = '" . $_SESSION['company_id'] . "' AND date(datestamp) BETWEEN '$currentMonthStart' AND '$currentMonthEnd' and converter='$getuid'";
    $qryrescustomermonthconverter = mysqli_query($conn, $qrycustomermonthconverter);
    $total_customermonthconverter =mysqli_num_rows($qryrescustomermonthconverter);
	
	if($total_customermonth!=0){
	$conversion_per_allocation=  ($total_customermonthconverter/$total_customermonth)*100;
	}
	else{
	$conversion_per_allocation=0;	
	}
	
	
	if($conversion_per_allocation>=$conversion_per){
		
		// if ($target_percent >= 99) {
			// $target_marks = 25;
		// } elseif ($target_percent >= 89 && $target_percent < 99) {
			// $target_marks = 15;
		// } elseif ($target_percent >= 79 && $target_percent < 89) {
			// $target_marks = 5;
		// } else {
			// $target_marks = 0;
		// }
		
		$kpi_id = 4;       // sales KPI
		$target_marks = getDynamicMarks($kpi_id, $target_percent, $company_id);
		//print_r($target_marks);
		
	}else{
		$target_marks = 0;
	}
	
	//sales target amt ends 
	
			
	
	//attendance calucation 
	
	$qry_leave= "select * from request_leave where company_id='".$_SESSION['company_id']."' and type='HD-CL' and user_id='$getuid' and s_date between '$currentMonthStart' and '$currentMonthEnd' and status='approved'";
	$rs_leave= mysqli_query($conn,$qry_leave);
	$rs_leave_total= mysqli_num_rows($rs_leave);
	
	if($rs_leave_total!=0){
	$total_hdcl= ($rs_leave_total)/2;
	}
	else{
		$total_hdcl=0;
	}
	
	
	
	    $qrytransatt="select * from `attendance` where empid='$getuid' and company_id='".$_SESSION['company_id']."' and date between '$currentMonthStart' and '$currentMonthEnd'";
	$qrytransratten= mysqli_query($conn,$qrytransatt);
	$total_attendance_days= mysqli_num_rows($qrytransratten);
	$total_attendance= $total_attendance_days-$total_hdcl;
	
	
	 $month = date("m");  
	if (empty($_GET['select_month']) || $_GET['select_month'] == $month) {
		$totalworkingdaystilldate = $totalworkingdaystilldate;
	}
	else{
		$totalworkingdaystilldate = $totalworkingdays;
	}
	
	if($total_attendance> $totalworkingdaystilldate){
		$attendance_percent=100;
	}
	
	else{
		if($totalworkingdaystilldate > 0){
			$attendance_percent = round(($total_attendance)/ $totalworkingdaystilldate*100,2);
		}else{
			$attendance_percent = round($total_attendance);
		}
	}
	
	
	if($totalworkingdaystilldate != 0){
		$getattendancepercentage=  ($total_attendance/ $totalworkingdaystilldate)*100;
		}
		else{
			$getattendancepercentage=0;
		}
	
	if($getattendancepercentage>=$attendance_per){
	
		// if($attendance_percent>=99){
			// $attendance_marks= 25;
		// }
		// else if($attendance_percent>=95 && $attendance_percent<99){
			// $attendance_marks= 15;
		// }
		
		// else if($attendance_percent>=90 && $attendance_percent<95){
			// $attendance_marks= 5;
		// }
		// else{
			// $attendance_marks= 0;
		// }
		
		
		$kpi_id = 2;       // Task KPI
		$attendance_marks = getDynamicMarks($kpi_id, $attendance_percent, $company_id);
		
	}else{
		$attendance_marks= 0;
	}
	
	
	
	$qryuserpermission= "select * from user where company_id='".$_SESSION['company_id']."' and userid='$getuid'";
	$qrytransper= mysqli_query($conn,$qryuserpermission);
	$getuserper= mysqli_fetch_array($qrytransper);
	
	
	//fetch userrating
	
	 $userrating= "select * from traffic_light where company_id='".$_SESSION['company_id']."' and user_sno='$user_sno'";
	$qrytransrating= mysqli_query($conn,$userrating);
	$getrate= mysqli_fetch_array($qrytransrating);
if(!empty($_GET['select_emp']))	{
?>

    <tr style="height:100px;">   
<?php } else{?>
<tr style="">   
<?php } ?>
        <td><?php echo $i; ?></td>
        <td><?php echo htmlspecialchars($getuser['display_username']); ?></td>
		<td>
  <div class="tooltip-custom">
    <?php echo $marks . " (" . $percentage.'% in time' . ")"; ?>
    <div class="tooltip-text">
      Task Completed (in time): <?php echo number_format($total_task_completed, 2); ?><br>
      Total Completed Task: <?php echo number_format($total_task_completed_total, 2); ?><br>
      Total Task: <?php echo number_format($total_task, 2); ?>
    </div>
  </div>
</td>
        <td>
  <div class="tooltip-custom">
    <?php echo $attendance_marks . " (" . $attendance_percent . '%)'; ?>
    <div class="tooltip-text">
      Total Punch-in: <?php echo number_format($total_attendance, 2); ?><br>
      Total Working Days (Full Month): <?php echo number_format($totalworkingdays, 2); ?><br>
	  
	  <?php 
	  $month = date("m");  
	if (empty($_GET['select_month']) || $_GET['select_month'] == $month) {
	  ?>
      Working Days Till Today: <?php echo number_format($totalworkingdaystilldate, 2); ?>
	  <?php } ?>
    </div>
  </div>
</td>


        <td>
  <div class="tooltip-custom">
    <?php echo $ticket_marks . " (" . $ticket_closed_per . '%)'; ?>
    <div class="tooltip-text">
      Total Tickets Closed: <?php echo number_format($total_closed, 2); ?><br>
    Total Tickets Assigned: <?php echo number_format($total_assigned, 2); ?>
    </div>
  </div>
</td>


 <td>
  <div class="tooltip-custom">
   <?php echo $target_marks . " (" . $target_percent . '%)'; ?>
    <div class="tooltip-text">
     Total Achieved: ₹<?php echo number_format($total_achieved, 2); ?><br>
    Target Given: ₹<?php echo number_format($target_given, 2); ?>
    </div>
  </div>
</td>


		<?php 
			if($_SESSION['level'] == 'admin'){
		?>		
		
		
		<td>
						<input type="number" name="rating" min="1" max="25" class="form-control update-rating" 
           data-userid="<?php echo $user_sno; ?>" 
           value="<?php echo $getrate['rating']?>">
								</td>
								
			<?php } else{?>
		<td><?php echo $getrate['rating']?></td>
		<?php
			}
			
$total_marks_all = 0;
$getted_percentage = 0;

$task_yes     = ($getuserper['task_m'] == 'yes');
$hr_yes       = ($getuserper['hr'] == 'yes');
$lead_yes     = ($getuserper['lead'] == 'yes');
$support_yes  = ($getuserper['support'] == 'yes');
$acs_marks = (int)(isset($getrate['rating']) ? $getrate['rating'] : 0);

// ✅ Case 1: Lead & Support both YES (exclude ACS)
if ($lead_yes && $support_yes) {
    $total_marks_all = $marks + $attendance_marks + $target_marks + $ticket_marks;
    $getted_percentage = round(($total_marks_all / 100) * 100);
}

// ✅ Case 2: Only Lead YES (include ACS)
elseif ($lead_yes && !$support_yes) {
    $total_marks_all = $marks + $attendance_marks + $target_marks+$acs_marks ;
    $getted_percentage = round(($total_marks_all / 100) * 100);
}

// ✅ Case 3: Only Support YES (include ACS)
elseif (!$lead_yes && $support_yes) {
    $total_marks_all = $marks + $attendance_marks + $ticket_marks+$acs_marks;
    $getted_percentage = round(($total_marks_all / 100) * 100);
}


else {
    $total_marks_all = $marks + $attendance_marks + $acs_marks;
    $getted_percentage = round(($total_marks_all / 75) * 100);
}
?>
<td><?php echo $total_marks_all  ?></td>
<?php 
									if($getted_percentage>=70 && $getted_percentage<=100 ){
								$bakground_color= "green";
							}elseif($getted_percentage>=50 && $getted_percentage<70 ){
								$bakground_color= "#FFBF00";
							}
							elseif($getted_percentage>=25 && $getted_percentage<50 ){
								$bakground_color= "red";
							}
							else{
								$bakground_color= "gray";
							}
									?>
									<td style="color:white; background-color:<?php echo $bakground_color?>"><?php echo $getted_percentage.'%' ?></td>
        
    </tr>
<?php 
    $i++;
} 
?>
</tbody>


                            </table>
                            <div class="clearfix"></div>

                        </div>
                       
                    </div>

                </div>
            </div>
			




		
    </section>
	
</div>

<script>
  // Initialize all tooltips on the page (Bootstrap 5)
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, { html: true })
  })
</script>
<script>
$(document).ready(function() {
    // Detect when the input value changes
    $('.update-rating').on('change', function() {
        var userId = $(this).data('userid'); // Get user ID from data attribute
        var rating = $(this).val(); // Get the updated rating value
		
		// alert(userId);
		// alert(rating);

        // Send the AJAX request to update the data
        $.ajax({
            url: 'update_rating.php', // The PHP file that handles the update
            type: 'POST',
            data: {
                user_id: userId,
                rating: rating
            },
            success: function(response) {
                // Handle the response (e.g., show a success message)
                alert('Rating updated successfully');
				location.reload(); 
            },
            error: function() {
                // Handle any errors (e.g., show an error message)
                alert('Failed to update rating. Please try again.');
            }
        });
    });
});
</script>



<script>
$(document).ready(function() {
    // Detect when the input value changes
    $('.update-team-player').on('change', function() {
        var userId = $(this).data('userid'); // Get user ID from data attribute
        var team_rating = $(this).val(); // Get the updated rating value
		
		

        // Send the AJAX request to update the data
        $.ajax({
            url: 'update_team_rating.php', // The PHP file that handles the update
            type: 'POST',
            data: {
                user_id: userId,
                team_rating: team_rating
            },
            success: function(response) {
                // Handle the response (e.g., show a success message)
                alert('Team rating updated successfully');
				location.reload(); 
            },
            error: function() {
                // Handle any errors (e.g., show an error message)
                alert('Failed to update rating. Please try again.');
            }
        });
    });
});
</script>


<script type="text/javascript">
list_category();

function list_category() {
    // var t_category =$('#category').val();
    var dt = "c_type=list";
    $.ajax({
        url: 'list_category.php',
        type: 'GET',
        cache: false,
        contentType: false,
        processData: false,
        data: dt,
        success: function(result) {
            $('#category').html('<option value=""> - Select Category - </option>')
            $('#category').append(result.cat_msg);
        },
        error: function(e) {
            alert(JSON.stringify(e));
        }
    });
}
</script>
<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#end_date").datetimepicker({format: 'DD-MM-YYYY'});

        $("#search_deadline").change(function(){
            if($(this).val()=="Custom Date"){
                $('.display_date').removeClass('hide');
            }else{
                $('.display_date').addClass('hide');
            }
        });
    });
</script>
<?php include_once "footer.php"; ?>

<?php
}
?>
<script>
function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }
</script>
<script>
/*
	function trackstatus(tract_id,task_status)
	{ //  alert(task_status);  
		var sno=tract_id;
		var task_status=task_status;
		var eleid="trackstatus"+sno;
		
		//alert(eleid);
		
		var data={id:sno,task_status:task_status};
		$.ajax({
			url: "task_status_update.php",
			type: "post",
			data: data,
			success: function(resp) {   
				 resp=parseInt(resp);
                  $("#"+eleid).val(resp);
			}  
		});   
		
	}  */
	
	$(document).ready(function(){
		$('.show_to_customer').change(function(){
			var sno = $(this).val(); 
			if($(this).is(':checked')){
				var task_status = 1;
			} else {
				var task_status = 0;
			}
			var data={id:sno,task_status:task_status};
			$.ajax({
				url: "task_status_update.php",
				type: "post",
				data: data,
				success: function(response) { 
				}  
			});   
		});
	});

</script>  

<script>
function toggleAllGuidelines() {
    const wrapper = document.getElementById("guidelinesWrapper");
    const btn = document.getElementById("toggleGuidelinesBtn");

    if (wrapper.style.display === "none") {
        wrapper.style.display = "block";
        btn.textContent = "Hide Guidelines";
    } else {
        wrapper.style.display = "none";
        btn.textContent = "Show Guidelines";
    }
}

</script>