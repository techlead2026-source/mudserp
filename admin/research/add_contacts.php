<?php


include_once('chklogin.php');


if ($val==1)
    {

    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 
   <!-- Content Wrapper. Contains page content -->
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Add Contacts</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Contacts</h1>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                    <!--add user contact form starts here-->
 

        <div class="col-md-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> Add Customer
              </div>
            </div>
            <div class="portlet-body form">			 			  
                <form class="horizontal-form" action="contacts_store.php" id="addUser" method="post">
                    <div class="form-body">
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Investor First Name</label>
                                  <input  type="text" class="form-control " name="invester_first_name" value="" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Investor Middle Name</label>
                                   <input class="form-control " name="invester_middle_name" type="text" value="" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Investor Last Name</label>
                                   <input class="form-control " name="invester_last_name" type="text"  value="" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Father/Husband First Name</label>
                                  <input class="form-control " name="fh_first_name" type="text" value="" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Father/Husband Middle Name</label>
                                  <input class="form-control " type="text" name="fh_middle_name" value="" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Father/Husband Last Name</label>
                                   <input class="form-control " type="text" name="fh_last_name" value="" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Address</label>
                                  <input class="form-control " type="text" name="address" value="" placeholder="address" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Country</label>
                                  <input class="form-control " type="text" name="country" value="" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">State</label>
                                  <input class="form-control " type="text" name="state" value="" required>
                                </div>
                              </div>

                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">District</label>
                                  <input class="form-control " type="text" name="district" value="" >
                                </div>
                              </div>
                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Pin Code</label>
                                  <input class="form-control " type="text" name="pin_code" value="" >
                                </div>
                              </div>
                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Folio Number</label>
                                  <input class="form-control " type="text" name="follio_no" value="" >
                                </div>
                              </div>
                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">DP Id-Client Id-Account Number</label>
                                  <input class="form-control " type="text" name="account_no" value="" >
                                    
                                </div>
                              </div>





                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Number of shares</label>
                                  <input class="form-control " type="text" name="no_of_shares" value="" >
                                  
                                </div>

                              </div>

                                 <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company Name</label>
                                  <input class="form-control " type="text" name="company_name" value="" >
                                    
                                </div>
                              </div>

                            </div>
                          </div>





                              



                                
                  <div class="form-actions left">       
                      <input type="hidden" name="p" value="1"/>
                    <button class="btn blue" type="submit" name="update_customer">Add customer</button>
                  </div>
              </form>
	
        </div>
        </div>
    </div>




                          
                    <!--add user contact form starts here-->
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
       <script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>
