<?php
include_once ('chklogin.php');
if ($val == 1){


  if(isset($_POST['submit'])){

    $s_date = date("Y-m-d", strtotime($_POST['s_date']));
    $e_date = date("Y-m-d", strtotime($_POST['e_date']));
    
    if( !empty($_POST['name']) && !empty($_POST['dis_type']) && !empty($_POST['amount']) ){
      
      if(!empty($_POST['id'])){

        $sql="select id from tbl_coupon where name='".$_POST['name']."' AND id != '".$_POST['id']."'";
        $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
        if(mysql_num_rows($sqlRun) > 0){
          print'<script>alert ("Coupon Name Already Available!!!");</script>';
          echo "<script language=javascript>window.location='coupon.php'</script>";
        die();
        }

        $query1="update tbl_coupon set name='".$_POST['name']."', dis_type = '".$_POST['dis_type']."', amount = '".$_POST['amount']."', s_date = '".$s_date."', e_date = '".$_POST['e_date']."' where id='".$_POST['id']."'";
        $rstran1 = mysql_query($query1, $db) or die (mysql_error($db));
      } else{

        $sql="select id from tbl_coupon where name='".$_POST['name']."'";
        $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
        if(mysql_num_rows($sqlRun) > 0){
          print'<script>alert ("Coupon Name Already Available!!!");</script>';
          echo "<script language=javascript>window.location='coupon.php'</script>";
        die();
        }

        $query2="insert into tbl_coupon (name,dis_type,amount,s_date,e_date)values('".mysql_real_escape_string($_POST['name'])."', '".$_POST['dis_type']."','".$_POST['amount']."', '".$s_date."', '".$e_date."')";
        $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));

      }
    } else {
      print'<script>alert ("Fill Details First!!!");</script>';  
      echo "<script language=javascript>window.location='coupon.php'</script>";
    }

    print'<script>alert ("Coupon Add/Updated Successfully");</script>';  
    echo "<script language=javascript>window.location='coupon.php'</script>"; 
  }

  if(!empty($_GET['del'])){
    $sql = "DELETE FROM `tbl_coupon` WHERE id =".$_GET['del'];
    $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
    print'<script>alert ("Coupon Delete Successfully");</script>';  
    echo "<script language=javascript>window.location='coupon.php'</script>";
  }


  if(!empty($_GET['id'])){
    $sql="select * from tbl_coupon where id=".$_GET['id'];
    $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
    while ($row = mysql_fetch_array($sqlRun)){
      $name = $row['name'];
      $dis_type = $row['dis_type'];
      $amount = $row['amount'];
      $s_date = $row['s_date'];
      $e_date = $row['e_date'];
    }
  } else {
    $name = "";
    $dis_type = "";
    $amount = "";
    $s_date = "";
    $e_date = "";
  }
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Coupon</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Coupon</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Coupon
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?=$_GET['id'];?>">
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"> Name <span>*</span></label>
      <div class="col-sm-8">
          <input type="text" class="form-control" required="" name="name" placeholder="Example: Name" value="<?=$name;?>">
      </div>
  </div>
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"> Discount Type <span>*</span></label>
      <div class="col-sm-8">
          <select class="form-control" name="dis_type">
              <option value="">Select Discount Type</option>
              <option <?php if($dis_type == '1'){ echo "selected";} ?> value="1">Flat Per User</option>
              <option <?php if($dis_type == '2'){ echo "selected";} ?> value="2">Percentage</option>
          </select>
      </div>
  </div>
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"> Discount <span>*</span></label>
      <div class="col-sm-8">
          <input type="text" class="form-control" required="" name="amount" placeholder="Example: Amount/Percentage" value="<?=$amount;?>">
      </div>
  </div>
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"> Start Date <span>*</span></label>
      <div class="col-sm-8">
          <input type="date" class="form-control" required="" id="datepicker" name="s_date" placeholder="Example: Start Date" value="<?=$s_date;?>">
      </div>
  </div>
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"> End Date <span>*</span></label>
      <div class="col-sm-8">
          <input type="date" class="form-control" required="" id="datepicker1" name="e_date" placeholder="Example: End Date" value="<?=$e_date;?>">
      </div>
  </div>
  <div class="form-group">
      <label for="" class="col-sm-3 control-label"></label>
      <div class="col-sm-6">
          <button type="submit" name="submit" class="btn btn-success pull-left">Submit</button>
      </div>
  </div>
</form>


<br><hr><br>

<table class="table table-bordered ">
  <thead>
    <tr>
      <th>SL</th>
      <th>Name</th>
      <th>Discount type</th>
      <th>Discount</th>
      <th>Start Date</th>
      <th>End Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
<?php
  $i=1;
  $sql="select * from tbl_coupon  where 1 order by id DESC";
  $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
  while ($row = mysql_fetch_array($sqlRun)){
?>
    <tr>
      <td><?=$i;?></td>
      <td><?=$row['name']?></td>
      <td><?php if($row['dis_type'] == '1'){ echo "Flat Per User"; } else { echo "Percentage"; }?></td>
      <td><?=$row['amount']?></td>
      <td><?=$row['s_date']?></td>
      <td><?=$row['e_date']?></td>
      <td>
          <a href="coupon.php?id=<?=$row['id'];?>" class="btn btn-primary btn-xs">Edit</a>
          <a href="coupon.php?del=<?=$row['id'];?>" onclick="return confirm('Are you sure Want to Delete?')" class="btn btn-danger btn-xs">Delete</a>
      </td>
    </tr>
<?php ++$i; } ?>
  </tbody>
</table>
                      <!------ Main Content Here #END------>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
