<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		 
	  $qrytra="select * from invoice where invoice_no='".$_REQUEST['nid']."' and invoice_to<>'CASH' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  
	  $qrytra1="select * from customer where name='".$name."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	 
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
<body style="margin-left:45px;">
<div style="width:615px; margin:auto; border:1px solid #f5f5f5; padding: 10px;">
<div>
<table style="width:593px;">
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
 
<table style=" width:593px;">
    <tr style="border-top: 1px solid #F2F2F2;">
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
        <td  colspan="2" style="width:250px; border-left: 1px solid #F2F2F2;">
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
                </tr>
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #F2F2F2;border-bottom: 1px solid #F2F2F2;">
        <td colspan="2" style="width:250px;">
            <b>Invoice To</b>
            <p style="border: 0px; background: #fff;">
            M/S <?php echo $name; ?><br>
            <?php echo $rst1['address']; ?>
            <br>
            <b>GSTIN:</b>
            <?php echo $rst1['gst']; ?><br>
            <span><b>State Code:</b>
            <?php echo $rst1['tin']; ?></span> 
        </td>
        <td  colspan="2" style="width:250px; border-left: 1px solid #F2F2F2;">
            <?php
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

</table>
</b></p>
</div>



<div style="margin-top:20px;">
<table border=1 style="border:1px solid #F2F2F2; width:593px;">
<?php

$i=1;
$qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$_SESSION['company']."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
//    echo $rst['invoice_type'];
//    echo 'test'.$rowtrans['gst_type'].'test';
    $gst_typeee = $rowtrans['gst_type'];
    ?>
    <tr>
        <?php
        echo '<th style="text-align:center; border:1px solid #F2F2F2;">#</th>';
        echo '<th style="text-align:center; border:1px solid #F2F2F2;">Particulars</th>';
        if($rst['invoice_type']=='Service')
        {
                $colspan1=4;
                $colspan2=3;
                $colspan3=4;
                $colspan4=5;
                $ab_col =1;
                echo'<th style="text-align:center; border:1px solid #F2F2F2; width:35%;">Description</th>';
        }
        else
        {
            $ab_col =0;
        }
        echo'<th style="text-align:center; border:1px solid #F2F2F2;">HSN/ACS</th>';
        if($rowtrans['gst_type'] == 'IGST') { 
             $colspan1=7+$ab_col;
        $colspan2=7+$ab_col;
        $colspan3=7+$ab_col;
        $colspan4=8+$ab_col;
           echo '<th style="text-align:center; border:1px solid #F2F2F2;">IGST</th>'
        . '<th style="text-align:center; border:1px solid #F2F2F2;">IGST Amt.</th>';  
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $colspan1=7 +$ab_col;
        $colspan2=7 +$ab_col;
        $colspan3=7 +$ab_col;
        $colspan4=8 +$ab_col;
           echo '<th style="text-align:center; border:1px solid #F2F2F2;">UTGST</th>'
        . '<th style="text-align:center; border:1px solid #F2F2F2;">UTGST Amt.</th>';  
        }
        else{
             $colspan1=9 +$ab_col;
        $colspan2=9 +$ab_col;
        $colspan3=9 +$ab_col;
        $colspan4=10 +$ab_col;
            echo '<th style="text-align:center; border:1px solid #F2F2F2;">CGST</th>'
        . '<th style="text-align:center; border:1px solid #F2F2F2;">CGST Amt.</th>';   
            echo '<th style="text-align:center; border:1px solid #F2F2F2;">SGST</th>'
        . '<th style="text-align:center; border:1px solid #F2F2F2;">SGST Amt.</th>';   
        }
        echo '<th style="text-align:center; border:1px solid #F2F2F2;">Qty.</th>'
        . '<th style="text-align:center; border:1px solid #F2F2F2;">Price</th>';
        //. '<th style="text-align:center; border:1px solid #F2F2F2;">GST</th>';
//        } 
        echo '<th style="text-align:center; border:1px solid #F2F2F2;">Amt.('.$currency.')</th>';
        ?>
    </tr>
        <?php 
$qry_pre="select * from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre))
	{
    echo"<tr><td style='text-align:center; border:1px solid #F2F2F2;'>".$i."</td>"
            . "<td style='text-align:left; border:1px solid #F2F2F2;'>&nbsp;&nbsp;".$row_pre['service']."</td>";
//    echo "kkope".$rst['invoice_type'];
    if($rst['invoice_type']=='Service')
	{
	echo "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['description']."</td>" ;
            
	}
	else
	{ 
        }
            $total=$row_pre['tax_amt']+$row_pre['amt'];
	echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['hsn']."</td>";
//        -------------------------
        if($rowtrans['gst_type'] == 'IGST') { 
              $txt_amount += $row_pre['igst_amt'];
           echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['igst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['igst_amt']."</td>";  
        }
        elseif($rowtrans['gst_type'] == 'UTGST') { 
             $txt_amount += $row_pre['utgst_amt'];
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['utgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['utgst_amt']."</td>";  
        }
        else{
            $txt_amount += $row_pre['cgst_amt']+$row_pre['sgst_amt'];
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['cgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['cgst_amt']."</td>";  
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['sgst']."%</td>";
            echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['sgst_amt']."</td>"; 
        }
//        -------------------------
        
        echo "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['unit']."</td>"
        . "<td style='text-align:center; border:1px solid #F2F2F2;'>".number_format($row_pre['rate'],2)."</td>";
//        . "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['tax_amt']."</td>"
//        . "<td style='text-align:center; border:1px solid #F2F2F2;'>".number_format($total,2)."</td>"
            
//	}
	echo "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['amt']."</td>"
                . "</tr>";
	$i++;
	}

 $i++;   
} 
if($rst['invoice_type']=='Service')
{
echo "<tr style='height:25px; font-size:12px; font-weight:bold;'>"
    . "<td colspan=$colspan3 style=' border:1px solid #F2F2F2; text-align:right; padding-right:10px;'>Total</td>"
        . "<td style=' border:1px solid #F2F2F2; text-align:center;'>".$rst['amt']."</td></tr>";  
}
else
{
echo "<tr style='height:25px; font-size:12px; font-weight:bold;'>"
    . "<td colspan=$colspan3 style=' border:1px solid #F2F2F2; text-align:right; padding-right:10px;'>Total</td><td style=' border:1px solid #F2F2F2; text-align:center;'>".$rst['amt']."</td>"
//    . "<td style=' border:1px solid #F2F2F2; text-align:center;'>".$rst['samt']."</td>"
//    . "<td style=' border:1px solid #F2F2F2; text-align:center;'>".number_format($rst['amt']+$rst['samt'],2)."</td>"
    . "</tr>";   
}

?>


<?php 
$qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$_SESSION['company']."'";
      $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  $rowtrans1 = mysql_fetch_array($rstrans1);
if($rowtrans1['inv_dis']!=0)
{
	?>
<tr><td colspan="<?php echo $colspan1; ?>" style=" border:1px solid #F2F2F2; text-align:right;">
Discount &nbsp;
</td>

<td style=" border:1px solid #F2F2F2; text-align:center;">
<?php print_r($rowtrans1['inv_dis']); ?>
</td>
</tr>
<?php
}
?>

<?php 
if($rst['invoice_type']=='Service')
{
?>
<!--<tr><td colspan="<?php echo $colspan1; ?>" style=" border:1px solid #F2F2F2; text-align:right;">
GST &nbsp;
</td>
<td style=" border:1px solid #F2F2F2; text-align:center;">
<?php print_r($rst['samt']); ?>
</td>
</tr>-->
<?php
}
?>

<tr><td colspan="<?php echo $colspan1; ?>" style=" border:1px solid #F2F2F2; text-align:right;">
<b>Total Taxable Amount &nbsp;</b>
</td>
<td style=" border:1px solid #F2F2F2; text-align:center;">
<b><?php echo sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); ?></b>
</td>
</tr>
<!--<tr><td colspan="<?php echo $colspan1; ?>" style=" border:1px solid #F2F2F2; text-align:right;">
<b>Grand Total &nbsp;</b>
</td>
<td style=" border:1px solid #F2F2F2; text-align:center;">
<b><?php print_r($rst['total']); ?></b>
</td>
</tr>-->
<tr>
    <td colspan="<?php echo $colspan4; ?>">
        <table style="width: 100%;">
            <td style="width: 216px; padding-left: 4px; border-right: 1px solid #f5f5f5;">
                <b>Note: <br></b>
<!--<pre style=" font-family:verdana; font-size:9px;font-family: verdana;  width: 350px; background: #fff;  border: 1px solid #fff;">-->
<p style=" font-family:verdana;     padding-left: 15px; text-align: justify; font-size:11px;font-family: verdana;  width: 350px; background: #fff;  border: 1px solid #fff;">
    
<?php 
$text = $rst['inv_note'];
$newtext = wordwrap($text, 55, "<br />\n");
echo $newtext;
//print_r($rst['inv_note']); 
// echo $gst_typeee."kp"; ?>
   
</p>  
            </td>
            <td style="padding-left:15px;">
                <table style="width: 100%;">
<!--                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td>CGST @</td>
                        <td>150</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td>UTGST @</td>
                        <td>150</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td> IGST @ </td>
                        <td>150</td>
                    </tr>-->
                    <?php 
                    if($gst_typeee == 'IGST')
                    {
                          ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td><b>IGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount); ?></td>
                    </tr>
                 <?php
                    }
                    elseif($gst_typeee == 'UTGST')
                    {
                        ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td><b>UTGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount); ?></td>
                    </tr>
                 <?php  
                    }
                    else{
                      ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td><b>CGST Amount: </b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td><b>SGST Amount:</b></td>
                        <td><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
                    </tr>
                        <?php  
                    }
                    ?>
                    
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td><b>Total Amount After Tax:</b></td>
                        <td><?php print_r($rst['total']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td colspan="2">&nbsp;</td> 
                    </tr>
                    
                </table>  
            </td>
        </table>
    </td>   
</tr>

</table>

<table border=1 style=" border:1px solid #F2F2F2; width:593px;">
<tr><td style=" border:1px solid #F2F2F2; padding-left:8px;">
<b>Amount in Words</b>
</td>
<td colspan="<?php echo $colspan2; ?>" style=" border:1px solid #F2F2F2;">
<i><?php echo $rst['inwords']; ?></i>
</td>
</tr>

<tr><td style=" border:1px solid #F2F2F2; padding-left:8px;">
<b>Payment Mode </b>
</td>
<td colspan="<?php echo $colspan2; ?>" style=" border:1px solid #F2F2F2;">
<i><?php echo $rst['mode']; ?></i>
</td>
</tr>
 

</table>

</div>
<div style="text-align:right;width:595px;">
<img src="../../admin/images/stamp<?php echo $rst2['sno'] ?>.jpg" width="165px"  alt="">
</div>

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


			<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width print_act" style="font-size:11px;">
              <tr>
                <td class="style2" style="width:38%"><a href="invoice_email.php?nid=<?php echo $rst['invoice_no'] ?>">Send Email</a></td>
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print</a></div></td>
                <td class="style2"><a href="invoice_pdf.php?nid=<?php echo $rst['invoice_no'] ?>" download="Invoice">Save as PDF</a></td>
				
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
<?php
}
	 ?>