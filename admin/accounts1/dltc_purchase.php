<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	$qry_pur="select * from purchase where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
	$rs_pur = mysql_query($qry_pur, $db) or die (mysql_error($db));
	$row_pur = mysql_fetch_assoc($rs_pur);
	
	$qrytrans="select * from purchase_trans where purchase_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
	  //echo $rowtrans['sno'];
	  //echo $rowtrans['payment'];
	  //echo $rowtrans['date'];
	$banktrans="delete from bank_trans where c_id='".$_GET['id']."' and trans_id='".$rowtrans['sno']."' and credit='0.00' and company='".$_SESSION['company']."'";
        $bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
	  }
	  
	$salestransv="delete from purchase_trans where purchase_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
        $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

	$qry_purchasepre="delete from purchase_pre where session_id='".$row_pur['session_id']."' and maxid='".$row_pur['maxid']."' and vendor='".$row_pur['vendor']."' and company_id='".$_SESSION['company_id']."'";
	$rs_purchasepre=mysql_query($qry_purchasepre,$db) or die(mysql_error($db));
        
        $qrytransv="delete from purchase where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  
	$protransv="delete from profit_loss where purchase_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
        $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
        
        //inventory calculation starts
        $qryinv_trns1="select * from products_trans where purchase_id='".$_GET['id']."'";
	$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
	while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
	{
            $query="update products set quantity=quantity-".$rowinv_trns1['quantity']." where product='".$rowinv_trns1['product']."' and category='".$rowinv_trns1['category']."' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($query, $db) or die (mysql_error($db));   
             //                        -----------Insert into Stock Trans Table---------------------
                         $query3="INSERT INTO `stock_trans` (`sno`,`remarks`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
                                . "VALUES (NULL,'Delete Purchase','".$rowinv_trns1['price']."','".$rowinv_trns1['category']."', '".$rowinv_trns1['product_id']."', '".$rowinv_trns1['product']."','', '".$rowinv_trns1['quantity']."',  '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
//                        --------------------------------
                            
        }
        
        $protransv="delete from products_trans where purchase_id='".$_GET['id']."'";
        $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
        
        
        //inventory calculation ends
        
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Purchase Entry Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	print'<script>alert ("Purchase Entry Deleted Successfully");</script>'; 

        echo "<script language=javascript>window.location = 'purchase.php?p=1'</script>"; 
	
	 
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

