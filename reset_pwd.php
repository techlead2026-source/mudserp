

 <?php 



require_once('./config.php');
$userid = '';
if (isset($_GET['u'])) {
    $userid = base64_decode(urldecode($_GET['u']));
}

if(isset($_POST['submit'])){
	

    $userid = mysql_real_escape_string($_POST['userid']);
    $email  = mysql_real_escape_string($_POST['email']);
   $mobile = preg_replace('/\D/', '', $_POST['mobile']);
$mobile = substr($mobile, -10);

$qry = "SELECT *
        FROM user
        WHERE userid = '$userid'
        AND email = '$email'";

    $rs = mysql_query($qry) or die(mysql_error());

    if(mysql_num_rows($rs) > 0){

        // Details verified
        $otp = rand(100000,999999);

        $_SESSION['reset_otp']  = $otp;
        $_SESSION['reset_user'] = $userid;
		
		
		$subject = "Password Reset Verification OTP";
$message = '
<html>
<head>
<style>
body{
    font-family:Arial,Helvetica,sans-serif;
    color:#333;
    line-height:1.6;
}
.box{
    max-width:600px;
    margin:auto;
    border:1px solid #ddd;
    padding:25px;
}
.otp{
    font-size:32px;
    font-weight:bold;
    color:#0d6efd;
    text-align:center;
    letter-spacing:5px;
    background:#f5f5f5;
    padding:15px;
    margin:20px 0;
    border-radius:5px;
}
.note{
    background:#fff8e5;
    border-left:4px solid #f0ad4e;
    padding:12px;
    margin-top:20px;
}
</style>
</head>
<body>

<div class="box">

<h2>Password Reset Verification</h2>

<p>Dear User,</p>

<p>We received a request to reset the password for your account.</p>

<p>Please use the following One-Time Password (OTP) to verify your identity:</p>

<div class="otp">'.$otp.'</div>

<p><strong>Important:</strong></p>

<ul>
<li>This OTP is valid for <strong>10 minutes</strong>.</li>
<li>This OTP can be used only once.</li>
<li>Please do not share this OTP with anyone.</li>
</ul>

<div class="note">
If you did not request a password reset, you can safely ignore this email. No changes will be made to your account.
</div>

<br>

<p>Regards,<br>
<strong>Support Team</strong></p>

</div>

</body>
</html>';

			$from_email = 'customercare@muds.co.in';
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_reset_pwd_otp SET user_id = '$userid' ,date = '".$created_date."', type = 'Password Reset' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));

        // Yahan OTP email/SMS bhejna hai

        echo "<script>window.location.href='verify_otp.php'</script>";
        exit;

    }else{

          echo "<script>alert('Invalid User ID, Email or Mobile Number.');</script>";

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

      <div class="login-box">
    <div class="login-logo" style="font-size:22px;padding-top:10px;">
        <b>Reset Password Verification</b>
    </div>

    <div class="login-box-body">
        <p class="login-box-msg" style="font-size:18px;">
            Please verify your details before resetting your password.
        </p>



        <form action="" method="post">

            <div class="form-group has-feedback">
                <label>User ID</label>
                <input type="text" class="form-control" name="userid"
                       value="<?php echo htmlspecialchars($userid); ?>" readonly>
                <span class="glyphicon glyphicon-user form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
                <label>Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter Registered Email" required>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>

            <!--<div class="form-group has-feedback">
                <label>Mobile Number</label>
                <input type="text" class="form-control" name="mobile" placeholder="Enter Registered Mobile Number" maxlength="10" required>
                <span class="glyphicon glyphicon-phone form-control-feedback"></span>
            </div>-->

            <div class="row">
                <div class="col-xs-12">
                    <button type="submit" name="submit" class="btn btn-primary btn-block btn-flat">
                        Verify Details
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>


  </body>
</html>
