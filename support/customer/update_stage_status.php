
<?php
include_once('chklogin.php');

    if (isset($_POST['data'])) {
      $custom_data = $_POST['data'];
      $ticket_id = $_POST['ticket_id'];
      $stage = "stage".$_POST['stage'];


$comment = $_POST['data'];

$qrycat="select * from stage_status_log where created_by='".$_SESSION['user_id']."' and ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);

      
         $date = date("Y-m-d h:i:sa");
        $qry_update="Insert INTO stage_status_log set stage_number = '".$_POST['stage']."',last_status='".$row_cat['cruent_status']."', cruent_status ='".$comment."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' , created_by='".$_SESSION['user_id']."'";
        $exe_update=$conn->query($qry_update);
       echo json_encode(array('succes'=>$qry_update,'uom'=>''));
   // header('Location: stage_status_log.php?id='.$ticket_id);





         $qrycat="select * from stage_master_status where company_id='".$_SESSION['company_id']."' and cust_id = '".$ticket_id."'";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
        if ($row_cat) {
   $qry_update="update stage_master_status set ".$stage."='".$custom_data."' where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";

        $exe_update=$conn->query($qry_update);

        }else{
             $qry_update="Insert INTO stage_master_status set   ".$stage."='".$custom_data."' , cust_id='".$ticket_id."' , company_id='".$_SESSION['company_id']."'";

        $exe_update=$conn->query($qry_update);


        }
                          echo json_encode(array('succes'=>$exe_update,'uom'=>''));
          
 
}
	 ?>

