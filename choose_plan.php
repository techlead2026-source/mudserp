<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $_SERVER['HTTP_HOST']; ?> | Customer Login</title>  
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <!--<link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">-->
    <link rel="stylesheet" href="admin/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <?php 
    
    function siteURL()
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'].'/';
    return $protocol.$domainName;
}
define( 'SITE_URL', siteURL() );
$url = "//".$_SERVER['HTTP_HOST'];
//$config['base_url'] = $url;//'http://sms.salesboss.in/';
$config['base_url'] = SITE_URL;
    ?>
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/blue.css">
 <?php 
 require_once('config.php');
 if(isset($_POST['submit']))
{ 
     $plan = $_POST['plan'];
     $comp_name = $_POST['company'];
     $name = $_POST['name'];
     $phone = $_POST['mobile_no'];
     $email_id = $_POST['email_id'];
     $ins_data = "INSERT INTO `goodpickborg`.`choose_plan` (`sno`, `order_plan`,`company_name`, `name`, `phone`, `email`, `reg_date`) VALUES (NULL, '$plan','$comp_name', '$name', '$phone', '$email_id', CURRENT_TIMESTAMP);";
    $check11 = mysql_query($ins_data)or die(mysql_error());
    if($phone!='')
    {
       if(strlen($phone)>10) 
       {
        $msgs = "Borg Plan Name:$name,Phone:$phone,Email :$email_id";
        $msgs1 = "Hi, Thanks for Choosing Borg Software Suite. Your registration will completed soon. Team - Brog Suite";
        $sms_url = "http://smsby2.in/sendsms.php?username=mdlusm&password=1234&sender=BORGBA&mobile=$phone&message=$msgs&route=T";
     
       }
    }
    echo '<script>alert("Thanks for Choosing Borg Software Suite");</script>';
    echo '<script>window.location="choose_plan.php";</script>';
}    
?>
  </head>
  <body class="hold-transition login-page" style="background: #fff;">
    <div class="login-box">
        <div class="login-logo" style="background: #f9f9f9;"><a href="#">&nbsp;</a>
          <!--<a href="#"><img src="Goodpick-full logo.png" /></a>-->
          <!--<a href="#" style="text-transform: uppercase; font-size: 30px;color: #3c8dbc; font-weight: 600">Welcome Borg Software</a>-->
      </div><!-- /.login-logo -->
      <div class="login-box-body" style="background: #f9f9f9;">
          <p class="login-box-msg"  style="text-transform: uppercase;color: #3c8dbc; ">Choose Plan To Borg Suite </p>
         <form   role="form" action="#" method="POST">
        <div class="form-group has-feedback">
            <select name="plan" class="form-control" required="">
                <option value="">Please Choose Plan</option>
                <option value="Single User Plan">Single User Plan</option>
                <option value="5 Users Plan">5 Users Plan</option>
                <option value="10 Users Plan">10 Users Plan</option>
                <option value="25 Users Plan">25 Users Plan</option>
            </select>             
        </div>
          <?php include 'common_form.php'; ?>
          <div class="row">
              <div class="col-xs-8">&nbsp;
            </div><!-- /.col --> 
            <div class="col-xs-4">
                <!--<input type="submit" class="btn btn-primary btn-block no-border-radius" value="Login">-->
              <button type="submit" name="submit" class="btn btn-primary btn-block btn-flat">Buy Now</button>
            </div><!-- /.col -->
          </div>
       

        <div class="social-auth-links text-right">
             
          </form>   
        </div> 
        <!--/.social-auth-links--> 
       
        <a href="#" class="text-right"><p style="font-size: 16px;" >&nbsp;</p></a>

        <!--<a href="#">I forgot my password</a><br>-->
        
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- jQuery 2.1.4 -->
    <!--<link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/blue.css">-->
    <script src="<?php echo $page_url; ?>/js/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo $page_url; ?>/bootstrap/js/bootstrap.min.js"></script> 
    <script src="<?php echo $page_url; ?>/js/icheck.min.js"></script>
<!--    <script src="../../plugins/jQuery/jQuery-2.1.4.min.js"></script>
     Bootstrap 3.3.5 
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
     iCheck 
    <script src="../../plugins/iCheck/icheck.min.js"></script>-->
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>
  </body>
</html>
