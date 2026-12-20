<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


     $qrydist="select * from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
      $dist='';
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


      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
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
		 $s_date = date('Y-m-d',strtotime($_POST['p_date']));
		 $e_date = date('Y-m-d',strtotime($_POST['e_date']));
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
                                $today = date("Ymd");
                                $rand = sprintf("%04d", rand(0,9999));
                                $purchase_id = $today . $rand; 
                              $order_date = date('Y-m-d',strtotime($_POST['p_date']));
			  $query2="INSERT INTO  `contract` (`distributor` ,`category` , `service` , `c_date` ,`e_date`
                              ,`receivable_amt` ,`desciption`,`company`)
VALUES ('".$_POST['distributor']."', '".$_POST['category']."',  '".$_POST['product']."', "
. " '".$s_date."',  '".$e_date."',  '".$_POST['rate']."', '".$_POST['remark']."',  '".$_SESSION['company']."')";
//				  $query2="insert into track (product_id,product,quantity,balance,price,asset,category,date, remark,company,status,purchase_id) values ('".mysql_real_escape_string($rowinv['sno'])."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($_POST['unit'])."','".$balance."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','New','".$purchase_id."')";
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
//			} 
			visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("Add Contract successfully");window.location="list_contract.php?p=1";</script>';  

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
            <li><a href="index.php"><i class="fa fa-cubes"></i>Service Desk</a></li>
            <li class="active">Add Contract</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Contract</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Add Contract
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="add_contract.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="col-md-12">Select Customer / Distributor </label>
                                    <div class="col-md-12">
                                      <select name="distributor"  class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                        <option value="">Select Customer / Distributor</option>  <?php echo $dist; ?>
                                      </select>
                                    </div>
                                </div> 
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                            <label class="col-md-12">Select Service Category</label>
                            <div class="col-md-12">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Service Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                            <label class="col-md-12">Service Name</label>
                            <div class="col-md-12">
                              <select name="product" id="product" class="form-control" required><option value="">-- Select Service Nanme --</option></select>
                            </div>
                          </div> 
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                            <label class="col-md-12">Contact Start Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" type="text" name="p_date" required="" value="<?php echo date("d-m-Y");?>"  id="s_date" placeholder="Contact Start Date" autocomplete="off">
                            </div>
                        </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                            <label class="col-md-12">Contact End Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" type="text" name="e_date" required="" value="<?php echo date("d-m-Y");?>"  id="e_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-6">
                                  <div class="form-group">
                            <label class="col-md-12">Total Receivable Amount(<?php echo $currency; ?>)</label>
                            <div class="col-md-12">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" required=""  placeholder="Total Receivable Amount(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                        </div>   
                            </div> 
                          <div class="form-group">
                              <div class="col-md-12">
                                  <label class="col-md-12">Contract Desciption (If Any)</label>
                                    <div class="col-md-12">                              
                                        <textarea class="form-control input-circle" id="editor1"  name="remark" placeholder="Contract Desciption (If Any)" type="text"></textarea>
                                    </div>
                              </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Submit Contract</button>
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
      
   <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>    
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
    $(document).ready(function() {
        $('#editor1').summernote({
            height: 200
        });
    });
 </script>
    <?php
} //end of check login if condition
?>