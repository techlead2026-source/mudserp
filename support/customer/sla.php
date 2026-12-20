<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
// print_r($_SESSION);
// die;
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 			
  $ip = $_SERVER['REMOTE_ADDR'];
$date = date('Y-m-d H:i:s');


if(isset($_POST['submit'])){


  // die;

   $qryupdate = "update support_sla set aproval_date = '".$date."', sla='".$_POST['editor1']."', approve = '1', ip = '".$ip."'  where company_id='".$_SESSION['company_id']."' and user_id='".$_SESSION['rollno']."' and sno = '".$_GET['id']."' ";
    $result = mysql_query($qryupdate, $db) or die(mysql_error($db));

}		  	 

$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'
and user_id='".$_SESSION['rollno']."' and sno = '".$_GET['id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);
 


	 
	 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<head>
	<script type="text/javascript" src="../ckeditor/ckeditor_basic.js"></script>

  <link href=”/src/summernote-0.8.18-dist/summernote-bs4.min.css” rel=”stylesheet”/>
<script src=”/src/summernote-0.8.18-dist/summernote-bs4.min.js”></script>
    <?php include_once('head.php'); ?>
  </head>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li class="active">View SLA</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>View SLA</h1>
        </section>
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>View SLA
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">

                        <form action="sla.php?id=<?php echo $_GET['id'] ?>" method="POST">




                               
                                    <textarea class="ckeditor" name="editor1" id="editor1" readonly>
                                      <?php 
                                      

                                    $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id ='".$_SESSION['rollno']."' and sno ='".$_GET['id']."' ";
                                          $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                                        $rowtransv1 = mysql_fetch_array($rstransv);

                                      $vars = array(
                                  '{$client_name}'       => $_SESSION['name'],
                                  '{$acept_date}'       => $date,
                                  '{$ip_address}'       => $ip,
                                );


                                echo strtr($rowtransv1['sla'],$vars);

                                       ?>
                                        


                                      </textarea><br>
 <?php

                                        if($rowtransv1['approve'] == 1){

                                          ?>
                                          <center>
                                          <div class="btn btn-info">

                                            Agreement letter Alerady Approved !
                                            
                                          </div>
                                        </center>

                                          <?php




                                         }else{ ?>

                                     


                                      <center>
                                    <input type="checkbox" name=""> Are you sure Accept Agreement letter ?
                                    <button class="btn btn-primary" name="submit">Submit</button>
                                  </center>
                                  </form>

                                <?php } ?>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <!--<script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script type="text/javascript" src="libs/jquery.slimscroll.min.js"></script>
<script src="http://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.1/summernote.js"></script>-->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>

</script>
<?php
}

	 ?>