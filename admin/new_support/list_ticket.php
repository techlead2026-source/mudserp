<!DOCTYPE html>

<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

  if ($val==1)
    {
		if (!has_permissions('SD_2')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Ticket List Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
		//=====================get single row data start ===================
		function get_tkt_remark($id){
			$db = $GLOBALS['db'];
			$qry_support_tkt_trans = "SELECT * FROM support_tkt_trans where tkt_id = $id order by desc";
			$rs_support_tkt_trans = mysqli_query($conn, $qry_support_tkt_trans) or die (mysqli_error($conn));
			$row_support_tkt_trans = mysqli_fetch_assoc($rs_support_tkt_trans);
			if($row_support_tkt_trans){
				return $row_support_tkt_trans['remark'];
			}else{
				return false;
			}
		}
		//=====================get single row data end =====================
     // visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }
         
      $qrycat = "select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysqli_query($conn, $qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = mysqli_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
    
      $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysqli_query($conn, $qryacc_n) or die (mysqli_error($conn));

      $acc_n='';
      while($rowacc_n = mysqli_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }
   
      $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysqli_query($conn, $qryacc_t) or die (mysqli_error($conn));

      $acc_t='';
      while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
      }
    
   
      $qrypro="select product from products where company='".$_SESSION['company']."' order by  LOWER(TRIM(product))";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
   
      $qrytra="select service from services where company='".$_SESSION['company']."'  order by TRIM(service)";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
      $qrytra="select sno,email,name from customer where company='".$_SESSION['company']."' and email!='' order by Trim(name)";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  
	  

      $assign_to_cust="";
      $assgn="select name, userid,display_username from user where company='".$_SESSION['company']."' and user_status='Active' ORDER BY LOWER(TRIM(display_username)) ASC";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.$assgn2['display_username'].'</option>';
      }
	  
	  
	  // $qry_name12 = "select name from user where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	// $rs_name12 = mysqli_query($conn, $qry_name12);
	// $row_name12 = mysqli_fetch_array($rs_name12);  
  
 
   // $qry_name123 = "select name from customer where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  // $rs_name123 = mysqli_query($conn, $qry_name123);
  // $row_name123 = mysqli_fetch_array($rs_name123);
  
	  $added_by = "";
$added_by_array = array();

$add = "SELECT DISTINCT(add_by) FROM support_tktdetails WHERE company_id='" . $_SESSION['company_id'] . "'";
$add1 = mysqli_query($conn, $add) or die(mysqli_error($conn));

while ($add2 = mysqli_fetch_assoc($add1)) {
    $add_by = $add2['add_by'];
    $name = '';

    // Check in user table
    $qry_name12 = "SELECT name, display_username FROM user WHERE sno='$add_by' AND company_id='" . $_SESSION['company_id'] . "'";
    $rs_name12 = mysqli_query($conn, $qry_name12);
    $row_name12 = mysqli_fetch_array($rs_name12);

    // Check in customer table
    $qry_name123 = "SELECT name FROM customer WHERE sno='$add_by' AND company_id='" . $_SESSION['company_id'] . "'";
    $rs_name123 = mysqli_query($conn, $qry_name123);
    $row_name123 = mysqli_fetch_array($rs_name123);

    if (!empty($row_name12['display_username'])) {
        $name = $row_name12['display_username'];
    } elseif (!empty($row_name123['name'])) {
        $name = $row_name123['name'];
    }

    if ($name != '') {
        $added_by_array[$add_by] = $name;
    }
}

// ✅ Sort alphabetically by name
//asort($added_by_array);
natcasesort($added_by_array);

foreach ($added_by_array as $id => $name) {
    $added_by .= '<option value="' . $id . '">' . $name . '</option>';
}

	  
	  

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status order by TRIM(status)";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn2['status'].'">'.$assgn2['status'].'</option>';
      }
    
      $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $bank='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
   
		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<script>
    /*
window.onload = function() {

        //Get a reference to the link on the page
        // with an id of "mylink"
        var a = document.getElementById("mylink");
        a.onclick = myFunction();

        function myFunction() {

            var x;
            if (confirm("Are you sure to Delete") == true) {
                window.location = 'dltc_cus.php';
            } else {
                window.location = 'index.php?p=1';

            }

        }
}
*/
</script>

<script>
function showUser(str) {
  str = encodeURIComponent(str);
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
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>

<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
	  
	  <style>
	  @media screen and (max-width:700px){
		 
	 
	  }
	  

	 
	  </style>
      	  
<style>
    /* Rotating animation */
    @keyframes rotate {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .rotating {
        animation: rotate 1s linear infinite;
    }
</style>
        
        <section class="content-header col-md-12 res_dev">
<?php

//get punch in punchout and company weekly off 


$sla_company_holidays = array();

$company_id = (int)$_SESSION['company_id'];

$qry_holidays = "
    SELECT
        s_date,
        e_date,
        comment
    FROM `leave`
    WHERE company_id = '$company_id'
      AND s_date IS NOT NULL
      AND s_date != ''
    ORDER BY s_date ASC
";

$rs_holidays = mysqli_query($db, $qry_holidays)
    or die(mysqli_error($db));

while ($row_holiday = mysqli_fetch_assoc($rs_holidays)) {

    $holiday_start = date(
        'Y-m-d',
        strtotime($row_holiday['s_date'])
    );

    if (!empty($row_holiday['e_date'])) {

        $holiday_end = date(
            'Y-m-d',
            strtotime($row_holiday['e_date'])
        );

    } else {

        // e_date blank hai to single-day holiday
        $holiday_end = $holiday_start;
    }

    $sla_company_holidays[] = array(
        'start_date' => $holiday_start,
        'end_date'   => $holiday_end,
        'comment'    => $row_holiday['comment']
    );
}

// ==========================================
// Default SLA Business Hours Setting
// ==========================================

function is_sla_company_holiday(
    $current_date,
    $company_holidays
) {
    if (
        !is_array($company_holidays) ||
        php8_count($company_holidays) == 0
    ) {
        return false;
    }

    $current_timestamp = strtotime(
        $current_date->format('Y-m-d')
    );

    foreach ($company_holidays as $holiday) {

        $start_timestamp = strtotime(
            $holiday['start_date']
        );

        $end_timestamp = strtotime(
            $holiday['end_date']
        );

        if (
            $current_timestamp >= $start_timestamp &&
            $current_timestamp <= $end_timestamp
        ) {
            return true;
        }
    }

    return false;
}

$sla_punch_in = '09:30:00';
$sla_punch_out = '18:30:00';

/*
 * Default weekly off:
 * 7 = Sunday
 */
$sla_weekly_off = array(7);


$company_safe = mysqli_real_escape_string(
    $db,
    $_SESSION['company']
);

$qry_public_setting = "
    SELECT
        Punch_in,
        Punch_out,
        weekly_off
    FROM public_settings
    WHERE company = '$company_safe'
    LIMIT 1
";

$rs_public_setting = mysqli_query(
    $db,
    $qry_public_setting
) or die(mysqli_error($db));


if (mysqli_num_rows($rs_public_setting) > 0) {

    $row_public_setting = mysqli_fetch_assoc(
        $rs_public_setting
    );


    // ======================================
    // Punch In
    // ======================================

    if (
        !empty($row_public_setting['Punch_in']) &&
        strtotime($row_public_setting['Punch_in']) !== false
    ) {
        $sla_punch_in = date(
            'H:i:s',
            strtotime($row_public_setting['Punch_in'])
        );
    }


    // ======================================
    // Punch Out
    // ======================================

    if (
        !empty($row_public_setting['Punch_out']) &&
        strtotime($row_public_setting['Punch_out']) !== false
    ) {
        $sla_punch_out = date(
            'H:i:s',
            strtotime($row_public_setting['Punch_out'])
        );
    }


    // ======================================
    // Weekly Off
    // ======================================

    if (
        isset($row_public_setting['weekly_off']) &&
        trim($row_public_setting['weekly_off']) != ''
    ) {
        $weekly_off_value = trim(
            $row_public_setting['weekly_off']
        );

        /*
         * Agar JSON format mein save hai:
         * Example: ["7","8"]
         */
        $decoded_weekly_off = json_decode(
            $weekly_off_value,
            true
        );

        if (is_array($decoded_weekly_off)) {

            $sla_weekly_off = array_map(
                'intval',
                $decoded_weekly_off
            );

        } else {

            /*
             * Comma separated format:
             * Example: 7,8
             */
            $weekly_off_array = preg_split(
                '/[,|]+/',
                $weekly_off_value
            );

            $sla_weekly_off = array();

            foreach ($weekly_off_array as $off_value) {

                $off_value = (int)trim($off_value);

                if ($off_value > 0) {
                    $sla_weekly_off[] = $off_value;
                }
            }
        }
    }
}




function is_sla_weekly_off(
    $current_date,
    $weekly_off
) {
    $day_number = (int)$current_date->format('N');

    /*
     * 1 = Monday
     * 2 = Tuesday
     * 3 = Wednesday
     * 4 = Thursday
     * 5 = Friday
     * 6 = Saturday
     * 7 = Sunday
     */

    // Complete weekday selected as weekly off
    if (in_array($day_number, $weekly_off)) {
        return true;
    }


    // Special Saturday conditions
    if ($day_number == 6) {

        $day_of_month = (int)$current_date->format('j');

        $saturday_number = (int)ceil(
            $day_of_month / 7
        );


        // Code 8 = 2nd and 4th Saturday
        if (
            in_array(8, $weekly_off) &&
            (
                $saturday_number == 2 ||
                $saturday_number == 4
            )
        ) {
            return true;
        }


        // Code 9 = 1st and 3rd Saturday
        if (
            in_array(9, $weekly_off) &&
            (
                $saturday_number == 1 ||
                $saturday_number == 3
            )
        ) {
            return true;
        }


        // Code 10 = 1st Saturday
        if (
            in_array(10, $weekly_off) &&
            $saturday_number == 1
        ) {
            return true;
        }


        // Code 11 = 2nd Saturday
        if (
            in_array(11, $weekly_off) &&
            $saturday_number == 2
        ) {
            return true;
        }


        // Code 12 = 3rd Saturday
        if (
            in_array(12, $weekly_off) &&
            $saturday_number == 3
        ) {
            return true;
        }


        // Code 13 = 4th Saturday
        if (
            in_array(13, $weekly_off) &&
            $saturday_number == 4
        ) {
            return true;
        }


        // Code 14 = 5th Saturday
        if (
            in_array(14, $weekly_off) &&
            $saturday_number == 5
        ) {
            return true;
        }
    }

    return false;
}




/*
 * Business-hours minutes calculate karega.
 * Timing: 09:30 AM to 06:30 PM
 * Sunday excluded.
 * Monday to Saturday working days.
 */
function calculate_business_minutes(
    $start_datetime,
    $end_datetime
) {
    /*
     * public_settings se fetched global setting
     */
    global $sla_punch_in;
    global $sla_punch_out;
    global $sla_weekly_off;
	global $sla_company_holidays;

if (!is_array($sla_company_holidays)) {
    $sla_company_holidays = array();
}

    if (
        empty($start_datetime) ||
        empty($end_datetime) ||
        strtotime($end_datetime) <=
        strtotime($start_datetime)
    ) {
        return 0;
    }


    // Safety fallback
    if (empty($sla_punch_in)) {
        $sla_punch_in = '09:30:00';
    }

    if (empty($sla_punch_out)) {
        $sla_punch_out = '18:30:00';
    }

    if (!is_array($sla_weekly_off)) {
        $sla_weekly_off = array(7);
    }


    $punch_in_parts = explode(
        ':',
        $sla_punch_in
    );

    $punch_out_parts = explode(
        ':',
        $sla_punch_out
    );


    $punch_in_hour = isset($punch_in_parts[0])
        ? (int)$punch_in_parts[0]
        : 9;

    $punch_in_minute = isset($punch_in_parts[1])
        ? (int)$punch_in_parts[1]
        : 30;

    $punch_in_second = isset($punch_in_parts[2])
        ? (int)$punch_in_parts[2]
        : 0;


    $punch_out_hour = isset($punch_out_parts[0])
        ? (int)$punch_out_parts[0]
        : 18;

    $punch_out_minute = isset($punch_out_parts[1])
        ? (int)$punch_out_parts[1]
        : 30;

    $punch_out_second = isset($punch_out_parts[2])
        ? (int)$punch_out_parts[2]
        : 0;


    $start = new DateTime($start_datetime);
    $end = new DateTime($end_datetime);

    $total_minutes = 0;

    $current_date = clone $start;
    $current_date->setTime(0, 0, 0);

    $last_date = clone $end;
    $last_date->setTime(0, 0, 0);


    while ($current_date <= $last_date) {

        // Weekly-off day SLA mein count nahi hoga
        $is_weekly_off = is_sla_weekly_off(
    $current_date,
    $sla_weekly_off
);

$is_company_holiday = is_sla_company_holiday(
    $current_date,
    $sla_company_holidays
);


// Working day par hi SLA calculation chalegi
if (
    !$is_weekly_off &&
    !$is_company_holiday
) {


       

            $business_start = clone $current_date;

            $business_start->setTime(
                $punch_in_hour,
                $punch_in_minute,
                $punch_in_second
            );


            $business_end = clone $current_date;

            $business_end->setTime(
                $punch_out_hour,
                $punch_out_minute,
                $punch_out_second
            );


            // Actual calculation start
            if ($start > $business_start) {

                $interval_start = clone $start;

            } else {

                $interval_start = clone $business_start;
            }


            // Actual calculation end
            if ($end < $business_end) {

                $interval_end = clone $end;

            } else {

                $interval_end = clone $business_end;
            }


            if ($interval_end > $interval_start) {

                $seconds =
                    $interval_end->getTimestamp() -
                    $interval_start->getTimestamp();

                $total_minutes += floor(
                    $seconds / 60
                );
            }
        }


        $current_date->modify('+1 day');
    }


    return (int)$total_minutes;
}


/*
 * 24x7 elapsed minutes
 */
function calculate_24x7_minutes($start_datetime, $end_datetime)
{
    $start_timestamp = strtotime($start_datetime);
    $end_timestamp = strtotime($end_datetime);

    if (
        !$start_timestamp ||
        !$end_timestamp ||
        $end_timestamp <= $start_timestamp
    ) {
        return 0;
    }

    return (int)floor(
        ($end_timestamp - $start_timestamp) / 60
    );
}


/*
 * Customer Pending duration exclude karke
 * Response SLA elapsed minutes calculate karega.
 */
function calculate_response_minutes_excluding_pending(
    $ticket_created_at,
    $calculation_end_time,
    $support_availability,
    $current_ticket_status,
    $customer_pending_in,
    $customer_pending_out
) {
    $support_upper = strtoupper(
        trim($support_availability)
    );

    $current_status_upper = strtoupper(
        trim($current_ticket_status)
    );

    $is_24x7 = (
        $support_upper == '24X7' ||
        $support_upper == '24*7' ||
        $support_upper == '24×7'
    );


    // Total elapsed minutes before excluding pending
    if ($is_24x7) {

        $total_elapsed_minutes = calculate_24x7_minutes(
            $ticket_created_at,
            $calculation_end_time
        );

    } else {

        $total_elapsed_minutes = calculate_business_minutes(
            $ticket_created_at,
            $calculation_end_time
        );
    }


    $pending_minutes = 0;

    $ticket_start_timestamp = strtotime(
        $ticket_created_at
    );

    $calculation_end_timestamp = strtotime(
        $calculation_end_time
    );

    $pending_in_timestamp = !empty($customer_pending_in)
        ? strtotime($customer_pending_in)
        : 0;

    $pending_out_timestamp = !empty($customer_pending_out)
        ? strtotime($customer_pending_out)
        : 0;


    /*
     * Pending interval तभी calculate करेंगे जब
     * customer_pending_in valid हो।
     */
    if (
        $pending_in_timestamp > 0 &&
        $calculation_end_timestamp > $pending_in_timestamp
    ) {
        // Pending interval calculation start के अंदर रखें
        $pause_start_timestamp = max(
            $ticket_start_timestamp,
            $pending_in_timestamp
        );


        /*
         * अगर ticket अभी Customer Pending है,
         * calculation end तक पूरा duration paused रहेगा।
         */
        if ($current_status_upper == 'CUSTOMER PENDING') {

            $pause_end_timestamp =
                $calculation_end_timestamp;

        /*
         * Customer Pending से बाहर आ चुका है,
         * इसलिए pending_out तक pause रहेगा।
         */
        } elseif (
            $pending_out_timestamp > 0 &&
            $pending_out_timestamp >
            $pause_start_timestamp
        ) {

            $pause_end_timestamp = min(
                $calculation_end_timestamp,
                $pending_out_timestamp
            );

        } else {

            $pause_end_timestamp = 0;
        }


        if (
            $pause_end_timestamp >
            $pause_start_timestamp
        ) {
            $pause_start_datetime = date(
                'Y-m-d H:i:s',
                $pause_start_timestamp
            );

            $pause_end_datetime = date(
                'Y-m-d H:i:s',
                $pause_end_timestamp
            );

            if ($is_24x7) {

                $pending_minutes = calculate_24x7_minutes(
                    $pause_start_datetime,
                    $pause_end_datetime
                );

            } else {

                $pending_minutes = calculate_business_minutes(
                    $pause_start_datetime,
                    $pause_end_datetime
                );
            }
        }
    }


    // Customer Pending duration subtract karo
    $final_elapsed_minutes =
        $total_elapsed_minutes - $pending_minutes;

    if ($final_elapsed_minutes < 0) {
        $final_elapsed_minutes = 0;
    }


    return array(
        'elapsed_minutes' => (int)$final_elapsed_minutes,
        'pending_minutes' => (int)$pending_minutes
    );
}


/*
 * Minutes ko readable format mein show karega
 */
function display_sla_minutes($minutes)
{
    $minutes = (int)$minutes;

    if ($minutes <= 0) {
        return '0 min';
    }

    $days = floor($minutes / 1440);
    $remaining_minutes = $minutes % 1440;

    $hours = floor($remaining_minutes / 60);
    $mins = $remaining_minutes % 60;

    $output = array();

    if ($days > 0) {
        $output[] = $days . ' day' . ($days > 1 ? 's' : '');
    }

    if ($hours > 0) {
        $output[] = $hours . ' hr' . ($hours > 1 ? 's' : '');
    }

    if ($mins > 0) {
        $output[] = $mins . ' min';
    }

    return implode(' ', $output);
}


function display_sla_status($status)
{
    if ($status == 'Met') {
        return 'SLA Compliant';
    }

    if ($status == 'Breached') {
        return 'SLA Breached';
    }

    if ($status == 'Pending') {
        return 'Within SLA';
    }

    if ($status == 'Paused') {
        return 'SLA Paused';
    }

    if ($status == 'Matrix Not Found') {
        return 'SLA Not Configured';
    }

    return $status;
}



if(isset($_GET['search'])) {
		//visited($_SERVER['REMOTE_ADDR'], 'Searched:Help Desk Management/Searched Ticket List ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

	
		$search_keyword = $_REQUEST["tkt_id"];
$search_flexible = str_replace(' ', '%', $search_keyword);


    $conditions = ["company_id='" . $_SESSION['company_id'] . "'"];

    if (!empty($_GET['tkt_id'])) {
        $tkt_id = mysqli_real_escape_string($conn, $_GET['tkt_id']);
        $conditions[] = "tkt_id LIKE '%$search_flexible%' or subject LIKE '%$search_flexible%'";     
    }

    if (!empty($_GET['level'])) {
        $level = mysqli_real_escape_string($conn, $_GET['level']);
        $conditions[] = "level = '$level'";
    }
	
	    if (!empty($_GET['userid'])) {
        $userid = mysqli_real_escape_string($conn, $_GET['userid']);
        $conditions[] = "cust_id LIKE '%$userid%'";
    }
	
	
	 if (!empty($_GET['assign_to'])) {
        $assingto = mysqli_real_escape_string($conn, $_GET['assign_to']);
        $conditions[] = "assign_to LIKE '%$assingto%'";
    }
	
	 if (!empty($_GET['added_by'])) {
        $add_by = mysqli_real_escape_string($conn, $_GET['added_by']);
        $conditions[] = "add_by LIKE '%$add_by%'";
    }

    if (!empty($_GET['service'])) {
        $service = mysqli_real_escape_string($conn, $_GET['service']);
        $conditions[] = "service LIKE '%$service%'";
    }

    $s_date = !empty($_GET['s_date']) ? $_GET['s_date'] : '1970-01-01';
    $e_date = !empty($_GET['e_date']) ? $_GET['e_date'] : date('Y-m-d');
	$formated_sdate=  date("Y-m-d", strtotime($s_date));
	$formated_edate=  date("Y-m-d", strtotime($e_date));

    if (!empty($s_date) && !empty($e_date)) {
        $conditions[] = "DATE(date) BETWEEN '" . mysqli_real_escape_string($conn, $formated_sdate) . "' AND '" . mysqli_real_escape_string($conn, $formated_edate) . "'";
    }

    if (!empty($_GET['status'])) {
        if ($_GET['status'] == 'Pending') {
            $conditions[] = "status IN ('Open','Customer','Pending','Hold','Assigned','Resolved','In Progress','Customer Pending','Rejected','Reopen','Customer Reply','New Open')";
        } else {
            $status = mysqli_real_escape_string($conn, $_GET['status']);
            $conditions[] = "status = '$status'";
        }
    }

    $aaa = "WHERE " . implode(" AND ", $conditions);
} else {
    $aaa = "WHERE company_id='" . $_SESSION['company_id'] . "'";
}
 


// if(isset($_GET['tkt_id'])){
    // $tkt_id = $_GET['tkt_id'];
// } else {
    // $tkt_id='';
// }

// if(isset($_GET['userid'])){
    // $userid = $_GET['userid'];
// } else {
    // $userid='';
// }

// if(isset($_GET['service'])){
    // $service = $_GET['service'];
// } else {
    // $service='';
// }

// if(isset($_GET['s_date'])){
    // $s_date = date('Y-m-d',strtotime($_GET['s_date']));
// } else {
    // $s_date='';
// }

// if(isset($_GET['e_date'])){
    // $e_date = date('Y-m-d',strtotime($_GET['e_date']));
// } else {
    // $dateto=date('Y-m-d');
    // $e_date = date('Y-m-d');
// }
    
// if(isset($_GET['search'])){
    // if($s_date!='1970-01-01'){
        // $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    // }
    // $ad='';
    // if($_GET['level']){
      // $ad="level='".$_GET['level']."' and ";  
    // }
	 // if($_GET['status']=='Pending'){
         // $ad="status IN ('Open','Customer','Pending','Hold','Assigned','Resolved','In Progress','Customer Pending','Rejected','Reopen','Customer Reply','New Open') and "; 
    // }
    // else if($_GET['status']){
         // $ad="status='".$_GET['status']."' and "; 
    // }
	
	
	 // if($_GET['status']=='Pending'){
         // $ad="status In('Open','Customer Pending','Hold') and "; 
    // }
	
    // $aaa_key="";
    // if($_GET['keyword']){
        // $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   // }
    // $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['added_by']."%'";  
// } elseif (isset($_GET['c_search'])) {
    // $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
// } else {
   // $aaa="where company_id='".$_SESSION['company_id']."'";
            
// }


if(logged_userdata('level') == 'user'){
	$aaa .=" and department like '".$user_department."' and esc_lvl like '".$user_esc_lvl."' ";
	if($user_esc_lvl == '2'){
		$aaa .= " and assign_to = '".$_SESSION['user_id']."'";
	}

	if($user_esc_lvl == '3'){
		$aaa .= " and assign_to = '".$_SESSION['user_id']."'";
	}
}
?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

           $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>
<div class="row">
        <div class="col-md-12 pagination_new">
          <div class="col-md-9 col-sm-7 col-xs-12 no-padding"  style="margin:10px 0;">
            <div class="col-md-2 col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
		 
          <div class="col-md-3 col-sm-5 col-xs-12 text-right" style="padding: 5px 0;">
		  
			<button id="ticket_refresh" style="margin: 0px 4px; width: auto; height: 30px; background-color: #337ab7; border: 4px solid #337ab7; border-radius: 4px;">
				<i class="fa fa-refresh" id="refresh_icon" style="color: white;"></i>
			</button>
			
		  <button id="open_srch"style="margin: 0px 4px;width: auto;height: 30px;background-color:#337ab7;border:4px solid #337ab7;border-radius: 4px;"><i class="fa fa-search" style="color:white;"></i></button> 

          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <!--<li><a href='<?php echo $page_link; ?>add_ticket.php?p=1' 
      onclick='window.open("<?php echo $page_link; ?>add_ticket.php?p=1", "newwindow", "width=1340,height=800"); return false;'> <span class="fa fa-plus"></span> Add New Ticket</a></li>-->
	  
	  <?php if(has_permissions('SD_1')){?>
	  <li>
		<a
		href="javascript:void(0);" 
		title="Track" 
		onclick="openInNewTab('<?php echo $page_link; ?>add_ticket.php?p=1')">
	  
      <span class="fa fa-plus"></span> Add New Ticket</a>
   </a>
	  </li>
	  <?php } ?>
	  
            <li>
            <form action="support_ticket_export.php" method="get" enctype="multipart/form-data">
                <input name="tkt_id" value="<?php echo $_GET['tkt_id']; ?>" type="hidden">
                <input name="userid" value="<?php echo $_GET['userid']; ?>" type="hidden">
                <input name="added_by" value="<?php echo $_GET['added_by']; ?>" type="hidden">
                <input name="assign_to" value="<?php echo $_GET['assign_to']; ?>" type="hidden">
                <input name="level" value="<?php echo $_GET['level']; ?>" type="hidden">
                <input name="status" value="<?php echo $_GET['status']; ?>" type="hidden">
                <input name="service" value="<?php echo $_GET['service']; ?>" type="hidden">
                <input name="s_date" value="<?php echo $_GET['s_date']; ?>" type="hidden">
                <input name="e_date" value="<?php echo $_GET['e_date']; ?>" type="hidden">

                <!--<input name="userid" value="'.$_GET['userid'].'" type="hidden">
                <input name="mobile" value="'.$_GET['mobile'].'" type="hidden">-->
                <button type="submit" class="btn_download" value="Export Customer Details" name="export"><i
                        class="fa fa-download"></i> Download Tickets</button>
            </form>
               
            
            </li>
          </ul>
          </div>
		  
		     <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
			 
        </div>
        </div>
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'list_ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'list_ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','list_ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'list_ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>
<div class="row">
        <div class="col-md-12">
          <section class="search" id="hideshow"> 
          
            <form method="get" action="list_ticket.php?p=1" name="seach-box" id="search-box">
             <!-- <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>-->
                    <input type="hidden" name="p" value="1">
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Search by keywords">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics">
                    <option selected disabled>Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control" placeholder="Bank Details">
                    <option selected disabled>Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>
			   <?php if( in_array('8', $searchFiels)){ ?>
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
                  <select name="added_by" class="form-control js-example-diacritics">
                    <option selected disabled>Added By</option>
                    <?php echo $added_by ?> 
                  </select>
                </div> 
              </div>
			   <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="form-control js-example-diacritics">
                    <option selected disabled>Select Assignee Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option selected disabled>Select Status</option>
					 <option value="Pending">Pending</option> 
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" name="level" >
                    <option selected disabled>Select Priority Level</option>
                     <!-- <option>Critical</option>
                      <option>High</option>
                      <option>Medium</option>
                      <option>Low</option>
                      <option>Very Low</option>-->
					  
					  <?php echo display_priority($_SESSION['company_id'])?>
                      </select>
                </div>
              </div>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue" id="filter">
             </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> Added By</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

            

          </section>
        </div>
        </div>

        <?php
                                        if(isset($_POST['upload']))
                                        {
                                          $fname = $_FILES['file']['name'];
                                          echo 'Upload File Name is: ' .$fname. ' ';
                                          $chk_ext = explode(".", $fname);

                                          if (strtolower(end($chk_ext)) == "csv")
                                          {
                                            $file = $_FILES['file']['tmp_name'];
                                            //echo $file;
                                            $handle = fopen($file, "r");
                                            $check=1;
                                            while(($fileop = fgetcsv($handle, 1000, ","))!== false)
                                            {
                                           
                                            $subject = $fileop[0];
                                            //$cust_id = $fileop[1];
                                            $customer_name = $fileop[1];
                                            $department = $fileop[2];
                                            $category = $fileop[3];
                                            $service = $fileop[4];
                                            $level = $fileop[5];
                                            $description = $fileop[6];

                                            /*$esc_lvl = $fileop[7];
                                            $assign_to = $fileop[8];
                                            
                                            $status = $fileop[9];
                                            $date = $fileop[10];
                                            $company_id = $fileop[11];*/

                                            //$date = $fileop[7];
                                            //$date=date('Y-m-d',strtotime($date));
                                            
                                            if($check!=1)
                                            {
                                              $today = date("Y-m-d H:i:s");

                                              $qry_name = "select userid,email from customer where name='".$customer_name."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name = mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name = mysqli_fetch_array($rs_name);

                                              $cust_name = $row_name['userid'];
                                              $cust_id = $row_name['email'];
                                              

                                              /*$qry_name="select name,userid from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name=mysqli_fetch_array($rs_name);*/
                                                        
                                              $qry_tkt = "insert into support_tktdetails (cust_id, subject, department, esc_lvl, assign_to, category, service, level, status, description, date, company_id) values ('".$cust_id."','$subject', '$department', 1,'Not Assigned', '$category','$service', '$level', 'Open', '$description', '$today', '".$_SESSION['company_id']."')";

                                              $exe_tkt=$conn->query($qry_tkt);
                                              


                                              $qry_tkt_id = "select max(tkt_id) as id from support_tktdetails where cust_id='".$cust_id."' and company_id='".$_SESSION['company_id']."'";
                                                        $rs_tkt_id=$conn->query($qry_tkt_id);
                                                        $row_tkt_id=$rs_tkt_id->fetch_assoc();
                                                        $tkt_id=$row_tkt_id['id'];
                                                        
                                              $qry_tkt_trans = "insert into support_tkt_trans (tkt_id, cust_id, department, esc_lvl, status, level, remark, remark_adder, company_id) values('$tkt_id','".$cust_id."', '$department', 1, 'Open', '$level', '$description', '".$row_name['userid']."','".$_SESSION['company_id']."')";
                                                $exe_qry_tkt = mysqli_query($conn, $qry_tkt_trans);

                                    //code for mail
                                    $qry_info = "select * from user_support where company_id='".$_SESSION['company_id']."'";
                                    $rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
                                    $row_info = mysqli_fetch_assoc($rs_info);

                                    if($row_info['email_alert_sup']==1)
                                    {
                                      if($row_info['email_alert_user']==1)
                                    {       
                                        $qry_email = "select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email = $conn->query($qry_email);
                                        $row_email = $rs_email->fetch_assoc();
                                        $email = $row_email['email'];
                                              
                                        $qry_email1 = "select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email1 = $conn->query($qry_email1);
                                        $email1 ='';
                                        while($row_email1=$rs_email1->fetch_assoc())
                                        {
                                        $email1 .=','.$row_email1['email'];
                                        }
                                        $to = $_POST['cust_id'].$email1;
                                        //echo $to;

                                        $subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
                                        //echo $subject;
                                        $message = '';
                                        $message .= '<pre style=font-size:15px;>'.$_POST['description'].'</pre>';
                                        $message .= 'Priority: ' .display_priority_name($_POST['level']).'<br>';
                                        $message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
                                        $message .= 'URL: '.$row_info['url'].'<br><br>';
                                        $message .= 'Regards<br>';
                                        $message .= $row_name['name'];
                                        $message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
                                        $from = $_POST['cust_id'];
                                        //echo $from;
                                        //echo $message;
                                           $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
                                           $headers .= "CC: ".$email."\r\n";
                                           //echo $email;
                                            $headers .= "Content-type: text/html\r\n";
                                        mail($to,$subject,$message,$headers);
                                        }
                                        }
                                        }
                                          $check++;
                                            }
                                          fclose($handle);
                                          echo "Data uploaded Sussessfully";
                                            
                                          }
                                          else
                                          {
                                            echo "Invalid File...";
                                          }
                                          
                                        }

                                        ?>
										<style>
										@media screen and (max-width:768px){
											
												#table-margin{
													padding-right: 0px;
													padding-left: 0px;
												}
											}
											
											
.response-sla-wrapper {
    position: relative;
    display: inline-block;
}

.response-sla-badge {
    display: inline-block;
    padding: 5px 9px;
    color: #fff;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    white-space: nowrap;
}

.response-sla-met {
    background-color: #00a65a;
}

.response-sla-breached {
    background-color: #dd4b39;
}

.response-sla-pending {
    background-color: #f39c12;
}

.response-sla-default {
    background-color: #777;
}

.response-sla-tooltip {
    display: none;
    position: absolute;
    z-index: 99999;
    top: 30px;
    right: 0;
    width: 280px;
    padding: 12px;
    color: #333;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
    text-align: left;
    font-size: 12px;
    font-weight: normal;
    line-height: 20px;
}

.response-sla-wrapper:hover .response-sla-tooltip {
    display: block;
}

.response-sla-tooltip-title {
    padding-bottom: 6px;
    margin-bottom: 7px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
    font-weight: bold;
}

.response-sla-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.response-sla-row strong {
    white-space: nowrap;
}

.response-text-met {
    color: #00a65a;
    font-weight: bold;
}

.response-text-breached {
    color: #dd4b39;
    font-weight: bold;
}

.response-text-pending {
    color: #f39c12;
    font-weight: bold;
}

										
										
										</style>
										
										<style>



.response-sla-paused {
    background-color: #605ca8;
}

.response-text-paused {
    color: #605ca8;
    font-weight: bold;
}
</style>
    
        <section class="cus-list">
          <div class="container-fluid" id="table-margin">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary" style="margin-top:10px" >
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Tickets  </h4>
                    </div>
					 <div class="caption pull-right">
                      <h4 class="box-title">Total Tickets: <?php echo $a;?> </h4>
                    </div>
					
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  

                            
                          <div class="box-body sla-table-container">
    
                                   <div class="table-responsive sla-table-responsive">
                                     <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID</th>
                                          <th>Customer Name</th>
                                    <!--  <th>Agent Name</th>-->
                                          <th>SPOC Person Name</th>
                                          <th>Added By</th>
                                          <th>Assignee Name</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
										<th>Response SLA</th>
										<th>Action SLA</th>
										<th>Resolution SLA</th>
                                          <th>Ageing (in days)</th>
                                          <th>Date Opened</th>
										  <th>Last Updated</th>
                                          <th>Closed Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php






    $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";  
//echo $qrytrans; 
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
	
	
	$company_id = (int)$_SESSION['company_id'];

$tkt_id = $row['tkt_id'];
$tkt_id_safe = mysqli_real_escape_string($db, $tkt_id);

$ticket_priority = isset($row['level'])
    ? trim($row['level'])
    : '';

$ticket_created_at = $row['date'];

$customer_email = mysqli_real_escape_string(
    $db,
    $row['cust_id']
);


// ==========================================
// Customer SLA details
// ==========================================

$qry_name = "
    SELECT
        name,
        userid,
        contact,
        sla_title_id,
        support_availability
    FROM customer
    WHERE (
            email = '$customer_email'
            OR authority_email = '$customer_email'
          )
      AND company_id = '$company_id'
    LIMIT 1
";

$rs_name = mysqli_query($db, $qry_name)
    or die(mysqli_error($db));

$row_name = mysqli_fetch_assoc($rs_name);

$sla_title_id = !empty($row_name['sla_title_id'])
    ? (int)$row_name['sla_title_id']
    : 0;

$support_availability = !empty($row_name['support_availability'])
    ? trim($row_name['support_availability'])
    : 'Business Hours';


// ==========================================
// Get matrix according to SLA and priority
// ==========================================

$priority_safe = mysqli_real_escape_string(
    $db,
    $ticket_priority
);

$qry_matrix = "
    SELECT
        id,
        response_minutes,
        action_minutes,
		resolution_minutes
    FROM tbl_sla_matrix
    WHERE sla_title_id = '$sla_title_id'
      AND company_id = '$company_id'
      AND UPPER(TRIM(priority)) = UPPER('$priority_safe')
      AND status = 'Active'
    LIMIT 1
";

$rs_matrix = mysqli_query($db, $qry_matrix)
    or die(mysqli_error($db));

$row_matrix = mysqli_fetch_assoc($rs_matrix);

$response_minutes = isset($row_matrix['response_minutes'])
    ? (int)$row_matrix['response_minutes']
    : 0;

$action_minutes = isset($row_matrix['action_minutes'])
    ? (int)$row_matrix['action_minutes']
    : 0;
	
	$resolution_minutes = isset(
    $row_matrix['resolution_minutes']
)
    ? (int)$row_matrix['resolution_minutes']
    : 0;


// ==========================================
// Find first response from both tables
// ==========================================

$qry_first_response = "
    SELECT MIN(response_time) AS first_response_at
    FROM
    (
        SELECT `date` AS response_time
        FROM support_tkt_trans
        WHERE tkt_id = '$tkt_id_safe'
          AND response_given = 'Yes'
          AND `date` IS NOT NULL

        UNION ALL

        SELECT created_at AS response_time
        FROM ticket_history
        WHERE tkt_id = '$tkt_id_safe'
          AND created_at IS NOT NULL
    ) AS response_records
";

$rs_first_response = mysqli_query($db, $qry_first_response)
    or die(mysqli_error($db));

$row_first_response = mysqli_fetch_assoc($rs_first_response);

$first_response_at = !empty($row_first_response['first_response_at'])
    ? $row_first_response['first_response_at']
    : '';


// ==========================================
// Calculate response elapsed minutes
// ==========================================

// ==========================================
// Calculate response elapsed minutes
// Customer Pending duration will be excluded
// ==========================================

$current_ticket_status = isset($row['status'])
    ? trim($row['status'])
    : '';

$customer_pending_in = !empty($row['customer_pending_in'])
    ? $row['customer_pending_in']
    : '';

$customer_pending_out = !empty($row['customer_pending_out'])
    ? $row['customer_pending_out']
    : '';


// Response aa chuka hai to first response tak calculate
if ($first_response_at != '') {

    $calculation_end_time = $first_response_at;

} else {

    // Response nahi aaya to current time tak
    $calculation_end_time = date('Y-m-d H:i:s');
}


// Support type display
$support_upper = strtoupper(
    trim($support_availability)
);

if (
    $support_upper == '24X7' ||
    $support_upper == '24*7' ||
    $support_upper == '24×7'
) {
    $support_type_display = '24×7';
} else {
    $support_type_display = 'Business Hours';
}


// Calculate SLA after excluding Customer Pending
$response_calculation =
    calculate_response_minutes_excluding_pending(
        $ticket_created_at,
        $calculation_end_time,
        $support_availability,
        $current_ticket_status,
        $customer_pending_in,
        $customer_pending_out
    );

$response_elapsed_minutes =
    $response_calculation['elapsed_minutes'];

$customer_pending_minutes =
    $response_calculation['pending_minutes'];


// ==========================================
// Decide SLA response status
// ==========================================

$is_customer_pending = (
    strtoupper($current_ticket_status) ==
    'CUSTOMER PENDING'
);


if ($sla_title_id <= 0) {

    $response_sla_status = 'SLA Not Assigned';
    $response_sla_class = 'label-default';

} elseif ($response_minutes <= 0) {

    $response_sla_status = 'Matrix Not Found';
    $response_sla_class = 'label-default';

} elseif ($first_response_at != '') {

    /*
     * Response already given.
     * Check response was within SLA or not.
     */
    if (
        $response_elapsed_minutes <=
        $response_minutes
    ) {
        $response_sla_status = 'Met';
        $response_sla_class = 'label-success';

    } else {
        $response_sla_status = 'Breached';
        $response_sla_class = 'label-danger';
    }

} else {

    /*
     * Response not given.
     * अगर Customer Pending में जाने से पहले ही SLA breach
     * हो चुका था तो Breached ही दिखेगा।
     */
    if (
        $response_elapsed_minutes >
        $response_minutes
    ) {
        $response_sla_status = 'Breached';
        $response_sla_class = 'label-danger';

    /*
     * अभी Customer Pending है और SLA breach नहीं हुआ,
     * इसलिए timer paused रहेगा।
     */
    } elseif ($is_customer_pending) {

        $response_sla_status = 'Paused';
        $response_sla_class = 'label-primary';

    } else {

        $response_sla_status = 'Pending';
        $response_sla_class = 'label-warning';
    }
}


// Remaining or exceeded minutes
$response_difference =
    $response_minutes - $response_elapsed_minutes;


// ==========================================
// Badge and text CSS class mapping
// ==========================================

if ($response_sla_status == 'Met') {

    $response_badge_class = 'response-sla-met';
    $response_text_class = 'response-text-met';

} elseif ($response_sla_status == 'Breached') {

    $response_badge_class =
        'response-sla-breached';

    $response_text_class =
        'response-text-breached';

} elseif ($response_sla_status == 'Pending') {

    $response_badge_class =
        'response-sla-pending';

    $response_text_class =
        'response-text-pending';

} elseif ($response_sla_status == 'Paused') {

    $response_badge_class =
        'response-sla-paused';

    $response_text_class =
        'response-text-paused';

} else {

    $response_badge_class =
        'response-sla-default';

    $response_text_class = '';
}
	
	
	// ==========================================
// Find first task action datetime
// ==========================================

// ==========================================
// Check task created and first action started
// ==========================================

$qry_first_action = "
    SELECT
        COUNT(DISTINCT tc.sno) AS total_tasks,

        MIN(
            CASE
                WHEN th.start_date IS NOT NULL
                 AND th.start_date != ''
                 AND th.start_time IS NOT NULL
                 AND th.start_time != ''
                THEN STR_TO_DATE(
                    CONCAT(
                        th.start_date,
                        ' ',
                        th.start_time
                    ),
                    '%Y-%m-%d %H:%i:%s'
                )
                ELSE NULL
            END
        ) AS first_action_at

    FROM task_content AS tc

    LEFT JOIN task_timer_history AS th
        ON th.task_id = tc.sno

    WHERE tc.ticket_id = '$tkt_id_safe'
";

$rs_first_action = mysqli_query(
    $db,
    $qry_first_action
) or die(mysqli_error($db));

$row_first_action = mysqli_fetch_assoc(
    $rs_first_action
);


// Total tasks created for this ticket
$total_tasks = isset(
    $row_first_action['total_tasks']
)
    ? (int)$row_first_action['total_tasks']
    : 0;


// First time any task timer was started
$first_action_at = !empty(
    $row_first_action['first_action_at']
)
    ? $row_first_action['first_action_at']
    : '';


// Task created status
if ($total_tasks > 0) {

    $task_created_status = 'Task Created';

} else {

    $task_created_status = 'Task Not Created';
}


// Action/timer status
if ($first_action_at != '') {

    $action_started_status = 'Action Started';

} elseif ($total_tasks > 0) {

    $action_started_status = 'Timer Not Started';

} else {

    $action_started_status = 'Action Not Started';
}

// ==========================================
// Calculate Action SLA elapsed minutes
// ==========================================

if ($first_action_at != '') {

    // Action start ho chuka hai
    $action_calculation_end_time =
        $first_action_at;

} else {

    // Task/action start nahi hua
    $action_calculation_end_time =
        date('Y-m-d H:i:s');
}


/*
 * Response SLA mein jo Customer Pending exclude
 * karne wala function banaya tha, wahi Action ke
 * liye bhi use hoga.
 */
$action_calculation =
    calculate_response_minutes_excluding_pending(
        $ticket_created_at,
        $action_calculation_end_time,
        $support_availability,
        $current_ticket_status,
        $customer_pending_in,
        $customer_pending_out
    );

$action_elapsed_minutes =
    $action_calculation['elapsed_minutes'];

$action_pending_minutes =
    $action_calculation['pending_minutes'];
	
	
	
	// ==========================================
// Decide Action SLA status
// ==========================================

$is_customer_pending = (
    strtoupper(trim($current_ticket_status)) ==
    'CUSTOMER PENDING'
);


if ($sla_title_id <= 0) {

    $action_sla_status = 'SLA Not Assigned';
    $action_badge_class = 'response-sla-default';

} elseif ($action_minutes <= 0) {

    $action_sla_status = 'Matrix Not Found';
    $action_badge_class = 'response-sla-default';

} elseif ($first_action_at != '') {

    /*
     * Action start ho chuka hai.
     */
    if ($action_elapsed_minutes <= $action_minutes) {

        $action_sla_status = 'Met';
        $action_badge_class = 'response-sla-met';

    } else {

        $action_sla_status = 'Breached';
        $action_badge_class = 'response-sla-breached';
    }

} else {

    /*
     * Task nahi bana ya task start nahi hua.
     */
    if ($action_elapsed_minutes > $action_minutes) {

        $action_sla_status = 'Breached';
        $action_badge_class = 'response-sla-breached';

    } elseif ($is_customer_pending) {

        $action_sla_status = 'Paused';
        $action_badge_class = 'response-sla-paused';

    } else {

        $action_sla_status = 'Pending';
        $action_badge_class = 'response-sla-pending';
    }
}


// Remaining or exceeded time
$action_difference =
    $action_minutes - $action_elapsed_minutes;
	
	
	
	// ==========================================
// Resolution SLA calculation
// ==========================================

$resolved_at = !empty($row['resolved_at'])
    ? $row['resolved_at']
    : '';


// Ticket resolve/close ho chuka hai
if ($resolved_at != '') {

    $resolution_calculation_end_time =
        $resolved_at;

} else {

    // Abhi resolve nahi hua
    $resolution_calculation_end_time =
        date('Y-m-d H:i:s');
}


// Customer Pending duration exclude karke calculation
$resolution_calculation =
    calculate_response_minutes_excluding_pending(
        $ticket_created_at,
        $resolution_calculation_end_time,
        $support_availability,
        $current_ticket_status,
        $customer_pending_in,
        $customer_pending_out
    );

$resolution_elapsed_minutes =
    $resolution_calculation['elapsed_minutes'];

$resolution_pending_minutes =
    $resolution_calculation['pending_minutes'];


// ==========================================
// Decide Resolution SLA status
// ==========================================

if ($sla_title_id <= 0) {

    $resolution_sla_status =
        'SLA Not Assigned';

    $resolution_badge_class =
        'response-sla-default';

} elseif ($resolution_minutes <= 0) {

    $resolution_sla_status =
        'Matrix Not Found';

    $resolution_badge_class =
        'response-sla-default';

} elseif ($resolved_at != '') {

    // Ticket resolve/close ho chuka hai
    if (
        $resolution_elapsed_minutes <=
        $resolution_minutes
    ) {
        $resolution_sla_status = 'Met';

        $resolution_badge_class =
            'response-sla-met';

    } else {
        $resolution_sla_status = 'Breached';

        $resolution_badge_class =
            'response-sla-breached';
    }

} else {

    // Ticket abhi resolve nahi hua
    if (
        $resolution_elapsed_minutes >
        $resolution_minutes
    ) {
        $resolution_sla_status = 'Breached';

        $resolution_badge_class =
            'response-sla-breached';

    } elseif ($is_customer_pending) {

        $resolution_sla_status = 'Paused';

        $resolution_badge_class =
            'response-sla-paused';

    } else {

        $resolution_sla_status = 'Pending';

        $resolution_badge_class =
            'response-sla-pending';
    }
}


// Remaining or exceeded time
$resolution_difference =
    $resolution_minutes -
    $resolution_elapsed_minutes;
	
  echo "<tr";
      if ($o==0)
    {
        
    
        $o=1;
    }
    else
    {
    //echo' style="background-color:#cfeafc; "';
        $o=0;
    }
	
	//ageing calculation
										$ticket_add_date = $row['date']; 
										$status = $row['status'];
										$closed_date = $row['closed_date'] ?? null; 

$ticket_add_date_dt = new DateTime($ticket_add_date);

if ($status !== 'Closed') {
    $end_date = new DateTime();
} else {
    $end_date = new DateTime($closed_date);
}

$interval = $end_date->diff($ticket_add_date_dt);
$ageing_days = $interval->days; 

  $qry_name = "select name, userid,contact from customer where 1 and (email='".$row['cust_id']."' OR authority_email = '".$row['cust_id']."') AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
 
  
 
  
  
	$qry_name12 = "select name,display_username from user where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name12 = mysqli_query($conn, $qry_name12);
	$row_name12 = mysqli_fetch_array($rs_name12);  
  
 
	$qry_name78 = "select name,display_username from user where userid='".$row['assign_to']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name78 = mysqli_query($conn, $qry_name78);
	$row_name78 = mysqli_fetch_array($rs_name78);         
  
  
 
   $qry_name123 = "select name from customer where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  $rs_name123 = mysqli_query($conn, $qry_name123);
  $row_name123 = mysqli_fetch_array($rs_name123);



  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  $cutomer_contact = $row_name['contact'];

  $department = display_department_name($row['department']);
  $subject = $row['subject'];
  $status = $row['status'];
  
  $level = display_priority_name(
    $row['level']);
  
  
 
		$date_opened = formatDateByCompany($row['date']);
		$hasTime = (date('H:i:s', strtotime($row['date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $date_opened)) {
    $date_opened .= ' ' . date('H:i:s A', strtotime($row['date']));
}

$last_update = formatDateByCompany($row['last_update']);
		$hasTime = (date('H:i:s', strtotime($row['last_update'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $last_update)) {
    $last_update .= ' ' . date('H:i:s', strtotime($row['last_update']));
}


$closed_date = formatDateByCompany($row['closed_date']);
		$hasTime = (date('H:i:s', strtotime($row['closed_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $closed_date)) {
    $closed_date .= ' ' . date('H:i:s', strtotime($row['closed_date']));
}

if ($response_sla_status == 'Met') {

    $response_badge_class = 'response-sla-met';
    $response_text_class = 'response-text-met';

} elseif ($response_sla_status == 'Breached') {

    $response_badge_class = 'response-sla-breached';
    $response_text_class = 'response-text-breached';

} elseif ($response_sla_status == 'Pending') {

    $response_badge_class = 'response-sla-pending';
    $response_text_class = 'response-text-pending';

} else {

    $response_badge_class = 'response-sla-default';
    $response_text_class = '';
}


  $tkt_id = $row['tkt_id'];
  ?>
  <tr>
    <td class="text-center"><?=$tkt_id;?></td>
    <td><?=mb_substr($customer_name,0,17);?></td>
    <td><?=$contact_person;?></td>
    <td>
	<?php  
	if($row_name12['display_username']!=''){
		echo $row_name12['display_username'];
	}
	elseif($row_name123['name']!=''){
		echo $row_name123['name'];
	}
	else{
		echo '--';     
	}
	
	if($row['email_date_check']){
		echo " (E-Ticket)";
	}
	?>
	
	
	</td>
    <td>
	<?php
	if($row_name78['display_username']!=''){
		echo $row_name78['display_username'];
	}
	else{
		echo "Not Assigned";      
	}
	
	?>          
	</td>
    <td><?=$department;?></td>
		<td><a href="javascript:void(0);" title="<?=$subject?>" onclick="openInNewTab('edit_ticket.php?id=<?=$tkt_id;?>');">
		<b><?=mb_substr($subject, 0, 25);?></b>
	</a></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
	
	<td>
    <div class="response-sla-wrapper">

        <!-- Visible status -->
        <span class="response-sla-badge <?php echo $response_badge_class; ?>">
           <?php echo display_sla_status($response_sla_status); ?>
            <i class="fa fa-info-circle"></i>
        </span>

        <!-- Hover details -->
        <div class="response-sla-tooltip">

            <div class="response-sla-tooltip-title">
                Response SLA Details
            </div>

            <div class="response-sla-row">
                <strong>SLA Target:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $response_minutes
                    );
                    ?>
                </span>
            </div>

            <div class="response-sla-row">
                <strong>Support Type:</strong>

                <span>
                    <?php echo $support_type_display; ?>
                </span>
            </div>

            <div class="response-sla-row">
                <strong>Ticket Created:</strong>

                <span>
                    <?php
                    echo date(
                        'd-m-Y h:i A',
                        strtotime($ticket_created_at)
                    );
                    ?>
                </span>
            </div>

            <div class="response-sla-row">
                <strong>First Response:</strong>

                <span>
                    <?php
                    if ($first_response_at != '') {
                        echo date(
                            'd-m-Y h:i A',
                            strtotime($first_response_at)
                        );
                    } else {
                        echo 'Not Responded';
                    }
                    ?>
                </span>
            </div>

            <div class="response-sla-row">
                <strong>Elapsed Time:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $response_elapsed_minutes
                    );
                    ?>
                </span>
            </div>
			
			<?php if ($customer_pending_minutes > 0) { ?>

    <div class="response-sla-row">
        <strong>Pending Time Excluded:</strong>

        <span class="response-text-paused">
            <?php
            echo display_sla_minutes(
                $customer_pending_minutes
            );
            ?>
        </span>
    </div>

<?php } ?>


<?php if (
    $is_customer_pending &&
    $first_response_at == ''
) { ?>

    <div class="response-sla-row">
        <strong>SLA Timer:</strong>

        <span class="response-text-paused">
            Paused
        </span>
    </div>

<?php } ?>

            <?php if (
    $response_sla_status == 'Pending' &&
    !$is_customer_pending
) { ?>

                <div class="response-sla-row">
                    <strong>Remaining:</strong>

                    <span class="response-text-pending">
                        <?php
                        echo display_sla_minutes(
                            abs($response_difference)
                        );
                        ?>
                    </span>
                </div>

           <?php } elseif (
    $response_sla_status == 'Breached' &&
    !$is_customer_pending
) { ?>

                <div class="response-sla-row">
                    <strong>Exceeded By:</strong>

                    <span class="response-text-breached">
                        <?php
                        echo display_sla_minutes(
                            abs($response_difference)
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>

            <div class="response-sla-row">
                <strong>Status:</strong>

                <span class="<?php echo $response_text_class; ?>">
                    <?php echo $response_sla_status; ?>
                </span>
            </div>

        </div>
    </div>
</td>

<td>
    <div class="response-sla-wrapper">

        <!-- Sirf status visible rahega -->
        <span class="response-sla-badge <?php echo $action_badge_class; ?>">
           <?php echo display_sla_status($action_sla_status); ?>
            <i class="fa fa-info-circle"></i>
        </span>


        <!-- Hover par complete Action SLA details -->
        <div class="response-sla-tooltip">

            <div class="response-sla-tooltip-title">
                Action SLA Details
            </div>


            <!-- SLA Target -->
            <div class="response-sla-row">
                <strong>SLA Target:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $action_minutes
                    );
                    ?>
                </span>
            </div>


            <!-- Support Type -->
            <div class="response-sla-row">
                <strong>Support Type:</strong>

                <span>
                    <?php echo $support_type_display; ?>
                </span>
            </div>


            <!-- Ticket Created -->
            <div class="response-sla-row">
                <strong>Ticket Created:</strong>

                <span>
                    <?php
                    echo date(
                        'd-m-Y h:i A',
                        strtotime($ticket_created_at)
                    );
                    ?>
                </span>
            </div>


            <!-- Task Created or Not -->
            <div class="response-sla-row">
                <strong>Task:</strong>

                <span>
                    <?php echo $task_created_status; ?>
                </span>
            </div>


            <!-- Total Tasks -->
            <?php if ($total_tasks > 0) { ?>

                <div class="response-sla-row">
                    <strong>Total Tasks:</strong>

                    <span>
                        <?php echo $total_tasks; ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Action Timer Status -->
            <div class="response-sla-row">
                <strong>Action:</strong>

                <span>
                    <?php echo $action_started_status; ?>
                </span>
            </div>


            <!-- First Action Start -->
            <div class="response-sla-row">
                <strong>First Action:</strong>

                <span>
                    <?php
                    if ($first_action_at != '') {

                        echo date(
                            'd-m-Y h:i A',
                            strtotime($first_action_at)
                        );

                    } else {

                        echo 'Not Started';
                    }
                    ?>
                </span>
            </div>


            <!-- Elapsed SLA Time -->
            <div class="response-sla-row">
                <strong>Elapsed Time:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $action_elapsed_minutes
                    );
                    ?>
                </span>
            </div>


            <!-- Customer Pending Excluded -->
            <?php if ($action_pending_minutes > 0) { ?>

                <div class="response-sla-row">
                    <strong>Pending Excluded:</strong>

                    <span class="response-text-paused">
                        <?php
                        echo display_sla_minutes(
                            $action_pending_minutes
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Remaining Time -->
            <?php if ($action_sla_status == 'Pending') { ?>

                <div class="response-sla-row">
                    <strong>Remaining:</strong>

                    <span class="response-text-pending">
                        <?php
                        echo display_sla_minutes(
                            abs($action_difference)
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Exceeded Time -->
            <?php if ($action_sla_status == 'Breached') { ?>

                <div class="response-sla-row">
                    <strong>Exceeded By:</strong>

                    <span class="response-text-breached">
                        <?php
                        echo display_sla_minutes(
                            abs($action_difference)
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Paused -->
            <?php if ($action_sla_status == 'Paused') { ?>

                <div class="response-sla-row">
                    <strong>SLA Timer:</strong>

                    <span class="response-text-paused">
                        Paused
                    </span>
                </div>

            <?php } ?>


            <!-- Final Status -->
            <div class="response-sla-row">
                <strong>Status:</strong>

                <?php if ($action_sla_status == 'Met') { ?>

                    <span class="response-text-met">
                        Met
                    </span>

                <?php } elseif (
                    $action_sla_status == 'Breached'
                ) { ?>

                    <span class="response-text-breached">
                        Breached
                    </span>

                <?php } elseif (
                    $action_sla_status == 'Pending'
                ) { ?>

                    <span class="response-text-pending">
                        Pending
                    </span>

                <?php } elseif (
                    $action_sla_status == 'Paused'
                ) { ?>

                    <span class="response-text-paused">
                        Paused
                    </span>

                <?php } else { ?>

                    <span>
                        <?php echo $action_sla_status; ?>
                    </span>

                <?php } ?>
            </div>

        </div>
    </div>
</td>


<td>
    <div class="response-sla-wrapper">

        <!-- Visible Resolution status -->
        <span class="response-sla-badge <?php echo $resolution_badge_class; ?>">
            <?php echo display_sla_status($resolution_sla_status); ?>
            <i class="fa fa-info-circle"></i>
        </span>


        <!-- Hover details -->
        <div class="response-sla-tooltip">

            <div class="response-sla-tooltip-title">
                Resolution SLA Details
            </div>


            <!-- Target -->
            <div class="response-sla-row">
                <strong>SLA Target:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $resolution_minutes
                    );
                    ?>
                </span>
            </div>


            <!-- Support type -->
            <div class="response-sla-row">
                <strong>Support Type:</strong>

                <span>
                    <?php echo $support_type_display; ?>
                </span>
            </div>


            <!-- Ticket created -->
            <div class="response-sla-row">
                <strong>Ticket Created:</strong>

                <span>
                    <?php
                    echo date(
                        'd-m-Y h:i A',
                        strtotime($ticket_created_at)
                    );
                    ?>
                </span>
            </div>


            <!-- Current ticket status -->
            <div class="response-sla-row">
                <strong>Ticket Status:</strong>

                <span>
                    <?php
                    echo htmlspecialchars(
                        $current_ticket_status,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                </span>
            </div>


            <!-- Resolved date -->
            <div class="response-sla-row">
                <strong>Resolved At:</strong>

                <span>
                    <?php
                    if ($resolved_at != '') {

                        echo date(
                            'd-m-Y h:i A',
                            strtotime($resolved_at)
                        );

                    } else {

                        echo 'Not Resolved';
                    }
                    ?>
                </span>
            </div>


            <!-- Elapsed -->
            <div class="response-sla-row">
                <strong>Elapsed Time:</strong>

                <span>
                    <?php
                    echo display_sla_minutes(
                        $resolution_elapsed_minutes
                    );
                    ?>
                </span>
            </div>


            <!-- Customer Pending excluded -->
            <?php if (
                $resolution_pending_minutes > 0
            ) { ?>

                <div class="response-sla-row">
                    <strong>Pending Excluded:</strong>

                    <span class="response-text-paused">
                        <?php
                        echo display_sla_minutes(
                            $resolution_pending_minutes
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Remaining -->
            <?php if (
                $resolution_sla_status == 'Pending'
            ) { ?>

                <div class="response-sla-row">
                    <strong>Remaining:</strong>

                    <span class="response-text-pending">
                        <?php
                        echo display_sla_minutes(
                            abs($resolution_difference)
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Exceeded -->
            <?php if (
                $resolution_sla_status == 'Breached'
            ) { ?>

                <div class="response-sla-row">
                    <strong>Exceeded By:</strong>

                    <span class="response-text-breached">
                        <?php
                        echo display_sla_minutes(
                            abs($resolution_difference)
                        );
                        ?>
                    </span>
                </div>

            <?php } ?>


            <!-- Timer paused -->
            <?php if (
                $resolution_sla_status == 'Paused'
            ) { ?>

                <div class="response-sla-row">
                    <strong>SLA Timer:</strong>

                    <span class="response-text-paused">
                        Paused
                    </span>
                </div>

            <?php } ?>


            <!-- Final status -->
            <div class="response-sla-row">
                <strong>Status:</strong>

                <?php if (
                    $resolution_sla_status == 'Met'
                ) { ?>

                    <span class="response-text-met">
                        Met
                    </span>

                <?php } elseif (
                    $resolution_sla_status == 'Breached'
                ) { ?>

                    <span class="response-text-breached">
                        Breached
                    </span>

                <?php } elseif (
                    $resolution_sla_status == 'Pending'
                ) { ?>

                    <span class="response-text-pending">
                        Pending
                    </span>

                <?php } elseif (
                    $resolution_sla_status == 'Paused'
                ) { ?>

                    <span class="response-text-paused">
                        Paused
                    </span>

                <?php } else { ?>

                    <span>
                        <?php echo $resolution_sla_status; ?>
                    </span>

                <?php } ?>
            </div>

        </div>
    </div>
</td>

    <td style="text-align: center;"><span class='active'><?=$ageing_days?></span></td>
	
    <td><?=$date_opened;?></td>
	
	<td><?=$last_update;?></td>
	<td><?php
if($row['closed_date']=='0000-00-00 00:00:00' or $row['closed_date']==''){
	echo '--';
}
else{
	echo $closed_date;
}
	?></td>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id;?>">
        <li><a href="javascript:void(0);" onclick="openInNewTab('edit_ticket.php?id=<?=$tkt_id;?>');" class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
		<!--<li> <?php echo"<a class=''  href='lead_chat_bot.php?id=" . $cutomer_contact . "&person_name=".$customer_name."' title='Add Log'><i class='fa fa-whatsapp'></i> Whatsapp Chat</a>";?></li>-->
		
		<li>
  <?php
    echo "<a class='' href='javascript:void(0)' onclick=\"openInNewTab('lead_chat_bot.php?id={$cutomer_contact}&person_name={$customer_name}')\" title='Add Log'><i class='fa fa-whatsapp'></i> Whatsapp Chat</a>";
  ?>
</li>   

		
		
        <li><a href='delete_ticket.php?id=<?=$tkt_id;?>' title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
      </ul>
    </td>
  </tr>

<?php
}

?>

                       
                           <tbody>
                        </table>
                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>


<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }
  
    $(document).on("click", function(e) {
    if (!$(e.target).closest('.tbl_actn_btn, .tbl_actn_btn_menu').length) {
        $(".tbl_actn_btn_menu").slideUp("slow");
    }
}); 

  
</script>
<script>
    function refreshTickets() {
        const button = document.getElementById("ticket_refresh");
        const icon = document.getElementById("refresh_icon");

        // Disable button and add rotating animation
        button.classList.add("disabled");
        icon.classList.add("rotating");

        // Trigger the URL request
        fetch("<?= ADMIN_URL?>/recive_mail_zapier.php")
            .then((response) => {
                if (response.ok) {
                    return response.text(); // Process response if needed
                } else {
                    throw new Error("Failed to refresh");
                }
            })
            .then((data) => {
                console.log("Refresh completed:", data);
                // Refresh the page after execution
                location.reload();
            })
            .catch((error) => {
                console.error("Error during refresh:", error);
            })
            .finally(() => {
                // Remove rotating animation and enable button
                icon.classList.remove("rotating");
                button.classList.remove("disabled");
            });
    }

    // Manual click listener
    document.getElementById("ticket_refresh").addEventListener("click", refreshTickets);

    // Auto refresh every 15 minutes (900,000 milliseconds)
    setInterval(refreshTickets, 900000);
</script>

