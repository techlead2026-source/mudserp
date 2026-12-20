<?php
include_once ('chklogin.php');
if ($val == 1){


  $sendgrid_api = "";
  $email_bal=0;
  if( !empty($_GET['company'])){
      $sql="select sendgrid_api from user  where level='admin' and company_id =".$_GET['company'];
      $sqlRun = mysql_query($sql, $db) or die (mysql_error($db));
      while ($row = mysql_fetch_array($sqlRun)){
        $sendgrid_api = $row['sendgrid_api'];  
      }


      $qrybal="select (sum(cr)-sum(dr)) as total_email from email_balance where comp_id='".$_GET['company']."'";
       $rst_bal = mysql_query($qrybal, $db) or die (mysql_error($db));
       while($rowre = mysql_fetch_assoc($rst_bal))
         {
          $email_bal = $rowre['total_email'];
         }
  } else {
    $sendgrid_api = "";
  }

  


if (isset($_POST['submit'])) {

  if(!empty($_POST['credit']) || !empty($_POST['deduct'])){
    $query2="insert into email_balance (comp_id,cr,dr,add_date)values('".mysql_real_escape_string($_POST['company'])."', '".mysql_real_escape_string($_POST['credit'])."','".mysql_real_escape_string($_POST['deduct'])."', curdate())";
    $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
  }	

  print'<script>alert ("Balance Updated Successfully");</script>';  
  echo "<script language=javascript>window.location = 'emailengine.php?company=".$_POST['company']."'</script>";  
}

if( isset($_POST['update_api'])){
  $query1="update user set sendgrid_api='".$_POST['sendgrid_api']."' where company_id='".$_POST['company']."' and level = 'admin'";
  $rstran1 = mysql_query($query1, $db) or die (mysql_error($db));

  print'<script>alert ("Api Updated Successfully");</script>';  
  echo "<script language=javascript>window.location = 'emailengine.php?company=".$_POST['company']."'</script>"; 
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
            <li class="active">Email Engine</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Email Engine</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Email Engine
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
                      <form role="form" method="post" action="" enctype="multipart/form-data">

    <div class="row">
      <div class="col-md-4">
          <label class="control-label">Company Name</label>
      </div>
      <div class="col-md-4">
        <select class="form-control" name="company" onchange="selectCompany(this.value)">
        <?php
          $qrytrans="select sno, company, company_id from user  where level='admin' order by sno";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      while ($rowtrans = mysql_fetch_array($rstrans)){
        ?>
          <option <?php if($_GET['company'] == $rowtrans['company_id']){ echo "selected";} ?> value="<?=$rowtrans['company_id']?>"><?=$rowtrans['company']?></option>
        <?php } ?>
        </select>
      </div>

    </div>

    <hr>
									
                <div class="row"> 
                    <div class="col-md-4">
                        <label class="control-label">Sendgrid Api Id</label>
                    </div>
                    <div class="form-group col-xs-12 col-sm-4 col-md-4">
                       <textarea class="form-control" name="sendgrid_api" rows="3"><?=$sendgrid_api;?></textarea>
                    </div>
                    <div class="form-group col-xs-12 col-sm-4 col-md-4 ">
                      <input type="submit" name="update_api" value="Update Api Id" class="btn btn-info btn-block">
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-md-4">
                        <label class="control-label">Available Email Balance : </label>
                    </div>
                    <div class="form-group col-xs-12 col-sm-4 col-md-4 ">
                        <input type="text" class="form-control" value="<?=$email_bal;?>" />
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-4">
                        <label class="control-label">Credit Email Balance : </label>
                    </div>
                    <div class="form-group col-xs-12 col-sm-4 col-md-4 ">
                        <input type="text" name="credit" class="form-control" />
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-xs-4 col-sm-4 col-md-4">
                        <label class="control-label"> Deduct Email Balance:</label>
                    </div>
                    <div class="form-group col-xs-4 col-sm-4 col-md-4">
                        <input type="text" name="deduct" class="form-control input-sm" >
                    </div>
                     
                </div>
                
                <!-- /Vconnect main Email and SMS Settings -->


                                                                        
									<input type="submit" name="submit" value="Update" class="btn btn-info btn-block">
									</div>
			    						    			
			    			
			    		
			    		</form>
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

<script type="text/javascript">
  function selectCompany(comp){
    var company = comp;
    window.location.assign('emailengine.php?company='+company);
  }
</script>