<!DOCTYPE html>
<?php 
 $web_url="//".$_SERVER['HTTP_HOST'];
   $invoice_no=$_REQUEST['id'];
  $company=$_REQUEST['company'];
  // $company=$_SESSION['company'];
 // $invoice_no = base64_decode($invoice_no, TRUE);
 //$company = base64_decode($company, TRUE);
 $qry_currency = "select currency from company_info where company_name='".$company."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error());
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 

	 
	   
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	$l_url = str_replace("../", "", $rst2['logo']); 
	$l_stamp = $rst2['stamp']; 


      $qrytra3="select * from credit_not_pre1 where credit_not_id='".$_GET['id']."' ";
      $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
      $rst3 = mysql_fetch_array($rstr3);

      // print_r($rst2);

       // $qrytra="select * from invoice where invoice_no='".$rst3['invoice_id']."'  and company='".$company."'";
       $qrytra="select * from credit_not where sno='".$_GET['id']."'  ";
      $rstr = mysql_query($qrytra) or die (mysql_error());
      $rst = mysql_fetch_array($rstr);

      // print_r($rst);

      
    // $name = $rst['invoice_to'];
	 $name = $rst['customer'];
    $shipped_to = $rst['shipped_to'];
    $reporting_manager = $rst['reporting_manager'];
    $billing_address = $rst['billing_address'];
     $dis_state_code = $rst['dis_state_code'];
      $dis_gst_in = $rst['dis_gst_in'];
     


	
	
	
   $qrytrans11="select * from sales where sno='".$rst3['invoice_id']."'    order by p_date";
		  $rstrans11 = mysql_query($qrytrans11) or die (mysql_error());
		  $rowtrans11 = mysql_fetch_array($rstrans11);
		 // print_r($rowtrans11);		  
		  $order_ids11=$rowtrans11['order_ids'];
		  $order_ids=explode(',',$order_ids11);
		  $order_ids=$order_ids[0]; 
	  $sql1="SELECT * FROM generate_order WHERE id='$order_ids'";
	  $result1 = mysql_query($sql1) or die (mysql_error($db));
      $row1 = mysql_fetch_array($result1);
	  $warehouseid=$row1['warehouse'];
	  $distributor = $row1['distributor'];
	  if(substr($distributor,0,2) == '2-'){
			$qrytra1="select * from customer where sno='".substr($distributor,2)."' and company_id='".$_SESSION['company_id']."'";
			$rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
			$rst1 = mysql_fetch_array($rstr1);
			 // print_r($rst1);
			 $cust_gst = $rst1['gst'];
	  }else{
		  $qrytra1="select * from distributors where id='".substr($distributor,2)."' and company_id='".$_SESSION['company_id']."'";
			$rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
			$rst1 = mysql_fetch_array($rstr1);
			 $cust_gst = $rst1['s_tax'];
			 
			 $tin = $rst1['tin'];
		  
	  }
	  
	  
	  $sql2="SELECT * FROM warehouse_location WHERE id='$warehouseid'";
	  $result2 = mysql_query($sql2) or die (mysql_error($db));
      $row2 = mysqli_fetch_array($result2);
	 // print_r($row2);
	  $wrhgstno=$row2['gstno'];
	  $state_code=$row2['state_code'];
	  $b_address=$row2['b_address'];
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
    // print_r($qrytra2);
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	  
	   $qrytra1="select * from customer where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  
?>
<?php $lo_url= $web_url."/admin/".$l_url; ?>
<html>
<head>
     <?php $page_url = "//".$_SERVER['HTTP_HOST']."/admin"; ?>
   <style>
		@media only screen and (max-width:1024px){
		.close-buttonnn{
			display:inline-block;
			float: right;
			margin-top: 10px;
			font-weight: 600;
			font-size: 30px;
			text-decoration: none;
			background:red;
			color:white;
			padding:25px;
			
		}  
	}
   </style>
</head>
<body style="margin-left:45px;">
		 

<div style="width:915px; margin:auto; border:0px solid #f5f5f5; padding: 10px;">
<div>
<table style="width:893px;">
<tr>
    <td colspan="2" style="border-bottom: 0px solid #615858;width:296px; padding-left:8px; vertical-align: top;">
<img src="<?php echo $lo_url; ?>" style="max-height:64px; max-width:120px; ">
</td> 
</tr>
</table>
</div>
    <!--<hr style="margin:1px 0px;border-top: 1px solid #615858;">-->


<div>
<h4 style="text-align:center;"><U><b>TAX INVOICE</b></U></h4>
</div>
<table style=" width:893px;  border: 1px solid #615858;">
    <tr style="border-top: 1px solid #615858;">
        <td colspan="2" style="border-top: 0px solid #615858;width:440px;">
            <?php 
            if($rst2['add_loc']!='bottom')
            {
            ?>
            <b>M/S <?php echo $company; ?></b>
            <br>
            <?php echo $rst2['address']; ?>
            <br>
            <br>
			<?php
			
		
	?> 
		
            <b>GSTIN:</b>
          
            <?php echo $rst2['tax_no']; ?>
			
			<br>
            <span><b>State Code:</b>
             <?php echo $rst2['tin_no']; ?></span> 
            <?php } ?>
        </td>
        <td  colspan="2" style="width:440px; border-top: 0px solid #615858; border-left: 1px solid #615858;">

            <table >
                <tr>
                    <td><strong>&nbsp;&nbsp; CN  No : </strong> </td>
                    <td> <?php print_r($rst['credit_not_no']); ?></td>
                </tr> 
                 <tr>
                    <td><strong>&nbsp;&nbsp; CN Date  : </strong> </td>
                    <td> <?php print_r($rst['p_date']); ?></td>
                </tr> 
                 <tr>
                    <td><strong>&nbsp;&nbsp; Invoice No : </strong> </td>
                    <td> <?php print_r($rst['invoice']); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Invoice Date : </strong></td>
                    <td><?php echo date("d/m/Y", strtotime($rst['invoice_date'])); ?></td>
                </tr>
               <!--  <tr>
                    <td><strong>&nbsp;&nbsp; Due Date : </strong></td>
                    <td><?php echo date("d/m/Y", strtotime($rst['due_date'])); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Purchase Order : </strong></td>
                    <td><?php echo $rst['purchase_no']; ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Ordered By : </strong></td>
                    <td><?php echo $rst['order_by']; ?></td>
                </tr> -->
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #615858;border-bottom: 0px solid #615858;">
        <td colspan="2" style="width:440px;    border-top: 1px solid #615858;
    border-bottom: 0px solid #615858;">
            
            
			
			 <?php
		if($reporting_manager!=''){

							?>
            <b>Invoice To</b>
            <p style="border: 0px; background: #fff;">
           <?php $name; ?>
		    <?php echo $reporting_manager; ?>
		    
			
			<?php }
				
			else {
    echo "<b>Bill To:</b> <br>" . $name;
	
}

			
			?><br>
			
			<?php
		if($rst1['address']!=''){

							?>
            
           
            <?php echo $rst1['address']; ?><br>
			<?php } ?>
			
             <b>GSTIN:</b> 
				<?php echo $rst1['gst']; ?><br>
			 
			<b>STATE CODE: </b>
			<?php echo $rst1['tin']; ?>
			 <br>
            
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #615858; border-bottom: 0px solid #615858;    border-top: 1px solid #615858;">
            <?php
            $pre_invoice_type =  $rst['invoice_type'];
            if($rst['invoice_type']=='Service')
            {
               
            }
            else{
               ?>
                <table style="width: 100%;" >
               
                <tr>
				<?php 
    if(empty($shipping_address)) {
        $shipping_address = $rst1['address'];
    }
    ?>
                    <td colspan="2" style="padding-left: 9px;">
                        
						
						<?php  $shipping_address; ?>

					
                    </td> 
							
                </tr>  
            </table>
                <?php 
            }
            ?>
            
            
        </td>
    </tr>
    <tr style="border-bottom: 0px solid #615858;">
        <td colspan="4" style="border-top: 1px solid #615858;">&nbsp;</td>
    </tr>

</table>
<div style="margin-top:0px; min-height: 400px;">
<table style=" border-spacing: 0px;
    border-collapse: separate;border:1px solid #615858; border-top: 0px; border-right:0px; width:893px; ">
<?php

$company = $_SESSION['company'];
$i=1;
//echo $qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$company."' order by p_date";
 $qrytrans="select * from credit_not where sno='".$_GET['id']."'   and company='".$_SESSION['company']."' order by p_date";

 // echo $qrytrans;
      $rstrans = mysql_query($qrytrans) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{


    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
    $qrytrans1="select sum(inv_dis) as inv_dis from credit_not where sno='".$_GET['id']."' and customer<>'CASH'  and company='".$company."'";
    $rstrans1 = mysql_query($qrytrans) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    ?>
    <tr id='ik00p'>
        <?php
        echo '<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">S</th>';
        echo '<th  rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">Particulars</th>';
        if($rst['invoice_type']=='Service')
        {
                $colspan1=4;
                $colspan2=3;
                $colspan3=4;
                $colspan4=5;
                $ab_col =2;
                echo'<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">Description</th>'; 
                 echo'<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =5;
             echo'<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Description</th>';
             echo'<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">HSN/SAC</th>';
             echo '<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Qty.</th>';
             echo '<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">UOM</th>'
        . '<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Rate</th>'; 
        }
        echo '<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Amt.('.$currency.')</th>';
          if($rowtrans1['inv_dis']>0) {
              $ab_col =$ab_col+1;
          echo '<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Dis. Amt</th>'; }
       
        if($rowtrans['gst_type'] == 'IGST') { 
             $colspan1=5+$ab_col;
        $colspan2=7+$ab_col;
        $colspan3=5+$ab_col;
        $colspan4=8+$ab_col;
           echo '<th colspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">IGST</th>'
        ; 
          
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $colspan1=5 +$ab_col;
        $colspan2=7 +$ab_col;
        $colspan3=5 +$ab_col;
        $colspan4=8 +$ab_col;
        
           echo '<th  colspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">UTGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">UTGST Amt.</th>';  
        }
        else{
             $colspan1=7 +$ab_col;
        $colspan2=9 +$ab_col;
        $colspan3=7 +$ab_col;
        $colspan4=10 +$ab_col;
            echo '<th colspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">CGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">CGST Amt.</th>';   
            echo '<th colspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">SGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">SGST Amt.</th>';   
        }
        if($pre_invoice_type != 'Service')
        {
//          echo '<th style="text-align:center; border:1px solid #615858;">Total</th>';
//        . '<th style="text-align:center; border:1px solid #615858;">Price</th>';   
        }
       
        //. '<th style="text-align:center; border:1px solid #615858;">GST</th>';
//        } 
        echo '<th rowspan="2" style="text-align:center; width:100px;border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Total Amt.('.$currency.')</th>';
        ?>
    </tr>
    <tr>
        <?php 
        if($rowtrans['gst_type'] == 'IGST') { 
            echo '<th style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Rate</th>'
             . '<th style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Amt.</th>';
        } 
         elseif($rowtrans['gst_type'] == 'UTGST') { 
             echo '<th  style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Rate</th>'
        . '<th style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Amt.</th>';  
         }
         else{
             echo '<th style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Rate</th>'
        . '<th  style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Amt.</th>';   
            echo '<th style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Rate</th>'
        . '<th  style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;"> Amt.</th>';  
         }
        ?>
    </tr>
        <?php 
  $qry_pre="select * from credit_not_pre1 where credit_not_id='".$_GET['id']."' order by sno ASC";
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr id='ik00p$i'><td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$i."</td>"
            . "<td style='text-align:left; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".wordwrap($row_pre['description'],40,"<br>\n")."\n\nTicket ID: ".$row_pre['ticket_id']."</td>" ;
           echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['hsn']."</td>"; 
	}
	else
	{ 
            echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".wordwrap($row_pre['description'],40,"<br>\n")."\n\nTicket ID: ".$row_pre['ticket_id']."</td>" ;
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['hsn']."</td>";
        echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['unit']."</td><td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['uom']."</td>"
        . "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".number_format($row_pre['rate'],2)."</td>"; 
        }
            $total=$row_pre['tax_amt']+$row_pre['amt'];
	
        echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['amt']."</td>";
         if($rowtrans1['inv_dis']>0) {
         echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['dis_amt']."</td>"; }
//        -------------------------
        if($rowtrans['gst_type'] == 'IGST') { 
              $txt_amount += $row_pre['igst_amt'];
              $txt_amount455= $row_pre['igst_amt'];
           echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['igst']."%</td>";
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['igst_amt']."</td>";  
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $txt_amount += $row_pre['utgst_amt'];
             $txt_amount455 = $row_pre['utgst_amt'];
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['utgst']."%</td>";
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['utgst_amt']."</td>";  
        }
        else{
            $txt_amount += $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            $txt_amount455 = $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['cgst']."%</td>";
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['cgst_amt']."</td>";  
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['sgst']."%</td>";
            echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['sgst_amt']."</td>"; 
        }
//        -------------------------
         if($pre_invoice_type != 'Service')
         {
//             echo "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['unit']."</td>"
//        . "<td style='text-align:center; border:1px solid #615858;'>".number_format($row_pre['rate'],2)."</td>"; 
         }
       
//        . "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['tax_amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #615858;'>".number_format($total,2)."</td>"
            
//	}
         $ak_total = sprintf("%.2f",($row_pre['amt']+$txt_amount455-$row_pre['dis_amt']));
	echo "<td style='text-align:center; border-right: 1px solid #615858; font-weight: bold; border-bottom: 1px solid #615858;'>".$ak_total."</td>"
                . "</tr>";
	$i++;
	}

// $i++;   
} 
//echo $i;
?>
       <?php $asize =  (200)-(18*($i-1)); ?>
        <?php
        $all_td = $colspan1+1;
        $asize_pag = round($asize/18);
        for($p=0;$p<$asize_pag;$p++){
            echo "<tr>";
            for($ikk=0;$ikk<$all_td;$ikk++){
                 echo"<td style='text-align:center; border:1px solid #615858; border-bottom: 0px solid #615858;   border-top: 0px solid #615858;    border-left: 0px;border-spacing: 0px;'>&nbsp;</td>";
            }
             echo "</tr>";
        }
        ?> 
        <?php  $rounof1=$rst['total']-round($rst['total']);   if(round($rounof1,2) > '0.50'){ echo "-"; }else{ echo ""; }  if(round($rounof1,2)!=0){ ?>
 <tr><td colspan="<?php echo $colspan1; ?>" style="text-align:right;border-top:1px solid #615858; ">
<?php if($rowtrans1['inv_dis']>0)
    { ?>Round Off : <?php   $rounof=$rowtrans1['inv_dis']-round($rowtrans1['inv_dis']);  if(round($rounof,2) > '0.50'){ echo "+"; }else{ echo "-"; } echo round($rounof,2) ;   } ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Round Off  &nbsp;
</td>
<td style="text-align:center;border:1px solid #615858; border-bottom:0px solid #615858; ">
<?php  $rounof1=$rst['total']-round($rst['total']); $decimal = fmod($rst['total'], 1);   if(round($decimal,2) > '0.50'){ echo "+"; }else{ echo "-";  }  if(round($rounof1,2)!=0){   $rounof1= str_replace("-","",$rounof1); echo round($rounof1,2); }     ?>
</td>
</tr>
<?php }     ?>
 <tr><td colspan="<?php echo $colspan1; ?>" style="text-align:right;border-top:1px solid #615858; ">
<?php if($rowtrans1['inv_dis']>0)
    { ?>Total Discount : <?php   echo round($rowtrans1['inv_dis']);   } ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gross Total&nbsp;</b>
</td>
<td style="text-align:center;border:1px solid #615858; border-bottom:0px solid #615858; ">
<b><?php $atmp=round($rst['total']); echo  number_format((float)$atmp, 2, '.', ''); ?></b>
</td>
</tr> 

  

            
<tr>
    <td style="border-top:1px solid #615858; border-right:1px solid #615858;" colspan="<?php echo $colspan1+1; ?>">
        <b>Amount in Words :</b><i> <?php echo $rst['inwords']; ?></i>
    </td>
</tr>
<tr>
    <td style="border-top:1px solid #615858; border-right:1px solid #615858;" colspan="<?php echo $colspan1+1; ?>">
        <b>Payment Mode :</b><i> <?php echo $rst['mode']; ?></i>
    </td>
</tr> 



 
    <tr>
     <td style="border-top:1px solid #615858;border-right:1px solid #615858; "  colspan="<?php echo $colspan1+1; ?>">
         &nbsp;
     </td>
 </tr>
 <?php
  $new_colspan = ($colspan1+1);
   if(($gst_typeee == 'IGST') || ($gst_typeee == 'UTGST')){
       $re =$new_colspan;
       if($rst['invoice_type']=='Service')
            {
           $newcol=ceil($re/2);
        $newcol_1=$newcol;
            }
            else{
                $newcol=ceil($re/2);
                $newcol_1=$newcol-1;
            }
         
       $newrow='4';
   } else{
      
       if($name =='CASH'){
           $re =$new_colspan+0; 
           if($rst['invoice_type']=='Service')
            {
              $newcol=ceil($re/2);
                   $newcol_1=$newcol;
            }
            else{
                $newcol=ceil($re/2);
                   $newcol_1=$newcol-2;
            }
                  
       }else{
            if($rst['invoice_type']=='Service')
            {
            $re =$new_colspan-1;
                    $newcol=ceil($re/2);
                    $newcol_1=$newcol;
            }
            else{
                $re =$new_colspan-1;
                $newcol=ceil($re/2);
                $newcol_1=$newcol+0;
            }
           
        }
        
       $newrow='5';
   }
//   echo $newcol."KKR";
 ?>

<tr>
    <td  style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;vertical-align: top; " colspan="<?php echo $colspan1-4; ?>" rowspan="<?php echo $newrow; ?>"> 
 <?php if($rst2['bank_details']) { ?>  <b>Bank Account Details: <br></b><pre style='font-size: 12px;
    font-family: verdana;
    background: #fff;
    border: 1px solid #fff; '><?php  echo substr($rst2['bank_details'],0,220);  ?></pre>
             <?php } else { echo "&nbsp;&nbsp;"; }?>
    </td>   
      <td   colspan="5" style=" padding-left: 4px;      border-top: 1px solid #615858;    border-right: 1px solid #615858;"><b>Tax Summary  </b></td>
    <!--<td  style="    border: 1px solid #615858;">&nbsp;</td>-->
    
</tr>
<tr>
    <td  colspan="4" style=" padding-left: 4px;     border-top: 1px solid #615858;    border-right: 1px solid #615858;"><b>Total Taxable Amount</b> </td>
    <td  style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 14px;"><?php  $amtr=sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); $neam=round($amtr); echo number_format((float)$neam, 2, '.', ''); ?>
    <!-- <td  style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 14px;"><?php  $amtr=sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); echo round($amtr,2); ?> -->
</td>
    </tr>
      <?php 
            if($gst_typeee == 'IGST')
            {
                  ?>
    <tr>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 4px; "  colspan="4"><b>IGST Amount: </b></td>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; padding-left: 14px;"  ><?php $txt_amount_r=sprintf("%.2f", $txt_amount); echo round($txt_amount_r,2); ?>
    
</td>
    </tr>
     <?php
                    }
                    elseif($gst_typeee == 'UTGST')
                    {
                        ?>
    <tr>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 4px; "  colspan="4"><b>UTGST Amount: </b></br>Round Off</td>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; padding-left: 14px;"  ><?php $txt_amount_r=sprintf("%.2f", $txt_amount); echo round($txt_amount_r); ?>
    </br><?php  $rounof1=$txt_amount_r-round($txt_amount_r);   if(round($txt_amount_r,2) > '0.50'){ echo "-"; }else{ echo ""; }  echo round($rounof1,2);     ?>
</td>
    </tr>
     <?php  
                    }
                    else{
                      ?>
    <tr>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; padding-left: 4px;"   colspan="4"><b>CGST Amount: </b></td>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; padding-left: 14px;" ><?php $txt_amount_r=sprintf("%.2f", $txt_amount/2); echo round($txt_amount_r,2); ?>
    
</td>
    </tr>
    <tr>
    <td  style=" border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 4px; " colspan="4"><b>SGST Amount:</b></td>
    <td style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; padding-left: 14px; "><?php $txt_amount_r=sprintf("%.2f", $txt_amount/2);  echo round($txt_amount_r,2); ?>
</td>
    </tr>
      <?php  
                    }
                    ?>

<tr>
    <td  colspan="4" style=" padding-left: 4px;    border-top: 1px solid #615858;    border-right: 1px solid #615858;"><b>Total Amount After Tax:</b> </td>
    <td   style="   border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 14px;"><?php $atmnt=$rst['total'];$neam1=round($atmnt); echo number_format((float)$neam1, 2, '.', ''); ?>
    <!-- <td   style="   border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-left: 14px;"><?php print_r(number_format(round($rst['total']))); ?> -->
    </td>
    </tr>
 
    <tr>
        <td colspan="<?php echo $colspan1-3; ?>" style=" border-top: 1px solid #615858;    border-right: 1px solid #615858; vertical-align: top; " >
            <b>Terms and Conditions: <br></b>
<pre style="font-family:verdana; font-size:9px; background:#fff; border:1px solid #fff;">
1. This Credit Note is issued towards adjustment against earlier Invoice(s).
2. The credit amount shall be adjusted in future invoices or accounts.
3. No cash or cheque refund shall be made against this Credit Note.
4. This Credit Note is non-transferable.
5. All disputes, if any, shall be subject to Gurgaon Courts only.
</pre>

        </td>
        <td colspan="4" style="text-align:right; height:150px;   border-top: 1px solid #615858;    border-right: 1px solid #615858;padding-right: 18px;">
            <?php if($l_stamp) {?>
            <img src="<?php echo $web_url."/";?>admin/images/stamp<?php echo $rst2['sno'] ?>.jpg" width="165px"   alt="">
            <?php }else { echo "<p style='height:150px;'>&nbsp;&nbsp;</p>"; }?>
        </td>
    </tr> 
 

</table>



</div>
     
     

    <p style="text-align:center; margin-bottom:0px; font-size:11px;">

<?php 
if($rst2['add_loc']=='bottom')
{
?>
M/S <?php echo $company; ?><br />
<?php print_r($rst2['address']); ?><br />
<?php } ?>


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?> <br>This is Computer Generated Invoice.
</p> 

			 
			 
			</div>
			<script>
				function closePage(){
					window.history.back()
				}
			</script>
</body>
</html>
  