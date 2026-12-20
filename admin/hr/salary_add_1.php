<!DOCTYPE html>
<?php
include_once('chklogin.php');


     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll/Prepare Salary Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
     //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================//
     
 
   	 $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	 
	 $qrytra="select * from employee where p_type='Internal' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	 
	 
	  if (isset($_POST['submit_user']))
         {
			 $qrysal="select * from employee where name='".$_POST['empname']."' and p_type='Internal' and company='".$_SESSION['company']."'";
      $rssal = mysql_query($qrysal, $db) or die (mysql_error($db));
      $rowsal = mysql_fetch_assoc($rssal);
		 }
	 
	 if (isset($_POST['submit']))
         {
		 
$pf = $_POST['basic'] * $_POST['pf'] /100;
$tds = $_POST['basic'] * $_POST['tds'] /100;

   $month2 =$_POST['months']." ".$_POST['years'];// salary	
//   echo $_POST['p_date']."dfdf";
//   echo date('Y-m-d',strtotime($_POST['p_date']));
$query1="insert into salary (name,code,job_type,bank,date,month,basic,hra,ea,ta,incentive,bonus,pss,vm,arrears,nsbd,nnpl,npl,pf,tds,esi,other,total_d,nsc,remark,company) 
	values ('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['ecode'])."',
		'".mysql_real_escape_string($_POST['job'])."' ,'".mysql_real_escape_string($_POST['bank'])."' ,'".date('Y-m-d',strtotime($_POST['p_date']))."','".$month2."','".mysql_real_escape_string($_POST['basic'])."','".mysql_real_escape_string($_POST['hra'])."' ,'".mysql_real_escape_string($_POST['e_all'])."','".mysql_real_escape_string($_POST['t_all'])."','".mysql_real_escape_string($_POST['incentive'])."',
		'".mysql_real_escape_string($_POST['bonus'])."' ,'".mysql_real_escape_string($_POST['pss'])."','".mysql_real_escape_string($_POST['vehicle'])."','".mysql_real_escape_string($_POST['arrears'])."', '".mysql_real_escape_string($_POST['nsbd'])."' ,'".mysql_real_escape_string($_POST['nnpl'])."','".mysql_real_escape_string($_POST['npl'])."','".$pf."',
		'".$tds."' ,'".mysql_real_escape_string($_POST['esi'])."','".mysql_real_escape_string($_POST['other'])."','".mysql_real_escape_string($_POST['total_d'])."','".mysql_real_escape_string($_POST['nsc'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$qrytrans3p="select max(sno) as sid from salary where company='".$_SESSION['company']."'";
$result3p=  mysql_query($qrytrans3p);	
while($row3p = mysql_fetch_array($result3p))
{
$sid = $row3p['sid'];
}

$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
      $rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
      $row5p = mysql_fetch_assoc($rs5p);
	  
		if($row5p['name']=='Bank')
	  {
	  $pro_type = 'debit';
	  }
	  else{
	  $pro_type = 'amount';
	  }	

			$myqry = "INSERT INTO profit_loss(salary_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".mysql_real_escape_string($_POST['nsc']+$_POST['pte'])."','".date('Y-m-d',strtotime($_GET['p_date']))."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
			$result = mysql_query($myqry);
			
$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
      $rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
      $row5t = mysql_fetch_assoc($rs5t);
			
			if($row5t['name']=='Bank')
	  {
	  $pro_type = 'debit';
	  }
	  else{
	  $pro_type = 'amount';
	  }
			
			$myqry2 = "INSERT INTO profit_loss(salary_id,amount,date,acc_type,acc_name,company) "
                                . "VALUES('".$sid."','".mysql_real_escape_string($_POST['pte'])."','".date('Y-m-d',strtotime($_GET['p_date']))."','".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
			$result2 = mysql_query($myqry2);


if($rstrans)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Payroll/Salary Prepared', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


    print'<script>alert ("This Salary prepared successfully");</script>'; 
		print'<script>window.location="salary.php?p=1";</script>';
 
}
else
{
    print'<script>
        alert ("Please try again");
</script>';   
}}
	 
	 ?>
<html lang="en">
  <head>
  <style>
.form-group { text-align:left; }
</style>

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
            var txtFirstNumberValue = document.getElementById('nnpl').value;
            var txtSecondNumberValue = document.getElementById('nsbd').value;
            var result = txtFirstNumberValue * txtSecondNumberValue/31;
            if (!isNaN(result)) {
                document.getElementById('npl').value = result;
            }
        }
</script>

	<script>
function divide() {
            var basic = document.getElementById('basic').value;
            var hra = document.getElementById('hra').value;
			var ea = document.getElementById('e_all').value;
            var ta = document.getElementById('t_all').value;
			var incentive = document.getElementById('incentive').value;
            var bonus = document.getElementById('bonus').value;
			var pss = document.getElementById('pss').value;
            var vm = document.getElementById('vehicle').value;
			var arr = document.getElementById('arrears').value;
            var result = parseFloat(basic) + parseFloat(hra) + parseFloat(ea) + parseFloat(ta) + parseFloat(incentive) + parseFloat(bonus) + parseFloat(pss) + parseFloat(vm) + parseFloat(arr);
            if (!isNaN(result)) {
                document.getElementById('nsbd').value = result;
            }
        }
</script>

<script>
function sum() {
			var basic = document.getElementById('basic').value;
			var txtFirstNumberValue = document.getElementById('npl').value;
            var txtSecondNumberValue = document.getElementById('pf').value * basic / 100;
			var txtThirdNumberValue = document.getElementById('tds').value * basic / 100;
			var txtFifthNumberValue = document.getElementById('esi').value;
            var txtFourthNumberValue = document.getElementById('other').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) + parseFloat(txtThirdNumberValue) + parseFloat(txtFourthNumberValue) + parseFloat(txtFifthNumberValue);
            if (!isNaN(result)) {
                document.getElementById('total_d').value = result;
            }
        }
</script>

<script>

function subtract() {
            var first = document.getElementById('nsbd').value;
            var second = document.getElementById('total_d').value;
            var result = first - second;
            if (!isNaN(result)) {
                document.getElementById('nsc').value = result;
            }
        }

</script>

<script>

function add() {
            var first = document.getElementById('pf').value;
            var second = document.getElementById('tds').value;
			var basic = document.getElementById('basic').value;
			var pf = first * basic / 100;
			var tds = second * basic / 100;
			var esi = document.getElementById('esi').value * 1;
            var result = pf + tds + esi;
            if (!isNaN(result)) {
                document.getElementById('pte').value = result;
            }
        }

</script>


  </head>
  <body>
	 
  
  <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Human Resource</a></li>
            <li class="active">Prepare Salary</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Prepare Salary</h1>
        </section>
  
      
      
 	<!---
  <div id="main">
   
   	
	<div id="page-content-wrapper">
	
        <div class="container">
        <div class="container" style="padding-left:0px;">
	<!----	<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="salary.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>List Salaries</b></span></a>&nbsp;&nbsp   
<a href="salary_add.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;  border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Prepare Salary</b></span></a>
</div>

<!---        
        <div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">
<a href="../ledger/employee.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;"><span style="font-family:verdana; "> &nbsp;Add New Employee</span></a>
</div>


</div>
<!---   
        <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; padding-top:0px; margin-top:0px; min-height:60px;">
		</div>   
		--->
      
   
      <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Prepare Salary
                        </div>
                      </div>


                      <div class="portlet-body form">
            
                      <!-- BEGIN FORM-->
                      
                       <form method="post" action="salary_add.php?p=1" class="horizontal-form">
                      <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                <select name="empname" id="empname" class="form-control no-border-radius" required><option value="">-- Select Employee Name --</option><?php echo $employee ?></select>
                                
                                </div>
                              </div>
                              <!--/span-->
         
                        <!-----Submit Botton-->                      
									
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<input type="submit" name="submit_user" value="Submit" class="btn btn-primary btn-block">
			    					</div>
			
<!------Second Form----->						
                            
						</form>
                         <form method="post" action="salary_add.php?p=1" class="horizontal-form">
			       <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                               
									<label>Employee Name</label>
									<input type="text" name="userid" id="userid" class="form-control no-border-radius" readonly="true" placeholder="Employee Name" value="<?php echo $rowsal['name']; ?>" required>
			    					</div>                              
                            </div>
                             <!--/span---->                        
                        
                              <div class="col-md-6">
                                <div class="form-group">
								<label>Employee Code</label>                                                               
			    					<input type="text" name="ecode" id="ecode" class="form-control no-border-radius" readonly="true" placeholder="Employee Code" value="<?php echo $rowsal['eid']; ?>" required>
			    					</div>                              
                            </div>  <!--/span-->							
                   </div>    <!--/row-->
                            
                            
					          <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                 <label class="control-label">Basic Salary</label>
					<input type="text" name="basic" id="basic" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" readonly="true" title="Basic Salary" placeholder="Basic Salary" value="<?php echo $rowsal['b_salary']; ?>" required>
			    					</div>                              
                            </div>  <!--/span-->
                              
                              
						 <div class="col-md-6">
                                <div class="form-group">
										<label>Select Job Type</label>
			    						<select name="job" id="job" class="form-control no-border-radius" required><option value="">-- Select Job Type --</option>
										<option value="Part Time">Part Time</option>
										<option value="Parmanent">Parmanent</option>
										<option value="Trainee">Trainee</option>
										<option value="Channel Partner">Channel Partner</option>
										</select>
			    					</div>
                              
                            </div>    <!--/span-->
                            </div><!--/row-->
                              
                              
								
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>HRA (House Rent Allowance)</label>
			    						<input type="text" name="hra" id="hra" class="form-control no-border-radius" readonly="true" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" title="HRA (House Rent Allowance)" value="<?php echo $rowsal['b_salary']*$rowsal['hra']/100; ?>" required>
			    					</div>
                               </div>
							 <!--/span-->
                              
                              
								  <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-12">Select Salary Month</label>
                                    <div class="col-md-6">
                                        <select class="form-control" name="months"  required="">
                                            <option value="%%">-Months Name-</option>
                                            <?php 
                                            for($i=1;$i<=12;$i++) {
                                                $monthName = date('F', mktime(0, 0, 0, $i, 10));
                                                echo "<option value='$monthName'>$monthName</option>";
                                            } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select class="form-control" name="years" required="">
                                            <option value="%%">-Years-</option>
                                            <?php 
                                            $cr_yr = date('Y'); 
                                            $pr_yr = $cr_yr-7;
                                            for($ii=$pr_yr;$ii<=$cr_yr;$ii++) { 
                                                echo "<option value='$ii'>$ii</option>";
                                            } ?>
                                        </select>
                                    </div>
			    				<!--<input type="text" name="myDate" id="myDate" class="form-control no-border-radius monthYearPicker" placeholder="Select Salary Month" autocomplete="off" required>-->
 
                                    </div>
                            </div>  <!-----Span-->
                   </div>  <!----Row--->
                                  
                                  
                                  
									 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Education allowance</label>
			    						<input type="text" name="e_all" id="e_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Education allowance" value="<?php echo $rowsal['b_salary']*$rowsal['ea']/100; ?>" required>
			    					</div>
								 </div>  <!-----Span-->	
									
								
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Select Date</label>
			    						<input type="text" name="p_date" id="s_date_id" class="form-control no-border-radius" value="<?= date('d-m-Y'); ?>" placeholder="Select Date" autocomplete="off" required>
			    					</div>
                                 </div>  <!-----Span-->
                   </div>  <!----Row--->
                              
                              
									 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Transport Allowance</label>
			    						<input type="text" name="t_all" id="t_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Transport Allowance" value="<?php echo $rowsal['ta']; ?>" required>
			    					</div>
                               </div>  <!-----Span-->
                              
                              
									
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Number of No Paid Leaves</label>
			    						<input type="number" step="0.01" max="31" name="nnpl" id="nnpl" class="form-control no-border-radius" placeholder="Number of No Paid Leaves" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" required>
			    					</div>
                          </div>  <!-----Span-->
                   </div>  <!----Row--->    
                              
									
							 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Incentive</label>
			    						<input type="number" step="0.01" name="incentive" id="incentive" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Incentive" autocomplete="off" required>
			    					</div>
                              </div>  <!-----Span-->
                             
								
                              <div class="col-md-6">
                                <div class="form-group">
										<label>No Paid Leaves Deduction</label>
			    						<input type="text" name="npl" id="npl" class="form-control no-border-radius" readonly="true" autocomplete="off" placeholder="No Paid Leaves Deduction" required>
			    					</div>
                              </div>  <!-----Span-->
                   </div>  <!----Row--->          
                              
								 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Bonus</label>
			    						<input type="number" step="0.01" name="bonus" id="bonus" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Bonus" autocomplete="off" required>
			    					</div>
                               </div>  <!-----Span-->
                              
									
                              <div class="col-md-6">
                                <div class="form-group">
										<label>PF Deduction %</label>
			    						<input type="number" step="0.01" max="100" name="pf" id="pf" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="PF Deduction %" autocomplete="off" required>
			    					</div>
                              </div>  <!-----Span-->
                   </div>  <!----Row--->             
                              
                              
								 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Performance Sharing Scheme</label>
			    						<input type="number" step="0.01" name="pss" id="pss" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Performance Sharing Scheme" autocomplete="off" required>
			    					</div>
                               </div>  <!-----Span-->
									
							 <div class="col-md-6">
                                <div class="form-group">
										<label>TDS / Tax Deduction %</label>
			    						<input type="number" step="0.01" max="100" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" required>
			    					</div>
                                       </div>  <!-----Span-->
                   </div>  <!----Row--->      
                              
                   
								 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Vehicle Maintenance</label>
			    						<input type="number" step="0.01" name="vehicle" id="vehicle" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Vehicle Maintenance" required>
			    					</div>
                      </div>  <!-----Span-->         
                              
                              
						 <div class="col-md-6">
                                <div class="form-group">
										<label>ESI Deduction</label>
			    						<input type="number" step="0.01" name="esi" id="esi" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" autocomplete="off" placeholder="ESI Deduction" required>
			    					</div>
                                           </div>  <!-----Span-->
                   </div>  <!----Row--->    
                   
									 <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Arrears</label>
			    						<input type="number" step="0.01" name="arrears" id="arrears" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Arrears" autocomplete="off" required>
			    					</div>
                                </div>  <!-----Span-->     
                                     
									 <div class="col-md-6">
                                <div class="form-group">
										<label>Other Deduction</label>
			    						<input type="number" step="0.01" name="other" id="other" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Other Deduction" autocomplete="off" required>
			    					</div>
                           </div>  <!-----Span-->
                   </div>  <!----Row--->    
                   
					    <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
										<label>Net Salary Before Deductions</label>
			    						<input type="text" name="nsbd" id="nsbd" class="form-control no-border-radius" readonly="true" placeholder="Net Salary Before Deductions" required>
			    					</div>
					 </div>  <!-----Span-->		
                             
                                         
                            <div class="col-md-6">
                                <div class="form-group">
										<label>Total Deduction</label>
			    						<input type="text" name="total_d" id="total_d" class="form-control no-border-radius" readonly="true" placeholder="Total deduction" required>
			    					</div>
								      </div>  <!-----Span-->
                   </div>  <!----Row--->  	
									
									<div class="row">
									<div class="col-md-6">
                                <div class="form-group">
										<label>Net Payable Salary</label>
			    						<input type="text" name="nsc" id="nsc" class="form-control no-border-radius" readonly="true" placeholder="Net Payable Salary" required>
			    					</div>
								      </div>  <!-----Span-->
                   </div>  <!----Row--->  	
									
									<div class="row">
									<div class="col-md-6">
                                <div class="form-group">
									<label>Select Account Type</label>
									<select name="acc_t" id="acc_t" class="form-control no-border-radius" placeholder="Select Account Type" onchange="showUser(this.value)" required><option value="">-- Select Account Type --</option><option value="14">Expenses</option><option value="15">Other Expenses</option><!--<?php echo $acc_t ?>--></select>
			    					</div>
			    				  </div>  <!-----Span-->
			    				
									<div class="col-md-6">
                                <div class="form-group">
									<label>Select Account Name</label>
			    						<select name="acc_n" id="acc_n" class="form-control no-border-radius" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
									</div>
									</div>  <!-----Span-->
                         </div>  <!----Row--->  
                   
									
									<hr style="margin:0px auto 15px;">
									<div class="row">
											<div class="col-md-6">
                                <div class="form-group">
										<label>PF, TDS/TAX, ESI Total amount</label>
			    						<input type="text" name="pte" id="pte" class="form-control no-border-radius" readonly="true" placeholder="PF, TDS/TAX, ESI Total amount" required>
			    							</div>
                               		</div>  <!-----Span-->
                         </div>  <!----Row---> 
                   
                   
									<div class="row">
							<div class="col-md-6">
                                <div class="form-group">
										<label class="control-label"> Account Type for PF, TDS/TAX, ESI</label>
										
			                <select name="acc_tt" id="acc_tt" class="form-control no-border-radius" placeholder="Select Account Type" onchange="showTax(this.value)" required><option value="">-- Select Account Type --</option><option value="8">Current Liabilities</option><option value="9">Non Current Liabilities</option><option value="1">Not Applicable</option><!--<?php echo $acc_t ?>--></select>
			    					</div>
                               		</div>  <!-----Span-->
                                          
									
						<div class="col-md-6">
                                <div class="form-group">
										<label class="control-label"> Account Name for PF, TDS/TAX, ESI</label>
										
			                <select name="acc_nt" id="acc_nt" class="form-control no-border-radius" placeholder="Select Account Name" required><option value="">-- Select Account Name--</option><?php echo $acc_n ?></select>
			    					</div>
									</div>    <!-----Span-->
                                        </div>  <!----Row--->  
                      
									<hr style="margin:0px auto 15px;">
									<div class="row">  
									<div class="col-md-6">
                                <div class="form-group">
										<label>Remark</label>
			    						<input type="text" name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark" required>
			    					</div>
			    				</div>  <!-----Span-->
                         </div>  <!----Row---> 
                   
                   
                            <div class="form-actions right" style="text-align:right;">
							<input type="submit" name="submit" value="Prepare Salary" class="btn blue no-border-radius">                       
                            <input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
                            </div>
						<!---			
							<div class="form-group col-xs-2 col-sm-2 col-md-2  col-md-offset-4">		    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
							<div class="form-group col-xs-2 col-sm-2 col-md-2">		    			
			    			<input type="submit" name="submit" value="Prepare Salary" class="btn btn-primary btn-block">
							</div>
								-->	
								
			    		</form>
			    	</div>
	    		</div>
    		</div>
			
    	</div>

    </div>
           
                </section>
	</div>
            <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#e_date_id').datepick();
});
</script>
      <?php include_once("footer.php"); ?>   
                    
<!-- <script>
$(function() {
$('.monthYearPicker').datepicker( {
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    onClose: function(dateText, inst) { 
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1));
    }
});
});
</script> -->
<!--   <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#s_date_id').datepick(); 
});
</script> -->
  </body>
</html>
<?php
}
	 ?>


