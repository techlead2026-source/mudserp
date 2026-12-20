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
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		 
		 
		 $qrytra="select * from expenses where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $id='';
	  $expenses='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
		  $expenses.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
	  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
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

      $sel_acc_t="";
      $sel_acc_t.='<option value="">----Customers----</option>';
      $qrytraC="select * from customer where company='".$_SESSION['company']."'";
      $rstrC = mysql_query($qrytraC) or die (mysql_error($db));
      while($rstC = mysql_fetch_assoc($rstrC)){
          $sel_acc_t.='<option value="'.$rstC['name'].'">'.$rstC['name'].'</option>';
      }
      $qrydist="select enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
      $sel_acc_t.='<option value="">----Distributers----</option>';
      while($rowdist = mysql_fetch_assoc($rsdist)){
        $sel_acc_t.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
      }
	  
//	  -----------------------select Code------------------
	      $qryemp="select * from emp_expenses where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
        $rsemp = mysql_query($qryemp) or die (mysql_error($db));
        $rowemp = mysql_fetch_assoc($rsemp);
        $u_expenses_type  = $rowemp['expenses_type'];
         $as_type=$u_expenses_type; 
//            $ar_in = array("14,15");
            if($u_expenses_type == 'Fixed Assets')
            {
              $qryacc_n="select * from account_name WHERE type in('4')";  
            }
            else{
             $qryacc_n="select * from account_name WHERE type in('14','15')";   
            }
            
              $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error($db));
              $acc_n='';
                while($rowacc_n = mysql_fetch_assoc($rsacc_n))
                {
                    if($rowemp['type'] == $rowacc_n['name']) {  $ab='selected'; }else{ $ab=''; }
                $acc_n.='<option '.$ab.' title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
              }
              $gst_type=$rowemp['gst_type'];
            if($rowemp['gst_type'] =='IGST')
            {
                $gst_name="IGST";
                $gst_per=$rowemp['igst'];
                $gst_amt =$rowemp['igst_amt']; 
            }
            elseif($rowemp['gst_type'] =='UTGST')
            {
                $gst_name="UTGST";
                $gst_per=$rowemp['utgst'];
                $gst_amt =$rowemp['utgst_amt']; 
            }
            else{
                $gst_name="(CGST + SGST)";
                $gst_per=$rowemp['cgst']+$rowemp['sgst'];
                $gst_amt =$rowemp['cgst_amt']+$rowemp['sgst_amt'];  
            }
            
//    -------------------End Code-----------
              
	 if (isset($_POST['submit']))
         {
        $p_date = date('Y-m-d',strtotime($_POST['p_date']));		
	if($rowemp['gst_type'] =='IGST')
            {
                $avv="igst='".mysql_real_escape_string($_POST['percentage'])."',igst_amt='".mysql_real_escape_string($_POST['samt'])."',";
            }
            elseif($rowemp['gst_type'] =='UTGST')
            {
                $avv="utgst='".mysql_real_escape_string($_POST['percentage'])."',utgst_amt='".mysql_real_escape_string($_POST['samt'])."',";
            }
            else{
                $tax_amt=$_POST['samt']/2; 
                $tax_prsnt = $_POST['percentage']/2;
                $avv="cgst='".$tax_prsnt."',cgst_amt='".$tax_amt."',";
                $avv.="sgst='".$tax_prsnt."',sgst_amt='".$tax_amt."',";
            }	 
$query1="update emp_expenses set ticket_id = '".mysql_real_escape_string($_POST['ticket_id'])."',type='".mysql_real_escape_string($_POST['acc_n'])."',"
        . "amt='".mysql_real_escape_string($_POST['amt'])."',$avv"         
        . "percent='".mysql_real_escape_string($_POST['percentage'])."',"
        . "samt='".mysql_real_escape_string($_POST['samt'])."', "
        . "total='".mysql_real_escape_string($_POST['price'])."', "
        . "od='".mysql_real_escape_string($_POST['price'])."',"
        . "status='Pending',"
        . "date='".mysql_real_escape_string($_POST['p_date'])."', "
        . "recommended='".mysql_real_escape_string($_POST['recommended'])."', "
        . "remark='".mysql_real_escape_string($_POST['remark'])."',"
        . " approve='".mysql_real_escape_string($_POST['approved'])."', "
		. " pro_service='".mysql_real_escape_string($_POST['pro_service'])."', "
    . " sel_acc_t='".mysql_real_escape_string($_POST['sel_acc_t'])."', "
        . "voucher='".mysql_real_escape_string($_POST['voucher'])."'"
        . " where sno='".$_POST['id']."' and company='".$_SESSION['company']."'"; 
//$query1="update emp_expenses set type='".mysql_real_escape_string($_POST['acc_n'])."', amt='".mysql_real_escape_string($_POST['amt'])."',discount='".mysql_real_escape_string($_POST['inv_dis'])."', percent='".mysql_real_escape_string($_POST['percentage'])."', samt='".mysql_real_escape_string($_POST['samt'])."', total='".mysql_real_escape_string($_POST['price'])."', od='".mysql_real_escape_string($_POST['price'])."', status='Pending', date='".mysql_real_escape_string($_POST['p_date'])."', recommended='".mysql_real_escape_string($_POST['recommended'])."', remark='".mysql_real_escape_string($_POST['remark'])."', approve='".mysql_real_escape_string($_POST['approved'])."', voucher='".mysql_real_escape_string($_POST['voucher'])."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'"; 
	
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

// Update Into Ledger --------
$sqlLedger = "update tbl_ledger set 
`name`='".mysql_real_escape_string($_POST['acc_n'])."', 
`date_sdate`='".$_POST['p_date']."', 
`ref_no`='".mysql_real_escape_string($_POST['voucher'])."', 
`credit`='".mysql_real_escape_string($_POST['price'])."', 
`account_for_remark`='" . mysql_real_escape_string($_POST['remark']) . "' 
WHERE ref_ids='".$_POST['id']."' and ref_type = 'Expenses' and company='".$_SESSION['company']."'";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Update Into Ledger #END ----

$protransv="delete from profit_loss where expence_id='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

      //----------------------Profit Loss Account-------
$sid = $_POST['id']; 
$as_type = $_POST['ac_type'];

$myqry = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) "
        . "VALUES('".$sid."','".mysql_real_escape_string($_POST['amt'])."',"
        . "'".mysql_real_escape_string($p_date)."',"
        . "'".$as_type."',"
        . "'".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
$result = mysql_query($myqry);
			
 
$ac_type= "Current Assets"; 
//".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
			
        if($gst_type == 'IGST')
        {
            $acc_nt1 = "IGST Receivable";
            $t_amt = mysql_real_escape_string($_POST['samt']); 
           $myqry2 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company)"
                . " VALUES('".$sid."','".$t_amt."',"
                . "'".mysql_real_escape_string($p_date)."','".$ac_type."',"
                . "'".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);			
				 
        }
        elseif($gst_type=='UTGST')
        { 
            $acc_nt1 = "UTGST Receivable";
            $t_amt = mysql_real_escape_string($_POST['samt']); 
          $myqry2 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) VALUES"
                . "('".$sid."','".$t_amt."','".mysql_real_escape_string($p_date)."',"
                . "'".$ac_type."','".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);  
        }
        else{
            $acc_nt = "CGST Receivable";
            $acc_nt1 = "SGST Receivable";
             $s_amt = mysql_real_escape_string($_POST['samt']);
            $t_amt = $s_amt/2;
            	  $myqry2 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company)"
                . " VALUES('".$sid."','".$t_amt."',"
                . "'".mysql_real_escape_string($p_date)."','".$ac_type."',"
                . "'".$acc_nt."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);			
	 $myqry3 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) VALUES"
                . "('".$sid."','".$t_amt."','".mysql_real_escape_string($p_date)."',"
                . "'".$ac_type."','".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result3 = mysql_query($myqry3);	
        }
//----------------------Profit Loss Account-------
      
//$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
//      $rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
//      $row5p = mysql_fetch_assoc($rs5p);
//	  
//			
//
//			$myqry = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//			$result = mysql_query($myqry);
//			
//$qry5d="select * from account_type where sno='".$_POST['acc_td']."'";
//      $rs5d = mysql_query($qry5d, $db) or die (mysql_error($db));
//      $row5d = mysql_fetch_assoc($rs5d);
//			
//			$myqry1 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['inv_dis'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5d['name'])."','".mysql_real_escape_string($_POST['acc_nd'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//			$result1 = mysql_query($myqry1);
//
//$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
//      $rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
//      $row5t = mysql_fetch_assoc($rs5t);
//			
//			$myqry2 = "INSERT INTO profit_loss(expence_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['samt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//			$result2 = mysql_query($myqry2);

if($as_type != 'Fixed Assets')
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Edit Expenses Page/Update Expenses '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

   print'<script>alert ("Expense Edited successfully."); window.location="expenses.php?p=1"</script>';    
}
else{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Edit Expenses Page/Update Fixed Expenses '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

   print'<script>alert ("Expense Edited successfully."); window.location="fixed_expenses.php?p=1"</script>';    
}
   
 
}
else{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Edit Expenses Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

}



// Add Service Products  #Start
$qry_ser="select * from services where company='".$_SESSION['company']."'";
$rs_ser = mysql_query($qry_ser) or die (mysql_error($db));
$ser='';
while($row_ser = mysql_fetch_assoc($rs_ser)){
    $ser.='<option value="'.$row_ser['service'].'" '.(($row_ser['service']==$rowemp['pro_service'])?'selected="selected"':"").'>'.$row_ser['service'].'(S)</option>';
}
$qry_pro="select * from products where company='".$_SESSION['company']."'";
$rs_pro = mysql_query($qry_pro) or die (mysql_error($db)); 
while($row_pro = mysql_fetch_assoc($rs_pro)){
    $ser.='<option value="'.$row_pro['product'].'" '.(($row_pro['product']==$rowemp['pro_service'])?'selected="selected"':"").'>'.$row_pro['product'].'(P)</option>';
 } 
// Add Service Product #END

		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
<!----------------------- Start : Your page Content ----------------------->
<!--<script>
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
</script>-->
  

<script>
function showDis(str) {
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
                document.getElementById("acc_nd").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


<script>
function showTax(str) {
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
                document.getElementById("acc_nt").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
	
	<script>
function multiply() {
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('inv_dis_pr').value;
            var result = txtFirstNumberValue * txtSecondNumberValue/100;
            if (!isNaN(result)) {
                document.getElementById('inv_dis').value = parseInt(result);
            }
        }
</script>

<script>

function subtract() {
            var first = document.getElementById('amt').value;
            var second = document.getElementById('inv_dis').value;
            var third = document.getElementById('percentage').value;
            var result = (first - second)*third/100;
            if (!isNaN(result)) {
                document.getElementById('samt').value = result;
            }
        }

</script>

<script>
function divide() {
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('samt').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) - parseFloat(txtThirdNumberValue);
            if (!isNaN(result)) {
                document.getElementById('price').value = result;
            }
        }
</script>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Account Manager</a></li>
                <li><a href="expenses.php">Manage Expenses</a></li>
                <li class="active">Edit <?php echo $u_expenses_type; ?></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Edit <?php echo $u_expenses_type; ?></h1>
        </section>
        <!-- BEGIN TAB SECTION-->
     <!--   <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                            <li class="">
                                <a href="expenses_add.php?p=1">Add Expenses</a>
                            </li>
                            <li class="active">
                                <a href="expenses.php?p=1">Manage Expenses</a>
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
                          <i class="fa fa-gift"></i>Edit <?php echo $u_expenses_type; ?>
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="expenses_e.php?id=<?php echo $_GET['id'];?>&p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Payee Name</label>
                                  <input type="text" name="employee" id="employee" class="form-control" readonly="true" value="<?php echo $rowemp['emp_name']; ?>" required>
									<input type="hidden" name="id" id="id" readonly="true" value="<?php echo $_GET['id']; ?>" required>
			    					
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Bill Amount</label>
                                  <input type="number" step="0.001" name="amt" id="amt" class="form-control"  onkeyup="multiply();subtract();divide();" autocomplete="off" placeholder="Bill Amount" value="<?php echo $rowemp['amt']; ?>" required>
                                </div>
                              </div>
                              <!--/span-->
                             
                              
                              <!--/span-->
                              <div class="col-md-3">
                                <div class="form-group">
                                    <input type="hidden" name="acc_t" value="<?php echo $u_expenses_type; ?>" />
                                  <label class="control-label">Select Account Name</label>
                                  <select name="acc_n" class="form-control" placeholder="Select Account Name" required>
                                      <option value="">-- Select Account Name --</option>
                                          <?php echo $acc_n ?></select>
                                   <input type="hidden" name="inv_dis_pr" id="inv_dis_pr" >
                                    <input type="hidden" name="inv_dis" id="inv_dis">
                                </div>
                              </div>
                              <!--/span-->
                             
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label"><?php echo $gst_name ?> % Ex: 15.50</label>
                                  <input type="number" step="0.001" max="100" name="percentage" id="percentage" class="form-control" onkeyup="multiply();subtract();divide();" autocomplete="off" placeholder="GST % Ex: 14.00 " value="<?php echo $gst_per; ?>" required>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label"><?php echo $gst_name?> Amount</label>
                                  <input type="text" name="samt" id="samt" class="form-control" readonly="true" placeholder="GST Amount" value="<?php echo $gst_amt; ?>" required>
                                </div>
                              </div>
                              <!--/span-->
                          
                            <!--/row-->
<!--                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label>Account Type for GST</label>
                                  <select name="acc_tt" id="acc_tt" class="form-control" placeholder="Select Account Type" onchange="showTax(this.value)" required><option value="">-- Select Account Type --</option><option value="2">Current Assets</option><option value="5">Non-Current Assets</option><option value="1">Not Applicable</option><?php echo $acc_t ?></select>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Account Name for GST</label>
                                  <select name="acc_nt" id="acc_nt" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name--</option><?php echo $acc_n ?></select>
                                </div>
                              </div>
                              /span
                            </div>-->
                            <!--/span--> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Price</label>
                                <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $rowemp['total']; ?>" placeholder="Total Price">
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select Date</label>
                                <input type="text" name="p_date" id="p_date" class="form-control" placeholder="Select Date" autocomplete="off" value="<?php echo $rowemp['date']; ?>" required>
                              </div>
                            </div> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Bill/Voucher No.</label>
                                <input type="text" name="voucher" id="voucher" class="form-control" placeholder="Bill/Voucher No." value="<?php echo $rowemp['voucher']; ?>" required>	
                              </div>
                            </div> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Approved By</label>
                                <input type="hidden" name="recommended" value="" />
                                
                                <input type="text" name="approved" id="approved" class="form-control" placeholder="Approved By" value="<?php echo $rowemp['approve']; ?>" >
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remark</label>
                              <input type="text" name="remark" id="remark" class="form-control" placeholder="Remark" onclick="multiply();subtract();divide();" value="<?php echo $rowemp['remark']; ?>" >
                            </div>
							<div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Product/Services</label>
                                  <select name="pro_service" class="form-control">
									<option value="">-- Select Product/Services --</option>
									<?php echo $ser; ?>
								  </select>
                                </div>
                              </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label"> Account To</label>
                                  <select name="sel_acc_t" class="form-control select2" onchange="get_order(this);" id="userid" placeholder="Select Account To" >
                                      <option value="<?=$rowemp['sel_acc_t'];?>"><?=$rowemp['sel_acc_t'];?></option>
                                          <?php echo $sel_acc_t ?>
                                  </select>
                                </div>
                              </div>
							  
							     <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Ticket</label>
                                <select name="ticket_id" id="ticket_no" class="form-control" >
                                    
                                </select>
                              </div>
                            </div>
							
							
                              </div>
                            <div class="form-actions right">
                                <input type="hidden" name="ac_type" value="<?php echo $u_expenses_type; ?>" /> 
                            <button type="submit" name="submit" class="btn blue no-border-radius">Update Expense</button>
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
		
		
		<script>
    var selectedTicket = "<?php echo $rowemp['ticket_id']; ?>";
</script>
		
		 <script>
				
$('select').select2();							
			
$(document).ready(function () {
    $('#userid').on('change', function () {
        get_order(this);
    });

    // page load par bhi run
    get_order(document.getElementById('userid'));
});

				
                              
function get_order(b)
{
    // var pat2 = $("#userid").find(':selected').attr('data-idd'); //$(b).data('idd');
    // var bb =$(b).val();
                var pat2 = document.getElementById("userid").value;

    // $.get('customer_invoice_cnt.php', {customer_name:bb}, function(result){
    //     $('#inv_orderno').val(result);
    // });
    // $.get('customer_shipped_to.php', {customer_id:pat2}, function(result){
    //     $('#shipped_to').val(result);
    // });

    console.log(pat2);

    $.get('bank_trans_ticket_get.php', {customer_id:pat2}, function(result){
            var data = JSON.parse(result);
                    console.log(data['ticket']);

        $('#ticket_no').html(data['ticket']);
		
		 if (selectedTicket) {
        $('#ticket_no').val(selectedTicket);
    }
	
	
        $('#amc_no').html(data['amc']);
        $('#invoice_no').html(data['invoice']);
        $('#milestone').html(data['milestone']);
    //     var selOpts = "";
    //      for (i=0;i<result.length;i++)
    //         {
    //             var id = result[i]['id'];
    //             // var val = data[i]['laboratory_name'];
    //             selOpts += "<option value='"+id+"'>"+id+"</option>";
    //         }
    //         $('#ticket_no').append(selOpts);


    });
}  
                            </script>
        
<?php
} //end of check login if condition 
?>