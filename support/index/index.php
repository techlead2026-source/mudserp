<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?php echo $_SERVER['HTTP_HOST']; ?> | Customer Login</title>  

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
     <!-- REVOLUTION SLIDER --> 
    <link rel="stylesheet" type="text/css" href="index/js/revolutionslider/css/fullwidth.css" media="screen" />
    <link rel="stylesheet" type="text/css" href="index/js/revolutionslider/rs-plugin/css/settings.css" media="screen" />
    <!--google font-->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600|Raleway:100,200,300,400,600|Montserrat' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="index/css/font-awesome.css">
    <!--custom css-->
    <link rel="stylesheet" type="text/css" href="index/style.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <div class="wrapper">
      <div class="container-fluid">
        <div class="row">
          <div class="login-box">
            <div class="logo-info text-center">
              <!--<h1 class="logo-title">Edu.usmerp</h1> -->
              <!------------------------------
                *Begin code for company logo
                -------------------------------->

<?php
                 require_once('./config.php');
    
     $check = mysql_query("SELECT company_id FROM user_support WHERE url like '".$_SERVER['HTTP_HOST']."'");
 $cnt=  mysql_num_rows($check);
 if ($cnt>0)
 {
     $row=  mysql_fetch_assoc($check);
     $filename=$_SERVER['DOCUMENT_ROOT'].'./images/logo'.$row['company_id'].'.png';
  //echo $filename;
     if (file_exists($filename))
     {
      echo '<img src="./images/logo'.$row['company_id'].'.png" style="width:250px;" class="img-responsive">';
     }
     else
     {
    $title=$_SERVER['HTTP_HOST'];
    if(strlen($title)<=20)
  {
         echo "<h1 class='logo-title'>".$_SERVER['HTTP_HOST']."</h1>"; 
  }
  else
  {
    echo "<h1 class='logo-title''>".$_SERVER['HTTP_HOST']."</h1>";

  }        
     }
 }
    else
    {
    $title=$_SERVER['HTTP_HOST'];
    if(strlen($title)<=20)
  {
   echo "<h1 class='logo-title'>".$_SERVER['HTTP_HOST']."</h1>";
      }
  else
  {
    echo "<h1 class='logo-title'>".$_SERVER['HTTP_HOST']."</h1>";

  }  


  }
  ?>
    <!------------------------------
    *End code for company logo
    -------------------------------->
                <!--<img src="img/logo.png" class="img-responsive">-->
            </div>
            <div class="login-header">
              <h3 class="head-tag">Login Here</h3>
            </div>
            <div class="login-form">
              <form class="login-form-info"  role="form" action="login.php" method="POST">
                <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><i class="fa fa-user"></i></span>
                    <input  name="loginname" type="email" placeholder="Email ID" class="form-control no-border-radius" aria-describedby="basic-addon1" required="required">
                  </div>
                </div>
                <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><i class="fa fa-key"></i></span>
                    <input name="password" type="password" placeholder="Password" class="form-control no-border-radius" aria-describedby="basic-addon1" required="required">
                  </div>
                </div>
                <div class="rem-pass">
                  <ul>
                    <li><span>Remember me</span><input type="checkbox"></li>
                    <!--<li><a href="">Forgot Your Password?</a></li> -->
                  </ul>
                </div>
                <div class="form-action">
                  <!--<a href="#" class="btn btn-primary btn-block no-border-radius">Login</a>-->
                  <input type="submit" class="btn btn-primary btn-block no-border-radius" value="Login">
                </div>
              </form>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="index/js/jquery-1.11.3.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="index/js/bootstrap.min.js"></script>
  <script>
    $(function() {
      $('#slides').slidesjs({
        width: 940,
        height: 528,
        navigation: false
      });
      });
  </script>
  </body>
</html>