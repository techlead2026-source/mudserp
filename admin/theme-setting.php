<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Theme Setting/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
if (isset($_POST['submit']))
         { 
        $query="update user set theme_set='".$_REQUEST['theme_set']."' where company_id='".$_SESSION['company_id']."'";
        $rstran = mysql_query($query, $db) or die (mysql_error($db));
           
    print'<script>alert ("Theme Setting Saved Successfully");</script>';  
     print'<script>window.location="theme-setting.php?p=1";</script>';
        }
//        echo "KKR INDIA".$theme_set_d;
//        echo "<br>";
 $theme_set_d =str_replace("sidebar-collapse ","",$theme_set_d);
 ?> 

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Theme Setting</a></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Theme Setting</h1>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form action="theme-setting.php" method="post" >
                        <div class="box box-warning direct-chat direct-chat-warning">
                            <div class="box-header with-border">
                              <h3 class="box-title">Theme Setting</h3>              
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                              <!-- Conversations are loaded here -->
                              <div class="col-md-12">
                                    <ul class="list-unstyled clearfix">
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-blue" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px; background: #367fa9"></span><span class="bg-light-blue" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222d32"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"><input type="radio" name="theme_set" <?php if($theme_set_d =='skin-blue') { echo "checked"; }?> value="skin-blue">Default</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-black" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div style="box-shadow: 0 0 2px rgba(0,0,0,0.1)" class="clearfix"><span style="display:block; width: 20%; float: left; height: 7px; background: #fefefe"></span><span style="display:block; width: 80%; float: left; height: 7px; background: #fefefe"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"> <input type="radio" <?php if($theme_set_d =='skin-black') { echo "checked"; }?>  name="theme_set" value="skin-black">Black</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-purple" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-purple-active"></span><span class="bg-purple" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222d32"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"><input type="radio" name="theme_set" value="skin-purple" <?php if($theme_set_d =='skin-purple') { echo "checked"; }?> >Purple</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-green" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-green-active"></span><span class="bg-green" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222d32"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"><input type="radio" name="theme_set" value="skin-green" <?php if($theme_set_d =='skin-green') { echo "checked"; }?> >Green</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-red" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-red-active"></span><span class="bg-red" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222d32"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"><input type="radio" name="theme_set" value="skin-red" <?php if($theme_set_d =='skin-red') { echo "checked"; }?> >Red</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-yellow" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-yellow-active"></span><span class="bg-yellow" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #222d32"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin"><input type="radio" name="theme_set" value="skin-yellow" <?php if($theme_set_d =='skin-yellow') { echo "checked"; }?> >Yellow</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-blue-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px; background: #367fa9"></span><span class="bg-light-blue" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input type="radio" name="theme_set" value="skin-blue-light" <?php if($theme_set_d =='skin-blue-light') { echo "checked"; }?> >Default Light</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-black-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div style="box-shadow: 0 0 2px rgba(0,0,0,0.1)" class="clearfix"><span style="display:block; width: 20%; float: left; height: 7px; background: #fefefe"></span><span style="display:block; width: 80%; float: left; height: 7px; background: #fefefe"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input <?php if($theme_set_d =='skin-black-light') { echo "checked"; }?>  type="radio" name="theme_set" value="skin-black-light">Black Light</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-purple-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-purple-active"></span><span class="bg-purple" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input type="radio" name="theme_set" value="skin-purple-light" <?php if($theme_set_d =='skin-purple-light') { echo "checked"; }?> >Purple Light</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-green-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-green-active"></span><span class="bg-green" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input type="radio" name="theme_set" value="skin-green-light" <?php if($theme_set_d =='skin-green-light') { echo "checked"; }?> >Green Light</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-red-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-red-active"></span><span class="bg-red" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input type="radio" name="theme_set" value="skin-red-light" <?php if($theme_set_d =='skin-red-light') { echo "checked"; }?> >Red Light</p></li>
                                        <li style="float:left; width: 33.33333%; padding: 5px;"><a href="javascript:void(0)" data-skin="skin-yellow-light" style="display: block; box-shadow: 0 0 3px rgba(0,0,0,0.4)" class="clearfix full-opacity-hover"><div><span style="display:block; width: 20%; float: left; height: 7px;" class="bg-yellow-active"></span><span class="bg-yellow" style="display:block; width: 80%; float: left; height: 7px;"></span></div><div><span style="display:block; width: 20%; float: left; height: 55px; background: #f9fafc"></span><span style="display:block; width: 80%; float: left; height: 55px; background: #f4f5f7"></span></div></a><p class="text-center no-margin" style="font-size: 12px"><input type="radio" name="theme_set" value="skin-yellow-light" <?php if($theme_set_d =='skin-yellow-light') { echo "checked"; }?> >Yellow Light</p></li></ul>
                                </div>
                            </div>
                            <div class="box-footer">
                                <input type="submit" class="btn btn-primary" name="submit" value="Set Theme" />
                            </div>
                        </div> 

                    </form>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
   
<?php
}  
?>