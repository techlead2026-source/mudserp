<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Recommended Report/GST Report', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
// BEGIN select reports type
  $qry_report="select id,type from acc_report_type";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $report_type='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $report_type.='<option value="'.$row_report['id'].'">'.$row_report['type'].'</option>';
   }
// END select reports type	
	$qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db)); 
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 


            
                      if(isset($_REQUEST['submit']))
                        {
                            $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
                            $e_date = date('Y-m-d',strtotime($_REQUEST['e_date'])); 
                            $gst_type =$_REQUEST['gst_type'];
                             $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&gst_type=".$_REQUEST['gst_type']."&search=search"; 
                        }
                        else{
                             $s_date= date('Y')."-04-01";
                            $e_date= date('Y-m-d'); 
//                           $s_date= date('Y-m')."-01";
//                            $e_date = date('Y-m-d');
                            $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                        }
                    
   ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Accounting & Finance</a></li>
                <li>Recommended Reports</li>
                <li class="active">GST Report Summary</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">   
			<h1>GST Report Summary</h1>
         </div>
		 <div class="col-md-8 col-sm-8 col-xs-8">   
			<ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="report_gst_print.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> 
<!--                <li class="">
                    -------------------PRINT STATEMENT : START -------------------------------------
                    --------------------------------------------------------
                    <form role="form" method="post" action="report_gst_print.php" target="_blank" style="margin-right:10px;float:right;">
                       <input type="hidden" name="e_year" value="<?php echo $yr; ?>">
           <input type="hidden" name="s_year" value="<?php echo $pyr; ?>">
           <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>-->
                
             </ul>
			 <form class="mart15" method="post" action="report_select.php" style="float:right; width:90%">
					<div class="col-md-5">
						<div class="form-group">
							<select class="form-control" onchange="selectReport(this.value)" required>
							<?php echo $report_type; ?>
							</select>
						</div>
					</div>
					<div class="col-md-7">
						<div class="form-group">
							<select name="select_report" id="select_report" class="form-control" onchange="this.form.submit()" required>
							</select>
						</div>
					</div>
		</form>
		

			 </div>
		</div>
        </section>
         


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                   
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="report_gst.php">
                            <div class="col-md-2 no-padding">
                                <input type="text" name="s_date" id="s_date" class="form-control" value="<?php echo date('d-m-Y',strtotime($s_date)); ?>" placeholder="Select Start Date">
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                         <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y',strtotime($e_date));;?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <select name="gst_type" class="form-control">
                                        <option value="">Select GST Type</option>
                                        <option value="SGST">SGST</option>
                                        <option value="CGST">CGST</option>
                                        <option value="IGST">IGST</option>
                                        <option value="UTGST">UTGST</option>
                                    </select>
                                </div>
                            </div>
                           <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Submit" class="btn blue">
                                </div>
                            </div>
						</form>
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
                    <div class="col-md-6">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>GST Report
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="responsive-table">
                                    <table class="table table-responsive">
                                        <tr>
                                            <th> GST Type </th>
                                            <th> GST %</th>
                                            <th> Input GST</th>
                                            <th> Output GST</th>
                                            <th> Net Payable</th>
                                        </tr>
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
                                        ?>  </table>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Total GST Summary
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="responsive-table">
                                    <table class="table table-responsive">
                                        <tr>
                                            <th> GST Type </th>                                             
                                            <th> Input GST</th>
                                            <th> Output GST</th>
                                            <th> Net Payable</th>
                                        </tr> 
                                         <tr><th>CGST</th><td><?php echo sprintf('%0.2f', round($total_cgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_cgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_cgst, 2)); ?></td></tr>
                                       <tr><th>SGST</th><td><?php echo sprintf('%0.2f', round($total_sgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_sgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_sgst, 2)); ?></td></tr>
                                       <tr><th>IGST</th><td><?php echo sprintf('%0.2f', round($total_igst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_igst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_igst, 2)); ?></td></tr>
                                       <tr><th>UTGST</th><td><?php echo sprintf('%0.2f', round($total_utgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($out_total_utgst, 2)); ?></td><td><?php echo sprintf('%0.2f', round($net_total_utgst, 2)); ?></td></tr> 
                                       <tr><th>Total Payable GST</th><td><?php echo sprintf('%0.2f', round($total_cgst+$total_sgst+$total_igst+$total_utgst, 2));//$total_cgst+$total_sgst+$total_igst+$total_utgst; ?></td>
                                           <td><?php echo sprintf('%0.2f', round($out_total_cgst+$out_total_sgst+$out_total_igst+$out_total_utgst, 2)); ?></td>
                                           <td><?php echo sprintf('%0.2f', round($net_total_cgst+$net_total_sgst+$net_total_igst+$net_total_utgst, 2)); // $net_total_cgst+$net_total_sgst+$net_total_igst+$net_total_utgst; ?></td></tr> 
                                    </table>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
							 
                </div>
            </div>
                        <!--END SAMPLE TABLE PORTLET-->        
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<script>
function selectReport(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("select_report").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","selectReport.php?q="+str,true);
        xmlhttp.send();
    }
}

</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <?php
} //end of check login if condition
?>