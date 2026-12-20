<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="https://mudserp.co.in/borg.jpg">
    <title>People Management | Human Resource | HR Manager</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
  <!--  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">  -->
  <?php $page_url = "//".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />--->
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
	<!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <!---  <link rel="stylesheet" type="text/css" href="../css/style.css"> -->
  <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
  <link rel="stylesheet" type="text/css" href="../css/responsive.css">
  
    <!--<link rel="stylesheet" type="text/css" href="css/responsive.css">-->
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
    <script src="../selectize/selectize.js"></script>
     
  <link href="../datepicker/jquery.datepick.css" rel="stylesheet">
  </head>
  <?php  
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