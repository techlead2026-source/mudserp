<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Goodpick BORG | Admin</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="plugins/ang/select/select2.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!-- <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />-->
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">    
	<!-- AdminLTE Skins. Choose a skin from the css/skins folder instead of downloading all of them to reduce the load. -->
	<link rel="stylesheet" type="text/css" href="css/jquery-confirm.css" />
	<!--<link rel="stylesheet" type="text/css" href="css/demo.min.css" />-->
  	<link rel="stylesheet" type="text/css" href="css/datepicker.min.css">
  	<!--<link rel="stylesheet" type="text/css" href="css/dataTables.bootstrap.css">-->
	<link rel="stylesheet" type="text/css" href="../../admin/datepicker/jquery.datepick.css">
  
    <!-- Selectize Css -->
    <link rel="stylesheet" href="plugins/selectize/_normalize.css">
	<link rel="stylesheet" href="plugins/selectize/selectize.css">
  <link rel="stylesheet" href="plugins/selectize/selectize.default.css">
 
    <link rel="stylesheet" type="text/css" href="css/bootstrap-fileinput.css">
	<link rel="stylesheet" type="text/css" href="css/plugins.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <!--<link rel="stylesheet" type="text/css" href="css/multiformstyle.css">-->
    <!--<link rel="stylesheet" href="css/jquery.steps.css">-->
    <!--<link rel="stylesheet" href="css/main.css">-->
    <link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="demo/zabuto_calendar.min.css">
    
     <link rel="stylesheet" href="css/dataTables.bootstrap.css">
     <link rel="stylesheet" href="//app.goodpickborg.com/admin/datepicker/jquery.datepick.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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