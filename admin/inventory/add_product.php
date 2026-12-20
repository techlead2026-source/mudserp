<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Product Invetory/Add Product Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select  distinct(sub_category) from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
	 
	 if (isset($_POST['submit']))
         {
$queryck1="select * from pr_category where name= '".mysql_real_escape_string($_POST['n_cat'])."' and company='".$_SESSION['company']."'";
$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
$num1=  mysql_num_rows($rstrans1);

if ($num1==0)
{		
$queryck="select * from products where product= '".mysql_real_escape_string($_POST['product'])."' and (category='".$_POST['n_cat']."' or category='".$_POST['category']."') and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['product']!='' && $_POST['product']!=' ')
{
    if($_POST['sub_category']=="")
    {
        $sub_category=$_POST['n_sub_cat'];
    }
 else {
        $sub_category=$_POST['sub_category'];
    }
if (($_POST['n_cat']=='' || $_POST['n_cat']==' ') && ($_POST['category']=='' || $_POST['category']==' '))
         {
	 print '<script>alert("Please Select one category or add new category");history.back();</script>';
	 }
	elseif(($_POST['n_cat']!='' && $_POST['n_cat']!=' ') && ($_POST['category']!='' && $_POST['category']!=' '))
	{
	print '<script>alert("Please Select one category or add new category, not both");history.back();</script>';
	}

	elseif($_POST['category']!='' || $_POST['category']==' ')	 
	{
            if(mysql_real_escape_string($_POST['product'])) {
 $query1="insert into products (hsn,uom,product,msq,moq,sub_category,category, remark,company, company_id) values ('".$_POST['hsn']."','".$_POST['uom']."','".mysql_real_escape_string($_POST['product'])."','".$_POST['msq']."','".$_POST['moq']."','".$sub_category."','".$_POST['category']."','".$_POST['remark']."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//echo "<br>";
$last_id = mysql_insert_id();
//echo "<br>";
$query2="insert into products_trans (product_id,product,category,remark,company,company_id,date) values ('".$last_id."','".mysql_real_escape_string($_POST['product'])."','".$_POST['category']."','".$_POST['remark']."','".$_SESSION['company']."','".$_SESSION['company_id']."','".date('Y-m-d')."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
            }
            visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Product Invetory/Prouct Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
print'<script>alert ("Product ('.$_POST['product'].') added");</script>'; 
print'<script>window.location = "product_list.php?p=1"</script>'; 

	}
	elseif($_POST['n_cat']!='' || $_POST['n_cat']==' ')
	{
	$query3="insert into pr_category (name, company, company_id) values ('".mysql_real_escape_string($_POST['n_cat'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$query1="insert into products (hsn,uom,product,msq,moq,sub_category,category, remark,company, company_id) values ('".$_POST['hsn']."','".$_POST['uom']."','".$_POST['product']."','".$_POST['msq']."','".$_POST['moq']."','".$sub_category."','".$_POST['n_cat']."','".$_POST['remark']."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$last_id = mysql_insert_id();
//echo "<br>";
 $query2="insert into products_trans (product_id,product,category,remark,company,company_id,date) values ('".$last_id."','".$_POST['product']."','".$_POST['n_cat']."','".$_POST['remark']."','".$_SESSION['company']."','".$_SESSION['company_id']."','".date('Y-m-d')."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
print'<script>alert ("Product ('.$_POST['product'].') added");</script>';
print'<script>window.location = "product_list.php?p=1"</script>'; 
	}

}
else
{
    print'<script>
        alert ("product ('.$_POST['product'].') already added");
</script>';   
}
}
else
{
	print'<script>
        alert ("Service Category ('.$_POST['n_cat'].') already exist, please select it from drop down");
</script>';  
}

}

    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Add Product</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Product</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Add Product
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="add_product.php?p=1" class="form-horizontal">
                        <div class="form-body">
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category</label>
                            <div class="col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" required>
                                <option value="">Select Product Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                            <label class="col-md-3 control-label text-center">
                              <span title="Add New Category" id="show_cat">
                                <a class="new-cat yellow-cat" onclick="sum();"><i class="fa fa-plus"></i></a>
                              </span>
							  <span title="Hide New Category" id="hide_cat">
                                <a class="new-cat yellow-cat" onclick="add();"><i class="fa fa-minus"></i></a>
                              </span>
                            </label>
                          </div>
                          <div class="form-group" id="n_cat">
                            <label class="col-md-3 control-label">New Product Category</label>
                              <div class="col-md-4">
                              <input type="text" name="n_cat" id="input_n_cat" class="form-control" placeholder="New Category Name">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Select Product Sub-Category</label>
                              <div class="col-md-4">
                              <select name="sub_category" id="sub_category" class="form-control no-border-radius">
				<option value="">Select Product Sub-Category</option>
				<?php echo $sub_cat; ?>
                            </select>
                            </div>
                          
                            <label class="col-md-3 control-label">
                              <span title="New Sub Category" id="show_subcat">
                                <a class="new-cat yellow-cat" onclick="divide();"><i class="fa fa-plus"></i></a>
                              </span>
							  <span title="Hide Sub Category" id="hide_subcat">
                                <a class="new-cat yellow-cat" onclick="subtract();"><i class="fa fa-minus"></i></a>
                              </span>
                            </label>
                          </div>
                          <div class="form-group" id="n_sub_cat">
                            <label class="col-md-3 control-label">New Product Sub-Category</label>
                              <div class="col-md-4">
                              <input type="text" name="n_sub_cat" id="input_n_sub_cat" class="form-control" placeholder="New Sub-Category Name">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name/Grade</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" autocomplete="off" name="product" placeholder="Product Name/Grade" id="check_product" type="text" required>
                              <span style="display: none;"></span> 
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">HSN Number</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" name="hsn" placeholder="HSN Number" type="text">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Unit of Measurement(UOM)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" name="uom" placeholder="UOM Number" type="text">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Minimum Shortage Quantity (MSQ)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" name="msq" placeholder="Minimum Shortage Quantity" type="number">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Minimum Order Quantity (MOQ)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" name="moq" placeholder="Minimum Order Quantity" type="number">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              <div class="input-icon">
                                <i class="fa fa-comments"></i>
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark" type="text"></textarea>
                              </div>
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" id="sbtn" class="btn blue">Add Product</button>
							  <button type="submit" class="btn default">Reset</button>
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
 <script type="text/javascript">
     (function(){
        $('#check_product').keyup(function(){
            var inp=$(this);
            var spn=$(inp).parents('div.form-group').find('span');
            $(spn).show();
            if($(this).val()!=='' && $(this).val().length>3){
                $.post('https://app.goodpickborg.com/admin/inventory/check_products.php?', {product_name:$(this).val()}, function(result){
//                alert(JSON.stringify(result));   
                if(result.respo=='true')
                    { 
                        $(spn).html('Product is Already Existing'); 
                         $('#sbtn').prop('disabled', true);  
                    }else{    
                        $(spn).html('Product is Available');  
                       $('#sbtn').prop('disabled', false);
                    }
                });
            }else{ 
            }
        });
    })();
    $(document).ready(function(){
		$("#n_cat").hide();
		$("#n_sub_cat").hide();
		$("#hide_cat").hide();
		$("#hide_subcat").hide();
       
    });
	
	function sum() {
		$("#n_cat").show();
		$("#hide_cat").show();
		$("#show_cat").hide();
                 $("#input_n_cat").prop('required',true);
                $("#category").prop('required',false);
	}
	function add() {
		$("#n_cat").hide();
		document.getElementById("input_n_cat").value = "";
                $("#category").prop('required',true);
                $("#input_n_cat").prop('required',false);
                $("#hide_cat").hide();
		$("#show_cat").show();
	}
        function divide() {
		$("#n_sub_cat").show();
		$("#hide_subcat").show();
		$("#show_subcat").hide();
                $("#input_n_sub_cat").prop('required',true);
	}
	function subtract() {
		$("#n_sub_cat").hide();
		document.getElementById("input_n_sub_cat").value = "";
		$("#hide_subcat").hide();
		$("#show_subcat").show();
                $("#input_n_sub_cat").prop('required',false);
	}
</script>
    <?php
} //end of check login if condition
?>