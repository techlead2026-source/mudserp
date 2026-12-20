<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="https://mudserp.co.in/borg.jpg">
    <title>Integrated Business Application- Business ERP</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
    <!-- Theme style -->
    <?php $page_url =$page_url_live; // "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />-->
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="//cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">	
	<!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/responsive.css">
    <link rel="stylesheet" type="text/css" href="../user/css/responsive.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/support/css/service_style.css">
	<!--<link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">-->
  <!--<link rel="stylesheet" href="/resources/demos/style.css">-->
  <!--<script src="https://code.jquery.com/jquery-1.12.4.js"></script>-->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>     	
  
			
  <!--<script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>-->
        <link href="<?php echo $page_url; ?>/datepicker/jquery.datepick.css" rel="stylesheet">
		<script src="//cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js">
    </script>
<!--	<script>
  $(function() {
    $( "#p_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#s_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#e_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
  });
  </script>-->
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <?php  
//  echo $_SESSION['company_id']."dsf";
    $log_time = date('Y-m-d H:i:s', strtotime('-5 minutes', strtotime(date('Y-m-d H:i:s'))));
//    $qry_email="select * from user where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and session_id ='".$_SESSION['user_session']."' and last_login_time>='".$log_time."'";
    $qry_email="select * from user where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and session_id ='".$_SESSION['user_session']."'";
    $rs_email=$conn->query($qry_email);
    $num_email=$rs_email->num_rows;
    if($num_email==1)
    {    	
         
        $query11="update user set last_login_time='".date('Y-m-d H:i:s')."' where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
        mysql_query($query11, $db) or die (mysql_error($db));        
        
    }
    else
    {
           echo "<script language=javascript>alert('Another User has logged in to this account.');window.location = '"."http://".$_SERVER['HTTP_HOST']."'</script>"; 
    }
  
  ?>