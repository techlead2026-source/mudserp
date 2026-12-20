<!DOCTYPE html>
<?php
$menu_active = 'email_temp_add';
include_once('../chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

if(!empty($_GET['edit'])){
  $qrytransv="select * from email_templates where comp_id = '".$_SESSION['company_id']."' AND sno = ".$_GET['edit']; 
  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
  while($rowre = mysql_fetch_assoc($rstransv)){ 
    $name = $rowre['temp_name'];
    $content = $rowre['content'];
  }
} else {
  $name = "";
  $content = "";
}

if(isset($_POST['submit'])){
  if(!empty($_GET['edit'])){
    $query ="UPDATE email_templates SET temp_name = '".$_POST['name']."', content = '".$_POST['temp_data']."' WHERE comp_id = '".$_SESSION['company_id']."' AND sno = ".$_GET['edit'];
    $rstran = mysql_query($query, $db) or die (mysql_error($db));
    print'<script>alert("Records Update Successfully");</script>';  
    print'<script>window.location="view_templates.php";</script>';
  } else{
    $query ="INSERT INTO email_templates (temp_name,content,comp_id)
            VALUES ('".$_POST['name']."','".$_POST['temp_data']."', '".$_SESSION['company_id']."')";
    $rstran = mysql_query($query, $db) or die (mysql_error($db));
    print'<script>alert("Records Add Successfully");</script>';  
    print'<script>window.location="generate_templates.php";</script>';
  }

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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
		<!---	<li><a href="index.php">Marketing & Sales</a></li>  -->
			<li class="active">Generate Templates</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Generate Templates</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Generate Templates
                        </div>
                         <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px; font-size:14px"><strong>Available E-mail Balance : <?php echo $email_bal; ?></strong></p></div> 
                      </div>



<div class="portlet-body form">
<!-- BEGIN FORM-->
<form action="" class="horizontal-form" method="post">
  <div class="form-body">
    
      

<div class="row">


      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label">Template Name</label>
          <input type="text" name="name" class="form-control no-border-radius" placeholder="Template Name *" required value="<?=$name;?>">
</div>
      </div>
</div><!--/row-->
<div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label class="control-label">Make Template</label>
          <div class="col-md-12">
            <textarea class="ckeditor" name="temp_data"><?=$content;?></textarea>
          </div>
        </div>
      </div>
                     
    </div><!--/row-->
    
   
    <div class="row">
    <div class="form-actions right" style="text-align:right;">
      <button type="submit" name="submit" class="btn blue no-border-radius"> Save Template</button>
    <button type="reset" class="btn default no-border-radius">Reset</button>
      </div>
  </div>
  </div>
</form>
<!-- END FORM-->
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
      <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
 <?php
}

	 ?>
 