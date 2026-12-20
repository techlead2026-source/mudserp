<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Add Openning Balance Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
		
		$qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		
		$qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
		
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
//	  if (isset($_POST['submit']))
//         {
//		$p_date = date('Y-m-d',strtotime($_POST['p_date']));
//              //if giver receiver ob
//              if($_POST['type']==1)
//		{
//			$type='credit';
//                        $acc_type='Current Liabilities';
//                        $acc_name='Trade Payable (Creditors)';
//                        
//		}
//		else if($_POST['type']==2)
//		{
//			$type='debit';
//                        $acc_type='Current Assets';
//                        $acc_name='Trade Receivable (Debtors)';
//                }
//                
//                // if investment ob
//                else if($_POST['type']==3)
//		{
//			$type='debit';
//                        $acc_type='Investment';
//                        $acc_name='Less than 1 year';
//                }
//                else if($_POST['type']==4)
//		{
//			$type='debit';
//                        $acc_type='Investment';
//                        $acc_name='More than 1 year';
//                }
//                
//                // if loan ob
//                else if($_POST['type']==5)
//		{
//			$type='credit';
//                        $acc_type='Loan Fund';
//                        $acc_name='Secured Loan';
//                }
//                else if($_POST['type']==6)
//		{
//			$type='credit';
//                        $acc_type='Loan Fund';
//                        $acc_name='Unsecured Loan';
//                }
//		
//		
//		if($_POST['trans']==1)
//		{
//			$acc_t='Giver/Receiver OB';
//		}
//		else if($_POST['trans']==2)
//		{
//			$acc_t='Investment OB';
//		}
//		else if($_POST['trans']==3)
//		{
//			$acc_t='Loan OB';
//		}
//		
//		
//$query1="insert into borrowing (name,date,acc_for,bank,mode,ref_no,payment,type,remark,acc_t,company,company_id) 
//	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['for'])."','NA' ,'NA','NA','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['remark'])."','".$acc_t."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//
//$qrytrans2="select max(sno) as sno from borrowing where company_id='".$_SESSION['company_id']."'";
//$result2=  mysql_query($qrytrans2);	
//while($row2 = mysql_fetch_array($result2))
//{
//$sno = $row2['sno'];
//}
//
//$query2="insert into borrowing_trans (brw_id,name,date,bank,mode,ref_no,trans_type,payment,remark,company,company_id) values ('".mysql_real_escape_string($sno)."', '".mysql_real_escape_string($_POST['name'])."', '".$p_date."', 'NA','NA','NA','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($_POST['payment'])."', '".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
//
//$qry_ob="insert into opening_blnc (b_id,name,date,$type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".$p_date."','".mysql_real_escape_string($_POST['payment'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rs_ob = mysql_query($qry_ob, $db) or die (mysql_error($db));
//
//	 
////if OB transaction type Giver/Receiver OB selected
//if ($_POST['trans']=='1')
//         {
//$qry_receiver_ob="insert into profit_loss (receiver_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$p_date."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rs_receiver_ob = mysql_query($qry_receiver_ob, $db) or die (mysql_error($db));
//print'<script>alert ("Giver/Receiver OB added successfully.");</script>';  
//	}
//
//// if OB trasaction type investment OB selected
// if ($_POST['trans']=='2')
//         {
//$qry_investment_ob="insert into profit_loss (investment_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$p_date."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rs_investment_ob = mysql_query($qry_investment_ob, $db) or die (mysql_error($db));
//print'<script>alert ("Investment OB added successfully.");</script>';  
//		 }
//		 
//		 
//// if OB trasaction type Loan OB selected
// if ($_POST['trans']=='3')
//         {
//$qry_loan_ob="insert into profit_loss (loan_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$p_date."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rs_loan_ob = mysql_query($qry_loan_ob, $db) or die (mysql_error($db));
//
//visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Loan OB Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
//
//
//print'<script>alert ("Loan OB added successfully.");</script>';  
//	 }
//echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
//}

 if (isset($_POST['submit']))
         {
		
              //if giver receiver ob
              if($_POST['type']==1)
		{
			$type='credit';
                        $acc_type='Current Liabilities';
                        $acc_name='Trade Payable (Creditors)';
                        
		}
		else if($_POST['type']==2)
		{
			$type='debit';
                        $acc_type='Current Assets';
                        $acc_name='Trade Receivable (Debtors)';
                }
                
                // if investment ob
                else if($_POST['type']==3)
		{
			$type='debit';
                        $acc_type='Investment';
                        $acc_name='Less than 1 year';
                }
                else if($_POST['type']==4)
		{
			$type='debit';
                        $acc_type='Investment';
                        $acc_name='More than 1 year';
                }
                
                // if loan ob
                else if($_POST['type']==5)
		{
			$type='credit';
                        $acc_type='Loan Fund';
                        $acc_name='Secured Loan';
                }
                else if($_POST['type']==6)
		{
			$type='credit';
                        $acc_type='Loan Fund';
                        $acc_name='Unsecured Loan';
                }
		
		
		if($_POST['trans']==1)
		{
			$acc_t='Giver/Receiver OB';
		}
		else if($_POST['trans']==2)
		{
			$acc_t='Investment OB';
		}
		else if($_POST['trans']==3)
		{
			$acc_t='Loan OB';
		}
		
		
$query1="insert into borrowing (name,date,acc_for,bank,mode,ref_no,payment,type,remark,acc_t,company,company_id) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['for'])."','NA' ,'NA','NA','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['remark'])."','".$acc_t."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$qrytrans2="select max(sno) as sno from borrowing where company_id='".$_SESSION['company_id']."'";
$result2=  mysql_query($qrytrans2);	
while($row2 = mysql_fetch_array($result2))
{
$sno = $row2['sno'];
}

$query2="insert into borrowing_trans (brw_id,name,date,bank,mode,ref_no,trans_type,payment,remark,company,company_id) values ('".mysql_real_escape_string($sno)."', '".mysql_real_escape_string($_POST['name'])."', '".$_POST['p_date']."', 'NA','NA','NA','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($_POST['payment'])."', '".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

$qry_ob="insert into opening_blnc (b_id,name,date,$type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['payment'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rs_ob = mysql_query($qry_ob, $db) or die (mysql_error($db));

	 
//if OB transaction type Giver/Receiver OB selected
if ($_POST['trans']=='1')
         {
$qry_receiver_ob="insert into profit_loss (receiver_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$_POST['p_date']."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rs_receiver_ob = mysql_query($qry_receiver_ob, $db) or die (mysql_error($db));
print'<script>alert ("Giver/Receiver OB added successfully.");</script>';  
	}

// if OB trasaction type investment OB selected
 if ($_POST['trans']=='2')
         {
$qry_investment_ob="insert into profit_loss (investment_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$_POST['p_date']."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rs_investment_ob = mysql_query($qry_investment_ob, $db) or die (mysql_error($db));
print'<script>alert ("Investment OB added successfully.");</script>';  
		 }
		 
		 
// if OB trasaction type Loan OB selected
 if ($_POST['trans']=='3')
         {
$qry_loan_ob="insert into profit_loss (loan_ob_id,amount,date,acc_type,acc_name,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".$_POST['p_date']."','".$acc_type."','".$acc_name."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rs_loan_ob = mysql_query($qry_loan_ob, $db) or die (mysql_error($db));

visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Loan OB Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


print'<script>alert ("Loan OB added successfully.");</script>';  
	 }
echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
}
	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 




 ?>
<script>
function showOBType(str) {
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
                document.getElementById("type").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getOBType.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="banking.php">Banking</a></li>
                <li><a href="borrowing_list.php">List Finance and Opening </a></li>
                <li class="active">Add Finance and Opening</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add Finance and Opening</h1>
          
        </section>
        <!-- BEGIN TAB SECTION-->
   <!--     <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                            
                 <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>
<!--                  <li class="">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>-->
   <!--             <li class="">
                                <a href="banking.php?p=1">List Bank Transactions</a>
                            </li>
                          
                           
                            <li class="active">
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
                          <i class="fa fa-gift"></i>Add Finance and Opening
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="banking_ob.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">OB Transaction Type</label>
                                  <select name="trans" id="trans" class="form-control" onchange="showOBType(this.value);" required ><option value="">Select OB Transaction Type</option>
									<option value="1">Giver/Receiver OB</option>
									<option value="2">Investment OB</option>
									<option value="3">Loan OB</option>
									</select> 
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">OB Sub-Type</label>
                                  <select name="type" id="type" class="form-control" required><option value="">Select OB Sub-Type</option>
									</select> 
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Name(Cr/Dr)</label>
                                  <select name="name" id="name" class="form-control" placeholder="Investor Name" required>
										<option value="">Select Name</option><?php echo $employee; ?>
										</select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Amount(<?php echo $currency; ?>)</label>
                                  <input type="number" step="0.01" name="payment" id="payment" class="form-control" placeholder="Amount(<?php echo $currency; ?>)" required>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Account For</label>
                                  <input type="text" name="for" id="for" class="form-control" placeholder="Account For" required>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Date</label>
                                  <input type="text" name="p_date" id="p_date" class="form-control" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Remark</label>
                                  <input type="text" name="remark" id="remark" class="form-control" placeholder="Remark">
                                </div>
                              </div>
                              <!--/span-->
                             
                            </div>
                            <!--/row-->
                            <div class="form-actions right" style="text-align:right;">
								<button type="submit" name="submit" class="btn blue no-border-radius">Add Transaction</button>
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
$('#p_date').datepick({dateFormat: 'yyyy-mm-dddd'});
$('#p_date').datepick();
});
</script> 
<?php
} //end of check login if condition
?>