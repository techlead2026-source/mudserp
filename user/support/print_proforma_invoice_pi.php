<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1){
        
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 
	  $qrytra="select * from proforma_invoice where sales_id='".$_REQUEST['nid']."' and invoice_to<>'CASH' and company='".$_SESSION['company']."'";
	  $qrytra="select * from proforma_invoice where sales_id='".$_REQUEST['nid']."'  and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
			$name = $rst['invoice_to'];
			
			$short_company_name = '';
			$sub_company_logo = '';
			$bank_details = '';
			$payment_qr_url = '';
			
		
			$sub_company_id = isset($rst['sub_company'])
				? (int)$rst['sub_company']
				: 0;
		
			if ($sub_company_id > 0) {

				$qry_short_company = "
					SELECT *
					FROM company_invoice_master
					WHERE id = '".$sub_company_id."'
					AND company_id = '".$_SESSION['company_id']."'
					LIMIT 1
				";

				$rs_short_company = mysqli_query($conn, $qry_short_company)
					or die(mysqli_error($conn));

				if ($row_short_company = mysqli_fetch_assoc($rs_short_company)) {
					
					$short_company_name = $row_short_company['company_name'];
					$reg_address = $row_short_company['registered_office'];
					$bank_details = $row_short_company['bank_details'];

					if (!empty($row_short_company['payment_qr'])) {
						$payment_qr_url = rtrim(SITE_URL_live, '/') .
							'/storage/sub_company_payment_qr/' .
							rawurlencode(basename($row_short_company['payment_qr']));
					}

					if (!empty($row_short_company['logo'])) {
						$sub_company_logo =
							'/storage/sub_company_logo/' .
							$row_short_company['logo'];
					}
				}
			}

			$display_company_name = !empty($short_company_name)
				? $short_company_name
				: $_SESSION['company'];
				  
				  $qrytra1="select * from customer where name='".$name."' and company='".$_SESSION['company']."'";
				  $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
				  $rst1 = mysql_fetch_array($rstr1);
				  
				  $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
				  $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
				  $rst2 = mysql_fetch_array($rstr2);
				  $l_stamp = $rst2['stamp']; 
					$display_company_logo = $rst2['logo'];
					if($sub_company_id == 0){
						$bank_details = $rst2['bank_details'];
					}

					// Selected sub-company ka logo available hai to replace
					if (!empty($sub_company_logo)) {
						$display_company_logo = $sub_company_logo;
					}	
					if (!empty($reg_address)) {
						$rst2['address'] = $reg_address;
					}
					
									 
			?>
<html>
<head>
<?php include_once('head.php'); ?> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<!--<script src="../js/toword.js" type="text/javascript"></script>-->
<!--<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />-->
<style type="text/css" media="screen">

body {
	margin-left: auto;
        margin-right: auto;
	height: 942px;
        width: auto;
	font-size:12px;
	padding-right:auto !important;
	margin-right:auto !important;
	}
	
.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 11px; font-weight: bold; text-decoration:none; }


</style>

</head>
<body style="margin-left:45px;" onload="findHeights()">
<div style="width:915px; margin:auto; border:1px solid #f5f5f5; padding: 10px;">
<div>
<table style="width:893px;">
<tr>
    <td colspan="2" style="width:296px; padding-left:8px; vertical-align: top;">
<!--<img src="../../admin/images/logo<?php echo $rst2['sno'] ?>.jpg" height="64px">-->
<img src="<?php echo $display_company_logo; ?>"
     style="max-height:64px; max-width:120px;">
</td> 
</tr>
</table>
</div>
    <hr style="margin:5px 0px;">


<div>
<h4 style="text-align:center; text-transform: uppercase"><U><b>Proforma INVOICE</b></U></h4>
</div>
<div>
 
<table style=" width:893px;     border: 1px solid #d2d2d2; border-bottom:0px;">
    <tr style="border-top: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;padding-left:8px;">
            <?php 
            if($rst2['add_loc']!='bottom')
            {
            ?>
            <b>M/S <?php echo htmlspecialchars($display_company_name); ?></b>
            <br>
            <?php echo $rst2['address']; ?>
            <br>
             
            <?php } ?>
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2; ">
            <table >
                <tr>
                    <td><strong>&nbsp;&nbsp; Proforma  Invoice No. : </strong> </td>
                    <td> <?php print_r($rst['invoice_no']); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Invoice Date : </strong></td>
                    <td><?php echo date("d/m/Y", strtotime($rst['s_date'])); ?></td>
                </tr>
               
                <tr>
                    <td><strong>&nbsp;&nbsp; Purchase Order : </strong></td>
                    <td><?php echo $rst['purchase_no']; ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Ordered By : </strong></td>
                    <td><?php echo display_usernamebyuserid($rst['order_by']); ?></td>
                </tr>
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #d2d2d2;border-bottom: 0px solid #d2d2d2;">
        <td colspan="2" style="width:250px;padding-left:8px;">
            <b>Invoice To</b>
            <p style="border: 0px; background: #fff;">
            M/S <?php echo $name; ?><br>
            <?php echo $rst1['address']; ?>
            <br>
            
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2;">
            <?php
            $pre_invoice_type =  $rst['invoice_type'];
            if($rst['invoice_type']=='Service')
            {
               
            }
            else{
               ?>
                <table style="width: 100%;" >
                <tr>
                    <td colspan="2"><strong>&nbsp;&nbsp; Shipped To : </strong> </td> 
                </tr>
                <tr>
                    <td colspan="2" style="    padding-left: 9px;">
                        <textarea style="width: 100%; height: 66px; border: 1px solid #f5f5f5;"> </textarea>
                    </td>                    
                </tr>
                 
            </table>
                <?php 
            }
            ?>
            
            
        </td>
    </tr>
 <tr style="border-bottom: 0px solid #615858;">
        <td colspan="4" style="border-top: 1px solid #d2d2d2;">&nbsp;</td>
    </tr>
</table>

</div>



<div style="margin-top:0px; min-height: 400px;">
<table border=1 style="border:1px solid #d2d2d2; width:893px; ">
<?php

$i=1;
//$qrytrans="select * from proforma_sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$_SESSION['company']."' order by p_date";
 $qrytrans="select * from proforma_sales where sno='".$_REQUEST['nid']."'    and company='".$_SESSION['company']."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
//    echo $rst['invoice_type'];
//    echo 'test'.$rowtrans['gst_type'].'test';
    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
//    $qrytrans1="select sum(inv_dis) as inv_dis from proforma_sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$_SESSION['company']."'";
    $qrytrans1="select sum(inv_dis) as inv_dis from proforma_sales where sno='".$_REQUEST['nid']."'  and company='".$_SESSION['company']."'";
    $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    ?>
    <tr id='ik00p'>
        <?php
        echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">S</th>';
        echo '<th  rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Particulars</th>';
        if($rst['invoice_type']=='Service')
        {
                $colspan1=4;
                $colspan2=3;
                $colspan3=4;
                $colspan4=5;
                $ab_col =2;
                echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Description</th>'; 
                echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Milestone Stage</th>'; 
                 echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =5;
             echo'<th rowspan="2" style="text-align:center; ">Description</th>';
             echo'<th rowspan="2" style="text-align:center; ">Milestone Stage</th>';
             echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
             echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Qty.</th>'
             . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">UOM</th>'
        . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Rate</th>'; 
        }
        echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;"> Amt.('.$currency.')</th>';
          if($rowtrans1['inv_dis']>0) {
              $ab_col =$ab_col+1;
          echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;"> Dis. Amt</th>'; }
       
        if($rowtrans['gst_type'] == 'IGST') { 
             $colspan1=5+$ab_col;
        $colspan2=7+$ab_col;
        $colspan3=5+$ab_col;
        $colspan4=8+$ab_col;
           echo '<th colspan="2" style="text-align:center; border:1px solid #d2d2d2;">IGST</th>'
        ; 
          
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $colspan1=5 +$ab_col;
        $colspan2=7 +$ab_col;
        $colspan3=5 +$ab_col;
        $colspan4=8 +$ab_col;
        
           echo '<th  colspan="2" style="text-align:center; border:1px solid #d2d2d2;">UTGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">UTGST Amt.</th>';  
        }
        else{
             $colspan1=7 +$ab_col;
        $colspan2=9 +$ab_col;
        $colspan3=7 +$ab_col;
        $colspan4=10 +$ab_col;
            echo '<th colspan="2" style="text-align:center; border:1px solid #d2d2d2;">CGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">CGST Amt.</th>';   
            echo '<th colspan="2" style="text-align:center; border:1px solid #d2d2d2;">SGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">SGST Amt.</th>';   
        }
        if($pre_invoice_type != 'Service')
        {
//          echo '<th style="text-align:center; border:1px solid #d2d2d2;">Total</th>';
//        . '<th style="text-align:center; border:1px solid #d2d2d2;">Price</th>';   
        }
       
        //. '<th style="text-align:center; border:1px solid #d2d2d2;">GST</th>';
//        } 
        echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;"> Total Amt.('.$currency.')</th>';
        ?>
    </tr>
    <tr>
        <?php 
        if($rowtrans['gst_type'] == 'IGST') { 
            echo '<th style="text-align:center; border:1px solid #d2d2d2;">Rate</th>'
             . '<th style="text-align:center; border:1px solid #d2d2d2;">Amt.</th>';
        } 
         elseif($rowtrans['gst_type'] == 'UTGST') { 
             echo '<th  style="text-align:center; border:1px solid #d2d2d2;">Rate</th>'
        . '<th style="text-align:center; border:1px solid #d2d2d2;"> Amt.</th>';  
         }
         else{
             echo '<th style="text-align:center; border:1px solid #d2d2d2;">Rate</th>'
        . '<th  style="text-align:center; border:1px solid #d2d2d2;"> Amt.</th>';   
            echo '<th style="text-align:center; border:1px solid #d2d2d2;">Rate</th>'
        . '<th  style="text-align:center; border:1px solid #d2d2d2;"> Amt.</th>';  
         }
        ?>
    </tr>
        <?php 
 $qry_pre="select * from proforma_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr id='ik00p$i'><td style='text-align:center; border:1px solid #d2d2d2;'>".$i."</td>"
            . "<td style='text-align:left; border:1px solid #d2d2d2;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".wordwrap($row_pre['description'],40,"<br>\n").".\n\nTicket ID:".$row_pre['ticket_id']."</td>" ;
	 echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['milestone_stage']."</td>"; 
           echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['hsn']."</td>"; 
	}
	else
	{ 
    echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".wordwrap($row_pre['description'],40,"<br>\n").".\n\nTicket ID:".$row_pre['ticket_id']."</td>" ;
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['milestone_stage']."</td>";
			 echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['hsn']."</td>";
        echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['unit']."</td><td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['uom']."</td>"
        . "<td style='text-align:center; border:1px solid #d2d2d2;'>".number_format($row_pre['rate'],2)."</td>"; 
        }
            $total=$row_pre['tax_amt']+$row_pre['amt'];
	
        echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['amt']."</td>";
         if($rowtrans1['inv_dis']>0) {
         echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['dis_amt']."</td>"; }
//        -------------------------
        if($rowtrans['gst_type'] == 'IGST') { 
              $txt_amount += $row_pre['igst_amt'];
              $txt_amount455= $row_pre['igst_amt'];
           echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['igst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['igst_amt']."</td>";  
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $txt_amount += $row_pre['utgst_amt'];
             $txt_amount455 = $row_pre['utgst_amt'];
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['utgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['utgst_amt']."</td>";  
        }
        else{
            $txt_amount += $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            $txt_amount455 = $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['cgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['cgst_amt']."</td>";  
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['sgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['sgst_amt']."</td>"; 
        }
//        -------------------------
         if($pre_invoice_type != 'Service')
         {
//             echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['unit']."</td>"
//        . "<td style='text-align:center; border:1px solid #d2d2d2;'>".number_format($row_pre['rate'],2)."</td>"; 
         }
       
//        . "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['tax_amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #d2d2d2;'>".number_format($total,2)."</td>"
            
//	}
         $ak_total = $row_pre['amt']+$txt_amount455-$row_pre['dis_amt'];
	echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".number_format($ak_total,2)."</td>"   
                . "</tr>";
	$i++;
	}

// $i++;   
} 
//echo $i;
?>
    <tr  id="kpoii" style="height: <?php echo (381)-(18*($i-1)); ?>px; ">
        <?php
        $all_td = $colspan1+1;
        for($ikk=0;$ikk<$all_td;$ikk++){
            echo "<td>&nbsp;</td>";
        }
        ?> 
    </tr>
 <tr><td colspan="<?php echo $colspan1; ?>" style="text-align:right;">
<?php if($rowtrans1['inv_dis']>0)
    { ?>Total Discount : <?php echo $rowtrans1['inv_dis']; } ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gross Total &nbsp;</b>
</td>
<td style="text-align:center;">
<b><?php print_r($rst['total']); ?></b>
</td>
</tr> 

 

</table>



</div>
    <div>
        <table border=1 style="  border:1px solid #d2d2d2; border-top: 0px;width:893px;">
           
<tr>
    <td colspan="<?php echo $colspan4; ?>">
        <b>Amount in Words :</b><i> <?php echo $rst['inwords']; ?></i>
    </td>
</tr>
<tr>
    <td colspan="<?php echo $colspan4; ?>">
        <b>Payment Mode :</b><i> <?php echo $rst['mode']; ?></i>
    </td>
</tr> 
<?php
//if($rst['invoice_type']=='Service')
//{
//echo "<tr style='height:25px; font-size:12px; font-weight:bold;'>"
//    . "<td colspan=$colspan3 style=' border:1px solid #d2d2d2; text-align:right; padding-right:10px;'>Gross Total</td>"
//        . "<td style=' border:1px solid #d2d2d2; text-align:center;'>".$rst['amt']."</td></tr>";  
//}
//else
//{
//echo "<tr style='height:25px; font-size:12px; font-weight:bold;'>"
//    . "<td colspan=$colspan3 style=' border:1px solid #d2d2d2; text-align:right; padding-right:10px;'>Gross Total</td><td style=' border:1px solid #d2d2d2; text-align:center;'>".$rst['amt']."</td>"
////    . "<td style=' border:1px solid #d2d2d2; text-align:center;'>".$rst['samt']."</td>"
////    . "<td style=' border:1px solid #d2d2d2; text-align:center;'>".number_format($rst['amt']+$rst['samt'],2)."</td>"
//    . "</tr>";   
//}

?>


<?php 
if($rst['invoice_type']=='Service')
{
?>
<!--<tr><td colspan="<?php echo $colspan1; ?>" style=" border:1px solid #d2d2d2; text-align:right;">
GST &nbsp;
</td>
<td style=" border:1px solid #d2d2d2; text-align:center;">
<?php print_r($rst['samt']); ?>
</td>
</tr>-->
<?php
}
?>
    <tr>
     <td colspan="<?php echo $colspan4; ?>">
         &nbsp;
     </td>
 </tr>
<tr>
    <td colspan="<?php echo $colspan4; ?>">
        <table style="width: 100%;"> 
            <td  style="border-right:1px solid #615858;vertical-align: top; " colspan="<?php echo $colspan1-4; ?>" rowspan="<?php echo $newrow; ?>"> 
				<?php if ($payment_qr_url !== '') { ?>
				<table style="width:100%; border:0;">
					<tr>
						<td style="vertical-align:top;">
				<?php } ?>
				<?php 
					if($bank_details) { 
				?>
						<pre<?php if ($payment_qr_url !== '') { ?> style="white-space:pre-wrap; overflow-wrap:anywhere;"<?php } ?>><?php  echo substr($bank_details,0,300);  ?></pre>
				<?php 
					} else { 
						echo "&nbsp;&nbsp;";
					}
				?>
				<?php if ($payment_qr_url !== '') { ?>
						</td>
						<td style="width:164px; padding:4px 8px; text-align:center; vertical-align:top;">
							<strong style="white-space:nowrap;">Payment QR</strong>
							<img src="<?php echo htmlspecialchars($payment_qr_url, ENT_QUOTES, 'UTF-8'); ?>"
							     alt="Payment QR" style="display:block; margin:4px auto 0; max-width:164px; max-height:220px; width:auto; height:auto;">
						</td>
					</tr>
				</table>
				<?php } ?>
			</td> 
			
            <td style="width:50%;">
                <table style="width: 100%;"> 
                     <tr style="border-bottom: 1px solid #d2d2d2;text-align: center;">
                        <td colspan="2"  style=" padding-left: 4px;"><b>Tax Summary &nbsp;</b></td> 
                    </tr>
                    <tr>
                        <td style=" padding-left: 4px;    border-bottom: 1px solid #d2d2d2;"><b>Total Taxable Amount &nbsp;</b></td>
                        <td style="    border-bottom: 1px solid #d2d2d2;"><?php echo sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); ?></td>
                    </tr>
                    <?php 
                    if($gst_typeee == 'IGST')
                    {
                          ?>
                    <tr style="border-bottom: 1px solid #d2d2d2;">
                        <td style=" padding-left: 4px;"><b>IGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount); ?></td>
                    </tr>
                 <?php
                    }
                    elseif($gst_typeee == 'UTGST')
                    {
                        ?>
                    <tr style="border-bottom: 1px solid #d2d2d2;">
                        <td style=" padding-left: 4px;"><b>UTGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount); ?></td>
                    </tr>
                 <?php  
                    }
                    else{
                      ?>
                    <tr style="border-bottom: 1px solid #d2d2d2;">
                        <td style=" padding-left: 4px;"><b>CGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #d2d2d2;">
                        <td style=" padding-left: 4px;"><b>SGST Amount:</b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
                    </tr>
                        <?php  
                    }
                    ?>
                    
                    <tr style="">
                        <td style=" padding-left: 4px;"><b>Total Amount After Tax:</b></td>
                        <td><?php print_r($rst['total']); ?></td>
                    </tr> 
                    
                </table>  
            </td>
        </table>
    </td>   
</tr>
    <tr>
        <td colspan="<?php echo $colspan4-4; ?>" style=" border-right: 1px;">
            <b>Terms and Conditions: <br></b>
<pre style=" font-family:verdana; font-size:9px;font-family: verdana;  background: #fff;  border: 1px solid #fff; border-right: 0px;">
<?php echo $rst['inv_note']; ?> </pre>
        </td>
        <td colspan="4" style="text-align:right; width:60px; height: 120px;   border-left: 1px soid #615858;padding-right: 18px;">
           <?php if($l_stamp) {?>
              <img src="../../admin/images/stamp<?php echo $rst2['sno'] ?>.jpg" width="165px"  alt="">
            <?php } echo "&nbsp;&nbsp;";?>
          
        </td>
    </tr> 
 

</table>
    </div>
    <div style="text-align:right;width:893px;"> &nbsp;</div>

    <p style="text-align:center; margin-bottom:0px; font-size:11px;">

<?php 
if($rst2['add_loc']=='bottom')
{
?>
M/S <?php echo $_SESSION['company']; ?><br />
<?php print_r($rst2['address']); ?><br />
<?php } ?>


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?><br>
This is Computer Generated Proforma Invoice.
</p>
<script>     
    function findHeights() {
       var ttt = <?php echo $i-1; ?>;
       var ax=381;
       var ax=381;
       var ioo =0;
        for (io = 1; io <= ttt; io++) { 
            
            var tbl =   document.getElementById('ik00p'+io).offsetHeight;
            ioo = ioo+tbl;
        }
      
//            var tbl = document.getElementById('ik00p').row;
//            alert(ioo);
            h_tr = ax-ioo;
            document.getElementById("kpoii").style.height=h_tr+"px";
//             381
//            alert(tbl[0].offsetHeight); // row 1
}
</script>
<?php
$str = $rst['invoice_no'];//'YmFzZTY0IGVuY29kZWQgc3RyaW5n';
$invoice_no = base64_encode($str);
$company = base64_encode($_SESSION['company']);

?>
			<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width print_act" style="font-size:11px;">
              <tr>
                <td class="style2" style="width:38%"><a href="pro_invoice_email.php?nid=<?php echo $_REQUEST['nid']."&company=".$company;  ?>">Send Email</a></td>
                 <td class="style2" style="width:38%"><a href="pro_inv_print.php?nid=<?php echo $_REQUEST['nid']."&company=".$company;  ?>">Print</a></td>
                <!--<td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print</a></div></td>-->
                <td class="style2"><a href="pro_invoice_pdf.php?nid=<?php echo $_REQUEST['nid']."&company=".$company;  ?>" download="Invoice">Save as PDF</a></td>
				
                </tr>
            </table>
			<!--
			<div><p style="margin-left:250px; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
			</div>
</body>
</html>
<script>
function btn_show()
{
    $('.print_act').hide();
    $('div.wrapper').removeClass('slide-nav-toggle');
    window.print();
    $('.print_act').show();
    $('div.wrapper').addClass('slide-nav-toggle'); 
}

</script>
<style>
   pre {
    display: block !important;
    padding: 9.5px !important;
    margin: 0 0 10px !important;
    font-size: 13px !important;
    line-height: 1.42857143;
    background: #fff;
    border: 1px solid #fff;
}
</style>
<?php
}
	 ?>
