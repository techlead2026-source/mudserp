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
        "Content-Disposition: attachment; filename=Script Master Details Stage 3 .$file_ending"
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
    // "\t" .
    // "   Stage 1   \t Stage 2  \t Stage 3  \t Case Type \t Remarks \t  Mobile No     \t Email ID  \t G suite link  \t Case Summary   \t Documents Pending     \t Date of Receiving   \t Documents Enclosed in Courier    \t Courier Inward  \t Handed Over  \t Date of Dispatch    \t Courier Outward   \t POD \t Status of POD    \t Date of Delivered    \t Courier Agency \t Broker Name    \t $col_det" ."\n";
// $i = 1;
$header = "SNo\tOrignal Ticket ID\tTicket ID\tCustomer Name\tScript Name\tNo Of Shares\t";
$header .= "Stage 1\tStage 2\tStage 3\tCase Type\tRemarks\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\t";
}

$header .= "G suite link\tCase Summary\tDocuments Pending\tDate of Receiving\tDocuments Enclosed in Courier\tCourier Inward\tHanded Over\tDate of Dispatch\tCourier Outward\tPOD\tStatus of POD\tDate of Delivered\tCourier Agency\tBroker Name\t$col_det\n";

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
        $get_status2 = $rowtrans["stage2"];
        $get_status3 = $rowtrans["stage3"];
        $get_status4 = $rowtrans["stage4"];
        $get_status5 = $rowtrans["stage5"];
        $get_status6 = $rowtrans["stage6"];
        $get_status7 = $rowtrans["stage7"];
        $get_status1 = $rowtrans["stage1"];
        $srn_number = $rowtrans["srn_number"];
        $srn_date = $rowtrans["srn_date"];
        $Date_of_Receiving_Stage3 = $rowtrans["Date_of_Receiving_Stage3"];
        $Summary = $rowtrans["case_summary"];
        $Remarks = $rowtrans["Remarks_Stage3"];
        $Pending = $rowtrans["stage_3_pending"]; 
        $case_type = $rowtrans['case_type'];
        $Inward = $rowtrans["Courier_Inward_Stage3"];
        $Courier_Agency_Stage3 = $rowtrans["Courier_Agency_Stage3"];
		 $POD_Stage3 = $rowtrans['POD_Stage3'];
        $POD = $rowtrans["Status_of_POD_Stage3"];
        $Handed = $rowtrans["Handed_Over_Stage3"];
        $Outward = $rowtrans["Courier_Outward_to_RTA_Stage3"];
        $delivered = $rowtrans["Date_of_delivered_Stage3"];
        $documents_enclosed_courer =
            $rowtrans["Documents_Enclosed_in_Courier_Stage3"];
        $Date_of_Dispatch_Stage3 = $rowtrans["Date_of_Dispatch_Stage3"];
        $name_of_script = preg_replace(
            "/\s/",
            " ",
            $row_name["name_of_script"]
        );
        $broker_name = preg_replace("/\s/", " ", $rowtrans["broker_name"]);
        $case_type = preg_replace(
            "/\s/",

            " ",
            $rowtrans["case_type"]
        );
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
            // $case_type .
            // "\t" .
            // $Remarks .
            // "\t" .
            // $contact .
            // "\t" .
            // $email .
            // "\t" .
            // $row_name["drive_link"] .
            // "\t" .
            // $Summary .
            // "\t" .
            // $Pending .
            // "\t" .
            // $Date_of_Receiving_Stage3 .
            // "\t" .
            // $documents_enclosed_courer .
            // "\t" .
            // $Inward .
            // "\t" .
            // $Handed .
            // "\t" .
            // $Date_of_Dispatch_Stage3 .
            // "\t" .
            // $Outward .
            // "\t" .
            // $POD_Stage3 .
            // "\t" .
            // $POD .
            // "\t" .
            // $delivered .
            // "\t" . $Courier_Agency_Stage3 .
            // "\t" .
            // $broker_name .
            // "     \n";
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
    "\t" . $case_type .
    "\t" . $Remarks;

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= "\t" . $contact .
                "\t" . $email;
}

$rowData .=
    "\t" . $row_name["drive_link"] .
    "\t" . $Summary .
    "\t" . $Pending .
    "\t" . $Date_of_Receiving_Stage3 .
    "\t" . $documents_enclosed_courer .
    "\t" . $Inward .
    "\t" . $Handed .
    "\t" . $Date_of_Dispatch_Stage3 .
    "\t" . $Outward .
    "\t" . $POD_Stage3 .
    "\t" . $POD .
    "\t" . $delivered .
    "\t" . $Courier_Agency_Stage3 .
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
