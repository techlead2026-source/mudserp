<!DOCTYPE html>
 
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/List Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
 
	 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
//    /* ------------- */ include_once("head.php");  /* ---------- */
//    /* ------------- */ include_once("header.php");  /* ---------- */
//    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		
		if(isset($_REQUEST['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}
//		if($_REQUEST['s_date'] !='')
//		{
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
//		}
//		else
//		{
//		$s_date = date('Y-m-d');
//		}
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if($_REQUEST['search'] == 'search')
              {
    			 //--N.K. BHARTI - 22-Mar-2017
                  //$cashinv = $_REQUEST['cashinv'] != "" ? ($_REQUEST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                  $aaa="where p_date between '".$s_date."' and '".$e_date."' and customer like '%".$_REQUEST['userid']."%' and sno like '%".$_REQUEST['s_id']."%' and service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and company='".$_SESSION['company']."'";
//                 $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&customer=".$_REQUEST['userid']."&sales_id=".$_REQUEST['s_id']."&service=".$_REQUEST['service'].""; 
                         
              }
              else {
//                   $cc_ser ="";
                    $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
                
//                  $aaa="where company='".$_SESSION['company']."'";
                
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
                                                    Sales/Service Register (<?php echo $row_comp['gst'];?>)<br><br>
                                               <?php echo date('d-M-Y',strtotime($s_date))." To ".date('d-M-Y',strtotime($e_date)); ?>
                                                </th>  
                                            </tr>
                                            <tr>
                                                <th colspan="9" class="th1">&nbsp;</th>  
                                            </tr>
                                            <tr>
                                                <th>S.No.</th> 
                                                <th>Date</th> 
                                                <th>Sales ID</th>
                                                <th>Invoice To</th>
                                                <th>Invoice No.</th> 
												<th>Sub Company</th>
                                                <th>Taxable Amount </th>
                                                <th>GST Type</th> 
                                                <th>GST Amount</th> 
                                            </tr>
                                            <tr>
                                                <th colspan="9" class="th">&nbsp;</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans = "select * from sales $aaa and b_id=0 ORDER BY `p_date` ASC";  
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
       if($rowtrans['od'] == 0)
		{
		$page = 'sales1.php';
		}
		else
		{
		$page = 'update_od.php';
		}
		
		
		if($rowtrans['paid']+$rowtrans['tds'] == 0)
		{
			$editpage = 'sales_e.php';
		}
		else
		{
			$editpage = 'sales1.php';
		}
                
                if($rowtrans['customer']=='CASH')
                {
                    $print='print_cash_bill.php';
                }
                else
                {
                    $print='print_invoice.php';
                }
		
	 $qry_cus="select * from customer where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_cus=mysql_fetch_array($rs_cus);
 
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr>"
        . "<td>".$i."</td>"
        . "<td>".date('d-M-Y',strtotime($rowtrans['p_date']))."</td>"
        . "<td>".$rowtrans['sno']."</td>";
         echo "<td>".$rowtrans['customer']."<br>(".$row_cus['gst'].")</td>";
        echo "<td>".$rowtrans['invoice']."</td>";

$sub_company_name = '';

$qry_sub_company = "
    SELECT cim.short_company
    FROM invoice i
    LEFT JOIN company_invoice_master cim
        ON cim.id = i.sub_company
       AND cim.company_id = '".(int)$_SESSION['company_id']."'
    WHERE i.invoice_no = '".mysql_real_escape_string($rowtrans['invoice'])."'
      AND i.company = '".mysql_real_escape_string($_SESSION['company'])."'
    LIMIT 1
";

$rs_sub_company = mysqli_query($conn, $qry_sub_company)
    or die(mysqli_error($conn));

if ($row_sub_company = mysqli_fetch_assoc($rs_sub_company)) {
    $sub_company_name = $row_sub_company['short_company'];
}

echo "<td>".htmlspecialchars($sub_company_name)."</td>";

$tax_amt = $rowtrans['amt']-$rowtrans['inv_dis'];
        
      echo "<td><span style='padding:2px !important;'>".sprintf('%0.2f', round($tax_amt, 2))."</span>"
            . "</td>"; // --- Total Discount
     echo "<td>".$rowtrans['gst_type']."</td>";
    echo "<td>".sprintf('%0.2f', round($rowtrans['samt'], 2))."</td>" ;		 // --- Net  Price
	    		 // --- Net  Price
	    
		
		
		//echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
    	echo "</tr>";
    
    $i++;
    }
    ?>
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