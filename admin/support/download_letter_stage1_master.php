<?php
include_once "chklogin.php";
if ($val == 1) {

    $Use_Title = 1;
    //define date for title: EDIT this to create the time-format you need
    $now_date = DATE("m-d-Y H:i");
    //define title for .doc or .xls file: EDIT this if you want
    $title = "Script Master Details";
    //if this parameter is included ($w=1), file returned will be in word format ('.doc')
    //if parameter is not included, file returned will be in excel format ('.xls')

    $file_type = "vnd.ms-excel";
    $file_ending = "xls";
    // header info for browser: determines file type ('.doc' or '.xls')
    HEADER("Content-Type: application/$file_type");
    HEADER(
        "Content-Disposition: attachment; filename=Script Master Details Stage 1 .$file_ending"
    );
    HEADER("Pragma: no-cache");
    HEADER("Expires: 0");
    ?>
<?php
if (isset($_GET["search"])) {
    $aaa =
        "and name like '%" .
        $_GET["userid"] .
        "%' and contact like '%" .
        $_GET["mobile"] .
        "%'";
} else {
    $aaa = "";
}
$qrytrans =
    "select * from stage_master_status where company_id='" .
    $_SESSION["company_id"] .
    "' order by id DESC  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
($result1 = mysql_query($qrytrans, $db)) or die(mysql_error($db)); // echo $_SESSION['company_id']."\n"; // echo "SNo" ."\t". "Orignal Ticket ID" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t".  "No Of Shares" ."\t". "Stage 1" ."\t Documents Received  \t Documents Pending \t Case Summary  \t Remarks   \t Mobile No   \t Email ID   \t G suite link   \t Broker Name   \t Pending   \t $col_det" ."\n";
// echo "SNo" .
    // "\t" .
    // "Orignal Ticket ID" .
    // "\t" .
    // "Ticket ID" .
    // "\t" .
    // "Customer Name" .
    // "\t" .
    // "No Of Shares" .
    // "\t" .
    // "Stage 1" .
    // "\t Documents Received  \t Documents Pending \t Case Summary  \t Remarks   \t Mobile No   \t Email ID   \t G suite link   \t Broker Name   \t Pending   \t Name Of Shares" .
    // "\n";
// $i = 1;
$header = "SNo\tOrignal Ticket ID\tTicket ID\tCustomer Name\tNo Of Shares\tStage 1\tDocuments Received\tDocuments Pending\tCase Summary\tRemarks\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\t";
}

$header .= "G suite link\tBroker Name\tPending\tName Of Shares\n";

echo $header;

$i = 1;
while ($rowtrans = mysql_fetch_array($result1)) {
    $cus =
        "where  tkt_id='" .
        $rowtrans["cust_id"] .
        "' AND company_id = '" .
        $_SESSION["company_id"] .
        "'";
    $qry_name = "select * from support_tktdetails $cus ";
    $rs_name = mysqli_query($conn, $qry_name);
    $row_name = mysqli_fetch_array($rs_name);
    if (!empty($row_name)) {
        if ($row_name["sub_ticket"]) {
            # code...
            if ($row_name["sub_ticket"] == " A") {
                $tkt_id = $row_name["tkt_id"] . $row_name["sub_ticket"]; // $tkt_id = $row_name['cust_id'];
            } else {
                $tkt_id = $row_name["sub_ticket"]; // $tkt_id = $row_name['cust_id'];
            }
        } else {
            $tkt_id = $row_name["tkt_id"];
        }
        $qry_name111 =
            "select * from agreement_variable where sno = '" .
            $row_name["script_id"] .
            "' ";
        $rs_name1111 = mysqli_query($conn, $qry_name111);
        $script_data_get = mysqli_fetch_array($rs_name1111);
        $cus1 =
            "where email='" .
            $row_name["cust_id"] .
            "' AND company_id = '" .
            $_SESSION["company_id"] .
            "'";
        $qry_name1 = "select * from customer $cus1 ";
        $rs_name1 = mysqli_query($conn, $qry_name1);
        $row_name1 = mysqli_fetch_array($rs_name1);
        $customer_name = $row_name1["name"];
        $email = $row_name1["email"];
        $contact = $row_name1["contact"]; // $sql_ticket = "select * from stage_master_status where cust_id = '".$row_name['tkt_id']."' "; // $data = mysqli_query($conn, $sql_ticket); // $row_stage_get = mysqli_fetch_array($data);
        $get_status = $rowtrans["stage2"];
        $get_status3 = $rowtrans["stage3"];
        $get_status4 = $rowtrans["stage4"];
        $get_status5 = $rowtrans["stage5"];
        $get_status6 = $rowtrans["stage6"];
        $get_status7 = $rowtrans["stage7"];
        $get_status1 = $rowtrans["stage1"];
        $srn_number = $rowtrans["srn_number"];
        $srn_date = $rowtrans["srn_date"];
        $document_recved = $rowtrans["Documents_Received_Stage1"];
        $Summary = $rowtrans["case_summary"];
        $Remarks = $rowtrans["remarks"];
        $Pending = $rowtrans["document_pending"];
        $drive_link = $rowtrans["drive_link"];
        $data_sho = "";
        $data_sho .= $tkt_id . "\t";
        $data_sho .= $row_name1["name"] . "\t";
        $data_sho .= $row_name1["contact"] . "\t";
        $data_sho .= $row_name1["email"] . "\t";
        $data_sho .= $get_status1 . "\t";
        $data_sho .= $get_status . "\t";
        $data_sho .= $get_status3 . "\t";
        $data_sho .= $get_status4 . "\t";
        $data_sho .= $srn_number . "\t";
        $data_sho .= $srn_date . "\t";
        $data_sho .= $get_status5 . "\t";
        $data_sho .= $get_status6 . "\t";
        $data_sho .= $get_status7 . "\t";
        $name_of_script = preg_replace(
            "/\s/",
            " ",
            $row_name["name_of_script"]
        );
        $broker_name = preg_replace("/\s/", " ", $row_name["broker_name"]);
        // echo $i .
            // "  \t  " .
            // $row_name["tkt_id"] .
            // "  \t  " .
            // $tkt_id .
            // "  \t  " .
            // $row_name1["name"] .
            // "  \t  " .
            // $row_name["no_of_shares"] .
            // " \t  " .
            // $get_status1 .
            // "  \t   " .
            // $document_recved .
            // "  \t   " .
            // $rowtrans["Documents_Pending_Stage1"] .
            // "  \t  " .
            // $rowtrans["Case_Summary_Stage1"] .
            // "  \t  " .
            // $rowtrans["Remarks_Stage1"] .
            // "  \t  " .
            // $contact .
            // "  \t  " .
            // $email .
            // "  \t  " .
            // $drive_link .
            // "  \t  " .
            // $broker_name .
            // "  \t  " .
            // $rowtrans["stage_1_pending"] .
            // "  \t " .
            // $name_of_script .
            // "    \t  \n";
        // $data_sho = "";
        // $i++;
		
		$rowData = $i .
    "  \t  " . $row_name["tkt_id"] .
    "  \t  " . $tkt_id .
    "  \t  " . $row_name1["name"] .
    "  \t  " . $row_name["no_of_shares"] .
    " \t  " . $get_status1 .
    "  \t   " . $document_recved .
    "  \t   " . $rowtrans["Documents_Pending_Stage1"] .
    "  \t  " . $rowtrans["Case_Summary_Stage1"] .
    "  \t  " . $rowtrans["Remarks_Stage1"];

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= "  \t  " . $contact .
                "  \t  " . $email;
}

$rowData .=
    "  \t  " . $drive_link .
    "  \t  " . $broker_name .
    "  \t  " . $rowtrans["stage_1_pending"] .
    "  \t " . $name_of_script .
    "    \t  \n";

echo $rowData;

$data_sho = "";
$i++;
    }
}
?>



<?php
} ?>
