<?php 
include_once('chklogin.php');

      $sno = $_POST['sno'];
      $status = $_POST['status'];
     
    
        $query = "update  research_contact_details SET 
        found_or_not = '".$status."' 
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
    


        echo $query;
     
?>