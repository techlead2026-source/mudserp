<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="icon" href="https://mudserp.co.in/borg.jpg">
    <title>TASK Management </title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
    <!-- Theme style -->
    <!--<link rel="stylesheet" href="dist/css/AdminLTE.min.css">-->
     <?php $page_url = $page_url_live ; //"https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!-- <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />-->
   <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
	<!-- Bootstrap 3.3.5 -->
        <link rel="stylesheet" href="<?php echo $page_url; ?>/bootstrap/css/bootstrap.min.css">
    <!--<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">-->
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/skins/_all-skins.min.css">
    <!--<link rel="stylesheet" type="text/css" href="../css/style.css">-->
      <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
      <!--<link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/lead/css/lead_style.css">-->
      <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/support/css/service_style.css">
    <!--<link rel="stylesheet" type="text/css" href="css/responsive.css">-->
    <link rel="stylesheet" type="text/css" href="https://mudserp.co.in/user/css/responsive.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	
	<link href="<?php echo $page_url; ?>/datepicker/jquery.datepick.css" rel="stylesheet">

  <link rel="stylesheet" href="admin/support/css/summernote.css">
  <script src="admin/support/js/summernote.min.js"></script>
	
	<style>
	
	
	.content-wrapper{
			background-color:white;
		}
		
		.select2-container--default .select2-selection--single {
			height:34px;
			
		}
		.select2.select2-container.select2-container--default{
				width:100% !important;
		}
		.fa.fa-microphone{
			font-size: 25px;
			float: inline-start;
			bottom: 29px;
			right: 0px;
			position: relative;
			cursor: pointer;
		}
		
		.close-buttonnn{
				display:none !important;
			}
			
			.close-buttonnnss{
				display:none !important;
			}
			
			.close-buttonnn1{
				display:none !important;
			}
			
 @media only screen and (max-width:768px){
.close-buttonnn{
			display:inline-block !important;
			float: right;
			margin-top: 60px !important;
			font-weight: 600;
			font-size: 15px;
			text-decoration: none;
		}
		
		.close-buttonnnss{
			display:inline-block !important;
			float: right;
			margin-top: 100px !important;
			font-weight: 600;
			font-size: 15px;
			text-decoration: none;
		}
		
		.close-buttonnn1{
				display:inline-block !important;
			float: right;
			margin-top: 10px !important;
			font-weight: 600;
			font-size: 15px;
			text-decoration: none;
			}
 }
	</style>
	
			<style>
.box-primary{
	background-color:#f7f7f7;
}
.box-success{
	background-color:#f7f7f7;
}
</style>
	
	<!-- ====== Select2 Function ======--->
	
	
	
  </head>
  <?php  
  if (!isset($_SESSION['superadmin_level']) || $_SESSION['superadmin_level'] !== 'superadmin') {
    $log_time = date('Y-m-d H:i:s', strtotime('-5 minutes', strtotime(date('Y-m-d H:i:s'))));
    $qry_email="select * from user where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and session_id ='".$_SESSION['user_session']."'";
    $rs_email=$conn->query($qry_email);
    $num_email=$rs_email->num_rows;
    if($num_email==1)
    {    	
         
        $query11="update user set last_login_time='".date('Y-m-d H:i:s')."' where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
        mysqli_query($conn,$query11) or die (mysqli_error($conn));        
      
    }
    else
    {
           echo "<script language=javascript>alert('Another User has logged in to this account.');window.location = '"."http://".$_SERVER['HTTP_HOST']."'</script>"; 
    }
    }
  
  ?>