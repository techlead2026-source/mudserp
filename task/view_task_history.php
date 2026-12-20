  <!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Task History Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
    $emp_array=[];
    $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    } 

      $task_sno = $_REQUEST['sno'];
      
 ?> 
 <style>
 .main_content_header {
    display: flex;
    align-items: center;
    justify-content: space-between;
	flex-wrap:wrap;
}
.content-header {
    padding: 15px 15px 15px 15px;
}

@media only screen and (max-width: 768px) {
	.main_content_header {
		padding-top: 50px;
	}
}	


 </style>

       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Tracking Log</li>
          </ol>
        </section>
        <section class="content-header main_content_header">
				<h1  style="margin:0;padding:5px;">Task Tracking Log</h1>
				<input type="hidden" name="task_id" id="task_id" value="<?php echo $task_sno; ?>">
                <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

	<!-- Screnshot capture  -->
	<script>

 function capture(){
      var task_id = $("#task_id").val();

            html2canvas(document.body).then(function(canvas) {
                var imageData = canvas.toDataURL('image/png');
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'save_screnshot.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send('task_id'+task_id+'&imageData=' + encodeURIComponent(imageData));
            });
        };



  function randomInterval(min, max) {
  console.log(min)
  console.log(max)
  return Math.floor(Math.random() * (max - min + 1) + min);
}

function myFunction() {
  console.log("Function called at " + new Date());
}

function startRandomInterval() {
  function runFunctionWithRandomInterval() {

    capture();
    // Schedule the next execution with a random interval
    var interval = randomInterval(20000, 50000); // Random interval between 1 and 5 seconds
    setTimeout(runFunctionWithRandomInterval, interval);
  }

  // Initial call to start the process
  runFunctionWithRandomInterval();
}

// Start the random interval
startRandomInterval();


</script>

          <script>
  let timerInterval;
  let seconds = 0;

  function startTimer() {
    timerInterval = setInterval(function () {
      seconds++;
      updateTimerDisplay(seconds);
    }, 1000);

    var task_id = $("#task_id").val();
    $.ajax({
  url: "task_timer_log.php",
  data:{task_id:task_id, type:1},
  
});


    // Disable start button and enable stop button
    $('#startBtn').prop('disabled', true);
    $('#stopBtn').prop('disabled', false);
  }

  function stopTimer() {
    clearInterval(timerInterval);

    // Enable start button and disable stop button
    $('#startBtn').prop('disabled', false);
    $('#stopBtn').prop('disabled', true);

        var task_id = $("#task_id").val();
        $.ajax({
      url: "task_timer_log.php",
      data:{task_id:task_id,type:3},
        success: function(seconds){

       location.reload();
        } 
      
    });




  }
  var cc= 1;
  function updateTimerDisplay(seconds) {

    // if (remainingSeconds != "" && cc == 1) {

    //   var hours = hours;
    // var minutes = minutes;
    // var remainingSeconds = remainingSeconds;

    // }else{


        var hours = Math.floor(seconds / 3600);
        var minutes = Math.floor((seconds % 3600) / 60);
        var remainingSeconds = seconds % 60;
        
    // }

    // var hours = Math.floor(seconds / 3600);
    // var minutes = Math.floor((seconds % 3600) / 60);
    // var remainingSeconds = seconds % 60;

    // console.log(hours)
    // console.log(minutes)
    // console.log(seconds)
    
    const formattedTime = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(remainingSeconds).padStart(2, '0')}`;
    cc++;
    $('#timer').text(formattedTime);
  }

  $(document).ready(function () {
    $('#startBtn').click(startTimer);
    $('#stopBtn').click(stopTimer);

    var task_id = $("#task_id").val();
    $.ajax({
  url: "task_timer_log.php",
  data:{task_id:task_id,type:2},
  success: function(seconds){
    console.log(seconds.length)
    if (seconds.length > 6) {
      $('#startBtn').prop('disabled', true);
    $('#stopBtn').prop('disabled', false);
    // console.log(html)
    //    var res = $.parseJSON(html);
    //     hours = res['h'];
    //     minutes = res['i'];
    //     remainingSeconds = res['s'];
          timerInterval = setInterval(function () {
              seconds++;
      updateTimerDisplay(seconds);
    }, 1000);

        }
    //     // updateTimerDisplay()
    // const formattedTime = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(remainingSeconds).padStart(2, '0')}`;
    
    // $('#timer').text(formattedTime);
    // $("#results").append(html);
  }
});

  });
</script>

					
      
		
            <div class="pull-right" style="padding:5px;">
			
                     <form action="download_view_task.php" method="get" style="float:right; margin-right:5px margin-left:5px; margin-bottom:10px">
				<input type="hidden" name="task_id" id="task_id" value="<?php echo $task_sno; ?>">
                    <button type="submit" class="dow-btn" value="Export Task Details"><i
                            class="fa fa-download"></i></button>
                </form>
                <span id="timer" class="display-4">00:00:00</span>
                <button id="startBtn" class="btn btn-primary">Start</button>
				<button id="stopBtn" class="btn btn-danger" disabled>Stop</button>
			</div>
        </section>
		
		
		
		
		
		
       <!--  <p>&nbsp;</p>-->
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-4">
                  <div class="box box-primary task_log_area_max_575">

                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                           <?php
                            //print_r($_SESSION);
                            $agg = "where sno='$task_sno' and $user_id  company_id='".$_SESSION['company_id'];
                            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
                            $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
                            while ($rowtrans = mysqli_fetch_array($rstrans))
                            {
                            
                                $a_down_link='';
                                if($rowtrans['task_file']) { 
                                  $link_file= "//".$_SERVER['HTTP_HOST']."/task_manage/".$rowtrans['task_file'];
                                  $a_down_link ="<a href='$link_file' download>Download</a>"; 
                                  
                                } 
                                $emp_name1 =$rowtrans['emp_id'];   
                                $user_id_arr = explode(",", $emp_name1);     

                                $emp_name =array_search($emp_name1,$emp_array);
                                $da_c =$rowtrans['com_date'];
                                if($rowtrans['com_date'] =='Custom Date'){
                                    $da_c =$rowtrans['com_data'];
                                }
                                ?>
                            <strong><i class="fa fa-book margin-r-5"></i> Task Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['sno'];?> </p><hr> 
							
							<?php 
							if($rowtrans['ticket_id']!=''){
								
							
							?>
							 <strong><i class="fa fa-book margin-r-5"></i> Ticket Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['ticket_id'];?> </p><hr> 
							<?php } ?>
                            
                            <strong><i class="fa fa-book margin-r-5"></i> Task Headline</strong>
                            <p class="text-muted"> <?php echo $rowtrans['task'];?> </p><hr> 

                            <!----Here to cut------>
                            <?php if($a_down_link) {?>
                            <strong><i class="fa fa-book margin-r-5"></i> Attachment</strong>
                            <p class="text-muted"> <?php echo $a_down_link;?> </p><hr>   
                            <?php }?>
                            <strong><i class="fa fa-clock-o margin-r-5"></i> Created On</strong>
                            <p class="text-muted"> <?php $c_day= date('d-m-Y',  strtotime($rowtrans['add_date'])); if($c_day ==date('d-m-Y')) { echo "Today"; }else{ echo $c_day;}?> </p><hr>  
                            <strong><i class="fa fa-clock-o margin-r-5"></i> Deadline <?php if($rowtrans['com_data'] ==date('d-m-Y')){ $da_c="Today"; }?></strong>
                            <p class="text-muted"> <?php echo $da_c;?> </p><hr>  
                            <strong><i class="fa fa-list margin-r-5"></i> Status</strong>
                            <p class="text-muted"> <?php if(!$rowtrans['status']) { echo "In Progress"; }else{ echo $rowtrans['status'];};?> </p><hr>  
                            <strong><i class="fa fa-leaf margin-r-5"></i> Category</strong>
                            <p class="text-muted"> <?php echo $rowtrans['category'];?> </p><hr>  
                            <strong><i class="fa fa-user margin-r-5"></i> Assignee</strong>
                            <p class="text-muted"> 
                              <ul>
                                <?php 
                                    foreach ($user_id_arr as $value) {
                                        $emp_name  = array_search($value, $emp_array);
                                        echo "<li>".$emp_name."</li>";
                                    }
                                    ?>
                              </ul> 
                            </p>
                              <?php } ?>
                        </div>
                  </div>
              </div>
              <div class="col-md-8">
                  <!--- Activity Log -------->
              <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details/History</h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body task_log_area_max">

                           <b>Working Timer Log</b>
                          <div class="feed-item">

                              <?php
                            $timer_query  = "Select * from task_timer_history where task_id =  '".$task_sno."' order by sno desc ";
                               $timer_re = mysqli_query($db,$timer_query) or die(mysqli_error($db));
                                while ($value = mysqli_fetch_assoc($timer_re)) {

                                  $total_second += $value['total_second'];
                                  $formattedTime = gmdate("H:i:s", $value['total_second']);
                             ?>
                      <li>
                      <b>  Start  </b>  <spna style="margin-left: 10px;">  <?php echo $value['start_date'].'  '.$value['start_time'] ?> </spna>  <b style="margin-left: 20px;">  End  </b >   <spna style="margin-left: 10px;">  <?php echo   $value['end_date'].'  '.$value['end_time'] ?> </spna>
                      <b style="margin-left: 20px;">Total  time : </b> <span style="margin-left: 10px;"><?php echo $formattedTime;  ?></span>
                      <a href="all_screnshot.php?from_date=<?php echo $value['start_date'].'T'.$value['start_time']; ?>&to_date=<?php echo $value['end_date'].'T'.$value['end_time']; ?>  ">Show Screnshot</a>
                       </li>
                     <?php  }

                        $total_second1 = gmdate("H:i:s", $total_second);
                        $total_secondd = gmdate("d", $total_second);

                      ?>
                     <br>s
                          <b>Total time tracked for Task Id-   <?php echo  $task_sno.' Time  '.$total_secondd.'  '.$total_second1; ?> </b>
                        </div>

                          <hr>

                        <?php
                            $comment_query = "(select log_date, task_comment, update_by from task_log WHERE task_id='".$task_sno. "')
                            union
                            (select created_at, comments, comment_user_id from task_comment_details WHERE task_id='".$task_sno. "')
                            order by log_date DESC";
                            //echo $comment_query = "select a.log_date, a.task_comment, b.created_at, b.comments from task_log a, task_comment_details b  where a.task_id = b.task_id AND a.task_id='".$task_sno. "' order by a.sno ASC";
                            $cstr = mysqli_query($db,$comment_query) or die(mysqli_error($db));
                            $i=0;
                            while ($value = mysqli_fetch_assoc($cstr)) {

                              $user_query = "select name, userid, department from user where sno = ".$value['update_by'];
                              $cstrU = mysqli_query($db,$user_query) or die(mysqli_error($db));
                              while ($vals = mysqli_fetch_assoc($cstrU)) {
                                $userName = $vals['name'];
                                $userIds = $vals['userid'];
                                $userDepartments = $vals['department'];
                              }
                                ?>
                                <div class="feed-item">
                                    <p class="pull-right"><small><?php echo date('d-m-Y H:i', strtotime($value['log_date'])); ?></small></p>
                                    <?php if($value['update_by'] != '0'){ ?>
                                    <h4 class="media-heading user_name"><i class="fa fa-user" aria-hidden="true"></i> <?php echo $userName;?> ( <?php echo $userIds;?> ) ( <?php echo $userDepartments;?> )</h4>
                                    <?php } ?>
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
                  <!---- Activity Log #END -->
                  <!--- Chat ------>
                  <?php
                    if(isset($_POST['update_comments'])){
                      if(!empty($_POST['comments'])){
                        $qrytrans = "INSERT INTO `task_comment_details`( `task_id`, `comment_user_id`, `comments`, `created_at`) VALUES ('".$_POST['task_id']."', '".$_POST['userid']."', '".addslashes($_POST['comments'])."', '".date('Y-m-d H:i:s')."')";
                        $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));

                        $sqlUpd = "UPDATE `task_content` SET `task_update_at`='".date('Y-m-d H:i:s')."' WHERE sno = '".$_POST['task_id']."'";
                        $rstrans1 = mysqli_query($db,$sqlUpd) or die (mysqli_error($db));
                      }
                      ?>
                        <script type="text/javascript">
                          alert("Comment Add Successfully!!!");
                          window.location.assign("view_task_history.php?sno=<?=$_REQUEST['sno'];?>");               
                        </script>
                      <?php
                    }
                  ?>

              <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Comments</h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body task_log_area_max">
                          <form method="post" action="">
                            <input type="hidden" name="task_id" value="<?=base64_decode($_REQUEST['sno']);?>">
                            <input type="hidden" name="userid" value="<?=$_SESSION['user_sno'];?>">
                            <textarea class="form-control" id="editor112" name="comments" rows="4"></textarea>
                            <br>
                            <input type="submit" class="btn btn-primary" name="update_comments" value="Update">

                          </form>
                        </div>
                    </div>
                </div>
              </div>

                  <!--- Chat #END --->


              </div>
              

              <div class="col-md-12">
                <div class="box box-primary">
                  <div class="box-header">
                      <i class="ion ion-clipboard"></i>
                      <h3 class="box-title">Content</h3>
                  </div>
                  <div class="box-body">
                    <?php
                      $agg = "where sno='$task_sno' and  company_id='".$_SESSION['company_id'];
                      $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
                      $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
                      $row = mysqli_fetch_assoc($rstrans);
                      if($_SESSION['user_sno']!=$row['add_by']){
                          $readonly = 'disabled';
                          $readonly_check = 'readonly="true"';
                          $wysihtml5_readonly = true;
                      }else{
                          $readonly = '';
                          $readonly_check = '';
                          $wysihtml5_readonly = false;
                      }
                      ?>

                      <?php if($row['task_type'] !='Yes') { ?>
                        <div class="col-md-12"><?php echo $row['content'];?></div>
                      <?php }else { ?>
                          <div class="col-md-12">
                              
                              <?php
                              $d_st =  json_decode($row['check_list_s']);
                              // print_r($d_st);
                              $df =  json_decode($row['content']);
                              
                              $_SESSION['old_content'] = $df;
                              $io=0;
                              foreach($df as $re)
                              {
                                  $io++;
                                  $er='';
                                    $checke=''; $text_st='';
                                  if (in_array($io, $d_st))
                                  {
                                      $er='k_Tes';
                                      $text_st ='Disabled';
                                      $checke='checked';
                                  }
                                  
                                  echo '<div class="row"> <div class="form-group"> <div class="col-md-12 pull-left">';
                                        if($er =='k_Tes') { ?>
                                          <del><?=$re;?></del>
                                        <?php }else{ ?>
                                          <?=$re;?>
                                        <?php }
                                      echo'</div>
                                    </div></div><div class="clearfix"></div>'; 
                              } 
                              ?>

                          </div>
                          </div>
                          
                          
                          <?php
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
                $('#editor112').summernote({
                    height: 200
                });
                  $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                        checkboxClass: 'icheckbox_minimal-blue',
                        radioClass   : 'iradio_minimal-blue'
                      })
                
            });
         </script>
<?php
}  
?>