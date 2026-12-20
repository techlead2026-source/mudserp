<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $_SERVER['HTTP_HOST']; ?> | Forgot Password</title>  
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
        if(empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] == "off"){
           $page_url = 'https://' . $_SERVER['HTTP_HOST']."/admin";  
       }
       else{
           $page_url = 'http://' . $_SERVER['HTTP_HOST']."/admin";
       }
    ?>  
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/blue.css">
 
  </head>
  <body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo"><a href="#">&nbsp;</a>
          <!--<a href="#"><img src="Goodpick-full logo.png" /></a>-->
          <!--<a href="#" style="text-transform: uppercase; font-size: 30px;color: #3c8dbc; font-weight: 600">Welcome Borg Software</a>-->
      </div><!-- /.login-logo -->
      <div class="login-box-body">
          <p class="login-box-msg"  style="">Please Enter Your Registered Email & Mobile Number  </p>
         <form   role="form" action="send_password.php" method="POST">
        <!--<form action="../../index2.html" method="post">-->
          <div class="form-group has-feedback">
            <input type="text"  name="emailid" class="form-control" placeholder="Email ID">
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
              <input type="text" class="form-control" name="phone" placeholder="Phone Number">
            <span class="glyphicon glyphicon-phone form-control-feedback"></span>
          </div>
          <div class="row">             
            <div class="col-xs-4">
                <a href="/" class="btn btn-default btn-block btn-flat">Cancel</a>
            </div><!-- /.col -->
            <div class="col-xs-4">&nbsp;</div>
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Get Password</button>
            </div><!-- /.col -->
          </div>
        </form>

        <div class="social-auth-links text-center">
          <!--<p>- OR -</p>-->
          <!--<a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using Facebook</a>-->
          <!--<a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using Google+</a>-->
        </div> 
        <!--/.social-auth-links--> 
 
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <script src="admin/js/jQuery-2.1.4.min.js"></script>
    <script src="admin/bootstrap/js/bootstrap.min.js"></script> 
    <script src="admin/js/icheck.min.js"></script>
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
