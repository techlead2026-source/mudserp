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
    //header info for browser: determines file type ('.doc' or '.xls')
    HEADER("Content-Type: application/$file_type");
    HEADER(
        "Content-Disposition: attachment; filename=Script Master Details Stage 4 .$file_ending"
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
($result1 = mysql_query($qrytrans, $db)) or die(mysql_error($db)); // echo $_SESSION['company_id']."\n";
// echo "SNo" .
    // "\t" .
    // "Orignal Ticket ID" .
    // "\t" .
    // "Ticket ID" .
    // "\t" .
    // "Customer Name" .
    // "\t" .
    // "Script Name" .
    // "\t" .
    // "No Of Shares" .
    // "\t Stage 1 \t Stage 2 \t Stage 3 \t Stage 4 \t  SRN Number     \t  SRN Date    \t  Documents Pending     \t  Date of Receiving     \t Documents Enclosed in Courier  \t Courier Inward  \t Case Summary  \t Courier Agency  \t Date of Dispatch  \t Courier Outward \t Remarks   \t Mobile No   \t Email ID   \t  G suite link   \t Broker Name  \t $col_det" .
    // "\n";
// $i = 1;
$header = "SNo\tOrignal Ticket ID\tTicket ID\tCustomer Name\tScript Name\tNo Of Shares\t";
$header .= "Stage 1\tStage 2\tStage 3\tStage 4\tSRN Number\tSRN Date\tDocuments Pending\tDate of Receiving\tDocuments Enclosed in Courier\tCourier Inward\tCase Summary\tCourier Agency\tDate of Dispatch\tCourier Outward\tRemarks\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\t";
}

$header .= "G suite link\tBroker Name\t$col_det\n";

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
        $contact = $row_name1["contact"]; 



    $get_status2 = preg_replace("/\s/", " ", $rowtrans["stage2"]);
    $get_status3 = preg_replace("/\s/", " ", $rowtrans["stage3"]);
    $get_status4 = preg_replace("/\s/", " ", $rowtrans["stage4"]);
    $get_status5 = preg_replace("/\s/", " ", $rowtrans["stage5"]);
    $get_status6 = preg_replace("/\s/", " ", $rowtrans["stage6"]);
    $get_status7 = preg_replace("/\s/", " ", $rowtrans["stage7"]);
    $get_status1 = preg_replace("/\s/", " ", $rowtrans["stage1"]);
    $srn_number = preg_replace("/\s/", " ", $rowtrans["srn_no_stage4"]);
    $srn_date = preg_replace("/\s/", " ", $rowtrans["srn_date"]);
    $document_recved = preg_replace("/\s/", " ", $rowtrans["document_recved"]);
    $Summary = preg_replace("/\s/", " ", $rowtrans["case_summary"]);
    $Remarks = preg_replace("/\s/", " ", $rowtrans["Remarks_Stage4"]);
    $Pending = preg_replace("/\s/", " ", $rowtrans["document_pending"]);
    $case_type = preg_replace("/\s/", " ", $rowtrans["case_type"]);
    $Inward = preg_replace("/\s/", " ", $rowtrans["Inward"]);
    $Agency = preg_replace("/\s/", " ", $rowtrans["Agency"]);
    $POD = preg_replace("/\s/", " ", $rowtrans["POD"]);
    // $srn_number = preg_replace("/\s/", " ", $rowtrans["srn_number"]);
    $srn_date = preg_replace("/\s/", " ", $rowtrans["srn_date"]);
    $Agency = preg_replace("/\s/", " ", $rowtrans["Agency"]);
    $Outward = preg_replace("/\s/", " ", $rowtrans["Outward"]);
    $drive_link = preg_replace("/\s/", " ", $rowtrans["drive_link"]);
    $broker_name = preg_replace("/\s/", " ", $row_name["broker_name"]);
    $documents_enclosed_courer = preg_replace("/\s/", " ", $rowtrans["documents_enclosed_courer"]);
    $Date_of_Receiving_Stage4 = preg_replace("/\s/", " ", $rowtrans["Date_of_Receiving_Stage4"]);
    $stage_4_pending = preg_replace("/\s/", " ", $rowtrans["stage_4_pending"]);
    $Courier_Inward_Stage4 = preg_replace("/\s/", " ", $rowtrans["Courier_Inward_Stage4"]);
    $Courier_Agency_Stage4 = preg_replace("/\s/", " ", $rowtrans["Courier_Agency_Stage4"]);
    $Courier_Outward_Stage4 = preg_replace("/\s/", " ", $rowtrans["Courier_Outward_Stage4"]);
    $Date_of_Dispatch_Stage4 = preg_replace("/\s/", " ", $rowtrans["Date_of_Dispatch_Stage4"]);
    $name_of_script = preg_replace("/\s/", " ", $row_name["name_of_script"]);
    $Documents_Enclosed_in_Courier_Stage4 =
        $rowtrans["Documents_Enclosed_in_Courier_Stage4"];





    // echo $i .
        // "\t" .
        // $row_name["tkt_id"] .
        // "\t" .
        // $tkt_id .
        // "\t" .
        // $row_name1["name"] .
        // "\t" .
        // $name_of_script .
        // "\t" .
        // $row_name["no_of_shares"] .
        // "\t" .
        // $get_status1 .
        // "\t" .
        // $get_status2 .
        // "\t" .
        // $get_status3 .
        // "\t" .
        // $get_status4 .
        // "\t" .
        // $srn_number .
        // "\t" .
        // $srn_date .
        // "\t" .
        // $stage_4_pending .
        // "\t" .
        // $Date_of_Receiving_Stage4 .
        // "\t" .
        // $Documents_Enclosed_in_Courier_Stage4 .
        // "\t" .
        // $Courier_Inward_Stage4 .
        // "\t" .
        // $Summary .
        // "\t" .
        // $Courier_Agency_Stage4 .
        // "\t" .
        // $Date_of_Dispatch_Stage4 .
        // "\t" .
        // $Courier_Outward_Stage4 .
        // "\t" .
        // $Remarks .
        // "\t" .
        // $contact .
        // "\t" .
        // $email .
        // "\t" .
        // $row_name["drive_link"] .
        // "\t" .
        // $broker_name .
        // "\n";
    // $data_sho = "";
    // $i++;
	
	$rowData = $i .
    "\t" . $row_name["tkt_id"] .
    "\t" . $tkt_id .
    "\t" . $row_name1["name"] .
    "\t" . $name_of_script .
    "\t" . $row_name["no_of_shares"] .
    "\t" . $get_status1 .
    "\t" . $get_status2 .
    "\t" . $get_status3 .
    "\t" . $get_status4 .
    "\t" . $srn_number .
    "\t" . $srn_date .
    "\t" . $stage_4_pending .
    "\t" . $Date_of_Receiving_Stage4 .
    "\t" . $Documents_Enclosed_in_Courier_Stage4 .
    "\t" . $Courier_Inward_Stage4 .
    "\t" . $Summary .
    "\t" . $Courier_Agency_Stage4 .
    "\t" . $Date_of_Dispatch_Stage4 .
    "\t" . $Courier_Outward_Stage4 .
    "\t" . $Remarks;

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= "\t" . $contact .
                "\t" . $email;
}

$rowData .= "\t" . $row_name["drive_link"] .
            "\t" . $broker_name .
            "\n";

echo $rowData;

$data_sho = "";
$i++;
}


}
?>



<?php
} ?>
