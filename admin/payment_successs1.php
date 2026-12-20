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

    $order_id = $_GET['payid'];

   
    $qrytrans3p="select * from invoice_payment where order_id='".$order_id."'";
    $result3p=  mysql_query($qrytrans3p); 


    // print_r(mysql_fetch_array($result3p));

    while($row3p = mysql_fetch_array($result3p))
    {
        $contact_name = $row3p['contact_name'];
        $email = $row3p['email'];
        $mobile = $row3p['contact'];
    }

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li class="active">Payment Success</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Payment Success</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Payment Success
                        </div>
                          
                      </div>
                      <div class="portlet-body form">
                        <div id="content">
                          <div class="ptxt">Thank You ! <br>
              Your payment has been successfully received with the following details. Please quote your transaction reference number for any queries relating to this request. </div>
                      
                          <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                          <tr><td class="boxhead" style="color: #333333;"><div>Transaction Acknowledgment</div></td></tr>
                          <tr><td class="boxbg">
                              <table cellpadding="0" cellspacing="0" border="0" id="tb_detail" class="table table-hover">
                                   <tr>
                                          <td>Transaction Status</td>  <td></td>
                                          <td><strong class="text-success">Success</strong></td>
                                      </tr>
                                      <tr>
                                          <td>Tracking ID</td>  <td></td>
                                          <td><?=$_GET['order']?></td>
                                      </tr>
                                      <tr>
                                          <td>Transaction Reference Number</td>  <td></td>
                                          <td><?=$_GET['payid']?></td>
                                      </tr>
                                      <tr>
                                          <td>Transaction Date and Time</td>  <td></td>
                                          <td><?=date('d M,Y');?></td>
                                      </tr>
                                      <tr>
                                          <td>Email ID</td>  <td></td>
                                          <td><?=$email;?></td>
                                      </tr>
                                      <tr>
                                          <td>Mobile No</td>  <td></td>
                                          <td><?=$mobile;?></td>
                                      </tr>
                                      <tr>
                                          <td>Payment Amount (Rs.)</td>  <td></td>
                                          <td><?=$_GET['amount']?></td>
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
                         <a href="https://mudserp.co.in/admin/support/agreement_list.php" class="btn btn-primary">Go Back</a>
                      </div>
                    </div>
                  </div>
                </div>

               
              
            </div>
           
		  </div>
        </section>
      </div>
 <?php include_once("footer.php"); ?>
      
      