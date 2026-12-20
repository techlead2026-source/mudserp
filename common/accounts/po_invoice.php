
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
           var taxClaculator = camount * ctax/100;  //-- Net Tax  
           var discountClaculator = camount*cdiscount/100;  //-- Net discount
           var totalAmount = (camount + taxClaculator) - discountClaculator;
         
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
         $.get('https://app.goodpickborg.com/user/accounts/invoice_list_data.php', {types:'Service'}, function(result){
//            return result;
            $(sel).html(result);
//            $(sel).append(result);
        });
    }
    else{
        document.getElementById("hsn_ty66").innerHTML ='HSN'; 
        $.get('https://app.goodpickborg.com/user/accounts/invoice_list_data.php', {types:'Product'}, function(result){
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
  cols +='<td > <Select  class="a_dataaa order_list no-border-radius" onchange="get_hsn(this)" data-id="hsn_number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '" style="width:150px; height:30px" required > <option>Select Product/service </option></select></td>';
  cols +='<td><b><textarea class="order_list no-border-radius"  id="inv_description'+ sNo +'" type="text" name="inv_description'+sNo+'" placeholder="Write Description" style="width:150px; height:30px"/></textarea></b></td>';
  cols +='<td style=" display:none;"><b><input class="order_list no-border-radius" id="hsn_number'+ sNo +'" type="text"  name="hsn_number' + sNo + '"  style="width:60px; display:none;" placeholder="" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_quantity'+ sNo +'" type="text"   onkeyup="amountManager(this.value,'+ sNo +','+rquan+'),overAllGrand(),test_skill()" name="inv_quantity' + sNo + '" style="width:70px;" placeholder="Quantity" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_rate'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rrate+'),overAllGrand(),test_skill()"  onkeyup="amountManager();"  min="0" step=".001"  name="inv_rate' + sNo + '" style="width:60px;" placeholder="Rate"/></b></td>';
  cols +='<td style=" display:none;"><b><input   class="order_list no-border-radius" id="inv_discount'+ sNo +'" type="number" onkeyup="amountManager(this.value,'+ sNo +','+rdis +'),overAllGrand(),test_skill()"  min="0" max="100" step=".001" name="inv_discount' + sNo + '" style="width:45px;" placeholder="Discount %"/></b></td>';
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
              xmlhttp.open("GET","pro_invoice_check.php?q="+str,true);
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
            
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
     <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li class="active">Generate PO Out</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Generate PO Out</li><?php
}
                
                ?>      
              
              
              
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Generate PO Out</h1>
        </section>
        
      
        <div class="container-fluid">
               <?php 
           $cr_dat =date('Y-m');
            $qrytransv1="select * from po_invoice where date(cre_date) like '%".$cr_dat."%' and invoice_cat='sales' and  company='".$_SESSION['company']."'";
            $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
              $rowre1 = mysql_num_rows($rstransv1);
           if(($ac_type =='free') && ($rowre1 >=$inv_lim)){
               echo $lic_msg;		  
           }else{
            ?>
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Generate PO Out
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <form class="horizontal-form" method="post" action="po_invoice.php">
                        <div class="form-body">
                          <h3 class="form-section">Please Fill - PO Out Details</h3>
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Purchase Order To :</label>
                                <select name="userid" id="userid" class="form-control no-border-radius" placeholder="Customer Name" required="">
                                  <option value="">Select Vendor From List</option>
                                  <?php echo $cus ?>
                                </select>
                              </div>
                            </div>
                              <div class="form-group col-md-1">
                                   <label class="control-label">&nbsp;</label>
                                   <div class="input-group " data-toggle="modal" data-target="#myModal" title="ADD New Customer">
                                            <span class="input-group-addon form-control ">
                                              <i class="fa fa-plus" ></i>
                                            </span>
                                      </div>
                                </div>
                            <?php
                              /** last invoice no */
                              $invoice="select invoice_no from po_invoice WHERE company='".$_SESSION['company']."' and invoice_cat='sales' and invoice_to<>'CASH' order by sno DESC limit 1";
                              $invoice1=  mysql_query($invoice);  
                              while($invoice2 = mysql_fetch_array($invoice1)) {
                                $inv = $invoice2['invoice_no'];
                              }
                            ?>
                            <div class="col-md-3">
                              <div class="form-group">
                                  <label class="control-label"><!--/*Invoice No.*/--><span id="invoice_check"> <?php echo '<b>Last Purchase Order: '.$inv.'</b>'; ?></span> </label>
                                <input name="invoice" id="inv_no" class="form-control no-border-radius" placeholder="Purchase Order" type="text" onkeyup="checkInvoice(this.value)" required>
                                
                                <span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo"><?php echo $inv; ?></span>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order Request By</label>
                                <input name="inv_orderby" class="form-control no-border-radius" placeholder="Order Request By" type="text">
                              </div>
                            </div>  
                            <div class="col-md-2">
                              <div class="form-group">
                                <label class="control-label">Order Approved By</label>
                                <input name="inv_orderno" class="form-control no-border-radius" placeholder="Order Approved By" type="text">
                              </div>
                            </div>
                          </div>
                          <div class="row">
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order Date</label>
                                <input class="form-control no-border-radius" id="p_date" name="p_date" autocomplete="off" required type="text">
                              <input   name="e_date"  value="<?php echo date('d-m-Y'); ?>" type="hidden">
                              </div>
                            </div> 
                            
                              <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">PO Type:</label>
                                <select  name="inv_type" id="inv_type" onchange="change_inv_type();" required class="form-control no-border-radius">
                                    <option value="">Select PO type</option>
                                    <option value="Product" selected>Product</option>
                                    <option value="Service">Service</option>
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
                          </div> 
                          <div class="row">
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Remark</label>
                                <input name="remark" id="remark" class="form-control no-border-radius" placeholder="" type="text">
                              </div>
                            </div>
                              <div class="col-md-5" style="display:none;">
                              <div class="form-group">
                                  <label class="control-label">Payment Mode <span style="color:red">*</span></label>
                                <div class="form-group form-inline">
                                    <input type='checkbox' name='check_list1[]' value="CASH" >CASH &nbsp;&nbsp;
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
                                          <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th> 
                                          <th style="display:none;" id='hsn_ty66'>HSN</th>
                                          
                                          <th>Quantity</th>
                                          <th>Rate</th>
                                          <th style="display:none;">Dis. %</th>
                                          <th id='gst_type22'>GST %</th>
                                          <th id='gst_type221'>Net GST</th>
                                          <th>Total</th>
                      <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                        <td>
                                            <select class="a_dataaa order_list no-border-radius" required onchange="get_hsn(this)" data-id="hsn_number1"  name="inv_particulars1" style="width:150px; height:30px"> <option value="">Select Product/Service </option> </select>
                                        </td>
                                        <td>
                                          <textarea class="order_list no-border-radius" type="text" id="inv_description1" name="inv_description1" required placeholder="Write Description" style="width:150px; height:30px"/></textarea>
                                        </td>
                                        <td style=" display:none;">
                                            <input style="display:none;" class="order_list no-border-radius" type="text" name="hsn_number1" id="hsn_number1" style="width:60px;"  placeholder=""/>
                                        </td>
                                       
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'quantity'),overAllGrand(),test_skill()"  id="inv_quantity1"  min="1" name="inv_quantity1" style="width:70px;" required placeholder="Quantity"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" onkeyup="amountManager(this.value, 1,'rate'),overAllGrand(),test_skill()"  id="inv_rate1"  min="0" step=".001"  name="inv_rate1" style="width:60px;" required placeholder="Rate"/>
                                        </td>
                                        <td style=" display:none;">
                                          <input style="display:none;" class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'discount'),overAllGrand(),test_skill()"  id="inv_discount1"  min="0" max="100" name="inv_discount1" style="width:45px;"  placeholder="Discount %"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'tax'),overAllGrand(),test_skill()"  id="inv_tax1" name="inv_tax1" style="width:60px;" required placeholder="Tax %"/>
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
                                    Order Note
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea class="form-control" name="inv_note" rows="10" style="color:grey;">
<?php print_r($row_company['order_note']); ?>     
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
Hello !

With referenace to our communication, Please find the Attached Purchase Order for your kind consideration.

Kindly process the same asap.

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
                              <button type="submit" name="invoicepage" class="btn btn-primary blue no-border-radius">Generate Order</button>
                              <button type="reset" class="btn btn-default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </div>
                      </form>
                      </div>
                    </div>
                  </div>
                </div>
           <?php } ?>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 