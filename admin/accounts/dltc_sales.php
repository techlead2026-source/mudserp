<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
		 	ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
		
	  $qrytrans="select * from sales_trans where sales_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
	  //echo $rowtrans['sno'];
	  //echo $rowtrans['payment'];
	  //echo $rowtrans['date'];
	  $banktrans="delete from bank_trans where c_id='".$_GET['id']."' and trans_id='".$rowtrans['sno']."' and debit='0.00' and company='".$_SESSION['company']."'";
      $bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
	  
	  
	  }
	  
	  $qrytrans="select * from sales where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
		 
	  //echo $rowtrans['sno'];
	  //echo $rowtrans['payment'];
	  //echo $rowtrans['date'];
	  $invstrans="delete from invoice where invoice_no='".$rowtrans['invoice']."' and invoice_to='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company='".$_SESSION['company']."'";
      $invtrans = mysql_query($invstrans, $db) or die (mysql_error($db));
	   
	  $saltrans="update sales set invoice='' where invoice='".$rowtrans['invoice']."' and customer='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company='".$_SESSION['company']."'";
      $satrans = mysql_query($saltrans, $db) or die (mysql_error($db));
	 
	  
      
      /*
      $qryinv="select * from products where product='".mysql_real_escape_string($rowtrans['service'])."' and company='".$_SESSION['company']."'";
		$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				
				
				$quantity = $rowinv['quantity'] + $rowtrans['unit'];
				$asset = $rowinv['price'] * $quantity;
				$query="update products set quantity='".$quantity."', asset='".$asset."' where sno='".$rowinv['sno']."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));		  
			}
	  
	  if($rowtrans['s_type']=='Product')
	  {
	  $qryinv_trns1="select * from products_trans where product='".mysql_real_escape_string($rowtrans['service'])."' and category='".mysql_real_escape_string($rowtrans['category'])."' and quantity>balance and company='".$_SESSION['company']."' order by sno desc";
			$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
			$unit1 = $rowtrans['unit'];
			while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
			{
				
				if($unit1>($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$unit1 = $unit1-($rowinv_trns1['quantity']-$rowinv_trns1['balance']);
				$query="update products_trans set balance='".$rowinv_trns1['quantity']."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				}
				elseif($unit1<=($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$balance = $rowinv_trns1['balance'] + $unit1;
				$query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				$unit1 = 0;
				}
			}
	  }
	*/ 
      
      
      //inventory calculation if Product
		
	 $qry_details="select * from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company_id='".$_SESSION['company_id']."'";
		$rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
		
		
		while($row_details=mysql_fetch_array($rs_details))
		{
			
			
		 if ($row_details['s_type']=='Product')
         {
			
			$qryinv="select * from products where product='".$row_details['service']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] + $row_details['unit'];
				$asset = $rowinv['price'] * $quantity;
				$query="update products set quantity='".$quantity."', asset='".$asset."' where product='".$rowinv['product']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));		  
			} 
			
			$qryinv_trns1="select * from products_trans where product='".$row_details['service']."' and category='".$row_details['category']."' and quantity>balance and company='".$_SESSION['company']."'";
			$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
			$unit1 = $row_details['unit'];
			while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
			{
                            
                                 $query3="INSERT INTO `stock_trans` (`sno`,`remarks`,`cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES "
                                        . "(NULL,'Delete Sales Invoice','".$row_details['category']."', '', '".$row_details['service']."', '', '".-$unit1."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
                                $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

				if($unit1>($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$unit1 = $unit1-($rowinv_trns1['quantity']-$rowinv_trns1['balance']);
				$query="update products_trans set balance='".$rowinv_trns1['quantity']."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				}
				elseif($unit1<=($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$balance = $rowinv_trns1['balance'] + $unit1;
				$query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				$unit1 = 0;
				}
			} 
		 
		 }
		}
      
//** inventory calculation ends
	
        $qry_salespre="delete from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company_id='".$_SESSION['company_id']."'";
	$rs_salespre=mysql_query($qry_salespre,$db) or die(mysql_error($db));
        $qry_salespre="delete from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company_id='".$_SESSION['company_id']."'";
	$rs_salespre=mysql_query($qry_salespre,$db) or die(mysql_error($db));
                
	  }
	  
	  $protransv="delete from profit_loss where sales_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
	  
	  $salestransv="delete from sales_trans where sales_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

	  $qrytransv="delete from sales where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));

	  // Delete From Ladger
	  $qrytransv1="delete from tbl_ledger where ref_ids='".$_GET['id']."' AND ref_type = 'Sales' and company='".$_SESSION['company']."'";
      $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
	  
	  	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'sales.php?p=1'</script>"; 

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Delete Invoice'.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	 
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
