<?php
include_once ('chklogin.php');
if ($val == 1){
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
           
          </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Dashboard
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <!------ Main Content Here------>
                      <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">Welcome Super Admin</div>
                                <div class="panel-body">
                                    <div class="col-md-4"><a class="btn btn-info" href="registernow.php">New Account</a></div> 
                                </div>
                            </div>
                        </div>
                      </div>
                      <!------ Main Content Here #END------>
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
