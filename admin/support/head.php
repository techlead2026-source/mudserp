<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="https://mudserp.co.in/borg.jpg">
    <title>Help Desk Management | Service Desk Manager</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <!--<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">-->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="//code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <?php $page_url = "//".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />
     AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
	<!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="<?php echo $page_url; ?>/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/skins/_all-skins.min.css">
     <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
     <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/support/css/service_style.css">
     <link rel="stylesheet" type="text/css" href="../../user/css/responsive.css">

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     
    <!--<link rel="stylesheet" type="text/css" href="css/responsive.css">-->
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="//oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="//oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	
	<link href="<?php echo $page_url; ?>/datepicker/jquery.datepick.css" rel="stylesheet">
	
<!-- Select2 CSS --> 
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> 

<!-- jQuery --> <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://mudserp.co.in/css/bootstrap-multiselect.css">
<script src="https://mudserp.co.in/js/bootstrap-multiselect.js"></script>
<style>
.select2-container--default .select2-selection--single{
	height:34px;
}
</style>

 <style>
.checkbox input{
    margin-top: -5px;
}
</style>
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