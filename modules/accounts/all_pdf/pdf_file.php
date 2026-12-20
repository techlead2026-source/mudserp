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
		 
	  $qrytra="select * from invoice where invoice_no='".$invoice_no."' and invoice_to<>'CASH' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <!--<link rel="stylesheet" href="dist/css/AdminLTE.min.css">-->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />-->
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">    
	<!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
    <!--<link rel="stylesheet" type="text/css" href="../css/style.css">-->
     <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
    <!--<link rel="stylesheet" type="text/css" href="css/responsive.css">
	<link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
	 <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	<link href="../../datepicker/jquery.datepick.css" rel="stylesheet">
<?php // include_once('head.php'); ?> 
<!--<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />-->
 

</head>
<body style="margin-left:45px;">
<div style="width:915px; margin:auto; border:1px solid #f5f5f5; padding: 10px;">
<div>
<table style="width:893px;">
<tr>
    <td colspan="2" style="width:296px; padding-left:8px; vertical-align: top;">
<!--<img src="../../admin/images/logo<?php // echo $rst2['sno'] ?>.jpg" height="64px">-->
<!--<img src="<?php // echo $web_url."/admin/".$rst2['logo'] ?>" style="max-height:64px; max-width:120px; ">-->
<img src="<?php echo $lo_url; ?>" style="max-height:64px; max-width:120px; ">
</td> 
</tr>
</table>
</div>
    <hr style="margin:5px 0px;">


<div>
<h4 style="text-align:center;"><U><b>GST INVOICE</b></U></h4>
</div>
<div>
 
<table style=" width:893px;">
    <tr style="border-top: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;">
            <?php 
            if($rst2['add_loc']!='bottom')
            {
            ?>
            <b>M/S <?php echo $company; ?></b>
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
                </tr>
            </table>
            
        </td>
    </tr>
    <tr style="border-top: 1px solid #d2d2d2;border-bottom: 1px solid #d2d2d2;">
        <td colspan="2" style="width:250px;    border-top: 1px solid #d2d2d2;
    border-bottom: 1px solid #d2d2d2;">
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
        <td  colspan="2" style="width:250px; border-left: 1px solid #d2d2d2; border-bottom: 1px solid #d2d2d2;    border-top: 1px solid #d2d2d2;">
            <?php
            $pre_invoice_type =  $rst['invoice_type'];
            if($rst['invoice_type']=='Service')
            {
               
            }
            else{
               ?>
                <table style="width: 100%;    " >
                <tr>
                    <td colspan="2"><strong>&nbsp;&nbsp; Shipped To : </strong> </td> 
                </tr>
                <tr>
                    <td colspan="2" style="     padding-left: 9px;">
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



<div style="margin-top:20px; min-height: 400px;">
<table border=1 style="border:1px solid #d2d2d2; width:893px; ">
<?php

$i=1;
$qrytrans="select * from sales where invoice='".$rst['invoice_no']."'  and customer<>'CASH'  and company='".$company."' order by p_date";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	$txt_amount=0;  
while ($rowtrans = mysql_fetch_array($rstrans))
{
//    echo $rst['invoice_type'];
//    echo 'test'.$rowtrans['gst_type'].'test';
    $gst_typeee = $rowtrans['gst_type'];
//    ---------------------Discount====================
    $qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$company."'";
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
                 echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
        }
        else
        {
            $ab_col =3;
             echo'<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">HSN/SAC</th>';
             echo '<th rowspan="2" style="text-align:center; border:1px solid #d2d2d2;">Qty.</th>'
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
$qry_pre="select * from sales_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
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
       <?php $asize =  (381)-(18*($i-1)); ?>
        <?php
        $all_td = $colspan1+1;
        $asize_pag = round($asize/18);
        for($p=0;$p<$asize_pag;$p++){
            echo "<tr>";
            for($ikk=0;$ikk<$all_td;$ikk++){
                 echo"<td style='text-align:center; border:1px solid #d2d2d2;     border-right: 1px solid #d2d2d2;    border-bottom: 1px solid #fff;   border-top: 1px solid #fff;'>&nbsp;</td>";
            }
             echo "</tr>";
        }
        ?> 
   
 <tr><td colspan="<?php echo $colspan1; ?>" style="text-align:right;border:1px solid #d2d2d2; ">
<?php if($rowtrans1['inv_dis']>0)
    { ?>Total Discount : <?php echo $rowtrans1['inv_dis']; } ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gross Total &nbsp;</b>
</td>
<td style="text-align:center;border:1px solid #d2d2d2; ">
<b><?php print_r($rst['total']); ?></b>
</td>
</tr> 

            
<tr>
    <td style="border:1px solid #d2d2d2; " colspan="<?php echo $colspan1+1; ?>">
        <b>Amount in Words :</b><i> <?php echo $rst['inwords']; ?></i>
    </td>
</tr>
<tr>
    <td style="border:1px solid #d2d2d2; " colspan="<?php echo $colspan1+1; ?>">
        <b>Payment Mode :</b><i> <?php echo $rst['mode']; ?></i>
    </td>
</tr> 



 
    <tr>
     <td style="border:1px solid #d2d2d2; "  colspan="<?php echo $colspan1+1; ?>">
         &nbsp;
     </td>
 </tr>
 <?php
  $new_colspan = ($colspan1+1);
   if(($gst_typeee == 'IGST') || ($gst_typeee == 'UTGST')){
       $newcol=$new_colspan/2;
       $newrow='4';
   } else{
        $newcol=$new_colspan/2;
       $newrow='5';
   }
//   echo $newcol."KKR";
 ?>
<tr>
    <td  style="border:1px solid #d2d2d2; " colspan="<?php echo $newcol; ?>" rowspan="<?php echo $newrow; ?>"> &nbsp;</td>   
      <td style="border:1px solid #d2d2d2; "   colspan="<?php echo $newcol-1; ?>" style=" padding-left: 4px;  border-right: 1px solid #fff;  border: 1px solid #d2d2d2;"><b>Tax Summary  </b></td>
    <td  style="    border: 1px solid #d2d2d2;">&nbsp;</td>
    
</tr>
<tr>
    <td  colspan="<?php echo $newcol-1; ?>" style=" padding-left: 4px;    border: 1px solid #d2d2d2;"><b>Total Taxable Amount </b></td>
    <td  style="    border: 1px solid #d2d2d2;"><?php echo sprintf("%.2f", $rst['amt']-$rowtrans1['inv_dis']); ?></td>
    </tr>
      <?php 
            if($gst_typeee == 'IGST')
            {
                  ?>
    <tr>
    <td style="border:1px solid #d2d2d2; "  colspan="<?php echo $newcol-1; ?>"><b>IGST Amount: </b></td>
    <td style="border:1px solid #d2d2d2; "  ><?php echo sprintf("%.2f", $txt_amount); ?></td>
    </tr>
     <?php
                    }
                    elseif($gst_typeee == 'UTGST')
                    {
                        ?>
    <tr>
    <td style="border:1px solid #d2d2d2; "  colspan="<?php echo $newcol-1; ?>"><b>UTGST Amount: </b></td>
    <td style="border:1px solid #d2d2d2; "  ><?php echo sprintf("%.2f", $txt_amount); ?></td>
    </tr>
     <?php  
                    }
                    else{
                      ?>
    <tr>
    <td style="border:1px solid #d2d2d2; "   colspan="<?php echo $newcol-1; ?>"><b>CGST Amount: </b></td>
    <td style="border:1px solid #d2d2d2; " ><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
    </tr>
    <tr>
    <td  style="border:1px solid #d2d2d2; " colspan="<?php echo $newcol-1; ?>"><b>SGST Amount:</b></td>
    <td style="border:1px solid #d2d2d2; "><?php echo sprintf("%.2f", $txt_amount/2); ?></td>
    </tr>
      <?php  
                    }
                    ?>

<tr>
    <td  colspan="<?php echo $newcol-1; ?>" style=" padding-left: 4px;    border: 1px solid #d2d2d2;"><b><b>Total Amount After Tax:</b></b></td>
    <td   style="    border: 1px solid #d2d2d2;"><?php print_r($rst['total']); ?></td>
    </tr>
 
    <tr>
        <td colspan="<?php echo $colspan1-1; ?>" style="border:1px solid #d2d2d2; " >
            <b>Terms and Conditions: <br></b>
<pre style=" font-family:verdana; font-size:9px;font-family: verdana;  background: #fff;  border: 1px solid #fff; border-right: 0px;">
<?php echo $rst['inv_note']; ?> </pre>
        </td>
        <td colspan="2" style="text-align:right;   border:1px solid #d2d2d2;padding-right: 18px;">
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


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?> <br>This is Computer Generated Proforma Invoice.
</p> 

			 
			 
			</div>
</body>
</html>
  