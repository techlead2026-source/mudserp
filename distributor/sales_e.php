<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
 
	  $qrypro="select * from products where company='".mysql_real_escape_string($_SESSION['company'])."' group by product";
        $rspro = mysql_query($qrypro,$db) or die (mysql_error($db)); 
          while($rowpro = mysql_fetch_assoc($rspro))
          {
            $pro.='<option value="'.$rowpro['sno'].'">'.$rowpro['product'].'</option>';
          }
	 
	 $qrysale="select * from dis_invoice where id='".$_REQUEST['id']."' and company_id='".$_SESSION['company_id']."'";
      $rssale = mysql_query($qrysale) or die (mysql_error($db));
       $rowsale = mysql_fetch_array($rssale);
	 
	 $gst_type=$rowsale['gst_type'];
		$qryacc_n="select * from account_name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
 
	 
	 
	 $qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      } 
      
        //****** Popup box submission code start
//	$session_id=$rowsale['session_id'];
	$maxid=$rowsale['id'];
	$invoice_type=$rowsale['invoice_type'];
	
	 if (isset($_POST['submit_pre']))
         {
	$amt=$_POST['unit']*$_POST['rate'];
        $dis_amt=$_POST['unit']*$_POST['rate']*$_POST['dis_prsnt']/100;
        $tax_amt222 = $amt-$dis_amt;
        $tax_amt=$tax_amt222*$_POST['tax_prsnt']/100;
        
        
//        ----------------------------------------New Code--------------------------------
        if($gst_type == 'IGST')
        {                       
            $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        . " `igst`, `igst_amt`,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$_POST['tax_prsnt']."', '".$tax_amt."', "
                        . "'".$_POST['gst_type']."', '".$invoice_type."', "
                        . "'".$_POST['product']."', '".$_POST['description']."', "
                        . "'".$_POST['inv_hsn']."', "
                  . "'".$_POST['unit']."', '".$_POST['rate']."', '".$_POST['dis_prsnt']."');"; 
      $rs_sales_pre=mysql_query($e_query, $db) or die (mysql_error($db));
        }
        elseif($gst_type == 'UTGST')
        {
            $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        . " `utgst`, `utgst_amt`,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$_POST['tax_prsnt']."', '".$tax_amt."', "
                        . "'".$_POST['gst_type']."', '".$invoice_type."', "
                        . "'".$_POST['product']."', '".$_POST['description']."', "
                        . "'".$_POST['inv_hsn']."', "
                  . "'".$_POST['unit']."', '".$_POST['rate']."', '".$_POST['dis_prsnt']."');"; 
      $rs_sales_pre=mysql_query($e_query, $db) or die (mysql_error($db));
            
         }
        else
            {
            $sgst =  $cgst = $_POST['tax_prsnt']/2; 
            $sgst_amt =  $cgst_amt = $tax_amt/2;              
             $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        .  "cgst,cgst_amt,sgst,sgst_amt,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$cgst."', '".$cgst_amt."', "
                        . "'".$sgst."', '".$sgst_amt."', "
                        . "'".$_POST['gst_type']."', '".$invoice_type."', "
                        . "'".$_POST['product']."', '".$_POST['description']."', "
                        . "'".$_POST['inv_hsn']."', "
                  . "'".$_POST['unit']."', '".$_POST['rate']."', '".$_POST['dis_prsnt']."');"; 
      $rs_sales_pre=mysql_query($e_query, $db) or die (mysql_error($db));
      
          
    
        }
        
//        echo $invoice_type;
          if($invoice_type == 'Product')
           {
               $query2="insert into distributor_inventory (invoice_id,product_id,quantity_dr,rate,date,remarks,dis_id,company_id)"
                        . " values ('".$maxid."','".$_POST['product']."','".$_POST['unit']."','".$_POST['rate']."','".date('Y-m-d')."','','".$_SESSION['user_id']."','".$_SESSION['company_id']."')";
                $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

//              $e_query1 = "INSERT INTO `dis_products_trans` (`dis_id`, `product`, `quantity`,"
//                   . " `price`, `balance`, `asset`, `company`,`remark`, `date`) "
//                   . "VALUES ('".$_SESSION['user_id']."', '".$_POST['product']."','".$_POST['unit']."', "
//                   . "'".$_POST['rate']."', '".$_POST['unit']*$_POST['rate']."','".$_POST['unit']*$_POST['rate']."', '".$_SESSION['company']."','','".date('Y-m-d')."');"; 
//                $rst1 = mysql_query($e_query1, $db) or die (mysql_error($db));
           }
//        ----------------------------------------New Code--------------------------------
        
        
//	$qry_sales_pre="insert into sales_pre_tmp(customer,s_type,service,category,description,rate,unit,amt,tax_prsnt,tax_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('".$rowsale['customer']."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['description'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
//	$rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
        
        
	//****** Popup box submission code end
         }        
                
        //****** Popup box delete row code start
	if (isset($_POST['dlt_trans']))
         { 
        $qry_dlt="delete from dis_invoice_trans where id='".$_POST['dlt_id']."'";
	$rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
        $product_id = $_POST['product_id'];
        $inv_id = $_GET['id'];
        $qry_dlt2="delete from distributor_inventory where invoice_id='".$inv_id."' and product_id='".$product_id."' and   dis_id ='".$_SESSION['user_id']."' and  company_id='".$_SESSION['company_id']."' limit 1";
	$rs_dl2t=mysql_query($qry_dlt2, $db) or die (mysql_error($db));
        }
	//****** Popup box delete row code end
      
	 
	 if (isset($_POST['submit']))
         {
            
        $query="update dis_invoice set inwords='".$_POST['container']."',s_date='".$_POST['p_date']."',due_date='".$_POST['e_date']."' ,invoice_no='".$_POST['invoice']."'  where id='".$_GET['id']."' and   dis_id ='".$_SESSION['user_id']."' and  company_id='".$_SESSION['company_id']."' limit 1";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        
             print'<script>alert ("Invoice Updated successfully");window.location="sales.php?p=1";</script>';
	 
        }   	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
 
 <script>
function test_skill() {
    var junkVal=document.getElementById('price').value;
    junkVal=Math.floor(junkVal);
    var obStr=new String(junkVal);
    numReversed=obStr.split("");
    actnumber=numReversed.reverse();

    if(Number(junkVal) >=0){
        //do nothing
    }
    else{
        alert('wrong Number cannot be converted');
        return false;
    }
    if(Number(junkVal)==0){
        document.getElementById('container').innerHTML=obStr+''+'Rupees Zero Only';
        return false;
    }
    if(actnumber.length>9){
        alert('Oops!!!! the Number is too big to covertes');
        return false;
    }

    var iWords=["Zero", " One", " Two", " Three", " Four", " Five", " Six", " Seven", " Eight", " Nine"];
    var ePlace=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
    var tensPlace=['dummy', ' Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];

    var iWordsLength=numReversed.length;
    var totalWords="";
    var inWords=new Array();
    var finalWord="";
    j=0;
    for(i=0; i<iWordsLength; i++){
        switch(i)
        {
        case 0:
            if(actnumber[i]==0 || actnumber[i+1]==1 ) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+' Only';
            break;
        case 1:
            tens_complication();
            break;
        case 2:
            if(actnumber[i]==0) {
                inWords[j]='';
            }
            else if(actnumber[i-1]!=0 && actnumber[i-2]!=0) {
                inWords[j]=iWords[actnumber[i]]+' Hundred and';
            }
            else {
                inWords[j]=iWords[actnumber[i]]+' Hundred';
            }
            break;
        case 3:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Thousand";
            }
            break;
        case 4:
            tens_complication();
            break;
        case 5:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Lakh";
            }
            break;
        case 6:
            tens_complication();
            break;
        case 7:
            if(actnumber[i]==0 || actnumber[i+1]==1 ){
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+" Crore";
            break;
        case 8:
            tens_complication();
            break;
        default:
            break;
        }
        j++;
    }

    function tens_complication() {
        if(actnumber[i]==0) {
            inWords[j]='';
        }
        else if(actnumber[i]==1) {
            inWords[j]=ePlace[actnumber[i-1]];
        }
        else {
            inWords[j]=tensPlace[actnumber[i]];
        }
    }
    inWords.reverse();
    for(i=0; i<inWords.length; i++) {
        finalWord+=inWords[i];
    }
    
//    finalWord=document.getElementById('currency').value + finalWord;
    
    document.getElementById('container').value=  finalWord;
}
</script>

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
            var txtThirdNumberValue = document.getElementById('dis_prsnt').value;
            var result = parseFloat(txtFirstNumberValue) + (parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue)/100) - + (parseFloat(txtFirstNumberValue) * parseFloat(txtThirdNumberValue)/100);
            if (!isNaN(result)) {
                document.getElementById('modal_tprice').value = result.toFixed(2);
            }
        }
</script>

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

<!--<script>

function subtract() {
            var first = document.getElementById('amt').value;
//            var second = document.getElementById('inv_dis_pr').value;
            var result = first * second/100;
            if (!isNaN(result)) {
                document.getElementById('inv_dis').value = result;
            }
        }

</script>-->
<!--
	<script>
function divide() {
			
			
			if (document.getElementById('samt_type2').checked) {
			samt_type = document.getElementById('samt_type2').value;
			
			}
			else {
			samt_type = document.getElementById('samt_type1').value;
			
			}
			
			
	
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('percentage').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
			
			
			if(samt_type=='discounted')
			{
            var result = (txtFirstNumberValue - txtThirdNumberValue) * txtSecondNumberValue/100;
			}
			else
			{
            var result = txtFirstNumberValue * txtSecondNumberValue/100;
			}
			
            if (!isNaN(result)) {
                document.getElementById('samt').value = result;
				
            }
        }
</script>
-->
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
            <li class="active">Edit Invoice</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Invoice</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
  <!--      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li>
					<a href="invoice.php">Generate Invoice</a>
				  </li>
				  <li>
					<a href="cash_bill.php">Generate Cash Bill</a>
				  </li>
				  <li class="active">
					<a href="sales.php?p=1">Invoice List</a>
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
                          <i class="fa fa-gift"></i>Edit Invoice
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <div class="row">
                            
                                <form role="form" method="post" action="sales_e.php?id=<?php echo $_GET['id'];?>&p=1">
			    		
									
					<div class="col-md-12">				
                                            <div class="form-group col-md-3">
                                                   <div id="product1">
                                                   <label>Select Product</label>
                                                   <select name="product" id="product" onchange="get_hsn(this)" data-id="hsn_number1"  class="form-control input-sm" required><option value="">-- Select Product --</option><?php echo $pro;?></select>

                                                   </div>

                                            </div>  
                                             
						<div class="form-group col-md-3">
									<label>Product/Service Description</label>
			    						<textarea name="description" id="description" class="form-control input-sm" autocomplete="off" placeholder="Product/Service Description" style="height:30px;" required></textarea>
										<input type="hidden" name="inv_type" value="<?php echo $rowsale['invoice_type']; ?>"> 
										<input type="hidden" name="gst_type" value="<?php echo $gst_type; ?>"> 
                                                                                <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
			    					</div>
									
																					
			    					 
									
									
															
                                                                <div class="form-group col-md-3">
									<label>HSN Number </label>
			    						<input type="text" id="hsn_number1"  name="inv_hsn"   class="form-control input-sm" autocomplete="off" placeholder="HSN Number" required>
			    					</div>
                                                                <div class="form-group col-md-3">
									<label>Rate(INR) per unit</label>
			    						<input type="number" step="0.001" name="rate" id="rate" class="form-control input-sm" autocomplete="off" placeholder="Rate(INR) per unit" onkeyup="add();divide();" required>
			    					</div>
			    					</div>
								<div class="col-md-12">	
								
									<div class="form-group col-md-3">
										<label>Total Units</label>
			    						<input type="number" step="0.01" name="unit" id="unit" class="form-control input-sm" autocomplete="off" placeholder="Total Units" onkeyup="add();divide();" required>
			    					</div>
                                            
                                                       <div class="form-group col-md-3">
										<label>Price</label>
                                                                                <input type="number" name="modal_price" id="modal_price" class="form-control input-sm" autocomplete="off" placeholder="Price" readonly="true" onkeyup="add();divide();" required>
			    					</div>
                                
                                            <div class="form-group col-md-3">
										<label><?php echo $rowsale['gst_type']; ?> %</label>
			    						<input type="number" step="0.01" max="100" name="tax_prsnt" id="tax_prsnt" class="form-control input-sm" autocomplete="off" placeholder="GST %" onkeyup="add();divide();" required>
			    					</div>
                                <div class="form-group col-md-3">
										<label>Discount %</label>
			    						<input type="number" step="0.001" max="100" name="dis_prsnt" id="dis_prsnt" class="form-control input-sm" autocomplete="off" placeholder="Discount" onkeyup="add();divide();" required>
			    					</div>
                                
						<div class="form-group col-md-3">
										<label>Total Price</label>
                                                                                <input type="number" name="modal_tprice" id="modal_tprice" class="form-control input-sm" autocomplete="off" placeholder="Total Price" onkeyup="add();divide();" readonly="true" required>
			    					</div>		
							
							<div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group col-xs-3 col-md-offset-3">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-3">
			    			<input type="submit" name="submit_pre" value="Submit" class="btn btn-primary btn-block">
							</div>
                                                            </div>
							
							</div>
			    		</form>

 <?php               
 
$qry_pre="select * from dis_invoice_trans where dis_invoice_id='".$_GET['id']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

echo "<table style='width:100%;'><tr style='border-bottom:1px solid grey;'>"
. "<th style='text-align:left;width:25%'>Product</th>"
        . "<th style='text-align:center;width:10%'>HSN</th>"
        . "<th style='text-align:center;width:10%'>Rate</th>"
        . "<th style='text-align:center;width:10%'>Unit</th>"
        . "<th style='text-align:center;width:15%'>Price</th>";
        if($rowsale['gst_type'] == 'IGST')
        {
         echo "<th style='text-align:center;width:20%'>IGST %</th>";   
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
          echo "<th style='text-align:center;width:20%'>UTGST %</th>";  
        }
        else{
          echo "<th style='text-align:center;width:10%'>SGST %</th>";  
          echo "<th style='text-align:center;width:10%'>CGST %</th>";  
        }
        

        echo "<th style='text-align:center;width:10%'>Discount%</th>"
        . "<th style='text-align:center;width:10%'>Delete</th>"
        . "</tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
   $product_id = $row_pre['product_id'];
echo "<form method='post' action='sales_e.php?id=".$_GET['id']."&p=1'><tr style='border-bottom:1px solid grey;'>"
//echo "<form method='post' action='sales_e.php'><tr style='border-bottom:1px solid grey;'>"
    . "<td style='text-align:left;'>".get_product_name($product_id)."</td>"
    . "<td style='text-align:left;'>".$row_pre['hsn']."</td>"
        . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
        . "<td style='text-align:center;'>".$row_pre['quantity']."</td>"
        . "<td style='text-align:center;'>".$row_pre['rate']*$row_pre['quantity']."</td>";
        if($rowsale['gst_type'] == 'IGST')
        {
          echo "<td style='text-align:center;'>".$row_pre['igst']."</td>";    
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
           echo "<td style='text-align:center;'>".$row_pre['utgst']."</td>";   
        }
        else{
         echo "<td style='text-align:center;'>".$row_pre['sgst']."</td>"; 
         echo "<td style='text-align:center;'>".$row_pre['cgst']."</td>"; 
        }
        
        echo "<td style='text-align:center;'>".$row_pre['discount_percent']."</td>"        
        ."<td><input type='hidden' name='dlt_id' value=".$row_pre['id'].">"
        ."<td><input type='hidden' name='product_id' value=".$row_pre['product_id'].">"
        . "<input type='submit' name='dlt_trans' value='Delete' />"
        . "</td>"
        . "</tr></form>";
}

?>
</table> 
                            </div>
                        </div>
						<!-- BEGIN FORM-->
                        <form role="form" method="post" action="sales_e.php?id=<?php echo $_GET['id'];?>&p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Customer Name</label>
                                  <input type="text" name="userid" id="userid" class="form-control" placeholder="Customer Name" readonly="true" value="<?php echo $rowsale['invoice_to']; ?>" required>
                                    <input type="hidden" name="id" id="id" class="form-control"  value="<?php echo $_REQUEST['id']; ?>">
                                </div>
                              </div>
                              <!--/span-->
                              <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "";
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
                    document.getElementById("invoice_check").innerHTML = xmlhttp.responseText;
                  }
              }
              xmlhttp.open("GET","invoice_check.php?q="+str,true);
              xmlhttp.send();
          }
      }
         </script>
                              <!--/span-->
                                						  
                              <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Invoice No (<span id="invoice_check"></span>)</label>
                                  <input type="text" name="invoice" class="form-control"  value="<?php echo $rowsale['invoice_no']; ?>"  id="inv_no" onkeyup="checkInvoice(this.value)"  required>
                                    <!--<span class="help-block" id="invoice_check"><b>Last Invoice:</b> <b> test022<b> </span>-->
                                <!--<span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo">test022</span>-->
                                </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Invoice Date</label>
                                  <input type="text"  class="form-control" id="p_date"  name="p_date"  value="<?php echo $rowsale['s_date']; ?>"  >
                                  </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Due Date</label>
                                  <input type="text"  class="form-control" id="e_date" name="e_date" value="<?php echo $rowsale['due_date']; ?>"> 
                                 <input type="hidden" name="invoice_type" value="<?php echo $rowsale['invoice_type']; ?>" >
                                <?php
                                     $qry_amt="select sum(quantity*rate) as amt from dis_invoice_trans where dis_invoice_id='".$_GET['id']."'";
                                    $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error($db));
                                    $row_amt=mysql_fetch_array($rs_amt);
                                    $total_amt=$row_amt['amt'];
                                ?>
                                 
                                </div>
                              </div>
                              <!--/span--> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label>Price</label>
                                  <input type="text" name="amt" id="amt" class="form-control" readonly="true" placeholder="Price" value="<?php echo $total_amt; ?>" required>
                                </div>
                              </div>
<?php    $qry_dis_amt="select sum(quantity*rate*discount_percent/100) as dis_amt from dis_invoice_trans where dis_invoice_id='".$_GET['id']."'";
                    $rs_dis_amt=mysql_query($qry_dis_amt,$db) or die(mysql_error($db));
                    $row_amt=mysql_fetch_array($rs_dis_amt);
                    $total_dis_amt=$row_amt['dis_amt']; 
?>    
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Discount Amount</label>
                                  <input type="text" name="inv_dis" id="inv_dis" class="form-control" value="<?php echo $total_dis_amt; ?>" readonly="true" placeholder="Discount Amount" required>
                                </div>
                              </div>
                            <!-----------------> <?php
                                if($gst_type == 'IGST')
                                {
                                   $qry_tax_amt="select sum(igst_amt) as tax_amt from dis_invoice_trans where dis_invoice_id='".$_GET['id']."' ";  
                                }
                                elseif($gst_type == 'UTGST'){
                                   $qry_tax_amt="select sum(utgst_amt) as tax_amt from dis_invoice_trans where dis_invoice_id='".$_GET['id']."' ";  
                                }
                                else{
                                   $qry_tax_amt="select sum(cgst_amt)+sum(sgst_amt) as tax_amt from dis_invoice_trans where dis_invoice_id='".$_GET['id']."' ";  
                                }
                                   
                                    $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error($db));
                                    $row_tax_amt=mysql_fetch_array($rs_tax_amt);
                                    $total_tax_amt=$row_tax_amt['tax_amt'];
                                   ?> 
                            
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Tax </label>
                                  
                                <input type="text" name="samt" id="samt" class="form-control" value="<?php echo $total_tax_amt; ?>" readonly="true" placeholder="GST" required>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Price</label>
                    <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $total_amt+$total_tax_amt-$total_dis_amt; ?>" placeholder="Total Price" required>
			     
                              </div>
                            </div>
                             
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Amount in Words:</label> 
                                <input type="text" name="container" id="container" class="form-control" readonly="true" required value="<?php echo $rowsale['inwords']; ?>" placeholder="Amount in Words">
                              </div>
                            </div>
                            <!----------------->
                              <!--/span-->
                           
                            
                            </div>
                            <div class="form-actions right" style="text-align:right;">
                                <button type="submit" name="submit" onmouseover="sum();" class="btn blue no-border-radius"> Save Changes</button>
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
 							
<!-- Modal Ends -->
<!-- End : Your page Content -->

 <?php include_once("footer.php"); ?>
<script>
$('#p_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#p_date').datepick();
$('#e_date').datepick();
</script> 
<script>
    $(document).ready(function() { 
    $("#product").select2({ maximumSelectionSize: 1 });
    
    });
    function get_hsn(obj)
{   var ad = $(obj).select2('data');
//    alert(JSON.stringify(ad.id));
   var pat = ad.id;
//   var pat2 = '#'+$(obj).data('id'); 
    $.post('get_hsn.php', {id:pat}, function(result){            
            $("#hsn_number1").val(result); 
            
        });
}
</script>
 <script>
//$(function() {
//$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});  
//$('#e_date').datepick();  
//});
test_skill();
</script> 
<?php
} //end of check login if condition
?>