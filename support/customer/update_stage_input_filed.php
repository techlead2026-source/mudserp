
<?php
include_once('chklogin.php');

      $srn_value = $_POST['keyValue'];
      $srn_date = $_POST['srn_date'];
      $ticket_id = $_POST['ticket_id'];
      $drive_link = $_POST['drive_link'];
      $document_recived = $_POST['document_recived'];
      $Summary = $_POST['Summary'];
      $Remarks = $_POST['Remarks'];
      $Pending = $_POST['Pending'];
      $Inward = $_POST['Inward'];
      $Agency = $_POST['Agency'];
      $Handed = $_POST['Handed'];
      $Outward = $_POST['Outward'];
      $POD = $_POST['POD'];
      $delivered = $_POST['delivered'];
      $case_type = $_POST['case_type'];
      $follio_no = $_POST['follio_no'];
      $rta_name = $_POST['rta_name'];
      $rta_state = $_POST['rta_state'];
      $stage = "stage".$_POST['stage'];

        $qrycat="select * from stage_master_status where company_id='".$_SESSION['company_id']."' and cust_id = '".$ticket_id."'";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
        if ($row_cat) {
          if (!empty($srn_date)) {

             $qry_update="update stage_master_status set srn_date ='".$srn_date."' where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                     $exe_update=$conn->query($qry_update);

          }
          if (!empty($srn_value)) {
            $qry_update="update stage_master_status set srn_number='".$srn_value."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

          }


          if (!empty($document_recived)) {
            $qry_update="update stage_master_status set document_recved='".$document_recived."'  where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                    $exe_update=$conn->query($qry_update);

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
        }

         


     
                          echo json_encode(array('succes'=>$exe_update,'uom'=>''));
          
 

	 ?>

