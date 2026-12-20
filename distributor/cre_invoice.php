<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

//  echo $_SESSION['user_id'];
        $qry_tax_amt="select sum(quantity_cr)-sum(quantity_dr) as avl_qt ,product_id from distributor_inventory where dis_id='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."' group by product_id "; 
        $rsinv_trns1 = mysql_query($qry_tax_amt) or die (mysql_error($db)); 
        while($row_d = mysql_fetch_assoc($rsinv_trns1))
        { 
            if($row_d['avl_qt']>0){
                $prod_id[]=$row_d['product_id'];
            }
        } 
        if(empty($prod_id))
        {
            
        }
        else{
            
        }
if (isset($_POST['invoicepage']))
         {
    $p_date = date('Y-m-d',strtotime($_POST['p_date']));
    
    if(isset($_POST['e_date']))
    {
    $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }
    else
    {
    $e_date = date('Y-m-d');
    }  
    $mode = $_POST['check_list1'];
    $mode_count = $mode;
    $pay_mode='';
    foreach($mode as $mode_name)
    {
       $pay_mode.=$mode_name.",";
    }
   
//    $p_date = $_POST['p_date'];
//    $e_date =$_POST['e_date'];
$nid=trim($_POST['invoice']);
       $query1="INSERT INTO `dis_invoice` (`dis_id`,`inv_orderno`, `invoice_no`, `invoice_type`,`gst_type`, `invoice_to`, `inv_note`, "
              . "`s_date`, `due_date`, `order_by`, `inwords`, `mode`, `e_note`, "
              . "`e_cc`,`remarks`, `company_id`) "
              . "VALUES ('".$_SESSION['user_id']."','".$_POST['inv_orderno']."', '".$_POST['invoice']."', '".$_POST['inv_type']."', '".$_POST['gst_type']."', '".$_POST['userid']."', '".mysql_real_escape_string($_POST['inv_note'])."',"
              . " '".$p_date."', '".$e_date."', '".$_POST['inv_orderby']."', '".$_POST['dddd']."', '".$pay_mode."'," 
              . "'".mysql_real_escape_string($_POST['e_note'])."', '".$_POST['e_cc']."','".$_POST['remark']."', '".$_SESSION['company_id']."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
     $qry_maxid="select max(id) as maxid from dis_invoice";
    $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
    $row_maxid=mysql_fetch_array($rs_maxid);
   $maxid=$row_maxid['maxid'];
    if($maxid>0)
    {
        $rowNo = 1;
//        $grandTax = 0;
        $grandDiscount = 0;
//        $_POST[] = $_POST['$_POST[0]'] ;//--------------------
        while(isset($_POST["inv_particulars"."$rowNo"]))
        {
          $rowNo++;
        }
       $rno = $rowNo -1; //--- Updating row No
        for($ik=1;$ik<=$rno;$ik++)
        {
            if($_POST['gst_type']=='IGST')
            {
                $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        . " `igst`, `igst_amt`,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$_POST['inv_tax'.$ik]."', '".$_POST['inv_nettax'.$ik]."', "
                        . "'".$_POST['gst_type']."', '".$_POST['inv_type']."', "
                        . "'".$_POST['inv_particulars'.$ik]."', '".$_POST['inv_description'.$ik]."', "
                        . "'".$_POST['hsn_number'.$ik]."', "
                  . "'".$_POST['inv_quantity'.$ik]."', '".$_POST['inv_rate'.$ik]."', '".$_POST['inv_discount'.$ik]."');"; 

                $rst = mysql_query($e_query, $db) or die (mysql_error($db)); 
            }
            elseif($_POST['gst_type']=='UTGST')
            {
               $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        . " `utgst`, `utgst_amt`,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$_POST['inv_tax'.$ik]."', '".$_POST['inv_nettax'.$ik]."', "
                        . "'".$_POST['gst_type']."', '".$_POST['inv_type']."', "
                        . "'".$_POST['inv_particulars'.$ik]."', '".$_POST['inv_description'.$ik]."', "
                        . "'".$_POST['hsn_number'.$ik]."', "
                  . "'".$_POST['inv_quantity'.$ik]."', '".$_POST['inv_rate'.$ik]."', '".$_POST['inv_discount'.$ik]."');"; 

                $rst = mysql_query($e_query, $db) or die (mysql_error($db));  
        }
        else{
            $ta= $_POST['inv_tax'.$ik];
            $ta_amt= $_POST['inv_nettax'.$ik];
            $sg_t = $cg_t = $ta/2;
            $sg_amt = $cg_amt = $ta_amt/2;
            $e_query = "INSERT INTO `dis_invoice_trans` (`dis_invoice_id`,"
                        . " `cgst`, `cgst_amt`,`sgst`, `sgst_amt`,"
                        . " `gst_type`, `inv_type`,"
                        . " `product_id`, `description`,"
                  . " `hsn`, `quantity`, `rate`, `discount_percent`) "
                  . "VALUES ('".$maxid."', "
                        . "'".$cg_t."', '".$cg_amt."', "
                        . "'".$sg_t."', '".$sg_amt."', "
                        . "'".$_POST['gst_type']."', '".$_POST['inv_type']."', "
                        . "'".$_POST['inv_particulars'.$ik]."', '".$_POST['inv_description'.$ik]."', "
                        . "'".$_POST['hsn_number'.$ik]."', "
                  . "'".$_POST['inv_quantity'.$ik]."', '".$_POST['inv_rate'.$ik]."', '".$_POST['inv_discount'.$ik]."');"; 

                $rst = mysql_query($e_query, $db) or die (mysql_error($db)); 
        }
            
         
           if($_POST['inv_type'] == 'Product')
           {
               $pro_category='';
                $pro_product = $_POST['inv_particulars'.$ik];
//               $qryinv="select * from products where product='".$pro_product."'  and company='".$_SESSION['company']."' limit 1";
//                $rsinv = mysql_query($qryinv) or die (mysql_error($db));
//                while($rowinv = mysql_fetch_assoc($rsinv))
//                {
////                    echo "<br>test<br>";
//                 $pro_category = $rowinv['category'];   
//                }
//                $e_query1 = "INSERT INTO `dis_products_trans` (`dis_id`, `product`,`category`, `quantity`,"
//                   . " `balance`, `price`, `asset`, `company`,`remark`, `date`) "
//                   . "VALUES ('".$_SESSION['user_id']."', '".$pro_product."','".$pro_category."', '', '".$_POST['inv_quantity'.$ik]."', "
//                   . "'".$_POST['inv_rate'.$ik]."', '".$_POST['inv_quantity'.$ik]*$_POST['inv_rate'.$ik]."', '".$_SESSION['company']."','".$_POST['remark']."','".date('Y-m-d')."');"; 
//                $rst1 = mysql_query($e_query1, $db) or die (mysql_error($db));
//           
                $query2="insert into distributor_inventory (invoice_id,product_id,quantity_dr,rate,date,remarks,dis_id,company_id)"
                        . " values ('".$maxid."','".$pro_product."','".$_POST['inv_quantity'.$ik]."','".$_POST['inv_rate'.$ik]."','".mysql_real_escape_string($p_date)."','','".$_SESSION['user_id']."','".$_SESSION['company_id']."')";
                $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

            }
        }
    }
   
        
             print'<script>alert ("Invoice Generated successfully");window.location="sales.php?p=1";</script>';
         
//         else{
//  print'<script>alert ("This Invoice No already exists");history.back();</script>';  
//}
         }
  

 $ser='';
          $qry_pro="select * from products where company='".$_SESSION['company']."'";
      $rs_pro = mysql_query($qry_pro) or die (mysql_error($db));
      while($row_pro = mysql_fetch_assoc($rs_pro))
      {
          $ser.='<option value="'.$row_pro['sno'].'">'.$row_pro['product'].'</option>';
  }
          
    
     $qrytra="select * from customer where company='".$_SESSION['company']."' and adder='".$_SESSION['user_id']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
    $id='';
    $cus.='<option value="CASH">CASH</option>';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
    
        $qry_company="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rs_company = mysql_query($qry_company) or die (mysql_error($db));
      $row_company = mysql_fetch_array($rs_company);
  
   
  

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
 <script src="mainjava.js"></script>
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
//           var taxClaculator = camount * ctax/100;  //-- Net Tax  
//           var discountClaculator = camount*cdiscount/100;  //-- Net discount
//           var totalAmount = (camount + taxClaculator) - discountClaculator;
         
           $(inv_total).val(totalAmount.toFixed(2));
           $(inv_nettax).val(taxClaculator.toFixed(2));
        
      }
        
    //-------------- CLOSING FUNCTION FOR TAX AMOUNT CALCULATING  -------------------
      


      //-------------- CLOSING FUNCTION FOR NUMBER INTO WORDS -------------------

      /*-------------------------------------------------------------------------------
      ---------------------------- another way of table creation-----------------------*/
function get_hsn(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
//    alert(pat2+''+pat);
    $.post('get_hsn.php', {id:pat}, function(result){            
            $(pat2).val(result);
//            alert(result); 
//             window.location=document.URL;
            
        });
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
cols +='<td > <Select  class="order_list no-border-radius" onchange="get_hsn(this)" data-id="hsn_number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '" style="width:150px; height:30px" required > <option>Select Product </option> <?php echo $ser; ?></select></td>';
  cols +='<td><b><textarea class="order_list no-border-radius"  id="inv_description'+ sNo +'" type="text" name="inv_description'+sNo+'" placeholder="Write Description" style="width:150px; height:30px"/></textarea></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="hsn_number'+ sNo +'" type="text"  name="hsn_number' + sNo + '"  style="width:60px;" placeholder="" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_tax'+ sNo +'" type="text"   onkeyup="amountManager(this.value,'+ sNo +','+rtax+'),overAllGrand(),test_skill()" name="inv_tax' + sNo + '" step=".001" style="width:60px;" placeholder="Tax % " /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_quantity'+ sNo +'" type="text"   onkeyup="amountManager(this.value,'+ sNo +','+rquan+'),overAllGrand(),test_skill()" name="inv_quantity' + sNo + '" style="width:70px;" placeholder="Quantity" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_rate'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rrate+'),overAllGrand(),test_skill()"  onkeyup="amountManager();"  min="0" step=".001"  name="inv_rate' + sNo + '" style="width:60px;" placeholder="Rate"/></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_discount'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rdis +'),overAllGrand(),test_skill()"  min="0" max="100" step=".001" name="inv_discount' + sNo + '" style="width:45px;" placeholder="Discount %"/></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_nettax'+ sNo +'" type="number"  value="0" min="0" step=".001" name="inv_nettax' + sNo + '" style="width:90px;" readonly/></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_total'+ sNo +'" type="number"   value="0" min="0"style="position:relative;width:90px;" step=".001"  name="inv_total' + sNo + '" readonly  /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols);                    //--- adding new product row
    if (counter == 12) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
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
    


});         //--------- DOC.READY ENDS HERE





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
  </script>  
    <!--- BEGIN script for checking invoice no -->
    <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
        existVal = document.getElementById("lastInvNo").innerHTML;
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "<b>Last Invoice: Last Invoice "+existVal+"</b>";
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
      function change_gst_status()
{
    var gst_type=document.getElementById("gst_type").value;  
     document.getElementById("gst_type22").innerHTML = gst_type+' %'; 
     document.getElementById("gst_type221").innerHTML = 'Net '+gst_type; 
//    var status_data = document.getElementById("gst_type").value;
//    alert('test'+gst_type);
}
function change_inv_type()
{
    var gst_type1=document.getElementById("inv_type").value;  
    if(gst_type1 == 'Product')
    {
        document.getElementById("hsn_ty66").innerHTML ='HSN'; 
    }
    else{
        document.getElementById("hsn_ty66").innerHTML = 'SAC'; 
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
      <li class="active">Invoices</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Invoices</h1>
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
                      <div class="portlet-body form">
                      <form class="horizontal-form" method="post" action="cre_invoice.php">
                        <div class="form-body">
                          <h3 class="form-section">Please Fill - Invoice Details</h3>
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice To :</label>
                                <select name="userid" id="userid" class="form-control no-border-radius" placeholder="Customer Name" required="">
                                  <option value="">Select Customer Name</option>
                                  <?php echo $cus ?>
                                </select>
                              </div>
                            </div> 
                            <?php
                              /** last invoice no */
//                              echo $invoice="select invoice_no from invoice WHERE company='".$_SESSION['company']."' and invoice_to<>'CASH' order by sno DESC limit 1";
                            //echo 'company_id='.$_SESSION['company_id'];
                            //echo 'dis_id='.$_SESSION['user_id'];
//                           echo   $invoice="select MAX(invoice_no) As invoice_no from dis_invoice WHERE company_id='".$_SESSION['company_id']."' and dis_id='".$_SESSION['user_id']."' ";
                           $invoice="select  invoice_no from dis_invoice WHERE company_id='".$_SESSION['company_id']."' and dis_id='".$_SESSION['user_id']."' ORDER BY `dis_invoice`.`id` DESC limit 0,1";
                             //$invoice="select invoice_no from dis_invoice WHERE company_id='".$_SESSION['company_id']."' and dis_id='".$_SESSION['dis_id']."' and invoice_to<>'CASH'order by id DESC limit 1";
                              $invoice1=  mysql_query($invoice);   
                              while($invoice2 = mysql_fetch_array($invoice1)) {
                                $inv = $invoice2['invoice_no'];
                              }
                            ?>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice No. </label>
                                <input name="invoice" id="inv_no" class="form-control no-border-radius" placeholder="Invoice Number" type="text" onkeyup="checkInvoice(this.value)" required>
                                <span class="help-block" id="invoice_check"><b>Last Invoice:</b> <?php echo '<b> '.$inv.'<b>'; ?> </span>
                                <span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo"><?php echo $inv; ?></span>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order By</label>
                                <input name="inv_orderby" class="form-control no-border-radius" placeholder="Name" type="text">
                              </div>
                            </div>  
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order No</label>
                                <input name="inv_orderno" class="form-control no-border-radius" placeholder="Order No" type="text">
                              </div>
                            </div>
                            </div>
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice Date</label>
                                <input class="form-control no-border-radius" id="p_date" name="p_date" autocomplete="off" required type="text">
                              </div>
                            </div> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <input type="hidden" name="before_dis_gst" value="<?php echo $before_dis_gst;?>" />
                                <label class="control-label">Due Date</label>
                                <input class="form-control no-border-radius" id="e_date" name="e_date" autocomplete="off" type="text">
                              </div>
                            </div>
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice Type:</label>
                                <select  name="inv_type" id="inv_type" onchange="change_inv_type();" required class="form-control no-border-radius">
                                    <option value="">Select invoice type</option>
                                    <option value="Product" selected="">Product</option> 
                                  </select>
                              </div>
                            </div> 
                              <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">GST Type:</label>
                                <select  name="gst_type" id="gst_type" onchange="change_gst_status();" required class="form-control no-border-radius">
                                    <option value="">Select GST Type</option>
                                    <option value="(CGST + SGST)">(CGST + SGST)</option>
                                    <option value="IGST">IGST</option>
                                    <option value="UTGST">UTGST</option>
                                  </select>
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
                          
                            <div class="col-md-6">
                              <div class="form-group">
                                <label class="control-label">Payment Mode<span style="color:red">*</span></label>
                                <div class="form-group form-inline">
                                     <input type='checkbox' name='check_list1[]' value="Cash">Cash &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="NEFT" >NEFT &nbsp;&nbsp;
                  <input type='checkbox' name='check_list1[]' value="Cheque" >Cheque &nbsp;&nbsp;
                  <input type='checkbox' name='check_list1[]' value="Draft" >Draft &nbsp;&nbsp;
                 
                  <input type='checkbox' name='check_list1[]' value="Online" >Online
                                </div>
                              </div>
                            </div>
                          </div>
                          <h3 class="form-section">Product And Services<span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>
                          <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
<!--                                          <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th>
                                          <th>GSTIN %</th>
                                          <th>Quantity</th>
                                          <th>Rate</th>
                                          <th>Discount %</th>
                                          <th>Net Tax</th>
                                          <th>Total</th>-->
                                        <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th> 
                                          <th id='hsn_ty66'>HSN</th>
                                          <th id='gst_type22'>GST %</th>
                                          <th>Quantity</th>
                                          <th>Rate</th>
                                          <th>Dis. %</th>
                                          <th id='gst_type221'>Net GST</th>
                                          <th>Total</th>
                      <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                        <td>
                                          <select class="order_list no-border-radius" onchange="get_hsn(this)" data-id="hsn_number1"  name="inv_particulars1" required  style="width:150px; height:30px"> <option value="">Select Product </option> <?php echo $ser; ?></select>
                                        </td>
                                        <td>
                                          <textarea class="order_list no-border-radius" type="text" id="inv_particulars1" name="inv_description1" required placeholder="Write Description" style="width:150px; height:30px"/></textarea>
                                        </td>
                                        <td>
                                         <input class="order_list no-border-radius" type="text" name="hsn_number1" id="hsn_number1" style="width:60px;" required placeholder=""/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'tax'),overAllGrand(),test_skill()"  id="inv_tax1" name="inv_tax1" style="width:60px;" required placeholder="Tax %"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'quantity'),overAllGrand(),test_skill()"  id="inv_quantity1"  min="1" name="inv_quantity1" style="width:70px;" required placeholder="Quantity"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" onkeyup="amountManager(this.value, 1,'rate'),overAllGrand(),test_skill()"  id="inv_rate1"  min="0" step=".001"  name="inv_rate1" style="width:60px;" required placeholder="Rate"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'discount'),overAllGrand(),test_skill()"  id="inv_discount1"  min="0" max="100" name="inv_discount1" style="width:80px;"  placeholder="Discount %"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_nettax1" value="0" min="1" name="inv_nettax1" style="width:90px;" readonly />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_total1"  value="0" min="1" name="inv_total1" style="width:90px;" readonly  />
                                        </td>
                    <td>&nbsp;</td>
                                        </tr>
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
                                    Invoice Note
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea class="form-control" name="inv_note" rows="10" style="color:grey;">
<?php print_r($row_company['inv_note']); ?>     
                                  </textarea>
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
<script>
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();
</script>
<script type="text/javascript">
  //-------------- CHANGE AMOUNT MONEY NUMBER INTO WORDS FUNCTION  -----------------------------------------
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
    <?php
} //end of check login if condition
?>

