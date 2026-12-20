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
        $gst_type = $_REQUEST['gst_type'];
              }
              else {
                  $gst_type="";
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
                                                <th colspan="8"><span style="font-size:22px;"><?php echo $_SESSION['company']; ?></span><br>
                                                   GST Report Summary (<?php echo $row_comp['gst'];?>)<br><br>
                                               <?php echo date('d-M-Y',strtotime($s_date))." To ".date('d-M-Y',strtotime($e_date)); ?>
                                                </th>  
                                            </tr>
                                            <tr>
                                                <th colspan="8" class="th1">&nbsp;</th>  
                                            </tr>
                                             
                                        </thead>
                                        <tbody>  
                                            <tr>
                                                <td colspan="4" style="    vertical-align: top;    border-right: 1px solid;">
                                                     <div class="caption pull-left" style="text-align: center;font-size: 21px;">
                                    GST Report
                                </div>
                                                     <?php
                      $gst_type="";
                      
                        function all_max_id($s_date,$e_date)
                        {
                            $all = array();
                            if($gst_type!='')
                            {
                              $ab = "and gst_type ='.$gst_type.'";
                            }
                            $qry_pre="select * from sales where p_date BETWEEN '$s_date' AND '$e_date' $ab  and company='".$_SESSION['company']."'";
                            $rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
                            while($row_pre=mysql_fetch_array($rs_pre))
                            {
                              $all[] = $row_pre['maxid'];  
                            }
                            return $all;
                        }
                        function pur_all_max_id($s_date,$e_date)
                        {
                            $all = array();
                             
                          $qry_pre="select * from purchase where p_date BETWEEN '$s_date' AND '$e_date' $ab  and company='".$_SESSION['company']."'";
                            $rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
                            while($row_pre=mysql_fetch_array($rs_pre))
                            {
                              $all[] = $row_pre['maxid'];  
                            }
                            return $all;
                        }
                        function tax_slab_gst_cal($per,$s_date,$e_date,$type)
                        {
                            $ob=0;
                           $abb = all_max_id($s_date,$e_date);
//                           print_r($abb);
                           $max_id = implode("','",$abb);
//                           echo $max_id;
                           $ab_tax =$type."_amt";
                      $rs_ob="select sum($ab_tax) as g_amount from sales_pre where $type='".$per."' and maxid in ('".$max_id."')  and company_id='".$_SESSION['company_id']."'";
                            $rs_sal=mysql_query($rs_ob) or die(mysql_error($db));
                        $row_sa=mysql_fetch_array($rs_sal); 
                            $ob=$row_sa['g_amount'];
                            return $ob;
                        }
                        function all_expense($per,$s_date,$e_date,$type)
                        {
                            $ob=0;
                            $aaa="where date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
                           $ab_tax =$type."_amt";
                            $abw = "select sum($ab_tax) as e_amount from emp_expenses  $aaa and $type='".$per."' and expenses_type!='Fixed Assets' and b_id=0";
                            $rs_exp=mysql_query($abw) or die(mysql_error($db));
                           $row_ex=mysql_fetch_array($rs_exp); 
                            $ob=$row_ex['e_amount'];
                            return $ob;
                        }
                        function tax_slab_gst_cal_pur($per,$s_date,$e_date,$type)
                        {
                            $ob1=0;
                           $abb = pur_all_max_id($s_date,$e_date);
//                           print_r($abb);
//                           $max_id = implode(",",$abb);
                           $max_id = implode("','",$abb);
//                           echo $max_id;
                           $ab_tax =$type."_amt";
                        $rs_ob="select sum($ab_tax) as p_amount from purchase_pre where  $type='".$per."' and maxid in ('".$max_id."')  and company_id='".$_SESSION['company_id']."'";
                            $rs_sal=mysql_query($rs_ob) or die(mysql_error($db));
                        $row_sa=mysql_fetch_array($rs_sal); 
                            $ob=$row_sa['p_amount'];
                           $a_exp = all_expense($per,$s_date,$e_date,$type);
                           $ob1 = $ob+$a_exp;
                            return $ob1;
                        }
                       
                        ?>
                     
                            
                                    <table class="table table-responsive" style="width: 100%">
                                        <tr><td colspan="5" style="
    border-top: 1px solid #969292;
"></td></tr>
                                        <tr>
                                            <th> GST Type </th>
                                            <th> GST %</th>
                                            <th> Input GST</th>
                                            <th> Output GST</th>
                                            <th> Net Payable</th>
                                        </tr>
                                        <tr><td colspan="5" style="
    border-top: 1px solid #969292;
"></td></tr>
                                         <?php 
                                        $arr = array('5','12','18','28');
//                                        print_r($arr);
                                        $total_utgst = $total_igst= $total_sgst= $total_cgst=0;
                                        $out_total_cgst =$out_total_sgst=$out_total_igst=$out_total_utgst=0;
                                        $net_total_cgst=$net_total_sgst=$net_total_igst=$net_total_utgst=0;
                                        foreach($arr as $tax_per)
                                        {
                                            $out_put=$a_in=$a_put=0;
                                            if(($_REQUEST['gst_type'] == '') || ($_REQUEST['gst_type'] == 'CGST'))
                                            {
                                           echo "<tr>"
                                            . "<td>CGST</td>" 
                                            . "<td>$tax_per</td>" 
                                            . "<td>";
                                            $a_in =tax_slab_gst_cal($tax_per/2,$s_date,$e_date,'CGST');
                                           $t_in = sprintf('%0.2f', round($a_in, 2));
                                           echo $t_in;
                                           echo "</td>"; 
                                            echo "<td>";
                                           $a_put = tax_slab_gst_cal_pur($tax_per/2,$s_date,$e_date,'CGST');
//                                           echo $a_put;
                                            $t_put = sprintf('%0.2f', round($a_put, 2));
                                           echo $t_put;
                                           echo "</td>";  
                                           $out_put = $a_in - $a_put;
                                           $t_out_put = sprintf('%0.2f', round($out_put, 2));
                                           echo "<td>".$t_out_put."</td>"   
                                            . "</tr>"; 
                                           $total_cgst +=$a_in; 
                                           $out_total_cgst +=$a_put; 
                                           $net_total_cgst +=$out_put;
                                            }
                                            if(($_REQUEST['gst_type'] == '') || ($_REQUEST['gst_type'] == 'SGST'))
                                            {
                                           echo "<tr>"
                                            . "<td>SGST</td>" 
                                            . "<td>$tax_per</td>" 
                                            . "<td>";
                                             $a_in =tax_slab_gst_cal($tax_per/2,$s_date,$e_date,'SGST');
                                          $t_in = sprintf('%0.2f', round($a_in, 2));
                                           echo $t_in;
                                           echo "</td>"; 
                                            echo "<td>";
                                           $a_put = tax_slab_gst_cal_pur($tax_per/2,$s_date,$e_date,'SGST');
                                            $t_put = sprintf('%0.2f', round($a_put, 2));
                                           echo $t_put;
                                           echo "</td>";  
                                           $out_put = $a_in - $a_put;
                                           $t_out_put = sprintf('%0.2f', round($out_put, 2));
                                           echo "<td>".$t_out_put."</td>"  
                                            . "</tr>"; 
                                            $total_sgst +=$a_in; 
                                            $out_total_sgst +=$a_put; 
                                            $net_total_sgst +=$out_put;
                                            }
                                             if(($_REQUEST['gst_type'] == '') || ($_REQUEST['gst_type'] == 'IGST'))
                                            {
                                           echo "<tr>"
                                            . "<td>IGST</td>" 
                                            . "<td>$tax_per</td>" 
                                            . "<td>";
                                            $a_in =tax_slab_gst_cal($tax_per,$s_date,$e_date,'IGST');
                                           $t_in = sprintf('%0.2f', round($a_in, 2));
                                           echo $t_in;
                                           echo "</td>"; 
                                            echo "<td>";
                                           $a_put = tax_slab_gst_cal_pur($tax_per,$s_date,$e_date,'IGST');
                                           $t_put = sprintf('%0.2f', round($a_put, 2));
                                           echo $t_put;
                                           echo "</td>";  
                                           $out_put = $a_in - $a_put;
                                           $t_out_put = sprintf('%0.2f', round($out_put, 2));
                                           echo "<td>".$t_out_put."</td>"  
                                            . "</tr>"; 
                                             $total_igst +=$a_in; 
                                            $out_total_igst +=$a_put; 
                                            $net_total_igst +=$out_put;
                                            }
                                              if(($_REQUEST['gst_type'] == '') || ($_REQUEST['gst_type'] == 'UTGST'))
                                            {
                                           echo "<tr>"
                                            . "<td>UTGST</td>" 
                                            . "<td>$tax_per</td>" 
                                            . "<td>";
                                            $a_in =tax_slab_gst_cal($tax_per,$s_date,$e_date,'UTGST');
                                           $t_in = sprintf('%0.2f', round($a_in, 2));
                                           echo $t_in;
                                           echo "</td>"; 
                                            echo "<td>";
                                           $a_put = tax_slab_gst_cal_pur($tax_per,$s_date,$e_date,'UTGST');
                                           $t_put = sprintf('%0.2f', round($a_put, 2));
                                           echo $t_put;
                                           echo "</td>";  
                                           $out_put = $a_in - $a_put;
                                            $t_out_put = sprintf('%0.2f', round($out_put, 2));
                                           echo "<td>".$t_out_put."</td>"  
                                            . "</tr>"; 
                                            $total_utgst +=$a_in; 
                                            $out_total_ugst +=$a_put; 
                                            $net_total_ugst +=$out_put;
                                            }
                                        } 
                                        ?> 
                                     <tr><td colspan="5" style="
    border-top: 1px solid #969292;
"></td></tr>
                                    </table>
                                    
                                
                             </td>
                             <td colspan="4" style="    vertical-align: top;">
                                 <div class="caption pull-left" style="text-align: center;font-size: 21px;">
                                     Total GST Summary
                                </div>
                                 <table class="table table-responsive" style="width: 100%">
                                     <tr><td colspan="5" style="
    border-top: 1px solid #969292;
"></td></tr>
                                        <tr>
                                            <th> GST Type </th>                                             
                                            <th> Input GST</th>
                                            <th> Output GST</th>
                                            <th> Net Payable</th>
                                        </tr>
                                          <tr><td colspan="4" style="
    border-top: 1px solid #969292;
"></td></tr>
                                           <tr><th>CGST</th><td><?php echo sprintf('%0.2f', round($total_cgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_cgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_cgst, 2)); ?></td></tr>
                                       <tr><th>SGST</th><td><?php echo sprintf('%0.2f', round($total_sgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_sgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_sgst, 2)); ?></td></tr>
                                       <tr><th>IGST</th><td><?php echo sprintf('%0.2f', round($total_igst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_igst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_igst, 2)); ?></td></tr>
                                       <tr><th>UTGST</th><td><?php echo sprintf('%0.2f', round($total_utgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_utgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_utgst, 2)); ?></td></tr> 
                                        <tr><td colspan="4" style="
    border-top: 1px solid #969292;
"></td></tr><tr><th>Total Payable GST</th><td><?php echo sprintf('%0.2f', round($total_cgst+$total_sgst+$total_igst+$total_utgst, 2));//$total_cgst+$total_sgst+$total_igst+$total_utgst; ?></td>
                                           <td><?php echo sprintf('%0.2f', round($out_total_cgst+$out_total_sgst+$out_total_igst+$out_total_utgst, 2)); ?></td>
                                           <td><?php echo sprintf('%0.2f', round($net_total_cgst+$net_total_sgst+$net_total_igst+$net_total_utgst, 2)); // $net_total_cgst+$net_total_sgst+$net_total_igst+$net_total_utgst; ?></td></tr>    <tr><td colspan="4" style="
    border-top: 1px solid #969292;
"></td></tr>   
                                 </table>
                                                </td>
                                            </tr>
                                            <tr><td colspan="8" align="center"><a href="#" onclick="window.print();return false;"><br>Print This Document</a></td></tr>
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