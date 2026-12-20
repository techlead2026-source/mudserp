<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>USMERP - Bootstrap Template</title>

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
     <!-- REVOLUTION SLIDER --> 
    <link rel="stylesheet" type="text/css" href="js/revolutionslider/css/fullwidth.css" media="screen" />
    <link rel="stylesheet" type="text/css" href="js/revolutionslider/rs-plugin/css/settings.css" media="screen" />
    <!--google font-->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600|Raleway:100,200,300,400,600|Montserrat' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
    <!--custom css-->
    <link rel="stylesheet" type="text/css" href="style.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <!--header starts here-->
    <header id="main-header">
      <div class="container-fluid">
        <!--navigation starts here-->
        <nav id="main-navigation" class="navbar navbar-default">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#usmmenu">
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#"><img src="img/macrodel-logo.png" alt="USMERP-logo" width="200" height="50"></a>
          </div>
          <div class="collapse navbar-collapse navbar-right" id="usmmenu">
            <ul class="nav navbar-nav">
              <li class="active"><a href="#">Software</a></li>
              <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Case studies<i class="fa fa-angle-down"></i></a>
                <ul class="dropdown-menu">
                  <li><a href="#">Browse Case studies by Training Institutes</a></li>
                  <li><a href="#">Browse Case studies by Trading Companies</a></li>
                  <li><a href="#">Browse Case studies by IT & BPO companies</a></li>
                  <li><a href="#">Browse Case studies by Tour & Travel Business</a></li>
                  <li><a href="#">Browse Case studies by Financial Enterprises</a></li>
                  <li><a href="#">Browse Case studies by Chartered Accountants</a></li>
                  <li><a href="#">Browse Case studies by Real Estate Companies</a></li>
                  <li><a href="#">Browse Case studies by NGO</a></li>
                  <li><a href="#">Browse Case studies by Education Sector</a></li>
                </ul>
              </li>
              <li><a href="#">Testimonial</a></li>
              <li><a href="#">Pricing</a></li>
              <li><a href="#">Blogs</a></li>
              <li><a href="#">Tutorial</a></li>
              <li class="login-modal"><a class="login-btn" href="" data-toggle="modal" data-target="#login">Login</a>
                <!-- Modal -->
                <div class="modal fade" id="login" role="dialog">
                  <div class="modal-dialog">
                  
                    <!-- Modal content no 1-->
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title text-center form-title">Login</h4>
                      </div>
                      <div class="modal-body padtrbl">

                        <div class="login-box-body">
                          <p class="login-box-msg">Sign in to start your session</p>
                          <div class="form-group">
                            <form name="" method="post" action="login.php">
                              <div class="form-group has-feedback">
                                  <input class="form-control" placeholder="Username" name="loginname" type="text">
                                  <span class="glyphicon glyphicon-user form-control-feedback"></span>
                              </div>
                              <div class="form-group has-feedback">
                                  <input class="form-control" placeholder="Password" name="password" type="password">
                                  <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                              </div>
                              <div class="row">
                                  <div class="col-xs-12">
                                      <div class="checkbox icheck">
                                          <label>
                                            <input type="checkbox"> Remember Me
                                          </label>
                                      </div>
                                  </div>
                                  <div class="col-xs-12">
                                      <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
                                  </div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>
                    </div>
      
                  </div>
                </div>
              </li>
              <li><a class="free-btn" href="" data-toggle="modal" data-target="#trial">Free Trial</a>
                <!-- Modal -->
                <div class="modal fade" id="trial" role="dialog">
                  <div class="modal-dialog">
                  
                    <!-- Modal content 2-->
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title text-center form-title">Register here</h4>
                      </div>
                      <div class="modal-body">
                        <div class="panel-body">
                          <p class="login-box-msg">Sign up for free trial</p>
                          <form role="form" method="post" action="register.php?p=1">
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="Company Name" name="loginname" type="text">
                                    <span class="glyphicon glyphicon-briefcase form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" placeholder="Contact Person Name" name="loginname" type="text">
                                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                    </div>
                                </div>
                              </div>
                          
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="User ID" name="loginname" type="text">
                                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" placeholder="Password" name="loginname" type="password">
                                      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                                    </div>
                                </div>
                              </div>
                              
                              
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="Contact No" name="loginname" type="tel">
                                    <span class="glyphicon glyphicon-earphone form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" placeholder="Email" name="loginname" type="email">
                                      <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                                    </div>
                                </div>
                              </div> 
                              
                          <div class="row">
                          <div class="form-group col-xs-3 col-md-offset-3">               
                            <input name="reset" value="Reset" class="btn btn-primary btn-block btn-flat" type="reset">
                          </div>
                              
                            <div class="form-group col-xs-3">
                            <input name="submit_pre" value="Submit" class="btn btn-primary btn-block btn-flat" type="submit">
                          </div>
                          </div>
                          </form>
            </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>
                    </div>
      
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
        <!--navigation ends here-->
      </div>
    </header>
    <!--/ header ends here-->
    <div class="clearfix"></div>
 
    <!-- Slider
    ======================================= -->  

    <div class="container_full">
        
        <div class="fullwidthbanner-container">
        
        <div class="fullwidthbanner">
            
                <ul>    
                                <!-- SLIDE 1 -->
                  <li data-transition="fade" data-slotamount="9" data-thumb="img/bg-1.jpg">
                    
                                    <img src="img/bg-1.jpg" alt="" />
                                    
                                    <div class="caption sfb" data-x="500" data-y="0" data-speed="900" data-start="900" data-easing="easeOutSine"><img src="img/bg-2.png" alt="" /></div>

                                    <div class="caption lft big_white"  data-x="10" data-y="120" data-speed="900" data-start="700" data-easing="easeOutExpo">Develop your small</div>
                                    
                    <div class="caption lfb big_white_two"  data-x="10" data-y="162" data-speed="900" data-start="1300" data-easing="easeOutExpo">business right</div>
                                    
                                    <div class="caption sfr stb large_text"  data-x="340" data-y="140" data-speed="900" data-start="2000" data-easing="easeOutExpo">WAY</div>
                                    
                                    <div class="caption lfb h_line"  data-x="10" data-y="220" data-speed="900" data-start="2200" data-easing="easeOutExpo"></div>
                                    
                                    <div class="caption lfb small_text"  data-x="10" data-y="241" data-speed="900" data-start="2700" data-easing="easeOutExpo">When an unknown printer took galley of type and scrambled it to make <br /> type dummy text ever since the specimen books.</div>
                                    
                                    <div class="caption lfb h_line"  data-x="10" data-y="320" data-speed="900" data-start="3000" data-easing="easeOutExpo"></div>
                                    
                                    <div class="caption lfb"  data-x="10" data-y="357" data-speed="900" data-start="3500" data-easing="easeOutExpo"><a href="#" class="button_slider">Read more <i class="fa fa-angle-right fa-lg"></i></a></div>
                                    
                                    <div class="caption sfb stb medium_text"  data-x="162" data-y="367" data-speed="900" data-start="3800" data-easing="easeOutExpo">or</div>
                                    
                                    <div class="caption lfb"  data-x="190" data-y="358" data-speed="900" data-start="4300" data-easing="easeOutExpo"><a href="#" class="button_slider_02">Buy Now! <i class="fa fa-angle-right fa-lg"></i></a></div>
                                   
                  </li>
                                
                                
                                <!-- SLIDE 2 -->
                  <li data-transition="slideleft" data-slotamount="9" data-thumb="img/bg-1.jpg">
                    
                                    <img src="img/bg-1.jpg" alt="" />
                                    
                                    <div class="caption sfb" data-x="500" data-y="0" data-speed="900" data-start="900" data-easing="easeOutSine"><img src="img/bg-2.png" alt="" /></div>

                                    <div class="caption lft big_white"  data-x="10" data-y="120" data-speed="900" data-start="700" data-easing="easeOutExpo">Tablet &amp; Mobile</div>
                                    
                    <div class="caption lfb big_white_two"  data-x="10" data-y="162" data-speed="900" data-start="1300" data-easing="easeOutExpo">Compatible</div>
                                    
                                    <div class="caption sfr stb large_text"  data-x="270" data-y="140" data-speed="900" data-start="2000" data-easing="easeOutExpo">Device</div>
                                    
                                    <div class="caption lfb h_line"  data-x="10" data-y="220" data-speed="900" data-start="2200" data-easing="easeOutExpo"></div>
                                    
                                    <div class="caption lfb small_text"  data-x="10" data-y="241" data-speed="900" data-start="2700" data-easing="easeOutExpo">When an unknown printer took galley of type and scrambled it to make <br /> type dummy text ever since the specimen books.</div>
                                    
                                    <div class="caption lfb h_line"  data-x="10" data-y="320" data-speed="900" data-start="3000" data-easing="easeOutExpo"></div>
                                    
                                    <div class="caption lfb"  data-x="10" data-y="357" data-speed="900" data-start="3500" data-easing="easeOutExpo"><a href="#" class="button_slider">Read more <i class="fa fa-angle-right fa-lg"></i></a></div>
                                    
                                    <div class="caption sfb stb medium_text"  data-x="162" data-y="367" data-speed="900" data-start="3800" data-easing="easeOutExpo">or</div>
                                    
                                    <div class="caption lfb"  data-x="190" data-y="358" data-speed="900" data-start="4300" data-easing="easeOutExpo"><a href="#" class="button_slider_02">Buy Now ! <i class="fa fa-angle-right fa-lg"></i></a></div>
                                   
                  </li>
                                
                                
                                <!-- SLIDE 3 -->
                  <li data-transition="papercut" data-slotamount="9" data-thumb="img/bg-1.jpg">
                    
                                    <img src="img/bg-1.jpg" alt="" />  

                                    <div class="caption lfb big_white"  data-x="0" data-y="200" data-speed="900" data-start="700" data-easing="easeOutExpo"><div class="display_text_center">Find the Benefits of Using USM ERP &amp; Recommended Highly</div></div>
                                    
                    <div class="caption lfb large_text"  data-x="0" data-y="270" data-speed="900" data-start="1300" data-easing="easeOutExpo"><div class="display_text_center">Build Smarter Stuff!</div></div>
          
                  </li>
                                  
                </ul>
                            
              </div>
                        
            </div>


    </div><!-- end slider -->

    <div class="clearfix"></div>
    <!--about starts-->
    <section id="about" class="section-padding">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-offset-3 col-md-6 col-md-offset-3">
            <div class="about-info">
              <div class="col-md-6">
                <div class="about-img">
                  <img src="img/about-img.jpg" class="img-circle" width="250" height="250">
                </div>
              </div>
              <div class="col-md-6">
                <div class="about-text pad15">
                  <div class="head-info">
                    <h2 class="wrap_about-title pad-bt15">5 Signs of Business Growth with USM</h2>
                    <ul class="abt-item">
                      <li>Integrated Digital Technology with all Modules(Accounts, Sales, Support & HR)</li>
                      <li>Business Automation</li>
                      <li>Integrated Communication</li>
                      <li>Customer & Team Connectivity</li>
                      <li>Cost effectiveness</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--about ends-->
    <!--benifits starts-->
    <section id="wrap-benifit" class="section-padding no-padding-top">
      <div class="container-fluid">
        <div class="row text-center">
          <div class="col-md-offset-2 col-md-8 col-md-offset-2">
            <div class="wrap-head section-padding">
              <h2>What does usmerp mean to you?</h2>
            </div>
            <div class="col-md-3">
              <div class="wrap-item">
                <div class="item-img">
                  <img src="img/Coins-100.png">
                </div>
                <h3 class="pad-bt15">Cost effective</h3>
                <p>This lorem ipsum demo paragraph this lorem ipsum demo paragraph this lorem ipsum demo paragraph.</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="wrap-item">
                <div class="item-img">
                  <img src="img/Good Quality-100.png">
                </div>
                <h3 class="pad-bt15">High Quality</h3>
                <p>This lorem ipsum demo paragraph this lorem ipsum demo paragraph this lorem ipsum demo paragraph.</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="wrap-item">
                <div class="item-img">
                  <img src="img/Checked User-100.png">
                </div>
                <h3 class="pad-bt15">User Friendly</h3>
                <p>This lorem ipsum demo paragraph this lorem ipsum demo paragraph this lorem ipsum demo paragraph.</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="wrap-item">
                <div class="item-img">
                  <img src="img/Security Checked-100.png">
                </div>
                <h3 class="pad-bt15">Secure</h3>
                <p>This lorem ipsum demo paragraph this lorem ipsum demo paragraph this lorem ipsum demo paragraph.</p>
              </div>
          </div>
        </div>
        </div>
      </div>
    </section>
    <!--testmonial info-->
    <section id="cta-2" class="section-padding">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-offset-3 col-md-6 col-md-offset-3 text-center">
            <h2 class="cta2-head">1st of its kind complete ERP solution for small businesses</h2>
            <p class="cta2-par">Manage & Track your end-to-end business processes and fuel growth with this world-class Accounting and ERP application designed and priced for small and Medium businesses.</p>
            <a href="#" class="btn btn-cta2">Start your free trial!<i class="fa fa-paper-plane-o"></i></a>
          </div>
        </div>
      </div>
    </section>
	<section id="intro-sec" class="section-padding">
		<div class="container">
      <div class="row">
        <div class="col-md-offset-2 col-md-8 col-md-offset-2">
          <div class="col-md-6">
          <div class="wrap_text">
            <div class="comment">
              <i class="fa fa-quote-left"></i>
              Before usmerp, we used 14 software to run our operations. Now everything is fully integrated
              <i class="fa fa-quote-right"></i>
            </div>
            <div class="name">
              Vivek Singh
            </div>
            <div class="degi">
              Macrodel
            </div>
          </div>
          </div>
          <div class="col-md-6">
          <div class="wrap_tran blue text-center">
            <h3 class="train-text">USM <span class="dis-block">Training/Certification</span></h3>
            <i class="fa fa-graduation-cap "></i>
          </div>
          <div class="wrap_blog blue text-center">
            <h2>USM Latest blogs</h2>
            <h3>Have A look!</h3>
            <a class="btn btn-deafult btn-yellow" href="#">Read More</a>
          </div>
          </div>
        </div>
      </div>
		</div>
	</section>
   <section id="footer-top" class="section-padding">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-offset-1 col-md-10 col-md-offset-1">
            <div class="col-md-4">
              <div class="usm-info">
                <div class="footer-head">
                  <h3>About</h3>
                </div>
                <img src="img/macrodel-logo.png" width="200">
                <p>USM drives all critical business operations effortlessly to stay at the forefront of evolving technologies.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="footer-head">
                <h3>QUICK LINKS</h3>
                <ul class="link-item">
                  <li><a href=""><i class="fa fa-circle"></i>Home</a></li>
                  <li><a href=""><i class="fa fa-circle"></i>Case studies</a></li>
                  <li><a href=""><i class="fa fa-circle"></i>Pricing</a></li>
                  <li><a href=""><i class="fa fa-circle"></i>Blog</a></li>
                  <li><a href=""><i class="fa fa-circle"></i>Tutorial</a></li>
                </ul>
              </div>
            </div>
            <div class="col-md-4">
              <div class="usm-start">
                <div class="footer-head">
                  <h3>Try the #1 Open Source ERP & CRM</h3>
                </div>
                <div class="input-btn">
                  <input type="text" placeholder="Your company name">
                  <button type="submit">Start now</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <footer class="footer-line">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 text-center">
            <p class="footer-par">&copy; Copyright 2016-usmerp.com. All Rights Reserved. </p>
          </div>
        </div>
      </div>
    </footer>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-1.11.3.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
    <!-- REVOLUTION SLIDER -->
    <script type="text/javascript" src="js/revolutionslider/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
    <!-- REVOLUTION SLIDER -->
    <script type="text/javascript">

      var tpj=jQuery;
      tpj.noConflict();

      tpj(document).ready(function() {

      if (tpj.fn.cssOriginal!=undefined)
        tpj.fn.css = tpj.fn.cssOriginal;

        var api = tpj('.fullwidthbanner').revolution(
          {
            delay:9000,
            startwidth:1170,
            startheight:500,

            onHoverStop:"on",           // Stop Banner Timet at Hover on Slide on/off

            thumbWidth:100,             // Thumb With and Height and Amount (only if navigation Tyope set to thumb !)
            thumbHeight:50,
            thumbAmount:3,

            hideThumbs:200,
            navigationType:"none",        // bullet, thumb, none
            navigationArrows:"solo",        // nexttobullets, solo (old name verticalcentered), none

            navigationStyle:"round",        // round,square,navbar,round-old,square-old,navbar-old, or any from the list in the docu (choose between 50+ different item), custom


            navigationHAlign:"center",        // Vertical Align top,center,bottom
            navigationVAlign:"bottom",          // Horizontal Align left,center,right
            navigationHOffset:30,
            navigationVOffset:-40,

            soloArrowLeftHalign:"left",
            soloArrowLeftValign:"center",
            soloArrowLeftHOffset:0,
            soloArrowLeftVOffset:0,

            soloArrowRightHalign:"right",
            soloArrowRightValign:"center",
            soloArrowRightHOffset:0,
            soloArrowRightVOffset:0,

            touchenabled:"on",            // Enable Swipe Function : on/off


            stopAtSlide:-1,             // Stop Timer if Slide "x" has been Reached. If stopAfterLoops set to 0, then it stops already in the first Loop at slide X which defined. -1 means do not stop at any slide. stopAfterLoops has no sinn in this case.
            stopAfterLoops:-1,            // Stop Timer if All slides has been played "x" times. IT will stop at THe slide which is defined via stopAtSlide:x, if set to -1 slide never stop automatic

            hideCaptionAtLimit:0,         // It Defines if a caption should be shown under a Screen Resolution ( Basod on The Width of Browser)
            hideAllCaptionAtLilmit:0,       // Hide all The Captions if Width of Browser is less then this value
            hideSliderAtLimit:0,          // Hide the whole slider, and stop also functions if Width of Browser is less than this value


            fullWidth:"on",

            shadow:0                //0 = no Shadow, 1,2,3 = 3 Different Art of Shadows -  (No Shadow in Fullwidth Version !)

          });

    });



    </script>
  </body>
</html>