<?php
require_once('./config.php');

if(!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] != true){
    header("Location: reset_pwd.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $new_password     = trim($_POST['new_password']);
$confirm_password = trim($_POST['confirm_password']);

if($new_password == "" || $confirm_password == ""){

    echo "<script>alert('Please fill all fields.');</script>";

}elseif($new_password != $confirm_password){

    echo "<script>alert('Passwords do not match.');</script>";

}else{
	
	 $userid = mysql_real_escape_string($_SESSION['reset_user']);
	$qry_sel = "select * from user where userid='$userid' and company_id='527'";
	$rs_sel = mysql_query($qry_sel);
	$row_sel = mysql_fetch_assoc($rs_sel);
	

   

    $plain_password = mysql_real_escape_string($new_password);
    $enc_password   = md5($new_password);

    $qry = "UPDATE user
            SET password = '$plain_password',
                enc_password = '$enc_password',reset_pwd='0'
            WHERE userid = '$userid'";

    if(mysql_query($qry)){
		
		   $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://rosapp.mudserp.co.in/admin/muds_user_update.php",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(array(
		'sno' => $row_sel['sno'],
            'userid'      => $userid,
            'password'    => $plain_password,
            'company_id'  => $row_sel['company_id'],
            'level'       => $row_sel['level'],
            'user_status' => $row_sel['user_status']
        )),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded'
        )
    ));

    $response = curl_exec($curl);

        unset($_SESSION['reset_otp']);
        unset($_SESSION['reset_user']);
        unset($_SESSION['otp_verified']);

        echo "<script>
                alert('Password updated successfully.');
                window.location='index.php';
              </script>";

    }else{

        echo "<script>alert('Unable to update password.');</script>";

    }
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
    <div class="login-logo" style="font-size:22px;padding-top:10px;">
        <b>Reset Password</b>
    </div>

    <div class="login-box-body">

        <p class="login-box-msg">
            Enter your new password.
        </p>

        <form method="post">

            <div class="form-group has-feedback">
    <label>New Password</label>
    <input type="password"
           id="new_password"
           name="new_password"
           class="form-control"
           placeholder="Enter New Password"
           required>
		   <span class="input-group-btn">
            <button class="btn btn-default" type="button" onclick="togglePassword('new_password', this)">
                <i class="fa fa-eye"></i>
            </button>
        </span>


</div>

<div id="passwordRules" style="margin-top:-10px;margin-bottom:15px;font-size:13px;">
    <div id="len" style="color:red;">✖ Minimum 8 characters</div>
    <div id="upper" style="color:red;">✖ At least 1 Uppercase Letter</div>
    <div id="lower" style="color:red;">✖ At least 1 Lowercase Letter</div>
    <div id="number" style="color:red;">✖ At least 1 Number</div>
    <div id="special" style="color:red;">✖ At least 1 Special Character</div>
</div>

<div class="form-group has-feedback">
    <label>Confirm Password</label>
    <input type="password"
           id="confirm_password"
           name="confirm_password"
           class="form-control"
           placeholder="Confirm New Password"
           required>

   <span class="input-group-btn">
            <button class="btn btn-default" type="button" onclick="togglePassword('confirm_password', this)">
                <i class="fa fa-eye"></i>
            </button>
        </span>
</div>

<div id="matchMsg" style="font-size:13px;margin-top:-10px;margin-bottom:15px;"></div>

<button type="submit"
        id="submitBtn"
        name="submit"
        class="btn btn-primary btn-block btn-flat"
        disabled>
    Update Password
</button>

         

        </form>
		
		<script>
var password = document.getElementById("new_password");
var confirmPassword = document.getElementById("confirm_password");
var submitBtn = document.getElementById("submitBtn");

function validatePassword(){

    var pass = password.value;

    var len = pass.length >= 8;
    var upper = /[A-Z]/.test(pass);
    var lower = /[a-z]/.test(pass);
    var number = /[0-9]/.test(pass);
    var special = /[!@#$%^&*(),.?":{}|<>_\-+=\\\/[\]~`]/.test(pass);

    setStatus("len", len);
    setStatus("upper", upper);
    setStatus("lower", lower);
    setStatus("number", number);
    setStatus("special", special);

    validateMatch();

    submitBtn.disabled = !(len && upper && lower && number && special && pass == confirmPassword.value);
}

function validateMatch(){

    var msg = document.getElementById("matchMsg");

    if(confirmPassword.value==""){
        msg.innerHTML="";
        return;
    }

    if(password.value == confirmPassword.value){
        msg.style.color="green";
        msg.innerHTML="✔ Passwords Match";
    }else{
        msg.style.color="red";
        msg.innerHTML="✖ Passwords Do Not Match";
    }
}

function setStatus(id, valid){

    var el=document.getElementById(id);

    if(valid){
        el.style.color="green";
        el.innerHTML="✔ "+el.innerHTML.substring(2);
    }else{
        el.style.color="red";
        el.innerHTML="✖ "+el.innerHTML.substring(2);
    }
}

password.addEventListener("keyup",validatePassword);
confirmPassword.addEventListener("keyup",validatePassword);
</script>

<script>
function togglePassword(fieldId, btn){

    var input = document.getElementById(fieldId);
    var icon = btn.querySelector("i");

    if(input.type === "password"){
        input.type = "text";
        icon.className = "fa fa-eye-slash";
    }else{
        input.type = "password";
        icon.className = "fa fa-eye";
    }
}
</script>

    </div>
</div>
  </body>
</html>
