<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);          
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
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
    $task_sno = base64_decode($_REQUEST['sno']);
 ?>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Activity Logs</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Task Activity Logs</h1>
    </section>
    <p>&nbsp;</p>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details</h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body task_log_area_max">
                        <?php
                            $comment_query = "select * from task_log join user on user.sno=task_log.assignee_id where task_id='".$task_sno. "' order by task_log.sno desc";
                            $cstr = mysqli_query($comment_query) or die(mysqli_error($db));
                            $i=0;
                            while ($value = mysqli_fetch_assoc($cstr)) 
                            {
                                ?>
                                <!-- <?php if($i==0){ echo "<strong><i class='fa fa-plus'></i> Add Task</strong>"; }else{ echo "<strong> <i class='fa fa-edit'></i> Update Task</strong>"; } ?> -->
                                <div class="feed-item">
                                    <p class="pull-right"><small><?php echo date('d-m-Y H:i', strtotime($value['log_date'])); ?></small></p>
                                    <p class="m-r-10">
                                        <?php echo $value['task_comment'];?>
                                    </p>
                                </div>
                                <hr>
                                <?php
                                $i++;
                            }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include_once("footer.php"); ?>
<script type="text/javascript">
$(document).ready(function() {
    /*$('#editor1').summernote({
        height: 200
    });
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    })
*/
});
</script>
<?php
}  
?>