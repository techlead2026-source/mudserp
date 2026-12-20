<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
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
	 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	
	
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	

        <div class="container">
		<div class="container" style="padding:0px; margin:0px;">
		
		<style>
		#xyz a:link{ color:#FF8000; padding:8px; text-decoration:none; } 

#xyz a:active{ color:#FF8000; padding:8px; border-radius:5px; background-color:#E6E6E6;}
</style>
		<div style="color:#DF7401;padding:0px; margin:0px;" class="col-xs-8 col-sm-8 col-md-8">
		<a href="banking.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>Banking Logs</b></span></a> &nbsp; 
		<a href="borrowing_list.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>List Bank Transactions</b></span></a> &nbsp;
<a href="borrowing_add.php?p=1" class="fa fa-hand-o-up" style="color:#DF7401; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Bank Transactions</b></span></a>
<a href="banking_ob.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Opening Balance</b></span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/bank.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Bank</span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/employee_add.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Cr/Dr</span></a>
</div>
</div>
        <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; padding-top:0px; min-height:60px;">
		</div>
        <center>
		<div class="col-xs-12 col-sm-12 col-md-12" style="margin-top:15px;">
        	<div class="panel panel-default">
        		<div class="panel-heading">
			    		<h3 class="panel-title">Banking >> List Bank Transaction >> Edit Bank Transaction </h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="borrowing_edit.php">
						
						<div class="row">
						
						<div class="form-group col-xs-5 col-md-offset-1">
						<label class="control-label">Transaction ID:</label>
						<input type="hidden" name="bid" id="bid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
						<input type="text" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['brw_id'] ?>">
						</div>
						
						<div class="form-group col-xs-5">
						<label class="control-label"> Name(Cr/Dr):</label>
						<input type="text" name="customer" id="customer" class="form-control input-sm" readonly="true" value="<?php echo $rowre['name'] ?>">
						</div>
						
						</div>
									
						<div class="row">
						
						<div class="form-group col-xs-5 col-md-offset-1">
						<label class="control-label"> Transaction Type:</label>
						<input type="text" name="t_type" class="form-control input-sm" readonly="true" value="<?php echo $row_borrow['acc_t'] ?>">
						</div>
										
						<div class="form-group col-xs-5">
						<label class="control-label"> Amount(<?php echo $currency; ?>):</label>
						<input type="text" name="borrow" id="borrow" class="form-control input-sm" readonly="true" value="<?php echo $rowre['payment'] ?>">
						</div>
										
						</div>
									
						<div class="row">
																			
						<div class="form-group col-xs-5 col-md-offset-1">
						<label class="control-label"> Bank:</label>
						<select name="bank" id="bank" class="form-control input-sm" placeholder="Bank Details" required><option value="<?php echo $rowre['bank'] ?>"><?php echo $rowre['bank'] ?></option><?php echo $bank ?></select>
			    		</div>
						
						<div class="form-group col-xs-5">
						<label class="control-label"> Payment Mode:</label>
						<select name="draft" class="form-control input-sm" required><option value="<?php echo $rowre['mode'] ?>"><?php echo $rowre['mode'] ?></option>
						<option>Cheque</option>
						<option>Draft</option>
						<option>NEFT</option>
						<option>Cards</option>
						<option>Cash</option>
						</select>
						</div>
									
						</div>
						
						<div class="row">
																			
						<div class="form-group col-xs-5 col-md-offset-1">
						<label class="control-label"> Check/Draft/Ref No:</label>
						<input type="text" name="ref_no" class="form-control input-sm" value="<?php echo $row_borrow['ref_no'] ?>">
			    		</div>
						
						<div class="form-group col-xs-5">
						<label class="control-label"> Account For:</label>
						<input type="text" name="for" class="form-control input-sm" value="<?php echo $row_borrow['acc_for'] ?>">
						</div>
									
						</div>
						
						<div class="row">
						
						<div class="form-group col-xs-5 col-md-offset-1">
						<label class="control-label"> Date:</label>
						<input type="text" name="p_date" id="p_date" class="form-control input-sm" value="<?php echo $rowre['date'] ?>" >
						</div>
										
						<div class="form-group col-xs-5">
						<label class="control-label"> Remark:</label>
						<input type="text" name="remark" class="form-control input-sm" value="<?php echo $rowre['remark'] ?>">
						</div>
										
						</div>
						
						
			    				<div class="row">
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-4">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    			<input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">
							</div>
							</div>		    			
			    			
			    		</div>
			    		</form>
			    	</div>
	    		</div>
    		</div>
			</center>
    	</div>
		
    </div>
      
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>



