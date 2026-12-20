<?php 
include_once('chklogin.php');
  $credit_no= $_GET['credit_no'];
  $company=$_SESSION['company'];
 $data = array();

$qry_currency = "select currency from company_info where company_name='".$company."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 

?>

<?php
$i=1;

   $qrytrans="select * from credit_not where sno='".$credit_no."' and company='".$company."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
     $gst_typeee = $rowtrans['gst_type'];
     
  $qry_pre="select * from credit_not_pre1 where credit_not_id='".$rowtrans['sno']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
	    $data[] = array(
            'service' => $row_pre['service'],
            'description' => $row_pre['description'],
			'ticket_id' => $row_pre['ticket_id'],
			'hsn' => $row_pre['hsn'],
			'amt' => $row_pre['amt'],
			'igst' => $row_pre['igst'],
			'igst_amt' => $row_pre['igst_amt'],
			'utgst' => $row_pre['utgst'],
			'utgst_amt' => $row_pre['utgst_amt'],
			'cgst' => $row_pre['cgst'],
			'cgst_amt' => $row_pre['cgst_amt'],
			'sgst' => $row_pre['sgst'],
			'sgst_amt' => $row_pre['sgst_amt'],
			'total_amount' => (($row_pre['amt']+$row_pre['igst_amt']+$row_pre['utgst_amt']+$row_pre['cgst_amt']+$row_pre['sgst_amt'])-$row_pre['dis_amt'])
			
        );
		
   
	
	}
}

echo json_encode($data);
?>

      

  

            





 
  
 


      
    
    

 

 

