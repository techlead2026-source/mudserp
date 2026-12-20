<?php  //report_converted_cdr
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Converted Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    require_once('../config.php');
    $Use_Title = 1;
    //define date for title: EDIT this to create the time-format you need
    $now_date = DATE('m-d-Y H:i');
    //define title for .doc or .xls file: EDIT this if you want
    $title = "Lead Details";
    //if this parameter is included ($w=1), file returned will be in word format ('.doc')
    //if parameter is not included, file returned will be in excel format ('.xls')

    $file_type = "vnd.ms-excel";
    $file_ending = "xls";
    //header info for browser: determines file type ('.doc' or '.xls')

    HEADER("Content-Type: application/$file_type");
    HEADER("Content-Disposition: attachment; filename=Lead_Converted_Report.$file_ending");
    HEADER("Pragma: no-cache");
    HEADER("Expires: 0");

    ?>
<?php
    $all_as = get_s_user($db);
    $pewr = implode("','", $all_as);
    if (isset($_GET['export'])) {
        $aaa = "assign_to in ('$pewr') and converted_date between '" . $_GET['s_date'] . "' and '" . $_GET['e_date'] . "' and lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and assign_to like '%" . mysql_real_escape_string($_GET['assignTo_select']) . "%' and status='Converted' and sno like '%" . $_GET['L_id'] . "%'  and company='" . $_SESSION['company'] . "'";
    } else {
        $today = date('Y-m-d');
        $aaa = "company='" . $_SESSION['company'] . "'";
    }

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' order by sno";
    $rs_clead_id =  mysql_query($qry_clead_id);
    $ci = 1;
    while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        $sn = $row_clead_id['sno'];
        if ($ci == 1) {

            $clead_id = array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];

        } else {
            $clead_id += array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];

        }

        $ci++;
    }
    //print_r($clead_id);
    /*********************************
     * END Company wise leadId
     *********************************/

    $qrytrans = "select * from lead_info where $aaa order by sno DESC";
    //echo $qrytrans;
    $result1 =  mysql_query($qrytrans);
    echo $_SESSION['company'] . "\n";
    echo "\t\t\t" . $title . "\n";


    echo "SNo" . "\t" . "Lead ID" . "\t" . "Tracking ID" . "\t" . "Added By" . "\t" . "Assign To" . "\t" . "Contact No" . "\t" . "Assign Date" . "\t" . "Reporting Date" . "\t" . "Converted Date" . "\t" . "Days" . "\t" . "Lead Status" . "\t" . "Follow Up Date" . "\t" . "Contact Person" . "\t" . "Company Name" . "\t" . "Email ID" . "\t" . "Product/Service" . "\t" . "Category" . "\t" . "Lead Source" . "\t" . "State" . "\t" . "City" . "\t" . "Remark" . "\n";
    $i = 1;
    while ($rowtrans = mysql_fetch_array($result1)) {
        $cno = $rowtrans['sno'];


        $age_day = 0;
        $out_time = date('Y-m-d', strtotime($rowtrans['converted_date']));
        $in_time = date('Y-m-d', strtotime($rowtrans['date']));
        $to_time = strtotime($out_time);
        $from_time = strtotime($in_time);
        //echo round(abs($to_time - $from_time) / 60,2). " minute";
        $age_day = round(abs($to_time - $from_time) / 86400, 2);

        if ($rowtrans['converted_date'] == '0000-00-00 00:00:00' || $rowtrans['converted_date'] == '') {
            $cnverted = '0000-00-00 00:00:00';
        } else {
            $cnverted = date('d-m-Y', strtotime($rowtrans['converted_date']));
        }


        echo $i . "\t" . $clead_id[$cno] . "\t" . $rowtrans['sno'] . "\t" . $rowtrans['lead_adder'] . "\t" . $rowtrans['assign_to'] . "\t" . $rowtrans['contact'] . "\t" . $rowtrans['assign_date'] . "\t" . $rowtrans['date'] . "\t" . $cnverted . "\t" . $age_day . "\t" . $rowtrans['status'] . "\t" . $rowtrans['next_call'] . "\t" . $rowtrans['person_name'] . "\t" . $rowtrans['lead_company'] . "\t" . $rowtrans['email'] . "\t" . $rowtrans['product'] . "\t" . $rowtrans['product_s'] . "\t" . $rowtrans['source'] . "\t" . $rowtrans['state'] . "\t" . $rowtrans['city'] . "\t" . $rowtrans['remark'] . "\n";

        $i++;
    }

    ?>

<?php
}
?>