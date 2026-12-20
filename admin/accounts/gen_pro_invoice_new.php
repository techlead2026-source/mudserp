<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

  
  
$sourceSalesId = filter_var(isset($_REQUEST['nid']) ? $_REQUEST['nid'] : null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
if (!$sourceSalesId) {
    exit('Invalid proforma sales ID.');
}
$piCompany = mysql_real_escape_string($_SESSION['company'], $db);
$qrysale = "SELECT * FROM proforma_invoice WHERE sales_id = $sourceSalesId AND company = '$piCompany' LIMIT 2";
$rssale = mysql_query($qrysale, $db) or die(mysql_error($db));
if (mysql_num_rows($rssale) != 1) {
    exit('Expected one proforma invoice for the selected sale.');
}
$rowsale = mysql_fetch_assoc($rssale);
$qrysale1 = "SELECT * FROM proforma_sales WHERE sno = $sourceSalesId AND company = '$piCompany' LIMIT 1";
$rssale1 = mysql_query($qrysale1, $db) or die(mysql_error($db));
$rowsale1 = mysql_fetch_assoc($rssale1);
if (!$rowsale1) {
    exit('Proforma sale could not be found.');
}

        $qry_company="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rs_company = mysql_query($qry_company) or die (mysql_error($db));
      $row_company = mysql_fetch_array($rs_company);
  
  
  
	$user_list = "<option value=''>Select Order by</option>";

		$query1 = "select userid,display_username,name from user where user_status = 'active' and company='".$_SESSION['company']."' order by userid asc";

		$result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));

		while($row1 = mysqli_fetch_assoc($result1)){
			if(
				$rowsale['order_by'] == $row1['userid'] || 
				($rowsale['order_by'] == '' && $_SESSION['user_id'] == $row1['userid'])
			){
				$ss = 'selected';
			}else{
				$ss = '';
			}
			
			$user_list .= "<option $ss value='".$row1['userid']."'>".$row1['userid']." (".$row1['display_username'].")</option>";
		}
  

//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 


 ?>
 <style type="text/css">
  .order_list{
    height:32px;
    font-size:12px;
  }
 </style>
 <!--<script src="mainjava.js"></script>-->
  <script type="text/javascript">

   
  function amountManager(dataPart,rowNo,getText) // Calculating Total 
      { 
           var inv_tax = "#inv_tax"+rowNo;
           var inv_quantity = "#inv_quantity"+rowNo;
           var inv_rate = "#inv_rate"+rowNo;
           var inv_discount = "#inv_discount"+rowNo;
         var inv_total = "#inv_total"+rowNo;
         var inv_nettax = "#inv_nettax"+rowNo;
           var cqnty = 0; var ctax = 0; var crate = 0; var cdiscount = 0; 
         if(getText == "tax")
          {
           cqnty = $(inv_quantity).val();
           ctax = dataPart; // Tax
           crate = $(inv_rate).val();
           cdiscount = $(inv_discount).val();         
          }
          else if(getText == "quantity")
          {
           cqnty = dataPart;  //quantity
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();                                                                                                                                               
           cdiscount = $(inv_discount).val();
          }
          else if(getText == "discount")
          {
           cqnty = $(inv_quantity).val();
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();
           cdiscount = dataPart;  //discount
          }
          else if(getText == "rate")
          {
          cqnty =$(inv_quantity).val();
          ctax = $(inv_tax).val();
          crate = dataPart;  // rate
          cdiscount = $(inv_discount).val();
          }
         
           var camount = cqnty * crate;
           <?php if($before_dis_gst == 'Yes') {?>
           var discountClaculator = camount*cdiscount/100;  //-- Net discount
           var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
           var totalAmount = (camount -discountClaculator + taxClaculator);
           <?php } else { ?>
           var taxClaculator = camount * ctax/100;  //-- Net Tax  
           var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
           var totalAmount = (camount + taxClaculator) - discountClaculator;
           <?php }?>
                
         
           $(inv_total).val(totalAmount.toFixed(2));
           $(inv_nettax).val(taxClaculator.toFixed(2));
        
      }
        
    //-------------- CLOSING FUNCTION FOR TAX AMOUNT CALCULATING  -------------------
      


      //-------------- CLOSING FUNCTION FOR NUMBER INTO WORDS -------------------

      /*-------------------------------------------------------------------------------
      ---------------------------- another way of table creation-----------------------*/
function change_inv_type(sel='')
{
    if(sel==''){
        sel=$(".a_dataaa");
//        alert("blank");
    }
    var gst_type1=document.getElementById("inv_type").value;  
    if(gst_type1 == 'Service')
    {
        document.getElementById("hsn_ty66").innerHTML = 'SAC';
         $.get('invoice_list_data.php', {types:'Service'}, function(result){
//            return result;
            $(sel).html(result);
//            $(sel).append(result);
        });
    }
    else{
        document.getElementById("hsn_ty66").innerHTML ='HSN'; 
        $.get('invoice_list_data.php', {types:'Product'}, function(result){                
//            return result; 
            $(sel).html(result);
        });
    }
}


$(document).ready(function () {
   var counter = 0;
   $("#addrow").on("click", function () { 
    var counter = $('#addedRows tr').length - 2;
  sNo = counter+1 ;
  var newRow = $("<tr>");
    var cols = "";
  var rtax= "'tax'";  var rquan= "'quantity'";  var rrate= "'rate'";  var rdis= "'discount'";
  var tttt= "tax";
  cols +='<td ><b>' + sNo +'</b></td>';
  cols +='<td > <Select  class="a_dataaa order_list no-border-radius" onchange="get_hsn(this)" data-id="number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '" style="width:150px; height:30px" required > <option>Select Product/service </option></select></td>';
  cols +='<td><b><textarea class="order_list no-border-radius"  id="inv_description'+ sNo +'" type="text" name="inv_description'+sNo+'" placeholder="Write Description" style="width:150px; height:30px"/></textarea></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="hsn_number'+ sNo +'" type="text"  name="hsn_number' + sNo + '"  style="width:60px;" placeholder="" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_quantity'+ sNo +'" type="text"   onkeyup="amountManager(this.value,'+ sNo +','+rquan+'),overAllGrand(),test_skill()" name="inv_quantity' + sNo + '" style="width:70px;" placeholder="Quantity" /></b></td>';
   cols +='<td ><b><input class="order_list no-border-radius" id="uom_number'+ sNo +'" type="text"  name="uom_number' + sNo + '"  style="width:60px;" placeholder="" /></b></td>';

    cols +='<td ><b><input class="order_list no-border-radius" id="inv_rate'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rrate+'),overAllGrand(),test_skill()"  onkeyup="amountManager();"  min="0" step=".001"  name="inv_rate' + sNo + '" style="width:60px;" placeholder="Rate"/></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_discount'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rdis +'),overAllGrand(),test_skill()"  min="0" max="100" step=".001" name="inv_discount' + sNo + '" style="width:45px;" placeholder="Discount %"/></b></td>';
    cols +='<td ><b><input class="order_list no-border-radius" id="inv_tax'+ sNo +'" type="text"   onkeyup="amountManager(this.value,'+ sNo +','+rtax+'),overAllGrand(),test_skill()" name="inv_tax' + sNo + '" step=".001" style="width:60px;" placeholder="Tax % " /></b></td>';
    cols +='<td ><b><input class="order_list no-border-radius" id="inv_nettax'+ sNo +'" type="number"  value="0" min="0" step=".001" name="inv_nettax' + sNo + '" style="width:90px;" readonly/></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_total'+ sNo +'" type="number"   value="0" min="0"style="position:relative;width:90px;" step=".001"  name="inv_total' + sNo + '" readonly  /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols);                    //--- adding new product row
    if (counter == 12) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
    var or='#inv_particulars'+sNo;
    change_inv_type(or);
  counter++;
  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
  
  $("table.order-list").on("change", 'input[name^="inv_rate"]', function (event) {
    calculateRow($(this).closest("tr"));
    calculateGrandTotal();
  
  });

  $("#addedRows").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove();
    overAllGrand();test_skill();
    calculateGrandTotal();
  
  });

    
  
  
  
//---------- NOTICE FOR CLICK #
var jam = 0;
var sam = "etc";
  $("#rule_notice").on("click", function (event) {
     noticeboard(jam);
     jam++;
  });
  
  $("#inv_emailText").on("click", function (event) {
    noticeboard(sam);
  });
    
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();

});         //--------- DOC.READY ENDS HERE
//var dar='';
//change_inv_type(dar);
setTimeout(function(){
  var dar='';
change_inv_type(dar);
}, 1000);





function noticeboard(tamper)
{
  if(tamper == 0){
  alert("Be sure to Edit Company Invoice Rule.");
  $("#rule_notice").css('color', 'rgb(39, 24, 24)').css('background-color','rgb(0, 255, 255)');
  }
  else if(tamper == "etc"){
  $("#inv_emailText").css('color', 'maroon');
  } 
  else{ exit(); }
}



function calculateRow(row) {
var price = +row.find('input[name^="inv_rate"]').val();

}

function calculateGrandTotal() {
var grandTotal = 0;
$("table.order-list").find('input[name^="inv_rate"]').each(function () {
    grandTotal += +$(this).val();
});
$("#grandtotal").text(grandTotal.toFixed(2));
}
function change_gst_status()
{
    var gst_type=document.getElementById("gst_type").value;  
     document.getElementById("gst_type22").innerHTML = gst_type+' %'; 
     document.getElementById("gst_type221").innerHTML = 'Net '+gst_type; 
//    var status_data = document.getElementById("gst_type").value;
//    alert('test'+gst_type);
} 
  </script>  
   
    <!--- BEGIN script for checking invoice no -->
    <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
        existVal = document.getElementById("lastInvNo").innerHTML;
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "<b>Last Invoice: "+existVal+"</b>";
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
    <!--- END script for checking invoice no -->
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
      <li class="active">Generate Invoices</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Generate Invoices</h1>
        </section>
     
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Generate Invoice
                      </div>
                    </div>
					<?php 
						$row_pcustomer = [];
						$qry_customer="select sno,billing_customer,billing_customer_sno from customer where name='".$rowsale['invoice_to']."' and company='".$_SESSION['company']."'";
						$rs_customer = mysql_query($qry_customer) or die (mysql_error($db));
						$row_customer = mysql_fetch_assoc($rs_customer);
						if($row_customer){
							$qry_pcustomer="select sno,name from customer where sno='".$row_customer['billing_customer_sno']."' and company='".$_SESSION['company']."'";
							$rs_pcustomer = mysql_query($qry_pcustomer) or die (mysql_error($db));
							$row_pcustomer = mysql_fetch_assoc($rs_pcustomer);
							// if($row_pcustomer){
								// print_r($row_pcustomer);
							// }
						}
					
					?>
                      <div class="portlet-body form">
                      <form class="horizontal-form" method="post" action="insert_live_invoice.php">
                        <input type="hidden" name="source_pi_id" value="<?php echo (int)$rowsale['sno']; ?>">
                        <div class="form-body">
                          <h3 class="form-section">Please Fill - Invoice Details</h3>
                          <div class="row">
							<?php 
								if(!empty($row_pcustomer)){
							?>
                               <div class="col-md-3">
								  <div class="form-group">
									<label class="control-label">Invoice To :</label>
									<input name="userid" class="form-control no-border-radius" value="<?php echo $row_pcustomer['name'];?>" readonly="" type="text">
								  </div>
								</div> 
								
								 <div class="col-md-3">
								  <div class="form-group">
									<label class="control-label">Ticket Customer name :</label>
									<input name="child_userid" class="form-control no-border-radius" value="<?php echo $rowsale['invoice_to'];?>" readonly="" type="text">
								  </div>
								</div> 
                               <?php 
								}else{
									
									?>
									  <div class="col-md-3">
										  <div class="form-group">
											<label class="control-label">Invoice To :</label>
											<input name="userid" class="form-control no-border-radius" value="<?php echo $rowsale['invoice_to'];?>" readonly="" type="text">
										  </div>
										</div> 
									
									<?php
								}
							   
							   ?>
							   				
										<?php

$qry_invoice_company = "
    SELECT id, company_id, short_company
    FROM company_invoice_master
    WHERE company_id = '".(int)$_SESSION['company_id']."'
      AND short_company IS NOT NULL
      AND short_company != ''
    ORDER BY short_company ASC
";

$rs_invoice_company = mysqli_query($conn, $qry_invoice_company)
    or die(mysqli_error($conn));

?>

<div class="col-md-3">
    <div class="form-group">

        <label class="control-label">Sub Company:</label>

        <select
            name="sub_company"
            id="sub_company"
            required
            class="form-control no-border-radius"
        >

            <option value="">Select Sub Company</option>

            <?php
            while ($row_invoice_company = mysqli_fetch_assoc($rs_invoice_company)) {
            ?>
							<option
				value="<?php echo $row_invoice_company['id']; ?>"
				<?php
				if ((int)$rowsale['sub_company'] == (int)$row_invoice_company['id']) {
					echo 'selected';
				}
				?>
			>
				<?php echo htmlspecialchars($row_invoice_company['short_company']); ?>
			</option>
            <?php
            }
            ?>

        </select>

    </div>
</div>
                            <?php
                              $invoice="select invoice_no from invoice WHERE company='".$_SESSION['company']."'  order by sno DESC limit 1";
                              $invoice1=  mysql_query($invoice);  
                              while($invoice2 = mysql_fetch_array($invoice1)) {
                                $inv = $invoice2['invoice_no'];
                              }
                              $total_inv_cnt=1;
                            $qry_inv_cnt="select * from invoice where company='".$_SESSION['company']."'";
                            $rs_inv_cnt = mysql_query($qry_inv_cnt, $db) or die (mysql_error($db));
                            $total_inv_cnt += mysql_num_rows($rs_inv_cnt);
                            ?>
                            <div class="col-md-3">
                              <div class="form-group">
                                  <label class="control-label"><!--/*Invoice No.*/--><span id="invoice_check"> <?php echo '<b>Last Invoice: '.$inv.'</b>'; ?></span> </label>
                                  <input name="invoice" id="inv_no" class="form-control no-border-radius" placeholder="Invoice Number" type="text" onkeyup="checkInvoice(this.value)" value=" <?php echo "000".$total_inv_cnt;?>" required>
                                
                                <span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo"><?php echo $inv; ?></span>
                              </div>
                            </div>
							<!--
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order By</label>
                                <input name="inv_orderby" class="form-control no-border-radius" placeholder="joh@doe.com" type="text">
                              </div>
                            </div>  -->
							
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order By</label>
                                <!-- <input name="inv_orderby" class="form-control no-border-radius" value="<?php // echo $rowsale['order_by']?>" placeholder="joh@doe.com" type="text"> -->
								<select class="form-control select2" name="inv_orderby" required>
									<?= $user_list?>
								</select>
								
								
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                  <input type="hidden" name="before_dis_gst" value="<?php echo $before_dis_gst;?>" />
                                <label class="control-label">Order No</label>
                                <input name="inv_orderno" id="inv_orderno" class="form-control no-border-radius" placeholder="Order No" type="text">
                              </div>
                            </div>
                         
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice Date</label>
                                <input class="form-control no-border-radius" id="p_date" value="<?php echo $rowsale['s_date'];?>" name="p_date" autocomplete="off" required type="text">
                              </div>
                            </div> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Due Date</label>
                                <input class="form-control no-border-radius" id="e_date" name="e_date" value="<?php echo $rowsale['due_date'];?>" autocomplete="off" type="text">
                                <input type="hidden" name="inv_type" value="<?php echo $rowsale['invoice_type'];?>" />
                                <input type="hidden" name="gst_type" value="<?php echo $rowsale1['gst_type'];?>" />
                              </div>
                            </div>
                               
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Email ID(CC)</label>
                                <input name="e_cc" id="e_cc" class="form-control no-border-radius" placeholder="" type="email">
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Remark</label>
                                <input name="remark" id="remark" class="form-control no-border-radius" placeholder="" type="text">
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Motor Vehicle Details</label>
                                <input name="vehicle_no" id="vehicle_no" class="form-control no-border-radius" placeholder="" type="text" >
                              </div>
                            </div>
                            <div class="col-md-5">
                              <div class="form-group">
                                  <label class="control-label">Payment Mode <span style="color:red">*</span></label>
                                <div class="form-group form-inline">
                                    <input type='checkbox' name='check_list1[]' value="CASH">CASH &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="NEFT">NEFT &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Cheque">Cheque &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Draft">Draft &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Online">Online
                                </div>
                              </div>
                            </div>
                            
                          </div>
                          <h3 class="form-section">Product And Services </h3>
                          <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th> 
                                          <th>Ticket ID</th>
										  <th>Milestone Stage</th>
                                          <th id='hsn_ty66'>HSN</th>
                                          <th>Quantity</th>
                                          <th id='uom_ty66'>UOM</th>
                                          <th>Rate</th>
                                          <th>Dis. %</th>
                                          <th id='gst_type22'>GST %</th>
                                          <th id='gst_type221'>Net GST</th>
                                          <th>Total</th>
                                            <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                          <?php $trr=0;
                                            $qry_pre="select * from proforma_pre where maxid='".$rowsale1['maxid']."' and customer='".$rowsale1['customer']."'";
                                        $rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
                                        while($row_pre=mysql_fetch_array($rs_pre))
                                        {
                                            $trr++;
                                            if($rowsale1['gst_type'] == 'IGST')
                                                {
                                                 $tax_data =$row_pre['igst'];  
                                                }
                                                elseif($rowsale1['gst_type'] == 'UTGST'){
                                                    $tax_data =$row_pre['utgst']; 
                                                  // echo "<td style='text-align:center;'>".$row_pre['utgst']."</td>";   
                                                }
                                                else{
                                                        $tax_data =$row_pre['cgst']+$row_pre['sgst']; 
                                                }
                                           ?>
                                            <tr class="jqte-test">

            <td><?php echo $trr; ?></td>
            <td>
                 <input class="order_list no-border-radius" type="text" name="inv_particulars<?php echo $trr; ?>" style="width:60px;" value="<?php echo $row_pre['service']; ?>" placeholder=""/>
            </td>
            <td>
              <textarea class="order_list no-border-radius" type="text" id="inv_particulars1" name="inv_description<?php echo $trr; ?>"   placeholder="Write Description" style="width:150px; height:30px"/><?php echo $row_pre['description']; ?></textarea>
            </td>
            <td>
             <input type="text" readonly name="ticket_id<?php echo $trr; ?>" value="<?php echo $row_pre['ticket_id']; ?>">
            </td>
			
			<td>
            <input type="text" readonly name="milestone_stage<?php echo $trr; ?>" value="<?php echo $row_pre['milestone_stage'];?>">
            </td>
			
            <td>
                <input class="order_list no-border-radius" type="text" name="hsn_number<?php echo $trr; ?>" id="hsn_number<?php echo $trr; ?>" style="width:60px;"  value="<?php echo $row_pre['hsn']; ?>"  placeholder=""/>
            </td>
            <td>
              <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, <?php echo $trr; ?>, 'quantity'),overAllGrand(),test_skill()"  value="<?php echo $row_pre['unit']; ?>"   id="inv_quantity<?php echo $trr; ?>"  min="1" name="inv_quantity<?php echo $trr; ?>" style="width:70px;" required placeholder="Quantity"/>
            </td>

            <td>
              <input class="order_list no-border-radius" type="text"   id="uom_number<?php echo $trr; ?>"  name="uom_number<?php echo $trr; ?>" style="width:70px;"  value="<?php echo $row_pre['uom']; ?>"   placeholder="UOM"/>
            </td>
            <td>
              <input class="order_list no-border-radius" type="number" onkeyup="amountManager(this.value, <?php echo $trr; ?>,'rate'),overAllGrand(),test_skill()"  id="inv_rate<?php echo $trr; ?>"  min="0" step=".001"  name="inv_rate<?php echo $trr; ?>" style="width:60px;"  value="<?php echo $row_pre['rate']; ?>"  placeholder="Rate"/>
            </td>
            <td>
              <input required class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, <?php echo $trr; ?>, 'discount'),overAllGrand(),test_skill()"  id="inv_discount<?php echo $trr; ?>"  min="0" max="100" name="inv_discount<?php echo $trr; ?>"  value="<?php  echo $row_pre['dis_prsnt']; ?>" style="width:45px;"  placeholder="Discount %"/>
            </td>
            <td>
              <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, <?php echo $trr; ?>, 'tax'),overAllGrand(),test_skill()"  id="inv_tax<?php echo $trr; ?>" name="inv_tax<?php echo $trr; ?>" style="width:60px;"  value="<?php echo $tax_data; ?>"  placeholder="Tax %"/>
            </td>
            <td>
              <input class="order_list no-border-radius" type="number" step=".001"  id="inv_nettax<?php echo $trr; ?>" value="0" min="1" name="inv_nettax<?php echo $trr; ?>" style="width:90px;" readonly />
            </td>
            <td>
              <input class="order_list no-border-radius" type="number" step=".001"  id="inv_total<?php echo $trr; ?>"  value="0" min="1" name="inv_total<?php echo $trr; ?>" style="width:90px;" readonly  />
            </td>
<td>&nbsp;</td>
            </tr>  
                <script>
                amountManager(<?php echo $row_pre['dis_prsnt']; ?>,<?php echo $trr; ?>,'discount');
                </script>
                                            <?php
                                        }
                                          ?>
        
                                      </tbody>
                                      <tbody>
                                        <tr>
                                          <td  colspan="2">
                                            Total Amount in Words : 
                                          </td>
                                          <td colspan="3">
                                              
                                              <input type="text" style="width:100%;main-height:25px;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly />
                                          </td>
                                          <td  colspan="2">                                           
                                              Total in INR :
                                          </td>
                                          <td colspan="3"> 
                        <input type="text" style="main-height:25px;height:100%; font-weight:bold; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly />
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                              <!--table starts-->
                            </div>
                          </div>
                          <div class="row">
                              <div class="col-md-6">
                              <div class="portlet box yellow">
                                <div class="portlet-title">
                                  <div class="caption">
                                    <i class="fa fa-gift"></i>
                                    <!--Invoice Note-->
                                    Enter Shipping Address(If Applicable)
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea style='display: none;' name="inv_note" rows="10" style="color:grey;">
<?php print_r($row_company['inv_note']); ?>     
                                  </textarea>
                                  <textarea class="form-control" id="shipped_to" name="shipped_to" rows="10" style="color:grey;"></textarea>
                                </div>
                              </div>
                            </div>
                             
                            <div class="col-md-6">
                              <div class="portlet box yellow">
                                <div class="portlet-title">
                                  <div class="caption">
                                    <i class="fa fa-envelope-o"></i>
                                    Please Write Email Content
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea class="form-control" id="inv_emailText" name="e_note" rows="10" style="color:grey;"><?php
$message = <<<MSG
Dear Customer,

Please find the Attached Invoice against your Purchase Order.

Kindly Do payment in time to avoid late interest Charges.

We value your association.

 
Happy Business Day !!

Regards
 
$_SESSION[company]

MSG;
echo $message;                      
?>
                                  </textarea>
                                </div>
                              </div>
                            </div>
                          </div>

                        </div>
                        <div class="form-actions">
                          <div class="row">
                            <div class="col-md-12" style="text-align:right;">
                              <button type="submit" name="invoicepage" class="btn btn-primary blue no-border-radius">Generate Invoice</button>
                              <button type="reset" class="btn btn-default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </div>
                      </form>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once("footer.php"); ?>
    <?php
} //end of check login if condition
?>
<script type="text/javascript">
//    -------------------------get HSN
function get_hsn(obj)
{
   var pat = $(obj).val();
   var pat2 = '#hsn_'+$(obj).data('id');
   var pat3 = '#uom_'+$(obj).data('id');
   // alert(pat3+''+pat2);
    $.post('get_hsn.php', {id:pat}, function(result){            
            $(pat2).val(result.hsn);
            $(pat3).val(result.uom);
//            alert(result); 
//             window.location=document.URL;
            
        });
}
get_order();
function get_order()
{
    var pat2 = '';
    var bb ='';
    $.get('../../admin/accounts/customer_invoice_cnt.php', {customer_name:bb}, function(result){
        $('#inv_orderno').val(result);
    });
    $.get('../../admin/accounts/customer_shipped_to.php', {customer_id:pat2}, function(result){
        $('#shipped_to').val(result);
    });
}  
    
  //-------------- CHANGE AMOUNT MONEY NUMBER INTO WORDS FUNCTION  -----------------------------------------
  overAllGrand();test_skill();
    calculateGrandTotal();
  var sampleValue =0;
  function test_skill() {
    var junkVal=document.getElementById('grandTotalCal').value;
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
        document.getElementById('dddd').innerHTML=obStr+''+'Rupees Zero Only';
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
    document.getElementById('dddd').value=finalWord;
}
   function overAllGrand ()         //- function to calculate Grand total 
   {
    var rowfinalCounter = 0;
      var rowfinalCounter = $('#addedRows tr').length-2; //--Calculatin exact rows after being added
      var start = 1;
      var allTotal = 0;
      for(start ; start <= rowfinalCounter; start++)
    { 
       allTotal += parseFloat($("#inv_total" + start).val());//parseFloat($("#inv_total" + start).val());
    }
    $("#grandTotalCal").val(allTotal.toFixed(2));

   
   }
 
 //BEGIN fuction for making checkbox requird
 $(function(){

    var requiredCheckboxes = $(':checkbox[required]');

    requiredCheckboxes.change(function(){

        if(requiredCheckboxes.is(':checked')) {
            requiredCheckboxes.removeAttr('required');
        }

        else {
            requiredCheckboxes.attr('required', 'required');
        }
    });

});
//END fuction for making checkbox requird
  </script>
 <script>
  $(document).ready(function() {
    $('.select2').select2();
});
  </script>