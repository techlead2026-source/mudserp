<!DOCTYPE html>
<?php
// ini_set('display_errors', '1'); 
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
include_once('chklogin.php');
if ($val==1)
{
	

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Edit General Task Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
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
    $task_sno = $_REQUEST['task_id'];
   // include_once("update_task.php");	
 ?> 
 <?php include '../admin/voice_text/voice_typing.php'; ?>
<style>
@media only screen and (max-width: 900px) {
	.modal {
		top: 120px !important;
	}
}
.content-bar{
	display:none;
}
.content-header{
	margin-top:40px;
}
.dow-btn {
	margin-left:5px;
	height:34px;
}
@media screen and (max-width:768px){
	.content-header{
		margin-top:0px;
}
}
</style>


       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Edit Task </li>
			
          </ol>
        </section> 
		<style>
		.navbar-nav .cus-btn > a {
    background-color: #DD4B39;
   
}
			#close_window{
				display:none;
			}
			@media screen and (max-width:700px){
				#close_window{
				display:block;
			}
			.navbar-nav>li{
				margin-top:100px;
				margin-left:30px;
				
			}
				
			}
			
			 .content-header{
	text-align:center;
}
@media only screen and (max-width: 900px) {
	
	.content-header{
		margin-top:-20px !important;
		text-align:left;
	}
}
			
			</style>
		
				 <ul class="nav navbar-nav navbar-right">
            
            <li>
              
			
			
			
			  <!--<li class="" style="" id=""><a id="close_window" style="">CloseX</a></li>-->
			
            <!---/ bulk Modal box-->
        </ul>
		
        <section class="content-header">
		 
          <h1>Edit Task</h1>
		    <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
		
        </section>
           <?php
            $agg = "where sno='$task_sno' and  company_id='".$_SESSION['company_id'];
            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
            $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
            $row = mysqli_fetch_assoc($rstrans);
            //  while ($row = mysqli_fetch_array($rstrans))
            // {
            //     
            // }
            // echo $row['category'];
            //echo "KKR INDIA";
            $qrytra="select * from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
            $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
            $assign='';
            while($rst = mysqli_fetch_assoc($rstr))
            {
                $act='';
                if($row['emp_id'] == $rst['sno']) { $act='selected';}
              $assign.='<option '.$act .' value="'.$rst['sno'].'">'.$rst['name'].'</option>';
            }
            ?>
           <!-- <h1>&nbsp;</h1> -->
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                 <div class="col-md-8 col-md-offset-2">
                    <?php 
                    if ($row['task_type'] != 'Yes')
                    {
                        $form_name = 'edit_task' ;
                    }else{
                        $form_name = 'edit_task_group' ;
                    }
                    ?>
                    <form action="edit_task_query.php" method="post" enctype="multipart/form-data" name="edit_task" id="<?php echo $form_name;?>">
					<input type="hidden" name="old_image" value="<?php echo $row['task_file']?>">
					<input type="hidden" name="redirect_page" value="<?php echo $_GET['redirect_page']; ?>">
					<input type="hidden" name="query_string" value="<?php echo $_SERVER['QUERY_STRING']; ?>">
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Edit Task (Task ID : <?php echo $task_sno; ?>) <?php 
							if($row['ticket_id']!='' && $row['ticket_id']!='0'){ 
							?>(Ticket Id:<?php echo $row['ticket_id']; ?>)    
							<?php } ?>
							</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <?php
                                /*echo "<pre>";
                                print_r($_SESSION['level']);*/
                                    if(isset($_SESSION['errors']) && $_SESSION['errors']!=""){
                                        echo '<div class="col-md-12">';
                                        foreach ($_SESSION['errors'] as $value) {
                                ?>
                                    <div class="alert alert-danger">
                                        <?php echo $value;?>
                                    </div>
                                    <?php
                                        }
                                        unset($_SESSION['errors']);
                                        echo '</div>';
                                    }
                                ?>
                                <?php
                                if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                                    ?>
                                    <input type="hidden" name="s_id" value="<?php echo $_GET['s_id']; ?>">
                                    <?php
                                }
                                if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
                                    ?>
                                    <input type="hidden" name="u_s_id" value="<?php echo $_GET['u_s_id']; ?>">
                                    <?php
                                }
                                if(isset($_GET['r']) && $_GET['r']!=''){
                                    ?>
                                    <input type="hidden" name="redirect_url" value="<?php echo $_GET['r']; ?>">
                                    <?php
                                }
                                if($row['ticket_id']!=""){
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline <span style="color:red">*</span></label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" value="<?php echo $row['task'];?>" name="task" readonly>
                                        <input type="hidden" name="ticket_id" value="<?php echo $row['ticket_id']; ?>">
                                        
                                      </div>
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">Task Headline <span style="color:red">*</span></label>
                                            <input class="form-control no-border-radius" placeholder="Task Headline" type="text" value="<?php echo $row['task'];?>" name="task">
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                                <input type="hidden" name="sno" value="<?php echo $row['sno'];?>" />
                                <input type="hidden" name="old_task" value="<?php echo $row['task']; ?>">
                                <?php
                                if($_SESSION['user_sno']!=$row['add_by']){
                                    $readonly = "true";
                                    $readonly_check = 'readonly="true"';
                                    $wysihtml5_readonly = true;
                                }else{
                                    $readonly = '';
                                    $readonly_check = '';
                                    $wysihtml5_readonly = false;
                                }
                                ?>

                                <?php if($row['task_type'] !='Yes') { ?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details <span style="color:red">*</span></label>
                                        <?php
$content = $row['content'];
$content = preg_replace('/<\s*\/?(p|div|br)\s*[^>]*>/i', "\n", $content);
$content = strip_tags($content);
$content = trim(preg_replace("/\n+/", "\n", $content));

$readonlyss = ($row['add_by'] != $_SESSION['user_sno']);
?>

<textarea id="input2" class="form-control" name="content" rows="4" cols="200" <?php echo ($readonlyss ? 'readonly' : ''); ?>>
<?php echo htmlspecialchars($content); ?>
</textarea>
									<?php if($readonlyss!='disabled'){?>
										<span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>
									<?php } ?>
										
                                       <div style="display:none"> <input type="hidden" name="old_content" value="<?php echo htmlspecialchars($row['content']);?>"></div>
                                    </div>
                                </div>
                                <?php }else { ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                        <input type="hidden" name="task_type" value="<?php echo $row['task_type'];?>" />
                                        <label class="control-label">Add Check List Item </label>

                                       <?php
$d_st = json_decode($row['check_list_s'], true); // Decoding as an associative array
$df = json_decode($row['content'], true); // Decoding as an associative array

$_SESSION['old_content'] = $df;
$io = 0;

foreach ($df as $re) {
    $io++;
    $er = '';
    $checke = '';
    $text_st = '';

    // Check if $d_st is a valid array before using in_array
    if (is_array($d_st) && in_array($io, $d_st)) {
        $er = 'k_Tes';
        $text_st = 'Disabled';
        $checke = 'checked';
    }

    echo '<div class="row"><div class="form-group"><div class="col-md-11 pull-left">';
    
    if ($er == 'k_Tes') {
        echo '<input value="' . htmlspecialchars($re) . '" type="hidden" name="content[]" >';
        echo "<span class='form-control checklist_task_content' style='margin-bottom: 7px;text-decoration: line-through;height:auto' >" . htmlspecialchars($re) . "</span>";
    } else {
        echo '<input ' . $text_st . ' style="margin-bottom: 7px" class="form-control checklist_task_content no-border-radius" placeholder="" value="' . htmlspecialchars($re) . '" type="text" name="content[]" ' . $readonly_check . '>';
    }

    echo '</div><div class="col-md-1 pull-right">                
            <label>
            <input type="checkbox" class="minimal" name="st[]" ' . $checke . ' value="' . $io . '"></label></div>
          </div></div><div class="clearfix"></div>';
}
?>

                                        
                                        <input type="hidden" name="old_content" value="<?php echo $df;?>">
                                    </div>
                                    </div>
                                    <div id="TextBoxContainer[]">
                                    </div>
                                    <div class="form-group col-sm-3">
                                        <input id="btnAdd" type="button" class="btn btn-info btn-sm" value="Add More" onclick="AddTextBox()" />
                                    </div>
                                    <?php
                                }
                                ?>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>                                     
                                      <input class="form-control no-border-radius" type="file" accept="image/*" name="task_file" id="fileToUpload1" autocomplete="off" >
									   <small class="form-text text-muted">
            Only image files are allowed (jpg, jpeg, png, WEBP). Maximum size: 2MB.
        </small>
                                    </div>
                                </div>
								
						<script>
document.getElementById('fileToUpload1').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const maxSize = 2 * 1024 * 1024;
    if (!allowedTypes.includes(file.type)) {
        alert('Invalid file type. Only jpg, jpeg, png, WEBP are allowed.');
        this.value = '';
        return;
    }
	
    if (file.size > maxSize) {
        alert('File is too large. Maximum allowed size is 2MB.');
        this.value = '';
        return;
    }
});
</script>

                                <div class="col-md-6">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Customer <span style="color:red">*</span></label>
                                                                             <select class="form-control no-border-radius search_list" name="Customer" required>

<?php
$qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "' order by name";
$rstr   = mysqli_query($db,$qrytra) or die(mysqli_error($db));

$found = false;

while ($rst = mysqli_fetch_assoc($rstr)) {

    if ($rst['name'] == $row['cust_id']) {
        $found = true;
        echo '<option value="'.$rst['name'].'" selected>'.$rst['name'].'</option>';
    } else {
        echo '<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
    }
}

if(!$found && !empty($row['cust_id'])){
    echo '<option value="'.$row['cust_id'].'" selected>'.$row['cust_id'].'</option>';
}
?>

</select>
           
                                        </div>
                                  </div>


<style>
.control-label {
    display: inline-block !important;
    margin-right: 10px;
}
.deadline-row {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}
</style>
                                <div class="col-md-12" style="margin-bottom: 10px;">
                                    <label class="control-label"> Deadline <span style="color:red">*</span>:-</label>
                                    <div class="deadline-row">    
                                        <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="Today"
                                                <?php echo ($row['com_date']=='Today')?"checked":"";?> <?php echo $readonly; ?>>
                                            Today
                                        </label>

                                        <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="ASAP"
                                                <?php echo ($row['com_date']=='ASAP')?"checked":""; ?> <?php echo $readonly; ?>>
                                            ASAP
                                        </label>
                                        <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date"
                                                value="Ongoing"
                                                <?php echo ($row['com_date']=='Ongoing')?"checked":"";?> <?php echo $readonly; ?>>
                                            Ongoing
                                        </label>
                                        <label>
                                            <input type="radio" onclick="cu_date()" name="com_date"
                                                value="Custom Date"
                                                <?php echo ($row['com_date']=='Custom Date')?"checked":""; ?> <?php echo $readonly; ?>>
                                            Custom Date
                                        </label>
                                        <?php
                                        $styles = 'display: none';
                                        $com_data = '';
                                        if($row['com_date']=='Custom Date'){
                                            $styles = "display: inline-block";
                                            $com_data = $row['com_data'];
                                        }
                                        ?>
                                        <label style="<?php echo $styles;?>" id="cus_date">
                                            <input class="form-control no-border-radius" type="text" name="com_data"
                                                id="com_date" autocomplete="off" placeholder="Custom Date"
                                                value="<?php echo $com_data;?>" <?php echo $readonly; ?>>
                                        </label>
                                    </div>
                                    <input type="hidden" name="old_com_date" value="<?php echo $row['com_date'];?>">
                                </div>
                                <div class="col-md-6" style="margin-bottom: 10px;">
                                    <div class="form-group">
                                        <label class="control-label"> Status <span style="color:red">*</span></label>
                                        <input type="hidden" name="old_status" value="<?php echo $row['status'];?>">

                                        <select id="status" class="form-control no-border-radius search_list" name="status">
                                            <option value="New Open" <?php if ($row['status'] == 'New Open'){echo 'selected';} ?>>New Open</option>
                                            <option value="Outsource Task" <?php if ($row['status'] == 'Outsource Task'){echo 'selected';} ?>>Outsource Task</option>
                                            <option value="In Progress" <?php if ($row['status'] == 'In Progress'){echo 'selected';} ?>>In Progress</option>
                                            <option value="Completed" <?php if ($row['status'] == 'Completed'){echo 'selected';} ?>>Completed</option>
                                            <option value="Hold" <?php if ($row['status'] == 'Hold'){echo 'selected';} ?>>Hold</option>
                                            <option value="Vendor Pending" <?php if ($row['status'] == 'Vendor Pending'){echo 'selected';} ?>>Vendor Pending</option>
                                            <option value="Approval Pending" <?php if ($row['status'] == 'Approval Pending'){echo 'selected';} ?>>Approval Pending</option>
                                            <option value="Outsource Task" <?php if ($row['status'] == 'Outsource Task'){echo 'selected';} ?>>Outsource Task</option>
                                            <option value="Terminated" <?php if ($row['status'] == 'Terminated'){echo 'selected';} ?>>Terminated</option>
                                            <option value="Still Pending" <?php if ($row['status'] == 'Still Pending'){echo 'selected';} ?>>Still Pending</option>
											 <option value="Technically Done" <?php if ($row['status'] == 'Technically Done'){echo 'selected';} ?>>Technically Done</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-6"; } else { echo "col-md-6"; } ?>">
                                    <div class="form-group">
                                      <label class="control-label no-border-radius">Select Category <span style="color:red">*</span></label>
                                      <select class="form-control no-border-radius search_list" name="category" required="">
                                            <option value="<?php echo $row['category'];?>"><?php echo $row['category'];?></option> 
                                            <?php
                                            $qrytransv="select * from task_category_normalized where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
      while($rowre= mysqli_fetch_assoc($rstransv)){
   
        ?>
		<option value="<?php echo $rowre['category_name']?>"><?php echo $rowre['category_name']?></option>
		<?php
    }
   
    ?>
    
	
                                            <!-- <optgroup  id="category" label="Unselected Category"> 
                                            </optgroup> -->
                                      </select>
                                      
                                    </div>
                                </div>
                                <?php if($_SESSION['level'] !='user'){ ?>
                              <!--  <div class="col-md-1">
                                    <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                    <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                </div>-->
                                <?php } ?>
                                <input type="hidden" name="old_category" value="<?php echo $row['category'];?>">
                                <div class="col-md-12">
                                    <label class="control-label no-border-radius">Assignee(Collaborator) <span style="color:red">*</span></label>
                                    <input type="hidden" name="old_assignee" value="<?php echo $row['emp_id'];?>">
                                    <div class="form-group">
                                      <select id="example-single" multiple="multiple"
                                        class="form-control no-border-radius" name="Assignee[]">
                                        <?php 
                                            $qrytra="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active' order by name";
                                            $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                                            //$assign='';
                                            $selected_array = explode(",", $row['emp_id']);
                                            while($rst = mysqli_fetch_assoc($rstr))
                                            {
                                                $act = '';
                                                if (in_array($rst['sno'], $selected_array))
                                                {
                                                    $act = 'selected';
                                                }
                                                ?>
                                                <option value="<?php echo $rst['sno']; ?>" <?php echo $act; ?>>
                                                    <?php echo $rst['display_username']; ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                    </div>
                                  </div>
                                  <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Comments <span style="color:red">*</span></label>
                                        <textarea class="form-control editorTextarea" id="input2" name="comment" rows="5" required ></textarea>
										<span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>
                                    </div>
                                </div>
                            <!--</div>-->
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Update Task </button>
                            </div>
                        </div>
                    </form>
                </div>
               
              
            </div>
          </div>
        </section>
      </div>
 <!-- End : Your page Content -->
    <!--- Category ----------->
    <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" >
            <div class="modal-content">
                <div class="modal-body col-md-12">
                    <?php include_once("add_category.php"); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--- Category ----------->
 <?php include_once("footer.php"); ?>
  <!----------------------- Start : Your page Content ----------------------->
  <script type="text/javascript">
      function cu_date(){
          $('#cus_date').show();
      }
      function cu_date_h(){
          $('#cus_date').hide();
      }
      function a_category(){
          $('#categoryModal').modal('show');
      }
      function add_category(){
        var t_category =$('#ad_category').val();
        if(t_category ==''){
           $('#ad_category').focus();
           $('#categoryModal').modal('show');
        }else{
             var dt="category="+t_category+"&c_type=add";
            $.ajax({
               url: 'list_category.php',
               type: 'GET',
               cache: false,
               contentType: false,
               processData: false,
               data: dt, 
              success: function(result){ 
                   $('#category').html(result.cat_msg);
                    $('#categoryModal').modal('hide');
                    $('#ad_category').val('');
               },
               error: function (e){
                   alert(JSON.stringify(e));
               }
           });
        }
      
      }
      list_category();
      function list_category(){
       //        var t_category =$('#category').val();
       var dt="c_type=list";
       $.ajax({
          url: 'list_category.php',
          type: 'GET',
          cache: false,
          contentType: false,
          processData: false,
          data: dt, 
         success: function(result){ 
              $('#category').html(result.cat_msg);
          },
          error: function (e){
              alert(JSON.stringify(e));
          }
      });
    }
  </script> 
<script>
$(function() {
/*$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();*/
});
</script> 
<script type="text/javascript">
$(document).ready(function() {
    $('#editor11').summernote({
        height: 200
    });
});
$(document).ready(function() {
    $('#editor100').summernote({
        height: 200
    });
});
</script>
<script type="text/javascript">
    $(document).ready(function() {
        /*$('#editor1').summernote({
            height: 200
        });
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass   : 'iradio_minimal-blue'
        })*/
        
    });
 </script>
  
<script type="text/javascript">
    function GetDynamicTextBox(value){
    return '<div class="col-md-11"><div class="form-group"> ' + 
    '<input class="form-control no-border-radius" placeholder="" type="text" name="content[]" ></div></div> ' + 
    '<div class="form-group col-md-1"><span class="btn btn-sm btn-danger" type="button"  onclick = "RemoveTextBox(this)" ><i class="fa fa-trash"></i></span></div>'
    }
    function AddTextBox() {
       var div = document.createElement('DIV');
       div.innerHTML = GetDynamicTextBox("");
       document.getElementById("TextBoxContainer[]").appendChild(div);
    }

    function RemoveTextBox(div) {
        var dd=div.parentNode;
        document.getElementById("TextBoxContainer[]").removeChild(dd.parentNode);
    }

    function RecreateDynamicTextboxes() {
       var values = eval('');
       if (values != null) {
           var html = "";
           for (var i = 0; i < values.length; i++) {
               html += "<div>" + GetDynamicTextBox(values[i]) + "</div>";
           }
           document.getElementById("TextBoxContainer[]").innerHTML = html;
       }
    }
    window.onload = RecreateDynamicTextboxes;
</script>
<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL;?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    var date_select = '<?php echo $com_data;?>';
	 $("#com_date").datetimepicker({
        minDate: moment().startOf('day')  // ✅ backdate disable
    });
    //$("#com_date").datetimepicker();
    $('#com_date').val(date_select);
	

    /*$('#editor1').summernote({
        height: 200
    });*/
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-multiselect.css">
<script type="text/javascript" src="<?php echo SITE_URL;?>js/jquery.validate.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-multiselect.js"></script>


<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL;?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-wysihtml5.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    /*if($('#editor1').summernote('isEmpty')){
       //$('#editor1').val('');
    }*/
   /* var editor_disable = '<?php echo $wysihtml5_readonly; ?>';
    var editor = $('#editor1').wysihtml5();

    if(editor_disable){
        function enforceInactiveStates() {
            var disabled = this.textareaElement.disabled;
            var readonly = !!this.textareaElement.getAttribute('readonly');

            if (readonly) {
                this.composer.element.setAttribute('contenteditable', false);
                this.toolbar.commandsDisabled = true;
            }

            if (disabled) {
                this.composer.disable();
                this.toolbar.commandsDisabled = true;
            }
        }
        editor.on( 'load', enforceInactiveStates );
    }*/
    $('#edit_task').validate({
        ignore: "input[type=hidden]",
        rules: {
            task: {
                required: true,
            },
            content: {
                required: true,
            },
            com_date: {
                required: true,
            },
            "Assignee[]": {
                required: true,
            },
            comment: {
                required: true,
            },
            status: {
                required: true,
            },
        },
        messages: {
            task: {
                required: 'Please enter task headline'
            },
            content: {
                required: 'Please enter task details',
            },
            com_date: {
                required: 'Please enter task deadline date'
            },
            "Assignee[]": {
                required: 'Please select atlease one assignee'
            },
            comment: {
                required: 'Please enter comment'
            },
            status: {
                required: 'Please select task status'
            },
        },
        errorElement: "em",
        errorPlacement: function(error, element) {
            error.addClass("help-block");
            if (element.prop("type") === "checkbox") {
                error.insertAfter(element.parent("label"));
            } else if (element.prop("type") == "select-multiple") {
                error.insertAfter(element.parent("div"));
            } else if (element.prop("type") == "textarea") {
                error.insertAfter(element.parent("div"));
            }else if (element.prop("type") == "radio") {
                error.insertAfter(element.parent("label").parent('span'));
            } else {
                error.insertAfter(element);
            }
        },
    });

    $('#edit_task_group').validate({
        ignore: "input[type=hidden]",
        rules: {
            task: {
                required: true,
            },
            "content[]": {
                required: true,
            },
            com_date: {
                required: true,
            },
            "Assignee[]": {
                required: true,
            },
            comment: {
                required: true,
            },
        },
        messages: {
            task: {
                required: 'Please enter task headline'
            },
            "content[]": {
                required: 'Please enter task details',
            },
            com_date: {
                required: 'Please enter task deadline date'
            },
            "Assignee[]": {
                required: 'Please select atlease one assignee'
            },
            comment: {
                required: 'Please enter comment'
            },
        },
        errorElement: "em",
        errorPlacement: function(error, element) {
            error.addClass("help-block");
            if (element.prop("type") === "checkbox") {
                error.insertAfter(element.parent("label"));
            } else if (element.prop("type") == "select-multiple") {
                error.insertAfter(element.parent("div"));
            } else if (element.prop("type") == "textarea") {
                error.insertAfter(element.parent("div"));
            } else {
                error.insertAfter(element);
            }
        },
    });

    // $('#example-single').multiselect({
        // includeSelectAllOption: true,
        // buttonWidth: '100%',
        // maxHeight: 200
    // });
$('#example-single').multiselect({
    includeSelectAllOption: true,
    enableFiltering: true,
    enableCaseInsensitiveFiltering: true,
    filterPlaceholder: 'Search...',
    buttonWidth: '100%',
    maxHeight: 160,
    dropUp: true
});
     $('.checklist_task_content').on('keypress', function (e) {
          var ingnore_key_codes = [34, 39];
          if ($.inArray(e.which, ingnore_key_codes) >= 0) {
              e.preventDefault();
              $(".error").html("only valid characters are allowed").show();
          } else {
              $(".error").hide();
          }
        });

        $('.checklist_task_content').on('paste', function () {
            var element=$(this);
            setTimeout(function () {
              element.val(element.val().replace(/['"]/g, ""));
            }, 1);
        });

});

</script>

<!--===== Select 2 Function ===== --->
<script>
	$(document).ready(function() {
			$('.search_list').select2();
			
		}); 
</script>	
<script>
	 document.getElementById("close_window").addEventListener("click", function() {
    window.close();
});
	</script> 
<!--===== Select 2 Function ===== --->

<?php
}  
?>