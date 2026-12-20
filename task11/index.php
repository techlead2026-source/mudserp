<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
            $user_id =$_SESSION['user_sno'];
            $sdate =date('d-m-Y');
            $my_task=0;

            $in_pro_task=0;
            $due_task=0;
            $completed_task=0;

            $qry_total="select * from task_content where emp_id='$user_id' and company_id='".$_SESSION['company_id']."'";
            $rs_total=mysql_query($qry_total);
            $my_task=mysql_num_rows($rs_total);

            $qry_new="select * from task_content where status ='In Progress' and (emp_id ='$user_id' or add_by='$user_id') and company_id='".$_SESSION['company_id']."'";
            $rs_new=mysql_query($qry_new);
            $in_pro_task=mysql_num_rows($rs_new);

            $qry_converted="select * from task_content where com_data between '$sdate' and '$sdate'  and (emp_id ='$user_id' or add_by='$user_id') and company_id='".$_SESSION['company_id']."'";
            $rs_converted=mysql_query($qry_converted);
            $due_task=mysql_num_rows($rs_converted);

            $qry_not_int="select * from task_content where status ='Completed' and (emp_id ='$user_id' or add_by='$user_id') and company_id='".$_SESSION['company_id']."'";
            $rs_not_int=mysql_query($qry_not_int);
            $completed_task=mysql_num_rows($rs_not_int);
            $emp_array='';
            $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
            $rstr = mysql_query($qrytra) or die (mysql_error($db));
            $assign='';
            while($rst = mysql_fetch_assoc($rstr))
            {
                $rst1 =$rst['name'];
                $rst2 =$rst['sno'];
                $emp_array[$rst1]=$rst2;
            }
 ?> 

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
                     <?php echo $my_task;?>
                  </div>
                  <div class="desc">
                      My Task
                  </div>
                </div>
                <a class="more" href="task_list.php?p=1">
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
                     <?php echo $in_pro_task;?>
                  </div>
                  <div class="desc">
                    In Progress
                  </div>
                </div>
                <!--<a class="more" href="report_followup.php?p=1">-->
                <a class="more" href="in-progress.php?p=1">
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
                    <?php echo $due_task;?>
                  </div>
                  <div class="desc">
                    Due Soon
                  </div>
                </div>
                <a class="more" href="due-soon.php?p=1">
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
                     <?php echo $completed_task;?>
                  </div>
                  <div class="desc">
                    Completed
                  </div>
                </div>
                <a class="more" href="completed.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>

              <!------------------->
                
                              
            </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Latest Group Task</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <th>S.No</th>
                                  <th>Category</th>
                                  <th>Creator</th> 
                                  <th>Assignee</th> 
                                  <th>Deadline</th>
                                  <!--<th>Action</th>-->

                                </tr>
                              </thead>
                              <tbody class="bg-same">

                            <?php 
                                $user_sno =$_SESSION['user_sno'];
                                $user_id="add_by IN (".$user_sno.") and";
                                $agg = "where $user_id  company_id='".$_SESSION['company_id'];
                                $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 5";   
                                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

                                $i=1; 
                                $o=0;
                                while ($rowtrans = mysql_fetch_array($rstrans))
                                {
                                    $task_sno = base64_encode($rowtrans['sno']);
                                    $da_c =$rowtrans['com_date'];
                                    if($rowtrans['com_date'] =='Custom Date'){
                                        $da_c =$rowtrans['com_data'];
                                    }
                                    $emp_name1 =$rowtrans['emp_id'];                           
                                    $emp_name_1 =$rowtrans['add_by'];                           
                                    $emp_name_ =array_search($emp_name_1,$emp_array);
                                    $emp_name =array_search($emp_name1,$emp_array);
                                    
                                    $tas =$rowtrans['task'];
                                    echo '<tr id="row'.$i.'">';
                                    echo '<td>'.$i.'</td>';
                                    echo '<td><span  data-toggle="tooltip" data-placement="left" title="'.$rowtrans['category'].'">'.substr($rowtrans['category'],0,15).'</td>';
                                    echo '<td>'.$emp_name_.'</td>';
                                    echo '<td>'.$emp_name.'</td>';
                                      echo '<td>'.$da_c.'</td>';
                                    echo '</tr>';
                                    $i++;
                                }
                                ?>
                              </tbody>
                            </table>
                             <div class="clearfix"></div>
                          
                        </div>
                            <div class="box-footer">
                                <a href="group-task.php" class="btn btn-default pull-right">Read More</a>
                            </div>
                  </div>
                  
              </div>
                <div class="col-md-6">
                  <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Latest My Task</h3>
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
                                  <!--<th style="width:45%">Task Headline</th>-->
                                  <th>Category</th>
                                  <th>Creator</th> 
                                  <th>Assignee</th> 
                                  <th>Deadline</th>
                                  <!--<th>Action</th>-->

                                </tr>
                              </thead>
                              <tbody class="bg-same">

                            <?php 
                                $user_sno =$_SESSION['user_sno'];
                                $user_id="emp_id IN (".$user_sno.") and";
                                $agg = "where $user_id  company_id='".$_SESSION['company_id'];
                                $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 5";   
                                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

                                $i=1; 
                                $o=0;
                                while ($rowtrans = mysql_fetch_array($rstrans))
                                {
                                    $task_sno = base64_encode($rowtrans['sno']);
                                    $da_c =$rowtrans['com_date'];
                                    if($rowtrans['com_date'] =='Custom Date'){
                                        $da_c =$rowtrans['com_data'];
                                    }
                                    $emp_name1 =$rowtrans['emp_id'];                           
                                    $emp_name_1 =$rowtrans['add_by'];                           
                                    $emp_name_ =array_search($emp_name_1,$emp_array);
                                    $emp_name =array_search($emp_name1,$emp_array);
                                    
                                       $tas =$rowtrans['task'];
                                    echo '<tr id="row'.$i.'">';
                                    echo '<td>'.$i.'</td>';
                                    echo '<td><span  data-toggle="tooltip" data-placement="left" title="'.$rowtrans['category'].'">'.substr($rowtrans['category'],0,15).'</td>';
                                    echo '<td>'.$emp_name_.'</td>';
                                    echo '<td>'.$emp_name.'</td>';
                                      echo '<td>'.$da_c.'</td>';
                                    echo '</tr>';
                                    $i++;
                                }
                                ?>
                              </tbody>
                            </table>
                             <div class="clearfix"></div>
                        </div>
                        <div class="box-footer">
                            <a href="task_list.php" class="btn btn-default pull-right">Read More</a>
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