<?php 

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);
$company_id = '527';

$current_year = date('Y');
$next_year    = $current_year + 1;

$getTargetQuery_new = "
    SELECT DISTINCT emp_id
    FROM emp_target 
    WHERE company_id = '527'
      AND target_amt IS NOT NULL
      AND target_amt != '0'
      AND (
            (Year = '".$current_year."' AND month BETWEEN 4 AND 12)
            OR
            (Year = '".$next_year."' AND month BETWEEN 1 AND 3)
          )
";

$rsTarget_new = mysqli_query($conn, $getTargetQuery_new)
    or die(mysqli_error($conn));

$targetEmpIds = array();

while ($rowTarget_new = mysqli_fetch_assoc($rsTarget_new)) {
    $targetEmpIds[] = $rowTarget_new['emp_id'];
}

$targetEmpIdsString = "'".implode("','", $targetEmpIds)."'";

$get_sno = "select display_username,userid,sno from user where  sno IN($targetEmpIdsString)";
$rs_sno = mysql_query($get_sno,$db);
 while($row_sno = mysql_fetch_assoc($rs_sno)){

$qry_employee = "select join_date from employee where company = 'Muds Management Private Limited' and eid = '".$row_sno['userid']."' ";
$result_employee = mysqli_query($conn,$qry_employee);
$row_employee = mysqli_fetch_assoc($result_employee);

$date_of_joining = date('Y-m-d',strtotime($row_employee['join_date']));
 
 
$qry_check = "SELECT tkt_id
FROM support_tktdetails
WHERE add_by = '".$row_sno['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='527'
LIMIT 1";

$rs_check = mysql_query($qry_check, $db);

if(mysql_num_rows($rs_check) > 0)
{
    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$row_sno['sno']."'
    AND DATE(date) >= '$date_of_joining'
    AND company_id ='527'";
}
else
{
    $invoice_no = array();

    $qry_ii = "select invoice_no from invoice where order_by = '".$row_sno['userid']."'";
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
    
    // $qry_tickets = "SELECT *
    // FROM support_tktdetails
    // WHERE assign_to = '".$row_sno['userid']."'
    // AND DATE(date) >= '$date_of_joining'
    // AND tkt_id IN ($tkt_id_str)
    // AND company_id ='527'";
	
	$qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE assign_to = '".$row_sno['userid']."'
   
    AND tkt_id IN ($tkt_id_str)
    AND company_id ='527'";
}


$rs_tickets = mysqli_query($conn,$qry_tickets);

$months = array(
    '04' => 0,
    '05' => 0,
    '06' => 0,
    '07' => 0,
    '08' => 0,
    '09' => 0,
    '10' => 0,
    '11' => 0,
    '12' => 0,
    '01' => 0,
    '02' => 0,
    '03' => 0
);

$credit_months = array(
    '04' => 0,
    '05' => 0,
    '06' => 0,
    '07' => 0,
    '08' => 0,
    '09' => 0,
    '10' => 0,
    '11' => 0,
    '12' => 0,
    '01' => 0,
    '02' => 0,
    '03' => 0
);

$credit_ids = array();
$milestone_months = array();

$credit_ids = [];
$milestone_months = []; 


while($row_tickets = mysqli_fetch_assoc($rs_tickets))
{

    if ($row_tickets['sub_ticket']) {

        if ($row_tickets['sub_ticket'] == ' A') {

            $tkt_id = trim(
                $row_tickets['tkt_id'].$row_tickets['sub_ticket']
            );

        } else {

            $tkt_id = trim($row_tickets['sub_ticket']);
        }

    } else {

        $tkt_id = trim($row_tickets['tkt_id']);
    }
	
	
// echo $tkt_id;
    
    
    
    //get all creditnote id for aage jarurat padegi 
    
    $qry_cn_pre = "SELECT DISTINCT credit_not_id 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";

    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);

    while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre))
    {
        $credit_ids[] = $row_cn_pre['credit_not_id'];
    }
    
    
    
    
    
    $qry_sale_pre = "SELECT maxid, rate, milestone_stage 
    FROM sales_pre
    WHERE ticket_id = '$tkt_id'
    AND milestone_stage IS NOT NULL
    AND milestone_stage <> ''
    AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

    $rs_sale_pre = mysqli_query($conn,$qry_sale_pre);

    while($row_sale_pre = mysqli_fetch_assoc($rs_sale_pre))
    {

        $maxid = $row_sale_pre['maxid'];
        $rate  = $row_sale_pre['rate'];
        $stageName = trim($row_sale_pre['milestone_stage']);
        
        
        $qry_sales = "SELECT p_date 
        FROM sales 
        WHERE maxid = '$maxid' 
        AND p_date between '$current_year-04-01' and '$next_year-03-31'
        AND company = 'Muds Management Private Limited'";

        $rs_sales = mysqli_query($conn,$qry_sales);

        while($row_sales = mysqli_fetch_assoc($rs_sales))
        {

            $month = date('m', strtotime($row_sales['p_date']));


            if(isset($months[$month]))
            {
                $months[$month] += $rate;
            }
        }
    }
    
    
    $qry_cn_pre = "SELECT credit_not_id, amt 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";

    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);    

    while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre))
    {

        $credit_not_id = $row_cn_pre['credit_not_id'];
        $amount = $row_cn_pre['amt'];
        
        $qry_cn = "SELECT p_date 
        FROM credit_not
        WHERE sno = '$credit_not_id'
        AND p_date between '$current_year-04-01' and '$next_year-03-31'
        AND company = 'Muds Management Private Limited'";

        $rs_cn = mysqli_query($conn,$qry_cn);

        while($row_cn = mysqli_fetch_assoc($rs_cn))
        {

            $month = date('m', strtotime($row_cn['p_date']));

            if(isset($credit_months[$month]))
            {
                $credit_months[$month] += $amount;
            }
        }
    }
    
    
    // $qry_sale_milestone = "SELECT maxid, rate, milestone_stage 
    // FROM sales_pre 
    // WHERE ticket_id = '$tkt_id'";

    $qry_sale_milestone = "SELECT maxid, rate, milestone_stage 
    FROM sales_pre
    WHERE ticket_id = '$tkt_id'
    AND milestone_stage IS NOT NULL
    AND milestone_stage <> ''
    AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

    $rs_sale_pre_milestone = mysqli_query(
        $conn,
        $qry_sale_milestone
    );

    while($row_sale_pre_milestone = mysqli_fetch_assoc($rs_sale_pre_milestone))
    {

        $maxid = $row_sale_pre_milestone['maxid'];
        $rate  = $row_sale_pre_milestone['rate'];
        $stage = trim($row_sale_pre_milestone['milestone_stage']);

        if($stage == '' || is_null($stage))
        {
            $stage = 'NO MILESTONE';
        }

        if(!isset($milestone_months[$stage]))
        {
            $milestone_months[$stage] = [
                '04'=>0,
                '05'=>0,
                '06'=>0,
                '07'=>0,
                '08'=>0,
                '09'=>0,
                '10'=>0,
                '11'=>0,
                '12'=>0,
                '01'=>0,
                '02'=>0,
                '03'=>0
            ];
        }

        $qry_sales_milestone = "SELECT p_date 
        FROM sales 
        WHERE maxid = '$maxid' 
        AND p_date between '$current_year-04-01' and '$next_year-03-31'
        AND company = 'Muds Management Private Limited'";

        $rs_sales_milestone = mysqli_query(
            $conn,
            $qry_sales_milestone
        );

        while($row_sales = mysqli_fetch_assoc($rs_sales_milestone))
        {

            $month = date(
                'm',
                strtotime($row_sales['p_date'])
            );

            if(isset($milestone_months[$stage][$month]))
            {
                $milestone_months[$stage][$month] += $rate;
            }
        }
    }
}


$final_payment_per_month = array(
    '04' => 0,
    '05' => 0,
    '06' => 0,
    '07' => 0,
    '08' => 0,
    '09' => 0,
    '10' => 0,
    '11' => 0,
    '12' => 0,
    '01' => 0,
    '02' => 0,
    '03' => 0
);

foreach($milestone_months as $stage => $data)
{
    if(strtolower(trim($stage)) == 'final payment')
    {
        foreach($data as $month => $val)
        {
            $final_payment_per_month[$month] = $val;
        }
    }
}

$sales_april = isset($months['04'])
    ? $months['04'] - $final_payment_per_month['04']
    : 0;

$sales_may = isset($months['05'])
    ? $months['05'] - $final_payment_per_month['05']
    : 0;

$sales_june = isset($months['06'])
    ? $months['06'] - $final_payment_per_month['06']
    : 0;

$sales_july = isset($months['07'])
    ? $months['07'] - $final_payment_per_month['07']
    : 0;

$sales_august = isset($months['08'])
    ? $months['08'] - $final_payment_per_month['08']
    : 0;

$sales_september = isset($months['09'])
    ? $months['09'] - $final_payment_per_month['09']
    : 0;

$sales_october = isset($months['10'])
    ? $months['10'] - $final_payment_per_month['10']
    : 0;

$sales_november = isset($months['11'])
    ? $months['11'] - $final_payment_per_month['11']
    : 0;

$sales_december = isset($months['12'])
    ? $months['12'] - $final_payment_per_month['12']
    : 0;

$sales_january = isset($months['01'])
    ? $months['01'] - $final_payment_per_month['01']
    : 0;

$sales_february = isset($months['02'])
    ? $months['02'] - $final_payment_per_month['02']
    : 0;

$sales_march = isset($months['03'])
    ? $months['03'] - $final_payment_per_month['03']
    : 0;
	
	
	
	
	$qry_check = "
SELECT 1
FROM support_tktdetails
WHERE add_by = '".$row_sno['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='527'
LIMIT 1
";

$rs_check = mysqli_query($conn,$qry_check);

if(mysqli_num_rows($rs_check) > 0)
{
    $condition = "s.add_by = '".$row_sno['sno']."'";
}
else
{
    $condition = "s.assign_to = '".$row_sno['userid']."' AND tkt_id IN ($tkt_id_str)";
}


  $qry_emp_exp = "

SELECT

SUM(CASE WHEN MONTH(p.p_date)=4  THEN pp.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(p.p_date)=5  THEN pp.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(p.p_date)=6  THEN pp.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(p.p_date)=7  THEN pp.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(p.p_date)=8  THEN pp.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(p.p_date)=9  THEN pp.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(p.p_date)=10 THEN pp.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(p.p_date)=11 THEN pp.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(p.p_date)=12 THEN pp.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(p.p_date)=1  THEN pp.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(p.p_date)=2  THEN pp.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(p.p_date)=3  THEN pp.amt ELSE 0 END) AS march,
SUM(pp.amt) AS total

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

WHERE $condition
AND DATE(s.date) >= '$date_of_joining'
AND pp.acc_n = 'Commissions and fees'
AND p.p_date >= '$current_year-04-01'
AND p.p_date <= '$next_year-03-31'

";


$result_emp_exp = mysqli_query($conn,$qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);

$associate_payment_april     = isset($row_emp_exp['april']) ? $row_emp_exp['april'] : 0;
$associate_payment_may       = isset($row_emp_exp['may']) ? $row_emp_exp['may'] : 0;
$associate_payment_june      = isset($row_emp_exp['june']) ? $row_emp_exp['june'] : 0;
$associate_payment_july      = isset($row_emp_exp['july']) ? $row_emp_exp['july'] : 0;
$associate_payment_august    = isset($row_emp_exp['august']) ? $row_emp_exp['august'] : 0;
$associate_payment_september = isset($row_emp_exp['september']) ? $row_emp_exp['september'] : 0;
$associate_payment_october   = isset($row_emp_exp['october']) ? $row_emp_exp['october'] : 0;
$associate_payment_november  = isset($row_emp_exp['november']) ? $row_emp_exp['november'] : 0;
$associate_payment_december  = isset($row_emp_exp['december']) ? $row_emp_exp['december'] : 0;
$associate_payment_january   = isset($row_emp_exp['january']) ? $row_emp_exp['january'] : 0;
$associate_payment_february  = isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0;
$associate_payment_march     = isset($row_emp_exp['march']) ? $row_emp_exp['march'] : 0;



?>


<?php

$net_sale_april = $months['04'] - $final_payment_per_month['04'] - $row_emp_exp['april'];

$net_sale_may = $months['05'] - $final_payment_per_month['05'] - $row_emp_exp['may'];

$net_sale_june = $months['06'] - $final_payment_per_month['06'] - $row_emp_exp['june'];

$net_sale_july = $months['07'] - $final_payment_per_month['07'] - $row_emp_exp['july'];

$net_sale_august = $months['08'] - $final_payment_per_month['08'] - $row_emp_exp['august'];

$net_sale_september = $months['09'] - $final_payment_per_month['09'] - $row_emp_exp['september'];

$net_sale_october = $months['10'] - $final_payment_per_month['10'] - $row_emp_exp['october'];

$net_sale_november = $months['11'] - $final_payment_per_month['11'] - $row_emp_exp['november'];

$net_sale_december = $months['12'] - $final_payment_per_month['12'] - $row_emp_exp['december'];

$net_sale_january = $months['01'] - $final_payment_per_month['01'] - $row_emp_exp['january'];

$net_sale_february = $months['02'] - $final_payment_per_month['02'] - $row_emp_exp['february'];

$net_sale_march = $months['03'] - $final_payment_per_month['03'] - $row_emp_exp['march'];


/* FINAL NET SALE */

$final_net_sale =
    $net_sale_april +
    $net_sale_may +
    $net_sale_june +
    $net_sale_july +
    $net_sale_august +
    $net_sale_september +
    $net_sale_october +
    $net_sale_november +
    $net_sale_december +
    $net_sale_january +
    $net_sale_february +
    $net_sale_march;

?>

<?php

// echo "April: " . number_format($net_sale_april, 2) . "<br>";
// echo "May: " . number_format($net_sale_may, 2) . "<br>";
// echo "June: " . number_format($net_sale_june, 2) . "<br>";
// echo "July: " . number_format($net_sale_july, 2) . "<br>";
// echo "August: " . number_format($net_sale_august, 2) . "<br>";
// echo "September: " . number_format($net_sale_september, 2) . "<br>";
// echo "October: " . number_format($net_sale_october, 2) . "<br>";
// echo "November: " . number_format($net_sale_november, 2) . "<br>";
// echo "December: " . number_format($net_sale_december, 2) . "<br>";
// echo "January: " . number_format($net_sale_january, 2) . "<br>";
// echo "February: " . number_format($net_sale_february, 2) . "<br>";
// echo "March: " . number_format($net_sale_march, 2) . "<br>";

// echo "<br><b>Total Net Sale: " . number_format($final_net_sale, 2) . "</b>";

?>


<?php

/* ============================================================
   REVENUE API DETAILS
============================================================ */

$revenue_api_url = 'https://v1app.borgerp.com/api/okr/revenue.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


/* ============================================================
   CREATE PAYLOAD
============================================================ */

$revenue_achievement = array();


$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 4,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_april, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 5,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_may, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 6,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_june, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 7,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_july, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 8,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_august, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 9,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_september, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 10,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_october, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 11,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_november, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 12,
    'year' => $current_year,
    'achievement_amount' => round($net_sale_december, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 1,
    'year' => $next_year,
    'achievement_amount' => round($net_sale_january, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 2,
    'year' => $next_year,
    'achievement_amount' => round($net_sale_february, 2)
);

$revenue_achievement[] = array(
    'userid' => $row_sno['userid'],
    'month' => 3,
    'year' => $next_year,
    'achievement_amount' => round($net_sale_march, 2)
);


/* ============================================================
   FINAL PAYLOAD
============================================================ */

$payload = array(
    'revenue_achievement' => $revenue_achievement
);


$json_payload = json_encode($payload);


/* ============================================================
   SEND API
============================================================ */

$ch = curl_init();

curl_setopt(
    $ch,
    CURLOPT_URL,
    $revenue_api_url
);

curl_setopt(
    $ch,
    CURLOPT_POST,
    true
);

curl_setopt(
    $ch,
    CURLOPT_POSTFIELDS,
    $json_payload
);

curl_setopt(
    $ch,
    CURLOPT_HTTPHEADER,
    array(
        'Content-Type: application/json',
        'X-API-KEY: '.$api_key
    )
);

curl_setopt(
    $ch,
    CURLOPT_RETURNTRANSFER,
    true
);

curl_setopt(
    $ch,
    CURLOPT_CONNECTTIMEOUT,
    30
);

curl_setopt(
    $ch,
    CURLOPT_TIMEOUT,
    120
);


$response = curl_exec($ch);


/* ============================================================
   CURL ERROR
============================================================ */

if ($response === false)
{
    echo '<pre>';

    echo 'Revenue API Error: ';
    echo curl_error($ch);

    echo '</pre>';

    curl_close($ch);

    exit;
}


/* ============================================================
   HTTP CODE
============================================================ */

$http_code = curl_getinfo(
    $ch,
    CURLINFO_HTTP_CODE
);

curl_close($ch);


/* ============================================================
   SHOW RESPONSE
============================================================ */

echo '<hr>';

echo '<strong>Revenue API HTTP Code:</strong> ';
echo $http_code;

echo '<br>';

echo '<strong>Revenue API Response:</strong>';

echo '<pre>';

$decoded_response = json_decode(
    $response,
    true
);

if (is_array($decoded_response))
{
    print_r($decoded_response);
}
else
{
    echo htmlspecialchars($response);
}

echo '</pre>';
 }
?>