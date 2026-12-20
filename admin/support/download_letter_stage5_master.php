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
        "Content-Disposition: attachment; filename=Script Master Details Stage 5 .$file_ending"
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
    // "   Stage 1   \t Stage 2  \t Stage 3 \t Stage 4 \t SRN Number \t Claiment Name \t RTA Name \t RTA Email \t Follio No \t Case Type \t SRN Date \t Documents Pending \t Date of Receiving \t Documents Enclosed in Courier \t Courier Inward  \t Courier Agency  \t Date of Dispatch \t Courier Outward to RTA   \t Courier POD   \t Status Of POD   \t Date of delivered   \t Stage 5   \t Stage 6   \t Stage 7   \t Mobile No   \t Email ID  \t G suite link  \t Broker Name  \t $col_det" . "\n";
// $i = 1;
$header = "SNo\tOrignal Ticket ID\tTicket ID\tCustomer Name\tScript Name\tNo Of Shares\tAge of Claiment\t";

$header .= "Stage 1\tStage 2\tStage 3\tStage 4\tSRN Number\tClaiment Name\tRTA Name\tRTA Email\tFollio No\tCase Type\tSRN Date\tDocuments Pending\tDate of Receiving\tDocuments Enclosed in Courier\tCourier Inward\tCourier Agency\tDate of Dispatch\tCourier Outward to RTA\tCourier POD\tStatus Of POD\tDate of delivered\tStage 5\tStage 6\tStage 7\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\t";
}

$header .= "G suite link\tBroker Name\n";  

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
    // if (!empty($row_name)) {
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
		
		
		
		//rta name and rta email from script name 
			
			$query_script = "select rta_name,rta_email from script_master where script_name = '".$row_name['name_of_script']."'";
			$rs_script = mysqli_query($conn,$query_script);
			$row_script = mysqli_fetch_assoc($rs_script);
			$rta_name_old = $row_script['rta_name'];
			$rta_email_old = $row_script['rta_email'];
			
			

    $get_status2 = $rowtrans["stage2"];
    $get_status3 = $rowtrans["stage3"];
    $get_status4 = $rowtrans["stage4"];
    $get_status5 = $rowtrans["stage5"];
    $get_status6 = $rowtrans["stage6"];
    $get_status7 = $rowtrans["stage7"];
    $get_status1 = $rowtrans["stage1"];
    $srn_number = $rowtrans["srn_number"];
    $srn_date = $rowtrans["srn_date"];
    $document_recved = $rowtrans["document_recved"];
    $Summary = $rowtrans["case_summary"];
    $Remarks = $rowtrans["remarks"];
    $Pending = $rowtrans["document_pending"]; 



    $Inward = $rowtrans["Inward"];
    $Agency = $rowtrans["Agency"];
    $Handed = $rowtrans["Handed"];
    $Outward = $rowtrans["Outward"];
    $POD_statuss = $rowtrans["POD_statuss"];
    $delivered = $rowtrans["delivered"];
    $drive_link = $rowtrans["drive_link"];
    // $broker_name = $rowtrans["broker_name"];
    $srn_number = $rowtrans["srn_number"];
    $stage_5_pending = $rowtrans["stage_5_pending"];
    $srn_date = $rowtrans["srn_date"];
    $Documents_Enclosed_in_Courier_Stage5 =
        $rowtrans["Documents_Enclosed_in_Courier_Stage5"];
    $Courier_Inward_Stage5 = $rowtrans["Courier_Inward_Stage5"];
    $Courier_Agency_Stage5 = $rowtrans["Courier_Agency_Stage5"];
    $Date_of_Receiving_Stage5 = $rowtrans["Date_of_Receiving_Stage5"];
    $POD = $rowtrans["POD"];
    $documents_enclosed_courer = $rowtrans["documents_enclosed_courer"];
    $Courier_Outward_to_RTA_Stage5 =
        $rowtrans["Courier_Outward_to_RTA_Stage5"];
    $Courier_POD_Stage5 = $rowtrans["Courier_POD_Stage5"];
    $Date_of_Dispatch_Stage5 = $rowtrans["Date_of_Dispatch_Stage5"];
    $Status_Of_POD_Stagee5 = $rowtrans["Status_Of_POD_Stagee5"];
	 $age_of_claiment_stage5 = $rowtrans['age_of_claiment_stage5'];
    $Date_of_delivered_Stage5 = $rowtrans["Date_of_delivered_Stage5"];
    $Claiment_name_stage5 = mysql_real_escape_string($rowtrans["Claiment_name_stage5"]);
    $rta_name_stage5 = mysql_real_escape_string($rowtrans["rta_name_stage5"]);
    $rta_email_stage5 = mysql_real_escape_string($rowtrans["rta_email_stage5"]);
    $follio_no_stage5 = mysql_real_escape_string($rowtrans["follio_no_stage5"]);
	$Folio_Number_Stage2 = mysql_real_escape_string($rowtrans['Folio_Number_Stage2']);
    $Case_Type_Stage5 = mysql_real_escape_string($rowtrans["Case_Type_Stage5"]);
    // $Claiment_name_stage5 = mysql_real_escape_string($rowtrans["Claiment_name_stage5"]);
    $name_of_script = preg_replace("/\s/", " ", $row_name["name_of_script"]);
    $broker_name = preg_replace("/\s/", " ", $row_name["broker_name"]);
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
        // $Claiment_name_stage5 .
        // "\t" .
        // $rta_name_stage5 .
        // "\t" .
        // $rta_email_stage5 .
        // "\t" .
        // $follio_no_stage5 .
        // "\t" .
        // $Case_Type_Stage5 .
        // "\t" .
        // $srn_date .
        // "\t" .
        // $stage_5_pending.
        // "\t" .
        // $Date_of_Receiving_Stage5 .
        // "\t" .
        // $Documents_Enclosed_in_Courier_Stage5 .
        // "\t" .
        // $Courier_Inward_Stage5 .
        // "\t" .
        // $Courier_Agency_Stage5 .
        // "\t" .
        // $Date_of_Dispatch_Stage5 .
        // "\t" .
        // $Courier_Outward_to_RTA_Stage5 .
        // "\t" .
        // $Courier_POD_Stage5 .
        // "\t" .
        // $Status_Of_POD_Stagee5 .
        // "\t" .
        // $Date_of_delivered_Stage5 .
        // "\t" .
        // $get_status5 .
        // "\t" .
        // $get_status6 .
        // "\t" .
        // $get_status7 .
        // "\t" .
        // $contact .
        // "\t" .
        // $email .
        // "\t" .
        // $row_name["drive_link"] .
        // "\t" .
        // $broker_name .
        // "  \n";
    // $data_sho = "";
    // $i++;
	
	 if(!empty($rta_name_stage5) && $rta_name_stage5!='NA'){
		$rta_name = $rta_name_stage5;
	}
	else{
		$rta_name = $rta_name_old;
	}
	
		 if(!empty($rta_email_stage5) && $rta_email_stage5!='NA'){
			$rta_email = $rta_email_stage5;
		}
		else{
			$rta_email = $rta_email_old;
		}
		
		if(!empty($follio_no_stage5)){
			$folio_no = $follio_no_stage5;
		}
		else{
			$folio_no = $Folio_Number_Stage2;
		}
		
		
		//letter stage2 
			
				$query_letter2 = "select age_1st from letter_stage2 where ticket_id = '".$row_name['tkt_id']."'";
			$rs_letter2 = mysqli_query($conn,$query_letter2);
			$row_letter2 = mysqli_fetch_assoc($rs_letter2);
			$old_Age = $row_letter2['age_1st'];
			
			if(!empty($age_of_claiment_stage5)){
				$age_data = $age_of_claiment_stage5;
			}
			else{
				$age_data = $old_Age;
			}
	
	$rowCells = array(
    $i,
    $row_name["tkt_id"],
    $tkt_id,
    $row_name1["name"],
    $name_of_script,
    $row_name["no_of_shares"],
    $age_data,
    $get_status1,
    $get_status2,
    $get_status3,
    $get_status4,
    $srn_number,
    $Claiment_name_stage5,
    $rta_name,
    $rta_email,
    $folio_no,
    $Case_Type_Stage5,
    $srn_date,
    $stage_5_pending,
    $Date_of_Receiving_Stage5,
    $Documents_Enclosed_in_Courier_Stage5,
    $Courier_Inward_Stage5,
    $Courier_Agency_Stage5,
    $Date_of_Dispatch_Stage5,
    $Courier_Outward_to_RTA_Stage5,
    $Courier_POD_Stage5,
    $Status_Of_POD_Stagee5,
    $Date_of_delivered_Stage5,
    $get_status5,
    $get_status6,
    $get_status7
);

if ($_SESSION['user_id'] == 'Manish Gupta' || $_SESSION['user_id'] == 'MMPL') {
    $rowCells[] = $contact;
    $rowCells[] = $email;
}

$rowCells[] = $row_name["drive_link"];
$rowCells[] = $broker_name;

// Cell ke andar tabs/newlines Excel ke columns ko shift kar sakte hain
foreach ($rowCells as &$cell) {
    $cell = str_replace(array("\t", "\r", "\n"), ' ', (string)$cell);
}
unset($cell);

echo implode("\t", $rowCells) . "\n";

$data_sho = "";
$i++;
// }

}
?>



<?php
} ?>
