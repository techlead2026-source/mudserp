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
//    echo "<script>btn_disabled();</script>";
     $demo_date = $_POST['demo_date'];
     $email_id = $_POST['email_id'];
     $phone = $_POST['mobile_no'];
     $demo_time = $_POST['demo_time'];
     $ins_data = "INSERT INTO `goodpickborg`.`schedule_demo` (`sno`, `mobile_no`, `email_id`, `demo_date`, `demo_time`, `reg_date`) VALUES (NULL, '$phone', '$email_id', '$demo_date', '$demo_time', CURRENT_TIMESTAMP);";
    $check11 = mysql_query($ins_data)or die(mysql_error());
    
    $msgs1 = "Scheduling Demo - Borg Plan Date:$demo_date,Time:$demo_time,Phone:$phone,Email :$email_id";
    $phone1 = "8506009077";
    
    $msgs = "Hi, Thanks for Scheduling Demo, we will keep in touch on scheduled time. Team-Borg Suite";
    $mail_msgs = "Hi,<br> Thanks for Scheduling Demo, we will keep in touch on scheduled time<br>";
    $mail_msgs .="<b><br>Happy Business Day<br><br>
Regards<br>
Team - Borg Suite </b>";
    $amsgs = urlencode($msgs);
    $amsgs1 = urlencode($msgs1); 
    sms_apiq($phone1,$amsgs1); 
    sms_apiq($phone,$amsgs); 
    $subject = "Borg Suite- Schedule Demo";
    $e_mail = "kpsingh@goodpickmart.com";
//    $e_mail = "kpsingh@goodpickmart.com,borgsoftware@gmail.com";
    $comp_mails="borgsoftware@gmail.com";
    $msgs = str_replace("#mail_data", $mail_msgs, $a_temp_message);
    $msgs1 = str_replace("#mail_data", $msgs1, $a_temp_message);
    curl_mail($msgs,$subject,$email_id,$comp_mails);
    curl_mail($msgs1,$subject,$e_mail,$comp_mails);
     echo '<script>alert("Thanks for Scheduling Demo, we will keep in touch on scheduled time. Team-Borg Suite");</script>';
    echo '<script>window.location="schedule_demo.php";</script>';
}    
?>
  </head>
  <body class="hold-transition login-page" style="background: #fff;">
    <div class="login-box">
        <div class="login-logo" style="background: #f9f9f9;"><a href="#">&nbsp;</a>
          <!--<a href="#"><img src="Goodpick-full logo.png" /></a>-->
          <!--<a href="#" style="text-transform: uppercase; font-size: 30px;color: #3c8dbc; font-weight: 600">Welcome Borg Software</a>-->
      </div><!-- /.login-logo -->
      <div class="login-box-body" style="    background: #f9f9f9;">
          <p class="login-box-msg"  style="text-transform: uppercase;color: #3c8dbc;font-size: 21px; ">Schedule Demo To Borg Suite </p>
         <form   role="form" action="#" method="POST">
        <!--<form action="../../index2.html" method="post">-->
            
            <div class="form-group has-feedback">
              <input type="email" class="form-control" name="email_id" placeholder="Email ID"  required="">
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
              <input type="text" class="form-control" maxlength="12" minlength="10"  onkeypress="return isNumber(event)" name="mobile_no" placeholder="Mobile No"  required="">
                <span class="glyphicon glyphicon-phone form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
              <input type="text" class="form-control" id="demo_date" name="demo_date" value="<?php echo date('Y-m-d'); ?>" placeholder="Demo Date"  required="">
                <span class="glyphicon glyphicon-calendar form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <select name="demo_time" class="form-control" required="">
                    <option value="">Please Select Best Time </option>
                    <option value="09:00 AM">09:00 AM</option><option value="10:00 AM">10:00 AM</option><option value="11:00 AM">11:00 AM</option><option value="12:00 PM">12:00 PM</option><option value="01:00 PM">01:00 PM</option><option value="02:00 PM">02:00 PM</option><option value="03:00 PM">03:00 PM</option><option value="04:00 PM">04:00 PM</option><option value="05:00 PM">05:00 PM</option><option value="06:00 PM">06:00 PM</option><option value="07:00 PM">07:00 PM</option></select>
               
            </div>
          <div class="row">
              <div class="col-xs-7">&nbsp;
            </div><!-- /.col --> 
            <div class="col-xs-5">
                <!--<input type="submit" class="btn btn-primary btn-block no-border-radius" value="Login">-->
              <button type="submit" id="sendsms" name="submit" class="btn btn-primary btn-block btn-flat">Schedule Demo</button>
            </div><!-- /.col -->
          </div>
       

        <div class="social-auth-links text-right">
             
          </form>   
        </div> 
        <!--/.social-auth-links--> 
        <div class="col-md-4 col-xs-4 col-sm-4 ">
             <a href="https://app.goodpickborg.com/" class="btn btn-primary btn-block btn-flat">Sign In</a>
        </div>
        <a href="#" class="text-right"><p style="font-size: 16px;" >&nbsp;</p></a>

        <!--<a href="#">I forgot my password</a><br>-->
        
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- jQuery 2.1.4 -->
    <link rel="stylesheet" href="<?php echo $page_url; ?>/datepicker/jquery.datepick.css">
    <script src="<?php echo $page_url; ?>/js/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo $page_url; ?>/bootstrap/js/bootstrap.min.js"></script> 
    <script src="<?php echo $page_url; ?>/js/icheck.min.js"></script>
     <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script> 
    <script src="<?php echo $page_url; ?>/datepicker/jquery.plugin.js"></script>
    <script src="<?php echo $page_url; ?>/datepicker/jquery.datepick.js"></script>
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
      $(document).ready(function () {
     
$('#demo_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#demo_date').datepick(); 

});
    </script>
  </body>
</html>
