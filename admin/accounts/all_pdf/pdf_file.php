<!DOCTYPE html>
<?php 
 $web_url="//".$_SERVER['HTTP_HOST'];
   $invoice_no=$_REQUEST['nid'];
  $company=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no, TRUE);


 $company = base64_decode($company, TRUE);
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
	  
$bank_details = '' ;  
/* ===== SUB COMPANY DETAILS START ===== */

// Default = purani / main company details
$short_company_name  = $company;
$company_address     = $rst2['address'];
$company_gstin       = $rst2['tax_no'];
$company_state_code  = $rst2['tin_no'];
$bank_details 		 = $rst2['bank_details'];

// Default old logo
$l_url = str_replace("../", "", $rst2['logo']);
$company_logo = $web_url . "/admin/" . $l_url;


/*
|--------------------------------------------------------------------------
| If Sub Company Selected
|--------------------------------------------------------------------------
*/

if (!empty($rst['sub_company'])) {

    $qry_short_company = "
        SELECT
            *
        FROM company_invoice_master
        WHERE id = '".(int)$rst['sub_company']."'
          AND company_id = '".(int)$_SESSION['company_id']."'
        LIMIT 1
    ";

    $rs_short_company = mysqli_query(
        $conn,
        $qry_short_company
    ) or die(mysqli_error($conn));

    if ($row_short_company = mysqli_fetch_assoc($rs_short_company)) {

        // Sub Company Name
		
		$bank_details = $row_short_company['bank_details'];
		
        if (!empty($row_short_company['company_name'])) {
            $short_company_name = $row_short_company['company_name'];
        }

        // Registered Office
        if (!empty($row_short_company['registered_office'])) {
            $company_address = $row_short_company['registered_office'];
        }

        // GSTIN
        if (!empty($row_short_company['gstin'])) {
            $company_gstin = $row_short_company['gstin'];
        }

        // State Code
        if (!empty($row_short_company['state_code'])) {
            $company_state_code = $row_short_company['state_code'];
        }

        // Logo
        if (!empty($row_short_company['logo'])) {

            $company_logo =
                $web_url .
                "/storage/sub_company_logo/" .
                $row_short_company['logo'];
        }
    }
}

/* ===== SUB COMPANY DETAILS END ===== */
	  
	  
	 
	$l_stamp = $rst2['stamp']; 
?>

<html>
<head>
     <?php $page_url = "//".$_SERVER['HTTP_HOST']."/admin"; ?>
   
</head>
<body style="margin-left:45px;">
<div style="width:915px; margin:auto; border:0px solid #f5f5f5; padding: 10px;">
<div>
<table style="width:893px;">
<tr>
    <td colspan="2" style="border-bottom: 0px solid #615858;width:296px; padding-left:8px; vertical-align: top;">
<img src="<?php echo $company_logo; ?>" style="max-height:64px; max-width:120px; ">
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
            <b>M/S <?php echo htmlspecialchars($short_company_name); ?></b>
            <br>
            <?php echo $company_address; ?>
            <br>
            <b>GSTIN:</b>
           <?php echo htmlspecialchars($company_gstin); ?><br>
            <span><b>State Code:</b>
            <?php echo htmlspecialchars($company_state_code); ?>
            <?php } ?>
        </td>
        <td  colspan="2" style="width:440px; border-top: 0px solid #615858; border-left: 1px solid #615858;">
            <table >
                <tr>
                    <td><strong>&nbsp;&nbsp; Invoice : </strong> </td>
                    <td> <?php print_r($rst['invoice_no']); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Invoice Date : </strong></td>
                    <td><?php echo date("d/m/Y", strtotime($rst['s_date'])); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Due Date : </strong></td>
                    <td><?php echo date("d/m/Y", strtotime($rst['due_date'])); ?></td>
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
    <tr style="border-top: 1px solid #615858;border-bottom: 0px solid #615858;">
        <td colspan="2" style="width:440px;    border-top: 1px solid #615858;
    border-bottom: 0px solid #615858;">
            <b>Invoice To</b>
            <p style="border: 0px; background: #fff;">
            M/S <?php echo $name; ?><?php if($name!='CASH') {?><br>
            <?php echo $rst1['address']; ?>
            <br>
            <b>GSTIN:</b>
            <?php echo $rst1['gst']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst1['tin']; ?></span> 
            <?php } ?>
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
                    <td colspan="2"><strong>&nbsp;&nbsp; Shipped To : </strong> </td> 
                </tr>
                <tr>
                    <td colspan="2" style="border: 0px solid #fff;     padding-left: 9px;">
                        <?php echo $shipped_to; ?> 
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

$i=1;
//echo $qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$company."' order by p_date";
 $qrytrans="select * from sales where invoice='".$rst['invoice_no']."'   and company='".$company."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
    $qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$company."'";
    $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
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
                $ab_col =3;
                echo'<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">Description</th>'; 
				echo'<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">Milestone Stage</th>'; 
				
                 echo'<th rowspan="2" style="border-right: 1px solid #615858;    border-bottom: 1px solid #615858; text-align:center;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =6;
             echo'<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">Description</th>';
			  echo'<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;border-bottom: 1px solid #615858;">Milestone Stage</th>';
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
  $qry_pre="select * from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."' order by sno ASC";
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr id='ik00p$i'><td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$i."</td>"
            . "<td style='text-align:left; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".wordwrap($row_pre['description'],40,"<br>\n")."\n\nTicket ID: ".$row_pre['ticket_id']."</td>" ;
	echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['milestone_stage']."</td>"; 
           echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['hsn']."</td>"; 
	}
	else
	{ 
  echo "<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".wordwrap($row_pre['description'],40,"<br>\n")."\n\nTicket ID: ".$row_pre['ticket_id']."</td>" ;
  echo"<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>".$row_pre['milestone_stage']."</td>";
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
 <?php if($bank_details) { ?>  <b>Bank Account Details: <br></b><pre style='font-size: 12px;
    font-family: verdana;
    background: #fff;
    border: 1px solid #fff; '><?php  echo substr($bank_details,0,130);  ?></pre>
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
<pre style=" font-family:verdana; font-size:9px;font-family: verdana;  background: #fff; border:1px solid #fff;  ">
<?php echo $rst['inv_note']; ?> </pre>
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
M/S <?php echo htmlspecialchars($short_company_name); ?><br />
<?php print_r($rst2['address']); ?><br />
<?php } ?>


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?> <br>This is Computer Generated Invoice.
</p> 

			 
			 
			</div>
</body>
</html>
  