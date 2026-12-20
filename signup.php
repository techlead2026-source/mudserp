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
 
 function curl_mail($message,$subject,$e_mail,$comp_mails)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_name' => "BORG SUITE",
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
}
if(isset($_POST['submit']))
{ 
    echo "<script>btn_disabled();</script>";
     $comp_name = $_POST['company'];
     $name = $_POST['name'];
     $phone = $_POST['mobile_no'];
     $email_id = $_POST['email_id'];
     $ins_data = "INSERT INTO `goodpickborg`.`signup_account` (`sno`, `company_name`, `name`, `phone`, `email`, `reg_date`) VALUES (NULL, '$comp_name', '$name', '$phone', '$email_id', CURRENT_TIMESTAMP);";
    $check11 = mysql_query($ins_data)or die(mysql_error());
    
    $msgs1 = "signing up : Borg Plan Name:$name,Phone:$phone,Email :$email_id";
    $phone1 = "8506009077";
    
    $msgs = "Hi, Thanks for signing up Borg Software Suite. Your registration will completed soon. Team - Brog Suite";
//    =====================Customer Mail========================
    $mail_msgs = "<p>Hey,<br><br>

Thanks for Registration with Borg Suite. We have received your request for creating account with Borg Suite.
<br><br>
Our Team will get back to you.<br> 
Borg Suite enables you to Improve Efficienncy & Effectiveness, Keep Connected with Customers & Prospects, Send Auto Notification & Alerts, Generate Analytical Reports, Build Business Ecosystem & Manage day to day Business Process.";
    $mail_msgs .="</p><p style='text-align: center;'> <br><br>     <strong>Borg Suite Integarted Modules:</strong><br>

     Accounting & Finanace |   Marketing & Sales    |   Service Desk  |  Inventory & Supply Chain | Human Resource
<br>
                                      <strong>Borg Suite Login Interfaces:</strong>
             <br>
                           Employee |  CXOs  |   Service Customer |  Distributor<br>";
    //    =====================End Customer Mail========================

    $amsgs = urlencode($msgs);
    $amsgs1 = urlencode($msgs1); 
    sms_apiq($phone1,$amsgs1); 
    sms_apiq($phone,$amsgs); 
    $subject = "Signing up Borg Software Suite";
//    $e_mail = "kpsingh@goodpickmart.com;borgsoftware@gmail.com;krishna@adisoftronics.in";
    $e_mail = "kpsingh@goodpickmart.com";
    $comp_mails="borgsoftware@gmail.com";
     $msgs = str_replace("#mail_data", $mail_msgs, $a_temp_message);
    $msgs1 = str_replace("#mail_data", $msgs1, $a_temp_message);
    curl_mail($msgs,$subject,$email_id,$comp_mails);
    curl_mail($msgs1,$subject,$e_mail,$comp_mails);
     echo '<script>alert("Thanks for signing up, we will complete your registration soon");</script>';
    echo '<script>window.location="signup.php";</script>';
}    
?>
  </head>
  <body class="hold-transition login-page" style="background: #fff;">
    <div class="login-box" >
        <div class="login-logo" style="background: #f9f9f9;"><a href="#">&nbsp;</a>
          <!--<a href="#"><img src="Goodpick-full logo.png" /></a>-->
          <!--<a href="#" style="text-transform: uppercase; font-size: 30px;color: #3c8dbc; font-weight: 600">Welcome Borg Software</a>-->
      </div><!-- /.login-logo -->
      <div class="login-box-body" style="background: #f9f9f9;">
          <p class="login-box-msg"  style="text-transform: uppercase;color: #3c8dbc; ">SignUp To Borg Suite </p>
         <form   role="form" action="#" method="POST">
        <!--<form action="../../index2.html" method="post">-->
          <?php include 'common_form.php'; ?>
          <div class="row">
              <div class="col-xs-8">&nbsp;
            </div><!-- /.col --> 
            <div class="col-xs-4">
                <!--<input type="submit" class="btn btn-primary btn-block no-border-radius" value="Login">-->
              <button type="submit" id="sendsms" name="submit" class="btn btn-primary btn-block btn-flat">Sign Up</button>
            </div><!-- /.col -->
          </div>
       

        <div class="social-auth-links text-right">
             
          </form>   
        </div> 
        <!--/.social-auth-links--> 
        <div class="col-md-4 col-sm-4 col-xs-4 ">
             <a href="https://app.goodpickborg.com/" class="btn btn-primary btn-block btn-flat">Sign In</a>
        </div>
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
        function btn_disabled()
    {
        var fewSeconds = 12;
            $('#sendsms').prop('disabled',true);
        setTimeout(function(){
            $('#sendsms').prop('disabled',false);
        }, fewSeconds*1000);
    } 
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
