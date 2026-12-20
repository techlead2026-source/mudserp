<?php
  include_once('chklogin.php');
  if ($val == 1) { 


    if(isset($_POST['ord_type']) == 'out'){


      // Find Qty in Open Stock 
      $qrycat="select SUM(product_cr) as qty_cr, SUM(product_dr) as qty_dr, SUM(lock_stock) as qty_lock from stock_trans where product_name = '".$_POST['product']."' AND company='".$_SESSION['company']."' GROUP by product_name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      while($rowcat = mysql_fetch_assoc($rscat)){
        if($rowcat['qty_lock']>=$rowcat['qty_dr']){
          echo $total = round($rowcat['qty_cr']-($rowcat['qty_lock']),3);
        }
        else{
        echo $total = round($rowcat['qty_cr']-($rowcat['qty_dr']),3);
      }
      }

      // Find Qty in order Stock

      // Find Qty in Lock Stock


      

    }
    



?>
 
  
        
        


<?php } ?>


