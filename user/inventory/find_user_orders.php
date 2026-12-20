<?php
  include_once('chklogin.php');
  if ($val == 1) { 
    $order_id_sel="";
    $order_id_sel.='<option value="">Select Order ID</option>';
    $qrycat="select order_id from track_order where distributor = '".$_POST['user_id']."' AND company='".$_SESSION['company']."' AND status = 'Approved'";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
      while($rowcat = mysql_fetch_assoc($rscat))
    {
      $order_id_sel.='<option value="'.$rowcat['order_id'].'">'.$rowcat['order_id'].'</option>';
    }



?>
 
  
          <?php echo $order_id_sel;?>
        


<?php } ?>


