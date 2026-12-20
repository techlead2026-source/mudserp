<!DOCTYPE html>
<?php 
 $web_url="http://".$_SERVER['HTTP_HOST'];
   $invoice_no=$_REQUEST['nid'];
  $company=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no, TRUE);
 $company = base64_decode($company, TRUE);
$qry_currency = "select currency from company_info where company_name='".$company."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 
//	 echo  $qrytra="select * from invoice where invoice_no='".$invoice_no."' and invoice_to<>'CASH' and company='".$company."'";
	 $qrytra="select * from po_invoice where invoice_no='".$invoice_no."'  and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
//      print_r($rst);
	  $name = $rst['invoice_to'];
	  $shipped_to = $rst['shipped_to'];
	  
	  $qrytra1="select * from customer where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	$l_url = str_replace("../", "", $rst2['logo']); 
?>
<?php $lo_url= $web_url."/admin/".$l_url; ?>
<html>
<head>
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
   
</head>
<body style="margin-left:45px;">
<div style="width:915px; margin:auto; border:1px solid #f5f5f5; padding: 10px;">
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
<div>
<h4 style="text-align:center;"><U><b>&nbsp;</b></U></h4>
</div>
 
<table style=" width:893px;">
    <tr style="border-top: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;">
            <?php 
            if($rst2['add_loc']!='bottom')
            {
            ?>
            <b>M/S <?php echo $_SESSION['company']; ?></b>
            <br>
            <?php echo $rst2['address']; ?>
            <br>
            <b>Phone:</b>
            <?php echo $rst2['mobile']; ?><br>
            <b>GSTIN:</b>
            <?php echo $rst2['tax_no']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst2['tin_no']; ?></span> 
            <?php } ?>
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2;    text-align: right;
    float: right;">
            <table style="width: 100%;">
                <tr>
                    <td colspan="2"><h3 style="font-size: 41px; font-weight: 600">Purchase Order</h3></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; Date : </strong> </td>
                    <td style="text-align: left;"> <?php echo date("d/m/Y", strtotime($rst['s_date'])); ?></td>
                </tr>
                <tr>
                    <td><strong>&nbsp;&nbsp; PO : </strong> </td>
                    <td style="text-align: left;"> <?php print_r($rst['invoice_no']); ?></td>
                </tr>
               
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #d2d2d2;border-bottom: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;">
            <b>Vendor</b>
            <p style="border: 0px; background: #fff;">
            M/S <?php echo $name; ?><br>
            <?php // echo $rst1['address']; ?>
            <br>
            <b>Contact:</b>
            <?php echo $rst1['contact']; ?><br>
            <b>GSTIN:</b>
            <?php echo $rst1['gst']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst1['tin']; ?></span> 
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2;">
           <table style="width: 100%;" >
                <tr>
                    <td colspan="2"><strong>&nbsp;&nbsp; Shipped To : </strong> </td> 
                </tr>
                <tr>
                    <td colspan="2"><b>M/S <?php echo $_SESSION['company']; ?></b>
            <br>
            <?php echo $rst2['address']; ?>
            <br>
            <b>Phone:</b>
            <?php echo $rst2['mobile']; ?><br>
            <b>GSTIN:</b>
            <?php echo $rst2['tax_no']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst2['tin_no']; ?></span> </td> 
                </tr>
                
                 
            </table>
            
            
        </td>
    </tr>

</table>
</b></p>
</div>
    <table border=1 style="border:1px solid #d2d2d2; width:893px; ">
        <tr id="ik00p">
            <th style="text-align:center; border:1px solid #d2d2d2;">Requisitioner</th>
            <th style="text-align:center; border:1px solid #d2d2d2;">Ship VIA </th>
            <th style="text-align:center; border:1px solid #d2d2d2;">F.O.B.</th>
            <th style="text-align:center; border:1px solid #d2d2d2;">Shipping Terms</th>
        </tr>
        <tr id="ik00p">
            <th style="text-align:center; border:1px solid #d2d2d2;">&nbsp;</th>
            <th style="text-align:center; border:1px solid #d2d2d2;">&nbsp;</th>
            <th style="text-align:center; border:1px solid #d2d2d2;">&nbsp;</th>
            <th style="text-align:center; border:1px solid #d2d2d2;">&nbsp;</th> 
        </tr>
    </table>

<div style="margin-top:30px; min-height: 400px;">
<table style=" border-spacing: 0px;
    border-collapse: separate;border:1px solid #615858; width:893px; ">
<?php

$i=1;
//echo $qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$company."' order by p_date";
 $qrytrans="select * from po_sales where invoice='".$rst['invoice_no']."'   and company='".$company."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
    $qrytrans1="select sum(inv_dis) as inv_dis from po_sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$company."'";
    $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    ?>
    <tr id='ik00p'>
        <?php
        echo '<th rowspan="2" style="text-align:center; border:1px solid #615858;">S</th>';
        echo '<th  rowspan="2" style="text-align:center; border:1px solid #615858;">Particulars</th>';
        if($rst['invoice_type']=='Service')
        {
                $colspan1=3;
                $colspan2=3;
                $colspan3=4;
                $colspan4=5;
                $ab_col =2;
                echo'<th rowspan="2" style="text-align:center; border:1px solid #615858;">Description</th>'; 
//                 echo'<th rowspan="2" style="text-align:center; border:1px solid #615858;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =3;
//             echo'<th rowspan="2" style="text-align:center; border:1px solid #615858;">HSN/SAC</th>';
             echo '<th rowspan="2" style="text-align:center; border:1px solid #615858;">Qty.</th>'
        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">Rate</th>'; 
        }
        echo '<th rowspan="2" style="text-align:center; border:1px solid #615858;"> Amt.('.$currency.')</th>';
          if($rowtrans1['inv_dis']>0) {
              $ab_col =$ab_col+1;
          echo '<th rowspan="2" style="text-align:center; border:1px solid #615858;"> Dis. Amt</th>'; }
       
        if($rowtrans['gst_type'] == 'IGST') { 
             $colspan1=4+$ab_col;
        $colspan2=7+$ab_col;
        $colspan3=5+$ab_col;
        $colspan4=8+$ab_col;
           echo '<th colspan="2" style="text-align:center; border:1px solid #615858;">IGST</th>'
        ; 
          
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $colspan1=4 +$ab_col;
        $colspan2=7 +$ab_col;
        $colspan3=5 +$ab_col;
        $colspan4=8 +$ab_col;
        
           echo '<th  colspan="2" style="text-align:center; border:1px solid #615858;">UTGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">UTGST Amt.</th>';  
        }
        else{
             $colspan1=6 +$ab_col;
        $colspan2=9 +$ab_col;
        $colspan3=7 +$ab_col;
        $colspan4=10 +$ab_col;
            echo '<th colspan="2" style="text-align:center; border:1px solid #615858;">CGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">CGST Amt.</th>';   
            echo '<th colspan="2" style="text-align:center; border:1px solid #615858;">SGST</th>';
//        . '<th rowspan="2" style="text-align:center; border:1px solid #615858;">SGST Amt.</th>';   
        }
        if($pre_invoice_type != 'Service')
        {
//          echo '<th style="text-align:center; border:1px solid #615858;">Total</th>';
//        . '<th style="text-align:center; border:1px solid #615858;">Price</th>';   
        }
       
        //. '<th style="text-align:center; border:1px solid #615858;">GST</th>';
//        } 
        echo '<th rowspan="2" style="text-align:center; border:1px solid #615858;"> Total Amt.('.$currency.')</th>';
        ?>
    </tr>
    <tr>
        <?php 
        if($rowtrans['gst_type'] == 'IGST') { 
            echo '<th style="text-align:center; border:1px solid #615858;">Rate</th>'
             . '<th style="text-align:center; border:1px solid #615858;">Amt.</th>';
        } 
         elseif($rowtrans['gst_type'] == 'UTGST') { 
             echo '<th  style="text-align:center; border:1px solid #615858;">Rate</th>'
        . '<th style="text-align:center; border:1px solid #615858;"> Amt.</th>';  
         }
         else{
             echo '<th style="text-align:center; border:1px solid #615858;">Rate</th>'
        . '<th  style="text-align:center; border:1px solid #615858;"> Amt.</th>';   
            echo '<th style="text-align:center; border:1px solid #615858;">Rate</th>'
        . '<th  style="text-align:center; border:1px solid #615858;"> Amt.</th>';  
         }
        ?>
    </tr>
        <?php 
$qry_pre="select * from po_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr id='ik00p$i'><td style='text-align:center; border:1px solid #615858;'>".$i."</td>"
            . "<td style='text-align:left; border:1px solid #615858;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border:1px solid #615858;'>".wordwrap($row_pre['description'],40,"<br>\n")."</td>" ;
//           echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['hsn']."</td>"; 
	}
	else
	{ 
//            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['hsn']."</td>";
        echo "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['unit']."</td>"
        . "<td style='text-align:center; border:1px solid #615858;'>".number_format($row_pre['rate'],2)."</td>"; 
        }
            $total=$row_pre['tax_amt']+$row_pre['amt'];
	
        echo "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['amt']."</td>";
         if($rowtrans1['inv_dis']>0) {
         echo "<td style='text-align:center; border:1px solid #615858;'>".$row_pre['dis_amt']."</td>"; }
//        -------------------------
        if($rowtrans['gst_type'] == 'IGST') { 
              $txt_amount += $row_pre['igst_amt'];
              $txt_amount455= $row_pre['igst_amt'];
           echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['igst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['igst_amt']."</td>";  
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $txt_amount += $row_pre['utgst_amt'];
             $txt_amount455 = $row_pre['utgst_amt'];
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['utgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['utgst_amt']."</td>";  
        }
        else{
            $txt_amount += $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            $txt_amount455 = $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['cgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['cgst_amt']."</td>";  
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['sgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #615858;'>".$row_pre['sgst_amt']."</td>"; 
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
         $ak_total = $row_pre['amt']+$txt_amount455-$row_pre['dis_amt'];
	echo "<td style='text-align:center; border:1px solid #615858;'>".$ak_total."</td>"
                . "</tr>";
	$i++;
	}

// $i++;   
} 
//echo $i;
?>
       <?php $asize =  (381)-(18*($i-1)); ?>
        <?php
        $all_td = $colspan1+1;
        $asize_pag = round($asize/18);
        for($p=0;$p<$asize_pag;$p++){
            echo "<tr>";
            for($ikk=0;$ikk<$all_td;$ikk++){
                 echo"<td style='text-align:center; border:1px solid #615858; border-right: 1px solid #615858;    border-bottom: 0px solid #615858;   border-top: 0px solid #615858;border-spacing: 0px;'>&nbsp;</td>";
            }
             echo "</tr>";
        }
        ?> 
   
 <tr><td colspan="<?php echo $colspan1; ?>" style="text-align:right;border:1px solid #615858; ">
<?php if($rowtrans1['inv_dis']>0)
    { ?>Total Discount : <?php echo $rowtrans1['inv_dis']; } ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gross Total &nbsp;</b>
</td>
<td style="text-align:center;border:1px solid #615858; ">
<b><?php print_r($rst['total']); ?></b>
</td>
</tr> 

            
<tr>
    <td style="border:1px solid #615858; " colspan="<?php echo $colspan1+1; ?>">
        <b>Amount in Words :</b><i> <?php echo $rst['inwords']; ?></i>
    </td>
</tr>
<tr>
    <td style="border:1px solid #615858; " colspan="<?php echo $colspan1+1; ?>">
        <b>Payment Mode :</b><i> <?php echo $rst['mode']; ?></i>
    </td>
</tr> 



 
    <tr>
     <td style="border:1px solid #615858; "  colspan="<?php echo $colspan1+1; ?>">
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
                   $newcol_1=$newcol-1;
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
                    $newcol_1=$newcol+1;
            }
           
        }
        
       $newrow='5';
   }
//   echo $newcol."KKR";
 ?>
<tr>
    <td  style="border:1px solid #615858; " colspan="<?php echo $newcol; ?>" rowspan="<?php echo $newrow; ?>"> &nbsp;</td>   
      <td   colspan="<?php echo $newcol_1; ?>" style=" padding-left: 4px;  border-right: 1px solid #fff;  border: 1px solid #615858;"><b>Tax Summary  </b></td>
    <!--<td  style="    border: 1px solid #615858;">&nbsp;</td>-->
    
</tr>
<tr>
    <td  colspan="<?php echo $newcol_1-1; ?>" style=" padding-left: 4px;    border: 1px solid #615858;"><b>Total Taxable Amount </b></td>
    <td  style="    border: 1px solid #615858;padding-left: 14px;"><?php echo sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); ?></td>
    </tr>
      <?php 
            if($gst_typeee == 'IGST')
            {
                  ?>
    <tr>
    <td style="border:1px solid #615858;padding-left: 4px; "  colspan="<?php echo $newcol_1-1; ?>"><b>IGST Amount: </b></td>
    <td style="border:1px solid #615858; padding-left: 14px;"  ><?php echo sprintf("%.2f", $txt_amount); ?></td>
    </tr>
     <?php
                    }
                    elseif($gst_typeee == 'UTGST')
                    {
                        ?>
    <tr>
    <td style="border:1px solid #615858;padding-left: 4px; "  colspan="<?php echo $newcol_1-1; ?>"><b>UTGST Amount: </b></td>
    <td style="border:1px solid #615858; padding-left: 14px;"  ><?php echo sprintf("%.2f", $txt_amount); ?></td>
    </tr>
     <?php  
                    }
                    else{
                      ?>
    <tr>
    <td style="border:1px solid #615858; padding-left: 4px;"   colspan="<?php echo $newcol_1-1; ?>"><b>CGST Amount: </b></td>
    <td style="border:1px solid #615858; padding-left: 14px;" ><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
    </tr>
    <tr>
    <td  style="border:1px solid #615858;padding-left: 4px; " colspan="<?php echo $newcol_1-1; ?>"><b>SGST Amount:</b></td>
    <td style="border:1px solid #615858; padding-left: 14px; "><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
    </tr>
      <?php  
                    }
                    ?>

<tr>
    <td  colspan="<?php echo $newcol_1-1; ?>" style=" padding-left: 4px;    border: 1px solid #615858;"><b><b>Total Amount After Tax:</b></b></td>
    <td   style="    border: 1px solid #615858;padding-left: 14px;"><?php print_r($rst['total']); ?></td>
    </tr>
 
    <tr>
        <td colspan="<?php echo $colspan1-1; ?>" style="border:1px solid #615858; " >
            <b>Terms and Conditions: <br></b>
<pre style=" font-family:verdana; font-size:9px;font-family: verdana;  background: #fff;  border: 1px solid #fff; border-right: 0px;">
<?php echo $rst['inv_note']; ?> </pre>
        </td>
        <td colspan="2" style="text-align:right;   border:1px solid #615858;padding-right: 18px;">
            <img src="<?php echo $web_url."/";?>admin/images/stamp<?php echo $rst2['sno'] ?>.jpg" width="165px"  alt="">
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


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?> <br>This is Computer Generated Purchase Order.
</p> 

			 
			 
			</div>
</body>
</html>
  