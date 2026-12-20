<?php 
include_once('chklogin.php');
  $invoice_no= $_GET['invoice_no'];
  $company=$_SESSION['company'];
 $data = array();

$qry_currency = "select currency from company_info where company_name='".$company."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 
	 $qrytra="select * from invoice where invoice_no='".$invoice_no."'  and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  $shipped_to = $rst['shipped_to'];
	  
	  $qrytra1="select * from customer where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
    // print_r($qrytra2);
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	$l_url = str_replace("../", "", $rst2['logo']); 
	$l_stamp = $rst2['stamp']; 
?>

<?php
$i=1;

   $qrytrans="select * from sales where invoice='".$rst['invoice_no']."'   and company='".$company."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
     $gst_typeee = $rowtrans['gst_type'];
    $qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$company."'";
    $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
  
   
       
  $qry_pre="select * from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."' order by sno ASC";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
	    $data[] = array(
            'service' => $row_pre['service'],
            'description' => $row_pre['description'],
			'ticket_id' => $row_pre['ticket_id'],
			'milestone_stage' => $row_pre['milestone_stage'],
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

      

  

            





 
  
 


      
    
    

 

 

