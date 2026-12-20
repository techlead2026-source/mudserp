<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

  $In_id = $_GET['id'];
       $qry6="select * from dis_products_trans where sno='".$_GET['id']."' and  dis_id ='".$_SESSION['user_id']."' and company='".$_SESSION['company']."';";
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
         $remark2 = $rowcat6['remark'];
         $asset2 = $rowcat6['asset'];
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
        
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
	 
	 if (isset($_POST['submit']))
         {
//            echo $In_id;
              $p_date22 = date('Y-m-d',strtotime($_POST['p_date'])); 
              $aac='';
              if($balance2>0)
              {
                $aac .="balance = '".$_POST['unit']."',"; 
                $aac .="quantity = '',";
              }
              else{
                 $aac .="balance = '',";
                 $aac .="quantity = '".$_POST['unit']."',";
              }
            $aac .= "product = '".$_POST['product']."', `asset` =  '".$_POST['amt']."',"
                    . "price = '".$_POST['rate']."', category ='".$_POST['category']."',date='$p_date22', remark='".$_POST['remark']."' "
                    . " WHERE  `sno` ='".$In_id."'";
            $query2="update dis_products_trans SET $aac";
//            
//            $p_date = date('Y-m-d',strtotime($_POST['p_date'])); 
            
//            $query2="insert into dis_products_trans (product_id,dis_id, product,quantity,balance,price,asset,category,date, remark,company) values ('".$pro_id."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['unit'])."','','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
            $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
            visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
            print'<script>alert ("Product Inventory added successfully");window.location="inventory_list.php?p=1";</script>';  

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
                      <form method="post" action="inventory_edit.php?id=<?php echo $_GET['id'] ?>" class="form-horizontal">
                        <div class="form-body">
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
                            <label class="col-md-3 control-label">Product Name</label>
                            <div class="col-md-4">
                              <select name="product" id="product" class="form-control" required>
                                  <option value="<?php echo $product2; ?>"><?php echo $product2; ?></option>
                                  <option value="">-- Select Product/Service --</option></select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" onkeyup="add()" value="<?php echo $quantity2; ?>" placeholder="Product Quantity(Units)" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit" value="<?php echo $price2; ?>" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.01" name="amt" readonly="" id="amt" placeholder="Asset Value" value="<?php echo $asset2; ?>" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Date</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" placeholder="Select Date" value="<?php echo $date2; ?>" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark" type="text"><?php echo $remark2; ?></textarea>
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Update Stock</button>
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
 <script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>
    <?php
} //end of check login if condition
?>