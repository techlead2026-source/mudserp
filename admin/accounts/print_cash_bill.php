<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {

    $nid_decode = base64_decode($_REQUEST['nid'], TRUE);
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 
	  $qrytra="select invoice.*,pr_uom.name as uom  from invoice  left join pr_uom on invoice.uom_id = pr_uom.id where invoice_no='".$nid_decode."' and invoice_to='CASH' and invoice.company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $shipped_to = $rst['shipped_to'];
	  $name = $rst['invoice_to'];
	    $uom = $rst['uom'];
	  
	  $qrytra1="select * from customer where name='".$name."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  $l_stamp = $rst2['stamp'];   
	 
?>
<html>
<head>
<?php include_once('head.php'); ?> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../js/toword.js" type="text/javascript"></script>
<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />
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
<img src="<?php echo $rst2['logo'] ?>" style="max-height:64px; max-width:120px; ">
</td> 
</tr>
</table>
</div>
    <hr style="margin:5px 0px;">


<div>
<h4 style="text-align:center;"><U><b>INVOICE</b></U></h4>
</div>
<div>
 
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
            <b>GSTIN:</b>
            <?php echo $rst2['tax_no']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst2['tin_no']; ?></span> 
            <?php } ?>
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2;">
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
                    <td><?php echo $rst['order_by']; ?></td>
				   
                </tr><tr>
                    
				    <td><strong>&nbsp;&nbsp; Motor vehicle Detail :	 </strong></td>
                    <td><?php echo $rst['vehicle_no']; ?></td>
                </tr>
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #d2d2d2;border-bottom: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;">
            <b>Invoice To</b>
            <p style="border: 0px; background: #fff;">
            M/S <?php echo $name; ?><br>
            <?php // echo $rst1['address']; ?>
            <br>
            <b>GSTIN:</b>
            <?php echo $rst1['gst']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst1['tin']; ?></span> 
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
                        <textarea style="width: 100%; height: 66px; border: 1px solid #f5f5f5;"><?php echo $shipped_to;?></textarea>
                    </td>                    
                </tr>
                 
            </table>
                <?php 
            }
            ?>
            
            
        </td>
    </tr>

</table>
</b></p>
</div>



<div style="margin-top:20px; min-height: 400px;">
<table border=1 style="border:1px solid #d2d2d2; width:893px; ">
<?php

$i=1;
$qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer='CASH'  and company='".$_SESSION['company']."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
//    echo $rst['invoice_type'];
//    echo 'test'.$rowtrans['gst_type'].'test';
    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
    $qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer='CASH'  and company='".$_SESSION['company']."'";
    $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    ?>
    <tr id='ik00p'>
        <?php
//        echo $rst['invoice_type'];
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
                 echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =3;
             echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
             echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Qty.</th>'
			  .'<th rowspan="2" style="text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;">UOM.</th>'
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
        . '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;"> Amt.</th>';  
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
  $qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr id='ik00p$i'><td style='text-align:center; border:1px solid #d2d2d2;'>".$i."</td>"
            . "<td style='text-align:left; border:1px solid #d2d2d2;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".wordwrap($row_pre['description'],40,"<br>\n")."</td>" ;
           echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['hsn']."</td>"; 
	}
	else
	{ 
            echo"<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['hsn']."</td>";
        echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$row_pre['unit']."</td>"
		."<td style='text-align:center; border-right: 1px solid #615858;    border-bottom: 1px solid #615858;'>". $uom."</td>"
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
	echo "<td style='text-align:center; border:1px solid #d2d2d2;'>".$ak_total."</td>"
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
             <td style="width:50%;border-right: 1px solid #615858;    vertical-align: top;">
                 <?php if($rst2['bank_details']) { ?><pre><?php  echo substr($rst2['bank_details'],0,130);  ?></pre>
             <?php } else { echo "&nbsp;&nbsp;"; }?>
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


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?>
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
                <td class="style2" style="width:38%"><a href="invoice_email.php?nid=<?php echo $invoice_no."&company=".$company;  ?>">Send Email</a></td>
                <td class="style2" style="width:38%"><a href="inv_print.php?nid=<?php echo $invoice_no."&company=".$company;  ?>">Print</a></td>
                <!--<td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print</a></div></td>-->
                <td class="style2"><a href="invoice_pdf.php?nid=<?php echo $invoice_no."&company=".$company;  ?>" download="Invoice">Save as PDF</a></td>
                <!--<td class="style2"><a href="invoice_pdf.php?nid=<?php // echo $rst['invoice_no'] ?>" download="Invoice">Save as PDF</a></td>-->
				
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