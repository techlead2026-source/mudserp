<!DOCTYPE html>
<!-- Page created by Deepak Jangir, on 14-Sep-2015 -->
<!-- Page edited by Deepak Jangir, on 10-Oct-2015 -->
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
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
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
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper" style="min-height:480px;">
	

        <div class="container">
        <div class="container" style="padding:0px; margin:0px;">
		
		<style>
		#xyz a:link{ color:#FF8000; padding:8px; text-decoration:none; } 

#xyz a:active{ color:#FF8000; padding:8px; border-radius:5px; background-color:#E6E6E6;}
</style>
		<div style="color:#DF7401;padding:0px; margin:0px;" class="col-xs-8 col-sm-8 col-md-8">
		<a href="banking.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>Banking Logs</b></span></a> &nbsp;
		<a href="borrowing_list.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>List Bank Transactions</b></span></a> &nbsp;
<a href="borrowing_add.php?p=1" class="fa fa-hand-o-up" style="color:#DF7401; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Bank Transactions</b></span></a>
<a href="banking_ob.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Opening Balance</b></span></a>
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
		
        <div class="col-xs-12 col-sm-12 col-md-12" style="margin-top:15px;">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Banking >> Add Opening Balance </b></h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="banking_ob.php?p=1">
									<div class="form-group col-xs-5 col-md-offset-1" style="margin-bottom:25px;">
									<label>OB Transaction Type</label>
			<select name="trans" id="trans" class="form-control input-sm" onchange="showOBType(this.value);" required ><option value="">Select OB Transaction Type</option>
			<option value="1">Giver/Receiver OB</option>
			<option value="2">Investment OB</option>
			<option value="3">Loan OB</option>
			</select>  					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5" style="margin-bottom:25px;">
									<label>OB Sub-Type</label>
			<select name="type" id="type" class="form-control input-sm" required><option value="">Select OB Sub-Type</option>
			</select>  
			    					</div>
									
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Name(Cr/Dr)</label>
			    						<select name="name" id="name" class="form-control input-sm" placeholder="Investor Name" required>
										<option value="">Select Name</option><?php echo $employee; ?>
										</select>
			    					</div>
									
									<div class="form-group col-xs-5">
									<label>Amount(<?php echo $currency; ?>)</label>
			    						<input type="number" step="0.01" name="payment" id="payment" class="form-control input-sm" placeholder="Amount(<?php echo $currency; ?>)" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-md-offset-1">
									<label>Account For</label>
			    						<input type="text" name="for" id="for" class="form-control input-sm" placeholder="Account For" required>
			    					</div>
									
									<div class="form-group col-xs-5">
									<label>Select Date</label>
			    						<input type="text" name="p_date" id="p_date" class="form-control input-sm" autocomplete="off" placeholder="Select Date" required>
			    					</div>
									
									<div class="row">
									<div class="form-group col-xs-10 col-md-offset-1">
									<label>Remark</label>
			    						<input type="text" name="remark" id="remark" class="form-control input-sm" placeholder="Remark" required>
			    					</div>
			    					</div>
									<div class="row">
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-4">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    			<input type="submit" name="submit" value="Add Transaction" class="btn btn-primary btn-block">
							</div>
							</div>
							
			    		</form>
			    	</div>
	    		</div>
    		</div>
    	</div>
		
		</div>
		</div>
		
    
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>



