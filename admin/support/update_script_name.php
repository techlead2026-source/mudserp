
<?php
include_once('chklogin.php');

      $srn_value = $_POST['keyValue'];
      $name_of_script = $_POST['name_of_script'];
      $no_of_shares = $_POST['no_of_shares'];
      $broker_name = $_POST['broker_name'];
      $ticket_id = $_POST['ticket_id'];

        if (!empty($name_of_script)) {
  $qry_update="update support_tktdetails set name_of_script ='".$name_of_script."' where tkt_id ='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                     $exe_update=$conn->query($qry_update);

                             }
            if (!empty($no_of_shares)) {

   $qry_update="update support_tktdetails set no_of_shares ='".$no_of_shares."' where tkt_id ='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                       $exe_update=$conn->query($qry_update);
  }


                             if (!empty($broker_name)) {

 $qry_update="update support_tktdetails set broker_name ='".$broker_name."' where tkt_id ='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";
                     $exe_update=$conn->query($qry_update);
}

         


     
                          echo json_encode(array('succes'=>$exe_update,'uom'=>''));
          
 

	 ?>

