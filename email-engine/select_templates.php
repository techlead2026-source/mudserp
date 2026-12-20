<!DOCTYPE html>
<?php
include_once('chklogin.php');
$menu_active = 'select_template';
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
   

                    $temp_list=''; 
                   $comp_list =array($_SESSION['company_id']);
                  $comp_li =implode("','", $comp_list);
                  $qrytransv="select * from email_templates where comp_id in ('".$comp_li."')"; 
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    while($rowre = mysql_fetch_assoc($rstransv))
                     {
                     $temp_list.= '<option value="'.$rowre['sno'].'">'.$rowre['temp_name'].'</option> '; //$rowre['temp_name']; 
                     }  
	 
$email_bal=0;
$qrybal="select (sum(cr)-sum(dr)) as total_email from email_balance where comp_id='".$_SESSION['company_id']."'";
 $rst_bal = mysql_query($qrybal, $db) or die (mysql_error($db));
 while($rowre = mysql_fetch_assoc($rst_bal))
   {
   $email_bal = $rowre['total_email'];
   } 
$email_bal;
                 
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
            <li><a href="../admin/index.php"><i class="fa fa-home"></i>Dashboard</a></li>
		<!---	<li><a href="index.php">Marketing & Sales</a></li>  -->
			<li class="active">Compose E-mail</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Compose E-mail </h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Compose E-mail
                        </div>
                         <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px; font-size:14px"><strong>Available E-mail Balance : <?php echo $email_bal; ?></strong></p></div> 
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="send_email.php" class="horizontal-form" method="get">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select email Template List</label>
                                    <select name="temp_id" class="form-control no-border-radius">
                                        <option value="">Select Blank</option>
                                        <?php echo $temp_list; ?>
                                    </select>
                                </div>
                              </div>
                               
                              </div>
                            
				 
                            
                           
                            <div class="row">
                            <div class="form-actions right" style="text-align:right;">
                              <?php if( $email_bal > 0){ ?>
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Next</button>
                              <?php } else { ?>
                                <button type="button" class="btn blue no-border-radius"> You don't have Sufficient Balance</button>
                              <?php } ?>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                          </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
              
            </div>
          
		  <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	This option plays great role to retain or maintain customers &amp; remain connected with old prospects who were not got converted.
		<br>2.	Enterprise can share new product info/festival wishes etc to listed prospects.
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
        </section>
      </div>
      
      
      <?php include_once("footer.php"); ?>
 <?php
}

	 ?>
 