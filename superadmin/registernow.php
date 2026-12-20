<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	 <div class="container">
		
	 	
             <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">New Account</div>
                    <div class="panel-body">
                        <form role="form" method="post" action="register.php?p=1">
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="Company Name"  type="text" name="company" id="company" required>
                                    <span class="glyphicon glyphicon-briefcase form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" type="text" name="name" id="name"  placeholder="Contact Person Name" required>
                                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                    </div>
                                </div>
                              </div>
                          
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="User ID" name="userid" id="userid" type="text" pattern="[A-Za-z0-9\S]{1,25}" >
                                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" placeholder="Password" type="password" name="password" id="password" required>
                                      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                                    </div>
                                </div>
                              </div>
                              
                              
                              <div class="row">
                                <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                  <div class="form-group has-feedback">
                                    <input class="form-control" placeholder="Contact No" name="contact" id="contact" pattern="[0-9]{10}" maxlength="10" title="Enter 10 digit mobile No." type="tel" required>
                                    <span class="glyphicon glyphicon-earphone form-control-feedback"></span>
                                  </div>
                                </div>
                              
                                <div class="form-group col-xs-5 col-sm-5 col-md-5">
                                    <div class="form-group has-feedback">
                                      <input class="form-control" placeholder="Email" type="email" name="mail" id="mail" value="" required>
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
            </div>
      </div>
        <div class="container">
		
	 	
            
            <div class="col-md-12">
                 
            </div>
        </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html> 

<?php
}
	 ?>


