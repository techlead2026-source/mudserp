<?php
include_once "chklogin.php";
set_time_limit(0);
ini_set('memory_limit', '-1');
     if ($val==1)
     {

$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Download MIS";                            
$file_type = "vnd.ms-excel";
$file_ending = "xls";
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Download MIS .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

	if($_GET['submit'] == '1'){
    
    $selected_month = $_GET['select_month'];
    $selected_year = $_GET['select_year'];
    
    $from_date = $selected_year . '-' . $selected_month . '-01';
    $to_date   = $selected_year . '-' . $selected_month . '-31';
}
else{
	$selected_month = date('m');
    $selected_year = date('Y');
    
    $from_date = $selected_year . '-' . $selected_month . '-01';
    $to_date   = $selected_year . '-' . $selected_month . '-31';
}


$all_users = array();
	function getTeamMembers($manager_sno, $month, $year, $conn, &$all_users)
{
    $qry = "
    SELECT u.sno
    FROM team_management tm
    INNER JOIN user u
        ON u.userid = tm.userid
    WHERE tm.reporting_manager = '$manager_sno'
    AND tm.month = '$month'
    AND tm.year = '$year'
    ";

    $rs = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($rs))
    {
        $all_users[] = $row['sno'];

        // Is member ke niche jo members hain unko bhi lao
        getTeamMembers(
            $row['sno'],
            $month,
            $year,
            $conn,
            $all_users
        );
    }
}



function getTeamMembersforadd(
    $manager_sno,
    $month,
    $year,
    $conn,
    &$team_users_for_add,
    $max_level
)
{
     $qry = "
    SELECT
        tm.user_level,
        u.sno
    FROM team_management tm
    INNER JOIN user u
        ON u.userid = tm.userid
    WHERE tm.reporting_manager = '$manager_sno'
    AND tm.month = '$month'
    AND tm.year = '$year'
    ";

    $rs = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($rs))
    {
        // Sirf required level wale users add karo
        if($row['user_level'] <= $max_level)
        {
            $team_users_for_add[] = $row['sno'];
        }

        // Niche ki hierarchy bhi check karo
        getTeamMembersforadd(
            $row['sno'],
            $month,
            $year,
            $conn,
            $team_users_for_add,
            $max_level
        );
    }
}



//echo $selected_month; die;

$company_id = $_SESSION['company_id'];
$selected_month1 = (int)$selected_month;
		
		$qry_sel = "select * from tbl_wave_off where company_id = '$company_id' and month='$selected_month1' and year ='$selected_year' order by id ASC Limit 1";
			$rs_sel = mysqli_query($conn,$qry_sel);
			$row_sel = mysqli_fetch_assoc($rs_sel);
			$individual_amt = isset($row_sel['individual_amount']) ? $row_sel['individual_amount'] : 0;
$team_amount       = isset($row_sel['team_amount']) ? $row_sel['team_amount'] : 0;
$floor_amount      = isset($row_sel['floor_amount']) ? $row_sel['floor_amount'] : 0;

?>
<?php 
echo "SNo" ."\t". "Name" ."\t". "ERP Code" ."\t". "Date of Joining" ."\t". "Status" ."\t". "Fixed Target Amt." ."\t". "Variable Target Amt." ."\t". "Total Target Amt." ."\t". "Fresh Amt." ."\t". "Sales Amt." ."\t". "Associate Payments (Broker)" ."\t". "Net Sale" ."\t". "Ticket Created Count" ."\t". "Achieved Target(%)" ."\t". "Incentive (%)" ."\t". "Individual Incentive Amt." ."\t". "CREDIT NOTE." ."\n";
?>

<?php 



// NEW CONDTION FOR WAVE OFF FOR FLOOR CONDTION  

 $gettargets = "
SELECT emp_id, target_amt
FROM emp_target 
WHERE month = '$selected_month' 
AND year = '$selected_year'
AND company_id = '".$_SESSION['company_id']."'
";

$rs_targets = mysqli_query($conn, $gettargets);


// TOTALS
$totalTarget  = 0;
$totalSales   = 0;
$totalExpense = 0;

$monthly_sales_amount_join = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$monthly_expense_amount_join = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);


while($rowTargetData = mysqli_fetch_assoc($rs_targets)){

    $targetEmpId = $rowTargetData['emp_id'];
	
	// echo "<pre>";
	//echo $targetEmpId . "<br>";
	


    // USER ID
    $qryUserIdFetch = "SELECT userid FROM user WHERE sno = '$targetEmpId'";
    $rsUserIdFetch = mysqli_query($conn,$qryUserIdFetch);
    $rowUserIdFetch = mysqli_fetch_assoc($rsUserIdFetch);

    $targetUserId = $rowUserIdFetch['userid'];


    // JOIN DATE
    $qryEmployeeJoinDate = "
    SELECT join_date 
    FROM employee 
    WHERE company = '".$_SESSION['company']."' 
    AND eid = '".$targetUserId."'
    ";

    $rsEmployeeJoinDate = mysqli_query($conn, $qryEmployeeJoinDate);
    $rowEmployeeJoinDate = mysqli_fetch_assoc($rsEmployeeJoinDate);

    $employeeJoinDate = date('Y-m-d', strtotime($rowEmployeeJoinDate['join_date']));


    /*
    ===========================
    SALES CALCULATION (FIXED)
    ===========================
    */

    $qrySupportTickets = "
    SELECT * 
    FROM support_tktdetails 
    WHERE add_by = '".$targetEmpId."'
    AND company_id ='".$_SESSION['company_id']."'
    AND DATE(date) >= '$employeeJoinDate'
    ";

    $rsSupportTickets = mysqli_query($conn, $qrySupportTickets);

    while($rowSupportTicket = mysqli_fetch_assoc($rsSupportTickets)){

        // ticket id fix
        if ($rowSupportTicket['sub_ticket']) {

            if ($rowSupportTicket['sub_ticket'] == ' A') {
                $finalTicketId = trim($rowSupportTicket['tkt_id'].$rowSupportTicket['sub_ticket']);
            } else {
                $finalTicketId = trim($rowSupportTicket['sub_ticket']);
            }

        } else {
            $finalTicketId = trim($rowSupportTicket['tkt_id']);
        }


        // SALES PRE
       $qrySalesPre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$finalTicketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

        $rsSalesPre = mysqli_query($conn, $qrySalesPre);

        while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

            $salesMaxId = $rowSalesPre['maxid'];
            $salesRate  = $rowSalesPre['rate'];

            // SALES TABLE (your query kept SAME)
            $qry_sales_join = "
            SELECT p_date
            FROM sales
            WHERE maxid = '".$salesMaxId."'
            AND MONTH(p_date) = '".$selected_month."'
            AND YEAR(p_date) = '".$selected_year."'
            AND company = '".$_SESSION['company']."'
            ";

            $rs_sales_join = mysqli_query($conn, $qry_sales_join);

            while($row_sales_join = mysqli_fetch_assoc($rs_sales_join)){

                $sales_month_join = date('m', strtotime($row_sales_join['p_date']));

                if(isset($monthly_sales_amount_join[$sales_month_join])){
                    $monthly_sales_amount_join[$sales_month_join] += $salesRate;
                }

                $totalSales += $salesRate;
            }
        }
    }


    /*
    ===========================
    EXPENSE CALCULATION (FIXED)
    ===========================
    */

    // $qryExpense = "
    // SELECT SUM(e.amt) AS total_expense_amount
    // FROM emp_expenses e
    // JOIN support_tktdetails s
    // ON e.ticket_id =
    // CASE
        // WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END
    // WHERE s.add_by = '".$targetEmpId."'
    // AND DATE(s.date) >= '".$employeeJoinDate."'
    // AND e.type = 'Commissions and fees'
    // AND MONTH(e.date) = '".$selected_month."'
    // AND YEAR(e.date) = '".$selected_year."'
    // ";
	
	$qryExpense = "
    SELECT SUM(pp.amt) AS total_expense_amount

    FROM purchase_pre pp

    INNER JOIN purchase p
        ON pp.maxid = p.maxid

    INNER JOIN support_tktdetails s
        ON pp.ticket_id =
        CASE
            WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
            WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            ELSE s.sub_ticket
        END

    WHERE s.add_by = '".$targetEmpId."'
    AND DATE(s.date) >= '".$employeeJoinDate."'

    AND pp.acc_n = 'Commissions and fees'

    AND MONTH(p.p_date) = '".$selected_month."'
    AND YEAR(p.p_date) = '".$selected_year."'
    ";

    $rsExpense = mysqli_query($conn,$qryExpense);
    $rowExpense = mysqli_fetch_assoc($rsExpense);

    $totalExpense += $rowExpense['total_expense_amount'];

    $monthly_expense_amount_join[str_pad($selected_month,2,'0',STR_PAD_LEFT)]
        += $rowExpense['total_expense_amount'];

    /*
    ===========================
    TARGET
    ===========================
    */
    $totalTarget += $rowTargetData['target_amt'];
}


/*
===========================
FINAL OUTPUT
===========================
*/

$monthNames = array(
    '04'=>'April','05'=>'May','06'=>'June','07'=>'July',
    '08'=>'August','09'=>'September','10'=>'October','11'=>'November',
    '12'=>'December','01'=>'January','02'=>'February','03'=>'March'
);


// SALES
// echo "<h2>SALES</h2>";
// foreach($monthNames as $k => $v){

    // $val = isset($monthly_sales_amount_join[$k]) 
           // ? $monthly_sales_amount_join[$k] 
           // : 0;

    // echo $v." : ".$val."<br>";
// }


// EXPENSE
// echo "<h2>EXPENSE</h2>";
// foreach($monthNames as $k => $v){

    // $val = isset($monthly_expense_amount_join[$k]) 
           // ? $monthly_expense_amount_join[$k] 
           // : 0;

    // echo $v." : ".$val."<br>";
// }


// NET
// echo "<h2>NET SALES</h2>";
// foreach($monthNames as $k => $v){

    // $sale = isset($monthly_sales_amount_join[$k]) 
            // ? $monthly_sales_amount_join[$k] 
            // : 0;

    // $exp  = isset($monthly_expense_amount_join[$k]) 
            // ? $monthly_expense_amount_join[$k] 
            // : 0;

    // $net = $sale - $exp;

    // echo $v." : ".$net."<br>";
// }


// FINAL TOTALS
// echo "<hr>";

// echo "TOTAL TARGET : ".$totalTarget."<br>";
// echo "TOTAL SALES  : ".$totalSales."<br>";
// echo "TOTAL EXP    : ".$totalExpense."<br>";

// echo "NET TOTAL    : ".($totalSales - $totalExpense)."<br>";

$net_sale_difference = $totalSales - $totalExpense;
 $sale_target_diff = $net_sale_difference - $totalTarget;
//echo $floor_amount ;




 $getTargetQuery_new = "
SELECT emp_id
FROM emp_target 
WHERE month = '$selected_month' 
AND year = '$selected_year'
AND company_id = '".$_SESSION['company_id']."'
AND target_amt IS NOT NULL
AND target_amt != '0'
";

$rsTarget_new = mysqli_query($conn, $getTargetQuery_new);

$targetEmpIds = array();

while($rowTarget_new = mysqli_fetch_assoc($rsTarget_new)){
    $targetEmpIds[] = $rowTarget_new['emp_id'];
}
$targetEmpIdsString = "'".implode("','", $targetEmpIds)."'";
?>

<?php 

$resigned_emp_ids = array();

$getresemp = "SELECT eid 
              FROM employee 
              WHERE status='Resigned' 
              AND company='".$_SESSION['company']."'";

$rsresemp = mysqli_query($conn, $getresemp);

while($rowresemp = mysqli_fetch_assoc($rsresemp)){
    $resigned_emp_ids[] = $rowresemp['eid'];
}
//$not_in = implode("','", $resigned_emp_ids);

$notInCondition = '';

if(!empty($resigned_emp_ids)){
    $notInCondition = " AND userid NOT IN ('" . implode("','", $resigned_emp_ids) . "')";
}


if(!empty($_GET['select_order_by'])){
		 $qry_all_users = "
SELECT reporting_level
FROM team_management
WHERE reporting_manager='".$_GET['select_order_by']."'
AND month='".(int)$selected_month1."'
AND year='$selected_year'
LIMIT 1";
$rs_all_users  = mysqli_query($conn,$qry_all_users);
$row_all_users = mysqli_fetch_assoc($rs_all_users);
$reporting_level_search = $row_all_users['reporting_level'];

	if($reporting_level_search > 1){
		 $max_level_search = $reporting_level_search - 1;
		 
		 getTeamMembers(
    $_GET['select_order_by'],
    $selected_month1,
    $selected_year,
    $conn,
    $all_users
);

  
	
	}
	
	
	
	$user_sno = $all_users;
	$search_sno = $_GET['select_order_by'];
$user_sno[] = $search_sno;
$user_sno_str = "'" . implode("','", array_unique($user_sno)) . "'";

$qry_users = "select sno,display_username,userid from user where sno IN ($user_sno_str) and company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString) order by display_username ASC";
}
else{
$qry_users = "select sno,display_username,userid from user where user_status ='Active' and company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString) $notInCondition ORDER BY display_username ASC";	
}
//echo $qry_users; die;
$rs_users = mysql_query($qry_users,$db);
$i = 1;

while($row_user = mysql_fetch_assoc($rs_users)){
	
	
	 // =========================================
    // REPORTING MANAGER ID
    // =========================================

    $reporting_manager_id = $row_user['sno'];

    // =========================================
    // TEAM MONTH STATUS DEFAULT
    // =========================================

    $teamMonthStatus = true;

    // =========================================
    // TEAM INCENTIVE QUERY
    // =========================================

    $qry_team_incentive = "
    SELECT 
        incentive_percentage,
        incentive_percentage_below
    FROM team_incentive
    WHERE reporting_manager = '".$reporting_manager_id."'
    AND year = '".$selectedYear."'
    AND month = '".$selectedMonth."'
    ";

    $rs_team_incentive = mysqli_query($conn, $qry_team_incentive);

    $team_incentive_above = 0;
    $team_incentive_below = 0;

    if($row_team_incentive = mysqli_fetch_assoc($rs_team_incentive)){

        $team_incentive_above = $row_team_incentive['incentive_percentage'];

        $team_incentive_below = $row_team_incentive['incentive_percentage_below'];
    }

    // =========================================
    // TEAM MEMBERS
    // =========================================

    $qry_team_members = "
    SELECT user_sno, userid
    FROM team_management
    WHERE reporting_manager='".$reporting_manager_id."' AND year = '".$selected_year."'
    AND month = '".$selected_month1."'
    ";

    $rs_team_members = mysqli_query($conn,$qry_team_members);
	
	if(mysqli_num_rows($rs_team_members) == 0){
    $teamMonthStatus = false;
}

    while($row_team_member = mysqli_fetch_assoc($rs_team_members)){

        // =========================================
        // MEMBER DETAILS
        // =========================================

        $team_member_sno = $row_team_member['user_sno'];

        $team_member_userid = $row_team_member['userid'];

        // =========================================
        // SALES ARRAY
        // =========================================

        $monthly_sales_amount = array(
            '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
            '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
        );

        // =========================================
        // USER DETAILS
        // =========================================

        $qry_user_details = "
        SELECT display_username, userid
        FROM user
        WHERE sno = '".$team_member_sno."'
        ";

        $rs_user_details = mysql_query($qry_user_details, $db);

        $row_user_details = mysql_fetch_assoc($rs_user_details);

        // =========================================
        // EMPLOYEE JOIN DATE
        // =========================================

        $qry_employee_details = "
        SELECT join_date
        FROM employee
        WHERE company = '".$_SESSION['company']."'
        AND eid = '".$row_user_details['userid']."'
        ";

        $rs_employee_details = mysqli_query($conn, $qry_employee_details);

        $row_employee_details = mysqli_fetch_assoc($rs_employee_details);

        $employee_join_date = date('Y-m-d', strtotime($row_employee_details['join_date']));

        // =========================================
        // TARGET QUERY
        // =========================================

        $qry_employee_target = "
        SELECT target_amt
        FROM emp_target
        WHERE month = '".$selected_month."'
        AND year = '".$selected_year."'
        AND emp_id = '".$team_member_sno."'
        ";

        $rs_employee_target = mysql_query($qry_employee_target, $db);

        $row_employee_target = mysql_fetch_assoc($rs_employee_target);

        $employee_target_amount = $row_employee_target['target_amt'];

        // =========================================
        // TICKETS
        // =========================================

        $qry_support_ticket = "
        SELECT *
        FROM support_tktdetails
        WHERE add_by = '".$team_member_sno."'
        AND company_id ='".$_SESSION['company_id']."'
        AND DATE(date) >= '".$employee_join_date."'
        ";

        $rs_support_ticket = mysqli_query($conn, $qry_support_ticket);

        while($row_support_ticket = mysqli_fetch_assoc($rs_support_ticket)){

            // =========================================
            // TICKET ID
            // =========================================

            if ($row_support_ticket['sub_ticket']) {

                if ($row_support_ticket['sub_ticket'] == ' A') {

                    $ticket_id = trim($row_support_ticket['tkt_id'].$row_support_ticket['sub_ticket']);

                } else {

                    $ticket_id = trim($row_support_ticket['sub_ticket']);
                }

            } else {

                $ticket_id = trim($row_support_ticket['tkt_id']);
            }

            // =========================================
            // SALES PRE
            // =========================================

            // $qry_sales_pre = "
            // SELECT maxid, rate
            // FROM sales_pre
            // WHERE ticket_id = '".$ticket_id."'
            // ";
			
			$qry_sales_pre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$ticket_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rs_sales_pre = mysqli_query($conn, $qry_sales_pre);

            while($row_sales_pre = mysqli_fetch_assoc($rs_sales_pre)){

                $sales_maxid = $row_sales_pre['maxid'];

                $sales_rate = $row_sales_pre['rate'];

                // =========================================
                // SALES
                // =========================================

                $qry_sales = "
                SELECT p_date
                FROM sales
                WHERE maxid = '".$sales_maxid."'
                AND MONTH(p_date) = '".$selected_month."'
                AND YEAR(p_date) = '".$selected_year."'
                AND company = '".$_SESSION['company']."'
                ";

                $rs_sales = mysqli_query($conn, $qry_sales);

                while($row_sales = mysqli_fetch_assoc($rs_sales)){

                    $sales_month = date('m', strtotime($row_sales['p_date']));

                    if(isset($monthly_sales_amount[$sales_month])){

                        $monthly_sales_amount[$sales_month] += $sales_rate;
                    }
                }
            }
        }

        // =========================================
        // EXPENSE QUERY
        // =========================================

        // $qry_team_member_expense = "

        // SELECT
        // SUM(e.amt) AS total_expense_amount

        // FROM emp_expenses e

        // JOIN support_tktdetails s
        // ON e.ticket_id =
        // CASE
            // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            // ELSE s.sub_ticket
        // END

        // WHERE s.add_by = '".$team_member_sno."'
        // AND DATE(s.date) >= '".$employee_join_date."'
        // AND e.type = 'Commissions and fees'
        // AND MONTH(e.date) = '".$selected_month."'
        // AND YEAR(e.date) = '".$selected_year."'

        // ";
		
		$qry_team_member_expense = "

SELECT
    SUM(pp.amt) AS total_expense_amount

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id =
    CASE
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE s.add_by = '".$team_member_sno."'
AND DATE(s.date) >= '".$employee_join_date."'
AND pp.acc_n = 'Commissions and fees'
AND MONTH(p.p_date) = '".$selected_month."'
AND YEAR(p.p_date) = '".$selected_year."'

";

        $rs_team_member_expense = mysqli_query($conn,$qry_team_member_expense) or die(mysqli_error($conn));

        $row_team_member_expense = mysqli_fetch_assoc($rs_team_member_expense);

        $total_expense_amount = $row_team_member_expense['total_expense_amount'];

        // =========================================
        // FINAL TEAM CHECK
        // =========================================

        $current_month_sales = $monthly_sales_amount[$selected_month];

        $current_month_net_achieved = $current_month_sales - $total_expense_amount;

         $current_month_difference = $current_month_net_achieved - $employee_target_amount;

        // agar ek bhi employee fail hua
        if($current_month_difference < $team_amount){

            $teamMonthStatus = false;
        }
    }

    // =========================================
    // FINAL RESULT
    // =========================================

    // if($teamMonthStatus == true){

        // echo "TEAM CONDITION TRUE";

    // } else {

        // echo "TEAM CONDITION FALSE";
    // }
	
	
	//new concept for tl atl incentive 
	
	$person_id = $row_user['sno'];

    // user level
    $qry_team = "SELECT user_level 
    FROM team_management 
    WHERE user_sno ='$person_id' AND year = '".$selected_year."'
    AND month = '".$selected_month1."' 
    ORDER BY id DESC LIMIT 1";

    $rs_team = mysqli_query($conn,$qry_team);
    $row_team = mysqli_fetch_assoc($rs_team);
    $user_level = $row_team['user_level'];

    // incentive %
    $inc_above = 0;
    $inc_below = 0;
	
	 $qry_inc_percentage = "SELECT incentive_percentage, incentive_percentage_below,incentive_slabs
        FROM team_incentive 
        WHERE reporting_manager = '$person_id'
        AND month='$selected_month' 
        AND year ='$selected_year'";

        $rs_inc = mysqli_query($conn, $qry_inc_percentage);
        $row_inc = mysqli_fetch_assoc($rs_inc);

        if($row_inc){
            $inc_above = $row_inc['incentive_percentage'];
            $inc_below = $row_inc['incentive_percentage_below'];
			$inc_slabs = json_decode($row_inc['incentive_slabs'],true);
        }



    // reporting users
    $qry_reporting = "SELECT user_sno,userid 
    FROM team_management 
    WHERE reporting_manager='$person_id' AND year = '".$selected_year."'
    AND month = '".$selected_month1."'";

    $rs_reporting = mysqli_query($conn,$qry_reporting);
	
	$team_data = array();
$grand_total_target_team = 0;
$grand_net_sales = 0;
    while($row_reporting = mysqli_fetch_assoc($rs_reporting)){

        $user_sno = $row_reporting['user_sno'];
        $user_id = $row_reporting['userid'];

        // user details
        $getUserQuery = "SELECT display_username, userid 
        FROM user WHERE sno = '$user_sno'";

        $rsUser = mysqli_query($conn,$getUserQuery);
        $rowUser = mysqli_fetch_assoc($rsUser);

        // joining date
        $getEmployeeQuery = "SELECT join_date 
        FROM employee 
        WHERE company = '".$_SESSION['company']."' 
        AND eid = '".$rowUser['userid']."'";

        $rsEmployee = mysqli_query($conn, $getEmployeeQuery);
        $rowEmployee = mysqli_fetch_assoc($rsEmployee);

        $dateOfJoining = '';
        if(!empty($rowEmployee['join_date'])){
            $dateOfJoining = date('Y-m-d', strtotime($rowEmployee['join_date']));
        }

        // target
        // $getTargetQuery = "SELECT * 
        // FROM emp_target 
        // WHERE month='$selected_month' 
        // AND year ='$selected_year'
        // AND emp_id = '".$user_sno."'";

        // $rsTarget = mysqli_query($conn,$getTargetQuery);
        // $rowTarget = mysqli_fetch_assoc($rsTarget);

        // $totalTarget = 0;
        // if(!empty($rowTarget)){
            // foreach($rowTarget as $val){
                // if(is_numeric($val)){
                    // $totalTarget += $val;
                // }
            // }
        // }
		
		
		$getTotalTargetQuery = "
SELECT 
    SUM(target_amt) AS total_target
FROM emp_target
WHERE month = '$selected_month'
AND year = '$selected_year'
AND emp_id = '".$user_sno."'";

$rsTotalTarget = mysql_query($getTotalTargetQuery,$db);

$row = mysql_fetch_assoc($rsTotalTarget);

$total_target = !empty($row['total_target']) 
    ? $row['total_target'] 
    : 0;

$grand_total_target_team += $total_target;


 $sales = 0;

         $getTicketsQuery = "
        SELECT *
        FROM support_tktdetails 
        WHERE add_by = '".$user_sno."'
        AND company_id ='".$_SESSION['company_id']."'
        AND DATE(date) >= '$dateOfJoining'
        ";

        $rsTickets = mysqli_query($conn, $getTicketsQuery);

        while($rowTicket = mysqli_fetch_assoc($rsTickets)){

            if ($rowTicket['sub_ticket']) {

                if ($rowTicket['sub_ticket'] == ' A') {

                    $ticketId = trim(
                        $rowTicket['tkt_id'].$rowTicket['sub_ticket']
                    );

                } else {

                    $ticketId = trim($rowTicket['sub_ticket']);
                }

            } else {

                $ticketId = trim($rowTicket['tkt_id']);
            }


           $getSalesPreQuery = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$ticketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rsSalesPre = mysqli_query($conn, $getSalesPreQuery);

            while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

                $maxId = $rowSalesPre['maxid'];

                $rateValue = $rowSalesPre['rate'];

                  $getSalesQuery = "
                SELECT p_date
                FROM sales 
                WHERE maxid = '$maxId'
                AND DATE_FORMAT(p_date,'%m') = '$selected_month' and DATE_FORMAT(p_date,'%Y') = '$selected_year'
                AND company = '".$_SESSION['company']."'
                ";

                $rsSales = mysqli_query($conn, $getSalesQuery);

                while($rowSales = mysqli_fetch_assoc($rsSales)){

                    $sales += $rateValue;
                }
            }
        }
		
		
		 // $qry_emp_exp_team = "

        // SELECT SUM(e.amt) AS total

        // FROM emp_expenses e

        // JOIN support_tktdetails s 
        // ON e.ticket_id = 
        // CASE 
            // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' 
            // THEN s.tkt_id
            // ELSE s.sub_ticket
        // END

        // WHERE s.add_by = '".$user_sno."'

        // AND DATE(s.date) >= '$dateOfJoining'

        // AND e.type = 'Commissions and fees'

        // AND DATE_FORMAT(e.date,'%m') = '$selected_month' DATE_FORMAT(p_date,'%Y') = '$selected_year'
        // ";
		
		
		$qry_emp_exp_team = "

SELECT SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s 
    ON pp.ticket_id = 
    CASE 
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' 
            THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE s.add_by = '".$user_sno."'

AND DATE(s.date) >= '$dateOfJoining'

AND pp.acc_n = 'Commissions and fees'

AND DATE_FORMAT(p.p_date,'%m') = '$selected_month'
AND DATE_FORMAT(p.p_date,'%Y') = '$selected_year'

";

        $result_emp_exp_team = mysqli_query(
            $conn,
            $qry_emp_exp_team
        );

       

        $expense = $row_emp_exp_team['total'];
		
		
		 $net = $sales - $expense;
		  $grand_net_sales += $net;



		
		
		 $getTargetQuery = "SELECT target_amt 
    FROM emp_target 
    WHERE month = '$selected_month' 
    AND year = '$selected_year'
    AND emp_id = '".$user_sno."'";

    $rsTarget  = mysqli_query($conn, $getTargetQuery);
    $rowTarget = mysqli_fetch_assoc($rsTarget);

    // only target_amt value
    $totalTarget = !empty($rowTarget['target_amt']) 
        ? $rowTarget['target_amt'] 
        : 0;

        // milestone totals
        $total_milestone_amt_in = 0;
		$final_payment_amt = 0;
        $legal_heir_amt = 0;
        $gazette_amt = 0;
        $sucession_amt = 0;
        $stamp_paper_amt = 0;
        $no_milestone_amt = 0;

        $milestone_totals_in = array(
            'fresh'=>0,'ISR Forms'=>0,'RTA Confirmation'=>0,'SRN Filing'=>0,
            'SRN Approved'=>0,'Within 30 Days'=>0,'Within 60 Days'=>0,
            'Within 90 Days'=>0,'Within 120 Days'=>0,'Within 150 Days'=>0,
            'Within 180 Days'=>0,'Final Payment'=>0,'Legal Heir'=>0,
            'Stamp Paper'=>0,'Gazette'=>0,'Sucession'=>0,'NO MILESTONE'=>0
        );

        // tickets
        $getTicketsQuery = "SELECT * 
        FROM support_tktdetails 
        WHERE add_by = '".$user_sno."'
        AND company_id ='".$_SESSION['company_id']."'";

        if(!empty($dateOfJoining)){
            $getTicketsQuery .= " AND DATE(date) >= '$dateOfJoining'";
        }

        $rsTickets = mysqli_query($conn, $getTicketsQuery);

        while($rowTicket = mysqli_fetch_assoc($rsTickets)){

            // ticket id
            if ($rowTicket['sub_ticket']) {
                if (trim($rowTicket['sub_ticket']) == 'A') {
                    $ticketId = trim($rowTicket['tkt_id'].$rowTicket['sub_ticket']);
                } else {
                    $ticketId = trim($rowTicket['sub_ticket']);
                }
            } else {
                $ticketId = trim($rowTicket['tkt_id']);
            }

            // milestone
            $getMilestoneQuery = "SELECT maxid, rate, milestone_stage 
            FROM sales_pre 
            WHERE ticket_id = '$ticketId'";

            $rsMilestone = mysqli_query($conn, $getMilestoneQuery);

            while($rowMilestone = mysqli_fetch_assoc($rsMilestone)){

                $maxId = $rowMilestone['maxid'];
                $rateValue  = $rowMilestone['rate'];
                $stageName = trim($rowMilestone['milestone_stage']);

                if($stageName == '' || is_null($stageName)){
                    $stageName = 'NO MILESTONE';
                }

                if(!isset($milestone_totals_in[$stageName])){
                    $milestone_totals_in[$stageName] = 0;
                }

                $getSalesMilestoneQuery = "SELECT p_date 
                FROM sales 
                WHERE maxid = '$maxId' 
                AND p_date BETWEEN '$from_date' AND '$to_date' 
                AND company = '".$_SESSION['company']."'";

                $rsSalesMilestone = mysqli_query($conn, $getSalesMilestoneQuery);

                if(mysqli_num_rows($rsSalesMilestone) > 0){
					
					if($stageName == 'Final Payment'){
        $final_payment_amt += $rateValue;
    }
	
	if($stageName == 'Legal Heir'){
    $legal_heir_amt += $rateValue;
}

if($stageName == 'Stamp Paper'){
    $stamp_paper_amt += $rateValue;
}

if($stageName == 'Gazette'){
    $gazette_amt += $rateValue;
}

if($stageName == 'Sucession'){
    $sucession_amt += $rateValue;
}

if($stageName == 'NO MILESTONE'){
    $no_milestone_amt += $rateValue;
}

                    $milestone_totals_in[$stageName] += $rateValue;
                    $total_milestone_amt_in += $rateValue;
                }
            }
        }

        // expense
        // $qry_emp_exp_team = "
        // SELECT SUM(e.amt) AS february
        // FROM emp_expenses e
        // JOIN support_tktdetails s 
        // ON e.ticket_id = 
        // CASE 
            // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            // ELSE s.sub_ticket
        // END
        // WHERE s.add_by = '".$user_sno."' 
        // AND e.type = 'Commissions and fees'
        // AND MONTH(e.date) = '$selected_month'
        // AND YEAR(e.date) = '$selected_year'
        // ";
		
		$qry_emp_exp_team = "
    SELECT SUM(pp.amt) AS february

    FROM purchase_pre pp

    INNER JOIN purchase p
        ON pp.maxid = p.maxid

    INNER JOIN support_tktdetails s
        ON pp.ticket_id =
        CASE
            WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
            WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            ELSE s.sub_ticket
        END

    WHERE s.add_by = '".$user_sno."'

    AND pp.acc_n = 'Commissions and fees'

    AND MONTH(p.p_date) = '$selected_month'
    AND YEAR(p.p_date) = '$selected_year'
    ";

        if(!empty($dateOfJoining)){
            $qry_emp_exp_team .= " AND DATE(s.date) >= '$dateOfJoining'";
        }

        $result_emp_exp_team = mysqli_query($conn,$qry_emp_exp_team);
        $row_emp_exp_team = mysqli_fetch_assoc($result_emp_exp_team);

        $expense = 0;
        if(!empty($row_emp_exp_team['february'])){
            $expense = $row_emp_exp_team['february'];
        }

        // net sale
       // $net_sale = $total_milestone_amt_in - $expense;
	   $net_sale = $total_milestone_amt_in - $legal_heir_amt
    - $stamp_paper_amt
    - $gazette_amt
    - $sucession_amt
    - $no_milestone_amt - $expense;
		
		
		// incentive calculation
$incentive_amt = 0;


// $used_percentage = 0;

// if($net_sale > $totalTarget){
    // $used_percentage = $inc_above;
// } else {

    // $used_percentage = $inc_below;
// }


$achievement = ($totalTarget > 0)
    ? (($net_sale / $totalTarget) * 100)
    : 0;
	
$used_percentage = 0;

if($achievement > 100){

    $used_percentage = $inc_above;

}else{

    if(is_array($inc_slabs)){

        foreach($inc_slabs as $slab){

            if(
                $achievement >= $slab['from'] &&
                $achievement <= $slab['to']
            ){

                $used_percentage = $slab['percent'];
                break;
            }
        }
    }
}

// final incentive
$incentive_amt = ($net_sale * $used_percentage) / 100;

$team_data[] = array(
        'user_id' => $user_id,
        'net_sale' => $net_sale,
        'target' => $totalTarget,
        'incentive' => $incentive_amt
    );

    }


	  $total_team_incentive = 0;
$total_team_sale = 0;

foreach($team_data as $data){
    $total_team_incentive += $data['incentive'];
    $total_team_sale += $data['net_sale'];
}

//echo 'Total amt ' .$total_team_incentive; die;
 
	
	//concept end here 
	
	
	
	//employee details 
	
	  	$qry_employee = "select join_date,status from employee where company = '".$_SESSION['company']."' and eid = '".$row_user['userid']."' ";
$result_employee = mysqli_query($conn,$qry_employee);
$row_employee = mysqli_fetch_assoc($result_employee);
 $date_of_joining = date('Y-m-d',strtotime($row_employee['join_date']));
		
		//target amt 
		
		$qry_target = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target = mysql_query($qry_target,$db);
    $row_target = mysql_fetch_assoc($rs_target);
    $target_amt = isset($row_target['target_amt']) ? $row_target['target_amt'] : 0;
	
	
	//fixed target 
	 $qry_target_fixed = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target_fixed = mysql_query($qry_target_fixed,$db);
    $row_target_fixed = mysql_fetch_assoc($rs_target_fixed);
    $fixed_target_amt = isset($row_target_fixed['fixed_target_amt']) ? $row_target_fixed['fixed_target_amt'] : 0;
	
	//variable target 
	 $qry_target_variable = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target_variable = mysql_query($qry_target_variable,$db);
    $row_target_variable = mysql_fetch_assoc($rs_target_variable);
    $variable_target_amt = isset($row_target_variable['variable_target_amt']) ? $row_target_variable['variable_target_amt'] : 0;
	
	$total_milestone_amt = 0;
    $milestone_totals = [
        'fresh' => 0,
        'ISR Forms' => 0,
        'RTA Confirmation' => 0,
        'SRN Filing' => 0,
        'SRN Approved' => 0,
        'Within 30 Days' => 0,
        'Within 60 Days' => 0,
        'Within 90 Days' => 0,
        'Within 120 Days' => 0,
        'Within 150 Days' => 0,
        'Within 180 Days' => 0,
        'Final Payment' => 0,
        'Legal Heir' => 0,
        'Stamp Paper' => 0,
        'Gazette' => 0,
        'Sucession' => 0,
        'NO MILESTONE' => 0
    ];
	
	
	         // $qry_tickets = "SELECT tkt_id, sub_ticket FROM support_tktdetails where 
         // add_by = '".$row_user['sno']."' and date(date) >= '$date_of_joining'
        // AND company_id ='".$_SESSION['company_id']."'";
		
		$qry_check = "SELECT tkt_id
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1";

$rs_check = mysql_query($qry_check, $db);

if(mysql_num_rows($rs_check) > 0)
{
    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$row_user['sno']."'
    AND DATE(date) >= '$date_of_joining'
    AND company_id ='".$_SESSION['company_id']."'";
}
else
{
	
	$invoice_no = array();
	$qry_ii = "select invoice_no from invoice where order_by = '".$row_user['userid']."'";
	$rs_li = mysqli_query($conn,$qry_ii);
	while($row_ii = mysqli_fetch_assoc($rs_li)){
		$invoice_no[] = $row_ii['invoice_no'];
	}
	$invoice_no_str = "'" . implode("','", $invoice_no) . "'";
	
	$maxid = array();
	 $qry_sales_ass = "select maxid from sales where invoice IN ($invoice_no_str)";
	$rs_li_sales = mysqli_query($conn,$qry_sales_ass);
	while($row_sales = mysqli_fetch_assoc($rs_li_sales)){
		$maxid[] = $row_sales['maxid'];
	}
	$maxid_str = "'" . implode("','", $maxid) . "'";
	
	
	$ticket_id_array = array();
	$qry_sales_pre_tkt = "select ticket_id from sales_pre where maxid IN ($maxid_str)";
	$qry_sales_pre1 = mysqli_query($conn,$qry_sales_pre_tkt);
	while($row_sales_pre_1 = mysqli_fetch_assoc($qry_sales_pre1)){
		$ticket_id_array[] = $row_sales_pre_1['ticket_id'];
	}
	
	$final_tkt_ids = array();

foreach($ticket_id_array as $ticket)
{
    $ticket = trim($ticket);

    if(substr($ticket, -1) == 'A')
    {
        $parts = explode(' ', $ticket);
        $final_tkt_ids[] = $parts[0];
    }
    else
    {
        $qry_sub = "
        SELECT tkt_id
        FROM support_tktdetails
        WHERE sub_ticket = '".$ticket."'
        LIMIT 1
        ";

        $rs_sub = mysqli_query($conn, $qry_sub);

        if($row_sub = mysqli_fetch_assoc($rs_sub))
        {
            $final_tkt_ids[] = $row_sub['tkt_id'];
        }
    }
}

$final_tkt_ids = array_unique($final_tkt_ids);
$tkt_id_str = "'" . implode("','", $final_tkt_ids) . "'";

    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE assign_to = '".$row_user['userid']."'
    AND DATE(date) >= '$date_of_joining' AND tkt_id IN ($tkt_id_str)
    AND company_id ='".$_SESSION['company_id']."'";
}

    $rs_tickets = mysqli_query($conn,$qry_tickets);

$credit_ids = [];
$total_credit_amt = 0;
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
		
		//get all creditnot id for aage jarurat padegi 
	
    $qry_cn_pre = "SELECT DISTINCT credit_not_id 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";
    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);
    while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){
        $credit_ids[] = $row_cn_pre['credit_not_id'];
    }

           $qry_sale_milestone = "SELECT maxid, rate, milestone_stage 
            FROM sales_pre 
            WHERE ticket_id = '$tkt_id'";

        $rs_sale_pre_milestone = mysqli_query($conn,$qry_sale_milestone);

        while($row_sale_pre_milestone = mysqli_fetch_assoc($rs_sale_pre_milestone)){

            $maxid = $row_sale_pre_milestone['maxid'];
            $rate  = $row_sale_pre_milestone['rate'];
            $stage = trim($row_sale_pre_milestone['milestone_stage']);

            if($stage == '' || is_null($stage)){
                $stage = 'NO MILESTONE';
            }

            if(!isset($milestone_totals[$stage])){
                $milestone_totals[$stage] = 0;
            }

//echo "<br>Ticket: ".$tkt_id." | Stage: ".$stage." | Rate: ".$rate;
             $qry_sales_milestone = "SELECT p_date FROM sales 
                WHERE maxid = '$maxid' 
                AND p_date BETWEEN '$from_date' AND '$to_date' 
                AND company = '".$_SESSION['company']."'";

            $rs_sales_milestone = mysqli_query($conn,$qry_sales_milestone);

           if(mysqli_num_rows($rs_sales_milestone) > 0){
    $milestone_totals[$stage] += $rate;
	$total_milestone_amt += $rate;
}
        }
		
		
		

$qry_cn_pre = "
SELECT credit_not_id, amt 
FROM credit_not_pre1
WHERE ticket_id = '$tkt_id'
";

$rs_cn_pre = mysqli_query($conn, $qry_cn_pre);    

while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){

    $credit_not_id = $row_cn_pre['credit_not_id'];
    $amount = $row_cn_pre['amt'];
    
    $qry_cn = "
    SELECT p_date 
    FROM credit_not
    WHERE sno = '$credit_not_id'
    AND p_date BETWEEN '$from_date' AND '$to_date'
    AND company = '".$_SESSION['company']."'
    ";
    
    $rs_cn = mysqli_query($conn, $qry_cn);

  
    if(mysqli_num_rows($rs_cn) > 0){
        
        while($row_cn = mysqli_fetch_assoc($rs_cn)){
            $total_credit_amt += $amount;

        }
    }
}

    }
	
	
	  // $qry_emp_exp = "

// SELECT  
// SUM(e.amt) AS february

// FROM emp_expenses e

// JOIN support_tktdetails s 
// ON e.ticket_id = 
// CASE 
    // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    // ELSE s.sub_ticket
// END

// WHERE s.add_by = '".$row_user['sno']."' and date(s.date) >= '$date_of_joining'
// AND e.type = 'Commissions and fees'
// AND MONTH(e.date) = '$selected_month'
// AND YEAR(e.date) = '$selected_year'

// ";


$qry_check = "
SELECT 1
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1
";

$rs_check = mysqli_query($conn,$qry_check);

if(mysqli_num_rows($rs_check) > 0)
{
    $condition = "s.add_by = '".$row_user['sno']."'";
}
else
{
    $condition = "s.assign_to = '".$row_user['userid']."' AND tkt_id IN ($tkt_id_str)";
}

// $qry_emp_exp = "

// SELECT
    // SUM(pp.amt) AS february

// FROM purchase_pre pp

// INNER JOIN purchase p
    // ON pp.maxid = p.maxid

// INNER JOIN support_tktdetails s
    // ON pp.ticket_id =
    // CASE
        // WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END

// WHERE s.add_by = '".$row_user['sno']."'
// AND DATE(s.date) >= '$date_of_joining'

// AND pp.acc_n = 'Commissions and fees'

// AND MONTH(p.p_date) = '$selected_month'
// AND YEAR(p.p_date) = '$selected_year'

// ";


$qry_emp_exp = "

SELECT
    IFNULL(SUM(pp.amt),0) AS february

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id =
    CASE
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE $condition
AND DATE(s.date) >= '$date_of_joining'

AND pp.acc_n = 'Commissions and fees'

AND MONTH(p.p_date) = '$selected_month'
AND YEAR(p.p_date) = '$selected_year'

";


$result_emp_exp = mysqli_query($conn,$qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);


//ticket created count 


$qry_ticket_created = "
SELECT 
    IFNULL(COUNT(DISTINCT CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1))),0) AS total
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."' and date(date) >= '$date_of_joining'
AND MONTH(date) = '".$selected_month."'
AND YEAR(date) = '".$selected_year."'
";

$rs_ticket_created = mysql_query($qry_ticket_created,$db);
$row_ticket_created = mysql_fetch_assoc($rs_ticket_created);

	
	$fresh = number_format($milestone_totals['fresh'],2);
$isr_forms = number_format($milestone_totals['ISR Forms'],2);
$rta_confirmation = number_format($milestone_totals['RTA Confirmation'],2);
$srn_filing = number_format($milestone_totals['SRN Filing'],2);
$srn_approved = number_format($milestone_totals['SRN Approved'],2);
$within_30_days = number_format($milestone_totals['Within 30 Days'],2);
$within_60_days = number_format($milestone_totals['Within 60 Days'],2);
$within_90_days = number_format($milestone_totals['Within 90 Days'],2);
$within_120_days = number_format($milestone_totals['Within 120 Days'],2);
$within_150_days = number_format($milestone_totals['Within 150 Days'],2);
$within_180_days = number_format($milestone_totals['Within 180 Days'],2);
$final_payment = number_format($milestone_totals['Final Payment'],2);
$legal_heir = number_format($milestone_totals['Legal Heir'],2);
$stamp_paper = number_format($milestone_totals['Stamp Paper'],2);
$gazette = number_format($milestone_totals['Gazette'],2);
$sucession = number_format($milestone_totals['Sucession'],2);
$no_milestone = number_format($milestone_totals['NO MILESTONE'],2);
$sales_amt = number_format($total_milestone_amt  - $milestone_totals['Final Payment'] - $milestone_totals['Legal Heir'] - $milestone_totals['Stamp Paper'] - $milestone_totals['Gazette'] - $milestone_totals['Sucession'] - $milestone_totals['NO MILESTONE'],2);
$acheived_amt = number_format($row_emp_exp['february'],2);
$net_sale = (float)$total_milestone_amt
- (float)(isset($milestone_totals['Final Payment']) ? $milestone_totals['Final Payment'] : 0)
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);

$net_sale_final_payment =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Final Payment']) ? $milestone_totals['Final Payment'] : 0)
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);


if($net_sale_final_payment > $target_amt){
    
   $acheived_target_final_payment = ($target_amt > 0) ? ($net_sale_final_payment/$target_amt)*100 : 0;

}else{

  $acheived_target_final_payment = ($fixed_target_amt > 0) ? ($net_sale_final_payment/$fixed_target_amt)*100 : 0;
}


if($net_sale > $target_amt){
    
   $acheived_target = ($target_amt > 0) ? ($net_sale/$target_amt)*100 : 0;

}else{

  $acheived_target = ($fixed_target_amt > 0) ? ($net_sale/$fixed_target_amt)*100 : 0;
}



$credit_note =  number_format($total_credit_amt,2);

// echo $target_amt;
// echo $net_sale;


// echo ($acheived_target);
// die;

//incentive amount 

$inc_amt =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);

$achieved_conversion = $row_ticket_created['total'];
$percentage = $acheived_target;
$sale_amount =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);


//echo $target_amt;

if($sale_amount>=$target_amt){
$extra_sale_diff = $sale_amount - $target_amt;	
}
else{
$extra_sale_diff = $sale_amount - $fixed_target_amt;		
}

$extra_sale_diff = ($extra_sale_diff > 0) ? $extra_sale_diff : 0;


$year_condition = $selected_year;

if(
    $extra_sale_diff >= $individual_amt
    ||
    (
        $teamMonthStatus == true
        &&
        $extra_sale_diff >= $team_amount
    ) 
	||

    $sale_target_diff >= $floor_amount
){

    // conversion condition NAHI lagegi

    $qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month = '$selected_month'
    AND year = '$year_condition'
    AND $percentage >= from_percent
    ORDER BY from_percent DESC
    LIMIT 1
    ";

}else{

    // conversion condition lagegi

    $qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month = '$selected_month'
    AND year = '$year_condition'
    AND $percentage >= from_percent
    AND $achieved_conversion >= from_conversion_count
    ORDER BY from_percent DESC
    LIMIT 1
    ";
}

$rs_incentive = mysql_query($qry_incentive,$db);
$row_incentive = mysql_fetch_assoc($rs_incentive);

if(!empty($row_incentive['incentive_percent'])){
    $inc_amt = ($sale_amount * $row_incentive['incentive_percent'])/100;
    $per = $row_incentive['incentive_percent'];
}else{
    $inc_amt = 0;
    $per = 0;
}

 $incentive_amt = number_format($inc_amt,2);
 $incentive_per = $per."%";
 
 //incentive earned
 
  $qry_incentive_earned = "
SELECT IFNULL(incentive_percent,0) AS incentive_percent
FROM tbl_incentive_earned 
WHERE user_sno ='".$row_user['sno']."' 
AND month = '$selected_month'
AND year = '$selected_year'
LIMIT 1
";

$rs_inc = mysql_query($qry_incentive_earned,$db);
$row = mysql_fetch_assoc($rs_inc);

$earned_incentive_percent = isset($row['incentive_percent']) ? $row['incentive_percent'] : 0;






$id_list = implode(",", $credit_ids);
$total_incentive = 0;
$qry = "
SELECT 
    c.sno,
    c.amt,
    c.p_date,
    
    s.p_date AS sales_date,
    
    MONTH(s.p_date) AS month_used,
    t.year,
    t.incentive_percent,
    
    (c.amt * IFNULL(t.incentive_percent,0) / 100) AS final_incentive
    
FROM credit_not c

LEFT JOIN sales s 
    ON s.invoice = c.invoice

LEFT JOIN tbl_incentive_earned t 
    ON t.month = MONTH(s.p_date)
    AND t.user_id = '".$row_user['userid']."'
    AND t.year = YEAR(s.p_date)

WHERE 
    c.company = '".$_SESSION['company']."'
    AND c.p_date BETWEEN '$from_date' AND '$to_date'
    AND c.b_id = 0 
    AND c.sno IN ($id_list)
";


$rs = mysqli_query($conn, $qry);

while($row = mysqli_fetch_assoc($rs)){

    $sno = $row['sno'];
    $amt = $row['amt'];
    $c_date = $row['p_date'];
    $sales_date = $row['sales_date'];
    $month = $row['month_used'];
    $year = $row['year'];
    $percent = $row['incentive_percent'];
    $final = $row['final_incentive'];


    $total_incentive += $final;

}
$refund_incentive = $total_incentive;

//final refund 

  $final_value1 = str_replace(',', '', $incentive_amt);
$refund_incentive = str_replace(',', '', $refund_incentive);

 $final_value = (float)$final_value1 - (float)$refund_incentive; 


if($final_value < 0){
        $final_value = 0;
    }
	
	// $t_target =  $grand_total_target_team+$target_amt;
	// $t_sales =  $grand_net_sales+$total_milestone_amt ;
	
	
	
	//for team 
	//for rohit mostly 
$person_id_last = $row_user['sno'];
$sel_month      = (int)$selected_month;
$sel_year       = $selected_year;

$total_target111        = 0;
$total_sales         = 0;
$total_final_payment = 0;

/* INCENTIVE SETTING */

 $qry_inc_percentage = "
SELECT
    incentive_percentage,
    incentive_percentage_below,
    incentive_slabs
FROM team_incentive
WHERE reporting_manager = '$person_id_last'
AND year = '$sel_year'
AND month = '$sel_month'
LIMIT 1";

$rs_inc  = mysqli_query($conn,$qry_inc_percentage);
$row_inc = mysqli_fetch_assoc($rs_inc);

$inc_above = $row_inc['incentive_percentage'];
$inc_below = $row_inc['incentive_percentage_below'];

$inc_slabs = json_decode(
    $row_inc['incentive_slabs'],
    true
);

/* CHECK MANAGER LEVEL */

$qry_nn = "
SELECT reporting_level
FROM team_management
WHERE reporting_manager='$person_id_last'
AND month='".(int)$sel_month."'
AND year='$sel_year'
LIMIT 1";

$rs_nn  = mysqli_query($conn,$qry_nn);
$row_nn = mysqli_fetch_assoc($rs_nn);

$reporting_level = $row_nn['reporting_level'];

	if($reporting_level > 2){
		$max_level = $reporting_level - 2;
		
		 $team_users_for_add = array();

getTeamMembersforadd(
    $person_id_last,
    $sel_month,
    $sel_year,
    $conn,
    $team_users_for_add,
    $max_level
);

   

    $processed_users = array();

      foreach($team_users_for_add as $user_sno)
    {


        /* TARGET */

        if(!in_array($user_sno,$processed_users))
        {
            $processed_users[] = $user_sno;

             $getTargetQuery_last = "
            SELECT SUM(target_amt) AS total_target
            FROM emp_target
            WHERE emp_id='".$user_sno."'
            AND month='".$sel_month."'
            AND year='".$sel_year."'";

            $rsTarget  = mysqli_query($conn,$getTargetQuery_last);
            $rowTarget = mysqli_fetch_assoc($rsTarget);

            $total_target111 +=
                floatval($rowTarget['total_target']);
        }

        /* USER */

        $getUserQuery = "
        SELECT userid
        FROM user
        WHERE sno='$user_sno'";

        $rsUser  = mysqli_query($conn,$getUserQuery);
        $rowUser = mysqli_fetch_assoc($rsUser);

        /* DOJ */

        $getEmployeeQuery = "
        SELECT join_date
        FROM employee
        WHERE company='".$_SESSION['company']."'
        AND eid='".$rowUser['userid']."'";

        $rsEmployee  = mysqli_query($conn,$getEmployeeQuery);
        $rowEmployee = mysqli_fetch_assoc($rsEmployee);

        $dateOfJoining = date(
            'Y-m-d',
            strtotime($rowEmployee['join_date'])
        );

        $sales = 0;

        /* TICKETS */

        $getTicketsQuery = "
        SELECT *
        FROM support_tktdetails
        WHERE add_by='".$user_sno."'
        AND company_id='".$_SESSION['company_id']."'
        AND DATE(date) >= '$dateOfJoining'";

        $rsTickets = mysqli_query(
            $conn,
            $getTicketsQuery
        );

        while($rowTicket = mysqli_fetch_assoc($rsTickets))
        {

            if($rowTicket['sub_ticket'])
            {
                if($rowTicket['sub_ticket'] == ' A')
                {
                    $ticketId = trim(
                        $rowTicket['tkt_id'].
                        $rowTicket['sub_ticket']
                    );
                }
                else
                {
                    $ticketId = trim(
                        $rowTicket['sub_ticket']
                    );
                }
            }
            else
            {
                $ticketId = trim($rowTicket['tkt_id']);
            }
                
					
					
					       $getSalesPreQuery = "
            SELECT maxid,rate,milestone_stage
            FROM sales_pre
            WHERE ticket_id='$ticketId'
            AND milestone_stage IS NOT NULL
            AND milestone_stage <> ''
            AND milestone_stage NOT IN
            (
                'Legal Heir',
                'Stamp Paper',
                'Gazette',
                'Sucession'
            )";

            $rsSalesPre = mysqli_query($conn,$getSalesPreQuery);

            while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre))
            {
                $maxId = $rowSalesPre['maxid'];
                $rateValue = $rowSalesPre['rate'];

                $milestone_stage =
                    trim(
                        $rowSalesPre['milestone_stage']
                    );

                $getSalesQuery = "
                SELECT p_date
                FROM sales
                WHERE maxid='$maxId'
                AND MONTH(p_date)='$sel_month'
                AND YEAR(p_date)='$sel_year'
                AND company='".$_SESSION['company']."'";

                $rsSales = mysqli_query(
                    $conn,
                    $getSalesQuery
                );

                while(mysqli_fetch_assoc($rsSales))
                {
                    $sales += $rateValue;

                    if(
                        strtolower($milestone_stage)
                        == 'final payment'
                    )
                    {
                        $total_final_payment +=
                            $rateValue;
                    }
                }
            }
        }

        /* EXPENSE */

        $qry_emp_exp_team = "
        SELECT SUM(pp.amt) AS total
        FROM purchase_pre pp

        INNER JOIN purchase p
            ON pp.maxid = p.maxid

        INNER JOIN support_tktdetails s
            ON pp.ticket_id = CASE
                WHEN s.sub_ticket=' A'
                THEN CONCAT(s.tkt_id,'A')
                WHEN s.sub_ticket IS NULL
                OR s.sub_ticket=''
                THEN s.tkt_id
                ELSE s.sub_ticket
            END

        WHERE s.add_by='".$user_sno."'

        AND DATE(s.date) >= '$dateOfJoining'

        AND pp.acc_n='Commissions and fees'

        AND MONTH(p.p_date)='$sel_month'
        AND YEAR(p.p_date)='$sel_year'";

        $result_emp_exp_team =
            mysqli_query(
                $conn,
                $qry_emp_exp_team
            );

        $row_emp_exp_team =
            mysqli_fetch_assoc(
                $result_emp_exp_team
            );

        $expense =
            floatval(
                $row_emp_exp_team['total']
            );

        $net_sales = $sales - $expense;

        $total_sales += $net_sales;
    }
}

/* ACHIEVED % */

$effective_sales =
    $total_sales -
    $total_final_payment;

$achieved_per = 0;

if($total_target111 > 0)
{
    $achieved_per =
        ($effective_sales / $total_target111)
        * 100;
}

/* INCENTIVE % */

$incentive_percent = 0;

if($achieved_per >= 100)
{
    $incentive_percent = $inc_above;
}
else
{
    if(!empty($inc_slabs))
    {
        foreach($inc_slabs as $slab)
        {
            if(
                $achieved_per >=
                (float)$slab['from']

                &&

                $achieved_per <=
                (float)$slab['to']
            )
            {
                $incentive_percent =
                    (float)$slab['percent'];

                break;
            }
        }
    }
    else
    {
        $incentive_percent =
            (float)$inc_below;
    }
}

/* INCENTIVE AMOUNT */
/* FINAL PAYMENT INCLUDED */

$incentive_amount =
(
    $total_sales *
    $incentive_percent
) / 100;
	
	
	//for roti end 
	
	
	
	$t_target =  $grand_total_target_team + $total_target111;
	$t_sales =  $grand_net_sales + $total_sales;
	$t_sales_for_achement =  $grand_net_sales + $effective_sales;
	
	$qry_inc_percentage = "
SELECT 
    month, 
    incentive_percentage, 
    incentive_percentage_below,incentive_slabs
FROM team_incentive 
WHERE reporting_manager = '$person_id'
AND month = '$selected_month' and year = '$selected_year'
";
$rs_inc = mysqli_query($conn, $qry_inc_percentage);
$row_inc = mysqli_fetch_assoc($rs_inc);


$inc_above = !empty($row_inc['incentive_percentage'])
    ? $row_inc['incentive_percentage']
    : 0;

$inc_slabs = json_decode(
    $row_inc['incentive_slabs'],
    true
);

$achievement = ($t_target > 0)
    ? (($t_sales_for_achement / $t_target) * 100)
    : 0;

$percent = 0;

if($achievement > 100){

    $percent = $inc_above;

}else{

    if(is_array($inc_slabs)){

        foreach($inc_slabs as $slab){

            if(
                $achievement >= $slab['from'] &&
                $achievement <= $slab['to']
            ){

                $percent = $slab['percent'];
                break;
            }
        }
    }
}

$t_incentive = ($t_sales * $percent) / 100;
	
	
	
	//$final_inc =  number_format($final_value + $total_team_incentive,2);
	
	



	$final_inc =  number_format($final_value + $t_incentive,2);
	
	
	




	
echo $i."\t".
$row_user['display_username']."\t".
$row_user['userid']."\t".
$date_of_joining."\t".
$row_employee['status']."\t".
$fixed_target_amt."\t".
$variable_target_amt."\t".
$target_amt."\t".
$fresh."\t".
$sales_amt."\t".
$acheived_amt."\t".
number_format($net_sale_final_payment,2)."\t".
$row_ticket_created['total']."\t".
number_format($acheived_target_final_payment,2)."\t".
$incentive_per."\t".
$incentive_amt."\t".
$credit_note."\t".
"\n";
if($i % 50 == 0){
    ob_flush();
    flush(); 
}

$i++;
}
	?>



<?php
}
?>