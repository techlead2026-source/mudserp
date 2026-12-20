<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  // Inventory Settings--
  $vehicle_entry_sett=0;
  $qryinvSett="select vehicle_entry from inventory_setting where company_id='".$_SESSION['company_id']."'";
  $rsinvSett = mysql_query($qryinvSett) or die (mysql_error($db));
  while($rowinvSett = mysql_fetch_assoc($rsinvSett)){
    $vehicle_entry_sett = $rowinvSett['vehicle_entry'];
  }
  // Inventory Settings #END
    

      $qrycat="select name from pr_category where company='".$_SESSION['company']."' order by name ASC";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }

      $qrycat="select order_id from track_order where company='".$_SESSION['company']."' AND status = 'Approved'";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $order_id_sel='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $order_id_sel.='<option value="'.$rowcat['order_id'].'">'.$rowcat['order_id'].'</option>';
      }

      
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'' order by sub_category ASC";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
	 
	 if (isset($_POST['submit'])){

    $p_date = date('Y-m-d',strtotime($_POST['p_date']));
    // Check Vehicle Details
    $vehcle_no = $_POST['vehcle_no'];
    $vehcle_no = str_replace(' ','',$vehcle_no); 
    $vehcle_no = preg_replace('/\s+/','',$vehcle_no);
    $vehcle_no = strtoupper($vehcle_no);

    if($vehicle_entry_sett == '2'){
      $qryVhcl = "select sno from stock_trans where remarks = 'Out Stock' AND date='".$p_date."' and vehcle_no='".$vehcle_no."' and company='" . $_SESSION['company'] . "'";
      $rsVhcl = mysql_query($qryVhcl) or die(mysql_error($db));
      $rsVhclCount = mysql_num_rows($rsVhcl);
      if($rsVhclCount > 0){
        print '<script>alert ("Vehicle No Already Exist!!");window.location="out-stock.php";</script>';
        die();
      }
    }
    // Check Vehicle Details


		 
$qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] - $_POST['unit'];
				$asset = $_POST['rate'] * $quantity;
				$query="update products set quantity='".$quantity."',asset='".$asset."' where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
//				$rstran = mysql_query($query, $db) or die (mysql_error($db));		  
				
				 
      //====================RemoveCode ========================            
      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($_POST['product'])."' and category='".mysql_real_escape_string($_POST['category'])."' and balance>0 and company='".$_SESSION['company']."'";
      $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
      $unit = $_POST['unit'];
    $num_rows = mysql_num_rows($rsinv_trns);
      if($num_rows>0)
      {
      while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
        if($unit>$rowinv_trns['balance'])
        {
        $unit = $unit-$rowinv_trns['balance'];
        $query="update products_trans set balance=0 where sno='".$rowinv_trns['sno']."'";
//        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        }
        elseif($unit<=$rowinv_trns['balance'])
        {
        $balance = $rowinv_trns['balance'] - $unit;
        $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        $unit = 0;
        }
      } 
      }
      else{
        $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($_POST['product'])."' and category='".mysql_real_escape_string($_POST['category'])."' and company='".$_SESSION['company']."'";
        $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
        while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
            $unit = "-".$unit;
            $unit = $rowinv_trns['balance']+$unit;
            
        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
      }
      }
     //          ===========================Remove  Code========================                     

                                
//                                  $qry_maxid="select max(sno) as salid from products_trans";
//            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
//            $row_maxid=mysql_fetch_array($rs_maxid);
//            $products_trans_sno=$row_maxid['salid'];  
      $sid =$_SESSION['company_id'];
      $query_3="INSERT INTO `stock_trans` (`sno`,`customer_id`,`remarks`, `remarks_o`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`, `warehouse`, `vehcle_no`, `date`, `order_id`)"
            . " VALUES (NULL,'".$_REQUEST['customer_id']."','Out Stock','".$_POST['remark']."','".$_POST['rate']."','".$_POST['category']."', '".$rowinv['sno']."', '".$rowinv['product']."', '', '".$_POST['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP, '".$_POST['warehouse']."', '".$vehcle_no."', '".$p_date."', '".$_POST['order_id']."');";
    $rstrans3 = mysql_query($query_3, $db) or die (mysql_error($db));
    
//    $query3="INSERT INTO `stock_trans` (`sno`,`products_trans_sno`,`remarks`,`remarks_o`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
//            . " VALUES (NULL,'$products_trans_sno','Add Out Stock', '".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['category'])."','".$rowinv['sno']."', '".$rowinv['product']."',  '', '".$_POST['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
//    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
                               
			} 
			visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Out Stock', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("Product Out Stock successfully");window.location="manage_out_stock.php?p=1";</script>';  

}
 

/*========= Customer Name ==========*/
$cust='';
$cust.='<option value="CASH">CASH</option>';
$cust.='<option value="">---Distributers---</option>';
$qrydist="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
$rsdist = mysql_query($qrydist) or die (mysql_error($db));
  while($rowdist = mysql_fetch_assoc($rsdist))
{
  $cust.='<option value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';
}
$cust.='<option value="">---Customers---</option>';
$qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
$rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
  while($rowdist2 = mysql_fetch_assoc($rsdist2))
{
  $cust.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
}
            

/*========= Customer Name #END ==========*/
    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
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
//				document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}

function add() {
           var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
            if (!isNaN(result)) {
                document.getElementById('amt').value = result.toFixed(3);
            }
        }
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Out Stock</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Out Stock</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Out Stock
                      </div>
                    </div>
                    <div class="portlet-body form">


<div class="row">
  <div class="col-md-8">



                      <!-- BEGIN FORM-->
                      <form method="post" action="out-stock.php?p=1" class="form-horizontal">
                        <div class="form-body">
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Distributer/Customer</label>
                            <div class="col-md-6">
                              <select name="customer_id" onchange="order_id_select(this.value)" class="form-control no-border-radius" placeholder="Customer Name">
                                  <option value="">Select Distributer/Customer</option>
                                  <?php echo $cust; ?>
                                </select>
                            </div>
                          </div>

                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Order ID</label>
                            <div class="col-md-6">
                              <select name="order_id" onchange="order_id_result(this.value)" class="form-control no-border-radius" placeholder="Customer Name" id="order_usr_details">
                                  <option value="">Select Order ID</option>
                                </select>
                            </div>
                          </div>

                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Product Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name/Grade <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="product" id="product" class="form-control" required><option value="">-- Select Product/Service --</option></select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" onkeyup="add()" placeholder="Product Quantity(Units)" autocomplete="off" onchange="check_order_qty(this.value)">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Warehouse Name <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="warehouse" class="form-control" required>
                                <option value="">-- Select Warehouse Name --</option>
        <?php
        $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "' order by w_location ASC";
          $rsware = mysql_query($qryware) or die(mysql_error($db));
          while ($rowware = mysql_fetch_assoc($rsware)) { ?>
            <option value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
        <?php  }
        ?>
                              </select>
                            </div>
                          </div>

						              <div class="form-group">
                            <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-6">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="amt" readonly="" id="amt" placeholder="Asset Value(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                          </div>
						              <div class="form-group">
                            <label class="col-md-3 control-label">Date</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" placeholder="Select Date" autocomplete="off">
                            </div>
                          </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Vehicle No(Optional)</label>
                    <div class="col-md-6">
                      <input class="form-control no-border-radius" type="text" name="vehcle_no" placeholder="Enter Vehicle No" autocomplete="off">
                    </div>
                  </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-6">
                              
                                <textarea class="form-control input-circle" onkeyup="add()" name="remark" placeholder="Remark" type="text"></textarea>
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Out Stock</button>
							  <button type="reset"  class="btn default">Reset</button>
                            </div>
                      </div>
                      </form>
  </div>
  <div class="col-md-4">
    <div id="order_details"></div>
  </div>
</div>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>

 <script type="text/javascript">

  function order_id_select(user_id){

    var user_id = user_id;
    $.ajax({
      url: "find_user_orders.php",
      type: "POST",
      data: "user_id="+user_id,
      success: function (response) {
        $("#order_usr_details").html(response);
      }
    });

  }


  function order_id_result(order_id){

    var order_id = order_id;
    $.ajax({
      url: "find_order_detail.php",
      type: "POST",
      data: "order_id="+order_id,
      success: function (response) {
        $("#order_details").html(response);
      }
    });

  }


  function check_order_qty(qty){
    //value trying to out
    var qty = qty;
    //value that is receiving from product ie name
    var product = $("#product").val();
    //value that is receiving from category ie category-name
    var category = $("#category").val();
    var ord_type = "out";


    $.ajax({
      url: "find_order_qty.php",
      type: "POST",
      data: "qty="+qty+"&category="+category+"&product="+product+"&ord_type="+ord_type,
      dataType: "html",
      success: function (response) {
        var remainQty = parseInt(response);
    
        var currQty = remainQty-qty;
        if(currQty < 0){
          alert("You have exceed the Stock IN Quantity. You have Availbale Quantity:- "+currQty+" !!!");
        }

      }
    });
  }



 </script>
 
    <?php
} //end of check login if condition
?>