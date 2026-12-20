<!DOCTYPE html>
<?php
$menu_active = 'email_temp_view';
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

if(!empty($_GET['del'])){
    $query ="DELETE FROM email_templates WHERE comp_id = '".$_SESSION['company_id']."' AND sno = ".$_GET['del'];
    $rstran = mysql_query($query, $db) or die (mysql_error($db));
    print'<script>alert("Records Delete Successfully");</script>';  
    print'<script>window.location="view_templates.php";</script>';
}	 	 


$email_bal=0;
$qrybal="select (sum(cr)-sum(dr)) as total_email from email_balance where comp_id='".$_SESSION['company_id']."'";
 $rst_bal = mysql_query($qrybal, $db) or die (mysql_error($db));
 while($rowre = mysql_fetch_assoc($rst_bal))
   {
   $email_bal = $rowre['total_email'];
   } 
$email_bal;				  
	  	

                 
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../admin/index.php"><i class="fa fa-home"></i>Dashboard</a></li>
		<!---	<li><a href="index.php">Marketing & Sales</a></li>  -->
			<li class="active">View Templates</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>View Templates</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>View Templates
                        </div>
                         <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px; font-size:14px"><strong>Available E-mail Balance : <?php echo $email_bal; ?></strong></p></div> 
                      </div>



<div class="portlet-body">

    <div class="form-group">
      <label class="control label col-md-4">Select Template</label>
      <div class="col-md-4">
        <select class="form-control" name="template" onchange="selectTemp(this.value)">
          <option value="">Select Template</option>
          <?php 

          $qrytransv1="select * from email_templates where comp_id = '".$_SESSION['company_id']."' "; 
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
while($row = mysql_fetch_assoc($rstransv1)){ 
    
?>
      <option <?php if($_GET['template'] == $row['sno']){ echo "selected";} ?> value="<?=$row['sno']?>"><?=$row['temp_name']?></option>
<?php } ?>
        </select>
      </div>
    </div>


    <div class="row">
<?php
  if( !empty($_GET['template']) ){
    $temp = $_GET['template'];
  } else {
    $temp = $last_template;
  }


$qrytransv="select * from email_templates where sno = '".$temp."' "; 
$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
while($rowre = mysql_fetch_assoc($rstransv)){ 
?>
  <div class="col-md-12">
    <h4><?=$rowre['temp_name'];?>
      
      <small class="pull-right">
        <a href="generate_templates.php?edit=<?=$rowre['sno']?>" class="btn btn-xs btn-primary">Edit</a>
        <a href="view_templates.php?del=<?=$rowre['sno']?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this Template?');">Delete</a>
      </small>
    </h4>
    <?=$rowre['content']?>
  </div>
  <hr class="col-md-12">
<?php } ?>
    </div>
</div>



                      
                    </div>
                  </div>
                </div>
              
            </div>
          
		  <!-- Important Note about page -->
        
		<!-- /Important Note about page --> 
		  </div>
        </section>
      </div>
      
      
      <?php include_once("footer.php"); ?>
      
 <?php
}

	 ?>

   <script type="text/javascript">
     function selectTemp(id){
        var id = id;
        window.location.assign('view_templates.php?template='+id);

     }
   </script>
 