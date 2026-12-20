<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
$qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		 
		 $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	  
	  $qrypurchase="select * from purchase where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rspurchase = mysql_query($qrypurchase) or die (mysql_error($db));
       $rowpurchase = mysql_fetch_array($rspurchase);
		 
		$qrypro="select * from products where company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
		 
		 
	$qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ven='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $ven.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
      
      //****** Popup box submission code start
	$session_id=$rowpurchase['session_id'];
	$maxid=$rowpurchase['maxid'];
	
	 if (isset($_POST['submit_pre']))
         {
			$amt=$_POST['unit']*$_POST['rate'];
                        $tax_amt=$_POST['unit']*$_POST['rate']*$_POST['tax_prsnt']/100;
			$qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,tax_prsnt,tax_amt,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
			$rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                        
                        if($_POST['s_type']=='Product')
        {
        $qry_inv_tmp="insert into purchase_inv_tmp(vendor,service,category,rate,unit,amt,type,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".$_POST['rate']."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','add','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
            $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));
        }
		}
	//****** Popup box submission code end
	
        //****** Popup box delete row code start
	if (isset($_POST['dlt_trans']))
         {
	$qry_select="select * from purchase_pre_tmp where sno='".$_POST['dlt_id']."'";
	$rs_select=mysql_query($qry_select, $db) or die (mysql_error($db));
        $row_select=  mysql_fetch_array($rs_select);
        
        if($row_select['s_type']=='Product')
        {
        $qry_inv_tmp="insert into purchase_inv_tmp(vendor,service,category,rate,unit,amt,type,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".$row_select['service']."','".$row_select['category']."','".$row_select['rate']."','".$row_select['unit']."','".$row_select['amt']."','delete','".$row_select['maxid']."','".$row_select['session_id']."','".mysql_real_escape_string($_SESSION['company_id'])."')";
        $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));
	 
        }	
            
        $qry_dlt="delete from purchase_pre_tmp where sno='".$_POST['dlt_id']."'";
	$rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
	}
	//****** Popup box delete row code end
                
	// main form submit 
        if (isset($_POST['submit']))
         {
            $qry_num="select count(*) as num_row from purchase_pre_tmp where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
			 $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
			 $row_num=mysql_fetch_array($rs_num);
			 $num_row=$row_num['num_row'];
			 
			 //if no of row is zero, give alert for adding transactions
			 if($num_row==0)
			 {
				  print'<script>alert ("You did not added any Service/Product");</script>';  
			 }
			 elseif($num_row==1)
			 {
			 $qry_details="select * from purchase_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
			 $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
			 $row_details=mysql_fetch_array($rs_details); 
			 
			 $s_type=$row_details['s_type'];
			 $service=$row_details['service'];
			 $rate=$row_details['rate'];
			 $unit=$row_details['unit'];
                         $tax_prsnt=$row_details['tax_prsnt'];
                         $samt=$row_details['tax_amt'];
			 $category=$row_details['category'];
			 }
			 elseif($num_row>1)
			 {
				$s_type='Multiple';
				$service='Multiple';
				$rate='Multiple';
				$unit='Multiple';
                                $tax_prsnt='Multiple';
                                $tax_amt='Multiple';
				$category='Multiple';
			 } 
            
	if ($num_row!=0)
         {
//purchase table update		
$query1="update purchase set s_type='".$s_type."',service='".$service."',invoice='".mysql_real_escape_string($_POST['invoice'])."' ,p_date='".mysql_real_escape_string($_POST['p_date'])."',rate='".$rate."',unit='".$unit."',amt='".mysql_real_escape_string($_POST['amt'])."',discount='".mysql_real_escape_string($_POST['inv_dis'])."',percent='".$tax_prsnt."',samt='".mysql_real_escape_string($_POST['samt'])."',total='".mysql_real_escape_string($_POST['price'])."',od='".mysql_real_escape_string($_POST['price'])."',status='Pending',remark='".mysql_real_escape_string($_POST['remark'])."',category='".$category."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

//delete data from profit_loss table
$protransv="delete from profit_loss where purchase_id='".$_POST['id']."' and company='".$_SESSION['company']."'";
$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

 //insert data into profit_loss table
$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
$rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
$row5p = mysql_fetch_assoc($rs5p);
	  
$myqry = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
$result = mysql_query($myqry);
			
$qry5d="select * from account_type where sno='".$_POST['acc_td']."'";
$rs5d = mysql_query($qry5d, $db) or die (mysql_error($db));
$row5d = mysql_fetch_assoc($rs5d);
			
$myqry1 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['inv_dis'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5d['name'])."','".mysql_real_escape_string($_POST['acc_nd'])."','".mysql_real_escape_string($_SESSION['company'])."')";
$result1 = mysql_query($myqry1);

$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
$rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
$row5t = mysql_fetch_assoc($rs5t);
			
$myqry2 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['samt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
$result2 = mysql_query($myqry2);
		
//delete old data from purchase_pre
$qry_pre_dlt="delete from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
$exe_qry=mysql_query($qry_pre_dlt,$db) or die(mysql_error($db));
      
//insert new data into purchase_pre
$qry_pre_ins="select * from purchase_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
$rs_pre_ins=mysql_query($qry_pre_ins,$db) or die(mysql_error($db));
while($row_pre_ins=  mysql_fetch_array($rs_pre_ins))
{
$qry_purchase_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,tax_prsnt,tax_amt,maxid,session_id,company_id)values('".$row_pre_ins['vendor']."','".$row_pre_ins['s_type']."','".$row_pre_ins['service']."','".$row_pre_ins['category']."','".$row_pre_ins['rate']."','".$row_pre_ins['unit']."','".$row_pre_ins['amt']."','".$row_pre_ins['tax_prsnt']."','".$row_pre_ins['tax_amt']."','".$row_pre_ins['maxid']."','".$row_pre_ins['session_id']."','".$row_pre_ins['company_id']."')";
$rs_purchase_pre=mysql_query($qry_purchase_pre, $db) or die (mysql_error($db));
}		 


//inventory management
$qry_details="select * from purchase_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
$rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
while($row_details=mysql_fetch_array($rs_details))
{
if ($row_details['type']=='add')
{ 
 $qryinv="select * from products where product='".$row_details['service']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] + $row_details['unit'];
				$asset = $row_details['rate'] * $quantity;
				$query="update products set quantity='".$quantity."',price='".$row_details['rate']."', asset='".$asset."' where product='".$rowinv['product']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
				$rstran = mysql_query($query, $db) or die (mysql_error($db));		  
				
				if($rowinv['quantity']<0)
				{
					$balance = $row_details['unit'] + $rowinv['quantity'];
				}
				else {
					$balance = $row_details['unit'];
				}
				if($balance<0)
				{
						$balance = 0;
				}
				
				$query2="insert into products_trans (product_id,purchase_id,product,quantity,balance,price,asset,category,date, remark,company) values ('".mysql_real_escape_string($rowinv['sno'])."','".$_REQUEST['id']."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($row_details['unit'])."','".$balance."','".mysql_real_escape_string($row_details['rate'])."','".mysql_real_escape_string($row_details['amt'])."','".mysql_real_escape_string($row_details['category'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
			}
         }
         elseif ($row_details['type']=='delete')
         {
        $qryinv_trns1="select * from products_trans where purchase_id='".$_REQUEST['id']."' and product='".$row_details['service']."' and category='".$row_details['category']."' and quantity='".$row_details['unit']."' and price='".$row_details['rate']."'";
	$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
	while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
	{
            $query="update products set quantity=quantity-".$rowinv_trns1['quantity']." where product='".$rowinv_trns1['product']."' and category='".$rowinv_trns1['category']."' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($query, $db) or die (mysql_error($db));               
                            
        }
        
        $protransv="delete from products_trans where purchase_id='".$_REQUEST['id']."' and product='".$row_details['service']."' and category='".$row_details['category']."' and quantity='".$row_details['unit']."' and price='".$row_details['rate']."'";
        $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
		 
         }
         }

//delete data from inventory temp table
$qry_dlt="delete from purchase_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
$rs_dlt=mysql_query($qry_dlt,$db) or die(mysql_error($db));

if($rstrans)
{
    print'<script>alert ("This purchase edited successfully");window.location="purchase.php?p=1"</script>';   
}
else
{
    print'<script>alert ("Please try again");</script>';   
}}

}	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
 
<script>
function showCategory(str) {
	str = encodeURIComponent(str);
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
                document.getElementById("product").innerHTML = xmlhttp.responseText;
				document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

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
	
<link href="http://netdna.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<!--	<script>
function multiply() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = txtFirstNumberValue * txtSecondNumberValue;
            if (!isNaN(result)) {
                document.getElementById('amt').value = parseInt(result);
				document.getElementById('remark').value = '';
            }
        }
</script>
-->
<script>
function add() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
            if (!isNaN(result)) {
                document.getElementById('modal_price').value = result.toFixed(2);
            }
        }
</script>

<script>
function divide() {
            var txtFirstNumberValue = document.getElementById('modal_price').value;
            var txtSecondNumberValue = document.getElementById('tax_prsnt').value;
            var result = parseFloat(txtFirstNumberValue) + (parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue)/100);
            if (!isNaN(result)) {
                document.getElementById('modal_tprice').value = result.toFixed(2);
            }
        }
</script>

<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('samt').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) -parseFloat(txtThirdNumberValue);
            if (!isNaN(result)) {
                document.getElementById('price').value = result;
            }
        }
</script>

<script>

function subtract() {
            var first = document.getElementById('amt').value;
            var second = document.getElementById('inv_dis_pr').value;
            var result = first * second/100;
            if (!isNaN(result)) {
                document.getElementById('inv_dis').value = result;
            }
        }

</script>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Account Manager</a></li>
            <li class="active">Edit Purchase Bill</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Purchase Bill</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
  <!---      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                 <li class="">
                      <a href="purchase_add.php">Purchase Bill</a>
                  </li>
                  <li class="active">
                      <a href="purchase.php?p=1">View Purchase Logs</a>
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
                          <i class="fa fa-gift"></i>Edit Purchase Bill
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <div class="row">
						<div class="col-md-4">
						<button class="btn btn-primary btn-block" data-toggle="modal" data-target="#myModal">
						Add/Remove Product/Service
						</button>
						</div>
						</div>
						<!-- BEGIN FORM-->
                        <form role="form" method="post" action="purchase_s.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Vendor Name</label>
                                  <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $rowpurchase['vendor']; ?>" required>
									<input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>">
                                </div>
                              </div>
                              <!--/span-->
<?php
 $qry_amt="select sum(amt) as amt from purchase_pre_tmp where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
 $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error($db));
 $row_amt=mysql_fetch_array($rs_amt);
 $total_amt=$row_amt['amt'];
?>						  
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Price</label>
                                  <input type="text" name="amt" id="amt" class="form-control" readonly="true" value="<?php echo $total_amt; ?>" required>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Account Type</label>
                                  <select name="acc_t" id="acc_t" class="form-control" placeholder="Select Account Type" onchange="showUser(this.value);subtract();sum();" required><option value="">-- Select Account Type --</option><option value="16">Purchase</option><!--<?php echo $acc_t ?>--></select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Account Name</label>
                                  <select name="acc_n" id="acc_n" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Discount %</label>
                                  <input type="number" step="0.01" max="100" name="inv_dis_pr" id="inv_dis_pr" class="form-control" autocomplete="off" onkeyup="subtract();sum();" value="<?php echo number_format($rowpurchase['amt']/$rowpurchase['discount'],2); ?>" placeholder="Discount %" required>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Discount Amount</label>
                                  <input type="text" name="inv_dis" id="inv_dis" class="form-control" readonly="true" value="<?php echo $rowpurchase['discount']; ?>" placeholder="Discount Amount" required>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Account Type for Discount:</label>
                                  <select name="acc_td" id="acc_td" class="form-control" placeholder="Select Account Type" onchange="showDis(this.value);subtract();sum();" required><option value="">-- Select Account Type --</option><option value="11">Income</option><option value="12">Other Income</option><option value="1">Not Applicable</option><!--<?php echo $acc_t ?>--></select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Account Name for Discount:</label>
                                  <select name="acc_nd" id="acc_nd" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
						
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label>Invoice No.</label>
                                  <input type="text" name="invoice" id="invoice" class="form-control" autocomplete="off" value="<?php echo $rowpurchase['invoice']; ?>" placeholder="Invoice No." required>
                                </div>
                              </div>
<?php
 $qry_tax_amt="select sum(tax_amt) as tax_amt from purchase_pre_tmp where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
 $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error($db));
 $row_tax_amt=mysql_fetch_array($rs_tax_amt);
 $total_tax_amt=$row_tax_amt['tax_amt'];
?>   
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">GST Amount</label>
                                  <input type="text" name="samt" id="samt" class="form-control" readonly="true" value="<?php echo $total_tax_amt; ?>" placeholder="VAT/S. Tax Amount" required>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/span-->
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Account Type for GST</label>
                                <select name="acc_tt" id="acc_tt" class="form-control" placeholder="Select Account Type" onchange="showTax(this.value);subtract();sum();" required><option value="">-- Select Account Type --</option><option value="2">Current Assets</option><option value="5">Non-Current Assets</option><option value="1">Not Applicable</option><!--<?php echo $acc_t ?>--></select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Account Name for GST</label>
                   <select name="acc_nt" id="acc_nt" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name--</option><?php echo $acc_n ?></select>
                              </div>
                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Total Price</label>
                                <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $rowpurchase['total']; ?>" placeholder="Total Price" required>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label>Select Date</label>
                              <input type="date" name="p_date" id="p_date" class="form-control input-sm" value="<?php echo $rowpurchase['p_date']; ?>" autocomplete="off" placeholder="Select Date" required>
                            </div>
                            </div>
							<div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                               <label>Remark</label>
                              <input type="text" name="remark" id="remark" class="form-control" onclick="subtract();sum();" autocomplete="off" value="<?php echo $rowpurchase['remark']; ?>" placeholder="Remark">
                              </div>
                            </div>
                            </div>
                            <div class="form-actions right">
							 <button type="submit" name="submit" class="btn blue no-border-radius">Update Purchase</button>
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
	  
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Enter Product/Service Details</h4>
      </div>
      <div class="modal-body">
        <!-- form code starts -->
		
		<div class="panel-body">
			<form role="form" method="post" action="purchase_s.php?p=1">
								<div class="form-group col-xs-6">
										<label>Purchase Type</label>
									<input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
                                                                        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                                                                                <select name="s_type" id="s_type" class="form-control input-sm" required><option value="">-- Select Purchase Type --</option>
										<option value="Product">Product</option>
										<option value="Service">Service</option>
									</select>
			    					</div>
								<div class="form-group col-xs-6">
									<label>Select Category</label>
			    						<select name="category" id="category" class="form-control input-sm" onchange="showCategory(this.value)" required><option value="">-- Select Category --</option>
										<?php echo $cat; ?>
										</select>
									
			    					</div>
								
								 <div class="form-group col-xs-6">
										<div id="product1">
										<label>Select Product/Service</label>
										<select name="product" id="product" class="form-control input-sm" required><option value="">-- Select Product/Service --</option></select>
										
										</div>
										
			    					</div> 
									
									<div class="form-group col-xs-6">
									<label>Rate(INR) per unit</label>
			    						<input type="number" step="0.001" name="rate" id="rate" class="form-control input-sm" autocomplete="off" placeholder="Rate(INR) per unit" onkeyup="add();divide();" required>
			    					</div>
									
								
									<div class="form-group col-xs-6">
										<label>Total Units</label>
			    						<input type="number" step="0.01" name="unit" id="unit" class="form-control input-sm" autocomplete="off" placeholder="Total Units" onkeyup="add();divide();" required>
			    					</div>
                                            <div class="form-group col-xs-6">
										<label>Price</label>
                                                                                <input type="number" name="modal_price" id="modal_price" class="form-control input-sm" autocomplete="off" placeholder="Price" readonly="true" onkeyup="add();divide();" required>
			    					</div>
                                            <div class="form-group col-xs-6">
										<label>GST %</label>
			    						<input type="number" step="0.01" max="100" name="tax_prsnt" id="tax_prsnt" class="form-control input-sm" autocomplete="off" placeholder="GST %" onkeyup="add();divide();" required>
			    					</div>
							<div class="form-group col-xs-6">
										<label>Total Price</label>
                                                                                <input type="number" name="modal_tprice" id="modal_tprice" class="form-control input-sm" autocomplete="off" placeholder="Total Price" onkeyup="add();divide();" readonly="true" required>
			    					</div>		
							
							<div class="row">
							<div class="form-group col-xs-3 col-md-offset-3">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-3">
			    			<input type="submit" name="submit_pre" value="Submit" class="btn btn-primary btn-block">
							</div>
							</div>
			    		</form>
			    	</div>
		
		<!--form code ends-->

<!-- code for showing added product in the modal -->
 <?php               
 
$qry_pre="select * from purchase_pre_tmp where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

echo "<table><tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:22%'>Product/Service</th><th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th><th style='text-align:center;width:18%'>Price</th><th style='text-align:center;width:10%'>GST %</th><th style='text-align:center;width:14%'>GST</th><th style='text-align:center;width:10%'>Delete</th></tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
	echo "<form method='post' action='purchase_s.php'><tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td><td style='text-align:center;'>".$row_pre['rate']."</td><td style='text-align:center;'>".$row_pre['unit']."</td><td style='text-align:center;'>".$row_pre['amt']."</td><td style='text-align:center;'>".$row_pre['tax_prsnt']."</td><td style='text-align:center;'>".$row_pre['tax_amt']."</td><td><input type='hidden' name='userid' value='".$rowpurchase['vendor']."'><input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='hidden' name='id' value=".$_REQUEST['id']."><input type='submit' name='dlt_trans' value='Delete' /></td></tr></form>";
}

?>
</table>          
<!-- /code for showing added product in the modal -->                
                
				
      </div>
      <div class="modal-footer">
        
      </div>
    </div>
  </div>
</div>
									
<!-- Modal Ends -->

<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script>
test_skill();
</script> 
<?php
} //end of check login if condition
?>