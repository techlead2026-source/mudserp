<?php 
include_once('chklogin.php');

      $sno = $_POST['sno'];
      // $cart = $_REQUEST['cart'];
     
     if ($_POST['f']) {
       # code...
            if (!empty($sno)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        add_to_cart = '' 
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
     }else{

      if (!empty($sno)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        add_to_cart = 'Yes' ,
        cart_updated_by = '".$_SESSION['user_id']."' 
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }


        }


        echo $query;
     
?>