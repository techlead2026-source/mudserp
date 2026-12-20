<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

$distributor='';
$Category='';
$Product_Name=''; 
       $qry_sub_cat1="select *  from track_order where company='".$_SESSION['company']."' and sno ='".$_GET['id']."'";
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
//          $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
        }

     $qrydist="select * from distributors where enterprise_name='".$distributor."' and company_id='".$_SESSION['company_id']."';";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db)); 
        while($rowdist = mysql_fetch_assoc($rsdist))
        {
            $distributors_id = $rowdist['id'];
        }
        if($distributors_id !='')
        {
           $qrydist1="select * from user where sno='".$distributors_id."' and company_id='".$_SESSION['company_id']."';";
            $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db)); 
              while($rowdis1t = mysql_fetch_assoc($rsdist1))
              {
                  $dis_email_id = $rowdis1t['email'];
                  $company_name = $rowdis1t['company'];
              }  
            $qry_info="select * from inventory_setting where company_id='".$_SESSION['company_id']."' limit 1";
            $rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
            $row_info = mysql_fetch_assoc($rs_info);
            $company_mail = $row_info['emailer_name'];
        }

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
//      ----------------
      $qrydist111="select * from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist11 = mysql_query($qrydist111) or die (mysql_error($db));
      $dist='';
        while($rowdist = mysql_fetch_assoc($rsdist11))
      {
            if($distributor == $rowdist['enterprise_name']) {
              $dist.='<option selected="" value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';  
            }else{
//            $dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>'; }
      }}
//      ----------------
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
           $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>'; 
        
      }
	 
	 if (isset($_POST['submit']))
         {
		 $p_date = date('Y-m-d',strtotime($_POST['p_date']));
//echo $qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
//			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
//			while($rowinv = mysql_fetch_assoc($rsinv))
//			{
//				$quantity = $rowinv['quantity'] + $_POST['unit'];
//				$asset = $_POST['rate'] * $quantity;
//				$query="update products set quantity='".$quantity."',price='".$_POST['rate']."', asset='".$asset."' where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
//				$rstran = mysql_query($query, $db) or die (mysql_error($db));		  
//				
//				if($rowinv['quantity']<0)
//				{
//					$balance = $_POST['unit'] + $rowinv['quantity'];
//				}
//				else {
//					$balance = $_POST['unit'];
//				}
//				if($balance<0)
//				{
//						$balance = 0;
//				}
                    $n_cat=$_POST['category'];
                    $n_product=$_POST['product'];
                    $n_quantity=$_POST['unit'];
                    $n_model_no=$_POST['model_no'];
                    $n_remark=$_POST['remark'];
                    $n_date = date('Y-m-d',strtotime($_POST['p_date'])); 
                    $n_status=$_POST['status'];
                    $av_qr = "category='$n_cat',product='$n_product',quantity='$n_quantity',model_no = '$n_model_no',remark ='$n_remark',date = '$n_date',status='$n_status'";
                                
				    $query2="update track_order  SET $av_qr where sno='".$_GET['id']."'";
                                $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
//			} 
                        if($status !=$n_status)
                        {
                            $subject = "Order update Notification for Order $order_id ";
                            $message='Dear Sir,<br><br>

   
    My order- '.$order_id.' has been '.$n_status.', Thanks for your great cooperation.
<br><br><b>
   Thanks
   Regards <br>';$message.=$distributor."</b><br><br>";$comp_mails='';
                            $message = str_replace("#mail_data", $message, $a_temp_message1); 
                            $message = str_replace("#Company_name", $distributor, $message);
                            send_mail($message,$subject,$company_mail,$dis_email_id,$distributor);
                        }
			visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("Update Order Status successfully");window.location="trackorder.php?p=1";</script>';  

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
            <li class="active">Update Track Order</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Track Order</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Update Track Order
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="update_track_order.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                        
                     <div class="form-group ">
                            <label class="col-md-3 control-label"> Distributor Name</label>
                            <div class="col-md-4">
                              <select name="Distributor" id="Distributor" class="form-control no-border-radius">
                                <?php echo $dist; ?>
                              </select>
                            </div>
                          </div>   
                        
                        
                        
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category</label>
                            <div class="col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)">
                                <option value="<?php echo $Category; ?>"><?php echo $Category; ?></option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name</label>
                            <div class="col-md-4">
                              <select name="product" id="product" class="form-control">
                                 <option value="<?php echo $Product_Name; ?>"><?php echo $Product_Name; ?></option>
                              </select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" value="<?php echo  $quantity; ?>" placeholder="Product Quantity(Units)" autocomplete="off">
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Model Number(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" step="0.01" name="model_no"   value="<?php echo  $model_no; ?>" placeholder="Product Model No.(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                          </div>
						 
						  <div class="form-group">
                            <label class="col-md-3 control-label">Date of Order</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" value="<?php echo date('d-m-Y',strtotime($order_date)); ?>" placeholder="Select Date of Order" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark (If Any)</label>
                            <div class="col-md-4">  
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark (If Any)" type="text"><?php echo $remarks; ?></textarea>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Status</label>
                            <div class="col-md-4">  
                                <select name="status" class="form-control input-circle">
                                    <?php if($status == 'new') { echo "<option selected='selected' value='New'>New</option>";} else{ echo "<option  value='New'>New</option>"; } ?>
                                    <?php if($status == 'Delivered') { echo "<option selected value='Delivered'>Delivered</option>";} else{ echo "<option  value='Delivered'>Delivered</option>"; } ?> 
                                    
                                </select>
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Update status</button>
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