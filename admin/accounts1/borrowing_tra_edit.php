<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Edit Repayment Details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	$qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
	 $qrytransv="select * from borrowing_trans where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	 if (isset($_POST['submit']))
         {
			 $qrytransv="select * from borrowing_trans where sno='".$_POST['bid']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
			 
$query1="update borrowing_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($_POST['p_date'])."',mode='".mysql_real_escape_string($_POST['mode'])."',ref_no='".mysql_real_escape_string($_POST['ref_no'])."',remark='".mysql_real_escape_string($_POST['remark'])."' where sno='".$_POST['bid']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$query3="update bank_trans set bank='".mysql_real_escape_string($_POST['bank'])."',date='".mysql_real_escape_string($_POST['p_date'])."',draft='".mysql_real_escape_string($_POST['ref_no'])."',p_mode='".mysql_real_escape_string($_POST['mode'])."' where b_id='".mysql_real_escape_string($_POST['bid'])."' and company='".$_SESSION['company']."'";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$query4="update profit_loss set date='".mysql_real_escape_string($_POST['p_date'])."' where (invest_id='".mysql_real_escape_string($_POST['cid'])."' or loan_id='".mysql_real_escape_string($_POST['cid'])."' or receiver_ob_id='".$_POST['cid']."' or investment_ob_id='".$_POST['cid']."' or loan_ob_id='".$_POST['cid']."') and date='".$rowre['date']."' and (amount='".$_POST['payment']."' or debit='".$_POST['payment']."') and company_id='".$_SESSION['company_id']."'";
$rstrans4 = mysql_query($query4, $db) or die (mysql_error($db));

    print'<script>alert ("Updated Successfully");</script>';  
 echo "<script language=javascript>window.location = 'borrowing_trans.php?p=1p=1&id=$_POST[cid]'</script>"; 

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
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Account Manager</a></li>
                <li><a href="banking.php"><i class="fa fa-bank"></i>Banking</a></li>
                <li class="active">Edit Repayment Details</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Edit Repayment Details</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
  <!--      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                            <li class="">
                                <a href="banking.php?p=1">Banking Logs</a>
                            </li>
                            <li class="active">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>
                            <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>
                            <li class="">
                                <a href="banking_ob.php?p=1">Add Opening Balance</a>
                            </li>
                </ul>
              </div>
            </div>
          </div>
        </section>   -->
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
                          <i class="fa fa-gift"></i>Edit Repayment Details
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="borrowing_tra_edit.php" class="horizontal-form">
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
                                  <label class="control-label">Payment:</label>
                                 <input type="text" name="payment" id="payment" class="form-control" readonly="true" value="<?php echo $rowre['payment'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Date:</label>
                                  <input type="date" name="p_date" id="p_date" class="form-control" value="<?php echo $rowre['date'] ?>" >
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
                                  <select name="mode" class="form-control" required><option value="<?php echo $rowre['mode'] ?>"><?php echo $rowre['mode'] ?></option>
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
                                  <input type="text" name="ref_no" id="ref_no" class="form-control" value="<?php echo $rowre['ref_no'] ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Remark:</label>
                                  <input type="text" name="remark" class="form-control" value="<?php echo $rowre['remark'] ?>" >
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            
                            
                            
                            <div class="form-actions right">
                                <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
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
  <script src="jquery.datetimepicker.full.min.js"></script>
  <script src="tinyscrollbar.js"></script>
  <script type="text/javascript">
    jQuery('#datetimepicker').datetimepicker();
    jQuery('#datetimepicker2').datetimepicker();

  </script>
   <script type="text/javascript">
            window.onload = function()
            {
                // The plain javascript api is very similar to the jquery version with some exceptions.
                // There is no chaining like in the jquery api. So when you create a instance it
                // will return all methods and properties.
                //
                var $scrollbar = document.getElementById("scrollbar1")
                ,   scrollbar  = tinyscrollbar($scrollbar)
                ;

                // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

                // Here is a example how you can bind the move event to the scrollbar container.
                //
                $scrollbar.addEventListener("move", function()
                {
                    console.log(scrollbar.contentPosition);
                }, false);
            }
        </script>
        
<?php
} //end of check login if condition
?>