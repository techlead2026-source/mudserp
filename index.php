<script type="text/javascript">
  //window.location.assign('https://borgerp.com/login.html');
</script>

 <?php 



            require_once('./config.php');
            $main_url=array('mudserp.co.in');

//            echo "KKR";
              $visited_url=$_SERVER['HTTP_HOST'];
//             echo "<br>KKR<br>";
            $accept_url='';
//            $bg=1;
            if(in_array($visited_url,$main_url))
            { 
                  $url_red = "https://".$_SERVER['HTTP_HOST'].'/';
//                  echo "<br>KKR INDIA<br>";
                  if($c_base_url_live == $url_red){
                      $page_url_live;
                      $url_red;
//                      echo "Done";
                  } else{ 
//                      echo "Error";
                     echo "<script> location.href='$url_red'; </script>";        exit;  
                  }
//                   echo "<br>KKR INDIA";
                
                $accept_url="user-agreement-Borg-suite.pdf";
            }
            else
            { 
                $query="select terms from partners where url='". $visited_url  ."'";
                $result=  mysql_query($query, $db) or die (mysql_error($db));;   
                $row=mysql_fetch_assoc($result);
                $accept_url=$row['terms'];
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
     <?php $page_url = $page_url_live; //"https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/blue.css">
    <!--<link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">--> 
    <!-- iCheck -->
    <!--<link rel="stylesheet" href="../../plugins/iCheck/square/blue.css">-->

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    
  </head>
  

  
  <body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo"><a href="#">&nbsp;</a>
          <!--<a href="#"><img src="Goodpick-full logo.png" /></a>-->
          <!--<a href="#" style="text-transform: uppercase; font-size: 30px;color: #3c8dbc; font-weight: 600">Welcome Borg Software</a>-->
      </div><!-- /.login-logo -->
      <div class="login-box-body">
          <p class="login-box-msg"  style="text-transform: uppercase;color: #3c8dbc; ">Enter Valid Login Details </p>
         <form   role="form" action="login.php" method="POST">
        <!--<form action="../../index2.html" method="post">-->
          <div class="form-group has-feedback">
            <input type="text"  name="loginname" class="form-control" placeholder="User Id">
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
              <input type="password" class="form-control" name="password" placeholder="Password">
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-8">
              <div class="checkbox icheck">
                <label>
                  <input type="checkbox"> Remember Me
                </label>
              </div>
               
            </div><!-- /.col -->
            <div class="col-xs-4">
                <!--<input type="submit" class="btn btn-primary btn-block no-border-radius" value="Login">-->
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div><!-- /.col -->
          </div>
       
        
        
        <div class="social-auth-links text-right">
              <div class="checkbox icheck">
                <label>
                  <input type="checkbox" checked="" required="" /> 
                </label><a href="<?php echo $accept_url ; ?>" target="_blank"> <p style="font-size: 16px; display: inline-block"> I Agree with Terms of Service</p></a>
        </div>
          </form>   
          <!--<p>- OR -</p>-->
          <!--<a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using Facebook</a>-->
          <!--<a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using Google+</a>-->
       
        </div> 
        <!--/.social-auth-links--> 
       
        <a href="forgot_password.php" class="text-right"><p style="font-size: 16px;">Forgot Password?</p></a>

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
