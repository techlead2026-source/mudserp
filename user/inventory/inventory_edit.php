<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
$In_id = $_GET['id'];     
$qry6="select * from products_trans where sno='".$_GET['id']."'  and company='".$_SESSION['company']."';";
      $rscat6 = mysql_query($qry6) or die (mysql_error($db));
      $cat2=$product2 =$quantity2= $price2=$remark2=$date2=$asset2=$balance2='';
    while($rowcat6 = mysql_fetch_assoc($rscat6))
      {
         $cat2 = $rowcat6['category'];
         $product2 = $rowcat6['product'];
         $quantity3 = $rowcat6['quantity'];
         $price2 = $rowcat6['price'];
           $balance2 = $rowcat6['balance'];
         if($quantity3 >0) {
             $quantity2 =$quantity3;
         }
         else{
             $quantity2 =$balance2;
         }
//         $balance2 = $rowcat6['balance'];
         $remark2 = $rowcat6['remarks_o'];
         $asset2 = $rowcat6['asset'];
         $warehouse_edit = $rowcat6['warehouse'];
         $vendor_edit = $rowcat6['vendor'];
         $vehcle_no_edit = $rowcat6['vehcle_no'];
       $date2 =  $rowcat6['date'];
//         $date2 = date('d-m-Y',strtotime($rowcat6['date']));
      }
      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        if($cat2 == $rowcat['name']) { 
            $cat.='<option selected value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';  
        } else{
           $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>'; 
        }
//        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
   
   if (isset($_POST['submit'])){


     $p_date = date('Y-m-d',strtotime($_POST['p_date']));
     $qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
      $rsinv = mysql_query($qryinv) or die (mysql_error($db));
      while($rowinv = mysql_fetch_assoc($rsinv))
      {
        $quantity = $rowinv['quantity'] + $_POST['unit'];
        $asset = $_POST['rate'] * $quantity;
        $query="update products set quantity='".$quantity."',price='".$_POST['rate']."', asset='".$asset."' where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
        $rstran = mysql_query($query, $db) or die (mysql_error($db));     
        
        if($rowinv['quantity']<0)
        {
          $balance = $_POST['unit'] + $rowinv['quantity'];
        }
        else {
          $balance = $_POST['unit'];
        }
        if($balance<0)
        {
            $balance = 0;
        }
         $p_date22 = date('Y-m-d',strtotime($_POST['p_date'])); 
              $aac='';
//              if($balance>0)
//              {
//                $aac .="balance = '".$_POST['unit']."',"; 
//                $aac .="quantity = '',";
//              }
//              else{
//                 $aac .="balance = '',";
//                 
//              }
              $aac .="quantity = '".$_POST['unit']."',";
            $aac .= "
            `product` = '".$_POST['product']."', 
            `asset` =  '".$_POST['amt']."', 
            `warehouse`='".$_POST['warehouse']."',
            `price` = '".$_POST['rate']."', 
            `category` ='".$_POST['category']."',
            `vendor` ='".$_POST['vendor']."',
            `vehcle_no` ='".$_POST['vehcle_no']."',
            `date` =' ".$p_date22."', 
            `remarks_o`='".$_POST['remark']."'  
            WHERE  `sno` ='".$In_id."'";
           $query2="update products_trans SET $aac";
//            
//            $p_date = date('Y-m-d',strtotime($_POST['p_date'])); 
            
//            $query2="insert into dis_products_trans (product_id,dis_id, product,quantity,balance,price,asset,category,date, remark,company) values ('".$pro_id."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['unit'])."','','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
            $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
            
            $query_2 = "update stock_trans SET product_cr='".$_POST['unit']."',price='".$_POST['rate']."', warehouse='".$_POST['warehouse']."', vendor='".$_POST['vendor']."', vehcle_no='".$_POST['vehcle_no']."' where products_trans_sno='".$In_id."'";
            $rstrans_2 = mysql_query($query_2, $db) or die (mysql_error($db));
            
//                $query2="insert into products_trans (product_id,product,quantity,balance,price,asset,category,date, remark,company) values ('".mysql_real_escape_string($rowinv['sno'])."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($_POST['unit'])."','".$balance."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
//      $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
      } 

      visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
      print'<script>alert ("Product Inventory Updated Successfully");window.location="manage_opening_stock.php?p=1";</script>';  

}

    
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
            <li class="active">Edit Stock</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Stock</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Edit Stock
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="inventory_edit.php?id=<?php echo $_GET['id']; ?>&p=1" class="form-horizontal">
                        <div class="form-body">


                  <div class="form-group ">
                    <label class="col-md-3 control-label">Select Vendor/Supplier</label>
                    <div class="col-md-4">
                      <select name="vendor" class="form-control no-border-radius" required>
                        <option value="">Select Vendor/Supplier</option>
                        <option <?php if($vendor_edit == "Opening Balance"){ echo "selected";} ?> value="Opening Balance">Opening Balance</option>
<?php
$qryware = "select sno, name from vendor where company_id='" . $_SESSION['company_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) { ?>
    <option <?php if($vendor_edit == $rowware['sno']){ echo "selected";} ?> value="<?=$rowware['sno'];?>"><?=$rowware['name'];?></option>
<?php  }
?>
                      </select>
                    </div>
                  </div>


                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category</label>
                            <div class="col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Product Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name/Grade</label>
                            <div class="col-md-4">
                              <select name="product" id="product" class="form-control" required>
                                  <option value="<?php echo $product2; ?>"><?php echo $product2; ?></option>
                                  <option value="">-- Select Product/Service --</option></select>
                            </div>
                          </div>
              <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" value="<?php echo $quantity2; ?>" onkeyup="add()" placeholder="Product Quantity(Units)" autocomplete="off">
                            </div>
                          </div>
              <div class="form-group">
                            <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="rate" id="rate" value="<?php echo $price2; ?>" onkeyup="add()" placeholder="Rate per Unit(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                          </div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Warehouse Name</label>
                    <div class="col-md-4">
                      <select name="warehouse" class="form-control" required>
                        <option value="">-- Select Warehouse Name --</option>
<?php
$qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  $wareh = '';
  while ($rowware = mysql_fetch_assoc($rsware)) { ?>
    <option <?php if($warehouse_edit == $rowware['id']){ echo "selected";} ?> value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
<?php  }
?>
                      </select>
                    </div>
                  </div>



              <div class="form-group">
                            <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" readonly="" type="number" step="0.001" name="amt" id="amt" value="<?php echo $asset2; ?>" placeholder="Asset Value(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                          </div>
              <div class="form-group">
                            <label class="col-md-3 control-label">Date</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" placeholder="Select Date" value="<?php echo $date2; ?>" autocomplete="off">
                            </div>
                          </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Vehicle No(Optional)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="text" name="vehcle_no" placeholder="Enter Vehicle No" value="<?=$vehcle_no_edit;?>" autocomplete="off">
                    </div>
                  </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              
                                <textarea class="form-control input-circle" onkeyup="add()" name="remark" placeholder="Remark" type="text"><?php echo $remark2; ?></textarea>
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Edit Stock</button>
                <button type="reset"  class="btn default">Reset</button>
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
 <?php include_once("footer.php"); ?>
 
    <?php
} //end of check login if condition
?>