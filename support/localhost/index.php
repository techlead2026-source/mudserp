<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sample - Bootstrap Template</title>

    <!-- Bootstrap -->
    <link href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans+Condensed:300,300italic|Raleway:400,500,600' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/font-awesome.css">
    <link rel="stylesheet" href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/owl.carousel.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/owl.theme.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/owl.transitions.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $_SERVER['HTTP_HOST']; ?>/css/owl.carousel.css"/>
    <!--custom css-->
    <link rel="stylesheet" type="text/css" href="<?php echo $_SERVER['HTTP_HOST']; ?>/style.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body onload="Background()">
    <header class="logo">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center">
                <img src="img/logo.png" class="img-responsive">
              </div>
            </div>
          </div>
    </header>
    <section class="login-page">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center">
                <div class="login-area">
                  <h3>Sign in for Support</h3>
                  <div class="form-area">
                    <form role="form" action="login.php" method="POST">
                      <div class="username">
                        <i class="fa fa-user"></i>
                        <input name="loginname" type="email" placeholder="Email ID" required>
                      </div>
                      <div class="password">
                        <i class="fa fa-key"></i>
                        <input name="password" type="password" placeholder="Password" required>
                      </div>
                      <div class="rember-alt text-left">
                        <input type="checkbox" > Remember Me
                      </div>
                      <div class="click-btn">
                        <p><input type="submit" class="btn btn-info" value="Login"></p>
						
                      </div>
                    </form>
                  </div>
                </div>
                <p class="form-btn-meassage">
                    <a href="">Forgot your password?</a>
                  </p>
              </div>
            </div>
          </div>
    </section>
    <footer class="main-footer">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center">
                <p>&copy; Copyright 2015- <?php echo $_SERVER['HTTP_HOST']; ?>.All Rights Reserved. </p>
              </div>
            </div>
          </div>
    </footer>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery-1.11.3.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="<?php echo $_SERVER['HTTP_HOST']; ?>/js/bootstrap.min.js"></script>
    <script>
    var images = ['img/banner2.jpg', 'img/banner3.jpg'];
var i = 0;

setInterval(function(){
    $('body').css('background-image', function() {
        if (i >= images.length) {
            i=0;
        }
        return 'url(' + images[i++] + ')'; 
    });
}, 5000);


    </script>
  </body>
</html>