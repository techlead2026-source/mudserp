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


//            if(isset($_POST['submit']))
//              { 
//                    
//              }
//            else
//            {		 
//                $e_date = $yr."-03-31";
//                $s_date = $pyr."-04-01"; 
//            }
          
                if(isset($_REQUEST['submit']))
                  {
                   
                      $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
                      $e_date = date('Y-m-d',strtotime($_REQUEST['e_date'])); 
                      $gst_type =$_REQUEST['gst_type'];
                    $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&gst_type=".$_REQUEST['gst_type']."&search=search"; 
      
                        $aaa="where p_date between '".$s_date."' and '".$e_date."' and    gst_type like '%".  mysql_real_escape_string($_REQUEST['gst_type'])."%' and company='".$_SESSION['company']."'";
                    }
                  else{ 
                     $s_date= date('Y')."-04-01";
                     $e_date= date('Y-m-d'); 
                       $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                        $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
                
                  }
                    ?>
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
                <li>GST Repor</li>
                <li class="active">GST Report Register</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">   
			<h1>GST Report Register</h1>
         </div>
		 <div class="col-md-8 col-sm-8 col-xs-8">   
			<ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="gst_register_summary_print.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> 
<!--                <li class="">
                    -------------------PRINT STATEMENT : START -------------------------------------
                    --------------------------------------------------------
                    <form role="form" method="post" action="gst_register_summary_print.php?p=1<?php echo $cc_ser; ?>" target="_blank" style="margin-right:10px;float:right;">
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
                        <form class="mart15" method="get" action="gst_register_summary.php">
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
                        
                        ?>
                    <div class="col-md-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>GST Register Summary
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
                                        <?php $total_taxable_amt =$total_dr_amt =$total_cr_amt =0.00; ?>
                                        <?php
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