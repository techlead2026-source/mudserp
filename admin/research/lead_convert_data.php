<?php 
include_once('chklogin.php');
    
  
  


   if (!empty($ief_type)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        ief_type = '".$ief_type."'  where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
      print_r($query);
?>