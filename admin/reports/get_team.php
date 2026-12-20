<?php
include_once('chklogin.php');

$person_id = $_POST['user_id'];
$selected_year = !empty($_POST['year']) ? $_POST['year'] : date('Y');
$selected_month = !empty($_POST['month']) ? $_POST['month'] : date('n');
$selected_month = (int)$selected_month;

$from_date = date('Y-m-d', strtotime($selected_year . '-' . $selected_month . '-01'));

// LAST DAY OF MONTH
$to_date = date('Y-m-t', strtotime($from_date));


      $qry_reporting = "SELECT user_sno,userid 
    FROM team_management 
    WHERE reporting_manager='$person_id' AND year = '$selected_year'
    AND month = '$selected_month'";

    $rs_reporting = mysqli_query($conn,$qry_reporting);
	
	$team_data = array();
$grand_total_target_team = 0;
$grand_net_sales = 0;

$team_members = array();
    while($row_reporting = mysqli_fetch_assoc($rs_reporting)){

        $user_sno = $row_reporting['user_sno'];
        $user_id = $row_reporting['userid'];
		// echo "<br>";
		// echo display_usernamebyuserid($user_id);
		 $employee_name = display_usernamebyuserid($user_id);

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
	
	//print_r($total_target); 
	
	
	// $team_members[] = array(
        // 'employee_name' => $employee_name,
        // 'target_amount' => $total_target
    // );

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


             // $getSalesPreQuery = "
            // SELECT maxid, rate
            // FROM sales_pre
            // WHERE ticket_id = '$ticketId'
            // ";
			
			$getSalesPreQuery = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$ticketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession','Final Payment')";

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



		
		//total of every employee ends here 
		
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

  //  echo $rowUser['display_username'].' - '.$totalTarget.'<br>';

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
		
		//echo "hii".$final_payment_amt;

    
		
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
        //echo "hii".$sucession_amt; 
		//$net_sale = $total_milestone_amt_in - $expense;
		$net_sale = $total_milestone_amt_in - $final_payment_amt - $legal_heir_amt
    - $stamp_paper_amt
    - $gazette_amt
    - $sucession_amt
    - $no_milestone_amt - $expense;
		
		//$net_sale1 = ($total_milestone_amt_in - $expense) - $final_payment_amt;
		
		
		$team_members[] = array(
    'employee_name' => $employee_name,
    'sales_amount'  => $net_sale,
    'target_amount' => $total_target
);
	}

// echo "<pre>";
// print_r($team_members); die;

$total_target = 0;
$total_sales = 0;

echo '<table class="table table-bordered">
<thead>
<tr>
<th>Name</th>
<th>Target</th>
<th>Sales</th>
<th>%</th>
</tr>
</thead>
<tbody>';

$total_target = 0;
$total_sales = 0;

if(!empty($team_members))
{
    foreach($team_members as $row){

        $target = (float)$row['target_amount'];
        $sales  = (float)$row['sales_amount'];

        $percent = ($target > 0) ? ($sales / $target) * 100 : 0;

        $total_target += $target;
        $total_sales += $sales;

        echo "<tr>
            <td>{$row['employee_name']}</td>
            <td>".number_format($target,2)."</td>
            <td>".number_format($sales,2)."</td>
            <td>".number_format($percent,2)." %</td>
        </tr>";
    }
}

$overall = ($total_target > 0) ? ($total_sales / $total_target) * 100 : 0;

echo "<tr style='font-weight:bold;background:#f2f2f2;'>
<td>Total</td>
<td>".number_format($total_target,2)."</td>
<td>".number_format($total_sales,2)."</td>
<td>".number_format($overall,2)." %</td>
</tr>";

echo '</tbody></table>';
?>