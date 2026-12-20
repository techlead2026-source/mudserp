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
        "Content-Disposition: attachment; filename=Script Master Details Stage 2 .$file_ending"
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
    "' order by id DESC   ";
    // $qrytrans =
    // "select * from stage_master_status where ros = 'Recovery Of Shares'  and company_id='" .
    // $_SESSION["company_id"] .
    // "' order by id DESC   ";
($result1 = mysql_query($qrytrans, $db)) or die(mysql_error($db));

// $rows= mysql_num_rows($result1);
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
    // "Claimant Name" .
    // "\t" .
    // "  RTA Name" .
    // "\t" .
    // "RTA Email" .
    // "\t" .
    // "RTA State" .
    // "\t" .
    // "Folio Number" .
    // "\t" .
    // "Stage 1" .
    // "\t" .
    // "Stage 2" .
    // "  \t" .
	 // "Billing Address" .
    // "  \t" .
	 // "Corresponding Address" .
    // "  \t" .
	 // "Address as per Aadhaar" .
    // "  \t" .
    // "RTA Customer Pending Document" .
    // "  \t" .
    // "Documents Received" .
    // "  \t" .
    // "Documents Pending" .
    // "\t" .
    // "Date of Receiving" .
   
    // "\t" .
    // "Case Summary" .
    // "\t" .
    // "Case Type" .
    // "\t" .
    // "Courier Inward" .
    // "\t" .
    // "Courier Agency" .
    // "\t" .
    // "Handed_Over_Stage2 Over" .
    // "\t" .
    // "Date of Dispatch" .
    // "\t" .
	// "Date of Dispatch New" .
    // "\t" .
    // "Courier Outward RTA" .
    // "\t" .
    // "POD" .
    // "\t" .
    // "Status of POD" .
    // "\t" .
    // "Mobile No" .
    // "\t" .
    // "Email ID" .
    // "\t" .
    // "G suite link" .
    // "\t" .
    // "Broker Name" .
     // "\t" .
    // "Date of Delivered New" .
     // "\t" .
	 // "Date of Delivered" .
    // "\t" .
    // "Name Of Script" .
     // "\t" .
    // "Documents Enclosed in Courier" .
     // " 

     // \n";
	 
	 $header = "SNo\tOrignal Ticket ID\tTicket ID\tCustomer Name\tNo Of Shares\tClaimant Name\tRTA Name\tRTA Email\tRTA State\tFolio Number\tStage 1\tStage 2\tBilling Address\tCorresponding Address\tAddress as per Aadhaar\tNo of Shares as per RTA\tRTA Customer Pending Document\tDocuments Received\tDocuments Pending\tDate of Receiving\tCase Summary\tCase Type\tCourier Inward\tCourier Agency\tHanded_Over_Stage2 Over\tDate of Dispatch\tDate of Dispatch New\tCourier Outward RTA\tPOD\tStatus of POD\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\t";
}

$header .= "G suite link\tBroker Name\tDate of Delivered New\tDate of Delivered\tName Of Script\tDocuments Enclosed in Courier\n";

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
	
	 $ticket_ids = $row_name['tkt_id'];
			  
			  $qry_fetch_Add = "select adress_1st from letter_stage2 where ticket_id = '".$ticket_ids."' order by sno desc limit 1";
			  $row_add = mysqli_query($conn,$qry_fetch_Add);
			 $rowre_add =  mysqli_fetch_assoc($row_add);
			 
			$address_as_per_adhar = isset($rowre_add['adress_1st']) ? $rowre_add['adress_1st'] : '';
$address_as_per_adhar = html_entity_decode($address_as_per_adhar, ENT_QUOTES, 'UTF-8');
$address_as_per_adhar = trim($address_as_per_adhar);
$address_as_per_adhar = preg_replace('/\s+/', ' ', $address_as_per_adhar);
$address_as_per_adhar = str_replace(array("\r", "\n", "\t"), ' ', $address_as_per_adhar);

			 
			 
    // if (empty($row_name)) {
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
		
$billing_address = isset($row_name1['address']) ? $row_name1['address'] : '';
$billing_address = html_entity_decode($billing_address, ENT_QUOTES, 'UTF-8');
$billing_address = trim($billing_address);
$billing_address = preg_replace('/\s+/', ' ', $billing_address);
$billing_address = str_replace(array("\r", "\n", "\t"), ' ', $billing_address); 

      

        $get_status2 =preg_replace("/\s/", " ",  $rowtrans["stage2"]);
        $get_status3 =preg_replace("/\s/", " ",  $rowtrans["stage3"]);
        $get_status4 =preg_replace("/\s/", " ",  $rowtrans["stage4"]);
        $get_status5 =preg_replace("/\s/", " ",  $rowtrans["stage5"]);
        $get_status6 =preg_replace("/\s/", " ",  $rowtrans["stage6"]);
        $get_status7 =preg_replace("/\s/", " ",  $rowtrans["stage7"]);
        $get_status1 =preg_replace("/\s/", " ",  $rowtrans["stage1"]);
        $srn_number =preg_replace("/\s/", " ",  $rowtrans["srn_number"]);
        $srn_date =preg_replace("/\s/", " ",  $rowtrans["srn_date"]);
        $document_recved =preg_replace("/\s/", " ",  $rowtrans["document_recved"]);
        $Case_Summary_Stage2 =preg_replace("/\s/", " ",  $rowtrans["case_summary"]);
        $Remarks =preg_replace("/\s/", " ",  $rowtrans["remarks"]);
        $Pending =preg_replace("/\s/", " ",  $rowtrans["document_pending"]);
        $case_type =preg_replace("/\s/", " ",  $rowtrans["case_type"]);
        $Inward =preg_replace("/\s/", " ",  $rowtrans["Courier_Inward_Stage2"]);
        $Agency =preg_replace("/\s/", " ",  $rowtrans["Courier_Agency_Stage2"]);
        $Handed =preg_replace("/\s/", " ",  $rowtrans["Handed_Over_Stage2"]);
        $Date_of_Dispatch_Stage2 =preg_replace("/\s/", " ",  $rowtrans["Date_of_Dispatch_Stage2"]);
		 $Date_of_Dispatch_Stage2_new =preg_replace("/\s/", " ",  $rowtrans["Date_of_Dispatch_Stage2_new"]);
        $Outward =preg_replace("/\s/", " ",  $rowtrans["Courier_Outward_to_RTA_Stage2"]);
        $POD_statuss =preg_replace("/\s/", " ",  $rowtrans["POD_statuss"]);
        // $delivered =preg_replace("/\s/", " ",  $rowtrans["delivered"]);
        $drive_link =preg_replace("/\s/", " ",  $rowtrans["drive_link"]);
        $broker_name =preg_replace("/\s/", " ",  $rowtrans["broker_name"]);
        $Claimant_name =preg_replace("/\s/", " ",  $rowtrans["Claimant_name"]);
        $rta_email =preg_replace("/\s/", " ",  $rowtrans["rta_email"]);
        $documents_enclosed_courer =preg_replace("/\s/", " ",  $rowtrans["documents_enclosed_courer"]);
        $POD =preg_replace("/\s/", " ",  $rowtrans["POD"]);
        $RTA_Name_Stage2 =preg_replace("/\s/", " ",  $rowtrans["RTA_Name_Stage2"]);
        $RTA_Email_Stage2 =preg_replace("/\s/", " ",  $rowtrans["RTA_Email_Stage2"]);
        $RTA_State_stage2 =preg_replace("/\s/", " ",  $rowtrans["RTA_State_stage2"]);
        $Folio_Number_Stage2 =preg_replace("/\s/", " ",  $rowtrans["Folio_Number_Stage2"]);
        $stage_2_pending =preg_replace("/\s/", " ",  $rowtrans["stage_2_pending"]);
        $POD_Stage2 =preg_replace("/\s/", " ",  $rowtrans["POD_Stage2"]);
        $Documents_Enclosed_in_Courier_Stage2 = preg_replace("/\s/", " ", $rowtrans["Documents_Enclosed_in_Courier_Stage2"]);
        $Date_of_Receiving_Stage2 =preg_replace("/\s/", " ",  $rowtrans["Date_of_Receiving_Stage2"]);
        $Documents_Received_Stage2 =preg_replace("/\s/", " ",  $rowtrans["Documents_Received_Stage2"]);
        $corresponding_address =preg_replace("/\s/", " ",  $rowtrans["corresponding_address"]);
        $rta_customer_pending_document =preg_replace("/\s/", " ",  $rowtrans["rta_customer_pending_document"]);
		 $no_of_shares_as_per_rta = $rowtrans['no_of_shares_as_per_rta'];
        $Case_Type_Stage2 =preg_replace("/\s/", " ",  $rowtrans["Case_Type_Stage2"]);
        $Date_of_delivered_Stage2 = preg_replace("/\s/", " ",   $rowtrans["Date_of_delivered_Stage2"]);
		$Date_of_delivered_Stage2_new = preg_replace("/\s/", " ",   $rowtrans["	Date_of_delivered_Stage_new2"]);

         $broker_name = preg_replace("/\s/", " ", $row_name["broker_name"]);
         $Status_of_POD_Stage2 = preg_replace("/\s/", " ", $rowtrans["Status_of_POD_Stage2"]);
         $name_of_script = preg_replace("/\s/", " ", $row_name["name_of_script"]);

        // echo $i .
            // "\t" .
            // $row_name["tkt_id"] .
            // "\t" .
            // $tkt_id .
            // "\t" .
            // $row_name1["name"] .
            // "\t" .
            // $row_name["no_of_shares"] .
            // "\t" .
            // $Claimant_name .
            // "\t" .
            // $RTA_Name_Stage2 .
            // "\t" .
            // $RTA_Email_Stage2 .
            // "\t" .
            // $RTA_State_stage2 .
            // "\t" .
            // $Folio_Number_Stage2 .
            // "\t" .
            // $get_status1 .
            // "\t" .
            // $get_status2 .
            // "  \t" .
			// $billing_address .
            // "  \t" .
			 // $corresponding_address .
            // "  \t" .
			 // $address_as_per_adhar .
            // "  \t" .
			// $rta_customer_pending_document .
            // "  \t" .
            // $Documents_Received_Stage2 .
            // "   \t" .
            // $stage_2_pending .
            // "\t" .
            // $Date_of_Receiving_Stage2 .
            // "\t" .
            // $Case_Summary_Stage2 .
            // "\t" .
            // $Case_Type_Stage2 .
            // "\t" .
            // $Inward .
            // "\t" .
            // $Agency .
            // "\t" .
            // $Handed .
            // "\t" .
            // $Date_of_Dispatch_Stage2 .
            // "\t" .
			// $Date_of_Dispatch_Stage2_new .
            // "\t" .
            // $Outward .
            // "\t" .
            // $POD_Stage2 .
            // "\t" .
            // $Status_of_POD_Stage2 .
            // "\t" .
            $rowtrans["Date_of_delivered_Stage2"].
            "  \t" .
            // $contact .
            // "\t" .
            // $email .
            // "\t" .
            // $drive_link .
            // "\t" .
            // $broker_name .
             // "\t" .
              // $rowtrans["Date_of_delivered_Stage_new2"].
            // "  \t" .
			 // $rowtrans["Date_of_delivered_Stage2"].
            // "  \t" .
            // $name_of_script .
              // "  \t" .
            // $Documents_Enclosed_in_Courier_Stage2 .
            // "    \n";

        // $data_sho = "";
        // $i++;
		
		$rowData = $i .
    "\t" . $row_name["tkt_id"] .
    "\t" . $tkt_id .
    "\t" . $row_name1["name"] .
    "\t" . $row_name["no_of_shares"] .
    "\t" . $Claimant_name .
    "\t" . $RTA_Name_Stage2 .
    "\t" . $RTA_Email_Stage2 .
    "\t" . $RTA_State_stage2 .
    "\t" . $Folio_Number_Stage2 .
    "\t" . $get_status1 .
    "\t" . $get_status2 .
    "\t" . $billing_address .
    "\t" . $corresponding_address .
    "\t" . $address_as_per_adhar .
    "\t" . $no_of_shares_as_per_rta .
    "\t" . $rta_customer_pending_document .
    "\t" . $Documents_Received_Stage2 .
    "\t" . $stage_2_pending .
    "\t" . $Date_of_Receiving_Stage2 .
    "\t" . $Case_Summary_Stage2 .
    "\t" . $Case_Type_Stage2 .
    "\t" . $Inward .
    "\t" . $Agency .
    "\t" . $Handed .
    "\t" . $Date_of_Dispatch_Stage2 .
    "\t" . $Date_of_Dispatch_Stage2_new .
    "\t" . $Outward .
    "\t" . $POD_Stage2 .
    "\t" . $Status_of_POD_Stage2;

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= "\t" . $contact .
                "\t" . $email;
}

$rowData .=
    "\t" . $drive_link .
    "\t" . $broker_name .
    "\t" . $rowtrans["Date_of_delivered_Stage_new2"] .
    "\t" . $rowtrans["Date_of_delivered_Stage2"] .
    "\t" . $name_of_script .
    "\t" . $Documents_Enclosed_in_Courier_Stage2 .
    "\n";

echo $rowData;

$data_sho = "";
$i++;


   // }
}
?>



<?php
} ?>
