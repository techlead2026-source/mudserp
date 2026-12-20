<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Edit Bank Transaction Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	//======== START : SMS FUNCTION =================================

$qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
	 $qrytransv="select * from borrowing_trans where brw_id='".$_GET['id']."' and payment <> '0.00' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  $qry_borrow="select * from borrowing where sno='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rs_borrow = mysql_query($qry_borrow, $db) or die (mysql_error($db));
      $row_borrow = mysql_fetch_assoc($rs_borrow);
	  
//	 if (isset($_POST['submit']))
//         {
//		 $p_date = date('Y-m-d',strtotime($_POST['p_date']));
//		 
//      $qry_borrow="select * from borrowing where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
//      $rs_borrow = mysql_query($qry_borrow, $db) or die (mysql_error($db));
//      $row_borrow = mysql_fetch_assoc($rs_borrow);
//             
//$query="update borrowing set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($p_date)."',mode='".mysql_real_escape_string($_POST['draft'])."',acc_for='".mysql_real_escape_string($_POST['for'])."',ref_no='".mysql_real_escape_string($_POST['ref_no'])."',remark='".mysql_real_escape_string($_POST['remark'])."' where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
//$rstran = mysql_query($query, $db) or die (mysql_error($db));
//		 
//    	
//$query1="update borrowing_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($p_date)."',mode='".mysql_real_escape_string($_POST['draft'])."',ref_no='".mysql_real_escape_string($_POST['ref_no'])."',remark='".mysql_real_escape_string($_POST['remark'])."' where brw_id='".$_POST['cid']."' and payment = '".$_POST['borrow']."' and company_id='".$_SESSION['company_id']."'";
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//
//
//$query3="update bank_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($p_date)."',p_mode='".mysql_real_escape_string($_POST['draft'])."',service='".mysql_real_escape_string($_POST['for'])."',draft='".mysql_real_escape_string($_POST['ref_no'])."' where b_id='".mysql_real_escape_string($_POST['bid'])."' and company_id='".$_SESSION['company_id']."'";
//$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
//
//$qry_ob="update opening_blnc set date='".mysql_real_escape_string($p_date)."' where b_id='".mysql_real_escape_string($_POST['cid'])."'";
//$exe_ob=mysql_query($qry_ob, $db) or die (mysql_error($db));
//
//
//$qry_ob="update profit_loss set date='".$p_date."' where (invest_id='".$_POST['cid']."' or loan_id='".$_POST['cid']."' or deposit_id='".$_POST['cid']."' or withdraw_id='".$_POST['cid']."' or adv_rcv_id='".$_POST['cid']."' or adv_paid_id='".$_POST['cid']."' or receiver_ob_id='".$_POST['cid']."' or investment_ob_id='".$_POST['cid']."' or loan_ob_id='".$_POST['cid']."' or cptl_acc_id='".$_POST['cid']."') and company_id='".$_SESSION['company_id']."' and (amount = '".$_POST['borrow']."' or debit = '".$_POST['borrow']."') and date='".$row_borrow['date']."'";
//$exe_ob=mysql_query($qry_ob, $db) or die (mysql_error($db));
//
//print'<script>alert ("Updated Successfully");</script>';  
//echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>"; 
//}	


if (isset($_POST['submit']))
         {
      $qry_borrow="select * from borrowing where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
      $rs_borrow = mysql_query($qry_borrow, $db) or die (mysql_error($db));
      $row_borrow = mysql_fetch_assoc($rs_borrow);
             
$query="update borrowing set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($_POST['p_date'])."',mode='".mysql_real_escape_string($_POST['draft'])."',acc_for='".mysql_real_escape_string($_POST['for'])."',ref_no='".mysql_real_escape_string($_POST['ref_no'])."',remark='".mysql_real_escape_string($_POST['remark'])."' where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));
		 
    	
$query1="update borrowing_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($_POST['p_date'])."',mode='".mysql_real_escape_string($_POST['draft'])."',ref_no='".mysql_real_escape_string($_POST['ref_no'])."',remark='".mysql_real_escape_string($_POST['remark'])."' where brw_id='".$_POST['cid']."' and payment = '".$_POST['borrow']."' and company_id='".$_SESSION['company_id']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));


$query3="update bank_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($_POST['p_date'])."',p_mode='".mysql_real_escape_string($_POST['draft'])."',service='".mysql_real_escape_string($_POST['for'])."',draft='".mysql_real_escape_string($_POST['ref_no'])."' where b_id='".mysql_real_escape_string($_POST['bid'])."' and company_id='".$_SESSION['company_id']."'";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_ob="update opening_blnc set date='".mysql_real_escape_string($_POST['p_date'])."' where b_id='".mysql_real_escape_string($_POST['cid'])."'";
$exe_ob=mysql_query($qry_ob, $db) or die (mysql_error($db));


$qry_ob="update profit_loss set date='".$_POST['p_date']."' where (invest_id='".$_POST['cid']."' or loan_id='".$_POST['cid']."' or deposit_id='".$_POST['cid']."' or withdraw_id='".$_POST['cid']."' or adv_rcv_id='".$_POST['cid']."' or adv_paid_id='".$_POST['cid']."' or receiver_ob_id='".$_POST['cid']."' or investment_ob_id='".$_POST['cid']."' or loan_ob_id='".$_POST['cid']."' or cptl_acc_id='".$_POST['cid']."') and company_id='".$_SESSION['company_id']."' and (amount = '".$_POST['borrow']."' or debit = '".$_POST['borrow']."') and date='".$row_borrow['date']."'";
$exe_ob=mysql_query($qry_ob, $db) or die (mysql_error($db));

print'<script>alert ("Updated Successfully");</script>';  
echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>"; 

}
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


 ?>
<!----------------------- Start : Your page Content ----------------------->


      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="banking.php">Banking</a></li>
                <li class="active">Edit Bank Transactions</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Edit Bank Transactions</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
   <!---     <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                       <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>    
                
                 <li class="active">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>
                
                <li class="">
                                <a href="banking.php?p=1">Banking Logs</a>
                            </li>
                           
                            
                            <li class="">
                                <a href="banking_ob.php?p=1">Add Opening Balance</a>
                            </li>
                </ul>
              </div>
            </div>
          </div>
        </section>  -->
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Edit Bank Transactions
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="borrowing_edit.php" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Transaction ID:</label>
                                  <input type="hidden" name="bid" id="bid" class="form-control" readonly="true" value="<?php echo $rowre['sno'] ?>">
								<input type="text" name="cid" id="cid" class="form-control" readonly="true" value="<?php echo $rowre['brw_id'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Name(Cr/Dr):</label>
                                  <input type="text" name="customer" id="customer" class="form-control" readonly="true" value="<?php echo $rowre['name'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Transaction Type:</label>
                                 <input type="text" name="t_type" class="form-control" readonly="true" value="<?php echo $row_borrow['acc_t'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Amount(<?php echo $currency; ?>):</label>
                                  <input type="text" name="borrow" id="borrow" class="form-control" readonly="true" value="<?php echo $rowre['payment'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Bank:</label>
                                  <select name="bank" id="bank" class="form-control" placeholder="Bank Details" required><option value="<?php echo $rowre['bank'] ?>"><?php echo $rowre['bank'] ?></option><?php echo $bank ?></select>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Payment Mode:</label>
                                  <select name="draft" class="form-control" required><option value="<?php echo $rowre['mode'] ?>"><?php echo $rowre['mode'] ?></option>
									<option>Cheque</option>
									<option>Draft</option>
									<option>NEFT</option>
									<option>Cards</option>
									<option>Cash</option>
									</select>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Check/Draft/Ref No:</label>
                                  <input type="text" name="ref_no" class="form-control" value="<?php echo $row_borrow['ref_no'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Account For:</label>
                                  <input type="text" name="for" class="form-control" value="<?php echo $row_borrow['acc_for'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label>Date:</label>
                                  <input type="text" name="p_date" id="p_date" class="form-control" value="<?php echo $rowre['date']; ?>" >
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Remark:</label>
                                  <input type="text" name="remark" class="form-control" value="<?php echo $rowre['remark'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/span-->
                            
                            
                            <div class="form-actions right" style="text-align:right;">
                                <button type="submit" name="submit" class="btn blue no-border-radius">Update Transaction</button>
								<button type="reset" class="btn default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'yyyy-mm-dd'});
//$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>        
<?php
} //end of check login if condition
?>