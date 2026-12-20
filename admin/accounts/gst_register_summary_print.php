<!DOCTYPE html>
 
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/gst_register_summary_print', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
 
	 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
//    /* ------------- */ include_once("head.php");  /* ---------- */
//    /* ------------- */ include_once("header.php");  /* ---------- */
//    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		$e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		 
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if($_REQUEST['search'] == 'search')
              {
            $aaa="where p_date between '".$s_date."' and '".$e_date."' and    gst_type like '%".  mysql_real_escape_string($_REQUEST['gst_type'])."%' and company='".$_SESSION['company']."'";
              }
              else {
                $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
              }
        
   $qry_cus="select * from user where level='admin' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_comp=mysql_fetch_array($rs_cus);
    ?>
    <!----------------------- Start : Your page Content ----------------------->
    <style>
        tr
        {
            text-align:left;
        }
    .th{  border-top: 1px solid #f5f5f5;    }
    .th1{  border-bottom: 1px solid #f5f5f5;    }
    </style>
 
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
         


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                     
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                   &nbsp;
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable">
                                    <table style="width:100%;">
                                        <thead>
                                            <tr style="text-align:center;">
                                                <th colspan="9"><span style="font-size:22px;"><?php echo $_SESSION['company']; ?></span><br>
                                                   GST Report Register (<?php echo $row_comp['gst'];?>)<br><br>
                                               <?php echo date('d-M-Y',strtotime($s_date))." To ".date('d-M-Y',strtotime($e_date)); ?>
                                                </th>  
                                            </tr>
                                            <tr>
                                                <th colspan="9" class="th1">&nbsp;</th>  
                                            </tr>
                                            <tr>
                                               <th>Sno.</th>
                                            <th>Date</th>
                                            <th>Invoice To / Bill By</th>
                                            <th>Vch. Type</th>
                                            <th>Invoice</th>
                                            <!--<th>GSTIN </th>-->
                                            <th>Taxable Amount  </th>
                                            <th>GST Type   </th>
                                            <th>Debit</th>
                                            <th>Credit</th>
                                            </tr>
                                            <tr>
                                                <th colspan="9" class="th">&nbsp;</th> 
                                            </tr>
                                        </thead>
                                        <tbody> 
                                              <?php $total_taxable_amt =$total_dr_amt =$total_cr_amt =0.00; ?><?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans = "select * from sales $aaa and b_id=0 ORDER BY `p_date` ASC";  
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
	 $qry_cus="select * from customer where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_cus=mysql_fetch_array($rs_cus); 
//         $ss_date = $rowtrans['p_date'];
         $ss_date = strtotime($rowtrans['p_date']);
//        $ss_date = date('d-M-Y',strtotime($rowtrans['p_date']));
        $tax_amt = $rowtrans['amt']-$rowtrans['inv_dis'];
        $taxable_amt = sprintf('%0.2f', round($tax_amt, 2));
        $cr_sales = sprintf('%0.2f', round($rowtrans['samt'], 2));
        $arrr_Data[] = array('sno'=>$i,'s_date'=>$ss_date,'customer'=>$rowtrans['customer'],'Voucher_type'=>'Sales','Invoice'=>$rowtrans['invoice'],'gst'=>$row_cus['gst'],'taxable_amt'=>$taxable_amt,'gst_type'=>$rowtrans['gst_type'],'Debit'=>'','Credit'=>$cr_sales);
    $i++;
    }
    $qrytrans1="select * from purchase $aaa and b_id=0 ORDER BY `p_date` ASC";
    $rstrans1 = mysql_query($qrytrans1, $db) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans1)) {
       $qry_cus="select * from vendor where name='".$rowtrans['vendor']."' and company='".$_SESSION['company']."'";	
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_user=mysql_fetch_array($rs_cus);
        
//        $ss_date = $rowtrans['p_date'];
        $ss_date = strtotime($rowtrans['p_date']);
        $tax_amt = $rowtrans['amt']-$rowtrans['inv_dis'];
        $taxable_amt = sprintf('%0.2f', round($tax_amt, 2));
        $dr_pur = sprintf('%0.2f', round($rowtrans['samt'], 2));
        $arrr_Data[] = array('sno'=>$i,'s_date'=>$ss_date,'customer'=>$rowtrans['vendor'],'Voucher_type'=>'Purchase','Invoice'=>$rowtrans['invoice'],'gst'=>$row_cus['gst'],'taxable_amt'=>$taxable_amt,'gst_type'=>$rowtrans['gst_type'],'Debit'=>$dr_pur,'Credit'=>'');
        $i++;
    }
//    echo "<pre>"; 
//   print_r($arrr_Data);  
// echo "</pre>"; 
    $name = 's_date';
   usort($arrr_Data, function ($a, $b) use(&$name){
      return $a[$name] - $b[$name];}); 
    $aggt = (object)$arrr_Data; 
    $ikp=1;
    foreach ($aggt as $so)
    {
        $aer =(object)$so; 
      echo "<tr>";
      echo "<td>$ikp</td>";
//      echo "<td>$aer->sno</td>";
//      echo "<td>".$aer->s_date."</td>";
//      echo "<td>".date('d-M-Y',strtotime($aer->s_date))."</td>";
      echo "<td>".date('d-M-Y',$aer->s_date)."</td>";
       echo "<td>$aer->customer<br>( $aer->gst )</td>";
       echo "<td>$aer->Voucher_type</td>";
       echo "<td>$aer->Invoice</td>";
//       echo "<td>$aer->gst</td>";
       $total_taxable_amt = $total_taxable_amt +$aer->taxable_amt;
       echo "<td>$aer->taxable_amt</td>";
       echo "<td>$aer->gst_type</td>"; 
       $total_dr_amt = $total_dr_amt + $aer->Debit;
       echo "<td>$aer->Debit</td>";
       $total_cr_amt = $total_cr_amt + $aer->Credit;
       echo "<td>$aer->Credit</td>";
      echo "</tr>";
      $ikp++;
    }
    ?>
                                       <tr>
                                                <th colspan="9" class="th1">&nbsp;</th> 
                                            </tr>      
                                        <tr>
                                            <td colspan="5">
                                                <strong>Total</strong>
                                            </td>
                                            <td><?php // echo $total_taxable_am;
                                             $total_taxable = sprintf('%0.2f', round($total_taxable_amt, 2));
                                           echo $total_taxable; ?></td>
                                             <td>&nbsp;</td>
                                            <td><?php  
                                             $total_dr = sprintf('%0.2f', round($total_dr_amt, 2));
                                           echo $total_dr; ?></td>
                                            <td><?php  
                                             $total_cr = sprintf('%0.2f', round($total_cr_amt, 2));
                                           echo $total_cr; ?></td>
                                            </tr>
                                             <tr>
                                                <th colspan="9" class="th">&nbsp;</th> 
                                            </tr>
                                            <tr><td colspan="9" align="center"><a href="#" onclick="window.print();return false;"><br>Print This Document</a></td></tr>
                                        </tbody>
                                    </table>
                                </div>
 
	 
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php // include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>