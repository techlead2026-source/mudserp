

 <?php 



require_once('./config.php');




if(!isset($_SESSION['reset_otp'])){
    header("Location: reset_pwd.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $otp = trim($_POST['otp']);

    if($otp == $_SESSION['reset_otp']){

        $_SESSION['otp_verified'] = true;

        header("Location: update_password.php");
        exit;

    }else{

        echo "<script>alert('Invalid OTP');</script>";

    }
}
?>
           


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
    

    

     <?php $page_url = $page_url_live; //"https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/blue.css">

    
  </head>
  

  
  <body class="hold-transition login-page">
    <div class="login-box">


        <form action="" method="post">

           <div class="login-box">
    <div class="login-logo" style="font-size:22px;padding-top:10px;">
        <b>OTP Verification</b>
    </div>

    <div class="login-box-body">
        <p class="login-box-msg" style="font-size:18px;">
            Please enter the OTP sent to your registered Email
        </p>

        <form action="" method="post">

            <div class="form-group has-feedback">
                <label>Enter OTP</label>
                <input type="text"
                       class="form-control"
                       name="otp"
                       maxlength="6"
                       placeholder="Enter 6 Digit OTP"
                       required>

                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <button type="submit"
                            name="submit"
                            class="btn btn-primary btn-block btn-flat">
                        Verify OTP
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

        </form>
    </div>
</div>


  </body>
</html>
