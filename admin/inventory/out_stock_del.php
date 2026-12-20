<!DOCTYPE html>
<?php



include_once('chklogin.php');
     if ($val==1){

      // Fetch Data for Edit---
      $qryStock="select * from stock_trans where sno = '".$_GET['id']."' AND company_id='".$_SESSION['company_id']."'";
      $qryStock = mysql_query($qryStock) or die (mysql_error($db));
      while($rowStock = mysql_fetch_assoc($qryStock)){
        $customer_idE = $rowStock['customer_id'];
        $remarksE = $rowStock['remarks'];
        $remarks_oE = $rowStock['remarks_o'];
        $priceE = $rowStock['price'];
        $cate_nameE = $rowStock['cate_name'];
        $product_idE = $rowStock['product_id'];
        $product_nameE = $rowStock['product_name'];
        $product_crE = $rowStock['product_cr'];
        $product_drE = $rowStock['product_dr'];
        $add_dateE = $rowStock['add_date'];
        $warehouseE = $rowStock['warehouse'];
        $vehcle_noE = $rowStock['vehcle_no'];
        $dateE = $rowStock['date'];
      }

      $qryinv="select * from products where product='".$product_nameE."' and category='".$cate_nameE."' and company='".$_SESSION['company']."'";
      $rsinv = mysql_query($qryinv) or die (mysql_error($db));
      while($rowinv = mysql_fetch_assoc($rsinv))
      {
        $quantity = $rowinv['quantity'] - $priceE;
        $asset = $product_drE * $quantity;
        $query="update products set quantity='".$quantity."',asset='".$asset."' where product='".$product_nameE."' and category='".$cate_nameE."' and company='".$_SESSION['company']."'";
        //$rstran = mysql_query($query, $db) or die (mysql_error($db));     
        
         
        //===========================RemoveCode==================                   
      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($product_nameE)."' and category='".mysql_real_escape_string($cate_nameE)."' and balance>0 and company='".$_SESSION['company']."'";
      $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
      $unit = $priceE;
    $num_rows = mysql_num_rows($rsinv_trns);
      if($num_rows>0)
      {
      while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
        if($unit>$rowinv_trns['balance'])
        {
        $unit = $unit-$rowinv_trns['balance'];
        $query="update products_trans set balance=0 where sno='".$rowinv_trns['sno']."'";

        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        }
        elseif($unit<=$rowinv_trns['balance'])
        {
        $balance = $rowinv_trns['balance'] - $unit;
        $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        $unit = 0;
        }
      } 
      }
      else{
        $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($product_nameE)."' and category='".mysql_real_escape_string($cate_nameE)."' and company='".$_SESSION['company']."'";
        $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
        while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
            $unit = "-".$unit;
            $unit = $rowinv_trns['balance']+$unit;
            
        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
      }
      }
     //===========================RemoveCode========================                     
      $qrytransv1="delete from stock_trans where sno='".$_GET['id']."'";
      $rstrans3 = mysql_query($qrytransv1, $db) or die (mysql_error($db));

    
                               
      } 
      visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Out Stock Deleted', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
      print'<script>alert ("Product Out Stock Deleted successfully");window.location="manage_out_stock.php?p=1";</script>';




     
        
        


   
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
