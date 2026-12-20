<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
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
    $task_sno = base64_decode($_REQUEST['sno']);
    include_once("update_task.php"); 
 ?> 

       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Edit Task </li>
          </ol>
        </section> 
        <section class="content-header text-center">
          <h1>Edit Task (Task ID : <?php echo $task_sno; ?>)</h1>
        </section>
           <?php
            $agg = "where sno='$task_sno' and  company_id='".$_SESSION['company_id'];
            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $row = mysql_fetch_assoc($rstrans);
            //  while ($row = mysql_fetch_array($rstrans))
            // {
            //     
            // }
            // echo $row['category'];
            //echo "KKR INDIA";
            $qrytra="select * from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
            $rstr = mysql_query($qrytra) or die (mysql_error($db));
            $assign='';
            while($rst = mysql_fetch_assoc($rstr))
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
                    <form action="edit_task.php" method="post" enctype="multipart/form-data" name="edit_task" id="<?php echo $form_name;?>">
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Edit Task</h3>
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
                                        <label class="control-label">Task Headline</label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" value="<?php echo $row['task'];?>" name="task" readonly>
                                        <input type="hidden" name="ticket_id" value="<?php echo $row['ticket_id']; ?>">
                                        
                                      </div>
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">Task Headline</label>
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
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details</label>
                                        <textarea id="editor1" class="form-control" name="content" rows="4" cols="200" <?php echo $readonly; ?>><?php echo $row['content'];?></textarea>
                                        <input type="hidden" name="old_content" value="<?php echo $row['content'];?>">
                                    </div>
                                </div>
                                <?php }else { ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                        <input type="hidden" name="task_type" value="<?php echo $row['task_type'];?>" />
                                        <label class="control-label">Add Check List Item </label>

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
                                            
                                            echo '<div class="row"> <div class="form-group"> <div class="col-md-11 pull-left">';
                                                 if($er =='k_Tes') { echo '<input value="'.$re.'" type="hidden" name="content[]" > '; echo "<span class='form-control checklist_task_content' style='margin-bottom: 7px;text-decoration: line-through;' >";echo $re."</span>"; }else{
                                                     echo '<input '.$text_st.' style="margin-bottom: 7px"  class="form-control checklist_task_content  no-border-radius" placeholder="" value="'.$re.'" type="text" name="content[]" '.$readonly_check.'> ';
                                                 }
                                               echo'</div><div class="col-md-1 pull-right">                
                                                <label>
                                                <input type="checkbox" class="minimal" name="st[]" '.$checke.' value="'.$io.'"></label></div>
                                              </div></div><div class="clearfix"></div>'; 
                                              //echo ' <div class="form-group"><input style="margin-bottom: 10px" '.$text_st.' class="form-control no-border-radius" placeholder="" value="'.$re.'" type="text" name="content[]" > <input type="checkbox" class="minimal" name="st[]" '.$checke.' value="'.$io.'"></div>';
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
                                 <div class="col-md-12">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>                                     
                                      <input class="form-control no-border-radius" type="file" name="task_file"  autocomplete="off" >
                                    </div>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 10px;">
                                    <label class="control-label"> Deadline*</label>
                                    <div class="form-group">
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
                                <div class="col-md-12" style="margin-bottom: 10px;">
                                    <div class="form-group">
                                        <label class="control-label"> Status*</label>
                                        <input type="hidden" name="old_status" value="<?php echo $row['status'];?>">

                                        <select id="status" class="form-control no-border-radius" name="status">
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
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-11"; } else { echo "col-md-12"; } ?>">
                                    <div class="form-group">
                                      <label class="control-label no-border-radius">Select Category</label>
                                      <select class="form-control no-border-radius" name="category" required="">
                                            <option value="<?php echo $row['category'];?>"><?php echo $row['category'];?></option> 
                                            <?php
                                            $dat="";
                                            $qrytransv="select * from task_category where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowre = mysql_fetch_assoc($rstransv); 
    if($rowre){
        $df =  json_decode($rowre['category']);
        foreach($df as $re)
        {
            $dat .="<option value='$re'>$re</option>";
        }
    }
    echo $dat;
    ?>
                                            <!-- <optgroup  id="category" label="Unselected Category"> 
                                            </optgroup> -->
                                      </select>
                                      
                                    </div>
                                </div>
                                <?php if($_SESSION['level'] !='user'){ ?>
                                <div class="col-md-1">
                                    <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                    <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                </div>
                                <?php } ?>
                                <input type="hidden" name="old_category" value="<?php echo $row['category'];?>">
                                <div class="col-md-12">
                                    <label class="control-label no-border-radius">Assignee</label>
                                    <input type="hidden" name="old_assignee" value="<?php echo $row['emp_id'];?>">
                                    <div class="form-group">
                                      <select id="example-single" multiple="multiple"
                                        class="form-control no-border-radius" name="Assignee[]">
                                        <?php 
                                            $qrytra="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active' order by name";
                                            $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                            //$assign='';
                                            $selected_array = explode(",", $row['emp_id']);
                                            while($rst = mysql_fetch_assoc($rstr))
                                            {
                                                $act = '';
                                                if (in_array($rst['sno'], $selected_array))
                                                {
                                                    $act = 'selected';
                                                }
                                                ?>
                                                <option value="<?php echo $rst['sno']; ?>" <?php echo $act; ?>>
                                                    <?php echo $rst['name']; ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                    </div>
                                  </div>
                                  <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Comments</label>
                                        <textarea class="form-control" name="comment" rows="5"></textarea>
                                    </div>
                                </div>
                            <!--</div>-->
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Update Task</button>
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
    $("#com_date").datetimepicker();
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

    $('#example-single').multiselect({
        includeSelectAllOption: true,
        buttonWidth: '100%',
        maxHeight: 135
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
<?php
}  
?>