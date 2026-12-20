<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Script Master Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Script Master Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
if(isset($_GET['search']))
    {
				 
        $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
                  
    }
    else 
	{
        $aaa="";
                
    }
              $qrytrans="select * from stage_master_status where ros = 'Recovery Of Shares' and ros = 'ROS DATA' or ros = 'ROS Super HV' or ros = 'ROS HV' or ros = 'ROS-RIL' or ros = 'Broker ROS' and company_id='".$_SESSION['company_id']."' order by id DESC  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
// echo $_SESSION['company_id']."\n";





echo "SNo" ."\t". "Orignal Ticket ID" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Mobile No" ."\t". "Email ID" ."\t". "  Stage 1  \t Stage 2 \t Stage 3 \t Stage 4 \t SRN Number  \t SRN Date \t Stage 5  \t Stage 6 \t Stage 7  \t Date Opened  \t assign to  \t Lead Source  \t Folio No.    \t Service  \t Name of Script   \t No of Shares    \t Price of Shares    \t Value of Shares     \t Percentage     \t On Account Advance     \t Mile Stone Date      \t 1st Shareholder      \t JT. 2nd holder     \t JT. 3rd holder    \t Original Share Certificates Available or Not     \t Case of original entitlement/ succession     \t Any case of name change/not    \t Address Change/not     \t Corporate Action involved/not    \t Case History information if Any     \t Drive Link      \t Broker    \t Documents Received Stage1    \t Documents Pending Stage1    \t Case Summary Stage1    \t Remarks Stage1    \t Claimant Name Stage2    \t RTA Name Stage2    \t RTA Email Stage2    \t RTA State stage2    \t Folio Number Stage2    \t Date of Receiving Stage2    \t Documents Enclosed in Courier Stage2    \t Case Type Stage2    \t Courier Inward Stage2    \t Courier Agency Stage2    \t Handed Over Stage2    \t Date of Dispatch Stage2    \t Courier Outward to RTA Stage2    \t POD Stage2    \t Status of POD Stage2    \t Date of delivered Stage2    \t Remarks Stage2    \t Date of Receiving Stage3    \t Documents Enclosed in Courier Stage3    \t Courier Inward Stage3    \t Courier Agency Stage3    \t Handed Over Stage3    \t Date of Dispatch Stage3    \t Courier Outward to RTA Stage3    \t Status of POD Stage3    \t Date of delivered Stage3    \t Remarks Stage3    \t Date of Receiving Stage4    \t Documents Enclosed in Courier Stage4    \t Courier Inward Stage4    \t Courier Agency Stage4    \t Date of Dispatch Stage4    \t Courier Outward Stage4    \t Remarks Stage4    \t Date of Receiving Stage5    \t Documents Enclosed in Courier Stage5    \t Courier Inward Stage5    \t Courier Agency Stage5    \t Date of Dispatch Stage5    \t Courier Outward to RTA Stage5    \t Courier POD Stage5    \t Status Of POD Stagee5    \t Date of delivered Stage5    \t srn no stage4    \t stage 1 pending    \t stage 2 pending    \t stage 3 pending    \t stage 4 pending    \t stage 5 pending    \t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{


    $cus="where  tkt_id='".$rowtrans['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";

                    $qry_name = "select * from support_tktdetails $cus ";

                      $rs_name = mysqli_query($conn, $qry_name);
              $row_name = mysqli_fetch_array($rs_name);


                 if ($row_name['sub_ticket']) {
    # code...
    if ($row_name['sub_ticket'] == ' A') {
          $tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
          // $tkt_id = $row_name['cust_id'];
    }else{

     $tkt_id = $row_name['sub_ticket'];
     // $tkt_id = $row_name['cust_id'];
    }
  }else{
     $tkt_id = $row_name['tkt_id'];
  }




 $qry_name111 = "select * from agreement_variable where sno = '".$row_name['script_id']."' ";

                      $rs_name1111 = mysqli_query($conn, $qry_name111);
              $script_data_get = mysqli_fetch_array($rs_name1111);


               
                     $cus1="where email='".$row_name['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";

               

                  $qry_name1 = "select * from customer $cus1 ";


  $rs_name1 = mysqli_query($conn, $qry_name1);
  $row_name1 = mysqli_fetch_array($rs_name1);


  $customer_name = $row_name1['name'];
  $email = $row_name1['email'];
  $contact = $row_name1['contact'];
  $assign_to= $row_name['assign_to'];
    $date = date('d-m-Y h:i:sa',strtotime($row_name['date']));
 



    $sql_ticket = "select * from stage_master_status where cust_id = '".$row_name['tkt_id']."' ";

    $data = mysqli_query($conn, $sql_ticket);
    $row_stage_get = mysqli_fetch_array($data);

    $get_status = $row_stage_get['stage2'];
    $get_status3 = $row_stage_get['stage3'];
    $get_status4 = $row_stage_get['stage4'];
    $get_status5 = $row_stage_get['stage5'];
    $get_status6 = $row_stage_get['stage6'];
    $get_status7 = $row_stage_get['stage7'];
    $get_status1 = $row_stage_get['stage1'];
    $srn_number = $row_stage_get['srn_number'];
    $srn_date = $row_stage_get['srn_date'];

    



    // $data_sho='';
    // $data_sho .=$tkt_id."\t";
    // $data_sho .=$row_name1['name']."\t";
    // $data_sho .=$row_name1['contact']."\t";
    // $data_sho .=$row_name1['email']."\t"; 
    // $data_sho .=$get_status1."\t"; 
    // $data_sho .=$get_status."\t"; 
    // $data_sho .=$get_status3."\t"; 
    // $data_sho .=$get_status4."\t"; 
    // $data_sho .=$srn_number."\t"; 
    // $data_sho .=$srn_date."\t"; 
    // $data_sho .=$get_status5."\t"; 
    // $data_sho .=$get_status6."\t"; 
    // $data_sho .=$get_status7."\t"; 


              //  $qrytrans = "select * from script_master where script_name = '".$script_data_get['name_of_script']."' ";

              // $rstrans11 = mysql_query($qrytrans, $db) or die (mysql_error($db));
              // $rowtrans11 = mysql_fetch_array($rstrans11);
   
    echo $i."\t".$row_name['tkt_id']."\t".$tkt_id."\t".$row_name1['name']."\t".$row_name1['contact']."\t".$row_name1['email']."\t".$get_status1."\t".$get_status."\t".$get_status3."\t".$get_status4."\t".$srn_number."\t".$srn_date."\t".$get_status5."\t".$get_status6."\t".$get_status7."\t".$date."\t".$assign_to."\t".$script_data_get['folio']."\t".$script_data_get['folio']."\t".$script_data_get['shares']."\t".$script_data_get['name_of_script']."\t".$script_data_get['no_of_shares']."\t".$script_data_get['price_of_shares']."\t".$script_data_get['value_of_shares']."\t".$script_data_get['percentage']."\t".$script_data_get['on_account']."\t".$script_data_get['1stShareholder']."\t".$script_data_get['JT2ndholder']."\t".$script_data_get['JT3ndholder']."\t".$script_data_get['CertificatesAvailable']."\t".$script_data_get['Case_of_original']."\t".$script_data_get['case_of_name_change']."\t".$script_data_get['Address_Change']."\t".$script_data_get['CorporateAction']."\t".$script_data_get['Case_History']."\t".$script_data_get['Case_History']."\t".$script_data_get['Drive_Link']."\t".$rowtrans11['broker_name']."\t".$rowtrans11['Documents_Received_Stage1']."\t".$rowtrans11['Documents_Pending_Stage1']."\t".$rowtrans11['Case_Summary_Stage1']."\t".$rowtrans11['Remarks_Stage1']."\t".$rowtrans11['Claimant_Name_Stage2']."\t".$rowtrans11['RTA_Name_Stage2']."\t".$rowtrans11['RTA_Email_Stage2']."\t".$rowtrans11['RTA_State_stage2']."\t".$rowtrans11['Folio_Number_Stage2']."\t".$rowtrans11['Date_of_Receiving_Stage2']."\t".$rowtrans11['Documents_Enclosed_in_Courier_Stage2']."\t".$rowtrans11['Case_Type_Stage2']."\t".$rowtrans11['Courier_Inward_Stage2']."\t".$rowtrans11['Courier_Agency_Stage2']."\t".$rowtrans11['Handed_Over_Stage2']."\t".$rowtrans11['Date_of_Dispatch_Stage2']."\t".$rowtrans11['Courier_Outward_to_RTA_Stage2']."\t".$rowtrans11['POD_Stage2']."\t".$rowtrans11['Status_of_POD_Stage2']."\t".$rowtrans11['Date_of_delivered_Stage2']."\t".$rowtrans11['Remarks_Stage2	']."\t".$rowtrans11['Date_of_Receiving_Stage3']."\t".$rowtrans11['Documents_Enclosed_in_Courier_Stage3']."\t".$rowtrans11['Courier_Inward_Stage3']."\t".$rowtrans11['Courier_Agency_Stage3']."\t".$rowtrans11['Handed_Over_Stage3']."\t".$rowtrans11['Date_of_Dispatch_Stage3']."\t".$rowtrans11['Courier_Outward_to_RTA_Stage3']."\t".$rowtrans11['Status_of_POD_Stage3']."\t".$rowtrans11['Date_of_delivered_Stage3']."\t".$rowtrans11['Remarks_Stage3']."\t".$rowtrans11['Date_of_Receiving_Stage4']."\t".$rowtrans11['Documents_Enclosed_in_Courier_Stage4']."\t".$rowtrans11['Courier_Inward_Stage4']."\t".$rowtrans11['Courier_Agency_Stage4']."\t".$rowtrans11['Date_of_Dispatch_Stage4']."\t".$rowtrans11['Courier_Outward_Stage4']."\t".$rowtrans11['Remarks_Stage4']."\t".$rowtrans11['Date_of_Receiving_Stage5']."\t".$rowtrans11['Documents_Enclosed_in_Courier_Stage5']."\t".$rowtrans11['Courier_Inward_Stage5']."\t".$rowtrans11['Courier_Agency_Stage5']."\t".$rowtrans11['Date_of_Dispatch_Stage5']."\t".$rowtrans11['Courier_Outward_to_RTA_Stage5']."\t".$rowtrans11['Courier_POD_Stage5']."\t".$rowtrans11['Status_Of_POD_Stagee5']."\t".$rowtrans11['Date_of_delivered_Stage5']."\t".$rowtrans11['srn_no_stage4']."\t".$rowtrans11['stage_1_pending']."\t".$rowtrans11['stage_2_pending']."\t".$rowtrans11['stage_3_pending']."\t".$rowtrans11['stage_4_pending']."\t".$rowtrans11['stage_5_pending']."\t"."\n";
$data_sho='';
$i++; 
     
}

?>



<?php
}
?>