<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

  $In_id = $_GET['id'];
       $qry6="select * from distributor_inventory where sno='".$_GET['id']."' and  dis_id ='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."';";
      $rscat6 = mysql_query($qry6) or die (mysql_error($db));
      $cat2=$product2 =$quantity2= $price2=$remark2=$date2=$asset2=$balance2='';
    while($rowcat6 = mysql_fetch_assoc($rscat6))
      { 
        $product_id = $rowcat6['product_id'];
        $quantity_cr = $rowcat6['quantity_cr'];
        $rate = $rowcat6['rate'];
        $remarks = $rowcat6['remarks']; 
        $date2 =  $rowcat6['date']; 
      }  
	 if (isset($_POST['submit']))
         {
//            echo $In_id;
              $p_date22 = date('Y-m-d',strtotime($_POST['p_date'])); 
              $aac='';
            $aac .= "quantity_cr = '".$_POST['unit']."', rate ='".$_POST['rate']."',date='$p_date22', remarks='".$_POST['remark']."' "
                    . " WHERE  `sno` ='".$In_id."'";
            $query2="update distributor_inventory SET $aac";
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
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name</label>
                            <div class="col-md-4">
                                 <label class="form-control"><?php echo get_product_name($product_id); ?></label>                              
                            </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Product Quantity(Units)</label>
                                <div class="col-md-4">
                                    <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" onkeyup="add()" value="<?php echo $quantity_cr; ?>" placeholder="Product Quantity(Units)" autocomplete="off">
                                </div>
                            </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit" value="<?php echo $rate; ?>" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.01" name="amt" readonly="" id="amt" placeholder="Asset Value" value="<?php echo $quantity_cr*$rate; ?>" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Date</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" placeholder="Select Date" value="<?php echo date('d-m-Y',strtotime($date2)); ?>" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark" type="text"><?php echo $remarks; ?></textarea>
                             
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