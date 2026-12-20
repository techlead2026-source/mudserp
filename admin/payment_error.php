<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  }
                  
               
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


    

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
		  <li><a href="#">Buy License</a></li>
			<li class="active">Payment Error</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Payment Error</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Payment Error
                        </div>
                          
                      </div>
                      <div class="portlet-body form">
                        <div id="content">
                          <div class="ptxt">Thank You ! <br>
              Your payment has not been successfully received with the following details. Please quote your transaction reference number for any queries relating to this request. </div>
                      
                          <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                          <tr><td class="boxhead" style="color: #333333;"><div>Transaction Acknowledgment</div></td></tr>
                          <tr><td class="boxbg">
                              <table cellpadding="0" cellspacing="0" border="0" id="tb_detail" class="table table-hover">
                                   <tr>
                                          <td>Transaction Status</td>  <td></td>
                                          <td><strong class="text-danger">Failed</strong></td>
                                      </tr>
                                      
                                      <tr>
                                          <td>Transaction Date and Time</td>  <td></td>
                                          <td><?=date('d M,Y');?></td>
                                      </tr>
                                      
                                      
                                      <tr>
                                          <td>Payment Mode</td>  <td></td>
                                          <td>Online Payment</td>
                                      </tr> 
                                                                                  
                              </table>
                          </td></tr>         
                          <hr/>
              <tr><td height="19px" border="10%" class="boxbottomnote">       <p align="left"><strong>Please Note:-</strong></p>
              <p style=" font-family:inherit; font-size:inherit; text-align:justify">Successful payments will normally take 2 working days (excluding Saturdays & Sundays) to get credited into your account depending on time taken by your Bank to process the payment.</p>
              </td></tr>
                          
                          
                          
                        </tr>            
                      </table>
                      </div>
                      </div>  
                        
                      </div>
                    </div>
                  </div>
                </div>
              
            </div>
           
		  </div>
        </section>
      </div>
 <?php include_once("footer.php"); ?>
      
      