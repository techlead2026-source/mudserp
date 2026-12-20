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
 $emp_array='';
 $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($qrytra) or die (mysqli_error($db));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    } 
 ?> 

       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Management</li>
          </ol>
        </section> 
          <section class="content-header">
          <h1>Task List</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <form class="form-inline" method='get' action='creator.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>
            
          </ul>
        </section>
           
           <div class="clearfix"></div>
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Management</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <th>S.No</th>
                                  <th style="width:45%">Task Headline</th>
                                  <!--<th>Attachment</th>-->
                                  
                                  <th>Category</th>
                                  <th>Assignee</th> <th>Deadline</th>
                                  <th>Action</th>

                                </tr>
                              </thead>
                              <tbody class="bg-same">

                                                      <?php
//                                         echo $_SESSION['user'] ;             
                    if(($_SESSION['level'] =='admin') || ($_SESSION['level'] =='admin_right')) { 
                        $user_id='';
                    }else{
                            $user_sno =$_SESSION['user_sno'];
                            $user_id =$_SESSION['user_id'];
                            $company_name =$_SESSION['company'];
//                            $userid= get_user_sno($user_id,$company_name,$db);
                        $user_id="add_by=$user_sno and ";
//                        $user_id="assign_to IN (".$userid.") and";
                }                                                          
                if (isset($_REQUEST['c_search'])) {
                    $erer='';
                    $key_data=$_REQUEST['keyword'];
                    if($key_data){
                      $erer .=" or category like '%".$key_data."%'";
                    }
                           $agg="where (task like '%".$_REQUEST['keyword']."%' or com_date like '%". $_REQUEST['keyword']."%' or com_data like '%".$_REQUEST['keyword']."%' or content like '%".$_REQUEST['keyword']."%' $erer) and $user_id company_id='".$_SESSION['company_id'];
                      } 
                      else{
                         $agg = "where $user_id  company_id='".$_SESSION['company_id'];
                      }
                          $qrytrans = "select * from task_content ".$agg."'";
                        $result1=  mysqli_query($qrytrans);   
                        $total_cus=  mysqli_num_rows($result1);  
                        $a = mysqli_num_rows($result1);
                        $max = ceil($a / 15);
                        if (isset($_GET['p'])) {
                            if ($_GET['p'] < 1) {
                                $p = 1;
                            } else {
                                $p = $_REQUEST['p'];
                            }
                        } else {
                            $p = 1;
                        }

                        if ($p >= $max) {
                            if ($p == 1) {
                                $q = $r = 1;
                            } else {
                                $q = $p - 1;
                                $r = $p;
                            }
                        } elseif ($p == "1") {
                            $q = $p;
                            $r = $p;
                        } else {
                            $q = $p - 1;
                            $r = $p;
                        }

                        $s = ($p - 1) * 15;
                        $t = ($r * 15);
                      $qrytrans = "select * from task_content ".$agg."' order by sno desc limit $s,15";   
                      $rstrans = mysqli_query($qrytrans, $db) or die (mysqli_error($db));

                        $i=1; 
                        $o=0;
                      while ($rowtrans = mysqli_fetch_array($rstrans))
                        {
                            $task_sno = base64_encode($rowtrans['sno']);
                            $da_c =$rowtrans['com_date'];
                            if($rowtrans['com_date'] =='Custom Date'){
                                $da_c =$rowtrans['com_data'];
                            }
                            $j = (($_REQUEST['p'] - 1) * 15) + $i;
                            $emp_name1 =$rowtrans['emp_id'];                           
                            $emp_name =array_search($emp_name1,$emp_array);
                            $a_down_link='&nbsp;&nbsp;&nbsp;';
                           if($rowtrans['task_file']) { 
                               $link_file= "//".$_SERVER['HTTP_HOST']."/task_manage/".$rowtrans['task_file'];
                               $a_down_link ="<a href='$link_file' download>Download</a>"; } 
                               $tas =$rowtrans['task'];
                            echo '<tr id="row'.$i.'">';
                            echo '<td>'.$i.'</td>';
                            echo '<td><span data-toggle="tooltip" data-placement="right" title="'.$tas.'">'.substr($tas,0,70).'</span></td>';
//                            echo '<td>'.$a_down_link.'</td>';
                          
                            echo '<td><span  data-toggle="tooltip" data-placement="left" title="'.$rowtrans['category'].'">'.substr($rowtrans['category'],0,15).'</td>';
                            echo '<td>'.$emp_name.'</td>';
                              echo '<td>'.$da_c.'</td>';
                            ?>
                            <td style="width:105px;">
                                <a style="margin-right:5px;" class="btn btn-default btn-xs" href="view_task.php?sno=<?php echo $task_sno;?>" title="View"><i class="fa fa-file-text"></i></a>
                                <a href="edit_task.php?sno=<?php echo $task_sno;?>" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> 
                                <?php if(($_SESSION['level'] =='admin') || ($_SESSION['level'] =='admin_right')) { ?><span onclick="return confirm('Are you sure you want to Remove?');" href='delete_task.php?sno=<?php echo $task_sno;?>' class="btn btn-default btn-xs"><i class="fa fa-trash"></i></span> <?php } ?>
                            </td>
                            <?php

                            echo '</tr>';
                            $i++;
                        }
                        ?>
                              </tbody>
                            </table>
                             <div class="clearfix"></div>
                          
                        </div>
                            <div class="box-footer">
                                 <div class="row">
                                <div class="col-md-5 col-sm-12">
                                    <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                        <?php $start = $s + 1;
                                        if ($a > $start + 15) {
                                            $end = $start + 14;
                                        } else {
                                            $end = $a;
                                        } echo "Showing $start to $end of $a entries"; ?>
                                    </div>
                                </div>
                                <div class="col-md-7 col-sm-12">
                                    <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                        <ul style="visibility: visible;" class="pagination">
<?php
$change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
$pag = 'p=' . $_REQUEST['p'];
$lop = $_REQUEST['p'] - 1;
$pop = $_REQUEST['p'] + 1;
$amla = 'p=' . $lop;
$amlp = 'p=' . $pop;
$frt = 'p=1';
$lst = 'p=' . $max;

echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
if ($_REQUEST['p'] > 1) {

    echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
}
for ($i = 1; $i <= $max; $i++) {
    if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
        $pag = 'p=' . $_REQUEST['p'];
        $aml = 'p=' . $i;
        if ($i == $_REQUEST['p']) {
            $active = 'active';
        } else {
            $active = '';
        }
        echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
        echo $i;

        echo "</a></li>";
    }
}

if ($_REQUEST['p'] < $max) {
    echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
}

echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
?>
                                        </ul>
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
    
<?php
}  
?>