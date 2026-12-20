<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Edit Product Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
		 $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option>'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
		 
	 $qrytransv="select * from products where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  if (isset($_POST['cancel']))
         {
			 echo "<script language=javascript>window.location = 'product_list.php?p=1'</script>";
		 }
	  
	 if (isset($_POST['submit']))
         {
		 
  $query="update products set category='".$_POST['category']."',uom='".$_POST['uom']."', hsn='".$_POST['hsn']."', moq='".$_POST['moq']."',msq='".$_POST['msq']."',sub_category='".$_POST['sub_category']."', remark='".$_POST['remark']."' where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db)); 
 

/*
$query1="insert into products_trans (product_id,product,quantity,price,asset,category,date, remark,company) values ('".mysql_real_escape_string($_POST['cid'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['n_quantity'])."','".mysql_real_escape_string($_POST['price'])."','".mysql_real_escape_string($_POST['c_asset'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
*/

    print'<script>alert ("Updated Successfully");</script>';  
 echo "<script language=javascript>window.location = 'product_list.php?p=1'</script>"; 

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
            <li><a href="product_list.php?p=1"><i class="fa fa-cubes"></i>List Product</a></li>
            <li class="active">Edit Product</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Product</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Edit Product
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="edit_pro.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Product ID:</label>
                            <div class="col-md-4">
                              <input type="text" name="pid" class="form-control" readonly="true" value="<?php echo $rowre['sno'] ?>">
                            </div>
                          </div>
                          <div class="form-group" id="n_cat">
                            <label class="col-md-3 control-label">Name:</label>
                              <div class="col-md-4">
                              <input type="text" name="product"  class="form-control" readonly="true" value="<?php echo $rowre['product'] ?>">
                            </div>
                          </div>
                          <div class="form-group" id="n_cat">
                            <label class="col-md-3 control-label">HSN Number:</label>
                              <div class="col-md-4">
                              <input type="text" name="hsn"  class="form-control" value="<?php echo $rowre['hsn'] ?>">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Unit of Measurement(UOM)</label>
                              <div class="col-md-4">
                              <input type="text" name="uom"  class="form-control" value="<?php echo $rowre['uom'] ?>">
                            </div>
                          </div>
                          <div class="form-group" id="n_cat">
                            <label class="col-md-3 control-label">MSQ:</label>
                              <div class="col-md-4">
                              <input type="text" name="msq"  class="form-control" value="<?php echo $rowre['msq'] ?>">
                            </div>
                          </div>
                          <div class="form-group" id="n_cat">
                            <label class="col-md-3 control-label">MOQ:</label>
                              <div class="col-md-4">
                              <input type="text" name="moq"  class="form-control" value="<?php echo $rowre['moq'] ?>">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Category:</label>
                              <div class="col-md-4">
                              <select name="category" id="category" class="form-control">
							<option><?php echo $rowre['category']; ?></option>
							<?php echo $cat; ?>
							</select>
                            </div>
                          </div>
                          <div class="form-group" id="n_sub_cat">
                            <label class="col-md-3 control-label">Sub-Category</label>
                              <div class="col-md-4">
                              <select name="sub_category" class="form-control">
							<option><?php echo $rowre['sub_category']; ?></option>
							<?php echo $sub_cat; ?>
							</select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              
                               <input type="text" name="remark" id="remark" class="form-control" value="<?php echo $rowre['remark'] ?>">
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Update</button>
							  <button type="submit" name="cancel" class="btn default">Cancel</button>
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