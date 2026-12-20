<?php
include('config.php');
// if ($today_2 == "01" && $time >= $evening_23 && $time < $evening_24) { 
    $qrytrans = "select * from employee where company = 'Muds Management Private Limited' ";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $company_name = $rowtrans["company"];
        $qrytrans1 = "select * from company_info where company_name ='$company_name'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($row = mysql_fetch_array($rstrans1)) {
            $company_id = $row["company_id"];
        }
        $cl_limit = 0;
        $emp_id = $rowtrans["sno"];
        $cl = $pl = $sl = $lwp = $pal = $mal = 0;
        $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
        $date_c2 = $leave_months = date("Y-m-d");
        $date_c2 = $leave_months = '2026-04-31';
        $qrytran_2 = "select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2' ";
        $rstran_s2 = $conn->query($qrytran_2);
        while ($row2 = $rstran_s2->fetch_assoc()) {
            $cl += $row2["cl_cr"];
            $pl += $row2["pl_cr"];
            $sl += $row2["sl_cr"];
            $lwp += $row2["lwp_cr"];
            $pal += $row2["pal_cr"];
            $mal += $row2["mal_cr"];
        }
        $qrytran_1 = "select * from `leave_details` where emp_id ='$emp_id' and leave_months <='$date_c2' ";
        $rstran_s1 = $conn->query($qrytran_1);
        while ($row1 = $rstran_s1->fetch_assoc()) {
            $cl_dr += $row1["cl_dr"];
            $pl_dr += $row1["pl_dr"];
            $sl_dr += $row1["sl_dr"];
            $lwp_dr += $row1["lwp_dr"];
            $pal_dr += $row1["pal_dr"];
            $mal_dr += $row1["mal_dr"];
        }
        $leave_months ="2026-05-01";
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        if ($cl_p < 0) {
            $cl_p = 0;
        }
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        $pl_p = $pl - $pl_dr; //echo "====PL";
        if ($pl_p < 0) {
            $pl_p = 0;
        }
        $pl_p1 = $pl_p;
        if ($pl_p >= $cl_limit) {
            $pl_p1 = $cl_limit;
        }
        $sl_p = $sl - $sl_dr; //echo "====SL";
        if ($sl_p > 0) {
            $sl_p = 0;
        }
        $lwp_p = $lwp - $lwp_dr; //echo "====LWP";
        if ($lwp_p > 0) {
            $lwp_p = 0;
        }
        $pal_p = $pal - $pal_dr; //echo "====PAL";
        if ($pal_p > 0) {
            $pal_p = 0;
        }
        $mal_p = $mal - $mal_dr; ////echo "====MAL";
        if ($mal_p > 0) {
            $mal_p = 0;
        }
        $pl_p2 = $pl_p - $pl_p1;
        //        echo "<br>KKR<br>";
		
		$cl_p  = max(0, $cl_p);
		// $pl_p2 = max(0, $pl_p2);
		// $sl_p  = max(0, $sl_p);
		// $lwp_p = max(0, $lwp_p);
		// $pal_p = max(0, $pal_p);
		// $mal_p = max(0, $mal_p);
		
		$pl_p2 = 0;
		$sl_p  = 0;
		$lwp_p =  0;
		$pal_p =  0;
		$mal_p =  0;
		
       echo $sq_ins = "
			INSERT INTO leave_details 
			(sno, emp_id, cl_cr, cl_dr, pl_cr, pl_dr, sl_cr, sl_dr, lwp_cr, lwp_dr, pal_cr, pal_dr, mal_cr, mal_dr, company_id, leave_months, add_date) 
			VALUES 
			(NULL, '$emp_id', '$cl_p', 0, '$pl_p2', 0, '$sl_p', 0, '$lwp_p', 0, '$pal_p', 0, '$mal_p', 0, '$company_id', '$leave_months', CURRENT_TIMESTAMP)
			";
           echo "<br>";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
// }






$evening_25 = "04:30:00";
$evening_26 = "05:30:00";

//if ($today == "01" && $time >= $evening_25 && $time < $evening_26) {
if (1==1) {

   
    $qry_pub = "SELECT * 
                FROM public_settings 
                WHERE company ='Muds Management Private Limited'";

    $rs_pub = mysqli_query($conn, $qry_pub);
    $rowre_pub = mysqli_fetch_assoc($rs_pub);

    
    $qry_company = "SELECT company_id 
                    FROM company_info 
                    WHERE company_name ='Muds Management Private Limited'";

    $rs_company = mysqli_query($conn, $qry_company);
    $row_company = mysqli_fetch_assoc($rs_company);

    $company_id = $row_company['company_id'];

   
    //$leave_months = date("Y-m-01");
   $leave_months = "2026-05-01";

    
    $leave_types = array(

        "Permanent" => array(
            "cl"  => $rowre_pub['cl'],
            "pl"  => $rowre_pub['pl'],
            "sl"  => $rowre_pub['sl'],
            "lwp" => $rowre_pub['lwp'],
            "pal" => $rowre_pub['pal'],
            "mal" => $rowre_pub['mal']
        ),

        "Contract" => array(
            "cl"  => $rowre_pub['cl1'],
            "pl"  => $rowre_pub['pl1'],
            "sl"  => $rowre_pub['sl1'],
            "lwp" => $rowre_pub['lwp1'],
            "pal" => $rowre_pub['pal1'],
            "mal" => $rowre_pub['mal1']
        ),

        "Trainee" => array(
            "cl"  => $rowre_pub['cl2'],
            "pl"  => $rowre_pub['pl2'],
            "sl"  => $rowre_pub['sl2'],
            "lwp" => $rowre_pub['lwp2'],
            "pal" => $rowre_pub['pal2'],
            "mal" => $rowre_pub['mal2']
        )

    );

    
    foreach ($leave_types as $ptype => $leave_data) {

        $qrytrans = "SELECT sno 
                     FROM employee 
                     WHERE company = 'Muds Management Private Limited' 
                     AND p_type='$ptype'";

        $rstrans = mysqli_query($conn, $qrytrans);

        while ($rowtrans = mysqli_fetch_assoc($rstrans)) {

            $emp_id = $rowtrans["sno"];

            // Check Duplicate Entry
            $check_qry = "SELECT sno 
                          FROM leave_details 
                          WHERE emp_id='$emp_id' 
                          AND leave_months='$leave_months' AND (leave_id='' OR leave_id IS NULL)";

            $check_rs = mysqli_query($conn, $check_qry);

            if (mysqli_num_rows($check_rs) == 0) {

                $sq_ins = "INSERT INTO leave_details
                (
                    emp_id,
                    cl_cr,
                    cl_dr,
                    pl_cr,
                    pl_dr,
                    sl_cr,
                    sl_dr,
                    lwp_cr,
                    lwp_dr,
                    pal_cr,
                    pal_dr,
                    mal_cr,
                    mal_dr,
                    company_id,
                    leave_months,
                    add_date
                )
                VALUES
                (
                    '$emp_id',
                    '".$leave_data['cl']."',
                    '0',
                    '".$leave_data['pl']."',
                    '0',
                    '".$leave_data['sl']."',
                    '0',
                    '".$leave_data['lwp']."',
                    '0',
                    '".$leave_data['pal']."',
                    '0',
                    '".$leave_data['mal']."',
                    '0',
                    '$company_id',
                    '$leave_months',
                    NOW()
                )";

                mysqli_query($conn, $sq_ins) or die(mysqli_error($conn));
            }
        }
    }
}

