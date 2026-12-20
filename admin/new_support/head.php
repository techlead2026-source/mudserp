<!DOCTYPE html>
<html>
<?php 
$base_url_logo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
          . '://' . $_SERVER['HTTP_HOST'];
$partnerurl_login = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
            . '://' . $_SERVER['HTTP_HOST'];

$partnerurl_login = rtrim($partnerurl_login, '/');

$qry_partner_login = "SELECT * 
                FROM partners 
                WHERE TRIM(TRAILING '/' FROM url) = '$partnerurl_login'
                LIMIT 1";  

$rowre_partner_login = mysqli_query($db,$qry_partner_login);
$res_partner_login = mysqli_fetch_assoc($rowre_partner_login);

if($res_partner_login['white_label'] == 'Yes'){
if(!empty($res_partner_login['favicon_logo'])){
	$favicon_logo = $base_url_logo . '/superadmin/' . $res_partner_login['favicon_logo'];
}
}
else{
	$favicon_logo = $base_url_logo . "borg.jpg";
}
?>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <link rel="icon" href="<?php echo $favicon_logo;?>"> 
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
	
	<!-- ====== Select2 Function ======-->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<!-- ====== Select2 Function ======--->
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
	
<style>

.content-wrapper{
			background-color:white;
		}
		
		
	@media only screen and (max-width: 900px) {
	.modal_document_set{
		width:100% !important;
		overflow-x:scroll;
	}
	.modal {
		top: 120px !important;
	}
}

@media only screen and (max-width: 768px) {
	.search_icon{
		 right: 0;
   		 margin-right: 70px;
	}
	#sidebar_width {
		margin-top: 90px;
		margin-bottom: 20px;
	}
	.content-header{
		margin-top:30px;
	}
}

@media only screen and (max-width: 488px){
	#sidebar_width {
		margin-bottom: 50px;
	}
}
.row {
    margin: 0;
}
.select2-container--default .select2-selection--single {
	height:34px;
	
}
.select2.select2-container.select2-container--default{
				width:100% !important;
}

.close-buttonnn{
			display:none !important;
		}

@media only screen and (max-width:1024px){
		.close-buttonnn{
			display:inline-block !important;
			float: right;
			margin-top: 0px !important;
			font-weight: 600;
			font-size: 15px;
			text-decoration: none;
		}
		.btn-xs{
			margin:2px;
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
	
  </head>
  <?php  
  if (!isset($_SESSION['superadmin_level']) || $_SESSION['superadmin_level'] !== 'superadmin') {
    $log_time = date('Y-m-d H:i:s', strtotime('-5 minutes', strtotime(date('Y-m-d H:i:s'))));
 $qry_email="select * from user where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and session_id ='".$_SESSION['user_session']."' and last_login_time>='".$log_time."'";
    $qry_email="select * from user where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and session_id ='".$_SESSION['user_session']."'";
    $rs_email=$conn->query($qry_email);
    $num_email=$rs_email->num_rows;
    if($num_email==1)
    {    	
         
        $query11="update user set last_login_time='".date('Y-m-d H:i:s')."' where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
        mysqli_query($db,$query11) or die (mysqli_error($db));        
        
    }
    else
    {
           echo "<script language=javascript>alert('Another User has logged in to this account.');window.location = '"."http://".$_SERVER['HTTP_HOST']."'</script>"; 
    }
    }
  
  ?>