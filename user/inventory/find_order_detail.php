<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    	 	 

$distributor='';
$Category='';
$Product_Name=''; 
      $qry_sub_cat1="select *  from track_order where company='".$_SESSION['company']."' and order_id ='".$_POST['order_id']."'";
      $rs_sub_cat1 = mysql_query($qry_sub_cat1) or die (mysql_error($db));    
        while($row_sub_cat1 = mysql_fetch_assoc($rs_sub_cat1))
        {
          $distributor =$row_sub_cat1['distributor']; 
          $order_id =$row_sub_cat1['order_id'];
          $Category =$row_sub_cat1['category'];
          $Product_Name =$row_sub_cat1['product'];
          $quantity =$row_sub_cat1['quantity'];
          $model_no =$row_sub_cat1['model_no'];
          $order_date =$row_sub_cat1['date'];
          $remarks =$row_sub_cat1['remark'];
          $status =$row_sub_cat1['status'];
          $rate = $row_sub_cat1['price'];
          $warehouse_edit = $row_sub_cat1['warehouse'];
          //$sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
        }


      // -==== Find Qty in stock ----
      $fnl_lock = 0;
      $qryStck="select SUM(lock_stock) as lock_stck, SUM(product_dr) as pr_dr  from stock_trans where company='".$_SESSION['company']."' and order_id ='".$order_id."'";
      $qryStck1 = mysql_query($qryStck) or die (mysql_error($db));    
      while($qrySRow = mysql_fetch_assoc($qryStck1)){
          $fnl_lock = $qrySRow['lock_stck'];
          $pr_dr = $qrySRow['pr_dr'];
      }
      // -- === Find Qty in Stock #END ---
      //$quantity = round(($quantity-$fnl_lock-$pr_dr),3); // 
      //$quantity = round(($quantity-$fnl_lock),3);
      $quantity = round(($quantity-$pr_dr),3); //
//echo $distributor;
    // --====== Distributers  -====
     $dist='';
     $qrydist1="select * from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));
      
        while($rowdist = mysql_fetch_assoc($rsdist1))
      {
            if($distributor == $rowdist['enterprise_name']) {
              $dist.='<option selected="" value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';  
            } 
      }

      $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."';";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        if($distributor == $rowdist2['name']) {
        $dist.='<option selected="" value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';
        }
      }

      $qrydist="select * from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
        $dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
      }
     $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."';";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $dist.='<option value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';
      }

      // --====== Distributers #END -====


      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
            if($Category == $rowcat['name']) {
              $cat.='<option selected="" value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';  
            }else{
                $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>'; 
            }            
       
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
           $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>'; 
        
      }
	
    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ //include_once("head.php");  /* ---------- */
/* ------------- */ //include_once("header.php");  /* ---------- */
/* ------------- */ //include_once("sidebar.php");  /* ---------- */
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
				document.getElementById("service").innerHTML = xmlhttp.responseText;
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
                document.getElementById('amt').value = result.toFixed(2);
            }
        }
</script>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Selected Order Details
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="update_track_order.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                        
                     <div class="form-group ">
                            <label class="col-md-12">Select Distributor / Customer</label>
                            <div class="col-md-12">
                              <select name="distributor" id="Distributor" class="form-control no-border-radius">
                                <option value="">Select Distributor / Customer</option>  <?php echo $dist; ?>
                              </select>
                            </div>
                          </div>   
                        
                        
                        
                          <div class="form-group ">
                            <label class="col-md-12">Select Product Category</label>
                            <div class="col-md-12">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)">
                                <option value="<?php echo $Category; ?>"><?php echo $Category; ?></option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          
                          <div class="form-group">
                            <label class="col-md-12">Product Name/Grade</label>
                            <div class="col-md-12">
                              <select name="product" id="product" class="form-control">
                                 <option value="<?php echo $Product_Name; ?>"><?php echo $Product_Name; ?></option>
                              </select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-12">Product Quantity(Units)</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" value="<?php echo  $quantity; ?>" placeholder="Product Quantity(Units)" autocomplete="off">
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-12">Price</label>
                            <div class="col-md-12">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" required=""  placeholder="Product Unit Price(<?php echo $currency; ?>)" autocomplete="off" value="<?=$rate;?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-12">Model Number</label>
                            <div class="col-md-12">
                              <input class="form-control no-border-radius" type="text" step="0.01" name="model_no" id="model_no"  placeholder="Product Model No." autocomplete="off" value="<?=$model_no;?>">
                            </div>
                        </div>



                        <div class="form-group">
                          <label class="col-md-12">Warehouse Name <b class="text-danger">*</b></label>
                          <div class="col-md-12">
                            <select name="warehouse" class="form-control" required>
                              <option value="">-- Select Warehouse Name --</option>
      <?php
      $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
        $rsware = mysql_query($qryware) or die(mysql_error($db));
        while ($rowware = mysql_fetch_assoc($rsware)) { ?>
          <option  <?php if($warehouse_edit == $rowware['id']){ echo "selected";} ?> value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
      <?php  }
      ?>
                            </select>
                          </div>
                        </div>
						 
						  <div class="form-group">
                            <label class="col-md-12">Date of Order</label>
                            <div class="col-md-12">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" value="<?php echo date('d-m-Y',strtotime($order_date)); ?>" placeholder="Select Date of Order" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-12">Remark (If Any)</label>
                            <div class="col-md-12">  
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark (If Any)" type="text"><?php echo $remarks; ?></textarea>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-12">Status</label>
                            <div class="col-md-12">  
                                <select name="status" class="form-control input-circle">
                                    <?php if($status == 'new') { echo "<option selected='selected' value='New'>New</option>";} else{ } ?>
                                    <?php if($status == 'Confirmed') { echo "<option selected='selected' value='Confirmed'>Confirmed</option>";} else{ echo "<option  value='Confirmed'>Confirmed</option>"; } ?>
                                    <?php if($status == 'Shipped') { echo "<option selected value='Shipped'>Shipped</option>";} else{ echo "<option  value='Shipped'>Shipped</option>"; } ?>
                                    <?php if($status == 'Invoiced') { echo "<option selected value='Invoiced'>Invoiced</option>";} else{ echo "<option  value='Invoiced'>Invoiced</option>"; } ?> 
                                    <?php if($status == 'Delivered') { echo "<option selected value='Delivered'>Delivered</option>";} else{ echo "<option  value='Delivered'>Delivered</option>"; } ?> 
                                    <?php if($status == 'Received') { echo "<option selected value='Received'>Received</option>";} else{ echo "<option  value='Received'>Received</option>"; } ?> 
                                <?php if($status == 'Approved') { echo "<option selected value='Approved'>Approved</option>";} else{ echo "<option  value='Approved'>Approved</option>"; } ?> 
                                    
                                </select>
                            </div>
                          </div>
                        
                        
                      </div>
                      </form>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php //include_once("footer.php"); ?>
 
    <?php
} //end of check login if condition
?>