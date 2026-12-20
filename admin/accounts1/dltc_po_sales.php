<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
         $page_r = $_REQUEST['page_re'];
	  $qrytrans="select * from po_sales where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
	  //echo $rowtrans['sno'];
	  //echo $rowtrans['payment'];
	  //echo $rowtrans['date'];
	  $invstrans="delete from po_invoice where invoice_no='".$rowtrans['invoice']."' and invoice_to='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
      $invtrans = mysql_query($invstrans, $db) or die (mysql_error($db));
	  
	  
      
//** inventory calculation ends
	
        $qry_salespre="delete from po_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."' and company_id='".$_SESSION['company_id']."'";
	$rs_salespre=mysql_query($qry_salespre,$db) or die(mysql_error($db));
    
	  }
	 
	  $qrytransv="delete from po_sales where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  
	  	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = '$page_r'</script>"; 

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Delete PO Invoice'.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	 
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
