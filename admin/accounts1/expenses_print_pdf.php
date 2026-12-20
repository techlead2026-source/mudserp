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
    		$aaa="where date between '".$s_date."' and '".$e_date."' and emp_name like '%".$_GET['userid']."%'  and sno like '%".$_GET['e_id']."%' and type like '%".  mysql_real_escape_string($_GET['acc_n1'])."%' and company='".$_SESSION['company']."'";
       
              }
              else {
//                 
                  $aaa="where company='".$_SESSION['company']."'and date between '".$s_date."' and '".$e_date."'";
                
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
                                                    Expenses Register (<?php echo $row_comp['gst'];?>)<br><br>
                                               <?php echo date('d-M-Y',strtotime($s_date))." To ".date('d-M-Y',strtotime($e_date)); ?>
                                                </th>  
                                            </tr>
                                            <tr>
                                                <th colspan="8" class="th1">&nbsp;</th>  
                                            </tr>
                                            <tr>
                                                <th>S.No.</th> 
                                                <th>Date</th> 
                                                <th>Exp-id</th>
                                                <th>Payee Name</th>
                                                <th>Bill/Voucher No.</th> 
                                                <th>Taxable Amount </th>
                                                <th>GST Type</th> 
                                                <th>GST Amount</th> 
                                            </tr>
                                            <tr>
                                                <th colspan="8" class="th">&nbsp;</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans="select * from emp_expenses $aaa and expenses_type!='Fixed Assets' and b_id=0 ORDER BY `date` ASC";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        
        echo"<tr>"
        . "<td>".$i."</td>"
        . "<td>".date('d-M-Y',strtotime($rowtrans['date']))."</td>"
        . "<td>".$rowtrans['sno']."</td>";
         echo "<td>".mb_substr($rowtrans['emp_name'],0,25)."</td>";
        echo "<td>".$rowtrans['voucher']."</td>";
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