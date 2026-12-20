<?php
include 'chklogin.php';
if ($val==1)
{




visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Checklist Task/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include "head.php";		/*----------*/
		/*-------------*/   include "header.php"; 	/*----------*/
		/*-------------*/   include "sidebar.php"; 	/*----------*/
		//==============================================================// 

include "task.php"; 
 ?> 
 <style>
@media only screen and (max-width: 900px) {
	.modal {
		top: 120px !important;
	}
}
</style>

     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add New Checklist Task</a></li>
         </ol>
        </section>
        <section class="content-header text-center">
          <h1>Add New Checklist Task</h1>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="checklist-task.php" method="post" enctype="multipart/form-data" name="check_list_task" id="check_list_task">
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Add New Checklist Task</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                              <?php
                              $ticket_id = '';
                                if(isset($_GET['s_id']) && $_GET['s_id']!=""){
                                    $ticket_id = $_GET['s_id'];
                                    $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                    //$result = mysqli_query($sql, $link) or die(mysqli_error());
                                    $result = mysqli_query($db,$sql) or die (mysqli_error($db));
                                    $ticket_row = mysqli_fetch_assoc($result);
                                    ?>
                                    <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                                    <?php
                                }
                                if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=""){
                                        $ticket_id = $_GET['u_s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($db,$sql) or die (mysqli_error($db));
                                        $ticket_row = mysqli_fetch_assoc($result);
                                        ?>
                                        <input type="hidden" name="ticket_user_id" value="<?php echo $ticket_id; ?>">
                                        <?php
                                    }
                                if(isset($_SESSION['errors']) && $_SESSION['errors']!=""){
                                    echo '<div class="row col-md-12">';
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
                                if(isset($_GET['r']) && $_GET['r']!=''){
                                    ?>
                                    <input type="hidden" name="redirect_url" value="<?php echo $_GET['r']; ?>">
                                    <?php
                                }
                                ?>
                                <?php
                                if(!empty($ticket_id) && !empty($ticket_row)){
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline</label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" value="Service Task-<?php echo $ticket_row['subject'];?>" readonly>
                                        <input type="hidden" name="task_type" value="Yes" />
                                        <input type="hidden" name="ticket_subject" value="Service Task-<?php echo $ticket_row['subject'];?>">
                                      </div>
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline</label>
                                        <input type="hidden" name="task_type" value="Yes" />
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" id="output">
										<span onclick="startSpeechRecognition('output')"><i class="fa fa-microphone"></i></span>
										<?php include_once '../admin/voice_text/voice_typing.php'; ?>
                                      </div>
                                    </div>
                                    <?php
                                }?>
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <label class="control-label">Add Check List Item </label>
                                    <input class="form-control no-border-radius checklist_task_content" placeholder="" type="text" name="content[]" id="output1">
									<span onclick="startSpeechRecognition('output1')"><i class="fa fa-microphone"></i></span>
									<?php include_once '../admin/voice_text/voice_typing.php'; ?>
									
                                  </div>
                                </div>
                                <div id="TextBoxContainer[]">
								
                                </div>
                                 <div class="form-group col-sm-3">
                                         <input id="btnAdd" type="button" class="btn btn-info btn-sm" value="Add More" onclick="AddTextBox()" />
                                     </div>
                                 <div class="col-md-12">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>                                     
                                      <input class="form-control no-border-radius" type="file" accept="image/*" name="task_file"  autocomplete="off" >
                                    </div>
                                </div>
                                   <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Deadline*</label>
                                        <div class="form-group">
                                             <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="Today" >
                                            Today
                                          </label>

                                          <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="ASAP" >
                                            ASAP
                                          </label>

                                          <label>
                                              <input type="radio" onclick="cu_date_h()" name="com_date" value="Ongoing" checked="" >
                                            Ongoing
                                          </label>
                                          <label>
                                              <input type="radio" onclick="cu_date()" name="com_date" value="Custom Date" >
                                            Custom Date
                                          </label>
                                            <label style="display: none" id="cus_date">&nbsp;&nbsp;&nbsp;
                                                <input class="form-control no-border-radius" type="text" name="com_data" id="com_date" autocomplete="off" placeholder="Custom Date">
                                            </label>
                                        </div>

                                    </div>
                                    </div>
                                 <div class="col-md-6">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Customer</label>
                                          <select  class="form-control no-border-radius selects2" name="Customer" required >
                                                <option>Select Customer</option>
                                            <?php
                                                $qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "'  order by name";
                                                $rstr   = mysqli_query($db,$qrytra) or die(mysqli_error($db));
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    ?>
                                                    <option value="<?php echo $rst['name']; ?>"><?php echo $rst['name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                  </div>
								  <div class="col-md-12">
                                        <label class="control-label no-border-radius">Assignee</label>
                                        <div class="form-group">
                                          <select id="example-single" multiple="multiple" class="form-control no-border-radius" name="Assignee[]">
                                            <?php 
                                                $qrytra="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active' order by name";
                                                $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                                                //$assign='';
                                                $selected_array = explode(", ", $row['emp_id']);
                                                while($rst = mysqli_fetch_assoc($rstr))
                                                {
                                                    $act = '';
                                                    if (in_array($rst['sno'], $selected_array))
                                                    {
                                                        $act = 'selected';
                                                    }
                                                    ?>
                                                    <option value="<?php echo $rst['sno']; ?>" <?php echo $act; ?>><?php echo $rst['name']; ?></option>
                                                    <?php
                                                }
                                            ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-11"; } else { echo "col-md-12"; } ?>">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius ">Select Category</label>
                                          <select class="form-control no-border-radius selects2" name="category"  id="category" required="">
                                                <option value="">Select Category</option> 
                                          </select>
                                          
                                        </div>
                                    </div>
                                    <?php if($_SESSION['level'] !='user'){ ?>
                                    <div class="col-md-1">
                                        <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                        <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <?php } ?>
                                    
                                
                                
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New Checklist Task</button>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </section>
        <!--END TAB INFO-->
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
/*$(function() {
$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();
});*/
</script>
<script type="text/javascript">
//    function GetDynamicTextBox(value){
//    return ' <div class="col-md-12"><label class="control-label">&nbsp;</label><div class="row"><div class="form-group"><div class="form-group col-md-9"><input class="form-control no-border-radius" placeholder="Task" type="text" name="task[]" > </div>' +
//    ' ' + 
//    '<div class="form-group col-md-3"><input class="btn btn-sm btn-danger" type="button" value="Remove" onclick = "RemoveTextBox(this)" /></div></div></div></div>'
//    }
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
       var values = eval('<%=Values%>');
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
<script type="text/javascript" src="<?php echo SITE_URL;?>js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-multiselect.css">
<script src="<?php echo SITE_URL;?>js/bootstrap-multiselect.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL;?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-wysihtml5.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL;?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#check_list_task').validate({ 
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
            },
            messages :{
                task : {
                    required : 'Please enter task headline'
                },
                "content[]": {
                    required: 'Please enter checklist item',
                },
                com_date: {
                    required: 'Please enter task deadline date'
                },
                "Assignee[]": {
                    required: 'Please select atlease one assignee'
                },
            },
            errorElement: "em",
            errorPlacement: function(error, element) {
                console.log(element.prop("type"))
                error.addClass("help-block");
                if (element.prop("type") === "checkbox") {
                    error.insertAfter(element.parent("label")); 
                }else if(element.prop("type") == "select-multiple"){
                    error.insertAfter(element.parent("div"));
                }else if(element.prop("type") == "textarea"){
                    error.insertAfter(element.parent("div"));
                }else {
                    error.insertAfter(element);
                }
            },
        });

        $('#example-single').multiselect({
            includeSelectAllOption: true,
            buttonWidth: '100%',
            maxHeight: 200
        });

        $("#com_date").datetimepicker();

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
<?php
}  
?>