<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
		 $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	 
	 $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
	 $qrytransv="select * from borrowing where sno='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	 
	 
	 if (isset($_POST['submit']))
         {
			 
$qry5="select * from account_type where sno='".$_POST['acc_t']."'";
$rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
$row5 = mysql_fetch_assoc($rs5);
		 
$paid = $_POST['paid']	+ $_POST['payment'];
$paid_int = $_POST['paid_int']	+ $_POST['interest'];

if($_POST['t_type']=='Investment')
{
	$t_type='20';
}
if($_POST['t_type']=='Loan Fund')
{
	$t_type='17';
}
if($_POST['t_type']=='Investment OB')
{
	$t_type='2';
}
if($_POST['t_type']=='Loan OB')
{
	$t_type='3';
}

if($_POST['purpose']=='Receipt/Payment')
{
	$payment=$_POST['payment'];
}
if($_POST['purpose']=='Interest')
{
	$payment=$_POST['interest'];
}

$query="update borrowing set paid='".$paid."',paid_int='".$paid_int."' where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));

$qrytransv="select * from borrowing where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
$rowre = mysql_fetch_assoc($rstransv);
		 
    	
$query1="insert into borrowing_trans (brw_id,name,date,bank,mode,ref_no,trans_type,sub_type,payment,acc_t,acc_n,remark,company,company_id) values ('".mysql_real_escape_string($_POST['cid'])."', '".mysql_real_escape_string($_POST['name'])."', '".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($t_type)."','".mysql_real_escape_string($_POST['purpose'])."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."', '".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

 
$qrytrans3="select max(sno) as tid from borrowing_trans where company='".$_SESSION['company']."'";
$result3=  mysql_query($qrytrans3);	
while($row3 = mysql_fetch_array($result3))
{
$tid = $row3['tid'];
}

if($_POST['t_type']=='Investment' or $_POST['t_type']=='Investment OB')	 
{
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['purpose'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['cid'])."','".mysql_real_escape_string($_POST['t_type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);

if($_POST['purpose']=='Receipt/Payment')	 
{
	if($rowre['acc_n']=='')
	{
            $qry_name="select acc_name from profit_loss where investment_ob_id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
            $rs_name = mysql_query($qry_name, $db) or die (mysql_error($db));
            $row_name = mysql_fetch_assoc($rs_name);
            
            $rowre['acc_n']=$row_name['acc_name'];
	}
$qry_equity = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Investment','".mysql_real_escape_string($rowre['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
}

if($_POST['purpose']=='Interest')	 
{
$qry_equity = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Equity','Capital','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
}


}
if($_POST['t_type']=='Loan Fund' or $_POST['t_type']=='Loan OB')	 
{
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['purpose'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['cid'])."','".mysql_real_escape_string($_POST['t_type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_loan = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_loan);

if($_POST['purpose']=='Receipt/Payment')	 
{
if($rowre['acc_n']=='')
	{
		$qry_name="select acc_name from profit_loss where loan_ob_id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
            $rs_name = mysql_query($qry_name, $db) or die (mysql_error($db));
            $row_name = mysql_fetch_assoc($rs_name);
            
            $rowre['acc_n']=$row_name['acc_name'];
	}
$qry_equity = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Loan Fund','".mysql_real_escape_string($rowre['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
}

if($_POST['purpose']=='Interest')	 
{
$qry_equity = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Equity','Capital','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
}

}

//GIVER RECIVEER OB PAYMENT START

if($_POST['t_type']=='Giver/Receiver OB')	 
{
 $qrytransv="select * from borrowing where sno='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
 $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
 $rowre = mysql_fetch_assoc($rstransv);
 
 if($rowre[type]==1)
 {
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['purpose'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['cid'])."','".mysql_real_escape_string($_POST['t_type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(receiver_ob_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);


$qry_equity = "INSERT INTO profit_loss(receiver_ob_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Current Liabilities','Trade Payable (Creditors)','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
 }
 
 if($rowre[type]==2)
 {
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['purpose'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['cid'])."','".mysql_real_escape_string($_POST['t_type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(receiver_ob_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);

$qry_equity = "INSERT INTO profit_loss(receiver_ob_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$_POST['cid']."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($_POST['p_date'])."','Current Assets','Trade Receivable (Debtors)','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);
 }

}

//GIVER RECEIVER OB PAMET ENDS
   print'<script language=javascript>alert ("Updated Successfully");</script>';  
	$url = "borrowing_list.php?p=".$_POST['p'];
	
 echo "<script language=javascript>window.location ='borrowing_list.php?p=1' </script>"; 
}
	 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<script>
function showUser(str) {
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
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
	
<script type="text/javascript">
    $(document).ready(function(){
		$("#div1").hide();
		$("#div3").hide();
		$("#div5").hide();
        $("select").change(function(){
            $( "select option:selected").each(function(){
                if($(this).attr("value")=="Receipt/Payment"){
                    $("#div1").show();
					$("#div3").hide();
					$("#div5").show();
					document.getElementById('interest').value = '0';
				}
               if($(this).attr("value")=="Interest"){
                    $("#div1").hide();
					$("#div3").show();
					$("#div5").show();
					document.getElementById('payment').value = '0';
				}
				
            });
        }).change();
    });
</script>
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
			    		<h3 class="panel-title">Banking >> List Banking Transactions >> Receipt/Payment </h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="borrowing_paid.php">
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2  col-md-offset-1">
										<label class="control-label">TransID:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="hidden" name="p" id="p" class="form-control input-sm" readonly="true" value="<?php echo $_GET['p']; ?>">
											<input type="text" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Name(Cr/Dr):</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="name" id="name" class="form-control input-sm" readonly="true" value="<?php echo $rowre['name'] ?>">
							<input type="hidden" name="acc_for" id="acc_for" class="form-control input-sm" readonly="true" value="<?php echo $rowre['acc_for'] ?>">
			    					</div>
									</div>
									
									    													
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2  col-md-offset-1">
										<label class="control-label"> Transaction Type:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="t_type" class="form-control input-sm" readonly="true" value="<?php echo $rowre['acc_t'] ?>">
			    			</div>
									<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Transaction Amount:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="borrow" id="borrow" class="form-control input-sm" readonly="true" value="<?php echo $rowre['payment'] ?>">
			    					</div>
										
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2  col-md-offset-1">
										<label class="control-label"> Paid Amount:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				 <input type="text" name="paid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['paid'] ?>">
			    			</div>
									<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Paid Interest:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			               <input type="text" name="paid_int" class="form-control input-sm" readonly="true" value="<?php echo $rowre['paid_int'] ?>">
			    					</div>
										
									</div>
			    							    				
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Payment Type:</label>
										</div>
									
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<Select name="purpose" id="purpose" class="form-control input-sm" required>
								<option value="">Select Payment Type</option>
								<option value="Receipt/Payment">Receipt/Payment</option>
								<option value="Interest">Interest</option>
								
								</select>
			    						
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Credit/Debit Bank:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<select name="bank" id="bank" class="form-control input-sm" placeholder="Bank Details" required><option value="">-- Select Credit/Debit Bank --</option><?php echo $bank ?></select>
			    			</div>
										
									</div>
									
									<div class="row">
									
									
									<div id="div1">
									<hr style="margin:0px auto 15px;">
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Receipt/Payment Amount:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="number" step="0.01" name="payment" id="payment" class="form-control input-sm" autocomplete="off">
			    					</div>
			    					</div>
			    					</div>
									
									
									
									<div id="div3">
									<hr style="margin:0px auto 15px;">
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Interest Amount:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="number" step="0.01" name="interest" id="interest" class="form-control input-sm" autocomplete="off">
			    					</div>
			    					</div>
			    					</div>
									
																		
									<div id="div5">
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Account Type:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="acc_t" id="acc_t" class="form-control input-sm" placeholder="Select Account Type" onchange="showUser(this.value)" required><option value="">-- Select Account Type --</option><option value="18">Bank</option><option value="19">Cash in hand</option></select>
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Account Name:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="acc_n" id="acc_n" class="form-control input-sm" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
			    					</div>
									</div>
										
									<hr style="margin:0px auto 15px;">
			    					</div>
									
									</div>
									
								
									
									<div class="row">
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Payment Mode:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<select name="mode" id="mode" class="form-control input-sm" placeholder=" Select Payment Mode" required>
										<option value="">Select Payment Mode</option>
										<option>Cheque</option>
										<option>Draft</option>
										<option>NEFT</option>
										<option>Cards</option>
										<option>Cash</option>
										</select>
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Cheque/Draft/Ref No:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="ref_no" class="form-control input-sm" placeholder="Cheque/Draft/Ref No" required>
			    					</div>
									
									
									
									</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Date:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="p_date" id="p_date" class="form-control input-sm" autocomplete="off" placeholder="Select Date" required>
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Remark:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="remark" id="remark" class="form-control input-sm" onkeyup="sum();due_date()" autocomplete="off" required>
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
			    			
			    		
			    		</form>
			    	</div>
	    		</div>
    		</div>
			</center>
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


