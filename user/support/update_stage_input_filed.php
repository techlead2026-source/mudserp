
<?php
include_once('chklogin.php');

      $srn_value = $_POST['keyValue'];
      $srn_date = $_POST['srn_date'];
	   $srn_date_new = $_POST['srn_date_new'];
      $ticket_id = $_POST['ticket_id'];
      $drive_link = $_POST['drive_link'];
      $email_id = $_POST['email_id'];
      $date_of_reciving = $_POST['date_of_reciving'];
      $date_of_dispatch = $_POST['date_of_dispatch'];
      $documents_enclosed_courer = $_POST['documents_enclosed_courer'];
      $document_recived = $_POST['document_recived'];
      $rta_customer_pending_document = $_POST['rta_customer_pending_document'];
	  $rta_docs_received = $_POST['rta_docs_received'];
      $no_of_shares_as_per_rta = $_POST['no_of_shares_as_per_rta'];
	  $corresponding_address = mysql_real_escape_string($_POST['corresponding_address'],$db);
      $Summary = $_POST['Summary'];
      $Remarks = $_POST['Remarks'];
      $Pending = $_POST['Pending'];
      $Inward = $_POST['Inward'];
      $Agency = $_POST['Agency'];
      $Handed = $_POST['Handed'];
      $Outward = $_POST['Outward'];
      $POD = $_POST['POD'];
      $POD_statuss = $_POST['POD_statuss'];
      $delivered = $_POST['delivered'];
      $case_type = $_POST['case_type'];
      $follio_no = $_POST['follio_no'];
      $rta_name = $_POST['rta_name'];
      $rta_state = $_POST['rta_state'];
      $rta_email = $_POST['rta_email'];

      // stage 1
      $Case_Summary_Stage1 = $_POST['Case_Summary_Stage1'];
      $Documents_Received_Stage1 = $_POST['Documents_Received_Stage1'];
      $Remarks_Stage1 = $_POST['Remarks_Stage1'];
      $Documents_Pending_Stage1 = $_POST['Documents_Pending_Stage1'];
	  if(is_array($Documents_Pending_Stage1)){
    $Documents_Pending_Stage1 = implode(',', $Documents_Pending_Stage1);
}

      $stage_1_pending = $_POST['stage_1_pending'];
      $stage_2_pending = $_POST['stage_2_pending'];
	  
	  
	  if(is_array($stage_2_pending)){
    $stage_2_pending = implode(',', $stage_2_pending);
}


      $stage_3_pending = $_POST['stage_3_pending'];
	  
	   if(is_array($stage_3_pending)){
    $stage_3_pending = implode(',', $stage_3_pending);
}

      $stage_4_pending = $_POST['stage_4_pending'];
	  
	   if(is_array($stage_4_pending)){
    $stage_4_pending = implode(',', $stage_4_pending);
}

      $stage_5_pending = $_POST['stage_5_pending'];
	  
	   if(is_array($stage_5_pending)){
    $stage_5_pending = implode(',', $stage_5_pending);
}

      //stage 2

      $Claimant_Name_Stage2 = $_POST['Claimant_Name_Stage2'];
      $RTA_Name_Stage2 = $_POST['RTA_Name_Stage2'];
      $RTA_Email_Stage2 = $_POST['RTA_Email_Stage2'];
      $RTA_State_stage2 = $_POST['RTA_State_stage2'];
      $Folio_Number_Stage2 = $_POST['Folio_Number_Stage2'];
      $Documents_Enclosed_in_Courier_Stage2 = $_POST['Documents_Enclosed_in_Courier_Stage2'];
      $Case_Type_Stage2 = $_POST['Case_Type_Stage2'];
      $Courier_Inward_Stage2 = $_POST['Courier_Inward_Stage2'];
      $Courier_Agency_Stage2 = $_POST['Courier_Agency_Stage2'];
      $Handed_Over_Stage2 = $_POST['Handed_Over_Stage2'];
      $Date_of_Dispatch_Stage2 = $_POST['Date_of_Dispatch_Stage2'];
	    $Date_of_Dispatch_Stage2_new = $_POST['Date_of_Dispatch_Stage2_new'];
      $Courier_Outward_to_RTA_Stage2 = $_POST['Courier_Outward_to_RTA_Stage2'];
      $POD_Stage2 = $_POST['POD_Stage2'];
      $Status_of_POD_Stage2 = $_POST['Status_of_POD_Stage2'];
      $Date_of_delivered_Stage2 = $_POST['Date_of_delivered_Stage2'];
	  $Date_of_delivered_Stage2_new = $_POST['Date_of_delivered_Stage2_new'];
      $Remarks_Stage2 = $_POST['Remarks_Stage2'];
      $Date_of_Receiving_Stage2 = $_POST['Date_of_Receiving_Stage2'];


      //stage 3
      $Date_of_Receiving_Stage3 = $_POST['Date_of_Receiving_Stage3'];
      $Documents_Enclosed_in_Courier_Stage3 = $_POST['Documents_Enclosed_in_Courier_Stage3'];
      $Courier_Inward_Stage3 = $_POST['Courier_Inward_Stage3'];
      $Courier_Agency_Stage3 = $_POST['Courier_Agency_Stage3'];
      $Handed_Over_Stage3 = $_POST['Handed_Over_Stage3'];
      $Date_of_Dispatch_Stage3 = $_POST['Date_of_Dispatch_Stage3'];
	   $Date_of_Dispatch_Stage3_new = $_POST['Date_of_Dispatch_Stage3_new'];
      $Courier_Outward_to_RTA_Stage3 = $_POST['Courier_Outward_to_RTA_Stage3'];
	   $POD_Stage3 = $_POST['POD_Stage3'];
      $Status_of_POD_Stage3 = $_POST['Status_of_POD_Stage3'];
      $Date_of_delivered_Stage3 = $_POST['Date_of_delivered_Stage3'];
      $Remarks_Stage3 = $_POST['Remarks_Stage3'];
     

      //stage 4
      $Date_of_Receiving_Stage4 = $_POST['Date_of_Receiving_Stage4'];
      $Documents_Enclosed_in_Courier_Stage4 = $_POST['Documents_Enclosed_in_Courier_Stage4'];
      $Courier_Inward_Stage4 = $_POST['Courier_Inward_Stage4'];
      $Courier_Agency_Stage4 = $_POST['Courier_Agency_Stage4'];
      $Date_of_Dispatch_Stage4 = $_POST['Date_of_Dispatch_Stage4'];
	  $Date_of_Dispatch_Stage4_new = $_POST['Date_of_Dispatch_Stage4_new'];
      $Courier_Outward_Stage4 = $_POST['Courier_Outward_Stage4'];
      $Remarks_Stage4 = $_POST['Remarks_Stage4'];
      $srn_no_stage4 = $_POST['srn_no_stage4'];


      //stage 5

      $Date_of_Receiving_Stage5 = $_POST['Date_of_Receiving_Stage5'];
      $Documents_Enclosed_in_Courier_Stage5 = $_POST['Documents_Enclosed_in_Courier_Stage5'];
      $Courier_Inward_Stage5 = $_POST['Courier_Inward_Stage5'];
      $Courier_Agency_Stage5 = $_POST['Courier_Agency_Stage5'];
      $Date_of_Dispatch_Stage5 = $_POST['Date_of_Dispatch_Stage5'];
	  $age_of_claiment_stage5 = $_POST['age_of_claiment_stage5'];
	    $Date_of_Dispatch_Stage5_new = $_POST['Date_of_Dispatch_Stage5_new'];
      $Courier_Outward_to_RTA_Stage5 = $_POST['Courier_Outward_to_RTA_Stage5'];
      $Courier_POD_Stage5 = $_POST['Courier_POD_Stage5'];
      $Status_Of_POD_Stagee5 = $_POST['Status_Of_POD_Stagee5'];
      $Date_of_delivered_Stage5 = $_POST['Date_of_delivered_Stage5'];
        $Claiment_name_stage5 = $_POST['Claiment_name_stage5'];
      $rta_email_stage5 = $_POST['rta_email_stage5'];
      $rta_name_stage5 = $_POST['rta_name_stage5'];
      $follio_no_stage5 = $_POST['follio_no_stage5'];
      $Case_Type_Stage5 = $_POST['Case_Type_Stage5'];
	   $Date_of_delivered_Stage5_new = $_POST['Date_of_delivered_Stage5_new'];



      $email_send_status_out = $_POST['email_send_status_out'];
      $email_send_status_in = $_POST['email_send_status_in'];
      $Claimant_name = $_POST['Claimant_name'];
      $stage = "stage".$_POST['stage'];

        $qrycat="select * from stage_master_status where company_id='".$_SESSION['company_id']."' and cust_id = '".$ticket_id."'";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
        if ($row_cat) {
          if (!empty($srn_date)) {

             $qry_update="update stage_master_status set srn_date ='".$srn_date."' where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                     $exe_update=$conn->query($qry_update);

          }
		  if (!empty($srn_date_new)) {

             $qry_update="update stage_master_status set srn_date_new ='".$srn_date_new."' where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                     $exe_update=$conn->query($qry_update);

          }
          if (!empty($srn_value)) {
            $qry_update="update stage_master_status set srn_number='".$srn_value."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }

 if (!empty($stage_1_pending)) {
            $qry_update="update stage_master_status set stage_1_pending='".$stage_1_pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }

 if (1==1) {
            $qry_update="update stage_master_status set stage_2_pending='".$stage_2_pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }

if (1==1) {
            $qry_update="update stage_master_status set stage_3_pending='".$stage_3_pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }

if (1==1) {
            $qry_update="update stage_master_status set stage_4_pending='".$stage_4_pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }

if (1==1) {
            $qry_update="update stage_master_status set stage_5_pending='".$stage_5_pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }


          if (!empty($document_recived)) {
            $qry_update="update stage_master_status set document_recved='".$document_recived."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
		  
		  
          if (!empty($rta_customer_pending_document)) {
            $qry_update="update stage_master_status set rta_customer_pending_document='".$rta_customer_pending_document."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
		  
		  if (!empty($rta_docs_received)) {
          $qry_update1="update stage_master_status set rta_docs_received_stage2='".$rta_docs_received."'  where cust_id='".$ticket_id."' ";
          $exe_update1=$conn->query($qry_update1);
        }
		  
          if (!empty($no_of_shares_as_per_rta)) {
            $qry_update="update stage_master_status set no_of_shares_as_per_rta='".$no_of_shares_as_per_rta."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
		  
		  if (!empty($corresponding_address)) {
          $qry_update1="update stage_master_status set corresponding_address='".$corresponding_address."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Remarks)) {
            $qry_update="update stage_master_status set remarks='".$Remarks."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }


          if (!empty($Pending)) {
            $qry_update="update stage_master_status set document_pending='".$Pending."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }


          if (!empty($Summary)) {
            $qry_update="update stage_master_status set case_summary='".$Summary."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($Inward)) {
            $qry_update="update stage_master_status set Inward='".$Inward."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          } 
          if (!empty($Agency)) {
            $qry_update="update stage_master_status set Agency='".$Agency."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($Handed)) {
            $qry_update="update stage_master_status set Handed='".$Handed."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($Outward)) {
            $qry_update="update stage_master_status set Outward='".$Outward."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($POD)) {
            $qry_update="update stage_master_status set POD='".$POD."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          } if (!empty($POD_statuss)) {
            $qry_update="update stage_master_status set POD_statuss='".$POD_statuss."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($delivered)) {
            $qry_update="update stage_master_status set delivered='".$delivered."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          } if (!empty($case_type)) {
            $qry_update="update stage_master_status set case_type='".$case_type."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($follio_no)) {
            $qry_update="update stage_master_status set follio_no='".$follio_no."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($rta_state)) {
            $qry_update="update stage_master_status set rta_state='".$rta_state."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          if (!empty($rta_name)) {
            $qry_update="update stage_master_status set rta_name='".$rta_name."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }
          
  


        }else{
             $qry_update="Insert INTO stage_master_status set   ".$stage."='".$custom_data."' , cust_id='".$ticket_id."' , company_id='".$_SESSION['company_id']."'";

        $exe_update=$conn->query($qry_update);


        }

        if (!empty($drive_link)) {
          $qry_update1="update support_tktdetails set drive_link='".$drive_link."'  where tkt_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
           $qry_update1="update stage_master_status set drive_link='".$drive_link."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        } 
        if (!empty($email_id)) {
          $qry_update1="update stage_master_status set cust_email='".$email_id."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
 if (!empty($Claimant_name)) {
          $qry_update1="update stage_master_status set Claimant_name='".$Claimant_name."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }if (!empty($rta_email)) {
          $qry_update1="update stage_master_status set rta_email='".$rta_email."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
if (!empty($documents_enclosed_courer)) {
          $qry_update1="update stage_master_status set documents_enclosed_courer='".$documents_enclosed_courer."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
if (!empty($date_of_dispatch)) {
          $qry_update1="update stage_master_status set date_of_dispatch='".$date_of_dispatch."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
if (!empty($date_of_reciving)) {
          $qry_update1="update stage_master_status set date_of_reciving='".$date_of_reciving."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }if (!empty($email_send_status_out)) {
          $qry_update1="update stage_master_status set email_send_status_out='".$email_send_status_out."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
if (!empty($email_send_status_in)) {
          $qry_update1="update stage_master_status set email_send_status_in='".$email_send_status_in."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         
if(1==1){
          $qry_update1="update stage_master_status set Documents_Pending_Stage1='".$Documents_Pending_Stage1."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         
if (!empty($Remarks_Stage1)) {
          $qry_update1="update stage_master_status set Remarks_Stage1='".$Remarks_Stage1."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         
if (!empty($Documents_Received_Stage1)) {
          $qry_update1="update stage_master_status set Documents_Received_Stage1='".$Documents_Received_Stage1."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         
if (!empty($Case_Summary_Stage1)) {
          $qry_update1="update stage_master_status set Case_Summary_Stage1='".$Case_Summary_Stage1."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         

//Stage 2
     
         
if (!empty($Date_of_Receiving_Stage2)) {
          $qry_update1="update stage_master_status set Date_of_Receiving_Stage2='".$Date_of_Receiving_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Documents_Enclosed_in_Courier_Stage2)) {
          $qry_update1="update stage_master_status set Documents_Enclosed_in_Courier_Stage2='".$Documents_Enclosed_in_Courier_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Case_Type_Stage2)) {
          $qry_update1="update stage_master_status set Case_Type_Stage2='".$Case_Type_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Courier_Inward_Stage2)) {
          $qry_update1="update stage_master_status set Courier_Inward_Stage2='".$Courier_Inward_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Courier_Agency_Stage2)) {
          $qry_update1="update stage_master_status set Courier_Agency_Stage2='".$Courier_Agency_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Handed_Over_Stage2)) {
          $qry_update1="update stage_master_status set Handed_Over_Stage2='".$Handed_Over_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Date_of_Dispatch_Stage2)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage2='".$Date_of_Dispatch_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
		
		 if (!empty($Date_of_Dispatch_Stage2_new)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage2_new='".$Date_of_Dispatch_Stage2_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Courier_Outward_to_RTA_Stage2)) {
          $qry_update1="update stage_master_status set Courier_Outward_to_RTA_Stage2='".$Courier_Outward_to_RTA_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
  if (!empty($POD_Stage2)) {
          $qry_update1="update stage_master_status set POD_Stage2='".$POD_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
  if (!empty($Status_of_POD_Stage2)) {
          $qry_update1="update stage_master_status set Status_of_POD_Stage2='".$Status_of_POD_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
  if (!empty($Date_of_delivered_Stage2)) {
          $qry_update1="update stage_master_status set Date_of_delivered_Stage2='".$Date_of_delivered_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
		  
        }  
		
		  if (!empty($Date_of_delivered_Stage2_new)) {
        $qry_update1="update stage_master_status set Date_of_delivered_Stage_new2='".$Date_of_delivered_Stage2_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
		  
        } 
		
		if (!empty($RTA_Name_Stage2)) {
          $qry_update1="update stage_master_status set RTA_Name_Stage2='".$RTA_Name_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }  if (!empty($Claimant_Name_Stage2)) {
          $qry_update1="update stage_master_status set Claimant_Name_Stage2='".$Claimant_Name_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        } 

         if (!empty($RTA_Email_Stage2)) {
          $qry_update1="update stage_master_status set RTA_Email_Stage2='".$RTA_Email_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($RTA_State_stage2)) {
          $qry_update1="update stage_master_status set RTA_State_stage2='".$RTA_State_stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         if (!empty($Folio_Number_Stage2)) {
          $qry_update1="update stage_master_status set Folio_Number_Stage2='".$Folio_Number_Stage2."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         


        //stage 3



     
         if (!empty($Date_of_Receiving_Stage3)) {
          $qry_update1="update stage_master_status set Date_of_Receiving_Stage3='".$Date_of_Receiving_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Documents_Enclosed_in_Courier_Stage3)) {
          $qry_update1="update stage_master_status set Documents_Enclosed_in_Courier_Stage3='".$Documents_Enclosed_in_Courier_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Courier_Inward_Stage3)) {
          $qry_update1="update stage_master_status set Courier_Inward_Stage3='".$Courier_Inward_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Courier_Agency_Stage3)) {
          $qry_update1="update stage_master_status set Courier_Agency_Stage3='".$Courier_Agency_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Handed_Over_Stage3)) {
          $qry_update1="update stage_master_status set Handed_Over_Stage3='".$Handed_Over_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Date_of_Dispatch_Stage3)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage3='".$Date_of_Dispatch_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
		 if (!empty($Date_of_Dispatch_Stage3_new)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage3_new='".$Date_of_Dispatch_Stage3_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Courier_Outward_to_RTA_Stage3)) {
          $qry_update1="update stage_master_status set Courier_Outward_to_RTA_Stage3='".$Courier_Outward_to_RTA_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }


  if (!empty($POD_Stage3)) {
          $qry_update1="update stage_master_status set POD_Stage3='".$POD_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
		
		
            if (!empty($Status_of_POD_Stage3)) {
          $qry_update1="update stage_master_status set Status_of_POD_Stage3='".$Status_of_POD_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Date_of_delivered_Stage3)) {
          $qry_update1="update stage_master_status set Date_of_delivered_Stage3='".$Date_of_delivered_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

            if (!empty($Remarks_Stage3)) {
          $qry_update1="update stage_master_status set Remarks_Stage3='".$Remarks_Stage3."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          



        //stage 4



            if (!empty($srn_no_stage4)) {
          $qry_update1="update stage_master_status set srn_no_stage4='".$srn_no_stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }      if (!empty($Date_of_Receiving_Stage4)) {
          $qry_update1="update stage_master_status set Date_of_Receiving_Stage4='".$Date_of_Receiving_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Documents_Enclosed_in_Courier_Stage4)) {
          $qry_update1="update stage_master_status set Documents_Enclosed_in_Courier_Stage4='".$Documents_Enclosed_in_Courier_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Courier_Inward_Stage4)) {
          $qry_update1="update stage_master_status set Courier_Inward_Stage4='".$Courier_Inward_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Courier_Agency_Stage4)) {
          $qry_update1="update stage_master_status set Courier_Agency_Stage4='".$Courier_Agency_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Date_of_Dispatch_Stage4)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage4='".$Date_of_Dispatch_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
		
		if (!empty($Date_of_Dispatch_Stage4_new)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage4_new='".$Date_of_Dispatch_Stage4_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Courier_Outward_Stage4)) {
          $qry_update1="update stage_master_status set Courier_Outward_Stage4='".$Courier_Outward_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Remarks_Stage4)) {
          $qry_update1="update stage_master_status set Remarks_Stage4='".$Remarks_Stage4."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }





        // stage 5


if (!empty($Date_of_delivered_Stage5_new)) {
       $qry_update1="update stage_master_status set Date_of_delivered_Stage_new5='".$Date_of_delivered_Stage5_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }else{
			$qry_update1="update stage_master_status set Date_of_delivered_Stage_new5=NULL  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
		}
		
  
		
          if (!empty($rta_name_stage5)) {
          $qry_update1="update stage_master_status set rta_name_stage5='".$rta_name_stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Date_of_Receiving_Stage5)) {
          $qry_update1="update stage_master_status set Date_of_Receiving_Stage5='".$Date_of_Receiving_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($Claiment_name_stage5)) {
          $qry_update1="update stage_master_status set Claiment_name_stage5='".$Claiment_name_stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($rta_email_stage5)) {
          $qry_update1="update stage_master_status set rta_email_stage5='".$rta_email_stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

          if (!empty($follio_no_stage5)) {
          $qry_update1="update stage_master_status set follio_no_stage5='".$follio_no_stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }     if (!empty($Case_Type_Stage5)) {
          $qry_update1="update stage_master_status set Case_Type_Stage5='".$Case_Type_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }


           if (!empty($Documents_Enclosed_in_Courier_Stage5)) {
          $qry_update1="update stage_master_status set Documents_Enclosed_in_Courier_Stage5='".$Documents_Enclosed_in_Courier_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Courier_Inward_Stage5)) {
          $qry_update1="update stage_master_status set Courier_Inward_Stage5='".$Courier_Inward_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Courier_Agency_Stage5)) {
          $qry_update1="update stage_master_status set Courier_Agency_Stage5='".$Courier_Agency_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Date_of_Dispatch_Stage5)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage5='".$Date_of_Dispatch_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }
		
		 $qry_update1="update stage_master_status set age_of_claiment_stage5='".$age_of_claiment_stage5."'  where cust_id='".$ticket_id."' ";
          $exe_update1=$conn->query($qry_update1);
		  
		 if (!empty($Date_of_Dispatch_Stage5_new)) {
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage5_new='".$Date_of_Dispatch_Stage5_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $qry_update1="update stage_master_status set Date_of_Dispatch_Stage5_new='".$Date_of_Dispatch_Stage5_new."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Courier_Outward_to_RTA_Stage5)) {
          $qry_update1="update stage_master_status set Courier_Outward_to_RTA_Stage5='".$Courier_Outward_to_RTA_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Courier_POD_Stage5)) {
          $qry_update1="update stage_master_status set Courier_POD_Stage5='".$Courier_POD_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Status_Of_POD_Stagee5)) {
          $qry_update1="update stage_master_status set Status_Of_POD_Stagee5='".$Status_Of_POD_Stagee5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

           if (!empty($Date_of_delivered_Stage5)) {
          $qry_update1="update stage_master_status set Date_of_delivered_Stage5='".$Date_of_delivered_Stage5."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
          $exe_update1=$conn->query($qry_update1);
        }

         


     
                          echo json_encode(array('succes'=>$qry_update1,'uom'=>''));
          
 

	 ?>

