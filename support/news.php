<!DOCTYPE html>
<?php
require('chklogin.php');
 if ($val==1)
     {  
         
?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header1.php'); ?>
    <?php include_once('submenu.php'); ?>
      
      <!-- update profile -->
      <?php
      if (isset($_POST['submit']))
         {
            $qry_update="update customer set contact='".mysql_real_escape_string($_POST['contact'])."' ,userid='".mysql_real_escape_string($_POST['name'])."', password='".mysql_real_escape_string($_POST['password'])."',address='".mysql_real_escape_string($_POST['address'])."' where sno='".$row_name['sno']."' and company='".$_SESSION['company']."'";
            $rstrans = $conn->query($qry_update);
            print'<script>alert ("Updated Successfully");window.location="dashboard.php"</script>'; 
            
         }
      
      ?>
      
      <div id="page-content-wrapper" style="min-height: 490px;">
	<div class="container">
    <div class="row">
        <!--
        <div class="col-md-3 pull-md-left sidebar">
                    <div menuItemName="Client Details" class="panel panel-default">
        <div class="panel-heading1">
            <h3 class="panel-title">
                <i class="fa fa-user"></i>&nbsp; Your Info
                            </h3>
        </div>
            <div class="panel-body" style="font-size: 12px;">
                <p><strong></strong><br/><strong></strong><br/><strong></strong></p><p><pre></pre></p>
            </div>
            <div class="panel-footer1 clearfix">
                    <a href="" class="btn btn-success btn-sm btn-block" data-toggle="modal" data-target="#updateModal">
        <i class="fa fa-pencil"></i> Update
    </a>
            </div>
            </div>
    
            </div>-->
        
        <!-- side calenderer -->
        <div class="col-md-3 pull-md-left sidebar">
                    <div menuitemname="Announcements Months" class="panel panel-default hidden-sm hidden-xs">
        <div class="panel-heading">
            <h3 class="panel-title">
                <i class="fa fa-calendar"></i>&nbsp;                By Month
                            </h3>
        </div>
                            <div class="list-group">
                                                            <a menuitemname="Sep 2015" href="#" class="list-group-item" id="Primary_Sidebar-Announcements_Months-Sep_2015">
                                                        Sep 2015
                                                    </a>
                                                                                <a menuitemname="Jul 2015" href="#" class="list-group-item" id="Primary_Sidebar-Announcements_Months-Jul_2015">
                                                        Jul 2015
                                                    </a>
                                                                                <a menuitemname="Apr 2015" href="#" class="list-group-item" id="Primary_Sidebar-Announcements_Months-Apr_2015">
                                                        Apr 2015
                                                    </a>
                                                                                <a menuitemname="Older" href="announcements.php?view=older" class="list-group-item" id="Primary_Sidebar-Announcements_Months-Older">
                                                        Older Announcements...
                                                    </a>
                                                                                
                                                </div>
                    </div>
            
        <div class="panel hidden-lg hidden-md panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-calendar"></i>&nbsp;                    By Month
                                    </h3>
            </div>
            </div>
    
            </div>
        
        <!-- /side calendar -->
        
        
        
        <div class="col-sm-9 col-md-9">
            <h1>News <small>All the latest from <?php echo $_SESSION['company']; ?></small></h1>
            <ol class="breadcrumb">
                <li><a href="index.php?p=1">Dashboard</a></li>
                <li class="active">News</li>
            </ol>
            
           
            

        </div><!-- /.main-content -->
      
            
        </div>
                
    </div>
</div>	
    
      
<!-- Modal for profile update -->
<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Update your profile</h4>
      </div>
      <div class="modal-body">
        <!-- form code starts -->
	
		<div class="panel-body">
                    <form role="form" method="post" action="dashboard.php">
			    			
			<div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Company Name</label>
                        <input type="text" name="company" value="<?php echo $row_name['name']; ?>" readonly="true" class="form-control input-sm" placeholder="Company Name" required>
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Contact Person Name</label>
			<input type="text" name="name" value="<?php echo $row_name['userid']; ?>" class="form-control input-sm" required>
			</div>
			</div>
							
			<div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Email ID</label>
                        <input type="email" name="email" value="<?php echo $row_name['email']; ?>" readonly="true" class="form-control input-sm">
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Password</label>
			<input type="password" name="password" value="<?php echo $row_name['password']; ?>" class="form-control input-sm" placeholder="Password" required>
			</div>
			</div>
			
                        <div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Contact No</label>
			<input type="text" name="contact" pattern="[0-9]{10}" maxlength="10" title="Enter 10 digit mobile No." value="<?php echo $row_name['contact']; ?>" class="form-control input-sm" placeholder="Contact No" required>									
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Address</label>
                        <textarea name="address" class="form-control input-sm" required><?php echo $row_name['address']; ?>                         </textarea>
			</div> 
			</div>						
			<div class="row">
			<div class="form-group col-xs-3 col-md-offset-3">			    			
			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
			</div>
									
			<div class="form-group col-xs-3">
			<input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">
			</div>
			</div>
			</form>
		</div>
		
		<!--form code ends-->
		
				
      </div>
      <div class="modal-footer">
        
      </div>
    </div>
  </div>
  </div>
									<!-- Modal Ends -->
      
    <?php include_once('footer.php'); ?>
  </div>
  </body>
</html>
<?php
}
?>