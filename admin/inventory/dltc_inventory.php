<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {



      //===== Remove Qty From Products ====
      $qryinvP = "select * from products_trans where sno='".$_GET['id']."'";
      $rsinvP = mysql_query($qryinvP) or die(mysql_error($db));
      while ($rowinvP = mysql_fetch_assoc($rsinvP)) {

        $qryinv = "select * from products where product='".$rowinvP['product']."' and category='".$rowinvP['category']."' and company='".$_SESSION['company']."'";
        $rsinv = mysql_query($qryinv) or die(mysql_error($db));

        while ($rowinv = mysql_fetch_assoc($rsinv)) {
          $quantity = $rowinv['quantity'] - $rowinvP['quantity'];
          $asset = $rowinvP['price'] * $quantity;
          $query = "update products set quantity='" . $quantity . "',price='" . $rowinvP['price'] . "', asset='" . $asset . "' where product='" . $rowinvP['product'] . "' and category='" . $rowinvP['category'] . "' and company='" . $_SESSION['company'] . "'";
          $rstran = mysql_query($query, $db) or die(mysql_error($db));
        }

      }
      //=== Remove Qty From Products ======


	   
        $qrytransv1="delete from products_trans where sno='".$_GET['id']."'";
        $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
        $qrytransv21="delete from stock_trans where products_trans_sno='".$_GET['id']."'";
        $rstransv21 = mysql_query($qrytransv21, $db) or die (mysql_error($db));
	  
    visited($_SERVER['REMOTE_ADDR'], 'Visited inventory/Manage Stock/inventory Deleted Successfully.', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'manage_opening_stock.php?p=1'</script>"; 


	 
	 ?>
<html lang="en">
  <head>
  
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
    
  </body>
</html>
<?php
}
	 ?>
