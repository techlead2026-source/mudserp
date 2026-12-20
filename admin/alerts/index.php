<!DOCTYPE html>
<?php

include 'chklogin.php';

if ($val==1)
{
	
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 

	

		/*-------------*/   include "head.php";		/*----------*/
		/*-------------*/   include "header.php"; 	/*----------*/
		/*-------------*/   include "sidebar.php"; 	/*----------*/
		//==============================================================// 
		
		
		
	
		
            $user_id =$_SESSION['user_sno'];
            $sdate =date('d-m-Y');
            $my_wttsup_temp=0;
            $my_email_temp=0;
            $my_wa_camp=0;
            $my_email_camp=0;

           

            $qry_total="select * from tbl_wttsup_automation_template where company_id ='".$_SESSION['company_id']."'";
             $rs_total=mysql_query($qry_total);
            $my_wttsup_temp=mysql_num_rows($rs_total);

            $qry_new="select * from alerts_email_template where company_id='".$_SESSION['company_id']."'";
            $rs_new=mysql_query($qry_new);
            $my_email_temp=mysql_num_rows($rs_new);
			
			$qry_wttsup_campaign="select * from tbl_wttsup_campaigns where company_id='".$_SESSION['company_id']."'";
            $rs_wa_camp=mysql_query($qry_wttsup_campaign);
            $my_wa_camp=mysql_num_rows($rs_wa_camp);
			
			$qry_email_campaign="select * from tbl_email_campaigns where company_id='".$_SESSION['company_id']."'";
            $rs_email_camp=mysql_query($qry_email_campaign);
            $my_email_camp=mysql_num_rows($rs_email_camp);

            

            
 ?> 
 <style>
 @media screen and (max-width:700px){
 .content-header{
	 margin-top:50px;
 }
 }
 </style>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Task Force</a></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <!------------------->
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-cube"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $my_wttsup_temp?>
                  </div>
                  <div class="desc">
                     WA Template
                  </div>
                </div>
                <a class="more" href="wttsup_automation_template.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?= $my_email_temp?>
                  </div>
                  <div class="desc">
                   Email Template
                  </div>
                </div>
                <!--<a class="more" href="report_followup.php?p=1">-->
                <a class="more" href="email_template_stage.php?p=1">
               View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
				  <?= $my_wa_camp?>
                  </div>
                   <div class="desc">
               Total WA Campaign                  
             </div>
                   
                  </div>
                 
                <a class="more" href="manage_campaign.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
      
          


            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                <div class="number">
                 <?= $my_email_camp?>
                  </div>
                  <div class="desc">
                   Total Email Campaign        
                  </div>
                </div>
                <a class="more" href="manage_email_lead_campaign.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          </div>
              <!------------------->
                
                              
            </div>
			<div class="container-fluid">
              <div class="row">
                <div class="col-md-6">
                  <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Latest WA Template</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                           <table class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <th>S.No</th>
                                  <th>Template Name</th> 
                                  

                                </tr>
                              </thead>
                              <tbody class="bg-same">

                            <?php 
                               
                               
                               mysql_set_charset('utf8mb4');
                                $qrytrans = "select * from tbl_wttsup_automation_template where company_id = '".$_SESSION['company_id']."' order by id desc limit 5";   
                                $rstrans = mysql_query($qrytrans) or die (mysql_error());

                                $i=1; 
                                $o=0;
                                while ($rowtrans = mysql_fetch_array($rstrans))
                                {
                                   
                                    echo '<tr id="row'.$i.'">';
                                    echo '<td>'.$i.'</td>';
                                    echo '<td>'.$rowtrans['name'].'</td>';
                                    echo '</tr>';
                                    $i++;
                                }
                                ?>
                              </tbody>
                            </table>
                             <div class="clearfix"></div>
                          
                        </div>
                            <div class="box-footer">
                                <!--<a href="group-task.php" class="btn btn-default pull-right">Read More</a>-->
                            </div>
                  </div>
                  
              </div>
                <div class="col-md-6">
                  <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Latest Email Template</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
<!--                            <ul class="todo-list ui-sortable">
                    <li><span class="handle ui-sortable-handle"><i class="fa fa-ellipsis-v"></i><i class="fa fa-ellipsis-v"></i></span><a href="lead.php?p=1" style="text-decoration:none;"><b>Tracking Id-</b>13242, <b>Company-</b> Testing Lead, <b>Contact Person-</b>  <small class="label label-danger"><i class="fa fa-status"></i></small></a></li>
                            </ul>-->
                           <table class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <th>S.No</th>
                                  <th>Template Name</th>
                                  <th>Subject</th>
                             

                                </tr>
                              </thead>
                              <tbody class="bg-same">

                            <?php 
                                mysql_set_charset('utf8mb4');
                                $qrytrans = "select * from alerts_email_template where company_id = '".$_SESSION['company_id']."' order by sno desc limit 5";   
                                $rstrans = mysql_query($qrytrans) or die (mysql_error());

                                $i=1; 
                                $o=0;
                                while ($rowtrans = mysql_fetch_array($rstrans))
                                {
                                    
                                    
                                      
                                    echo '<tr id="row'.$i.'">';
                                    echo '<td>'.$i.'</td>';
                                   
                                    echo '<td>'.$rowtrans['template_name'].'</td>';
									    echo '<td>'.$rowtrans['subject'].'</td>';
                                    echo '</tr>';
                                    $i++;
                                }
                                ?>
                              </tbody>
                            </table>
                             <div class="clearfix"></div>
                        </div>
                        <div class="box-footer">
                           <!-- <a href="task_list.php" class="btn btn-default pull-right">Read More</a>-->
                        </div>
                  </div>
                  
                </div>
              </div>
              </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
   
<?php
}  
?>